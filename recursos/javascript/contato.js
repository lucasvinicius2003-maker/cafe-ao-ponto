/*
 * Mapa de contato — Café ao Ponto (MapLibre GL JS + OpenFreeMap).
 * O estilo noturno 3D fica em estilo-mapa-noturno.js (window.estiloMapaNoturno).
 * Atenção: MapLibre usa a ordem [longitude, latitude]; o Nominatim e o restante
 * do código deste arquivo usam objetos { lat, lng }.
 */
document.addEventListener("DOMContentLoaded", function () {
    const mapaElemento = document.getElementById("mapa-contato");
    if (!mapaElemento) return;

    function mostrarAvisoMapa(mensagem) {
        let aviso = mapaElemento.querySelector(".mapa-aviso");
        if (!aviso) {
            aviso = document.createElement("p");
            aviso.className = "mapa-aviso";
            aviso.setAttribute("role", "alert");
            mapaElemento.appendChild(aviso);
        }
        aviso.textContent = mensagem;
    }

    if (typeof maplibregl === "undefined" || !window.estiloMapaNoturno) {
        mostrarAvisoMapa("Não foi possível carregar o mapa. Verifique sua conexão e recarregue a página.");
        return;
    }

    // Coordenada ilustrativa no centro de Porto Alegre. Não representa uma loja real.
    // Para mudar o ponto demonstrativo, altere estas duas constantes.
    const PONTO_DEMO = { lat: -30.0346, lng: -51.2177 };

    // Câmera inclinada (48°) e levemente girada: mostra volume sem esconder as ruas.
    const CAMERA = { zoom: 16, pitch: 48, bearing: -14 };

    let mapa;
    try {
        mapa = new maplibregl.Map({
            container: mapaElemento,
            style: window.estiloMapaNoturno,
            center: [PONTO_DEMO.lng, PONTO_DEMO.lat],
            zoom: CAMERA.zoom,
            pitch: CAMERA.pitch,
            bearing: CAMERA.bearing,
            maxPitch: 70,
            minZoom: 3,
            maxZoom: 18, // os dados vetoriais terminam no zoom 14; além de 18 só se vê blocos ampliados
            attributionControl: false,
            // Rolagem da página não deve ser sequestrada pelo mapa (como antes).
            cooperativeGestures: true,
            locale: {
                "CooperativeGesturesHandler.WindowsHelpText": "Use Ctrl + rolagem para ampliar o mapa",
                "CooperativeGesturesHandler.MacHelpText": "Use ⌘ + rolagem para ampliar o mapa",
                "CooperativeGesturesHandler.MobileHelpText": "Use dois dedos para mover o mapa",
                "NavigationControl.ZoomIn": "Aproximar",
                "NavigationControl.ZoomOut": "Afastar",
                "FullscreenControl.Enter": "Ver o mapa em tela cheia",
                "FullscreenControl.Exit": "Sair da tela cheia"
            }
        });
    } catch (erro) {
        // Normalmente: WebGL indisponível ou desativado no navegador.
        mostrarAvisoMapa("Seu navegador não conseguiu iniciar o mapa 3D (WebGL indisponível).");
        return;
    }

    mapa.addControl(new maplibregl.NavigationControl({ showCompass: false }), "top-left");
    mapa.addControl(new maplibregl.FullscreenControl(), "top-right");

    // Botão "3D": alterna entre a visão inclinada (com prédios em volume) e a plana.
    mapa.addControl({
        onAdd: function (mapaCtrl) {
            const grupo = document.createElement("div");
            grupo.className = "maplibregl-ctrl maplibregl-ctrl-group";
            const botao = document.createElement("button");
            botao.type = "button";
            botao.className = "controle-inclinacao";
            botao.textContent = "3D";
            botao.title = "Alternar entre visão 3D e plana";
            const atualizar = function () { botao.setAttribute("aria-pressed", String(mapaCtrl.getPitch() > 10)); };
            botao.addEventListener("click", function () {
                const inclinado = mapaCtrl.getPitch() > 10;
                mapaCtrl.easeTo({ pitch: inclinado ? 0 : CAMERA.pitch, bearing: inclinado ? 0 : CAMERA.bearing, duration: 700 });
            });
            mapaCtrl.on("pitchend", atualizar);
            atualizar();
            grupo.appendChild(botao);
            this._grupo = grupo;
            return grupo;
        },
        onRemove: function () { if (this._grupo && this._grupo.parentNode) this._grupo.parentNode.removeChild(this._grupo); }
    }, "top-right");
    mapa.addControl(new maplibregl.AttributionControl({ compact: true }), "bottom-right");

    // Fundo dos rótulos de bairro/cidade (caixa escura com borda de cobre).
    // Desenhado em canvas e esticado em 9 partes; chamado pelo estilo sob demanda.
    mapa.on("styleimagemissing", function (evento) {
        if (evento.id !== "chip-bronze") return;
        const tamanho = 32;
        const tela = document.createElement("canvas");
        tela.width = tela.height = tamanho;
        const ctx = tela.getContext("2d");
        ctx.beginPath();
        if (ctx.roundRect) { ctx.roundRect(1, 1, tamanho - 2, tamanho - 2, 10); }
        else { ctx.rect(1, 1, tamanho - 2, tamanho - 2); }
        ctx.fillStyle = "rgba(10, 8, 7, 0.82)";
        ctx.fill();
        ctx.lineWidth = 1.5;
        ctx.strokeStyle = "rgba(214, 154, 98, 0.55)";
        ctx.stroke();
        mapa.addImage("chip-bronze", ctx.getImageData(0, 0, tamanho, tamanho), {
            pixelRatio: 2,
            stretchX: [[12, 20]],
            stretchY: [[12, 20]],
            content: [10, 10, 22, 22]
        });
    });

    // Falha ao carregar o estilo/tiles antes do primeiro desenho.
    let mapaCarregado = false;
    mapa.on("load", function () { mapaCarregado = true; });
    mapa.on("error", function () {
        if (!mapaCarregado) {
            mostrarAvisoMapa("Não foi possível carregar o mapa. Verifique sua conexão e recarregue a página.");
        }
    });

    // Dimensões e âncoras dos marcadores. Devem ser iguais às de contato.css
    // (.marcador-cafeteria e .marcador-escolha). Os PNGs são recortados rente
    // ao desenho: a xícara fica centralizada e a ponta do pino toca a base
    // (anchor "bottom" do MapLibre = [21, 56] do Leaflet).
    const MARCADORES = {
        cafeteria: { tamanho: [54, 58], ancora: "center" },
        escolha:   { tamanho: [42, 56], ancora: "bottom" }
    };
    const imagemCafeteria = mapaElemento.dataset.iconeCafeteria || "../recursos/imagens/marcador-cafe-bronze.png";
    const imagemEscolha = mapaElemento.dataset.iconeLocalizacao || "../recursos/imagens/marcador-localizacao-bronze.png";

    function criarElementoMarcador(classe, imagem, rotulo) {
        const elemento = document.createElement("div");
        elemento.className = "marcador-bronze " + classe;
        elemento.setAttribute("role", "button");
        elemento.setAttribute("tabindex", "0");
        elemento.setAttribute("aria-label", rotulo);
        elemento.title = rotulo;
        const img = document.createElement("img");
        img.src = imagem;
        img.alt = "";
        img.draggable = false;
        elemento.appendChild(img);
        return elemento;
    }

    // Marcador fixo da cafeteria.
    const elementoCafeteria = criarElementoMarcador("marcador-cafeteria", imagemCafeteria, "Localização demonstrativa do Café ao Ponto");
    const popupCafeteria = new maplibregl.Popup({ offset: [0, -(MARCADORES.cafeteria.tamanho[1] / 2 + 4)], closeButton: false, maxWidth: "220px" })
        .setHTML("<strong>Café ao Ponto</strong><br>Localização ilustrativa para o portfólio.");
    const marcadorCafeteria = new maplibregl.Marker({ element: elementoCafeteria, anchor: MARCADORES.cafeteria.ancora })
        .setLngLat([PONTO_DEMO.lng, PONTO_DEMO.lat])
        .setPopup(popupCafeteria)
        .addTo(mapa);
    elementoCafeteria.addEventListener("keydown", function (evento) {
        if (evento.key === "Enter" || evento.key === " ") {
            evento.preventDefault();
            marcadorCafeteria.togglePopup();
        }
    });

    const status = document.getElementById("status-localizacao");
    const statusTexto = document.getElementById("status-localizacao-texto");
    const endereco = document.getElementById("endereco-localizacao");
    const coordenadas = document.getElementById("coordenadas-localizacao");
    const botaoConfirmar = document.getElementById("confirmar-localizacao");
    const botaoConfirmarTexto = document.getElementById("confirmar-localizacao-texto");
    const botaoMinhaLocalizacao = document.getElementById("usar-minha-localizacao");
    const campoLatitude = document.getElementById("localizacao-latitude");
    const campoLongitude = document.getElementById("localizacao-longitude");
    const campoEndereco = document.getElementById("localizacao-endereco-hidden");

    let marcadorEscolha = null;
    let enderecoAtual = "";
    let enderecoConfirmado = false;
    let temporizadorGeocodificacao = null;
    let ultimaConsulta = 0;
    let requisicaoAtual = null;

    function definirStatus(texto, confirmado) {
        statusTexto.textContent = texto;
        status.classList.toggle("status-localizacao-confirmado", Boolean(confirmado));
    }

    function definirTextoConfirmar(texto, confirmado) {
        botaoConfirmarTexto.textContent = texto;
        botaoConfirmar.classList.toggle("confirmado", Boolean(confirmado));
    }

    function atualizarCoordenadas(ponto) {
        coordenadas.textContent = ponto.lat.toFixed(5) + ", " + ponto.lng.toFixed(5);
    }

    function limparConfirmacao() {
        enderecoConfirmado = false;
        campoLatitude.value = "";
        campoLongitude.value = "";
        campoEndereco.value = "";
        botaoConfirmar.disabled = !marcadorEscolha;
        definirTextoConfirmar("Confirmar ponto", false);
        definirStatus(marcadorEscolha ? "Ponto ainda não confirmado" : "Ponto demonstrativo", false);
    }

    function agendarBuscaEndereco(ponto) {
        window.clearTimeout(temporizadorGeocodificacao);
        if (requisicaoAtual) requisicaoAtual.abort();
        endereco.textContent = "Buscando endereço aproximado…";
        enderecoAtual = "";

        temporizadorGeocodificacao = window.setTimeout(async function () {
            const falhaEndereco = "Endereço não disponível; as coordenadas ainda podem ser utilizadas.";

            if (navigator.onLine === false) {
                enderecoAtual = falhaEndereco;
                endereco.textContent = "Sem conexão com a internet. " + falhaEndereco;
                if (enderecoConfirmado) campoEndereco.value = enderecoAtual;
                return;
            }

            // Nominatim pede no máximo 1 consulta por segundo.
            const espera = Math.max(0, 1100 - (Date.now() - ultimaConsulta));
            if (espera) await new Promise(function (resolve) { window.setTimeout(resolve, espera); });
            ultimaConsulta = Date.now();

            const controller = new AbortController();
            requisicaoAtual = controller;
            // Tempo limite de 9 s para a consulta não ficar pendente para sempre.
            const limite = window.setTimeout(function () { controller.abort(); }, 9000);
            const url = "https://nominatim.openstreetmap.org/reverse?format=jsonv2&accept-language=pt-BR&lat=" +
                encodeURIComponent(ponto.lat) + "&lon=" + encodeURIComponent(ponto.lng) + "&zoom=18&addressdetails=1";

            try {
                const resposta = await fetch(url, {
                    headers: { "Accept": "application/json" },
                    signal: controller.signal
                });
                if (!resposta.ok) throw new Error("Não foi possível consultar o endereço.");
                const dados = await resposta.json();
                if (requisicaoAtual !== controller) return; // chegou atrasada: o ponto já mudou
                enderecoAtual = dados.display_name || "Endereço não identificado; as coordenadas serão enviadas.";
                endereco.textContent = enderecoAtual;
                if (enderecoConfirmado) campoEndereco.value = enderecoAtual;
            } catch (erro) {
                // Substituída por uma consulta mais nova: não mostra erro.
                if (requisicaoAtual !== controller) return;
                enderecoAtual = falhaEndereco;
                endereco.textContent = falhaEndereco;
                if (enderecoConfirmado) campoEndereco.value = enderecoAtual;
            } finally {
                window.clearTimeout(limite);
            }
        }, 650);
    }

    // ---------- Rota do ponto escolhido até a cafeteria ----------
    // Usa o roteador público do OpenStreetMap (routing.openstreetmap.de, sem chave).
    // Se ele falhar, mostra uma linha reta tracejada e avisa.
    const painelRota = document.getElementById("rota-painel");
    const resumoRota = document.getElementById("rota-resumo");
    const botoesModo = document.querySelectorAll(".rota-modo");
    const reduzirMovimento = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const SVG_CARRO = '<svg viewBox="0 0 20 34" aria-hidden="true"><rect x="3" y="2" width="14" height="30" rx="6" fill="#D69A62" stroke="#7d4d2b" stroke-width="1.2"/><rect x="5.5" y="8" width="9" height="6" rx="2" fill="#12100F"/><rect x="5.5" y="21" width="9" height="5" rx="2" fill="#12100F"/></svg>';
    const DESTINO = [PONTO_DEMO.lng, PONTO_DEMO.lat];
    let modoRota = "car";
    let pontoRota = null;
    let rotaController = null;
    let temporizadorRota = null;
    let animacaoRota = null;
    let marcadorCarro = null;

    function distanciaMetros(a, b) {
        const rad = Math.PI / 180;
        const dLat = (b[1] - a[1]) * rad;
        const dLng = (b[0] - a[0]) * rad;
        const h = Math.sin(dLat / 2) ** 2 + Math.cos(a[1] * rad) * Math.cos(b[1] * rad) * Math.sin(dLng / 2) ** 2;
        return 2 * 6371000 * Math.asin(Math.sqrt(h));
    }

    function formatarDistancia(metros) {
        if (metros < 1000) return (Math.round(metros / 10) * 10) + " m";
        return (metros / 1000).toLocaleString("pt-BR", { maximumFractionDigits: 1 }) + " km";
    }

    function formatarTempo(segundos) {
        const minutos = Math.max(1, Math.round(segundos / 60));
        if (minutos < 60) return minutos + " min";
        const resto = minutos % 60;
        return Math.floor(minutos / 60) + " h" + (resto ? " " + String(resto).padStart(2, "0") + " min" : "");
    }

    function quandoMapaPronto(funcao) {
        if (mapaCarregado) funcao(); else mapa.once("load", funcao);
    }

    function garantirCamadasRota() {
        if (mapa.getSource("rota")) return;
        mapa.addSource("rota", { type: "geojson", data: { type: "FeatureCollection", features: [] } });
        const antes = mapa.getLayer("nomes-ruas") ? "nomes-ruas" : undefined; // rótulos ficam por cima
        const traco = { "line-cap": "round", "line-join": "round" };
        mapa.addLayer({ id: "rota-brilho", type: "line", source: "rota", layout: traco,
            paint: { "line-color": "#D69A62", "line-opacity": 0.35, "line-width": 12, "line-blur": 6 } }, antes);
        mapa.addLayer({ id: "rota-linha", type: "line", source: "rota", layout: traco,
            filter: ["!=", ["get", "aprox"], true],
            paint: { "line-color": "#E7B77B", "line-width": ["interpolate", ["linear"], ["zoom"], 12, 2.5, 18, 6] } }, antes);
        mapa.addLayer({ id: "rota-aprox", type: "line", source: "rota", layout: { "line-join": "round" },
            filter: ["==", ["get", "aprox"], true],
            paint: { "line-color": "#E7B77B", "line-width": 3, "line-dasharray": [1.5, 1.5] } }, antes);
    }

    function pararCarro() {
        if (animacaoRota) window.cancelAnimationFrame(animacaoRota);
        animacaoRota = null;
        if (marcadorCarro) marcadorCarro.remove();
        marcadorCarro = null;
    }

    // Deslizamento decorativo do carro (ou ponto, a pé) ao longo da rota.
    function iniciarCarro(coords) {
        pararCarro();
        if (reduzirMovimento || coords.length < 2) return;
        const acumulado = [0];
        for (let i = 1; i < coords.length; i += 1) {
            acumulado.push(acumulado[i - 1] + distanciaMetros(coords[i - 1], coords[i]));
        }
        const total = acumulado[acumulado.length - 1];
        if (!total) return;

        const elemento = document.createElement("div");
        elemento.className = "carro-rota" + (modoRota === "foot" ? " a-pe" : "");
        if (modoRota === "car") elemento.innerHTML = SVG_CARRO;
        marcadorCarro = new maplibregl.Marker({ element: elemento, rotationAlignment: "map", pitchAlignment: "map" })
            .setLngLat(coords[0]).addTo(mapa);

        const duracao = Math.min(16000, Math.max(6000, 4000 + total * 1.2));
        let inicio = null;
        let i = 1;
        function passo(agora) {
            if (inicio === null) inicio = agora;
            const fracao = Math.min(((agora - inicio) % (duracao + 1200)) / duracao, 1);
            const distancia = fracao * total;
            if (distancia < acumulado[i - 1]) i = 1;
            while (i < acumulado.length - 1 && acumulado[i] < distancia) i += 1;
            const a = coords[i - 1];
            const b = coords[i];
            const trecho = acumulado[i] - acumulado[i - 1] || 1;
            const t = Math.min(Math.max((distancia - acumulado[i - 1]) / trecho, 0), 1);
            marcadorCarro.setLngLat([a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t]);
            marcadorCarro.setRotation(Math.atan2((b[0] - a[0]) * Math.cos(a[1] * Math.PI / 180), b[1] - a[1]) * 180 / Math.PI);
            animacaoRota = window.requestAnimationFrame(passo);
        }
        animacaoRota = window.requestAnimationFrame(passo);
    }

    function desenharRota(coords, aproximada) {
        quandoMapaPronto(function () {
            garantirCamadasRota();
            mapa.getSource("rota").setData({ type: "FeatureCollection", features: [
                { type: "Feature", properties: { aprox: aproximada }, geometry: { type: "LineString", coordinates: coords } }
            ] });
            // Só move a câmera se a origem ou o destino estiverem fora da área visível.
            const visivel = mapa.getBounds();
            if (!visivel.contains(coords[0]) || !visivel.contains(DESTINO)) {
                const limites = coords.reduce(function (caixa, c) { return caixa.extend(c); },
                    new maplibregl.LngLatBounds(coords[0], coords[0]));
                mapa.fitBounds(limites, { padding: { top: 60, bottom: 40, left: 40, right: 60 }, maxZoom: 17, duration: 1200 });
            }
            iniciarCarro(aproximada ? [] : coords);
        });
    }

    async function buscarRota(ponto) {
        const origem = [ponto.lng, ponto.lat];
        const controller = new AbortController();
        rotaController = controller;
        const limite = window.setTimeout(function () { controller.abort(); }, 9000);
        const url = "https://routing.openstreetmap.de/routed-" + modoRota + "/route/v1/driving/" +
            origem.join(",") + ";" + DESTINO.join(",") + "?overview=full&geometries=geojson";
        let coords;
        let distancia;
        let duracao = 0;
        let aproximada = false;
        try {
            const resposta = await fetch(url, { signal: controller.signal });
            if (!resposta.ok) throw new Error("Rota indisponível.");
            const dados = await resposta.json();
            if (!dados.routes || !dados.routes[0]) throw new Error("Sem rota.");
            coords = dados.routes[0].geometry.coordinates;
            distancia = dados.routes[0].distance;
            duracao = dados.routes[0].duration;
        } catch (erro) {
            if (rotaController !== controller) return; // substituída por uma consulta mais nova
            aproximada = true;
            coords = [origem, DESTINO];
            distancia = distanciaMetros(origem, DESTINO);
        } finally {
            window.clearTimeout(limite);
        }
        if (rotaController !== controller) return;
        resumoRota.textContent = aproximada
            ? "Não foi possível traçar a rota agora. Linha reta até o Café ao Ponto: " + formatarDistancia(distancia) + "."
            : "Até o Café ao Ponto: " + formatarDistancia(distancia) + " · " + formatarTempo(duracao) + (modoRota === "car" ? " de carro" : " a pé");
        desenharRota(coords, aproximada);
    }

    function atualizarRota(ponto) {
        pontoRota = ponto;
        window.clearTimeout(temporizadorRota);
        if (rotaController) rotaController.abort();
        rotaController = null;
        painelRota.hidden = false;
        resumoRota.textContent = "Traçando a rota…";
        temporizadorRota = window.setTimeout(function () { buscarRota(ponto); }, 500);
    }

    botoesModo.forEach(function (botao) {
        botao.addEventListener("click", function () {
            modoRota = botao.dataset.modo;
            botoesModo.forEach(function (outro) { outro.setAttribute("aria-pressed", String(outro === botao)); });
            if (pontoRota) atualizarRota(pontoRota);
        });
    });

    function definirPontoEscolhido(ponto) {
        if (!marcadorEscolha) {
            const elemento = criarElementoMarcador("marcador-escolha", imagemEscolha, "Local escolhido. Arraste para ajustar.");
            marcadorEscolha = new maplibregl.Marker({ element: elemento, anchor: MARCADORES.escolha.ancora, draggable: true })
                .setLngLat([ponto.lng, ponto.lat])
                .addTo(mapa);
            marcadorEscolha.on("dragstart", function () {
                elemento.classList.add("arrastando");
                definirTextoConfirmar("Confirmar ponto", false);
            });
            marcadorEscolha.on("dragend", function () {
                elemento.classList.remove("arrastando");
                const lngLat = marcadorEscolha.getLngLat();
                const novoPonto = { lat: lngLat.lat, lng: lngLat.lng };
                atualizarCoordenadas(novoPonto);
                agendarBuscaEndereco(novoPonto);
                atualizarRota(novoPonto);
                limparConfirmacao();
            });
        } else {
            marcadorEscolha.setLngLat([ponto.lng, ponto.lat]);
        }
        limparConfirmacao();
        atualizarCoordenadas(ponto);
        botaoConfirmar.disabled = false;
        agendarBuscaEndereco(ponto);
        atualizarRota(ponto);
    }

    mapa.on("click", function (evento) {
        // Clique em um marcador não deve criar um novo ponto.
        const alvo = evento.originalEvent && evento.originalEvent.target;
        if (alvo && alvo.closest && alvo.closest(".marcador-bronze")) return;
        definirPontoEscolhido({ lat: evento.lngLat.lat, lng: evento.lngLat.lng });
    });

    // Aviso de privacidade ANTES de pedir a localização ao navegador.
    const avisoLocalizacao = document.getElementById("aviso-localizacao");
    const botaoAvisoContinuar = document.getElementById("aviso-localizacao-continuar");
    const botaoAvisoCancelar = document.getElementById("aviso-localizacao-cancelar");

    function solicitarLocalizacaoDoVisitante() {
        if (!navigator.geolocation) {
            definirStatus("Geolocalização indisponível neste navegador", false);
            return;
        }
        botaoMinhaLocalizacao.disabled = true;
        definirStatus("Obtendo sua localização…", false);
        navigator.geolocation.getCurrentPosition(function (posicao) {
            const ponto = { lat: posicao.coords.latitude, lng: posicao.coords.longitude };
            definirPontoEscolhido(ponto);
            botaoMinhaLocalizacao.disabled = false;
        }, function (erro) {
            const mensagens = {
                1: "Permissão de localização negada",
                2: "Localização indisponível no momento",
                3: "Tempo esgotado ao obter sua localização"
            };
            let mensagem = mensagens[erro && erro.code] || "Não foi possível acessar sua localização";
            if (erro && erro.code === 1 && window.isSecureContext === false) {
                mensagem = "O GPS exige conexão segura (HTTPS ou localhost)";
            }
            definirStatus(mensagem, false);
            botaoMinhaLocalizacao.disabled = false;
        }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
    }

    botaoMinhaLocalizacao.addEventListener("click", function () {
        if (!avisoLocalizacao) {
            solicitarLocalizacaoDoVisitante();
            return;
        }
        avisoLocalizacao.hidden = false;
        botaoAvisoContinuar.focus();
    });

    if (avisoLocalizacao) {
        botaoAvisoContinuar.addEventListener("click", function () {
            avisoLocalizacao.hidden = true;
            solicitarLocalizacaoDoVisitante(); // só aqui o navegador é solicitado
        });
        botaoAvisoCancelar.addEventListener("click", function () {
            avisoLocalizacao.hidden = true;
            botaoMinhaLocalizacao.focus();
        });
    }

    botaoConfirmar.addEventListener("click", function () {
        if (!marcadorEscolha) return;
        const ponto = marcadorEscolha.getLngLat();
        enderecoConfirmado = true;
        campoLatitude.value = ponto.lat.toFixed(7);
        campoLongitude.value = ponto.lng.toFixed(7);
        campoEndereco.value = enderecoAtual || "Endereço não identificado; consulte pelas coordenadas.";
        definirStatus("Localização confirmada", true);
        definirTextoConfirmar("Ponto confirmado", true);
    });
});
