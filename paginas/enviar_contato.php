<?php
// Recebe os campos do formulário. Os dados da localização são opcionais.
// Este formulário é APENAS DEMONSTRATIVO: nada é gravado no banco, enviado por e-mail ou por WhatsApp.
require_once __DIR__ . '/../configuracao/seguranca.php';
iniciar_sessao_segura();
enviar_cabecalhos_sem_cache();
exigir_metodo('POST'); // abrir esta página pelo navegador (GET) não é permitido

// Lê um campo de texto com segurança (rejeita arrays como nome[]=x, que causariam erro).
function campo_texto(string $chave): string
{
    return is_string($_POST[$chave] ?? null) ? trim($_POST[$chave]) : '';
}

$errosFormulario = [];
$statusHttp = 200;
if (!csrf_valido($_POST['csrf_token'] ?? null)) {
    $errosFormulario[] = 'Sua sessão expirou ou a requisição não é válida. Volte ao formulário, recarregue a página e tente de novo.';
    $statusHttp = 403;
}

$nome = campo_texto('nome');
$mensagem = campo_texto('mensagem');
$endereco = campo_texto('localizacao_endereco');
$latitudeRecebida = $_POST['localizacao_latitude'] ?? '';
$longitudeRecebida = $_POST['localizacao_longitude'] ?? '';
$latitudeRecebida = is_string($latitudeRecebida) ? $latitudeRecebida : '';
$longitudeRecebida = is_string($longitudeRecebida) ? $longitudeRecebida : '';

// Validação NO SERVIDOR (o HTML "required/maxlength" pode ser contornado).
if ($statusHttp === 200) {
    foreach ([$nome, $mensagem, $endereco] as $texto) {
        if (!mb_check_encoding($texto, 'UTF-8')) {
            $errosFormulario[] = 'Algum campo contém caracteres inválidos.';
            break;
        }
    }
    if ($nome === '' || mb_strlen($nome, 'UTF-8') > 100) {
        $errosFormulario[] = 'Informe um nome com até 100 caracteres.';
    }
    if ($mensagem === '' || mb_strlen($mensagem, 'UTF-8') > 3000) {
        $errosFormulario[] = 'Escreva uma mensagem com até 3000 caracteres.';
    }
    if ($errosFormulario !== []) {
        $statusHttp = 422;
    }
}
if ($statusHttp !== 200) {
    http_response_code($statusHttp);
}

$latitude = null;
$longitude = null;
$localizacaoValida = is_numeric($latitudeRecebida) && is_numeric($longitudeRecebida);

if ($localizacaoValida) {
    $latitudeTeste = (float) $latitudeRecebida;
    $longitudeTeste = (float) $longitudeRecebida;
    $localizacaoValida = $latitudeTeste >= -90 && $latitudeTeste <= 90
        && $longitudeTeste >= -180 && $longitudeTeste <= 180;
    if ($localizacaoValida) {
        $latitude = $latitudeTeste;
        $longitude = $longitudeTeste;
    }
}

$endereco = mb_substr($endereco, 0, 500);

// Configurações da página de confirmação.
$urlBase         = '../';
$tituloPagina    = 'Formulário de Demonstração - Café ao Ponto';
$descricaoPagina = 'Resultado do formulário de contato demonstrativo do Café ao Ponto.';
$cssPagina       = 'contato.css';
$classeBody      = 'tem-dock';
require __DIR__ . '/../componentes/cabecalho.php';
require __DIR__ . '/../componentes/menu.php';
?>

    <main>
        <section class="enviar-secao">
<?php if ($errosFormulario !== []): ?>
            <h2 class="enviar-titulo">Não foi possível receber o formulário</h2>
            <div class="enviar-resumo">
                <?php foreach ($errosFormulario as $erroFormulario): ?>
                    <p><?php echo escapar_html($erroFormulario); ?></p>
                <?php endforeach; ?>
            </div>
<?php else: ?>
            <h2 class="enviar-titulo">Formulário de demonstração recebido</h2>
            <p class="contato-aviso-demo" role="note"><strong>Aviso:</strong> Este formulário é apenas demonstrativo. Nenhuma mensagem foi armazenada ou enviada.</p>
            <p class="enviar-subtitulo">Veja abaixo os dados que você digitou. Eles aparecem somente nesta tela e não foram guardados:</p>

            <div class="enviar-resumo">
                <p><strong>Nome:</strong> <?php echo escapar_html($nome); ?></p>
                <p><strong>Mensagem:</strong></p>
                <p class="enviar-mensagem"><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Localização escolhida:</strong></p>
                <?php if ($localizacaoValida): ?>
                    <p><?php echo htmlspecialchars($endereco !== '' ? $endereco : 'Endereço não identificado.', ENT_QUOTES, 'UTF-8'); ?></p>
                    <p>Coordenadas: <?php echo htmlspecialchars((string) $latitude, ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars((string) $longitude, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><a href="https://www.openstreetmap.org/?mlat=<?php echo rawurlencode((string) $latitude); ?>&mlon=<?php echo rawurlencode((string) $longitude); ?>#map=17/<?php echo rawurlencode((string) $latitude); ?>/<?php echo rawurlencode((string) $longitude); ?>" target="_blank" rel="noopener noreferrer">Ver ponto no mapa</a></p>
                <?php else: ?>
                    <p>Nenhum ponto foi selecionado. A localização é opcional.</p>
                <?php endif; ?>
            </div>

<?php endif; ?>

            <a href="<?php echo $urlBase; ?>paginas/contato.php" class="enviar-voltar">Voltar ao contato</a>
        </section>
    </main>

<?php require __DIR__ . '/../componentes/rodape.php'; ?>
    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
