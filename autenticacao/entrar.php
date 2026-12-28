<?php
// Página de login. Se a pessoa já estiver logada (sessão ou "Lembrar-me" válido), vai direto
// para o painel. Esta página NÃO usa verificar_sessao.php porque ela É o login.
require_once __DIR__ . "/../configuracao/autenticacao.php";
iniciar_sessao_segura();
enviar_cabecalhos_sem_cache();
require_once __DIR__ . "/../configuracao/conexao.php";

if (isset($_SESSION["usuario_id"]) || lembrar_cookie_valido($pdo)) {
    redirecionar("../administracao/painel.php");
}

// Mensagens de erro: lista fixa (nunca imprime o que veio na URL).
$mensagensErro = [
    "1" => "E-mail ou senha incorretos. Tente novamente.",
    "csrf" => "Sua sessão expirou. Recarregue a página e tente novamente.",
    "bloqueado" => "Muitas tentativas de acesso. Aguarde alguns minutos e tente novamente.",
];
$erroLogin = null;
if (isset($_GET["erro"]) && is_string($_GET["erro"]) && isset($mensagensErro[$_GET["erro"]])) {
    $erroLogin = $mensagensErro[$_GET["erro"]];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Café ao Ponto</title>
    <link rel="icon" type="image/png" href="../recursos/imagens/favicon.png">
    <link rel="stylesheet" href="../recursos/css/global.css">
    <link rel="stylesheet" href="../recursos/css/autenticacao.css">
    <link rel="stylesheet" href="../recursos/css/icones-login.css">
</head>
<body class="pagina-login">

    <!--
        Página de login com layout próprio (card centralizado), inspirado
        no design minimalista enviado como referência. Por ser uma tela
        de autenticação (não uma página de navegação do site), não usamos
        o header/nav padrão aqui — é uma prática comum em telas de login.
    -->
<main class="login-tela">
    <section class="login-stage">

        <div class="login-conteudo">
            <img
                src="../recursos/imagens/mascote-cafe-ao-ponto.png"
                alt="Mascote Café ao Ponto"
                class="login-ilustracao"
            >

            <h1>Bem-vindo de volta!</h1>
            <p class="login-subtitulo">
                Acesse o painel administrativo do Café ao Ponto.
            </p>

            <?php if ($erroLogin !== null): ?>
                <p class="login-erro">
                    <?php echo escapar_html($erroLogin); ?>
                </p>
            <?php endif; ?>

            <form action="autenticar.php" method="POST" class="login-form">
                <?php echo csrf_campo(); ?>

                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="seuemail@exemplo.com"
                    maxlength="150"
                    autocomplete="username"
                    required
                >

                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Sua senha"
                    maxlength="200"
                    autocomplete="current-password"
                    required
                >

                <a href="#" class="login-esqueci"
                   title="Recuperação ainda não implementada">
                    Esqueceu a senha?
                </a>

                <label class="login-lembrar">
                    <input type="checkbox" name="lembrar" value="1">
                    Lembrar-me neste dispositivo
                </label>

                <button type="submit" class="login-botao-principal">
                    Entrar no painel
                    <span aria-hidden="true">→</span>
                </button>
            </form>

            <div class="login-divisor"><span>ou</span></div>

            <button type="button" class="login-botao-social login-google"
                    disabled title="Login Google ainda não configurado">
                <span class="social-icone">
                    <img src="../recursos/imagens/google-logo.png" alt="">
                </span>
                Continuar com Google
                <small>Em breve</small>
            </button>

            <button type="button" class="login-botao-social login-apple"
                    disabled title="Login Apple ainda não configurado">
                <span class="social-icone">
                    <img src="../recursos/imagens/apple-logo.png" alt="">
                </span>
                Continuar com Apple
                <small>Em breve</small>
            </button>

            <a href="../index.php" class="login-visitante">
                Voltar ao site como visitante
            </a>

            <p class="login-rodape-texto">
                Acesso restrito à administração do site.
            </p>
        </div>

        <aside class="login-painel-lateral">
            <div class="painel-decoracao painel-decoracao-1"></div>
            <div class="painel-decoracao painel-decoracao-2"></div>

            <div class="painel-conteudo">
                <span class="painel-etiqueta">CAFÉ AO PONTO</span>

                <div class="painel-icone">
                    <div class="cafeteira" aria-hidden="true">
                        <img src="../recursos/imagens/cafeteira-3d.png" alt="">
                        <span class="gota gota-1"></span>
                        <span class="gota gota-2"></span>
                        <span class="luz"></span>
                    </div>
                </div>

                <h2>Mais que café,<br>uma experiência.</h2>

                <p>
                    Cada detalhe importa. Entre no painel e cuide
                    de cada parte do nosso cantinho.
                </p>

                <div class="painel-linha"></div>

                <span class="painel-frase">
                    Feito com carinho, servido com qualidade.
                </span>
            </div>
        </aside>

    </section>
</main>
</body>
</html>
