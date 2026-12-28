<?php
// Funções de autenticação: limite de tentativas (força bruta), sessão/login,
// "Lembrar-me" com rotação de token e política de senha.
require_once __DIR__ . '/seguranca.php';

// Hash de uma senha aleatória descartada. Serve para gastar o MESMO tempo quando o
// e-mail não existe, impedindo descobrir contas pela diferença de tempo de resposta.
const HASH_FICTICIO = '$2y$10$cTxUhW/JYWXLw7dLVI46.uedXA2syAZlyuex8vdRDZ7mAwR0O0Vk2';

const LOGIN_JANELA_MINUTOS = 15;
const LOGIN_MAX_FALHAS_POR_EMAIL = 5;
const LOGIN_MAX_FALHAS_POR_IP = 20;
const LEMBRAR_DIAS = 30;
const SENHA_MIN = 12;
const SENHA_MAX_BYTES = 72; // limite do bcrypt: acima disso a senha seria cortada em silêncio

/* ---------------------------- Política de senha ---------------------------- */

// Retorna a lista de problemas (vazia = senha aceita). Usada para NOVAS senhas.
function validar_senha_nova(string $senha, string $email = ''): array
{
    $erros = [];
    if (mb_strlen($senha, 'UTF-8') < SENHA_MIN) {
        $erros[] = 'A senha precisa ter pelo menos ' . SENHA_MIN . ' caracteres.';
    }
    if (strlen($senha) > SENHA_MAX_BYTES) {
        $erros[] = 'A senha pode ter no máximo ' . SENHA_MAX_BYTES . ' bytes.';
    }
    if ($email !== '' && stripos($senha, strstr($email, '@', true) ?: $email) !== false) {
        $erros[] = 'A senha não deve conter a parte inicial do seu e-mail.';
    }
    if (preg_match('/^(.)\1+$/u', $senha) === 1) {
        $erros[] = 'A senha não pode repetir um único caractere.';
    }
    return $erros;
}

/* --------------------------- Limite de tentativas -------------------------- */

function ip_do_visitante(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'); // não confia em X-Forwarded-For
}

// Guardamos só um HMAC (não o e-mail nem o IP em texto puro).
function chave_tentativa(string $tipo, string $valor): string
{
    return hash_hmac('sha256', $tipo . '|' . strtolower($valor), (string) ambiente('APP_CHAVE', 'cafe-ao-ponto-demo-troque-no-env'));
}

// Retorna true se o login está temporariamente bloqueado para este e-mail/IP.
function login_bloqueado(PDO $pdo, string $email): bool
{
    $consulta = $pdo->prepare(
        "SELECT
            SUM(email_hash = :e) AS por_email,
            SUM(ip_hash = :i)    AS por_ip
         FROM tentativas_login
         WHERE tentativa_em > (NOW() - INTERVAL " . LOGIN_JANELA_MINUTOS . " MINUTE)"
    );
    $consulta->execute([
        'e' => chave_tentativa('email', $email),
        'i' => chave_tentativa('ip', ip_do_visitante()),
    ]);
    $linha = $consulta->fetch() ?: [];
    return (int) ($linha['por_email'] ?? 0) >= LOGIN_MAX_FALHAS_POR_EMAIL
        || (int) ($linha['por_ip'] ?? 0) >= LOGIN_MAX_FALHAS_POR_IP;
}

function registrar_falha_login(PDO $pdo, string $email): void
{
    $inserir = $pdo->prepare('INSERT INTO tentativas_login (email_hash, ip_hash) VALUES (:e, :i)');
    $inserir->execute([
        'e' => chave_tentativa('email', $email),
        'i' => chave_tentativa('ip', ip_do_visitante()),
    ]);
    // Minimização de dados: apaga registros com mais de 24 horas.
    $pdo->exec('DELETE FROM tentativas_login WHERE tentativa_em < (NOW() - INTERVAL 24 HOUR)');
}

function limpar_falhas_login(PDO $pdo, string $email): void
{
    $remover = $pdo->prepare('DELETE FROM tentativas_login WHERE email_hash = :e');
    $remover->execute(['e' => chave_tentativa('email', $email)]);
}

/* ------------------------------ Login / sessão ----------------------------- */

// Marca a pessoa como logada. SEMPRE troca o ID da sessão (evita fixação de sessão).
function iniciar_login(array $usuario): void
{
    iniciar_sessao_segura();
    session_regenerate_id(true);
    $_SESSION = [
        'usuario_id' => (int) $usuario['id'],
        'usuario_nome' => (string) $usuario['nome'],
        'usuario_email' => (string) $usuario['email'],
        'ultima_atividade' => time(),
    ];
    // O token CSRF é gerado de novo na próxima chamada a csrf_token().
}

