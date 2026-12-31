# ☕ Café ao Ponto

## 🌐 Site publicado

Acesse a demonstração online: **[Visitar o Café ao Ponto](https://cafeaoponto.infinityfreeapp.com/)**

Site de uma **cafeteria artesanal fictícia**, feito em **PHP + MySQL (PDO) + JavaScript + HTML5 + CSS3**.

> ⚠️ **Projeto demonstrativo de portfólio.** O "Café ao Ponto" **não é uma empresa real**: não há pedidos,
> pagamentos nem atendimento. O formulário de contato **não armazena nem envia nada**,e os textos legais em `docs/` são **modelos técnicos sem validação jurídica**.

## O que o projeto mostra

- Site público (início, cardápio, loja, sobre, contato) com identidade visual própria e animações.
- Blog integrado à **API do Blogger**, por meio de um intermediário em PHP (a chave fica no servidor).
- **Mapa** (MapLibre GL + OpenFreeMap) com localização do visitante **somente após aviso e confirmação**,
  endereço (Nominatim) e rotas (OpenStreetMap), apenas para demonstração.
- Área administrativa com **autenticação segura**: sessão endurecida, proteção CSRF, limite de tentativas,
  "Lembrar-me" com rotação de token e logout por POST.

## Tecnologias

PHP 8.2+ · MySQL/MariaDB (PDO com *prepared statements*) · JavaScript puro · Bootstrap 5.3 · MapLibre GL JS · Apache (XAMPP).

## Requisitos

- [XAMPP](https://www.apachefriends.org/) com **PHP 8.2 ou superior**, Apache e MySQL/MariaDB.
- Extensões do PHP: `pdo_mysql`, `mbstring`, `curl` (já vêm ativadas no XAMPP).
- Módulos do Apache: `mod_headers` e `mod_authz_core` (padrão no XAMPP) e `AllowOverride All` na pasta `htdocs` (padrão).

## Instalação local no XAMPP

1. **Copie a pasta** do projeto para `C:\\xampp\\htdocs\\cafe-ao-ponto` (use um nome sem espaços ou acentos).
2. Abra o painel do XAMPP e **inicie Apache e MySQL**.
3. **Crie o banco:** abra `http://localhost/phpmyadmin/` → *Importar* → escolha `configuracao/banco_de_dados.sql`.
   (O arquivo pode ser importado de novo sem apagar dados.)
4. **Crie o usuário do banco com menor privilégio:** abra `configuracao/usuario_mysql.sql` num editor,
   **troque o texto `SUBSTITUA_POR_UMA_SENHA_FORTE` pelas suas senhas** (uma para cada usuário, diferentes entre si) e
   execute o conteúdo na aba *SQL* do phpMyAdmin. **Não publique essa cópia editada.**
5. **Configure as variáveis de ambiente:** copie `.env.example` para `.env` e preencha `DB_USUARIO`, `DB_SENHA`,
   `DB_CLI_USUARIO`, `DB_CLI_SENHA` e `APP_CHAVE` (instruções dentro do arquivo). No seu computador, use `APP_ENV=local`
   para ver erros detalhados; em qualquer servidor real, mantenha `APP_ENV=production`.
6. **Crie o primeiro administrador pelo terminal** (não existe cadastro pelo navegador):

   ```bat
   cd C:\\xampp\\htdocs\\cafe-ao-ponto
   C:\\xampp\\php\\php.exe ferramentas\\criar_primeiro_admin.php
   ```

   O script pede nome, e-mail e senha (mínimo de **12 caracteres**; a senha não aparece na tela e não fica salva em arquivo).
   Se já existir um administrador, ele recusa e não altera nada. Depois, remova o usuário temporário:
   `DROP USER 'cafe_cli'@'localhost';` e apague `DB_CLI_*` do `.env`.
7. **Abra o site:** `http://localhost/cafe-ao-ponto/` e o painel em `http://localhost/cafe-ao-ponto/autenticacao/entrar.php`.

## Variáveis de ambiente (`.env`)

Todas estão documentadas em `.env.example`. As principais: `APP_ENV`, `DB_*`, `APP_CHAVE`, `SESSAO_INATIVIDADE_MIN`,
`HSTS_ATIVO`, `CSP_MODO`, `BLOGGER_BLOG_ID` e `BLOGGER_API_KEY`. **O `.env` nunca deve ir para o GitHub.**

## Configurando o blog (Google Blogger API)

1. No [Google Cloud Console](https://console.cloud.google.com/) crie um projeto, ative a **Blogger API v3** e crie uma **chave de API**.
2. **Restrinja a chave** à *Blogger API v3*. Como a chave é usada pelo **servidor** (`blog/api.php`), restrições por
   "site/HTTP referrer" **não funcionam**; se o seu servidor tiver IP fixo, restrinja também por **endereço IP**.
3. Preencha `BLOGGER_BLOG_ID` (ID numérico do seu blog) e `BLOGGER_API_KEY` no `.env`.
4. Sem essas variáveis, a página do blog mostra uma mensagem de "blog não configurado" (comportamento esperado).

### 🔑 Se a chave antiga já esteve num repositório ou num arquivo compartilhado

Considere-a **comprometida**: no Google Cloud Console (*APIs e serviços → Credenciais*), crie uma nova chave restrita,
**exclua a antiga** e confira o uso/faturamento. Isso precisa ser feito **manualmente por você**; o código não faz isso.

## Segurança — o que está implementado

- Sem cadastro público; primeiro administrador criado só por CLI; senhas com `password_hash()` e mínimo de 12 caracteres.
- Sessão com `HttpOnly`, `SameSite=Lax`, `Secure` (em HTTPS), `use_strict_mode`, regeneração de ID no login e timeout por inatividade.
- **Token CSRF** em login, logout (agora POST) e contato; validação de entrada no servidor.
- **Limite de tentativas de login** (por e-mail e por IP; só guarda HMAC, não e-mail/IP em texto).
- "Lembrar-me" com *selector + validator* em hash, **rotação** a cada uso, expiração e limpeza; logout revoga todos os tokens da conta.
- PDO com *prepared statements* reais; usuário do banco com **menor privilégio**; `root` é recusado em produção.
- Credenciais **fora do código** (`.env`), erros **sem detalhes ao visitante** (log em `logs/`).
- Cabeçalhos: CSP, `nosniff`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, COOP e HSTS opcional.
- `.htaccess` bloqueia `.env`, `.sql`, `.md`, logs e as pastas internas.
- Blog sem `innerHTML` com conteúdo externo; links/imagens externas só `https`; fontes hospedadas localmente.

Para relatar vulnerabilidades de segurança, consulte **`SECURITY.md`**.

## Estrutura de pastas

```text
cafe-ao-ponto/
├── index.php                     página inicial
├── administracao/                painel (protegido por login)
├── autenticacao/                 login, autenticação e logout
├── blog/                         blog + api.php (intermediário do Blogger)
├── componentes/                  cabeçalho, menu, rodapé, verificação de sessão
├── configuracao/                 ambiente, segurança, conexão, SQL (bloqueada pelo Apache)
├── ferramentas/                  criar_primeiro_admin.php (somente terminal)
├── paginas/                      cardápio, loja, sobre, contato
├── recursos/                     css, javascript, imagens, fontes e bibliotecas
├── docs/                         documentação, LGPD e relatório de segurança
└── logs/                         logs técnicos (ignorados pelo Git)
```

## Executar na linha de comando (desenvolvimento)

Também funciona com o servidor embutido do PHP, mas **sem** as regras do `.htaccess`:
`php -S localhost:8000` (use `APP_ENV=local`). Para testar o bloqueio de arquivos, use o Apache.

## Checklist antes de publicar no GitHub

- [ ] `.env` **não** está na pasta que será enviada (rode `git status` e `git ls-files | grep -i env`).
- [ ] Nenhuma senha/chave no código (`git grep -nEi "AIza|password|senha"` e, se possível, rode o [Gitleaks](https://github.com/gitleaks/gitleaks)).
- [ ] A **chave antiga do Google foi revogada** no Cloud Console.
- [ ] `usuario_mysql.sql` está com o texto de exemplo (sem as suas senhas).
- [x] `LICENSE` e `SECURITY.md`: campos pendentes preenchidos.
- [ ] Dados pessoais revisados: só o Instagram profissional aparece no site (sem WhatsApp/telefone).
- [ ] Revisar `docs/privacy-policy.md` antes de qualquer uso real do projeto.
- [ ] Ativar *Private vulnerability reporting* e o *secret scanning* nas configurações do repositório.

## Licença

Código sob licença **MIT** (veja `LICENSE`). Fontes, bibliotecas e imagens têm licenças próprias (veja o final do `LICENSE`).
