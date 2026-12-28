<?php
    // Esta página usa sessão (token CSRF do formulário), por isso inicia a sessão segura antes de qualquer saída.
    require_once __DIR__ . '/../configuracao/seguranca.php';
    iniciar_sessao_segura();
    $urlBase         = '../';
    $tituloPagina    = 'Contato - Café ao Ponto';
    $descricaoPagina = 'Entre em contato com o Café ao Ponto para reservas, encomendas ou dúvidas.';
    $cssPagina       = 'contato.css';
    $classeBody      = 'tem-dock';
    $conteudoHead    = '<link rel="stylesheet" href="' . $urlBase . 'recursos/bibliotecas/maplibre/maplibre-gl.css">';
// require inclui arquivos obrigatórios; se algum não existir, o PHP interrompe a execução.
require __DIR__ . '/../componentes/cabecalho.php'; // "../" volta uma pasta.
require __DIR__ . '/../componentes/menu.php';      // Reaproveita o menu do site.
?>

    <header class="page-header">
        <h1>Entre em contato</h1>
        <p>Fale com a nossa equipe para reservas, pedidos especiais ou qualquer dúvida.</p>
    </header>

    <main>
        <section class="contato-secao">
            <div class="contato-layout">
                <div class="contato-card">
                    <h2>Envie sua mensagem</h2>
                    <p class="contato-subtitulo">Preencha os campos abaixo para testar o formulário.</p>

                    <p class="contato-aviso-demo" role="note"><strong>Aviso:</strong> Este formulário é apenas demonstrativo. Nenhuma mensagem foi armazenada ou enviada.</p>

                    <form action="enviar_contato.php" method="POST" class="contato-form">
                        <?php echo csrf_campo(); ?>
                        <label for="contato-nome">Nome:</label>
                        <input id="contato-nome" type="text" name="nome" maxlength="100" required>

                        <label for="contato-mensagem">Mensagem:</label>
                        <textarea id="contato-mensagem" name="mensagem" rows="5" maxlength="3000" required></textarea>

                        <input type="hidden" name="localizacao_latitude" id="localizacao-latitude">
                        <input type="hidden" name="localizacao_longitude" id="localizacao-longitude">
                        <input type="hidden" name="localizacao_endereco" id="localizacao-endereco-hidden">

                        <input type="submit" value="Enviar mensagem">
                    </form>
                </div>

                <aside class="contato-info">
                    <img src="https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?auto=format&fit=crop&w=900&q=80" alt="Interior aconchegante da cafeteria Café ao Ponto">
                    <div class="contato-info-corpo">
                        <h3>Café ao Ponto</h3>
                        <p class="contato-localizacao-legenda">Ponto demonstrativo da cafeteria. Você também pode escolher outro local no mapa e enviar junto com sua mensagem.</p>
                        <p>E-mail: contato@cafeaoponto.com.br</p>
                        <div class="redes-sociais">
                            <a href="https://www.instagram.com/luc.asmartins090/" target="_blank" rel="noopener noreferrer" class="rede-social" aria-label="Instagram do Café ao Ponto"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
                        </div>
                        <section class="seletor-localizacao" aria-labelledby="titulo-seletor-localizacao">
                            <div class="seletor-localizacao-cabecalho">
                                <img class="seletor-localizacao-icone" src="<?php echo $urlBase; ?>recursos/imagens/marcador-localizacao-bronze.png" alt="" width="34" height="45">
                                <div class="seletor-localizacao-titulos">
                                    <span class="seletor-localizacao-etiqueta">MAPA INTERATIVO</span>
                                    <h4 id="titulo-seletor-localizacao">Escolha uma localização</h4>
                                </div>
                                <span class="seletor-localizacao-status" id="status-localizacao" role="status">
                                    <span class="status-localizacao-ponto" aria-hidden="true"></span>
                                    <span id="status-localizacao-texto">Ponto demonstrativo</span>
                                    <svg class="status-localizacao-check" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                                </span>
                            </div>

                            <div id="mapa-contato" class="mapa-contato" data-icone-cafeteria="<?php echo $urlBase; ?>recursos/imagens/marcador-cafe-bronze.png" data-icone-localizacao="<?php echo $urlBase; ?>recursos/imagens/marcador-localizacao-bronze.png" role="application" aria-label="Mapa interativo. Clique para escolher um local ou arraste o marcador."></div>

                            <div class="seletor-localizacao-rota" id="rota-painel" hidden>
                                <p class="rota-resumo" id="rota-resumo" role="status"></p>
                                <div class="rota-modos" role="group" aria-label="Como chegar">
                                    <button type="button" class="rota-modo" data-modo="car" aria-pressed="true">De carro</button>
                                    <button type="button" class="rota-modo" data-modo="foot" aria-pressed="false">A pé</button>
                                </div>
                            </div>

                            <div class="aviso-localizacao" id="aviso-localizacao" role="region" aria-labelledby="aviso-localizacao-titulo" hidden>
                                <h5 id="aviso-localizacao-titulo">Antes de usar sua localização</h5>
                                <ul>
                                    <li>A localização só é solicitada depois que você clica no botão e confirma aqui.</li>
                                    <li>Em seguida o navegador pedirá a sua permissão. Você pode negar e continuar usando o mapa normalmente.</li>
                                    <li>Se você permitir, as coordenadas podem ser enviadas a serviços externos de mapas: o Nominatim (OpenStreetMap), para descobrir o endereço, e o routing.openstreetmap.de, para calcular rotas. Esses serviços também recebem o seu endereço IP.</li>
                                    <li>Este projeto é demonstrativo: a localização não é armazenada por este site.</li>
                                </ul>
                                <div class="aviso-localizacao-acoes">
                                    <button type="button" class="botao-primario botao-mapa" id="aviso-localizacao-continuar"><span>Entendi, usar minha localização</span></button>
                                    <button type="button" class="botao-secundario botao-mapa" id="aviso-localizacao-cancelar"><span>Cancelar</span></button>
                                </div>
                            </div>

                            <div class="seletor-localizacao-acoes">
                                <button type="button" class="botao-secundario botao-mapa" id="usar-minha-localizacao">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="6.5"/><circle cx="12" cy="12" r="1.8"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3"/></svg>
                                    <span>Usar minha localização</span>
                                </button>
                                <button type="button" class="botao-primario botao-mapa" id="confirmar-localizacao" disabled>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                                    <span id="confirmar-localizacao-texto">Confirmar ponto</span>
                                </button>
                            </div>

                            <div class="localizacao-endereco" aria-live="polite">
                                <svg class="localizacao-endereco-icone" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/></svg>
                                <div>
                                    <strong id="endereco-localizacao">Localização demonstrativa da cafeteria</strong>
                                    <small id="coordenadas-localizacao">Ponto ilustrativo — não representa endereço comercial</small>
                                </div>
                            </div>
                            <p class="seletor-localizacao-ajuda">Toque no mapa para escolher um ponto (o endereço do ponto é consultado no Nominatim, do OpenStreetMap). Ele só vai com sua mensagem depois de confirmado.</p>
                            <p class="seletor-localizacao-creditos">Mapa: OpenFreeMap, OpenMapTiles e colaboradores do OpenStreetMap</p>
                        </section>
                    </div>
                </aside>
            </div>
        </section>
    </main>

<?php
require __DIR__ . '/../componentes/rodape.php';
?>
    <script src="<?php echo $urlBase; ?>recursos/bibliotecas/maplibre/maplibre-gl.js"></script>
    <script src="<?php echo $urlBase; ?>recursos/javascript/estilo-mapa-noturno.js"></script>
    <script src="<?php echo $urlBase; ?>recursos/javascript/contato.js"></script>
    <script src="<?php echo $urlBase; ?>recursos/javascript/principal.js"></script>
</body>
</html>
