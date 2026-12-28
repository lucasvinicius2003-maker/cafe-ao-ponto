<?php
// Logout. Só aceita POST com token CSRF (um link/GET não consegue deslogar ninguém).
require_once __DIR__ . '/../configuracao/autenticacao.php';
iniciar_sessao_segura();
enviar_cabecalhos_sem_cache();
exigir_metodo('POST');
require_once __DIR__ . '/../configuracao/conexao.php';

// Quem não está logado só é mandado para o login (operação idempotente).
if (!isset($_SESSION['usuario_id']) && !lembrar_cookies_bem_formados()) {
    redirecionar('entrar.php');
}

if (!csrf_valido($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Requisição inválida. Volte ao painel e tente sair novamente.';
    exit;
}

encerrar_login($pdo); // apaga a sessão e todos os tokens "lembrar-me" da conta
redirecionar('entrar.php');
