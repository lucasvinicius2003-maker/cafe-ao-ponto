<?php
// Segurança (erros amigáveis e cabeçalhos HTTP: CSP, nosniff, etc.) para todas as páginas públicas.
require_once __DIR__ . '/../configuracao/seguranca.php';

// Valores padrão: o operador ?? usa o valor à direita se a variável não existir.
$urlBase         = $urlBase         ?? ''; // URL base do site ?? valor padrão é string vazia
$tituloPagina    = $tituloPagina    ?? 'Café ao Ponto';
$descricaoPagina = $descricaoPagina ?? 'Café ao Ponto — Seu momento, no ponto certo. Cafeteria artesanal, aconchegante e elegante.';
$cssPagina       = $cssPagina       ?? null;// ?? null significa que não há CSS específico para a página
$classeBody      = $classeBody      ?? '';// ! classe do <body> pode ser usada para CSS específico da página
$conteudoHead    = $conteudoHead    ?? '';
// ! usado ?? para evitar erro caso a variável não exista
?>
<!-- DOCTYPE informa que o documento usa HTML5. -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- charset permite acentos; viewport adapta a página a celulares. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($descricaoPagina); ?>">
    <!-- htmlspecialchars impede que caracteres especiais virem tags. -->
    <title><?php echo htmlspecialchars($tituloPagina); ?></title>

    <link rel="icon" type="image/png" href="<?php echo $urlBase; ?>recursos/imagens/favicon.png">
    <link rel="apple-touch-icon" href="<?php echo $urlBase; ?>recursos/imagens/mascote-cafe-ao-ponto.png">

    <!-- Área opcional para bibliotecas extras, como Bootstrap. -->
    <?php echo $conteudoHead; ?>

    <!-- CSS global, CSS específico opcional e regras responsivas. -->
    <link rel="stylesheet" href="<?php echo $urlBase; ?>recursos/css/global.css">
    <?php if ($cssPagina): ?>
    <link rel="stylesheet" href="<?php echo $urlBase . 'recursos/css/' . $cssPagina; ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo $urlBase; ?>recursos/css/responsivo.css">
</head>
<!-- <body> contém tudo que aparece na tela; sua classe pode mudar por página. -->
<body class="<?php echo htmlspecialchars($classeBody); ?>">
