Para exibirmos dados em php possuímos as seguintes opções: 
- echo: para mostrar um texto ou uma variável
- print: para mostrar um texto
var_dump(); - serve para mostrar o conteúdo da variável e seu tipo. 
## Variáveis 
Utilizamos **`$`** para declarar uma variável, como por exemplo: 
- `$nome="maria";` para declarar uma string devemos informar o valor entre aspas. 
- `$idade = 21;` para declarar um inteiro.
- `$valor = 25.9;` para declarar um float
- `$vivo = false/true;` para declarar um boolean

Para concatenação de variáveis é possível usarmos o `.`, ex:
- `echo $nome.'idade'.$idade; `
#### Variáveis de Escape
- `\n` para quebra de linha
- `\t` para tabulação
#### Variável $argv e $argc
São variáveis usadas exclusivamente na linha de comando para manipular argumentos passados ao script. 
- **argv** é um array contendo os argumentos, sendo $argv[0] o nome do script, portanto seu valor mínimo é $argv[1].
- **argc** contém o número total de argumentos passados no argv.

### Variáveis superglobais
São variáveis internas que estão sempre acessíveis.
As variáveis ​​superglobais do PHP são:

- `$GLOBALS` - Um array que contém referências a todas as variáveis ​​globais do script.
- `$_SERVER` - Contém informações sobre o servidor web, incluindo cabeçalhos, caminhos e locais de scripts.
- `$_REQUEST` - Um array contendo dados das superglobais $_GET, $_POST e $_COOKIE
- `$_POST` - Uma matriz de variáveis ​​recebidas através do método HTTP POST, serve para enviar/modificar dados.
- `$_GET` - Uma matriz de variáveis ​​recebidas através do método HTTP GET,  serve para pedir/buscar dados.
- `$_FILES` - Uma matriz de itens enviados para o script atual através do método HTTP POST (nome do arquivo, tipo, tamanho)
- `$_ENV` - Armazena as variáveis ​​de ambiente passadas para o script atual
- `$_COOKIE` - Uma matriz de variáveis ​​passadas para o script atual via cookies HTTP
- `$_SESSION` - Uma matriz de variáveis ​​de sessão

#### Métodos GET x POST 
- **GET (buscar dados)**: Os dados são enviados visíveis na URL. É limitado em tamanho e ideal para consultas, buscas ou listagens. Pode ser salvo nos favoritos, mas nunca deve ser usado para senhas ou dados sensíveis. 
	- Use para: páginas de buscas, listagens de produtos, ou para acessar um artigo. Com endereço de e-mail ou os termos de busca ficam na URL, fica fácil salvar a página nos favoritos. 
- **POST (enviar dados)**: Os dados vão ocultos no corpo (body) da requisição. Não tem limite de tamanho e é idei
	- formulários de login, cadastros de usuários, envio de arquivos ou pagamentos. Isso garante que senhas e dados confidenciais não fiquem expostos no histórico ou na barra de endereço.
**POST/redirect/GET**
### Concatenação e Interpolação
- **Concatenação:** 
```php
echo "Nome do filme: ".$nomeFilme."\n";
```
- **Interpolação:** 
```php
echo "Nota do filme: $notaFilme\n";
```
Funcionam somente entre aspas duplas `" "`

