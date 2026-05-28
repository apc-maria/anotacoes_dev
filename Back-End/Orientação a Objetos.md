O paradigma conhecido como POO possui 4 pilares
## 1. Abstração
Se refere à habilidade de nos focar nos aspectos essenciais do contexto onde estamos trabalhando.
É essencial trazer ao código somente os conceitos que precisam ser trazidos e **abstrair** o que não será necessário.
Exemplo (Screen-Match): ao modelar um `Filme`, não precisamos trazer a faixa de áudio, legenda, ou lista de atores. Apenas **nome, ano de lançamento, gênero e nota** são o suficiente para o escopo do projeto.

### Classes
É um novo "tipo" que estamos declarando,  um tipo complexo que é composto por outros tipos.
Sintaxe básica: 
* `class Filme{};` // tipo Filme

**Atributos ou Propriedades**: são as variáveis que declaramos dentro da classe.
```php
class Filme {
	public string $nome;
	public int $anoLancamento;
}
```
**Objeto ou Instância:** Quando criamos uma variável do tipo de uma classe, estamos criando um objeto, esse processo se chama instanciar.
Por exemplo:
*	`$filme = new Filme;`
Estamos instanciando um objeto do tipo Filme, ou seja, a variável $filme é uma instancia do tipo Filme.
A partir da mesma classe podemos criar diferentes objetos
Por exemplo:
*	`$filme2 = new Filme();`
Com isso é podemos ter vários objetos da mesma classe, várias instâncias da mesma classe.
**Operador `->`**: é o operador utilizado para acessar as variáveis e funções definidas dentro de uma classe a partir de um objeto instanciado.
```php
$filme->nome = 'Avatar - Fogo e Agua';
$filme->anoLancamento = 2025;
```

*Outra analogia:* Uma classe é como a forma do bolo, os ingredientes e a receita, é como você cria um bolo, o bolo é um objeto, pois a partir da receita, da forma e dos ingredientes é possível gerar o bolo. Depois de assado temos o bolo pronto e a partir da forma e receita, é possível criar vários bolos diferentes.
#### Métodos 
São funções que pertencem a uma classe, ele pode ser executado pelos objetos a partir de suas instâncias.
É possível definir/mudar o tipo de retorno de um método/função para que ele retorne a própria classe criada.

**Variável `$this`:** é uma variável especial que existe dentro de métodos, ela indica/aponta para o objeto específico que chamou aquele método no momento da execução.
## 2. Encapsulamento
Se refere a esconder ou blindar os detalhes internos de um objeto, deixando visível apenas o que é estritamente necessário para o mundo externo.
Ajuda a garantir que os objetos se mantenham consistentes, além de facilitar a manutenibilidade do código, caso seja necessário alterar no futuro.

**`private`** é o modificador usado para controlar o acesso aos atributos de uma classe. Quando algo é privado não pode ser acessado diretamente de fora da classe.
#### Métodos de Acessos:
São funções públicas criadas para permitir o acesso controlado às variáveis privadas. Existem duas possibilidades :
* **Getters** (recuperar): método criado para buscar/acessar o valor de uma variável privada. É comum encontrar métodos com nome get para essa função.
```php
public function anoLancamento(): int {
        return $this->anoLancamento;
    }
```
Quando essa função anoLancamento é executada ela permite o acesso ao valor da variável.
* **Setters** (definir): método criado para modificar o valor de uma variável privada, recebendo o novo valor através de um parâmetro. É comum encontrar métodos com nome set para essa função.
```php
public function defineAnoLancamento(int $anoLancamento): void {
        $this->anoLancamento = $anoLancamento;
    }
```

#### Método Construtor
É um método chamado automaticamente sempre que um objeto é instanciado
`public function __construct()`
não é possível definir um tipo de retorno
Com esse método podemos definir os setters em uma função só, fazendo com que nosso código não fique tão repetitivo.
Exemplo de uso:
```php
class Filme {
// declara propriedades
    private string $nome;
    private int $anoLancamento;
    private string $genero;
    private array $notas;
    
// passar como parametros no construtor
    public function __construct(string $nome,int $anoLancamento,string $genero) {
    // atribuição manual "setters"
        $this->nome = $nome; 
        $this->anoLancamento = $anoLancamento;
        $this->genero = $genero;
        $this->notas = [];
    }
}
```
##### Promoção de propriedades
O construct permite outra forma de deixar o código menos repetitivo ainda, como ele é chamado assim que o objeto é instanciado, podemos declarar nossos atributos dentro dele, basta colocar o tipo de acesso (private ou public) direto nos parâmetros. O php entende automaticamente que aquilo deve virar um atributo da classe.
Exemplo: 
```php
class Filme {
    private array $notas;
    
  // o private promove o parâmetro a um atributo de classe
    public function __construct(
        private string $nome,
        private int $anoLancamento,
        private string $genero
    ) {
        $this->notas = [];
    }
}
```
*Para a promoção funcionar, é obrigatório declarar o modificador de acesso e o tipo de variável dentro dos parênteses do construtor.*

