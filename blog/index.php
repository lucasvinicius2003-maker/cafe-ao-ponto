<?php
// Variáveis consumidas pelo cabeçalho compartilhado.
$urlBase         = '../'; // Volta da pasta /blog para a raiz.
$tituloPagina    = 'Blog - Café ao Ponto';
$descricaoPagina = 'Histórias, receitas, dicas de preparo e bastidores do Café ao Ponto.';
$classeBody      = 'tem-dock';
$cspImagensHttps = true; // as imagens das postagens vêm do Blogger (qualquer host HTTPS): CSP mais flexível só aqui.
$conteudoHead    = '<link rel="stylesheet" href="css/blog.css">'; // CSS exclusivo do blog.

// require inclui arquivos obrigatórios; "../" volta da pasta blog para a raiz do projeto.
require __DIR__ . '/../componentes/cabecalho.php'; // Inclui o começo da página.
require __DIR__ . '/../componentes/menu.php';      // Inclui o menu compartilhado.
?>

    <main class="blog-main">
        <section class="blog-intro">
            <span class="rotulo-secao">Blog</span>
            <h2>Histórias e receitas do nosso café</h2>
            <p>Novidades da casa, dicas de preparo e bastidores do Café ao Ponto em um espaço organizado para leitura tranquila.</p>
        </section>

        <!-- role="search" informa a finalidade do formulário a tecnologias assistivas. -->
        <form id="form-busca" class="blog-busca" role="search">
            <label for="input-busca">Pesquisar no blog</label>
            <div class="blog-busca-campo">
                <input type="search" id="input-busca" name="busca" placeholder="Buscar por título ou assunto..." autocomplete="off">
                <button type="submit">
                    <span aria-hidden="true">🔍</span>
                    <span>Buscar</span>
                </button>
            </div>
        </form>

        <div class="blog-layout">
            <section class="blog-posts" aria-label="Lista de artigos do blog">
                <div id="filtro-ativo" class="filtro-ativo" hidden>
                    <span id="filtro-ativo-texto"></span>
                    <button type="button" id="botao-limpar-filtro">Limpar filtro</button>
                </div>

                <!-- O JavaScript preenche estes elementos consultando a API do Blogger. -->
                <div id="grade-posts" class="grade-posts"></div>
                <p id="mensagem-status" class="mensagem-status" role="status"></p>

                <button type="button" id="botao-carregar-mais" class="botao-carregar-mais" hidden>
                    Carregar mais posts
                </button>
            </section>

            <!-- <aside> guarda conteúdo complementar ao fluxo principal. -->
            <aside class="blog-sidebar" aria-label="Conteúdo complementar do blog">
                <section class="sidebar-bloco" aria-label="Posts recentes">
                    <h2>Posts recentes</h2>
                    <ul id="lista-recentes" class="lista-recentes"></ul>
                </section>

                <section class="sidebar-bloco" aria-label="Categorias">
                    <h2>Categorias</h2>
                    <ul id="lista-categorias" class="lista-categorias"></ul>
                </section>
            </aside>
        </div>
    </main>

<?php require __DIR__ . '/../componentes/rodape.php'; // Inclui o rodapé compartilhado. ?>
    <script src="../recursos/javascript/principal.js"></script>
    <script src="javascript/blog.js"></script>
</body>
</html>
