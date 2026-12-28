# Mapa de Dados Pessoais — Café ao Ponto

**Versão:** v1 (minuta técnica) | **Status:** Preliminar | **Data:** 20/12/2026
**Responsável técnico / Encarregado:** `PENDENTE DE VALIDAÇÃO`

> Este mapa descreve **o que o código deste projeto efetivamente faz** (verificado na leitura do código e em testes).
> O projeto é **demonstrativo de portfólio**, sem empresa real. Tudo que depende de definição jurídica ou empresarial
> está marcado `PENDENTE DE VALIDAÇÃO`. **Não é parecer jurídico nem declaração de conformidade com a LGPD.**

## 1. Atividades de tratamento

### A001 — Autenticação do painel administrativo

| Campo | Valor |
|---|---|
| Finalidade | Permitir que administradores entrem no painel e se mantenham autenticados |
| Base legal | `PENDENTE DE VALIDAÇÃO` |
| Titulares | Administradores do site (no projeto demonstrativo: o próprio autor) |
| Dados comuns | Nome, e-mail, **hash** da senha (`password_hash`), data de criação, ID de usuário |
| Dados sensíveis (Art. 5º, II) | Não |
| Origem | Fornecidos pelo titular, via script de terminal (`ferramentas/criar_primeiro_admin.php`) |
| Onde fica | Tabela `usuarios` (MySQL); dados da sessão no armazenamento de sessões do PHP no servidor (`usuario_id`, nome, e-mail, última atividade, token CSRF) |
| Terceiros | Nenhum recebe esses dados a partir do código |
| Retenção | Conta: `PENDENTE DE VALIDAÇÃO`. Sessão: expira após **30 min** de inatividade (padrão configurável) |
| Controles | Hash de senha, mínimo de 12 caracteres, CSRF, cookies `HttpOnly`/`SameSite`, usuário de banco com menor privilégio |

### A002 — Proteção contra tentativas repetidas de login

| Campo | Valor |
|---|---|
| Finalidade | Bloquear temporariamente tentativas de adivinhar senhas (segurança) |
| Base legal | `PENDENTE DE VALIDAÇÃO` |
| Titulares | Quem tenta fazer login (administradores ou terceiros) |
| Dados | **HMAC-SHA256** do e-mail digitado e **HMAC-SHA256** do endereço IP + data/hora da falha (não guarda e-mail nem IP em texto puro) |
| Onde fica | Tabela `tentativas_login` |
| Retenção | Registros com mais de **24 horas** são apagados automaticamente pela aplicação (valor implementado; adequação jurídica `PENDENTE DE VALIDAÇÃO`) |
| Observação | O IP também aparece no log de acesso do servidor web (veja A007) |

### A003 — "Lembrar-me neste dispositivo" (opcional)

| Campo | Valor |
|---|---|
| `www.openstreetmap.org` | Quando o visitante clica em "Ver ponto no mapa" | Navegador | Coordenadas escolhidas na URL, IP e dados técnicos da conexão |
**Links de atribuição:** `openfreemap.org`, `openmaptiles.org` e `www.openstreetmap.org/copyright` aparecem como créditos do mapa. São acessados quando o visitante clica nesses links, não automaticamente ao carregar o mapa.
| Finalidade | Manter o administrador autenticado entre visitas, **somente se ele marcar a opção** |
| Base legal | `PENDENTE DE VALIDAÇÃO` |
| Dados | ID do usuário, *selector*, **hash SHA-256** do *validator*, datas de criação e expiração; dois cookies (`lembrar_selector`, `lembrar_validator`) |
| Onde fica | Tabela `lembrar_me_tokens` + cookies do navegador |
| Retenção | **30 dias**; token rotacionado a cada uso; apagado no logout (todos os dispositivos da conta); expirados são limpos no login |

### A004 — Formulário de contato (demonstrativo)

| Campo | Valor |
|---|---|
| Finalidade | Demonstrar um formulário de contato. **Nada é armazenado, enviado por e-mail ou por mensageiro** |
| Base legal | `PENDENTE DE VALIDAÇÃO` (a avaliar se há tratamento relevante, dado que o conteúdo só é devolvido na resposta da requisição) |
| Titulares | Visitantes que preencherem o formulário |
| Dados | Nome, mensagem, endereço de texto (opcional) e latitude/longitude (opcionais), digitados/escolhidos pelo visitante |
| Fluxo | Navegador → servidor (POST com token CSRF) → o PHP valida e **mostra um resumo na própria resposta**. Não grava em banco, arquivo nem e-mail |
| Cookie | `cafe_sessao` (apenas para o token CSRF; não contém a mensagem) |
| Retenção | Dados do formulário: **não retidos pela aplicação**. Logs do servidor: veja A007 |

### A005 — Localização do visitante e mapas