**`readonly`** é a palavra reservada para indicar que certas propriedades só podem ser lidas, uma vez que essas propriedades foram definidas, não podem ser modificadas.
Exemplo: 
```php
class Filme {
    private array $notas;

    public function __construct(
        public readonly string $nome,
        public readonly int $anoLancamento,
        public readonly string $genero
    ) {
        $this->notas = [];
    }
}
```
Nesse código somente a propriedade notas poderá ser modificada. 
Utilizando o readonly podemos modificar o acesso dos atributos para public, pois eles só serão lidos. Isso ainda faz com que não precisamos dos nossos getters e não precisamos mais acessar métodos para chamar as variáveis. Ou seja, são publicas somente para leitura. 
Caso todas as propriedades fossem readonly poderíamos definir a classe como readonly e remover das propriedades.

*propriedades readolny protegem a estrutura, mas se o atributo for um array, ainda é possivel adicionar elementos a ele*
#### [Métodos mágicos](https://dias.dev/2023-08-11-metodos-magicos-php/) 
**`toString()`** : permite ditar como o objeto se comporta ao ser exibido.
**`__get()`** e **`__set()`** : interceptam acessos a atributos que não existem ou não estão privados (o uso de getters/setters é mais recomendado)

### Enum
É um tipo que permite enumerar um conjunto de valores possíveis.
Exemplo: 
```php
enum Genero {
    case Acao;
    case FiccaoCientifica;
    case Terror;
    case Comedia;
    case Drama;
}
```
e ele pode ser usado como tipo para definir atributo. 

### Membros estáticos
Podem existir casos onde queremos alguma propriedade ou método sem um instância, ou seja, um membro da classe em si, não dos objetos. São chamados diretamente usando o nome da classe e o operador de resolução de escopo `(::)` sem a necessidade de criar um objeto com `new`.

**Atributo estático**: onde seu valor é replicado em todas as instâncias, é o mesmo para todos os objetos daquela classe.
Por exemplo, se quiséssemos ter uma nota mínima para que um filme seja considerado "bom", o valor dessa nota será replicado.
```php
class Filme {
private static float $notaMinima = 7.5;
}
```
**`self::`** possibilita acessar membros estáticos dentro da classe. é necessário chamar passando o nome da propriedade com $ ou método. 
```php
public function bom(): float {
	return $this->media() > self::$notaMinima;
}
```
É possível criar métodos estáticos também. Basta adicionar o modificador `static` a um método e ele passa a ser um método da classe e não de cada instância, logo, não há mais acesso à variável $this.

Para acessar de fora da classe utiliza-se o nome da classe ou o nome da variável que armazena a classe.
```php
Filme::bom();
echo Filme::$notaMinima;
```

`const` utilizado quando um valor fixo nunca deve mudar, transformando o em uma constante.
```php
class Filme {
private const float NOTA_MINIMA = 7.5;
}
```
E assim como as propriedades da classe, podemos ter métodos também. 

## 3. Herença
Uma das formas de reutilizar código é fazendo uma classe estender outra, ou seja, herdar tudo que uma classe base tem e adicionar comportamentos específicos.

**`extends`** permite herdar propriedades da classe base

```php
class Titulo {
    private array $notas;
    public function __construct(
        public readonly string $nome,
        public readonly int $anoLancamento,
        public readonly Genero $genero,
        ) {
        $this->notas = [];
    }
}
```
    
```php
class Filme extends Titulo {
    public function __construct(
        string $nome,
        int $anoLancamento,
        Genero $genero,
        public readonly int $duracaoEmMinutos,
    ) { 
	    parent::__construct($nome,$anoLancamento,$genero);
    }
```
  
**`parent`** permite o acesso de métodos da classe base/mãe
é de boa pratica sempre que usar extends chamar o construtor da classe base

**`protected`** permite que os atributos de uma classe sejam acessados por suas subclasses, ou seja, classes que a estendam. é útil em situações em que uma classe precisa permitir que suas subclasses acessem diretamente seus atributos, sem a necessidade de restringir o acesso pelos getters e setters.

```php
class Conta
{
  private string $titular;
  protected int $saldo;

  // métodos omitidos
}
```

