<?php
// Recebe o formulário de login. Só aceita POST, exige token CSRF e limita tentativas.
require_once __DIR__ . '/../configuracao/autenticacao.php';
iniciar_sessao_segura();
enviar_cabecalhos_sem_cache();
exigir_metodo('POST');
require_once __DIR__ . '/../configuracao/conexao.php';

if (!csrf_valido($_POST['csrf_token'] ?? null)) {
    redirecionar('entrar.php?erro=csrf');
}

$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
$senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
$lembrarMe = isset($_POST['lembrar']);

// Entrada vazia, e-mail inválido ou valores absurdamente grandes: erro genérico.
if ($email === '' || $senha === '' || strlen($email) > 150 || strlen($senha) > 4096
    || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    redirecionar('entrar.php?erro=1');
}

// Bloqueio temporário após muitas falhas (vale para qualquer e-mail, existente ou não).
if (login_bloqueado($pdo, $email)) {
    redirecionar('entrar.php?erro=bloqueado');
}

$consulta = $pdo->prepare('SELECT id, nome, email, senha_hash FROM usuarios WHERE email = :email');
$consulta->execute(['email' => $email]);
$usuario = $consulta->fetch();

// Sempre executa password_verify (com hash fictício se a conta não existe): mesmo tempo, mesma resposta.
$hashParaVerificar = $usuario ? (string) $usuario['senha_hash'] : HASH_FICTICIO;
$senhaCorreta = password_verify($senha, $hashParaVerificar);

if (!$usuario || !$senhaCorreta) {
    registrar_falha_login($pdo, $email);
    redirecionar('entrar.php?erro=1');
}

// Se o algoritmo/custo padrão do PHP evoluiu, atualiza o hash guardado.
if (password_needs_rehash((string) $usuario['senha_hash'], PASSWORD_DEFAULT)) {
    $atualizar = $pdo->prepare('UPDATE usuarios SET senha_hash = :h WHERE id = :id');
    $atualizar->execute(['h' => password_hash($senha, PASSWORD_DEFAULT), 'id' => $usuario['id']]);
}

limpar_falhas_login($pdo, $email);
iniciar_login($usuario); // regenera o ID da sessão
lembrar_limpar_expirados($pdo);

if ($lembrarMe) {
    lembrar_emitir($pdo, (int) $usuario['id']);
} else {
    lembrar_limpar_cookies();
}

redirecionar('../administracao/painel.php');
