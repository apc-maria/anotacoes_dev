## **Funções**
As funções nativas do SQL oferecem um conjunto de ferramentas para realizar uma ampla gama de operações de manipulação de dados, desde transformações simples até cálculos complexos e análises de dados. Abrangem diversas categorias, incluindo manipulação de strings, operações numéricas, tratamento de data e hora, além de funções de agregações.
### Estrutura base
```sql
USE `db_nome`;
DROP FUNCTION IF EXISTS `nome_funcao`;
DELIMITER $$
CREATE FUNCTION nome_funcao()
    BEGIN
        RETURN
    END$$
DELIMITER ;
```
### Funções de Manipulação de Texto
*   CONCAT (): Facilita a junção de duas ou mais strings, é útil para construir saídas de texto dinâmicas juntando informações. Exemplo de sintaxe e onde utilizamos:
    *   `SELECT CONCAT(nome, ', O email é: ' ,contato) FROM clientes;`
*   UPPER e LOWER: Permite a padronização de capitalização de strings, essencial para comparações case-insensitive. Exemplo de sintaxe e onde utilizamos:
    *   `SELECT UPPER(cidade) FROM enderecos;`
*   INSTR (In-String): É usada para encontrar a posição numérica de um caractere ou palavra dentro de um texto. Sintaxe básica:
    *   `INSTR(string_total, sub_string);`
*   Trim (Limpeza de Espaços): Essa função remove espaços em branco ou outros caracteres indesejados do início e/ou fim de uma cadeia de texto. Sintaxe básica:
    *   `SELECT TRIM(' texto ');`
### Funções de Data e Hora
*   NOW: Esta função fornece o momento atual, essencial para registrar timestamps de eventos. Exemplo de Sintaxe:
    *   `SELECT NOW() AS dataAtual;`
*   DATEDIFF: Esta função calcula a diferença entre duas datas, importante para cálculos de períodos. Exemplo de sintaxe:
    *   `SELECT DATEDIFF(data_fim, data_inicio) AS totalDias FROM reservas;`
### Funções de Agregações
Realizam cálculos em conjuntos de valores e retornam um único valor resumido.
*   COUNT: Esta função conta o número de linhas de uma tabela, essencial para análises quantitativas. Exemplo de sintaxe:
    *   `SELECT COUNT(*) FROM reservas as TotalReservas;`
*   SUM: Esta função calcula a soma total de uma coluna numérica, fundamental para relatórios. Exemplo de sintaxe:
    *   `SELECT SUM(preco_total) AS valorTotal FROM reservas;`
*   AVG: Esta função calcula a média de todos os dados de uma coluna numérica. Exemplo de sintaxe:
    *   `SELECT AVG(nota) AS media FROM avaliacoes;`
*   MAX e MIN: Estas funções analisam os dados e retornam os maiores e/ou menores valores. Exemplo de sintaxe:
    *    `SELECT MAX(preco_total) AS maiorValor, MIN(preco_total) AS menorValor FROM avaliacoes;`
### Funções Numéricas
*   ROUND: Essa função arredonda o valor dos nossos cálculos, é preciso passar a quantidade de casas decimais que ela deve verificar. Exemplo de sintaxe:
    *   `SELECT ROUND(AVG(nota), 2) AS media FROM avaliacoes;`
*   TRUNCATE: Essa função corta as casas decimais dos nossos cálculos, sem arredonda. Também é preciso passar a quantidade de casas decimais que ela deve verificar. Exemplo de sintaxe:
    *   `SELECT TRUNCATE(AVG(nota), 2) AS media FROM avaliacoes;`
*   ABS: Essa função retorna o valor absoluto de um número. Exemplo de sintaxe:
    *   `SELECT ABS(-123);`
*   CEILING/CELL: Essa função arredonda um número para cima, para o menor inteiro maior ou igual ao número Exemplo de sintaxe:
    *   `SELECT CEILING(123.45);`
*   FLOOR: Essa função arredonda um número para baixo, para o maior inteiro menor ou igual ao número.Exemplo de sintaxe:
    *   `SELECT FLOOR(123.45);`
*   MOD: Essa função retorna o resto da divisão de um número por outro.Exemplo de sintaxe:
    *   `SELECT MOD(10, 3);`
*   POW/POWER: Essa função retorna o valor de um número elevado a uma potência especificada. Exemplo de sintaxe:
    *   `SELECT POW(2, 3);`
*   SQRT: Essa função retorna a raiz quadrada de um número positivo. Exemplo de sintaxe:
    *   `SELECT SQRT(16);`
*   RAND: Essa função gera um número aleatório entre 0 e 1. Exemplo de sintaxe:
    *   `SELECT RAND();`
*   SIGN: Essa função retorna o sinal de um número (-1 para negativos, 0 para zero, 1 para positivos) Exemplo de sintaxe:
    *   `SELECT SIGN(-123);`
### Funções Condicionais e de Conversão
*   **Condicionais**: Como CASE, COALESCE(), que permitem a execução de lógica condicional dentro de consultas SQL
*   **Conversão**: Como CAST() e CONVERT(), usadas para converter dados de um tipo para outro.
**Diferença entre SET e SELECT INTO em funções**
- SELECT INTO é mais adequado quando você precisa recuperar vários valores de uma consulta e atribuí-los a múltiplas variáveis simultaneamente.
- SET com subconsulta é ideal para situações onde você está atribuindo um único valor a uma variável. É uma abordagem mais direta e legível para atribuições simples.
No contexto de funções, o uso do SELECT INTO é limitado, pois funções no MySQL não permitem instruções que retornem um conjunto de resultados diretamente.
O SET é versátil e pode ser usado tanto em funções quanto em procedimentos para atribuir valores simples.