```php
class ContaPoupanca extends Conta
{
  private float $taxaDeJuros;

  public function calcularJuros(): void
  {
    $juros = $this->saldo * $this->taxaDeJuros;
    echo "Juros atual: " . $juros;
  }

  //getters e setters
```

Pois caso saldo fosse private seria necessário criar um método getSaldo() para utilizar na subclasse.
## 4. Polimorfismo
Se refere a capacidade de objetos de diferentes classes serem tratados de maneira uniforme através de um interface comum. Isso permite que diferentes tipos de objetos respondam de maneiras diferentes a uma mesma mensagem ou método de acordo com sua implementação específica.

Dois objetos de classes diferentes podem ser tratados de maneira uniforme, quando há uma classe que fornece interface comum com métodos. Assim podem responder de maneira diferente à mesma mensagem.
### Classes abstratas
Uma classe que não pode ser instanciada diretamente, serve apenas como modelo para outras. Pode ter métodos com ou sem corpo.
`abstract class Titulo {}`

**`#[Override]`** permite sobrescrever um método existente na classe base, com o mesmo nome.

### Problema do diamante
É conhecido como herança múltipla, que não é possível no php. Mas ocorre quando uma classe herda de duas classes que tem uma classe em comum na hierarquia da herança, podendo levar a conflitos de nomes de métodos ou propriedades na hora da implementação.
Exemplo: 
```mermaid
classDiagram
        ClasseBase <|-- ClasseA
        ClasseBase <|-- ClasseB
        ClasseA <|-- ClasseC
        ClasseB <|-- ClasseC

        class ClasseA{
            +calcular()
        }
        class ClasseB{
            +calcular()
        }
        class ClasseC{
            +calcular()
        }

```

**`interface`** são modelos ou contratos que especificam quais métodos uma classe deve implementar, sem definir como eles funcionam por dentro.
Eles garantem que classes diferentes sigam o mesmo padrão de comportamento, facilitando a manutenção.
Os métodos declarados na interface não possuem corpo {}, eles definem somente o nome, parâmetros e tipos de retorno. Todos os métodos declarados devem ser public. 
Ex: 
```php
interface Avaliavel {
    public function avalia(float $nota): void;
    public function media(): float;
}
```
**`implements`** para uma classe implementar uma interface.
Uma classe pode implementar mais de uma interface ao mesmo tempo. 
interface é um contrato, não tem atributos (apenas constantes) e obriga qualquer classe que a implemente (implements) a ter os métodos declarados.
```php
abstract class Titulo implements Avaliavel { 
    private array $notas;
    
    public function avalia(float $nota): void {
    /// codigo 
	}
	public function media(): float {
	/// codigo 
	}
}
```

### Traits
São um mecanismo para reutilizar código sem duplicação, as classes podem utilizar como uma característica, no nosso caso estávamos declarando as mesmas funções em vários arquivos diferentes, o que acaba tornando o código repetitivo. Então utilizamos a trait para tornar as funções acessível para todas as classes.
Herança horizontal.
```php
trait ComAvaliacao {
    private array $notas = [];

    public function avalia() { // código
    }
  
    public function media(): float { // código
    }
}
```
Assim, as classes que possuem avaliação podem chamar essa trait para usar suas funções. 
```php
class Episodio implements Avaliavel {
    use ComAvaliacao;
    public function __construct(
    // ....
    ) { // ...
    }
}
```
Uma característica (trait) não é um tipo.
### Namespaces 
São utilizados para agrupar códigos relacionados sob um nome, que evita conflitos de nomenclatura quando o código cresce ou quando se utiliza código de múltiplas fontes.

Quando definimos uma classe sem informar seu `namespace`, ela é criada no namespace padrão. Esse namespace tem um nome vazio, ou seja, uma classe Conta sem namespace declarado tem como seu nome completo \Conta.
```php
namespace Banco\Model\Conta;
```
Se uma classe possui namespace definido e precisamos acessar classes de outro namespace, precisamos adicionar o use e informar seu nome completo (namespace + nome da classe) `use Banco\Model\Conta;`
Também é possível chamarmos mais de uma classe do mesmo namespace, como por exemplo: `use ScreenMatch\Model\{Filme, Episodio, Serie, Genero};`

