<?php
// Núcleo de segurança do Café ao Ponto: tratamento de erros, sessão segura,
// cabeçalhos HTTP de segurança, proteção CSRF e funções auxiliares.
// É carregado por componentes/cabecalho.php e pelos scripts de autenticação.

if (defined('CAP_SEGURANCA_CARREGADA')) {
    return;
}
define('CAP_SEGURANCA_CARREGADA', true);
define('CAP_RAIZ', dirname(__DIR__));

require_once __DIR__ . '/ambiente.php';

/* ---------------------------------------------------------------------------
 * Utilidades
 * ------------------------------------------------------------------------- */

function escapar_html(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function conexao_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        return true;
    }
    // Só confia no cabeçalho de proxy se você ativar isso explicitamente no .env.
    return ambiente('CONFIAR_PROXY_HTTPS', '0') === '1'
        && strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

// Caminho do site em relação à raiz do servidor (ex.: "/cafe-ao-ponto/"). Usado como
// "path" dos cookies. Se o caminho tiver espaços/acentos, usa "/" (valor sempre válido).
function caminho_site(): string
{
    static $caminho = null;
    if ($caminho !== null) {
        return $caminho;
    }
    $caminho = '/';
    $raizServidor = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
    $raizProjeto = realpath(CAP_RAIZ);
    if ($raizServidor && $raizProjeto) {
        $raizServidor = rtrim(str_replace('\\', '/', $raizServidor), '/');
        $raizProjeto = str_replace('\\', '/', $raizProjeto);
        if (stripos($raizProjeto, $raizServidor) === 0) {
            $relativo = trim(substr($raizProjeto, strlen($raizServidor)), '/');
            $candidato = $relativo === '' ? '/' : '/' . $relativo . '/';
            if (preg_match('#^/[A-Za-z0-9._~/-]*$#', $candidato) === 1) {
                $caminho = $candidato;
            }
        }
    }
    return $caminho;
}

/* ---------------------------------------------------------------------------
 * Tratamento de erros: nada de detalhes internos para o visitante.
 * Os detalhes técnicos vão para logs/php-errors.log (pasta protegida).
 * ------------------------------------------------------------------------- */

function registrar_log(string $mensagem): void
{
    // Remove quebras de linha para impedir "injeção de log".
    $mensagem = str_replace(["\r", "\n"], ' ', $mensagem);
    error_log('[CafeAoPonto] ' . $mensagem);
}

function responder_erro_interno(int $codigo = 500): void
{
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Ocorreu um erro interno. Veja logs/php-errors.log\n");
        exit(1);
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code($codigo);
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: no-store');
    }
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
        . '<title>Algo deu errado - Café ao Ponto</title>'
        . '<style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;'
        . 'background:#363336;color:#fff;font-family:Arial,Helvetica,sans-serif;text-align:center;padding:24px}'
        . 'main{max-width:480px}h1{font-size:1.6rem;margin:0 0 12px}p{line-height:1.6;color:#ddd}'
        . 'a{color:#fff;font-weight:700}</style></head><body><main>'
        . '<h1>Algo deu errado por aqui</h1>'
        . '<p>Não foi possível concluir sua solicitação agora. Tente novamente em alguns instantes.</p>'
        . '<p><a href="' . escapar_html(caminho_site()) . '">Voltar ao início</a></p>'
        . '</main></body></html>';
    exit;
}

function configurar_tratamento_de_erros(): void
{
    $producao = ambiente_producao();
    ini_set('display_errors', $producao ? '0' : '1');
    ini_set('display_startup_errors', $producao ? '0' : '1');
    ini_set('html_errors', '0');
    ini_set('log_errors', '1');
    ini_set('zend.exception_ignore_args', '1'); // não grava argumentos (senhas) nos rastros
    error_reporting(E_ALL);

    $pastaLogs = CAP_RAIZ . '/logs';
    if (!is_dir($pastaLogs)) {
        @mkdir($pastaLogs, 0750, true);
    }
    if (is_dir($pastaLogs) && is_writable($pastaLogs)) {
        ini_set('error_log', $pastaLogs . '/php-errors.log');
    }

    set_exception_handler(function (Throwable $erro): void {
        registrar_log(get_class($erro) . ': ' . $erro->getMessage() . ' em ' . basename($erro->getFile()) . ':' . $erro->getLine());
        if (!ambiente_producao() && PHP_SAPI !== 'cli') {
            // Em desenvolvimento local mostra o erro para facilitar o aprendizado.
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            http_response_code(500);
            echo '<pre>' . escapar_html((string) $erro) . '</pre>';
            exit;
        }
        responder_erro_interno();
    });
}

