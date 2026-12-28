# Explicação do projeto Café ao Ponto

> **Atualização de segurança (Etapa 2):** este guia foi escrito antes das correções de segurança. Foram feitas estas mudanças:
> o cadastro público (`cadastro.php`, `registrar.php`) e o `gerar_senha.php` foram **removidos**; o primeiro administrador é criado
> pelo terminal (`ferramentas/criar_primeiro_admin.php`); credenciais e chaves ficam no arquivo `.env` (nunca no código); o logout
> agora é um formulário POST com token CSRF; o blog passou a consultar o Blogger por `blog/api.php`; o botão do WhatsApp foi removido.
> Os trechos abaixo que ainda citam o contrário estão marcados com **(mudou)**. Veja o `README.md` e `docs/security-report.md`.

## 1. O que é este projeto

O Café ao Ponto é um site de cafeteria artesanal fictícia para portfólio. Ele apresenta a empresa, o cardápio, uma loja, um formulário de contato, um blog e uma área administrativa com login.

As tecnologias usadas são:

- HTML para organizar o conteúdo;
- CSS para cores, tamanhos, espaçamentos e responsividade;
- JavaScript para interações, animações e carregamento do blog;
- PHP para montar as páginas, receber formulários e controlar o login;
- MySQL para guardar usuários e tokens de acesso;
- Bootstrap para o carrossel da página inicial.

O projeto usa PHP procedural. Isso significa que o código é executado em sequência, sem framework e sem uma arquitetura complicada.

## 2. Estrutura das pastas

```text
cafe_ao_ponto/
├── index.php
├── autenticacao/
│   ├── autenticar.php
│   ├── entrar.php
│   └── sair.php
├── configuracao/
│   ├── ambiente.php
│   ├── autenticacao.php
│   ├── banco_de_dados.sql
│   ├── conexao.php
│   ├── seguranca.php
│   └── usuario_mysql.sql
├── componentes/
│   ├── cabecalho.php
│   ├── menu.php
│   ├── rodape.php
│   └── verificar_sessao.php
├── administracao/
│   └── painel.php
├── paginas/
│   ├── cardapio.php
│   ├── contato.php
│   ├── enviar_contato.php
│   ├── inicio.php
│   ├── loja.php
│   └── sobre.php
├── recursos/
│   ├── bibliotecas/bootstrap/
│   │   ├── css/
│   │   └── javascript/
│   ├── css/
│   ├── imagens/
│   └── javascript/
└── blog/
    ├── index.php
    ├── css/
    └── javascript/
```

`autenticacao/` guarda as páginas e os processos de entrada e saída do usuário (o cadastro público foi removido).

`configuracao/` guarda a conexão com o MySQL e o arquivo usado para criar o banco.

`componentes/` contém trechos reaproveitados em várias páginas. Assim, o cabeçalho, o menu e o rodapé não precisam ser copiados em todos os arquivos.

`administracao/` contém o painel protegido e a ferramenta que gera um hash de senha.

`paginas/` contém as páginas principais do site.

`recursos/` guarda CSS, JavaScript, imagens e a biblioteca Bootstrap.

`blog/` contém a página do blog, seu CSS e o JavaScript que consulta a API do Blogger.

## 3. Como o site começa

O navegador abre `index.php`. No começo do arquivo são definidas variáveis simples:

```php
$urlBase = '';
$tituloPagina = 'Café ao Ponto';
$cssPagina = 'inicio.css';
```

Depois, `require` carrega os arquivos na ordem:

```php
require __DIR__ . '/componentes/cabecalho.php';
require __DIR__ . '/componentes/menu.php';
require __DIR__ . '/paginas/inicio.php';
require __DIR__ . '/componentes/rodape.php';
```

`__DIR__` representa a pasta do arquivo atual. Isso evita que o PHP procure um componente no lugar errado.

`$urlBase` ajuda os links do HTML. Na raiz, seu valor é vazio. Em uma página dentro de `paginas/`, o valor é `../`, que significa “voltar uma pasta”.

No final, a página carrega o Bootstrap e `recursos/javascript/principal.js`.

## 4. Explicação das tags HTML

`<!DOCTYPE html>` informa que o documento usa HTML5.

`<html lang="pt-br">` envolve a página e informa que o idioma é português do Brasil.

`<head>` guarda informações que não aparecem como conteúdo principal, como título, CSS e codificação.

`<body>` contém tudo que aparece na tela. O atributo `class` permite aplicar CSS.

`<header>` representa um cabeçalho. É usado no menu e nos títulos de algumas páginas.

`<nav>` identifica uma área de navegação. Em `componentes/menu.php`, ela reúne os links principais.

`<main>` contém o assunto principal da página.

`<section>` separa uma parte do conteúdo, como destaques, produtos ou contato.

