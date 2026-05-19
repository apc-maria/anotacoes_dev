## Semântica do HTML
*   Cada parágrafo deve ser envolvido em um elemento `<p>`.
*   Existem seis elementos de título: `<h1>`, `<h2>`, `<h3>`, `<h4>`, `<h5>`, `<h6>`. Cada um representa um nível diferente de conteúdo — h1 representa o título principal, h2 representa subtítulos, h3 sub-subtítulos e assim por diante.
*   Preferencialmente, deve ser usado somente um h1 por página, pois é o título de nível superior e os demais ficam abaixo dele.
*   É importante utilizar os títulos na ordem correta de hierarquia — não use h3 antes de h2, pois isso levará a resultados inesperados.
*   Também é possível fazer com que qualquer elemento se pareça com um título de nível superior; para isso, é utilizado o `<span>`. Ele agrupa o conteúdo para aplicar o CSS sem dar significado extra.
## Elementos de Block Level
Ocupam todo o espaço do elemento pai.
*   `<header>` — define o cabeçalho da página, geralmente com a logo.
*   `<main>` — compreende o conteúdo principal do corpo da página.
*   `<footer>` — define o rodapé da página, onde geralmente encontramos contatos, redes sociais e informações institucionais.
*   `<section>` — dentro do conteúdo principal, essa tag compreende uma seção da página.
*   `<article>` — inclui um artigo da página, muito utilizado em blogs e páginas de criação de conteúdo.
*   `<aside>` — representa uma seção que faz referência a outro conteúdo da página, como uma definição ou aviso.
*   `<nav>` — contempla o menu de navegação das páginas do site; dentro inserimos listas e links com a tag `<a href=""></a>`.
*   `<div>` — assim como as outras tags, também funciona como um container, porém a diferença é que a div não tem valor semântico — é apenas uma divisão na página para fins de layout.
    *   Serve apenas para auxiliar no posicionamento com o flexbox. É preciso ter cuidado ao utilizar muitas divs.
*   `<hr>` — constrói uma linha horizontal entre elementos, representando uma quebra de conteúdo.
*   `<img src="caminho da imagem">` — para adicionar imagens.
*   `<input type="search" placeholder="">` — utilizado para quando queremos que um texto apareça na barra de pesquisa.
### Listas

#### **Listas não ordenadas**
São usadas para marcar listas de itens para os quais a ordem não importa.
*   Toda lista não ordenada começa com `<ul>`, que envolve todos os itens da lista.
*   Cada item também precisa ser envolvido em um elemento `<li>` (elemento de lista).

#### **Listas ordenadas**
São listas em que a ordem dos itens é importante, ou seja, uma lista enumerada.
*   Toda lista ordenada deve começar com o elemento `<ol>`, que deve conter todos os itens da lista.
*   Cada item também deve ser envolvido em um elemento `<li>`.
É possível também aninhar listas uma dentro da outra — são lidas como sub-instruções.

### Ênfase e Importância
*   **Ênfase**: Em HTML usamos o elemento `<em>` para marcar tais instâncias, por exemplo: estou _feliz_ que _você_ chegou.
    *   Os navegadores exibem em itálico por padrão, porém pode ser feita a estilização com CSS — para isso, usaria um elemento `<span>`.
*   **Importância**: Usamos o elemento `<strong>` para marcar tais instâncias, por exemplo: estou contando com **você**.
    *   Os navegadores exibem em negrito por padrão, porém pode ser feita a estilização com CSS, usando o elemento `<span>`.
Também é possível utilizar os dois elementos juntos.

### Elementos de apresentação
*   `<i>` — É o itálico do HTML, tradicionalmente usado para palavras estrangeiras, designação taxonômica, termos técnicos, um pensamento...
*   `<b>` — É o negrito, tradicionalmente usado para palavras-chave, nomes de produtos, sentença principal...
*   `<u>` — É o sublinhado, usado tradicionalmente para nome próprio, erro de ortografia...