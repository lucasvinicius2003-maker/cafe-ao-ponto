<?php
$urlBase         = '../';
$tituloPagina    = 'Sobre - Café ao Ponto';
$descricaoPagina = 'Conheça a história do Café ao Ponto, nossa proposta vintage e artesanal e horários de atendimento.';
$cssPagina       = 'sobre.css';
$classeBody      = 'tem-dock';
// require inclui arquivos obrigatórios e evita repetir o mesmo HTML em várias páginas.
require __DIR__ . '/../componentes/cabecalho.php'; // Inclui o começo da página.
require __DIR__ . '/../componentes/menu.php';      // Inclui o menu compartilhado.
?>

    <main>
        <section class="sobre-hero">
            <img src="https://images.unsplash.com/photo-1512568400610-62da28bc8a13?auto=format&fit=crop&w=1800&q=80" alt="Xícara de café com latte art cercada de grãos de café torrados" class="sobre-hero-imagem">
            <div class="sobre-hero-conteudo">
                <p class="rotulo-secao">Sobre nós</p>
                <h1>Mais que uma cafeteria,<br><span class="titulo-destaque">seu momento, no ponto certo.</span></h1>
                <p>O Café ao Ponto nasceu da paixão pelo café especial e pela hospitalidade acolhedora, unindo estética vintage, preparo artesanal e charme em todos os momentos.</p>
            </div>
            <div class="sobre-selo">Feito com carinho em cada xícara</div>
        </section>

        <svg class="hero-wave" viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true">
            <path opacity="0.34" d="M0,54 C190,96 360,12 590,46 C820,80 1040,98 1440,32 L1440,110 L0,110 Z"></path>
            <path d="M0,70 C210,108 410,30 660,58 C930,88 1150,78 1440,42 L1440,110 L0,110 Z"></path>
        </svg>

        <section class="historia">
            <img src="https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?auto=format&fit=crop&w=900&q=80" alt="Interior aconchegante do Café ao Ponto com mesas de madeira" class="historia-imagem">

            <div class="historia-texto">
                <p class="rotulo-secao">Nossa história</p>
                <h2>Um lugar para saborear sem pressa.</h2>
                <span class="divisor-dourado" aria-hidden="true"></span>
                <p>Tudo começou com um sonho simples: criar um espaço acolhedor onde as pessoas pudessem se sentir em casa, saboreando um bom café e receitas feitas com ingredientes selecionados.</p>
                <p>Desde o início, prezamos pela qualidade dos grãos, pelo atendimento atencioso e por aquele cuidado artesanal que transforma a rotina em momentos especiais.</p>

                <div class="diferenciais-card">
                    <div class="diferencial-item"><span class="diferencial-icone"><svg viewBox="0 0 24 24"><path d="M4 15c0-5 3-8 3-11 3 2 5 6 3 9 3-1 5 1 5 4a6 6 0 0 1-11-2Z"/></svg></span><div><h3>Cafés especiais</h3><p>Grãos selecionados e torrados artesanalmente.</p></div></div>
                    <div class="diferencial-item"><span class="diferencial-icone"><svg viewBox="0 0 24 24"><path d="M8 10a4 4 0 0 1 8 0c1.7 0 3 1.3 3 3s-1.3 3-3 3H8a3 3 0 0 1 0-6Z"/><path d="M8 19h8"/></svg></span><div><h3>Receitas artesanais</h3><p>Pratos, lanches e doces com preparo fresco da casa.</p></div></div>
                    <div class="diferencial-item"><span class="diferencial-icone"><svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-9.5-9A5 5 0 0 1 12 6a5 5 0 0 1 9.5 5c-2.5 4.6-9.5 9-9.5 9Z"/></svg></span><div><h3>Acolhimento</h3><p>Atendimento próximo, gentil e cuidadoso.</p></div></div>
                    <div class="diferencial-item"><span class="diferencial-icone"><svg viewBox="0 0 24 24"><path d="M5 20c8 0 14-6 14-14 0 0-11-2-14 8-1 3-1 4 0 6Z"/><path d="M5 20c1-4 3-7 6-9"/></svg></span><div><h3>Consciência</h3><p>Escolhas responsáveis em cada detalhe da casa.</p></div></div>
                </div>
            </div>
        </section>

        <section class="faixa-numeros">
            <div class="numero-item"><span class="numero">+50</span><span class="numero-legenda">Tipos de cafés especiais</span></div>
            <div class="numero-item"><span class="numero">+80</span><span class="numero-legenda">Opções no cardápio</span></div>
            <div class="numero-item"><span class="numero">+10k</span><span class="numero-legenda">Xícaras servidas com carinho</span></div>
            <div class="numero-item"><span class="numero">100%</span><span class="numero-legenda">Preparo artesanal diário</span></div>
        </section>

        <p class="tagline-final">Seu momento, <em>no ponto certo</em>.</p>

        <section class="info-pratica">
            <div class="info-card"><h2>Horário de funcionamento</h2><p>Segunda a Sexta: 08h às 20h</p><p>Sábados: 09h às 18h</p><p>Domingos: 09h às 14h</p></div>
            <div class="info-card"><h2>Localização</h2><p>Localização demonstrativa — cafeteria fictícia criada para portfólio.</p><a href="<?php echo $urlBase; ?>paginas/cardapio.php" class="botao-link">Ver cardápio</a></div>
        </section>
    </main>

<?php
require __DIR__ . '/../componentes/rodape.php'; // Inclui o rodapé compartilhado.
?>
    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
