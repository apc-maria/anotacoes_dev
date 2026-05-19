É uma linguagem orientada a objetos, interpretada pelo navegador, muito utilizada para manipulação do [[DOM]], dados e interação com o [[back-end]].
## Variáveis Primitivas e Compostas
*   **Primitivas**: guardam valores únicos e diretos, como textos, números e booleans.
*   **Compostas**: são estruturas que guardam outras estruturas, como arrays `[]` (lista ordenada) e objetos `{}` (conjuntos de chave:valor).
## Declarações e Variáveis
No JavaScript, as instruções são chamadas de declarações e são separadas por ponto e vírgula (`;`). Existem três tipos principais:
*   **`var`**: declara uma variável, opcionalmente inicializando com um valor. Atualmente está em desuso e é utilizado em sistemas legados.
*   **`let`**: declara uma variável local de bloco, opcionalmente inicializando com um valor; pode ter seu valor alterado.
*   **`const`**: declara uma constante de escopo de bloco, apenas para leitura.
    *   _Regra:_ sempre use `const` a menos que o dado precise ser alterado.
    *   _Referência constante:_ utiliza `const` para armazenar todos os elementos atribuídos pelo `=` (ex: `const listaDeTeclas = document.querySelectorAll('')`).
### Escopo
Trata-se do contexto atual de execução, em que valores e expressões são visíveis ou podem ser referenciados. Se uma variável ou expressão não estiver no escopo atual, não estará disponível para uso.
*   **Variável Global:** declarada fora de qualquer função. Estará disponível para qualquer outro código no documento.
*   **Variável Local:** declarada dentro de uma função. Está disponível somente dentro dessa função.
## Manipulação de Texto
São métodos utilizados para "fatiar" variáveis, por exemplo:
*   `charAt(índice)`: retorna a letra/número em uma posição específica.
*   `substring(início, fim)`: recorta um pedaço do texto. Ex: no código construído, utilizamos para separar os primeiros 9 dígitos e depois os dígitos verificadores do CPF.
## Ferramentas de Lógica
*   `parseInt()`: transforma um texto em número inteiro — essencial para fazer cálculos com valores vindos do `input.value` (que sempre é lido como texto pelo JS).
*   `indexOf()`: verifica se um valor existe dentro de um array.
*   `validity`: objeto nativo do navegador que informa o estado do input (se está vazio, com padrão errado, etc.).
*   `replace()`: serve para trocar ou remover caracteres.
*   **Arrow function** `=>`: forma reduzida de escrever funções.
*   **Template literals** (crase `` ` ``): permitem misturar texto com variáveis usando `${variavel}`.
### Regex
Utilizado para expressões regulares, como o uso de _patterns_ para verificar se o formato de e-mail ou senha está correto.
*   `.replace(/\D/g, '')` — pega tudo que não for número e substitui por nada.
*   `\D`: representa "não-dígitos" (letras, pontos, traços).
*   `\d`: representa "dígitos" — apenas números de 0 a 9.
*   `g`: significa "global" — procura no texto inteiro.
### Eventos — Ações do Usuário
*   `click`: quando o usuário clica.
*   `blur`: quando sai do campo e perde o foco.
*   `focus`: quando entra no campo e ganha o foco.
*   `submit`: quando tenta enviar o formulário.
*   `input`: quando tenta enviar um input.
*   Exemplo de uso: `('blur', evento => valida(evento.target))`
## Validações e API
### Validação de Formulários
*   **`required`**: validação nativa do [[HTML]] para campos obrigatórios.
*   **Customização**: podemos usar `input.setCustomValidity('mensagem')` para criar avisos personalizados exibidos ao usuário.
*   **Regex**: uso de `patterns` para verificar se o formato (como e-mail ou senha) está correto.
*   **`.preventDefault`**: ele previne que os padrões sejam executados e só executa os que são definidos pelo script.
### Manipulando Datas
Usamos o `new Date()` para acessar informações de tempo. Métodos comuns:
*   `getUTCFullYear()` — Ano
*   `getMonth()` — Mês
*   `getDay()` — Dia
### Consumo de API (ViaCEP)
Para buscar dados externos (como endereços), usamos a função `fetch`, que recebe a URL e um objeto de opções (`options`).
```plain
const options = {
  method: 'GET',
  mode: 'cors',
  headers: { 'content-type': '......' }
}
```
O objeto `options` precisa das seguintes informações:
*   **`method`**: define o tipo de requisição (GET).
*   **`mode`**: `cors` indica que a comunicação será feita entre diferentes aplicações.
*   **`headers`**: `content-type` define como queremos receber as informações.
## Boas Práticas
*   Use sempre variáveis com nomes pronunciáveis e que façam sentido com o que armazenam.
*   Sempre use ponto e vírgula (`;`) ao final das instruções.
*   Uma função deve ter apenas uma responsabilidade.
*   JavaScript é sensível a letras maiúsculas e minúsculas — atenção ao escrever.
*   Para seletores de busca, utilize aspas `('')`.