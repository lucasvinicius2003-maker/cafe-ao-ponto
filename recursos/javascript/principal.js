// DOMContentLoaded espera todas as tags HTML serem lidas antes de procurar elementos.
document.addEventListener("DOMContentLoaded", function () {
    // Primeiro elemento com a classe ".site-header"; const não será reatribuída.
    const siteHeader = document.querySelector(".site-header");

    if (siteHeader) {
        // Alterna uma classe CSS quando a página passa de 24 px de rolagem.
        const atualizarHeader = function () {
            siteHeader.classList.toggle("site-header--rolado", window.scrollY > 24);
        };

        // Executa ao abrir e novamente a cada rolagem.
        atualizarHeader();
        // passive: true indica que a função não bloqueará a rolagem.
        window.addEventListener("scroll", atualizarHeader, { passive: true });
    }

    // querySelectorAll devolve todos os <article> dentro de #cardapio.
    const cartoesDeCafe = document.querySelectorAll("#cardapio article");

    if (cartoesDeCafe.length > 0) {
        // IntersectionObserver percebe quando cada card entra na tela.
        const observador = new IntersectionObserver(function (entradas) {
            entradas.forEach(function (entrada) {
                if (entrada.isIntersecting) {
                    // Esta classe dispara a animação definida no CSS.
                    entrada.target.classList.add("cartao-visivel");
                }
            });
        });

        // Registra cada card para o observador acompanhar.
        cartoesDeCafe.forEach(function (cartao) {
            observador.observe(cartao);
        });
    }

    // Marca no dock o link correspondente à página aberta.
    function configurarDockNavegacao() {
        const itensDock = document.querySelectorAll(".dock-item");
        if (itensDock.length === 0) return;

        // location.pathname contém o caminho da URL, sem domínio ou parâmetros.
        const estaNoBlog = location.pathname.includes("/blog/") || location.pathname.endsWith("/blog");
        // split("/").pop() pega o último trecho: normalmente o nome do arquivo.
        const arquivoAtual = estaNoBlog ? null : (location.pathname.split("/").pop() || "index.php");

        itensDock.forEach(function (item) {
            // || "" evita trabalhar com null quando o href não existir.
            const href = item.getAttribute("href") || "";
            const linkEhDoBlog = href.includes("blog/");

            if (linkEhDoBlog) {
                if (estaNoBlog) item.classList.add("dock-ativo");
                return;
            }

            if (estaNoBlog) return;

            const arquivoDoLink = href.split("/").pop();
            if (arquivoDoLink === arquivoAtual) {
                item.classList.add("dock-ativo");
            }
        });
    }

    // Chama a função depois de declará-la.
    configurarDockNavegacao();
});
