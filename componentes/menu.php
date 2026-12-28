<?php
$urlBase = $urlBase ?? '';
?>
    <header class="site-header">
        <a href="<?php echo $urlBase; ?>index.php" class="site-logo" aria-label="Café ao Ponto - ir para a página inicial">
            <span class="site-logo-icone">
                <img src="<?php echo $urlBase; ?>recursos/imagens/mascote-cafe-ao-ponto.png" alt="Mascote Café ao Ponto" class="site-logo-mascote">
            </span>
            <span>
                <strong>Café ao Ponto</strong>
                <small>Seu momento, no ponto certo.</small>
            </span>
        </a>

        <!--
            <nav>: área semântica que reúne os links principais de navegação.
            class="site-nav": nome usado pelo CSS/JavaScript para estilizar ou localizar este menu.
            aria-label: explica aos leitores de tela qual é a finalidade desta navegação.
        -->
        <nav class="site-nav" aria-label="Navegacao principal">
            <a href="<?php echo $urlBase; ?>index.php" class="dock-item">Início</a>
            <a href="<?php echo $urlBase; ?>paginas/cardapio.php" class="dock-item">Cardápio</a>
            <a href="<?php echo $urlBase; ?>paginas/sobre.php" class="dock-item">Sobre</a>
            <a href="<?php echo $urlBase; ?>paginas/loja.php" class="dock-item">Loja</a>
            <a href="<?php echo $urlBase; ?>blog/index.php" class="dock-item">Blog</a>
            <a href="<?php echo $urlBase; ?>paginas/contato.php" class="dock-item">Contato</a>
        </nav><!-- Fecha a área de navegação aberta em <nav>. -->

        <div class="site-header-acoes">
            <a href="<?php echo $urlBase; ?>autenticacao/entrar.php" class="site-header-login">
                Entrar
            </a>
            <a href="<?php echo $urlBase; ?>paginas/loja.php" class="site-header-cta">Faça seu pedido</a>
        </div>
    </header>
