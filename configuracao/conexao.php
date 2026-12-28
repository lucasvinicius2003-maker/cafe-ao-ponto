<?php
// Conexão com o MySQL via PDO. As credenciais vêm do arquivo .env (fora do Git) ou de
// variáveis de ambiente — nunca escritas aqui. Use um usuário EXCLUSIVO da aplicação com
// o mínimo de permissões (veja configuracao/usuario_mysql.sql e o README).
require_once __DIR__ . '/seguranca.php';

$servidor     = ambiente('DB_HOST', 'localhost');
$portaBanco   = ambiente('DB_PORTA', '3306');
$nomeBanco    = ambiente('DB_NOME', 'cafe_ao_ponto');
$usuarioBanco = ambiente('DB_USUARIO');
$senhaBanco   = ambiente('DB_SENHA', '');

if ($usuarioBanco === null || $usuarioBanco === '') {
    registrar_log('Configuração ausente: defina DB_USUARIO no arquivo .env (veja .env.example).');
    responder_erro_interno();
}
if (strtolower($usuarioBanco) === 'root' && ambiente_producao()) {
    registrar_log('O usuário "root" do MySQL não é permitido em produção. Use um usuário exclusivo da aplicação.');
    responder_erro_interno();
}

$dsn = "mysql:host={$servidor};port={$portaBanco};dbname={$nomeBanco};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $usuarioBanco, $senhaBanco, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false, // prepared statements reais no MySQL
    ]);
} catch (PDOException $erro) {
    // O detalhe técnico vai só para o log protegido; o visitante vê uma mensagem amigável.
    registrar_log('Falha na conexão com o banco (' . $erro->getCode() . ').');
    responder_erro_interno();
}
