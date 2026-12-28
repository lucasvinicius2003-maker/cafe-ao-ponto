<?php
// require inclui um arquivo obrigatório; aqui ele protege o painel contra acesso sem login.
require __DIR__ . "/../componentes/verificar_sessao.php";

// Caminho-base volta uma pasta porque este arquivo está em /administracao.
$urlBase   = '../';
// Estas variáveis personalizam o componente cabecalho.php.
$tituloPagina    = 'Painel Administrativo - Café ao Ponto';
$descricaoPagina = 'Área administrativa do Café ao Ponto.';
$cssPagina       = 'administracao.css';
$classeBody      = 'tem-dock';
require __DIR__ . '/../componentes/cabecalho.php'; // Inclui o começo da página.
require __DIR__ . '/../componentes/menu.php';      // Inclui o menu compartilhado.
?>

    <header class="page-header">
        <h1>Café ao Ponto</h1>
        <p>Seu momento, no ponto certo.</p>
        <form action="../autenticacao/sair.php" method="POST" class="painel-sair-form">
            <?php echo csrf_campo(); ?>
            <button type="submit" class="painel-sair">Sair (Logout)</button>
        </form>
    </header>

    <main class="painel-conteudo">
        <h1>Bem-vindo ao Painel Administrativo</h1>
        <!-- htmlspecialchars exibe os dados da sessão como texto seguro. -->
        <p>Usuário logado: <strong><?php echo escapar_html($_SESSION["usuario_nome"]); ?></strong> (<?php echo escapar_html($_SESSION["usuario_email"]); ?>)</p>
        <p>Área destinada à administração do site Café ao Ponto.</p>
    </main>

    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
