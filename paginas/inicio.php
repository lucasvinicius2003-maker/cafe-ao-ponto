    <!-- <main> envolve o conteúdo principal e deve aparecer uma vez por página. -->
    <main>
        <!-- Carrossel Bootstrap: data-bs-ride inicia sozinho e interval usa milissegundos. -->
        <div class="banner-carousel" id="inicio">
            <div id="carouselCafeAoPonto" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" aria-label="Banner principal com fotos do Café ao Ponto">
                <!-- Botões indicadores; data-bs-slide-to começa a contar em zero. -->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselCafeAoPonto" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1 - Café especial"></button>
                    <button type="button" data-bs-target="#carouselCafeAoPonto" data-bs-slide-to="1" aria-label="Slide 2 - Ambiente acolhedor"></button>
                    <button type="button" data-bs-target="#carouselCafeAoPonto" data-bs-slide-to="2" aria-label="Slide 3 - Gastronomia artesanal"></button>
                </div>

                <!-- carousel-inner agrupa slides; "active" define o primeiro visível. -->
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1512568400610-62da28bc8a13?auto=format&fit=crop&w=1800&q=80" class="d-block w-100 carousel-imagem" alt="Xícara de café com latte art cercada de grãos torrados">
                        <div class="carousel-caption">
                            <h1>Sabor que acolhe,<br><span class="titulo-destaque">seu momento, no ponto certo.</span></h1>
                            <p>Grãos selecionados, preparo artesanal e uma atmosfera vintage pensada para desacelerar o seu dia.</p>
                            <div class="carousel-botoes">
                                <a href="<?php echo $urlBase; ?>paginas/cardapio.php" class="botao-link">Ver cardápio</a>
                                <a href="<?php echo $urlBase; ?>paginas/loja.php" class="botao-link botao-contorno">Faça seu pedido</a>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?auto=format&fit=crop&w=1800&q=80" class="d-block w-100 carousel-imagem" alt="Interior aconchegante de cafeteria com mesas de madeira">
                        <div class="carousel-caption">
                            <h1>Um refúgio urbano<br><span class="titulo-destaque">com charme artesanal.</span></h1>
                            <p>Ambiente vintage e elegante para encontros, trabalho, pausas especiais e boas conversas.</p>
                            <div class="carousel-botoes">
                                <a href="<?php echo $urlBase; ?>paginas/sobre.php" class="botao-link">Nossa história</a>
                                <a href="<?php echo $urlBase; ?>paginas/contato.php" class="botao-link botao-contorno">Reservar mesa</a>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=1800&q=80" class="d-block w-100 carousel-imagem" alt="Prato artesanal servido em mesa elegante">
                        <div class="carousel-caption">
                            <h1>Café, pratos e doces<br><span class="titulo-destaque">feitos com cuidado.</span></h1>
                            <p>Receitas frescas, ingredientes selecionados e apresentação elegante em cada detalhe.</p>
                            <div class="carousel-botoes">
                                <a href="<?php echo $urlBase; ?>paginas/cardapio.php" class="botao-link">Explorar sabores</a>
                                <a href="<?php echo $urlBase; ?>paginas/loja.php" class="botao-link botao-contorno">Comprar agora</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Controles anterior/próximo apontam para o id do carrossel. -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselCafeAoPonto" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Slide anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselCafeAoPonto" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Próximo slide</span>
                </button>
            </div>
        </div>

        <!-- SVG decorativo; aria-hidden evita leitura desnecessária por leitor de tela. -->
        <svg class="hero-wave" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true">
            <path opacity="0.34" d="M0,54 C190,96 360,12 590,46 C820,80 1040,98 1440,32 L1440,110 L0,110 Z"></path>
            <path d="M0,70 C210,108 410,30 660,58 C930,88 1150,78 1440,42 L1440,110 L0,110 Z"></path>
        </svg>

        <!-- <section> divide assuntos; <article> representa cada item independente. -->
        <section class="home-secao destaques">
            <div class="secao-cabecalho">
                <span class="rotulo-secao">Destaques</span>
                <h2 class="titulo-secao">Uma experiência completa de cafeteria artesanal.</h2>
            </div>
            <div class="destaques-grade">
                <article class="destaque-item">
                    <img src="https://images.unsplash.com/photo-1580933073521-dc49ac0d4e6a?auto=format&fit=crop&w=700&q=80" alt="Grãos de café torrados">
                    <div class="destaque-conteudo"><h3>Grãos selecionados</h3><p>Torras aromáticas e preparo cuidadoso para uma xícara intensa.</p></div>
                </article>
                <article class="destaque-item">
                    <img src="https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=700&q=80" alt="Sobremesa artesanal tiramisu">
                    <div class="destaque-conteudo"><h3>Doces artesanais</h3><p>Sobremesas cremosas, frescas e equilibradas para acompanhar seu café.</p></div>
                </article>
                <article class="destaque-item">
                    <img src="https://images.unsplash.com/photo-1511081692775-05d0f180a065?auto=format&fit=crop&w=700&q=80" alt="Interior elegante de cafeteria tradicional">
                    <div class="destaque-conteudo"><h3>Ambiente acolhedor</h3><p>Luz suave, madeira e atmosfera vintage perfeita para ficar mais um pouco.</p></div>
                </article>
                <article class="destaque-item">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=700&q=80" alt="Barista preparando café">
                    <div class="destaque-conteudo"><h3>Atendimento atencioso</h3><p>Detalhes pensados para transformar uma pausa em ritual.</p></div>
                </article>
            </div>
        </section>

        <!-- Benefícios da cafeteria. -->
        <section class="home-secao beneficios">
            <div class="secao-cabecalho">
                <span class="rotulo-secao">Benefícios</span>
                <h2 class="titulo-secao">Qualidade, conforto e sabor em cada visita.</h2>
            </div>
            <div class="beneficios-grade">
                <article class="beneficio-item"><span class="beneficio-icone"><svg viewBox="0 0 24 24"><path d="M4 15c0-5 3-8 3-11 3 2 5 6 3 9 3-1 5 1 5 4a6 6 0 0 1-11-2Z"/></svg></span><h3>Torra artesanal</h3><p>Perfis de sabor marcantes, com notas equilibradas e aroma persistente.</p></article>
                <article class="beneficio-item"><span class="beneficio-icone"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.5-9A5 5 0 0 1 12 6a5 5 0 0 1 9.5 5c-2.5 4.6-9.5 9-9.5 9Z"/></svg></span><h3>Receitas autorais</h3><p>Clássicos de cafeteria com preparo artesanal e ingredientes selecionados.</p></article>
                <article class="beneficio-item"><span class="beneficio-icone"><svg viewBox="0 0 24 24"><path d="M5 20c8 0 14-6 14-14 0 0-11-2-14 8-1 3-1 4 0 6Z"/><path d="M5 20c1-4 3-7 6-9"/></svg></span><h3>Espaço confortável</h3><p>Ideal para encontros, pausas de trabalho, família e momentos especiais.</p></article>
            </div>
        </section>

        <!-- Produtos em destaque; <span> serve para textos curtos sem criar bloco. -->
        <section class="home-secao produtos-home-secao">
            <div class="secao-cabecalho">
                <span class="rotulo-secao">Produtos</span>
                <h2 class="titulo-secao">Favoritos da casa.</h2>
            </div>
            <div class="produtos-grade">
                <article class="produto-home"><img src="https://images.unsplash.com/photo-1558416165-5fb04b79b0e7?auto=format&fit=crop&w=700&q=80" alt="Espresso da casa"><div class="produto-home-conteudo"><h3>Espresso da Casa</h3><p>Encorpado, aromático e finalizado na hora.</p><span class="produto-preco">R$ 8,90</span></div></article>
                <article class="produto-home"><img src="https://images.unsplash.com/photo-1497636577773-f1231844b336?auto=format&fit=crop&w=700&q=80" alt="Cappuccino cremoso"><div class="produto-home-conteudo"><h3>Cappuccino Cremoso</h3><p>Espuma aveludada e equilíbrio perfeito.</p><span class="produto-preco">R$ 12,50</span></div></article>
                <article class="produto-home"><img src="https://images.unsplash.com/photo-1603532648955-039310d9ed75?auto=format&fit=crop&w=700&q=80" alt="Cupcake artesanal"><div class="produto-home-conteudo"><h3>Cupcake de Chocolate</h3><p>Massa macia e cobertura cremosa.</p><span class="produto-preco">R$ 10,90</span></div></article>
            </div>
        </section>

        <!-- Depoimentos de clientes. -->
        <section class="home-secao depoimentos">
            <div class="secao-cabecalho">
                <span class="rotulo-secao">Depoimentos</span>
                <h2 class="titulo-secao">Quem visita sempre volta.</h2>
            </div>
            <div class="depoimentos-grade">
                <article class="depoimento-card"><p>“O ambiente é lindo, o café é impecável e o atendimento faz diferença.”</p><strong>Marina S.</strong></article>
                <article class="depoimento-card"><p>“Meu lugar favorito para uma pausa tranquila. Tudo tem muito capricho.”</p><strong>Rafael M.</strong></article>
                <article class="depoimento-card"><p>“Os cafés, pratos e sobremesas têm um sabor artesanal inesquecível.”</p><strong>Camila R.</strong></article>
            </div>
        </section>

        <!-- CTA significa chamada para ação: direciona o visitante para a loja. -->
        <section class="home-secao cta-home">
            <div>
                <img src="<?php echo $urlBase; ?>recursos/imagens/logo-cafe-ao-ponto.jpg" alt="Logotipo oficial Café ao Ponto — Seu momento, no ponto certo." class="cta-home-logo">
                <span class="rotulo-secao">Pedido especial</span>
                <h2>Leve o sabor do Café ao Ponto para o seu momento.</h2>
                <p>Escolha cafés, doces e pratos selecionados na nossa loja e receba tudo com o cuidado da casa.</p>
                <a href="<?php echo $urlBase; ?>paginas/loja.php" class="botao-link">Fazer pedido</a>
            </div>
            <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80" alt="Café servido em mesa elegante">
        </section>
    </main>
