<?php
// Protege páginas administrativas: exige sessão válida (ou cookie "Lembrar-me" válido).
require_once __DIR__ . '/../configuracao/autenticacao.php';
iniciar_sessao_segura();
enviar_cabecalhos_sem_cache();
require_once __DIR__ . '/../configuracao/conexao.php';

if (isset($_SESSION['usuario_id'])) {
    $ultima = (int) ($_SESSION['ultima_atividade'] ?? 0);
    if ($ultima > 0 && (time() - $ultima) <= sessao_inatividade_segundos()) {
        $_SESSION['ultima_atividade'] = time();
        return; // sessão válida e ativa: segue para a página
    }
    // Ficou tempo demais parado: encerra a sessão (o "Lembrar-me", se existir, ainda é tentado abaixo).
    encerrar_sessao_local();
    iniciar_sessao_segura();
}

$usuario = lembrar_autenticar($pdo); // valida e rotaciona o token
if ($usuario !== null) {
    iniciar_login($usuario); // novo ID de sessão
    return;
}

redirecionar('../autenticacao/entrar.php');