`<div>` cria uma divisão genérica usada para agrupar elementos.

`<h1>` é o título principal. `<h2>` é um subtítulo de seção.

`<p>` cria um parágrafo.

`<a>` cria um link. `href` informa o destino:

```html
<a href="paginas/cardapio.php">Cardápio</a>
```

`<img>` exibe uma imagem. `src` é o endereço e `alt` descreve a imagem:

```html
<img src="recursos/imagens/espresso.svg" alt="Xícara de espresso">
```

`<form>` reúne campos enviados ao servidor. `action` define o arquivo que recebe os dados e `method="POST"` define o método:

```html
<form action="enviar_contato.php" method="POST">
```

`<label>` apresenta o nome de um campo. Seu atributo `for` aponta para o `id` do campo.

`<input>` cria campos curtos. Os atributos mais usados são `type`, `name`, `id`, `required` e `placeholder`.

`<textarea>` cria um campo de texto maior, usado para a mensagem do contato.

`<button>` cria um botão. `type="submit"` envia um formulário.

`<footer>` representa o rodapé com contato e redes sociais.

`<script>` carrega ou contém JavaScript. O atributo `src` aponta para o arquivo.

`<link>` liga um CSS ao HTML. `rel="stylesheet"` informa que o arquivo é uma folha de estilos.

`<meta>` fornece informações ao navegador. `charset="UTF-8"` permite acentos e `viewport` ajuda na adaptação para celulares.

## 5. Explicação do CSS

Um seletor escolhe o elemento que receberá um estilo:

```css
.site-header {
    position: fixed;
    padding: 12px;
}
```

`.site-header` é uma classe. Classes começam com ponto e podem ser usadas em vários elementos.

Um identificador começa com `#` e normalmente aponta para um elemento único:

```css
#cardapio article {
    overflow: hidden;
}
```

Dentro das chaves, `padding` é uma propriedade e `12px` é seu valor.

Exemplos do projeto:

- `color` muda a cor do texto;
- `background` muda o fundo;
- `margin` cria espaço por fora;
- `padding` cria espaço por dentro;
- `width` define largura;
- `height` define altura;
- `border` cria borda;
- `border-radius` arredonda os cantos.

Flexbox organiza itens em uma direção:

```css
.site-nav {
    display: flex;
    justify-content: center;
}
```

Grid cria linhas e colunas:

```css
.cardapio-grade {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
}
```

Responsividade é a adaptação para telas menores. Em `responsivo.css`, `@media` aplica regras apenas em certas larguras:

```css
@media (max-width: 768px) {
    .site-nav {
        display: none;
    }
}
```

`:hover` muda o estilo quando o mouse passa sobre um elemento:

```css
.botao-link:hover {
    transform: translateY(-2px);
}
```

## 6. Explicação do JavaScript

`const` cria uma variável que não será reatribuída. `let` cria uma variável que pode receber outro valor.

Uma função agrupa uma tarefa:

```javascript
function exibirMensagem(texto) {
    const mensagem = document.querySelector("#mensagem-status");
    if (mensagem) {
        mensagem.textContent = texto;
    }
}
```

`querySelector` seleciona um elemento do HTML. `addEventListener` espera um evento:

```javascript
document.addEventListener("DOMContentLoaded", function () {
    configurarEventos();
});
```

No arquivo `principal.js`, o código observa a rolagem, controla o menu e mostra cartões com animação. A alteração de classes é feita com `classList.add`, `classList.remove` ou `classList.toggle`.

O carrossel principal usa o JavaScript do Bootstrap. Os atributos `data-bs-ride`, `data-bs-target` e `data-bs-slide` informam ao Bootstrap como trocar os slides.

Em `blog/javascript/blog.js`, `fetch()` consulta `blog/api.php`, um intermediário em PHP que guarda a chave e chama a API do Blogger **(mudou: antes o JavaScript chamava o Google direto, com a chave exposta)**. O código:

1. monta o endereço da API;
2. busca os posts;
3. converte a resposta para JSON;
4. cria cartões;
5. permite busca, categorias e paginação.

Os formulários principais também têm validações HTML, como `required` e `minlength`.

## 7. Explicação do PHP

`<?php` inicia um trecho PHP.

`session_start()` inicia ou recupera a sessão do visitante.

`require_once()` carrega outro arquivo uma única vez. `require()` também carrega um arquivo e interrompe a página se ele não existir.

`include()` funciona de forma parecida, mas normalmente gera apenas um aviso se o arquivo faltar.

`if` executa um trecho quando uma condição é verdadeira. `else` executa a alternativa.

`$_POST` contém dados enviados com `method="POST"`. O contato usa:

```php
$nome = trim($_POST['nome'] ?? '');
```

`$_GET` contém valores enviados pela URL, como `?erro=1`.

