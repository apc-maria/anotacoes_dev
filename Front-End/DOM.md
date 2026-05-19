_Document Object Model_

Modelo de Objeto de Documentos é uma interface de programação para documentos web. Ele representa a página de uma forma que os programas possam alterar a estrutura, o estilo e o conteúdo do documento.

## Conceitos Fundamentais
*   **Representação em nós e objetos:** as linguagens de programação podem interagir com a página. O elemento que antecede o `document` é a janela do navegador.
*   **Estrutura hierárquica:** o `document` está no topo como um objeto global e tem como elemento raiz a tag `html`, da qual todas as outras descendem.
*   **Árvore Genealógica:**
    *   Parent (Pai): O elemento acima (ex: `<html>` é pai do `<body>`).
    *   Child (Filho): Elementos nas ramificações abaixo.
    *   Atributos e Valores: Derivam diretamente das tags (ex: `src`, `class`, `id`).

## Importante
*   O DOM **não faz parte** do HTML ou do JavaScript! Ele é gerado pelo browser ao carregar a página, criando o documento e a interface. O JavaScript utiliza o DOM para se conectar ao HTML.
*   Para realizar a comunicação entre eles, é necessário inserir a tag `<script>` no arquivo HTML. Ela pode ser inserida no `head` ou no `body`, contudo, se o JS depende da estrutura HTML pronta e carregada, deve ser colocada logo antes do fechamento do **`body`**.

## Maneiras de Manipular o DOM
É possível manipular utilizando o **DevTools** do navegador na aba console. No [[JavaScript]], utilizamos o objeto `document.` — através do ponto (`.`), acessamos propriedades e métodos, possibilitando selecionar, alterar, deletar e criar elementos.
### Métodos principais
*   `document.querySelector('seletor')` — Seleciona o primeiro elemento que encontrar (usa a mesma sintaxe do CSS).
*   `document.querySelectorAll('seletor')` — Seleciona todos os elementos com o seletor especificado e cria uma lista.
*   `element.addEventListener('evento', função)` — Executa uma ação quando determinado evento acontece (como um click).