function encerrar_sessao_local(): void
{
    iniciar_sessao_segura();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $p['path'],
            'secure' => $p['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_destroy();
}

/* --------------------------- Lembrar-me (tokens) --------------------------- */

function lembrar_definir_cookies(string $selector, string $validator): void
{
    $opcoes = opcoes_cookie(time() + LEMBRAR_DIAS * 86400);
    setcookie('lembrar_selector', $selector, $opcoes);
    setcookie('lembrar_validator', $validator, $opcoes);
}

function lembrar_limpar_cookies(): void
{
    $opcoes = opcoes_cookie(time() - 3600);
    setcookie('lembrar_selector', '', $opcoes);
    setcookie('lembrar_validator', '', $opcoes);
    unset($_COOKIE['lembrar_selector'], $_COOKIE['lembrar_validator']);
}

function lembrar_emitir(PDO $pdo, int $usuarioId): void
{
    $selector = bin2hex(random_bytes(16));
    $validator = bin2hex(random_bytes(32));
    $inserir = $pdo->prepare(
        'INSERT INTO lembrar_me_tokens (usuario_id, selector, validator_hash, expira_em)
         VALUES (:u, :s, :v, :e)'
    );
    $inserir->execute([
        'u' => $usuarioId,
        's' => $selector,
        'v' => hash('sha256', $validator),
        'e' => date('Y-m-d H:i:s', time() + LEMBRAR_DIAS * 86400),
    ]);
    lembrar_definir_cookies($selector, $validator);
}

// Remove tokens vencidos (limpeza de rotina).
function lembrar_limpar_expirados(PDO $pdo): void
{
    $pdo->exec('DELETE FROM lembrar_me_tokens WHERE expira_em <= NOW()');
}

function lembrar_revogar_todos(PDO $pdo, int $usuarioId): void
{
    $remover = $pdo->prepare('DELETE FROM lembrar_me_tokens WHERE usuario_id = :u');
    $remover->execute(['u' => $usuarioId]);
}

function lembrar_cookies_bem_formados(): bool
{
    return isset($_COOKIE['lembrar_selector'], $_COOKIE['lembrar_validator'])
        && is_string($_COOKIE['lembrar_selector']) && is_string($_COOKIE['lembrar_validator'])
        && preg_match('/^[a-f0-9]{32}$/', $_COOKIE['lembrar_selector']) === 1
        && preg_match('/^[a-f0-9]{64}$/', $_COOKIE['lembrar_validator']) === 1;
}

// Só consulta (não altera nada): o cookie "lembrar-me" é válido?
function lembrar_cookie_valido(PDO $pdo): bool
{
    if (!lembrar_cookies_bem_formados()) {
        return false;
    }
    $consulta = $pdo->prepare('SELECT validator_hash FROM lembrar_me_tokens WHERE selector = :s AND expira_em > NOW()');
    $consulta->execute(['s' => $_COOKIE['lembrar_selector']]);
    $token = $consulta->fetch();
    return $token && hash_equals($token['validator_hash'], hash('sha256', $_COOKIE['lembrar_validator']));
}

// Valida o cookie e ROTACIONA o token (o antigo deixa de valer). Retorna o usuário ou null.
function lembrar_autenticar(PDO $pdo): ?array
{
    if (!lembrar_cookies_bem_formados()) {
        if (isset($_COOKIE['lembrar_selector']) || isset($_COOKIE['lembrar_validator'])) {
            lembrar_limpar_cookies();
        }
        return null;
    }
    $selector = $_COOKIE['lembrar_selector'];
    $validador = $_COOKIE['lembrar_validator'];

    $consulta = $pdo->prepare(
        'SELECT t.usuario_id, t.validator_hash, u.nome, u.email
           FROM lembrar_me_tokens t
           JOIN usuarios u ON u.id = t.usuario_id
          WHERE t.selector = :s AND t.expira_em > NOW()'
    );
    $consulta->execute(['s' => $selector]);
    $token = $consulta->fetch();

    if (!$token) {
        lembrar_limpar_cookies();
        return null;
    }
    if (!hash_equals($token['validator_hash'], hash('sha256', $validador))) {
        // Selector real com validator errado: possível roubo de cookie. Revoga tudo desta conta.
        lembrar_revogar_todos($pdo, (int) $token['usuario_id']);
        lembrar_limpar_cookies();
        registrar_log('Token "lembrar-me" inválido para o usuário ' . (int) $token['usuario_id'] . ': tokens revogados.');
        return null;
    }

    // Rotação: apaga o token usado e emite um novo.
    $pdo->beginTransaction();
    try {
        $apagar = $pdo->prepare('DELETE FROM lembrar_me_tokens WHERE selector = :s');
        $apagar->execute(['s' => $selector]);
        lembrar_emitir($pdo, (int) $token['usuario_id']);
        $pdo->commit();
    } catch (Throwable $erro) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erro;
    }
    return ['id' => (int) $token['usuario_id'], 'nome' => $token['nome'], 'email' => $token['email']];
}

// Encerra a sessão e invalida TODOS os tokens "lembrar-me" da conta (todos os dispositivos).
function encerrar_login(PDO $pdo): void
{
    iniciar_sessao_segura();
    $usuarioId = isset($_SESSION['usuario_id']) ? (int) $_SESSION['usuario_id'] : 0;
    if ($usuarioId > 0) {
        lembrar_revogar_todos($pdo, $usuarioId);
    } elseif (lembrar_cookies_bem_formados()) {
        $remover = $pdo->prepare('DELETE FROM lembrar_me_tokens WHERE selector = :s');
        $remover->execute(['s' => $_COOKIE['lembrar_selector']]);
    }
    lembrar_limpar_cookies();
    encerrar_sessao_local();
}
