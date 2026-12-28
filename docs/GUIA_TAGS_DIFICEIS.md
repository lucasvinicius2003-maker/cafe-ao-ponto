# Lembretes de tags e comandos

## `<aside class="...">`

- `<aside>` cria um bloco de conteúdo complementar ao conteúdo principal.
- É apropriado para informações laterais, avisos, biografias, links relacionados ou, neste projeto, os dados de contato.
- `class="contato-info"` não é outra tag: é um atributo que dá um nome ao elemento para que o CSS ou o JavaScript consiga localizá-lo.
- A tag precisa ser fechada com `</aside>`.

Exemplo:

```html
<aside class="contato-info">
    Informações adicionais
</aside>
```

## `<nav>`

- `<nav>` agrupa os links usados para navegar pelo site.
- Ela dá significado ao HTML e ajuda leitores de tela e mecanismos de busca a reconhecerem o menu.
- `aria-label` descreve qual navegação é aquela quando existe mais de uma na página.
- A tag precisa ser fechada com `</nav>`.

Exemplo:

```html
<nav class="site-nav" aria-label="Navegação principal">
    <a href="index.php">Início</a>
</nav>
```

## `<iframe>`

- `<iframe>` exibe outra página ou conteúdo externo dentro da página atual, como um mapa ou vídeo.
- Este projeto não possui nenhum `iframe` no momento.
- Use `title` para acessibilidade e só incorpore sites confiáveis.
- A tag precisa ser fechada com `</iframe>`.

Exemplo:

```html
<iframe src="endereco-do-conteudo" title="Mapa da cafeteria"></iframe>
```

## `require` no PHP

- `require` lê e executa outro arquivo PHP dentro do arquivo atual.
- Se o arquivo obrigatório não for encontrado, o PHP gera um erro e interrompe a execução.
- `__DIR__` representa a pasta do arquivo atual.
- `../` significa “voltar uma pasta”.
- Diferente de uma tag HTML, `require` é uma instrução do PHP.

Exemplo:

```php
require __DIR__ . '/../componentes/menu.php';
```

## `void`

- `void` é um tipo de retorno que informa que uma função executa uma ação, mas não devolve um valor.
- Este projeto não declara nenhuma função `void` no momento.
- Uma função `void` pode usar `return;` para terminar antes, mas não pode usar `return $valor;`.

Exemplo em PHP:

```php
function mostrarMensagem(string $mensagem): void
{
    echo $mensagem;
}
```

Exemplo em JavaScript:

```javascript
// Em JavaScript, "void" avalia uma expressão e sempre produz undefined.
const resultado = void console.log("Mensagem");
```

Na maioria dos códigos JavaScript comuns, não é necessário escrever `void`.
