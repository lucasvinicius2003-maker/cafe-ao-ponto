<?php
    $urlBase         = '../';
    $tituloPagina    = 'Cardápio - Café ao Ponto';
    $descricaoPagina = 'Conheça o cardápio do Café ao Ponto: cafés especiais, lanches artesanais, almoço e sobremesas.';
    $cssPagina       = 'cardapio.css';
    $classeBody      = 'tem-dock';
// require inclui arquivos obrigatórios; se algum não existir, o PHP interrompe a execução.
require __DIR__ . '/../componentes/cabecalho.php'; // "../" volta uma pasta.
require __DIR__ . '/../componentes/menu.php';      // Reaproveita o menu do site.
?>

    <header class="page-header">
        <h1>Nosso Cardápio</h1>
        <p>Cafés especiais, lanches, pratos e sobremesas preparados todos os dias com ingredientes selecionados.</p>
    </header>

    <main>
        <section id="cardapio" class="pagina-cardapio">
            <div class="cardapio-tabs" aria-label="Categorias do cardápio">
                <a href="#cafes" class="cardapio-tab">Cafés</a>
                <a href="#lanches" class="cardapio-tab">Lanches</a>
                <a href="#almoco" class="cardapio-tab">Almoço</a>
                <a href="#sobremesas" class="cardapio-tab">Sobremesas</a>
            </div>

            <div class="cardapio-categoria" id="cafes">
                <h3 class="cardapio-categoria-titulo"><svg viewBox="0 0 24 24"><path d="M4 8h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V8Z"/><path d="M17 9h1.5a2.5 2.5 0 0 1 0 5H17"/><path d="M7 3.5c-.8.8-.8 1.7 0 2.5M11 3.5c-.8.8-.8 1.7 0 2.5"/></svg>Cafés</h3>
                <div class="cardapio-grade">
                    <article><img src="https://images.unsplash.com/photo-1558416165-5fb04b79b0e7?auto=format&fit=crop&w=700&q=80" alt="Xícaras de espresso"><h3>Espresso da Casa</h3><p>Espresso encorpado e aromático, preparado na hora.</p><p>R$ 8,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=700&q=80" alt="Cappuccino cremoso"><h3>Cappuccino Cremoso</h3><p>Café espresso com leite vaporizado e espuma aveludada.</p><p>R$ 12,50</p></article>
                    <article><img src="https://images.unsplash.com/photo-1512568400610-62da28bc8a13?auto=format&fit=crop&w=700&q=80" alt="Latte com latte art"><h3>Latte Macchiato</h3><p>Leite vaporizado manchado com espresso, suave e elegante.</p><p>R$ 13,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=700&q=80" alt="Café coado"><h3>Café Coado Especial</h3><p>Método tradicional com grãos moídos na hora.</p><p>R$ 9,90</p></article>
                </div>
            </div>

            <div class="cardapio-categoria" id="lanches">
                <h3 class="cardapio-categoria-titulo"><svg viewBox="0 0 24 24"><path d="M4 12h16"/><path d="M5 12a7 7 0 0 1 14 0"/><path d="M3 12h18l-1.5 6a2 2 0 0 1-2 1.6H6.5a2 2 0 0 1-2-1.6Z"/></svg>Lanches</h3>
                <div class="cardapio-grade">
                    <article><img src="https://images.unsplash.com/photo-1623334044303-241021148842?auto=format&fit=crop&w=700&q=80" alt="Croissants"><h3>Croissant Amanteigado</h3><p>Massa folhada crocante por fora e macia por dentro.</p><p>R$ 11,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1483695028939-5bb13f8648b0?auto=format&fit=crop&w=700&q=80" alt="Pães e salgados"><h3>Seleção de Pães & Frios</h3><p>Tábua com pães artesanais, queijos e frios selecionados.</p><p>R$ 18,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=700&q=80" alt="Sanduíche artesanal"><h3>Panini da Casa</h3><p>Pão tostado, queijo, tomate e ervas frescas.</p><p>R$ 16,90</p></article>
                </div>
            </div>

            <div class="cardapio-categoria" id="almoco">
                <h3 class="cardapio-categoria-titulo"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>Almoço</h3>
                <div class="cardapio-grade">
                    <article><img src="https://images.unsplash.com/photo-1598866594230-a7c12756260f?auto=format&fit=crop&w=700&q=80" alt="Massa ao molho de tomate"><h3>Fettuccine ao Pomodoro</h3><p>Massa fresca ao molho de tomate artesanal e manjericão.</p><p>R$ 32,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1546549032-9571cd6b27df?auto=format&fit=crop&w=700&q=80" alt="Talharim com ervas"><h3>Talharim com Ervas</h3><p>Finalizado com manteiga, ervas finas e parmesão.</p><p>R$ 29,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=700&q=80" alt="Prato de massa artesanal"><h3>Ravioli Cremoso</h3><p>Massa recheada com molho leve e toque de café.</p><p>R$ 36,90</p></article>
                </div>
            </div>

            <div class="cardapio-categoria" id="sobremesas">
                <h3 class="cardapio-categoria-titulo"><svg viewBox="0 0 24 24"><path d="M4 21h16"/><path d="M6 21c0-6 2-9 6-9s6 3 6 9"/><path d="M9 8c0-2 1.5-4 3-4s3 2 3 4"/></svg>Sobremesas</h3>
                <div class="cardapio-grade">
                    <article><img src="https://images.unsplash.com/photo-1509365465985-25d11c17e812?auto=format&fit=crop&w=700&q=80" alt="Affogato"><h3>Affogato</h3><p>Sorvete de baunilha com um shot de espresso quente.</p><p>R$ 15,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=700&q=80" alt="Cupcake"><h3>Cupcake de Chocolate</h3><p>Bolinho macio com cobertura cremosa.</p><p>R$ 10,90</p></article>
                    <article><img src="https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=700&q=80" alt="Tiramisu"><h3>Tiramisu da Casa</h3><p>Camadas de café, mascarpone e cacau.</p><p>R$ 17,90</p></article>
                </div>
            </div>
        </section>
    </main>

<?php
require __DIR__ . '/../componentes/rodape.php'; // Inclui o rodapé compartilhado.
?>
    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
