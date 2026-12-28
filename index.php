<?php
// Variáveis lidas por componentes/cabecalho.php para montar esta página.
$urlBase         = ''; // Vazio porque index.php já está na raiz do projeto.
$tituloPagina    = 'Café ao Ponto — Seu momento, no ponto certo.';
$descricaoPagina = 'Café ao Ponto: cafeteria aconchegante e elegante com estética vintage, preparo artesanal, cardápio especial e pedidos online.';
$cssPagina       = 'inicio.css';
$classeBody = 'tem-dock';
// HTML extra inserido no <head>; aqui carrega o CSS do carrossel Bootstrap.
$conteudoHead = '<link rel="stylesheet" href="' . $urlBase . 'recursos/bibliotecas/bootstrap/css/bootstrap.min.css">' . "\n";

// require: inclui outro arquivo PHP e interrompe a página com erro se ele não existir.
// __DIR__: representa a pasta onde este arquivo (index.php) está salvo.
require __DIR__ . '/componentes/cabecalho.php'; // Monta o início do HTML e a tag <head>.
require __DIR__ . '/componentes/menu.php';      // Reaproveita o menu de navegação.
require __DIR__ . '/paginas/inicio.php';        // Inclui o conteúdo principal da página inicial.
require __DIR__ . '/componentes/rodape.php';    // Reaproveita o rodapé do site.
?>
    <!-- bundle inclui os componentes JavaScript do Bootstrap, como o carrossel. -->
    <script src="<?php echo $urlBase; ?>recursos/bibliotecas/bootstrap/javascript/bootstrap.bundle.min.js"></script>
    <!-- Script próprio: anima cards, reage à rolagem e destaca o menu atual. -->
    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
