const CONFIG = {
    // A chave da API e o ID do blog NÃO ficam mais aqui (JavaScript é público).
    // Eles ficam no arquivo .env do servidor e são usados por blog/api.php.
    ENDPOINT: "api.php",
    POSTS_POR_PAGINA: 6,
    QUANTIDADE_RECENTES: 5,
    TAMANHO_RESUMO: 150
};


const estado = {
    termoBusca: "",       // texto digitado na busca (vazio = sem busca)
    categoriaAtiva: "",   // label/categoria selecionada (vazio = todas)
    proximaPagina: null,  // "token" que o Blogger devolve para buscar a página seguinte
    carregando: false,    // evita cliques duplicados enquanto uma busca está em andamento
    controladorConsulta: null
};


document.addEventListener("DOMContentLoaded", function () {

    if (window.__blogCafeAoPontoIniciado) {
        console.warn("blog.js: inicialização duplicada foi bloqueada (verifique se a tag <script src=\"js/blog.js\"> não está repetida no HTML).");
        return;
    }
    window.__blogCafeAoPontoIniciado = true;

    // Se o servidor ainda não tem BLOGGER_BLOG_ID/BLOGGER_API_KEY no .env, a api.php responde 503
    // e a tela mostra uma mensagem clara (veja carregarPosts) em vez de ficar "quebrada".
    carregarPosts({ reiniciar: true });
    carregarSidebarRecentes();
    carregarSidebarCategorias();
    configurarEventos();
});


function montarUrlPosts() {
    const url = new URL(CONFIG.ENDPOINT, window.location.href);
    url.searchParams.set("acao", "posts");
    url.searchParams.set("maxResults", CONFIG.POSTS_POR_PAGINA);
    if (estado.termoBusca) {
        url.searchParams.set("q", estado.termoBusca);
    }
    if (estado.categoriaAtiva) {
        url.searchParams.set("labels", estado.categoriaAtiva);
    }
    if (estado.proximaPagina) {
        url.searchParams.set("pageToken", estado.proximaPagina);
    }
    return url.toString();
}