`$_SESSION` guarda informações do usuário entre páginas:

```php
$_SESSION["usuario_id"] = $usuario["id"];
```

`header("Location: ...")` redireciona o navegador. Ele deve ser usado antes de qualquer HTML.

`empty()` verifica se um valor está vazio. `isset()` verifica se uma variável ou posição existe.

O formulário envia os dados para o arquivo indicado em `action`. No login, `autenticar.php` procura o e-mail no banco e verifica a senha. Não existe mais cadastro público: o administrador é criado pelo terminal com `ferramentas/criar_primeiro_admin.php`, que cria o hash com `password_hash()`.

A sessão identifica quem está conectado. `sair.php` (só aceita POST com token CSRF) apaga a sessão, os cookies e os tokens “lembrar-me” da conta. O painel é protegido porque carrega `componentes/verificar_sessao.php` antes de mostrar o HTML.

## 8. Explicação do banco de dados

MySQL é o sistema que guarda dados organizados. Uma tabela se parece com uma planilha:

- coluna: tipo de informação, como `nome` ou `email`;
- linha: um registro completo de usuário;
- chave primária: valor único que identifica a linha;
- `AUTO_INCREMENT`: gera automaticamente o próximo número.

O banco usado é `cafe_ao_ponto`.

O arquivo SQL cria as tabelas `usuarios` e `lembrar_me_tokens`. Exemplos de comandos:

- `INSERT` adiciona uma linha;
- `SELECT` procura dados;
- `UPDATE` altera dados;
- `DELETE` remove dados.

`configuracao/conexao.php` cria a conexão PDO:

```php
$dsn = "mysql:host={$servidor};dbname={$nomeBanco};charset=utf8mb4";
$pdo = new PDO($dsn, $usuarioBanco, $senhaBanco);
```

As consultas preparadas separam o comando dos dados:

```php
$consulta = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
$consulta->execute(["email" => $email]);
```

Isso ajuda a impedir SQL Injection.

`password_hash()` transforma a senha em um hash seguro. `password_verify()` compara a senha digitada com o hash. Senhas reais não devem aparecer no SQL nem nesta documentação.

## 9. Caminho completo de login (o cadastro público foi removido)

### Login

1. O usuário abre `autenticacao/entrar.php`.
2. Digita o e-mail e a senha.
3. O formulário envia os dados por POST.
4. `autenticacao/autenticar.php` recebe os dados.
5. O PHP procura o usuário no banco com uma consulta preparada.
6. `password_verify()` verifica a senha.
7. O PHP cria valores em `$_SESSION`.
8. Se “Lembrar-me” estiver marcado, também cria um token e cookies.
9. O usuário é enviado para `administracao/painel.php`.

### Cadastro de administrador **(mudou)**

Não existe mais cadastro pelo navegador. O primeiro administrador é criado no terminal:

1. `php ferramentas/criar_primeiro_admin.php`
2. O script pede nome, e-mail e senha (digitada sem aparecer na tela, mínimo de 12 caracteres).
3. Se já existir um administrador, o script recusa e não altera nada.
4. A senha é protegida com `password_hash()` antes de ir para a tabela `usuarios`.

## 10. Como apresentar o projeto

“Este é o Café ao Ponto, um site de cafeteria feito com HTML, CSS, JavaScript, PHP, MySQL e Bootstrap.”

“Organizei os arquivos por responsabilidade. A pasta `paginas` contém o conteúdo, `componentes` evita repetir cabeçalho e rodapé, `autenticacao` cuida dos usuários e `configuracao` cuida do banco.”

“A página inicial começa em `index.php`. Ela carrega componentes e a página `inicio.php`. O Bootstrap controla o carrossel.”

“O cardápio mostra produtos divididos por categorias. Os botões da loja levam ao formulário de contato (demonstrativo).”

“A página de contato envia nome e mensagem por POST (com token CSRF) para `enviar_contato.php`, que apenas exibe o resumo: o formulário é demonstrativo e nada é armazenado ou enviado.”

“O login procura o usuário com uma consulta preparada e usa `password_verify`. A senha do administrador é protegida com `password_hash` antes de salvar (pelo script de terminal).”

“Depois do login, uma sessão identifica o usuário. O painel chama `verificar_sessao.php`, por isso uma pessoa sem login não consegue acessá-lo.”

“O banco MySQL possui uma tabela de usuários e outra para tokens da opção lembrar-me.”

“O blog consulta posts do Blogger com JavaScript e reaproveita o mesmo cabeçalho e rodapé do restante do site.”

“Com isso, o projeto ficou separado, mais fácil de estudar e sem mudar seu funcionamento principal.”

## 11. Perguntas que o professor pode fazer

