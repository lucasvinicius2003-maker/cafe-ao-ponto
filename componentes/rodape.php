<?php
// Algumas páginas estão em subpastas; $urlBase corrige os caminhos dos links.
$urlBase = $urlBase ?? '';
?>
    <link rel="stylesheet" href="<?php echo $urlBase; ?>recursos/css/rodape.css?v=20261128b">
    <!-- <footer> identifica semanticamente o rodapé compartilhado. -->
    <footer class="site-footer">
        <!-- Decoração sutil de grãos e folhas no canto esquerdo -->
        <svg class="footer-decoracao-esquerda" width="126" height="68" viewBox="0 0 126 68" fill="none" aria-hidden="true">
            <defs>
                <linearGradient id="graoEsq" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#8b552a"/>
                    <stop offset="55%" stop-color="#522c12"/>
                    <stop offset="100%" stop-color="#2b1407"/>
                </linearGradient>
                <linearGradient id="folhaEsq" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#5a6f33"/>
                    <stop offset="100%" stop-color="#283514"/>
                </linearGradient>
            </defs>
            <path d="M18 46c10-16 26-22 40-16-8 14-24 22-40 16Z" fill="url(#folhaEsq)" stroke="#758f44" stroke-width="0.9"/>
            <path d="M22 44c11-6 22-10 31-11" stroke="#8aa358" stroke-width="0.9" stroke-linecap="round"/>
            <ellipse cx="46" cy="52" rx="16" ry="11" transform="rotate(-18 46 52)" fill="url(#graoEsq)" stroke="#b37a45" stroke-width="1"/>
            <path d="M34 55c7-3 15-4 23-5" stroke="#241005" stroke-width="2" stroke-linecap="round"/>
            <ellipse cx="78" cy="56" rx="13" ry="9" transform="rotate(14 78 56)" fill="url(#graoEsq)" stroke="#a86f3c" stroke-width="0.9"/>
            <path d="M68 53c6 3 13 5 19 6" stroke="#241005" stroke-width="1.8" stroke-linecap="round"/>
            <ellipse cx="18" cy="59" rx="11" ry="8" transform="rotate(-32 18 59)" fill="url(#graoEsq)" stroke="#a86f3c" stroke-width="0.8"/>
            <path d="M10 62c5-3 10-5 15-6" stroke="#241005" stroke-width="1.6" stroke-linecap="round"/>
        </svg>

        <div class="footer-container">
            <div class="footer-grid">
                <!-- Área esquerda — Identidade da cafeteria -->
                <div class="footer-identidade">
                    <a href="<?php echo $urlBase; ?>index.php" class="footer-logo-composto" aria-label="Café ao Ponto — Seu momento, no ponto certo. Ir para a página inicial">
                        <img src="<?php echo $urlBase; ?>recursos/imagens/logo-cafe-ao-ponto.png" alt="Café ao Ponto — Seu momento, no ponto certo." class="footer-logo-oficial">
                    </a>
                    <p class="footer-descricao">Mais que café, uma experiência feita com carinho para você.</p>
                </div>

                <!-- Área central — Navegação -->
                <nav class="footer-navegacao" aria-label="Navegação do rodapé">
                    <div class="footer-cabecalho-coluna">
                        <span class="footer-icone-grao" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <ellipse cx="12" cy="12" rx="6" ry="9" transform="rotate(-24 12 12)"/>
                                <path d="M9.5 5.2c1.6 4.2 3.4 9.4 5 13.6"/>
                            </svg>
                        </span>
                        <h3 class="footer-titulo-serif">Navegação</h3>
                    </div>
                    <ul class="footer-nav-lista">
                        <li>
                            <a href="<?php echo $urlBase; ?>index.php">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20h5v-6h4v6h5V9.5"/></svg>
                                <span>Início</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $urlBase; ?>paginas/cardapio.php">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9h13v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9Z"/><path d="M17 10h1.5a2 2 0 0 1 0 4H17"/><path d="M3 20h15"/></svg>
                                <span>Cardápio</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $urlBase; ?>paginas/sobre.php">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
                                <span>Sobre</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $urlBase; ?>paginas/loja.php">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                                <span>Loja</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $urlBase; ?>blog/index.php">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h10l4 4v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z"/><path d="M8 12h8M8 16h5"/></svg>
                                <span>Blog</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $urlBase; ?>paginas/contato.php">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                <span>Contato</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- Área direita — Contato e ilustração da xícara de café -->
                <div class="footer-contato-area">
                    <div class="footer-contato-info">
                        <div class="footer-cabecalho-coluna">
                            <span class="footer-icone-grao" aria-hidden="true">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    <ellipse cx="12" cy="12" rx="6" ry="9" transform="rotate(-24 12 12)"/>
                                    <path d="M9.5 5.2c1.6 4.2 3.4 9.4 5 13.6"/>
                                </svg>
                            </span>
                            <h3 class="footer-titulo-serif">Contato</h3>
                        </div>

                        <ul class="footer-contato-lista">
                            <li>
                                <a href="https://www.instagram.com/luc.asmartins090/" target="_blank" rel="noopener noreferrer" class="footer-contato-link" aria-label="Instagram @luc.asmartins090">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                                    <span>@luc.asmartins090</span>
                                </a>
                            </li>
                        </ul>

                        <div class="footer-horarios">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            <div>
                                <strong>Funcionamento:</strong>
                                <p>Seg a Sex · 08h às 20h</p>
                                <p>Sáb 09h às 18h · Dom 09h às 14h</p>
                            </div>
                        </div>
                    </div>

                    <!-- Ilustração grande e elegante de xícara de café com vapor e grãos -->
                    <div class="footer-ilustracao-cafe" aria-hidden="true">
                        <svg class="footer-xicara-svg" width="235" height="196" viewBox="0 0 240 200" fill="none">
                            <defs>
                                <linearGradient id="vaporGrad" x1="0%" y1="100%" x2="0%" y2="0%">
                                    <stop offset="0%" stop-color="#f2dec4" stop-opacity="0.58"/>
                                    <stop offset="60%" stop-color="#e5c8a2" stop-opacity="0.28"/>
                                    <stop offset="100%" stop-color="#e5c8a2" stop-opacity="0"/>
                                </linearGradient>
                                <linearGradient id="xicaraCorpo" x1="10%" y1="15%" x2="90%" y2="85%">
                                    <stop offset="0%" stop-color="#fbf2e6"/>
                                    <stop offset="48%" stop-color="#dfd0be"/>
                                    <stop offset="100%" stop-color="#9e8267"/>
                                </linearGradient>
                                <linearGradient id="piresCorpo" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#c3ab91"/>
                                    <stop offset="45%" stop-color="#f5eadb"/>
                                    <stop offset="100%" stop-color="#8b6f55"/>
                                </linearGradient>
                                <radialGradient id="cafeSuperficie" cx="45%" cy="45%" r="55%">
                                    <stop offset="0%" stop-color="#3c1f0f"/>
                                    <stop offset="72%" stop-color="#221006"/>
                                    <stop offset="100%" stop-color="#6b3e1f"/>
                                </radialGradient>
                                <linearGradient id="graoCafe" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#9a6234"/>
                                    <stop offset="55%" stop-color="#582f13"/>
                                    <stop offset="100%" stop-color="#2b1407"/>
                                </linearGradient>
                                <radialGradient id="mesaSombra" cx="50%" cy="50%" r="50%">
                                    <stop offset="0%" stop-color="#070301" stop-opacity="0.88"/>
                                    <stop offset="100%" stop-color="#070301" stop-opacity="0"/>
                                </radialGradient>
                            </defs>

                            <!-- Sombra sobre a bancada de madeira -->
                            <ellipse cx="122" cy="173" rx="86" ry="13" fill="url(#mesaSombra)"/>

                            <!-- Vapor aromático subindo da xícara -->
                            <path class="footer-vapor-1" d="M108 78c-12-16 14-27 2-44-6-9-4-17 4-24-2 9 3 15 10 23 12 15-10 28-4 45h-12Z" fill="url(#vaporGrad)"/>
                            <path class="footer-vapor-2" d="M128 76c-8-14 12-23 3-38-5-8-2-15 4-21-1 7 2 13 8 20 9 13-9 24-4 39h-11Z" fill="url(#vaporGrad)"/>

                            <!-- Grãos de café atrás/ao redor do pires -->
                            <g>
                                <ellipse cx="195" cy="160" rx="11" ry="8" transform="rotate(-18 195 160)" fill="url(#graoCafe)" stroke="#be8852" stroke-width="0.8"/>
                                <path d="M186 162c6-2 12-3 17-4" stroke="#241005" stroke-width="1.5" stroke-linecap="round"/>

                                <ellipse cx="212" cy="169" rx="10" ry="7" transform="rotate(22 212 169)" fill="url(#graoCafe)" stroke="#be8852" stroke-width="0.8"/>
                                <path d="M204 166c5 3 10 5 16 6" stroke="#241005" stroke-width="1.4" stroke-linecap="round"/>

                                <ellipse cx="44" cy="166" rx="10" ry="7" transform="rotate(-24 44 166)" fill="url(#graoCafe)" stroke="#be8852" stroke-width="0.8"/>
                                <path d="M36 169c5-2 10-4 15-5" stroke="#241005" stroke-width="1.4" stroke-linecap="round"/>
                            </g>

                            <!-- Pires de porcelana -->
                            <ellipse cx="118" cy="160" rx="68" ry="15" fill="url(#piresCorpo)"/>
                            <ellipse cx="118" cy="157" rx="58" ry="11" fill="#cbb399" fill-opacity="0.45"/>
                            <ellipse cx="118" cy="156" rx="34" ry="7" fill="#5e432c" fill-opacity="0.35"/>

                            <!-- Grãos pequenos pousados no pires -->
                            <ellipse cx="70" cy="158" rx="6" ry="4.2" transform="rotate(15 70 158)" fill="url(#graoCafe)"/>
                            <ellipse cx="82" cy="161" rx="5.5" ry="3.8" transform="rotate(-12 82 161)" fill="url(#graoCafe)"/>
                            <ellipse cx="163" cy="160" rx="6" ry="4.2" transform="rotate(-20 163 160)" fill="url(#graoCafe)"/>

                            <!-- Alça da xícara -->
                            <path d="M161 95c22-2 29 14 21 30-6 12-18 16-28 16" stroke="#e8dac8" stroke-width="10" stroke-linecap="round"/>
                            <path d="M161 95c20-2 26 13 19 27-5 10-16 14-25 14" stroke="#9e8267" stroke-width="4" stroke-linecap="round"/>

                            <!-- Corpo da xícara -->
                            <path d="M72 86h92c0 38-15 68-46 68S72 124 72 86Z" fill="url(#xicaraCorpo)"/>
                            <!-- Borda superior da xícara -->
                            <ellipse cx="118" cy="86" rx="46" ry="11" fill="#f7ede0" stroke="#c9b093" stroke-width="1.2"/>
                            <!-- Café dentro da xícara -->
                            <ellipse cx="118" cy="86.5" rx="41" ry="8.5" fill="url(#cafeSuperficie)"/>
                            <!-- Brilho sutil da crema -->
                            <path d="M87 86c10-4 32-5 52-1" stroke="#b97b42" stroke-opacity="0.55" stroke-width="1.5" stroke-linecap="round"/>

                            <!-- Emblema de grão de café na frente da xícara -->
                            <g transform="translate(118 122) rotate(18)">
                                <ellipse cx="0" cy="0" rx="7.5" ry="11" fill="#4e2912"/>
                                <path d="M-1 -9.5c2.2 5.5 2.2 13.5 0 19" stroke="#e9dac7" stroke-width="1.8" stroke-linecap="round"/>
                            </g>

                            <!-- Grãos em primeiro plano na frente do pires -->
                            <ellipse cx="165" cy="173" rx="11.5" ry="8" transform="rotate(12 165 173)" fill="url(#graoCafe)" stroke="#c78d54" stroke-width="0.9"/>
                            <path d="M156 171c6 2 13 3 18 4" stroke="#241005" stroke-width="1.6" stroke-linecap="round"/>

                            <ellipse cx="188" cy="176" rx="9.5" ry="6.8" transform="rotate(-25 188 176)" fill="url(#graoCafe)" stroke="#c78d54" stroke-width="0.8"/>
                            <path d="M180 179c5-2 10-4 15-5" stroke="#241005" stroke-width="1.4" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Barra inferior com divisória dourada e grão central -->
            <div class="footer-inferior">
                <div class="footer-inferior-divisor" aria-hidden="true">
                    <span class="footer-divisor-grao">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                            <ellipse cx="12" cy="12" rx="6" ry="9" transform="rotate(-24 12 12)" fill="#4b2811"/>
                            <path d="M9.5 5.2c1.6 4.2 3.4 9.4 5 13.6" stroke="#e6c496"/>
                        </svg>
                    </span>
                </div>
                <p>&copy; 2026 Café ao Ponto · Projeto fictício de portfólio.</p>
            </div>
        </div>
    </footer>