async function carregarPosts({ reiniciar = false } = {}) {

    // Uma nova busca ou categoria deve substituir imediatamente qualquer
    // consulta anterior. Isso impede uma resposta antiga de recolocar cards
    // depois que a grade já foi limpa.
    if (reiniciar && estado.controladorConsulta) {
        estado.controladorConsulta.abort();
    } else if (estado.carregando) {
        return; // evita cliques duplicados no botão "Carregar mais"
    }

    const controladorAtual = new AbortController();
    estado.controladorConsulta = controladorAtual;
    estado.carregando = true;

    const botaoCarregarMais = document.querySelector("#botao-carregar-mais");
    const grade = document.querySelector("#grade-posts");
    const termoPesquisado = estado.termoBusca;
    const categoriaPesquisada = estado.categoriaAtiva;

    if (reiniciar) {
        // Começando uma busca nova (primeira carga, nova pesquisa ou
        // troca de categoria): limpamos a grade e o "token" de página.
        grade.replaceChildren();
        estado.proximaPagina = null;
        if (botaoCarregarMais) {
            botaoCarregarMais.hidden = true;
            botaoCarregarMais.style.display = "none";
        }
    }

    exibirMensagem("Carregando posts...");
    if (botaoCarregarMais) botaoCarregarMais.disabled = true;

    try {
        // "fetch" é a função nativa do JavaScript para fazer requisições
        // HTTP (ou seja, "pedir dados" para um endereço da internet).
        const resposta = await fetch(montarUrlPosts(), {
            signal: controladorAtual.signal
        });

        if (!resposta.ok) {
            // "resposta.ok" é "false" quando a API devolve erro (por
            // exemplo, chave inválida, blog não encontrado, cota excedida).
            throw new Error("Falha ao buscar posts (status " + resposta.status + ")");
        }

        const dados = await resposta.json();
        // ".json()" converte o texto da resposta em um objeto
        // JavaScript que conseguimos ler normalmente (dados.items, etc.)

        // Mesmo que o navegador não consiga interromper a resposta a tempo,
        // uma consulta antiga nunca deve alterar a busca mais recente.
        if (estado.controladorConsulta !== controladorAtual) return;

        const posts = Array.isArray(dados.items) ? dados.items : [];
        // Se o blog/busca não retornar nenhum post, "items" nem existe
        // na resposta — por isso validamos se "items" é uma lista e
        // usamos [] (lista vazia) quando não for.
        // valor padrão, evitando erros no código abaixo.

        if (posts.length === 0) {
            estado.proximaPagina = null;

            if (botaoCarregarMais) {
                botaoCarregarMais.hidden = true;
                botaoCarregarMais.style.display = "none";
                botaoCarregarMais.disabled = false;
            }

            if (!reiniciar) {
                exibirMensagem("Você chegou ao fim das postagens.");
            } else if (termoPesquisado) {
                exibirMensagem(`🔍 Nenhuma postagem encontrada para “${termoPesquisado}”.`);
            } else if (categoriaPesquisada) {
                exibirMensagem(`🔍 Nenhuma postagem encontrada na categoria “${categoriaPesquisada}”.`);
            } else {
                exibirMensagem("🔍 Nenhuma postagem pública encontrada.");
            }

            return;
        }

        exibirMensagem(""); // limpa a mensagem de status

        posts.forEach(function (post) {
            grade.appendChild(criarCartaoDePost(post));
        });

        // Guarda o token da próxima página (se existir) e mostra ou
        // esconde o botão "Carregar mais" de acordo.
        estado.proximaPagina = dados.nextPageToken || null;

        if (botaoCarregarMais) {
            botaoCarregarMais.hidden = !estado.proximaPagina;
            botaoCarregarMais.style.display = estado.proximaPagina ? "" : "none";
            botaoCarregarMais.disabled = false;
        }

    } catch (erro) {
        // AbortError significa apenas que uma pesquisa mais nova substituiu
        // esta consulta; não é um erro que precise ser mostrado ao usuário.
        if (erro.name === "AbortError") return;

        // "catch" captura qualquer erro que aconteça no "try" acima
        // (sem internet, chave errada, etc.) e mostra um aviso amigável
        // em vez de deixar a página travada ou o erro só no console.
        console.error("Erro ao carregar posts do Blogger:", erro);
        if (erro.message.includes("status 503")) {
            exibirMensagem("O blog ainda não foi configurado neste servidor (veja o README: BLOGGER_BLOG_ID e BLOGGER_API_KEY).");
        } else if (erro.message.includes("status 400") || erro.message.includes("status 403") || erro.message.includes("status 502")) {
            exibirMensagem("A API do blog recusou a consulta. Verifique a chave, as restrições e a cota configuradas.");
        } else if (erro.message.includes("status 404")) {
            exibirMensagem("O blog configurado não foi encontrado ou não está público.");
        } else {
            exibirMensagem("Não foi possível conectar ao blog agora. Verifique sua conexão e tente novamente.");
        }
    } finally {
        // "finally" roda sempre, tenha dado certo ou errado.
        if (estado.controladorConsulta === controladorAtual) {
            estado.carregando = false;
            estado.controladorConsulta = null;
        }
    }
}


function criarCartaoDePost(post) {
    const artigo = document.createElement("article");
    artigo.className = "post-card";

    const titulo = String(post.title || "");
    const resumo = extrairResumo(post.content, CONFIG.TAMANHO_RESUMO);
    const dataFormatada = formatarData(post.published);
    const autor = post.author && post.author.displayName ? String(post.author.displayName) : "Café ao Ponto";
    const totalComentarios = post.replies && post.replies.totalItems ? Number(post.replies.totalItems) || 0 : 0;
    const labels = Array.isArray(post.labels) ? post.labels : [];

    const imagem = document.createElement("img");
    imagem.className = "post-imagem";
    imagem.src = obterImagemCapa(post);
    imagem.alt = "Imagem de capa do post: " + titulo;
    imagem.loading = "lazy";
    imagem.referrerPolicy = "no-referrer";
    artigo.appendChild(imagem);

    const corpo = document.createElement("div");
    corpo.className = "post-corpo";

    if (labels.length > 0) {
        const categorias = document.createElement("div");
        categorias.className = "post-categorias";
        labels.forEach(function (label) {
            const botao = document.createElement("button");
            botao.type = "button";
            botao.className = "post-categoria";
            botao.dataset.label = String(label);
            botao.textContent = String(label);
            categorias.appendChild(botao);
        });
        corpo.appendChild(categorias);
    }

    const h3 = document.createElement("h3");
    h3.textContent = titulo;
    corpo.appendChild(h3);

    const pResumo = document.createElement("p");
    pResumo.className = "post-resumo";
    pResumo.textContent = resumo;
    corpo.appendChild(pResumo);

    const meta = document.createElement("p");
    meta.className = "post-meta";
    [
        "👤 " + autor,
        "📅 " + dataFormatada,
        "💬 " + totalComentarios + " coment" + (totalComentarios === 1 ? "ário" : "ários")
    ].forEach(function (texto) {
        const span = document.createElement("span");
        span.textContent = texto;
        meta.appendChild(span);
    });
    corpo.appendChild(meta);

    // O link só é criado se a URL do post for HTTPS válida (bloqueia "javascript:" e similares).
    const urlPost = urlHttpsSegura(post.url);
    if (urlPost) {
        const link = document.createElement("a");
        link.className = "post-ler-mais";
        link.href = urlPost;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
        link.textContent = "Ler mais →";
        corpo.appendChild(link);
    }

    artigo.appendChild(corpo);
    return artigo;
}