1. **Qual é a diferença entre HTML, CSS e JavaScript?** HTML organiza, CSS estiliza e JavaScript adiciona comportamento.
2. **Por que o projeto usa PHP?** Para montar páginas, processar formulários, acessar o banco e controlar sessões.
3. **Para que serve o banco de dados?** Para guardar usuários e tokens de login.
4. **O que é uma sessão?** É uma forma de manter dados do usuário entre diferentes páginas.
5. **Por que usar `password_hash`?** Para não salvar a senha verdadeira.
6. **Para que serve `password_verify`?** Para comparar a senha digitada com o hash salvo.
7. **Qual é a diferença entre `include` e `require`?** Se o arquivo de `require` faltar, a execução para; `include` normalmente apenas avisa.
8. **Para que serve o atributo `action`?** Indica qual arquivo receberá o formulário.
9. **O que é uma consulta preparada?** É uma consulta SQL que usa marcadores para separar os dados do comando.
10. **Como ela evita SQL Injection?** O PDO trata o valor enviado como dado, e não como parte do SQL.
11. **Como funciona a responsividade?** O CSS usa medidas flexíveis e regras `@media` para telas menores.
12. **Para que serve o Bootstrap?** Neste projeto, principalmente para o carrossel e seus controles.
13. **O que significa `../`?** Voltar uma pasta no caminho.
14. **Para que serve `__DIR__`?** Retorna a pasta do arquivo PHP atual.
15. **Por que existem componentes?** Para reaproveitar cabeçalho, menu e rodapé sem copiar código.
16. **O que é PDO?** É a interface do PHP usada para conectar e consultar bancos.
17. **O que é uma chave primária?** É uma coluna que identifica cada linha de forma única.
18. **O que faz `AUTO_INCREMENT`?** Cria automaticamente o próximo número do ID.
19. **O que faz `$_POST`?** Guarda dados enviados por formulário POST.
20. **O que faz `$_GET`?** Guarda parâmetros enviados pela URL.
21. **O que faz `isset()`?** Verifica se um valor existe.
22. **Como o painel é protegido?** Ele carrega `verificar_sessao.php` antes de exibir a página.
23. **Como funciona o logout?** Remove token, cookies e sessão e volta ao login.
24. **Como o blog recebe posts?** O JavaScript usa `fetch()` para consultar a API do Blogger.
25. **Por que usar UTF-8?** Para exibir corretamente acentos e caracteres especiais.

## 12. Como executar o projeto

1. Coloque a pasta dentro de `C:\xampp\htdocs`.
2. Abra o painel do XAMPP.
3. Inicie Apache e MySQL.
4. Abra `http://localhost/phpmyadmin/`.
5. Use a opção **Importar** e escolha `configuracao/banco_de_dados.sql`.
6. Crie o usuário do banco com `configuracao/usuario_mysql.sql` (troque o texto de senha de exemplo antes!) e copie `.env.example` para `.env`, preenchendo `DB_USUARIO` e `DB_SENHA` **(mudou: as credenciais não ficam mais em `conexao.php`)**.
7. Crie o primeiro administrador pelo terminal: `C:\xampp\php\php.exe ferramentas\criar_primeiro_admin.php` **(mudou: não existe mais cadastro pelo navegador)**.
8. Abra:

```text
http://localhost/cafe-ao-ponto/
```

Se a pasta for renomeada para `cafe_ao_ponto`, use:

```text
http://localhost/cafe_ao_ponto/
```

## 13. Erros comuns

**Página não encontrada:** confira o nome da pasta no endereço e se Apache está iniciado.

**CSS não carrega:** confira o `href`, o nome do arquivo e a quantidade de `../`.

**Imagem não aparece:** confira o `src`. Imagens externas também dependem de internet.

**Erro de conexão:** inicie MySQL e confira `configuracao/conexao.php`.

**Banco não encontrado:** importe o SQL e confirme que o banco se chama `cafe_ao_ponto`.

**Tabela não encontrada:** importe novamente `banco_de_dados.sql` e confira as tabelas no phpMyAdmin.

**Sessão não iniciada:** use `session_start()` antes de qualquer saída HTML.

**Redirecionamento não funciona:** `header()` precisa ser executado antes de textos ou tags HTML.

**Formulário não envia:** confira `method`, `action` e o atributo `name` dos campos.

**Caminho `../` incorreto:** lembre que cada `../` volta uma pasta a partir do arquivo acessado.

**Login sempre falha:** confira se o usuário possui um hash real na coluna `senha_hash`. O texto `SUBSTITUA_PELO_HASH_GERADO` não é uma senha válida.

**Blog não carrega:** confira a internet, `BLOGGER_BLOG_ID` e `BLOGGER_API_KEY` no `.env` e o console do navegador.

**Caracteres aparecem estranhos:** salve os arquivos como UTF-8 e mantenha `<meta charset="UTF-8">`.