### Tratamento de Dados
#### Strings
No php, strings também podem ser numéricas, ele tenta converter strings em números automaticamente em operações aritméticas. É uma pratica evitada para manter a segurança. 
#### Inteiros
#### Pontos Flutuantes
- float
- double 
---
## Operadores
### Atribuição
São usados para atribuir valor a uma variável, o operador básico é o `=`. 
Porém também existe operadores de atribuição combinados, que são uma forma "abreviada". Por exemplo, +=, que adiciona um valor à uma variável existente.
```php
$valor = 5;
$valor += 15;
```
Essa forma abreviada pode ser usada para os demais operadores aritméticos também. 
### Aritméticos
São operadores matemáticos usados para realizar operações básicas. Alguns operadores do php são: 
- + (adição)
- - (subtração)
- * (multiplicação)
- / (divisão)
- % (resto de divisão)
- ** (potência)
Ex: 
```php
$a = 10 + 5;
$b = 2;
echo $a / $b; // deve mostrar 7.5 
```
### Condicionais e de Comparação
São utilizados para comparar valores, eles retornam valores booleanos (verdadeiro ou falso).
- == (igual a)
- === (idêntico a)
- != (diferente de) | <> (diferente de)
- !== (não idêntico a)
A diferença entre igual/idêntico e entre diferente/não idêntico são os tipos que são levados em consideração. Por exemplo:
```php
$a = '1';
$b = 1;

var_dump($a == $b); // retorna true
var_dump($a === $b); // retorna false
var_dump($a != $b); // retorna false
var_dump($a !== $b); // retorna true
```
Pois igual ou diferente levam em conta o valor da variável, já idêntico ou não idêntico levam em consideração o tipo da variável. 
*** 
- > (maior que)
- >= (maior ou igual a)
- < (menor que)
- <= (menor ou igual a)
Ex:
```php
$a = 10;
$b = 5;

var_dump($a > $b); // retorna true
var_dump($a < $b); // retorna false
```
### Lógicos
são usados quando queremos verificar duas ou mais condições/expressões. Fazem comparação de valores booleanos e retornam resultados booleanos. 
Os principais e mais comuns operadores no php são:
- && (and)
- || (or)
- ! (not)
### Incremento e Decremento
**Incremento:** é usado para aumentar o valor de uma variável em 1. Existem dois tipos de operadores de incremento: 
- pré-incremento (++$variavel), aumenta o valor da variável em 1 antes de usar a variável em uma expressão. Por exemplo:
```php
$a = 10;

echo ++$a; // retorna 11, pois exibe primeiro
```
- pós-incremento (--$variavel), aumenta o valor da variável em 1 depois de usar a variável em uma expressão. Por exemplo:
```php
$a = 10;

echo $a++; // retorna 10, depois aumenta para 11
```
**Decremento:** é usado para diminuir o valor de uma variável em 1. Existem dois tipos de operadores de decremento: 
- pré-decremento (--$variavel), diminui o valor da variável em 1 antes de usar a variável em uma expressão.
- pós-decremento ($variavel--), diminui o valor da variável em 1 depois de usar a variável em uma expressão.
### Coalescência Nula
`? ?` É uma forma concisa de verificar se uma variável existe e não é nula, ele retorna o primeiro operando se existir e não for nulo, caso contrário, retorna o segundo.
``` php
$anoLancamento = $argv[1] ?? 2025;
```
`??=` é uma forma concisa de garantir que uma variável tenha um valor sem sobrescrever valores existente que sejam falsos (como 0, '' ", false ou []).
Deve ser usado somente para **definir um valor padrão a uma variável apenas se ela for null ou não existir**. 
### Outros Operadores
PHP ainda possui outros operadores, como de operação bit a bit, para lidar com operações em números binários, também possui operadores de texto e etc.

--- 
## Estruturas de Controle
### If/Elseif/Else
```php
if (expressão) {
	// codigo
}else{ 
	// codigo  
}
```
### Switch Case
```php
switch (expressão) {
	case 1:
		break;
	default:
		break;
}
```
### For
```php
for (inicialização; condição; incremento) {
    $somaDeNotas += $argv[$contador];
}
```
#### Foreach
```php 
foreach ($variavel) {
    // codigo
}
```
### While
```php
while (condicao){
    // faça
}
```
### Ternários 
`? :`  É uma forma concisa de escrever uma estrutura if-else em uma única linha, ideal para atribuições simples baseadas em condições. Avaliam uma condição e retornam um valor se verdadeiro e outro se falso. Sintaxe:
```php
condição ? valor_verdadeiro : valor_falso;
```
### Match
É uma forma concisa e poderosa de comparar valores, funcionando como um switch, porém de uma forma mais estrita.  Ela realiza comparação (`===`) , retorna um valor diretamente e não precisa de um break. 
```php
$genero = match($nomeFilme) {
    "Avatar - Fogo e Cinzas" => "Ficção Ciêntifica",
    default => "Gênero Desconhecido" // para quando não encontra match
};
```
Ela obrigatoriamente precisa de um valor default, caso não houver ela lança erro. 
### Do-while
Primeiro executa e depois verifica.
```php
do {
	// alguma ação
} while (condicao);
```

## Arrays 
```php
$variavel[
	lista de valores
];
```
#### array assossiativo 
Cria um mapa de valores, como se fosse um dicionário. 

[[Funções PHP]]


## Orientação a Objetos 
### Namespaces 
são usados para evitar conflitos de nomes entre classes, interfaces, funções e constantes. São utilizados para agrupar códigos relacionados sob um nome, que evita conflitos de nomenclatura quando o código cresce ou quando se utiliza código de multiplas fontes.
Devem ser declarados no início de um arquivo PHP, usando a palavra-chave `namespace`, seguida por um nome.
Ex: 
```php
<?php
namespace Html;
?>
```

[[JSON]]
[[html]]
[[banco de dados]]