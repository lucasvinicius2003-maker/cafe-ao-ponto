<?php
// Carrega as configurações do arquivo .env (na raiz do projeto) e de variáveis
// de ambiente reais do servidor. NENHUMA senha ou chave fica escrita no código.
// O arquivo .env NÃO vai para o GitHub (veja o .gitignore). Use o modelo .env.example.

if (!function_exists('ambiente')) {

    function ambiente_carregar_arquivo(): array
    {
        static $valores = null;
        if ($valores !== null) {
            return $valores;
        }
        $valores = [];
        $arquivo = dirname(__DIR__) . '/.env';
        if (!is_file($arquivo) || !is_readable($arquivo)) {
            return $valores;
        }
        foreach (file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linha) {
            $linha = trim($linha);
            if ($linha === '' || $linha[0] === '#' || !str_contains($linha, '=')) {
                continue;
            }
            [$chave, $valor] = explode('=', $linha, 2);
            $chave = trim($chave);
            $valor = trim($valor);
            // Remove aspas simples ou duplas ao redor do valor.
            if (strlen($valor) >= 2 && ($valor[0] === '"' || $valor[0] === "'") && $valor[-1] === $valor[0]) {
                $valor = substr($valor, 1, -1);
            }
            if (preg_match('/^[A-Z][A-Z0-9_]*$/', $chave) === 1) {
                $valores[$chave] = $valor;
            }
        }
        return $valores;
    }

    // Retorna o valor de uma configuração. Variável de ambiente real tem prioridade sobre o .env.
    function ambiente(string $chave, ?string $padrao = null): ?string
    {
        $real = getenv($chave);
        if ($real !== false && $real !== '') {
            return $real;
        }
        $arquivo = ambiente_carregar_arquivo();
        if (isset($arquivo[$chave]) && $arquivo[$chave] !== '') {
            return $arquivo[$chave];
        }
        return $padrao;
    }

    // Por segurança, o padrão é PRODUÇÃO. Para desenvolvimento local use APP_ENV=local no .env.
    function ambiente_producao(): bool
    {
        return strtolower((string) ambiente('APP_ENV', 'production')) !== 'local';
    }
}