/* ---------------------------------------------------------------------------
 * Cabeçalhos HTTP de segurança
 * ------------------------------------------------------------------------- */

// Política de Conteúdo (CSP). Lista APENAS os serviços externos que o site realmente usa:
//  - Unsplash: fotos do cardápio/loja;  - OpenFreeMap: mapa (tiles, fontes do mapa);
//  - Nominatim e routing.openstreetmap.de: endereço e rotas (só após ação do visitante);
//  - Google Fonts: tipografias (a CSP é ajustada se as fontes forem hospedadas localmente).
function construir_csp(bool $imagensHttps = false): string
{
    $imagens = ["'self'", 'data:', 'blob:', 'https://images.unsplash.com', 'https://tiles.openfreemap.org'];
    if ($imagensHttps) {
        // Página do blog: as imagens das postagens podem vir de qualquer host HTTPS do Blogger.
        $imagens = ["'self'", 'data:', 'blob:', 'https:'];
    }
    $diretivas = [
        "default-src 'self'",
        "script-src 'self'",
        "style-src 'self' 'unsafe-inline'",
        "font-src 'self'",
        'img-src ' . implode(' ', $imagens),
        "connect-src 'self' https://tiles.openfreemap.org https://nominatim.openstreetmap.org https://routing.openstreetmap.de",
        "worker-src 'self' blob:",
        "child-src 'self' blob:",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ];
    return implode('; ', $diretivas);
}

function enviar_cabecalhos_seguranca(bool $imagensHttps = false): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }
    $nomeCsp = strtolower((string) ambiente('CSP_MODO', 'enforce')) === 'report-only'
        ? 'Content-Security-Policy-Report-Only'
        : 'Content-Security-Policy';
    header($nomeCsp . ': ' . construir_csp($imagensHttps));
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(self), camera=(), microphone=(), payment=(), usb=(), interest-cohort=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header_remove('X-Powered-By');
    // HSTS só quando você ativar no .env E a conexão atual for HTTPS.
    if (ambiente('HSTS_ATIVO', '0') === '1' && conexao_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

// Páginas com dados de login não devem ficar guardadas no cache do navegador.
function enviar_cabecalhos_sem_cache(): void
{
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
    }
}

/* ---------------------------------------------------------------------------
 * Sessão segura
 * ------------------------------------------------------------------------- */

function sessao_inatividade_segundos(): int
{
    $minutos = (int) ambiente('SESSAO_INATIVIDADE_MIN', '30');
    return max(5, $minutos) * 60;
}

function iniciar_sessao_segura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');   // recusa IDs de sessão criados por terceiros
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', (string) (sessao_inatividade_segundos() + 600));
    session_name('cafe_sessao');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => caminho_site(),
        'secure' => conexao_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Opções padrão dos cookies próprios (lembrar-me).
function opcoes_cookie(int $expira): array
{
    return [
        'expires' => $expira,
        'path' => caminho_site(),
        'secure' => conexao_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

/* ---------------------------------------------------------------------------
 * Proteção CSRF
 * ------------------------------------------------------------------------- */

function csrf_token(): string
{
    iniciar_sessao_segura();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf_token" value="' . escapar_html(csrf_token()) . '">';
}

function csrf_valido(mixed $enviado): bool
{
    iniciar_sessao_segura();
    return is_string($enviado)
        && $enviado !== ''
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $enviado);
}

/* ---------------------------------------------------------------------------
 * Métodos HTTP e redirecionamentos
 * ------------------------------------------------------------------------- */

function exigir_metodo(string $metodo): void
{
    if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? '')) !== strtoupper($metodo)) {
        http_response_code(405);
        header('Allow: ' . strtoupper($metodo));
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Método não permitido.';
        exit;
    }
}

function redirecionar(string $destino): never
{
    header('Location: ' . $destino);
    exit;
}

/* ---------------------------------------------------------------------------
 * Inicialização automática (apenas em requisições web)
 * ------------------------------------------------------------------------- */

configurar_tratamento_de_erros();
if (PHP_SAPI !== 'cli') {
    ob_start(); // permite trocar uma página parcial por uma mensagem de erro amigável
    enviar_cabecalhos_seguranca(!empty($GLOBALS['cspImagensHttps']));
}
