# Política de Privacidade — Café ao Ponto

**Versão:** minuta v1 | **Última atualização:** 20/12/2026

> ⚠️ **Aviso importante.** O Café ao Ponto é um **projeto demonstrativo de portfólio**, de uma cafeteria **fictícia**.
> Este documento é um **modelo técnico** que descreve o que o código do projeto faz. **Não é parecer jurídico** nem declaração
> de conformidade com a LGPD (Lei nº 13.709/2018). Itens que dependem de definições do responsável estão marcados
> como **`PENDENTE DE VALIDAÇÃO`**.

## 1. Quem é o responsável pelo tratamento (controlador)

- Nome/razão social: `PENDENTE DE VALIDAÇÃO`
- CNPJ/CPF: `PENDENTE DE VALIDAÇÃO`
- Endereço: `PENDENTE DE VALIDAÇÃO`
- Encarregado de dados (DPO) e canal de contato: `PENDENTE DE VALIDAÇÃO`

Enquanto isso não for definido, **não há canal oficial** para solicitações de titulares. Este é um projeto de demonstração.

## 2. Quais dados este site trata

| Situação | Dados | Armazenados? |
|---|---|---|
| **Navegação pública** (início, cardápio, loja, sobre, blog) | Seu navegador se conecta a serviços de terceiros para carregar imagens (Unsplash) e, no blog, imagens do Blogger. Eles recebem seu IP e dados do navegador | O site **não** armazena |
| **Formulário de contato (demonstrativo)** | Nome, mensagem e, se você escolher, endereço e coordenadas | **Não.** O texto é exibido na resposta e descartado. Nada é gravado, enviado por e-mail ou por mensageiro |
| **Mapa e localização** | Ao abrir a página de contato o mapa é carregado de `tiles.openfreemap.org`. Se você usar sua localização ou escolher um ponto, as coordenadas podem ser enviadas ao Nominatim (endereço) e ao serviço de rotas do OpenStreetMap | O site **não** armazena |
| **Painel administrativo** (só administradores) | Nome, e-mail, hash da senha, dados de sessão; registros de tentativas de login (e-mail e IP **em hash**) | Sim, no banco de dados |
| **Logs técnicos** | Mensagens de erro da aplicação; log de acesso do servidor (IP, data/hora, URL, navegador) | Sim, no servidor — prazo `PENDENTE DE VALIDAÇÃO` |

Detalhes completos: [`data-map.md`](data-map.md).

## 3. Para que usamos os dados (finalidades) e base legal

| Finalidade | Base legal |
|---|---|
| Autenticar administradores e proteger o painel | `PENDENTE DE VALIDAÇÃO` |
| Bloquear tentativas repetidas de login (segurança) | `PENDENTE DE VALIDAÇÃO` |
| Demonstrar o formulário de contato | `PENDENTE DE VALIDAÇÃO` |
| Demonstrar mapa, endereço e rota | `PENDENTE DE VALIDAÇÃO` |
| Diagnóstico de erros e operação do servidor | `PENDENTE DE VALIDAÇÃO` |

## 4. Sua localização

- O site **só pede sua localização depois que você clica** em "Usar minha localização" **e confirma** o aviso exibido antes.
- Em seguida, **o navegador pede sua permissão**. Você pode **negar** e continuar usando o mapa normalmente.
- Se você permitir, as coordenadas podem ser enviadas a serviços externos de mapas (**Nominatim**, para descobrir o endereço, e
  **routing.openstreetmap.de**, para calcular a rota). Esses serviços também recebem o seu **endereço IP**.
- **Este site não armazena sua localização.** Se você confirmar um ponto no formulário, as coordenadas vão ao servidor
  somente para serem exibidas no resumo da própria resposta.
- Mesmo sem usar a localização, o **mapa** carrega imagens de `tiles.openfreemap.org`, que recebe seu IP e a área visualizada.

## 5. Cookies

| Cookie | Para que serve | Duração |
|---|---|---|
| `cafe_sessao` | Manter o login e proteger formulários (token anti-CSRF). Só é criado nas páginas de login, painel e contato | Até fechar o navegador |
| `lembrar_selector`, `lembrar_validator` | "Lembrar-me neste dispositivo" (administradores que marcarem a opção) | 30 dias |

O site **não usa** cookies de publicidade, análise de audiência nem rastreamento. Definição sobre aviso/banner de cookies:
`PENDENTE DE VALIDAÇÃO`.

## 6. Com quem os dados podem ser compartilhados

O navegador pode se comunicar diretamente com serviços externos utilizados pelo site:

- **Unsplash:** carregamento de imagens.
- **OpenFreeMap:** carregamento de mapas.
- **OpenStreetMap/Nominatim:** consulta de endereços e localização.
- **routing.openstreetmap.de:** cálculo de rotas.
- **Google/Blogger:** carregamento de imagens hospedadas no blog.

Esses serviços podem receber informações técnicas, como endereço IP, dados do navegador e, conforme a funcionalidade utilizada, informações sobre a localização ou área do mapa consultada.

Além disso, o servidor PHP do site consulta a **Blogger API** para carregar as publicações. Essa comunicação acontece entre o servidor e o Google. A chave de API fica armazenada no `.env` e não é enviada diretamente ao navegador do visitante.

Cada serviço possui sua própria política de privacidade. Papéis jurídicos, locais de processamento e eventuais transferências internacionais de dados: `PENDENTE DE VALIDAÇÃO`.

## 7. Por quanto tempo guardamos

| Dado | Prazo |
|---|---|
| Mensagens do formulário de contato | Não são guardadas |
| Sessão do painel | Expira após 30 min de inatividade |
| Tentativas de login (em hash) | 24 horas (apagadas automaticamente) |
| Token "lembrar-me" | 30 dias (ou até o logout) |
| Conta de administrador | `PENDENTE DE VALIDAÇÃO` |
| Logs de erro e de acesso | `PENDENTE DE VALIDAÇÃO` |

## 8. Como protegemos (medidas técnicas implementadas)

Senhas com `password_hash`; sessão com cookies `HttpOnly`/`SameSite` (e `Secure` em HTTPS); proteção CSRF; limite de tentativas de login;
banco com usuário de menor privilégio; credenciais fora do código; cabeçalhos de segurança (CSP etc.); erros sem detalhes ao visitante.
Nenhuma medida elimina todos os riscos, e **não afirmamos que o site é "100% seguro"**. Plano de resposta a incidentes (Art. 48):
`PENDENTE DE VALIDAÇÃO`.

## 9. Seus direitos (Art. 18 da LGPD)

Você pode solicitar, quando aplicável: confirmação do tratamento; acesso; correção; anonimização, bloqueio ou eliminação de dados
desnecessários ou tratados em desconformidade; portabilidade; informação sobre compartilhamento; informação sobre a possibilidade de não
consentir e suas consequências; revogação do consentimento; e revisão de decisões automatizadas.

**Como exercer:** o canal oficial está `PENDENTE DE VALIDAÇÃO` (veja a seção 1). Como o formulário de contato não guarda dados,
**não há conteúdo dele a acessar ou excluir**. Os únicos dados que o site guarda são os dos administradores e registros técnicos.
Os procedimentos internos para atender solicitações de titulares ainda precisam ser definidos pelo responsável antes de qualquer uso real do projeto.

## 10. Crianças e adolescentes

O site não é direcionado a crianças e não coleta dados de forma intencional para esse público. Avaliação do Art. 14 da LGPD:
`PENDENTE DE VALIDAÇÃO`.

## 11. Alterações

Esta minuta pode mudar. A data no topo indica a versão atual.
