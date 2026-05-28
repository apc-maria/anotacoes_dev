## Funções integradas do php

### Strings
php possui muitas funções de string integradas, como por exemplo: 
- **strlen()** : função retorna o comprimento de uma string.
- **str_word_count()** : função que conta o número de palavras em uma string.
- **str_contains()** : verifica se uma string contém uma substring específica, se houver uma correspondência a função retorna um valor booleano verdadeiro, se não retorna falso. Essa função realiza uma pesquisa que é case sensetive. 
- **strpos()** : procura um texto específico dentro de uma string, se uma correspondência for encontrada, a função retorna a posição do caractere da primeira correspondência, se não ele retorna falso. 
- **str_starts_with()** : verifica se uma string começa com uma substring específica, se houver correspondência retorna um valor booleano verdadeiro, se não falso. também é case sensetive.
- **str_ends_with ()** : verifica se uma string termina com uma substring específica.
[Lista completa de funções para string](https://www.php.net/manual/en/ref.strings.php)
### Modificar Strings
Conjunto de funções integradas que podem ser usadas para modificar uma string.
- strtoupper() : retorna string em letras maiúsculas.
- strtolower() : retorna string em letras minúsculas.
- str_replace() : substitui alguns caracteres por outros em uma string.
- trim() remove qualquer espaço em branco do início ou do fim. 
- explode() : divide uma string em um array, o primeiro parametro da explode() representa o "separador", que especifica onde a string deve ser dividida.
- substr() : é usado para extrair uma parte de uma string (fatiar). É necessário especificar o índice inicial e o número de caracteres que deseja retornar.

### Números
- is_int() verifica se é um inteiro
- is_float verifica se é float
- is_numeric verifica se é um número ou uma sequência numérica
- intval() usada para obter o valor inteiro de uma variável

### Conversão de tipos (cast)
É possível converter uma variável colocando o tipo de conversão entre parênteses antes da variável ou valor que deseja converter.
- `(string)`- Converte para o tipo de dados String
- `(int)`- Converte para o tipo de dados Inteiro
- `(float)`- Converte para o tipo de dados Float
- `(bool)`- Converte para o tipo de dados Booleano
- `(array)`- Converte para o tipo de dados Array
- `(object)`- Converte para o tipo de dados Objeto
- `(unset)`- Obsoleto. Converte para o tipo de dados NULL.

### Constantes 
São como variáveis, exceto que quando definidas não podem ser alteradas ou redefinidas. São definidas com função ou palavra chave
- define() : é a função que define constantes em tempo de execução no escopo global e pode ser declarada dentro de blocos condicionais, mas não pode ser utilizada para definir constantes de classe.
	`define(constant_name, valor);`
- const é a palavra-chave que define uma constante em tempo de compilação. devem ser declaradas no escopo de nível superior, por serem definidas em compilação. Não podem ser declaradas dentro de funções ou blocos condicionais. Podem ser usadas para definir constantes de classe. 
	`const constant_name = valor`

### Arquivos 

* file_get_contents: é uma função utilizada para ler arquivos. Ex:
```php
$caminhoArquivo = __DIR__ . '/filme.json';
$conteudoArquivoFilme = file_get_contents($caminhoArquivo);
```
* file_put_contents: é utilizada para escrever em arquivos. Ex: 
```php
$filmeComoStringJson = json_encode($filme);
file_put_contents(__DIR__ . '/filme.json', $filmeComoStringJson);
```
* fgets(): é uma função nativa, que tem a ação de ler uma linha de um arquivo. essa função precisa de um lugar de onde ler essa informação e a constante STDIN fornece esse lugar. 
* STDIN: identificador do terminal, é uma constante pré-definida, representa o caminho ou fluxo de entrada padrão (teclado no terminal). No php são chamadas de recursos (resources).
 Ex: 
```php
echo "Digite o nome do titular da conta: ";
$nomeTitular = fgets(STDIN);
```
* fread() : ler um número determinado de bytes de um arquivo.
* fwrite: para escrever em um arquivo 
* fseek: navegar no arquivo para uma posição específica.
[Lista completa de funções para arquivos.](https://www.php.net/manual/en/ref.filesystem.php)

É importante relatar que estas funções podem ser utilizadas não somente em arquivos, pode realizar uma requisição HTTP ara o endereço passado por parâmetro, por exemplo: `file_get_contents('http://example.org')`

## Funções criadas
é um bloco de instruções que pode ser usado repetidamente em um programa, mas só é executada quando chamada.
### Função 
```php
function exibeMensagemLancamento($ano) {
    if ($ano > 2024) {
        echo "Este filme é um lançamento\n";
    } elseif ($ano >= 2022 && $ano <= 2024) {
        echo "Este filme ainda é atual\n";
    } else {
        echo "Este filme não é atual\n";
    }
}
exibeMensagemLancamento($anoLancamento);
```
#### Função com retorno
Sintaxe: 
```php
function incluidoNoPlano ($planoPrime, $anoLancamento) {
    return $planoPrime || $anoLancamento < 2022;
}
$incluidoNoPlano = incluidoNoPlano($planoPrime, $anoLancamento);
```
#### Parâmetros e retornos
Para adicionar robustez ao código, podemos indicar quais os tipos de parâmetros que serão passados e qual o valor do retorno.
*  *Quando deixamos explicito os tipos, estamos aumentando a segurança do código e facilitando a procura por erros.*
Por exemplo: deixa claro quais os valores que devem ser passados e que não há retorno nessa função (:void).
```php
function exibeMensagemLancamento(int $ano): void { 
    if ($ano > 2024) {
        echo "Este filme é um lançamento\n";
    } elseif ($ano >= 2022 && $ano <= 2024) {
        echo "Este filme ainda é atual\n";
    } else {
        echo "Este filme não é atual\n";
    }
}
```
Outro exemplo: aqui deixa claro que o retorno dessa função será um valor booleano.
```php
function incluidoNoPlano (bool $planoPrime, int $anoLancamento): bool {
    return $planoPrime || $anoLancamento < 2022;
}
```


### Parâmetros por referência 
Quando passamos uma variável por parâmetro, por via de regra o valor é copiado para um novo endereço de memória, ou seja, se alteramos esse parâmetro dentro da função, a variável que passamos continua inalterada. 
```php
function dobro(int $numero): int
{
    $numero *= 2; // O mesmo que $numero = $numero * 2;

    return $numero;
}
$valorOriginal = 2;
$novoValor = dobro($valorOriginal);

echo $valorOriginal; // Continua sendo 2
```
Mas há um jeito de informarmos que não queremos realizar a cópia e permitir que a variável seja manipulada. Isso é feito através de referências utilizando o `&` junto da variável no parâmetro.
```php
function dobro(int &$numero): int
{
    $numero *= 2;

    return $numero;
}
$valorOriginal = 2;
$novoValor = dobro($valorOriginal);

echo $valorOriginal; // Agora o valor é 4, já que foi alterado dentro da função
```
 Mas com isso, os valores literais não podem ser passados para parâmetros que esperam referências. Sempre precisamos de variáveis para isso, já que as variáveis são a forma de acessar endereços de memória.
```php
function dobro(int &$numero): int
{
    $numero *= 2;
}
dobro(2); // Isso vai gerar um erro
```

Exemplo visual:
 ![[pass-by-reference-vs-pass-by-value-animation.gif|350]]

A constante `__DIR__` é o que chamamos de uma constante mágica. Com ela, podemos recuperar o diretório do arquivo. Se usada dentro de um `include` ou `require`, o diretório do arquivo incluído será retornado.
// busca por arquivo por caminho absoluto

`require __DIR__."/funcoes.php";`

json_encode 
json_decode


isset() - verifica se uma variavel foi declarada e se o valor é diferente de null;