// Aceita somente URLs HTTPS válidas. Retorna a URL normalizada ou null.
function urlHttpsSegura(valor) {
    if (typeof valor !== "string" || valor.length === 0 || valor.length > 2048) return null;
    try {
        const url = new URL(valor);
        if (url.protocol !== "https:" || url.username || url.password) return null;
        return url.href;
    } catch (erro) {
        return null;
    }
}


// Tenta achar uma imagem de capa para o post; se não houver nenhuma,
// usa uma ilustração de reserva (para o cartão nunca ficar "quebrado").
function obterImagemCapa(post) {
    const padrao = "../recursos/imagens/espresso.svg";
    if (post.images && post.images.length > 0 && post.images[0].url) {
        const url = urlHttpsSegura(post.images[0].url);
        if (url) return url;
    }
    if (post.content) {
        const casamento = String(post.content).match(/<img[^>]+src="([^">]+)"/i);
        if (casamento && casamento[1]) {
            const url = urlHttpsSegura(casamento[1]);
            if (url) return url;
        }
    }
    return padrao;
}

// Remove as tags HTML do conteúdo do post e corta o texto no tamanho
// definido em CONFIG.TAMANHO_RESUMO, criando um resumo (excerpt) simples.
function extrairResumo(htmlContent, tamanho) {
    if (!htmlContent) return "";
    // DOMParser cria um documento INERTE: scripts não executam e imagens não carregam.
    // Só o TEXTO é aproveitado (textContent); nenhuma tag do blog é inserida na página.
    const documento = new DOMParser().parseFromString(String(htmlContent), "text/html");
    const textoPuro = (documento.body.textContent || "").trim().replace(/\s+/g, " ");
    if (textoPuro.length <= tamanho) return textoPuro;
    return textoPuro.slice(0, tamanho).trim() + "...";
}

// Converte a data no formato da API (ISO, ex: "2026-05-10T14:00:00-03:00")
// para o formato brasileiro (ex: "10 de maio de 2026").
function formatarData(dataIso) {
    if (!dataIso) return "";
    const data = new Date(dataIso);
    if (Number.isNaN(data.getTime())) return "";
    return data.toLocaleDateString("pt-BR", {
        day: "numeric",
        month: "long",
        year: "numeric"
    });
}

