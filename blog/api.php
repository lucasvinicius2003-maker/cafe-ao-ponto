<?php
// ============================================================================
// Intermediário (proxy) PHP para a API do Blogger.
// Por quê? A chave da API fica no SERVIDOR (arquivo .env), e não no JavaScript
// público do navegador. O blog.js chama este arquivo, e este arquivo chama o Google.
//
// Só aceita GET e só repassa consultas PERMITIDAS (lista fechada de ações e
// parâmetros validados), então não pode ser usado como "proxy aberto".
// ============================================================================
require_once __DIR__ . '/../configuracao/seguranca.php';

exigir_metodo('GET');
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: private, max-age=120'); // evita gastar cota a cada clique

function responder_json(int $status, array $dados): never
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Navegadores modernos informam de onde veio a requisição: só aceita o próprio site.
$origem = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? null;
if ($origem !== null && !in_array($origem, ['same-origin', 'same-site', 'none'], true)) {
    responder_json(403, ['erro' => 'origem_nao_permitida']);
}

$blogId = trim((string) ambiente('BLOGGER_BLOG_ID', ''));
$chave = trim((string) ambiente('BLOGGER_API_KEY', ''));
if ($blogId === '' || $chave === '' || preg_match('/^[0-9]{1,30}$/', $blogId) !== 1) {
    responder_json(503, ['erro' => 'blog_nao_configurado']);
}

// Endereço da API. Só pode ser trocado (para testes) se APP_ENV=local.
$base = 'https://www.googleapis.com/blogger/v3';
if (!ambiente_producao() && ambiente('BLOGGER_API_BASE') !== null) {
    $base = rtrim((string) ambiente('BLOGGER_API_BASE'), '/');
}

function texto_curto(string $chave, int $max): ?string
{
    if (!isset($_GET[$chave])) {
        return null;
    }
    $valor = $_GET[$chave];
    if (!is_string($valor)) {
        responder_json(400, ['erro' => 'parametro_invalido']);
    }
    $valor = trim($valor);
    if ($valor === '') {
        return null;
    }
    if (mb_strlen($valor, 'UTF-8') > $max || !mb_check_encoding($valor, 'UTF-8') || preg_match('/[\x00-\x1F\x7F]/', $valor) === 1) {
        responder_json(400, ['erro' => 'parametro_invalido']);
    }
    return $valor;
}

function numero_entre(string $chave, int $padrao, int $min, int $max): int
{
    if (!isset($_GET[$chave])) {
        return $padrao;
    }
    $n = filter_var($_GET[$chave], FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    if ($n === false) {
        responder_json(400, ['erro' => 'parametro_invalido']);
    }
    return $n;
}

$acao = is_string($_GET['acao'] ?? null) ? $_GET['acao'] : '';
$caminho = '/blogs/' . $blogId . '/posts';
$consulta = [];

switch ($acao) {
    case 'posts':
        $busca = texto_curto('q', 100);
        $categoria = texto_curto('labels', 100);
        $pagina = texto_curto('pageToken', 300);
        if ($pagina !== null && preg_match('/^[A-Za-z0-9_\-.=~+\/%]+$/', $pagina) !== 1) {
            responder_json(400, ['erro' => 'parametro_invalido']);
        }
        if ($busca !== null) {
            // A busca por texto usa o endpoint próprio de pesquisa do Blogger (sem paginação).
            $caminho .= '/search';
            $consulta = ['q' => $busca, 'fetchBodies' => 'true', 'orderBy' => 'published'];
        } else {
            $consulta = [
                'maxResults' => numero_entre('maxResults', 6, 1, 20),
                'fetchImages' => 'true',
                'fetchBodies' => 'true',
                'orderBy' => 'published',
            ];
            if ($categoria !== null) {
                $consulta['labels'] = $categoria;
            }
            if ($pagina !== null) {
                $consulta['pageToken'] = $pagina;
            }
        }
        // Pede só os campos que o site usa (minimização de dados e menos tráfego).
        $consulta['fields'] = 'nextPageToken,items(id,title,url,published,content,labels,images(url),author(displayName),replies(totalItems))';
        break;

    case 'recentes':
        $consulta = [
            'maxResults' => numero_entre('maxResults', 5, 1, 10),
            'fetchBodies' => 'false',
            'fetchImages' => 'false',
            'orderBy' => 'published',
            'fields' => 'items(id,title,url,published)',
        ];
        break;

    case 'categorias':
        $consulta = [
            'maxResults' => 150,
            'fetchBodies' => 'false',
            'fetchImages' => 'false',
            'fields' => 'items(labels)',
        ];
        break;

    default:
        responder_json(400, ['erro' => 'acao_invalida']);
}

$url = $base . $caminho . '?' . http_build_query($consulta, '', '&', PHP_QUERY_RFC3986);

// A chave vai no CABEÇALHO (não na URL), para não aparecer em logs de acesso.
$cabecalhos = ['Accept: application/json', 'X-Goog-Api-Key: ' . $chave];
$corpo = false;
$statusGoogle = 0;

if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 4,
        CURLOPT_TIMEOUT => 8,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => $cabecalhos,
    ]);
    $corpo = curl_exec($ch);
    $statusGoogle = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
} else {
    $contexto = stream_context_create(['http' => [
        'method' => 'GET',
        'header' => implode("\r\n", $cabecalhos),
        'timeout' => 8,
        'ignore_errors' => true,
        'follow_location' => 0,
    ]]);
    $corpo = @file_get_contents($url, false, $contexto);
    if (isset($http_response_header[0]) && preg_match('#\s(\d{3})\s#', $http_response_header[0], $m) === 1) {
        $statusGoogle = (int) $m[1];
    }
}

if ($corpo === false || $statusGoogle === 0) {
    registrar_log('Blogger: sem resposta do serviço.');
    responder_json(502, ['erro' => 'servico_indisponivel']);
}
if ($statusGoogle === 404) {
    responder_json(404, ['erro' => 'blog_nao_encontrado']);
}
if ($statusGoogle !== 200) {
    // O texto de erro do Google não é repassado ao visitante (pode citar detalhes da chave).
    registrar_log('Blogger: o serviço respondeu HTTP ' . $statusGoogle . '.');
    responder_json($statusGoogle === 429 ? 429 : 502, ['erro' => $statusGoogle === 429 ? 'cota_excedida' : 'api_recusou']);
}

$dados = json_decode((string) $corpo, true);
if (!is_array($dados)) {
    registrar_log('Blogger: resposta não era JSON válido.');
    responder_json(502, ['erro' => 'resposta_invalida']);
}
echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
