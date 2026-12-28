<?php
// ============================================================================
// Cria o PRIMEIRO administrador do Café ao Ponto. Só funciona pelo TERMINAL (CLI).
//   php ferramentas/criar_primeiro_admin.php
// A senha é digitada de forma oculta e NUNCA fica escrita em arquivo. Se já existir
// um administrador, o script recusa e não altera nada.
// ============================================================================
if (PHP_SAPI !== 'cli') {
    http_response_code(404); // pelo navegador, este arquivo "não existe"
    exit;
}

require_once __DIR__ . '/../configuracao/autenticacao.php';

function saida(string $texto): void
{
    fwrite(STDOUT, $texto . PHP_EOL);
}

function falhar(string $texto, int $codigo = 1): never
{
    fwrite(STDERR, 'ERRO: ' . $texto . PHP_EOL);
    exit($codigo);
}

function ler_linha(string $pergunta): string
{
    fwrite(STDOUT, $pergunta);
    $linha = fgets(STDIN);
    return $linha === false ? '' : trim($linha);
}

// Lê a senha sem mostrar o que é digitado.
function ler_senha_oculta(string $pergunta): string
{
    fwrite(STDOUT, $pergunta);
    $terminalInterativo = function_exists('stream_isatty') && stream_isatty(STDIN);

    if (!$terminalInterativo) {
        // Entrada vinda de um pipe (automação): lê a linha normalmente.
        $linha = fgets(STDIN);
        fwrite(STDOUT, PHP_EOL);
        return $linha === false ? '' : rtrim($linha, "\r\n");
    }

    if (PHP_OS_FAMILY === 'Windows') {
        $comando = 'powershell -NoProfile -Command "$s = Read-Host -AsSecureString; '
            . '$b = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($s); '
            . '[Runtime.InteropServices.Marshal]::PtrToStringAuto($b)"';
        $senha = rtrim((string) shell_exec($comando), "\r\n");
        fwrite(STDOUT, PHP_EOL);
        if ($senha === '') {
            falhar('Não foi possível ler a senha de forma oculta neste terminal (ou ela veio vazia).');
        }
        return $senha;
    }

    shell_exec('stty -echo');
    register_shutdown_function(static function (): void {
        shell_exec('stty echo'); // garante que o terminal volte ao normal
    });
    $linha = fgets(STDIN);
    shell_exec('stty echo');
    fwrite(STDOUT, PHP_EOL);
    return $linha === false ? '' : rtrim($linha, "\r\n");
}

saida('=== Café ao Ponto: criar o primeiro administrador ===');

// Conexão: usa DB_CLI_* se existir (usuário só para este script); senão DB_USUARIO.
$usuarioBanco = ambiente('DB_CLI_USUARIO') ?: ambiente('DB_USUARIO');
$senhaBanco = ambiente('DB_CLI_USUARIO') ? (string) ambiente('DB_CLI_SENHA', '') : (string) ambiente('DB_SENHA', '');
if ($usuarioBanco === null || $usuarioBanco === '') {
    falhar('Configure o arquivo .env (veja .env.example): faltam DB_USUARIO (ou DB_CLI_USUARIO).');
}
$dsn = 'mysql:host=' . ambiente('DB_HOST', 'localhost') . ';port=' . ambiente('DB_PORTA', '3306')
    . ';dbname=' . ambiente('DB_NOME', 'cafe_ao_ponto') . ';charset=utf8mb4';
try {
    $pdo = new PDO($dsn, $usuarioBanco, $senhaBanco, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $erro) {
    registrar_log('CLI: falha de conexão (' . $erro->getCode() . ').');
    falhar('Não foi possível conectar ao banco. Confira o .env e se o MySQL está ligado.');
}

// Já existe administrador de verdade? (hashes válidos começam com "$"; o texto de exemplo
// antigo "SUBSTITUA_PELO_HASH_GERADO" não conta, pois essa conta nunca conseguiu entrar.)
$total = (int) $pdo->query("SELECT COUNT(*) FROM usuarios WHERE senha_hash LIKE '$%'")->fetchColumn();
if ($total > 0) {
    falhar('Já existe um administrador cadastrado. Nada foi alterado.', 2);
}

$nome = $argv[1] ?? '';
$email = $argv[2] ?? '';
if ($nome === '') {
    $nome = ler_linha('Nome do administrador: ');
}
if ($email === '') {
    $email = ler_linha('E-mail do administrador: ');
}
$nome = trim($nome);
$email = trim($email);
if (mb_strlen($nome, 'UTF-8') < 2 || mb_strlen($nome, 'UTF-8') > 100) {
    falhar('O nome deve ter entre 2 e 100 caracteres.');
}
if (strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    falhar('E-mail inválido.');
}

$senha = ler_senha_oculta('Senha (mínimo ' . SENHA_MIN . ' caracteres, não aparece na tela): ');
$confirmacao = ler_senha_oculta('Repita a senha: ');
if (!hash_equals($senha, $confirmacao)) {
    falhar('As senhas não conferem.');
}
$problemas = validar_senha_nova($senha, $email);
if ($problemas !== []) {
    falhar(implode(' ', $problemas));
}

$hash = password_hash($senha, PASSWORD_DEFAULT);
unset($senha, $confirmacao);

try {
    $existente = $pdo->prepare('SELECT id FROM usuarios WHERE email = :e');
    $existente->execute(['e' => $email]);
    $linha = $existente->fetch();
    if ($linha) {
        // Conta antiga criada com o hash de exemplo: ativa com a senha nova.
        $pdo->prepare('UPDATE usuarios SET nome = :n, senha_hash = :h WHERE id = :id')
            ->execute(['n' => $nome, 'h' => $hash, 'id' => $linha['id']]);
    } else {
        $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (:n, :e, :h)')
            ->execute(['n' => $nome, 'e' => $email, 'h' => $hash]);
    }
} catch (PDOException $erro) {
    registrar_log('CLI: falha ao gravar administrador (' . $erro->getCode() . ').');
    falhar('Não foi possível gravar o administrador. Verifique as permissões do usuário do banco.');
}

saida('Administrador criado com sucesso. Agora você pode entrar em autenticacao/entrar.php.');
saida('Dica: se usou o usuário temporário "cafe_cli", remova-o: DROP USER \'cafe_cli\'@\'localhost\';');
exit(0);