| Campo | Valor |
|---|---|
| Finalidade | Demonstrar mapa, endereço de um ponto e rota até a cafeteria fictícia |
| Base legal | `PENDENTE DE VALIDAÇÃO` (a permissão do navegador **não substitui**, por si só, a definição jurídica da base) |
| Titulares | Visitantes que usarem o mapa |
| Dados | **Mapa (automático ao abrir a página de contato):** o navegador pede *tiles*/fontes do mapa a `tiles.openfreemap.org` (IP, navegador e área visualizada). **Localização (só após aviso + confirmação + permissão do navegador):** latitude/longitude de alta precisão. **Ao escolher um ponto ou usar a localização:** as coordenadas vão ao Nominatim (endereço) e, ao pedir rota, ao `routing.openstreetmap.de` |
| Fluxo | Conexões feitas **direto do navegador do visitante** para esses serviços (o servidor do site não as envia nem as intermedeia) |
| Armazenamento no site | Nenhum. Se o visitante confirmar o ponto no formulário, as coordenadas seguem ao servidor apenas para exibir o resumo (A004) |
| Terceiros | OpenFreeMap, Nominatim/OpenStreetMap, routing.openstreetmap.de — papel jurídico e retenção: `PENDENTE DE VALIDAÇÃO` (consultar os termos/políticas de cada serviço) |
| Transferência internacional | `PENDENTE DE VALIDAÇÃO` (local de processamento desses serviços não foi verificado) |

### A006 — Imagens e recursos de terceiros nas páginas públicas

| Campo | Valor |
|---|---|
| Finalidade | Exibir fotos do cardápio/loja |
| Dados | Ao carregar a página, o navegador contata `images.unsplash.com` (IP, navegador, página de origem) |
| Terceiro | Unsplash — papel jurídico/retenção: `PENDENTE DE VALIDAÇÃO` |
| Observação | **Fontes (Google Fonts) foram hospedadas localmente**: não há mais contato com o Google para tipografia. As fotos do Unsplash continuam externas (podem ser baixadas e hospedadas localmente no futuro) |

### A007 — Logs técnicos e de acesso

| Campo | Valor |
|---|---|
| Finalidade | Diagnosticar erros e operar/proteger o servidor |
| Dados | **Log de erros da aplicação** (`logs/php-errors.log`): mensagens técnicas (sem senhas, sem corpo de formulários). **Log de acesso do servidor web (Apache):** IP, data/hora, URL, navegador — configurado **fora** do projeto |
| Proteção | `logs/` bloqueada pelo Apache e ignorada pelo Git |
| Retenção | `PENDENTE DE VALIDAÇÃO` (definir prazo e rotação; verificar eventual obrigação legal de guarda de registros) |

### A008 — Blog (API do Blogger)

| Campo | Valor |
|---|---|
| Finalidade | Exibir as publicações do blog do autor |
| Dados do visitante | O navegador conversa **apenas com o site** (`blog/api.php`); o **servidor** consulta o Google. As imagens das postagens são carregadas pelo navegador a partir dos servidores do Blogger/Google (sem enviar *referrer*) |
| Terceiro | Google (Blogger) — papel jurídico: `PENDENTE DE VALIDAÇÃO` |

## 2. Cookies, armazenamento no navegador e telemetria

| Nome | Tipo | Finalidade | Duração | Estritamente necessário? |
|---|---|---|---|---|
| `cafe_sessao` | Cookie próprio, `HttpOnly`, `SameSite=Lax`, `Secure` em HTTPS | Sessão (login e token CSRF) | Sessão do navegador (+ expira por inatividade no servidor) | Sim, para o login e o formulário. **Só é criado** nas páginas de login, painel, contato e envio do contato |
| `lembrar_selector`, `lembrar_validator` | Cookies próprios, `HttpOnly`, `SameSite=Lax`, `Secure` em HTTPS | "Lembrar-me" (somente se o administrador marcar) | 30 dias | Não (opcional, escolha do usuário) |

- **Sem** Google Analytics, pixels de publicidade, *session replay* ou SDKs de telemetria.
- **Sem** `localStorage`, `sessionStorage`, `IndexedDB` nem `document.cookie` no JavaScript do projeto (verificado por busca no código).

## 3. Inventário de serviços externos

| Serviço | Quando é contatado | Por quem | O que recebe |
|---|---|---|---|
| `images.unsplash.com` | Ao abrir páginas com fotos | Navegador | IP, navegador, página de origem |
| `tiles.openfreemap.org` | Ao abrir a página de contato (mapa) | Navegador | IP, navegador, área do mapa |
| `nominatim.openstreetmap.org` | Ao escolher um ponto/usar a localização | Navegador | Coordenadas, IP |
| `routing.openstreetmap.de` | Ao pedir uma rota | Navegador | Coordenadas de origem/destino, IP |
| Blogger API (`googleapis.com`) | Ao abrir o blog | **Servidor** | Chave de API e ID do blog. O Google também recebe o IP público do servidor, não diretamente o IP do visitante nessa comunicação |
| Imagens do Blogger/Google | Ao abrir o blog | Navegador | IP, navegador |
| `instagram.com` | Só se o visitante clicar no link | Navegador | — (link externo comum) |

**Limites de uso (projeto demonstrativo):** Nominatim e o serviço público de rotas do OpenStreetMap são serviços
comunitários com **políticas de uso próprias** (uso moderado, identificação adequada, sem garantia de disponibilidade).
Não use este projeto, como está, com tráfego real sem consultar essas políticas e avaliar alternativas.

## 4. Triagem de alto risco (Res. CD/ANPD nº 2/2022) e RIPD

`PENDENTE DE VALIDAÇÃO`. Não foi aplicado o teste cumulativo formal. Pontos a considerar na avaliação: geolocalização
precisa (A005), ausência de dados sensíveis, ausência de armazenamento do formulário, projeto sem escala comercial.