// Evita um problema de segurança chamado XSS: se um post tivesse um
// título malicioso contendo código, inserir esse texto direto no HTML
// poderia executar esse código na página. Esta função troca os
// caracteres especiais (<, >, etc.) pelos seus "códigos seguros"
// equivalentes antes de exibir qualquer texto vindo da API.
function escaparTexto(texto) {
    // Escapa também aspas, para ser seguro mesmo dentro de atributos HTML.
    return String(texto || "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

// Mostra (ou limpa) a mensagem de status exibida acima do botão
// "Carregar mais" (usada para "carregando...", erros e "sem resultados").
function exibirMensagem(texto) {

    const mensagem = document.querySelector("#mensagem-status");
    if (mensagem) mensagem.textContent = texto;
}


async function carregarSidebarRecentes() {
    const lista = document.querySelector("#lista-recentes");
    if (!lista) return;

    const url = new URL(CONFIG.ENDPOINT, window.location.href);
    url.searchParams.set("acao", "recentes");
    url.searchParams.set("maxResults", CONFIG.QUANTIDADE_RECENTES);

    try {
        const resposta = await fetch(url.toString());
        if (!resposta.ok) throw new Error("Falha ao buscar posts recentes");
        const dados = await resposta.json();
        const posts = Array.isArray(dados.items) ? dados.items : [];

        lista.replaceChildren();
        posts.forEach(function (post) {
            const item = document.createElement("li");
            const urlPost = urlHttpsSegura(post.url);
            if (urlPost) {
                const link = document.createElement("a");
                link.href = urlPost;
                link.target = "_blank";
                link.rel = "noopener noreferrer";
                link.textContent = String(post.title || "");
                item.appendChild(link);
            } else {
                item.textContent = String(post.title || "");
            }
            const tempo = document.createElement("time");
            const dataPost = new Date(post.published);
            if (!Number.isNaN(dataPost.getTime())) tempo.setAttribute("datetime", dataPost.toISOString());
            tempo.textContent = formatarData(post.published);
            item.appendChild(tempo);
            lista.appendChild(item);
        });
    } catch (erro) {
        console.error("Erro ao carregar posts recentes:", erro);
        lista.replaceChildren(itemDeLista("Não foi possível carregar os posts recentes."));
    }
}

function itemDeLista(texto) {
    const item = document.createElement("li");
    item.textContent = texto;
    return item;
}


async function carregarSidebarCategorias() {
    const lista = document.querySelector("#lista-categorias");
    if (!lista) return;

    const url = new URL(CONFIG.ENDPOINT, window.location.href);
    url.searchParams.set("acao", "categorias");

    try {
        const resposta = await fetch(url.toString());
        if (!resposta.ok) throw new Error("Falha ao buscar categorias");
        const dados = await resposta.json();
        const posts = Array.isArray(dados.items) ? dados.items : [];

        const categoriasUnicas = new Set();
        posts.forEach(function (post) {
            (Array.isArray(post.labels) ? post.labels : []).forEach(function (label) {
                categoriasUnicas.add(String(label));
            });
        });

        if (categoriasUnicas.size === 0) {
            lista.replaceChildren(itemDeLista("Nenhuma categoria encontrada."));
            return;
        }

        const categoriasOrdenadas = [...categoriasUnicas].sort(function (a, b) {
            return a.localeCompare(b, "pt-BR");
        });

        lista.replaceChildren();
        categoriasOrdenadas.forEach(function (label) {
            const item = document.createElement("li");
            const botao = document.createElement("button");
            botao.type = "button";
            botao.className = "botao-categoria";
            botao.dataset.label = label;
            botao.textContent = label;
            item.appendChild(botao);
            lista.appendChild(item);
        });
    } catch (erro) {
        console.error("Erro ao carregar categorias:", erro);
        lista.replaceChildren(itemDeLista("Não foi possível carregar as categorias."));
    }
}


function configurarEventos() {

    const formBusca = document.querySelector("#form-busca");
    const inputBusca = document.querySelector("#input-busca");

    if (formBusca && inputBusca) {
        formBusca.addEventListener("submit", function (evento) {
            evento.preventDefault();
            estado.termoBusca = inputBusca.value.trim();
            inputBusca.value = estado.termoBusca;
            estado.categoriaAtiva = ""; // uma nova busca por texto limpa o filtro de categoria
            atualizarFiltroAtivo();
            carregarPosts({ reiniciar: true });
        });
    }

    const botaoCarregarMais = document.querySelector("#botao-carregar-mais");
    if (botaoCarregarMais) botaoCarregarMais.addEventListener("click", function () {

        if (!estado.proximaPagina) {
            return;
        }

        carregarPosts({ reiniciar: false });
        // "reiniciar: false" é o que faz o próximo lote de posts ser
        // ADICIONADO à grade existente, em vez de substituí-la.
    });

    const botaoLimparFiltro = document.querySelector("#botao-limpar-filtro");
    if (botaoLimparFiltro) botaoLimparFiltro.addEventListener("click", function () {
        estado.categoriaAtiva = "";
        estado.termoBusca = "";
        if (inputBusca) inputBusca.value = "";
        atualizarFiltroAtivo();
        carregarPosts({ reiniciar: true });
    });

    document.body.addEventListener("click", function (evento) {

        const botaoCategoria = evento.target.closest("[data-label]");
        if (!botaoCategoria) return; // clique não foi em uma categoria, ignora

        estado.categoriaAtiva = botaoCategoria.dataset.label;
        estado.termoBusca = "";
        if (inputBusca) inputBusca.value = "";
        atualizarFiltroAtivo();
        carregarPosts({ reiniciar: true });

        // Rola a tela até a lista de posts, já que a categoria pode
        // ter sido clicada lá embaixo, na sidebar.
        document.querySelector("#grade-posts").scrollIntoView({ behavior: "smooth", block: "start" });
    });
}

// Mostra/esconde a "faixa" que indica qual categoria está filtrando
// os posts no momento, com um botão para limpar o filtro.
function atualizarFiltroAtivo() {

    const container = document.querySelector("#filtro-ativo");
    const texto = document.querySelector("#filtro-ativo-texto");

    if (estado.categoriaAtiva) {
        texto.textContent = `Mostrando categoria: ${estado.categoriaAtiva}`;
        container.hidden = false;
    } else if (estado.termoBusca) {
        texto.textContent = `Resultados para: ${estado.termoBusca}`;
        container.hidden = false;
    } else {
        container.hidden = true;
    }
}
