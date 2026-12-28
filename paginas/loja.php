<?php
$urlBase         = '../';
$tituloPagina    = 'Loja - Café ao Ponto';
$descricaoPagina = 'Peça cafés especiais, doces e pratos artesanais do Café ao Ponto pelo formulário de contato (projeto demonstrativo).';
$cssPagina       = 'loja.css';
$classeBody      = 'tem-dock';
// require inclui arquivos obrigatórios; __DIR__ representa a pasta atual.
require __DIR__ . '/../componentes/cabecalho.php'; // Inclui o começo da página.
require __DIR__ . '/../componentes/menu.php';      // Inclui o menu compartilhado.
?>

    <header class="page-header">
        <h1>Loja Café ao Ponto</h1>
        <p>Escolha seus cafés, doces e pratos favoritos para levar a experiência da casa com você.</p>
    </header>

    <main>
        <section class="loja-secao">
            <div class="secao-cabecalho">
                <span class="rotulo-secao">Faça seu pedido</span>
                <h2 class="titulo-secao">Produtos selecionados da casa.</h2>
            </div>

            <div class="loja-grade">
                <article class="loja-produto"><img src="https://images.unsplash.com/photo-1580933073521-dc49ac0d4e6a?auto=format&fit=crop&w=700&q=80" alt="Pacote de grãos de café"><div class="loja-produto-corpo"><h3>Grãos Especiais 250g</h3><p>Blend encorpado com notas de chocolate e caramelo.</p><span class="loja-preco">R$ 34,90</span><a href="contato.php" class="produto-comprar">Comprar</a></div></article>
                <article class="loja-produto"><img src="https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=700&q=80" alt="Cappuccino cremoso"><div class="loja-produto-corpo"><h3>Cappuccino da Casa</h3><p>Bebida cremosa preparada com espresso fresco.</p><span class="loja-preco">R$ 12,50</span><a href="contato.php" class="produto-comprar">Comprar</a></div></article>
                <article class="loja-produto"><img src="https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=700&q=80" alt="Tiramisu"><div class="loja-produto-corpo"><h3>Tiramisu da Casa</h3><p>Sobremesa clássica com café, mascarpone e cacau.</p><span class="loja-preco">R$ 17,90</span><a href="contato.php" class="produto-comprar">Comprar</a></div></article>
                <article class="loja-produto"><img src="https://images.unsplash.com/photo-1623334044303-241021148842?auto=format&fit=crop&w=700&q=80" alt="Croissant"><div class="loja-produto-corpo"><h3>Croissant Amanteigado</h3><p>Massa folhada leve, crocante e assada no dia.</p><span class="loja-preco">R$ 11,90</span><a href="contato.php" class="produto-comprar">Comprar</a></div></article>
                <article class="loja-produto"><img src="https://images.unsplash.com/photo-1598866594230-a7c12756260f?auto=format&fit=crop&w=700&q=80" alt="Fettuccine ao molho pomodoro"><div class="loja-produto-corpo"><h3>Fettuccine Pomodoro</h3><p>Massa fresca com molho de tomate artesanal.</p><span class="loja-preco">R$ 32,90</span><a href="contato.php" class="produto-comprar">Comprar</a></div></article>
                <article class="loja-produto"><img src="https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=700&q=80" alt="Cupcake"><div class="loja-produto-corpo"><h3>Kit Doces da Casa</h3><p>Seleção de cupcakes e sobremesas para compartilhar.</p><span class="loja-preco">R$ 42,90</span><a href="contato.php" class="produto-comprar">Comprar</a></div></article>
            </div>

            <div class="loja-banner">
                <div>
                    <span class="rotulo-secao">Encomendas</span>
                    <h2>Pedidos especiais para encontros, reuniões e eventos.</h2>
                    <p>Monte uma seleção personalizada com cafés, doces e pratos da casa pelo formulário de contato.</p>
                    <a href="contato.php" class="botao-link">Ir para o formulário de contato</a>
                </div>
                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80" alt="Barista preparando pedido de café">
            </div>
        </section>
    </main>

<?php
require __DIR__ . '/../componentes/rodape.php'; // Inclui o rodapé compartilhado.
?>
    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