Devem ser **declarados no início de um arquivo PHP**, usando a palavra-chave `namespace`, seguida por um nome.
Ex: 
```php
<?php
namespace Html;
?>
```
### Autoload 
Utilizado para resolver o problema de lista de requires/includes.
```php
require __DIR__ . "/src/Model/ComAvaliacao.php";
require __DIR__ . "/src/Model/Avaliavel.php";
require __DIR__ . "/src/Model/Genero.php";
require __DIR__ . "/src/Model/Titulo.php";
require __DIR__ . "/src/Model/Filme.php";
require __DIR__ . "/src/Model/Serie.php";
require __DIR__ . "/src/Model/Episodio.php";
require __DIR__ . "/src/Calculos/ConversorNotaEstrela.php";
require __DIR__ . "/src/Calculos/CalculadoraDeMaratona.php";
```
É um pedaço de código que é executado quando o php não encontra o arquivo da classe, assim ele inclui o caminho do arquivo de forma automática. 

```php
spl_autoload_register(function (string $className){
    $caminho = str_replace('ScreenMatch', 'src', $className). '.php';
    $caminho = str_replace('\\', DIRECTORY_SEPARATOR, $caminho);

    $caminhoCompleto = __DIR__ . DIRECTORY_SEPARATOR . $caminho;

    if (file_exists($caminhoCompleto)) {
        require_once $caminhoCompleto;
    }
});
```
Também chamado de **PSR 4**
PHP Standard Recommendations (PSR) - são recomendações sobre um tema específico, especificações e interfaces de codificação

A escrita de autoloaders não é necessária nos dias atuais, pois existem gerenciadores de arquivos do php que faze,  isso manualmente, permitindo inclusive o uso de código escrito por terceiros. Isso é possível utilizando o [[Composer]].

Espaço de memória - stack pilha de execução
cada função é separada em stack frames
Xdebug 

### Tratamento de exceções 
try-catch é forma utilizada para tratar exceções e erros
exceção é a alteração do fluxo 
```php
namespace ScreenMatch\Calculos;

use DivisionByZeroError;
use ScreenMatch\Model\Avaliavel;

class ConversorNotaEstrela {
    public function converte(Avaliavel $avaliavel): float {
        try {
            $nota = $avaliavel->media();
            return round($nota) / 2;
        } catch(DivisionByZeroError) {
            return 0;
        }
    }
}
```
Caso queremos retornar algum valor do erro é possível setarmos uma variável, exemplo
```php
 try {
     $nota = $avaliavel->media();
     return round($nota) / 2;
 } catch(DivisionByZeroError $erro) {
     echo $erro->getMessage();
     return 0;
 }    
```

Todas as classes de erros e exceções do php herdam de error ou de exception e classes que implementam Throwable. que representa tudo que nós podemos "pegar" no bloco `catch`.

Diferença entre Error e Exception
O erro é lançado quando acontece um cenário inesperado dentro do código, ou seja em funções e operações internas. Ao executar uma divisão por 0, é lançado um erro que estende `Error`
Exception é utilizada como base para os tipos que podem ser lançados por código, ou seja, nós podemos executar throw new Exception(), que podemos trocar exception por qualquer tipo que a estenda.
https://www.php.net/manual/pt_BR/reserved.exceptions.php

Além do try-catch existe o bloco `finally`, que é opcional e menos utilizado. Serve para executar um bloco de código independente de ocorrer uma exceção ou não. 

```php
try {
  funcaoQuePodeLancarExcecao();
  echo "Executou";
} catch (\Exception) {
  echo "Deu erro!";
} finally {
  echo "Finalizou!";
}
```

**Throw** new - para lançar uma nova exceção, e definir sua mensagem e

```php
namespace ScreenMatch\Model;

use InvalidArgumentException;

trait ComAvaliacao {
    private array $notas = [];
    /**
     * @throws InvalidArgumentException se a nota for negativa ou maior que 10
     */

    public function avalia(float $nota): void {
        if ($nota < 0 || $nota > 10) {
            throw new InvalidArgumentException('Nota precisa ser entre 0 e 10');
        }
        $this->notas[] = $nota;
    }
```

Para criar as nossas próprias exceções 

```php
namespace ScreenMatch\Exception;

class NotaInvalidaException extends \InvalidArgumentException {
    public function __construct() {
        parent::__construct('Nota precisa ser entre 0 e 10');
    }
}
```

Dessa forma podemos chamar essa classe no lugar de uma exceção
```php
namespace ScreenMatch\Model;

trait ComAvaliacao {
    private array $notas = [];
    /**
     * @throws \NotaInvalidaException Se a nota for negativa ou maior que 10
     */
    public function avalia(float $nota): void {
        if ($nota < 0 || $nota > 10) {
            throw new \ScreenMatch\Exception\NotaInvalidaException(); 
        }
        $this->notas[] = $nota;
    }
```