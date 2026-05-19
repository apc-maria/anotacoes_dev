São blocos de código SQL que podem executar várias instruções, aceitar parâmetros de entrada e saída, e não precisam retornar um valor. Eles são usados para executar ações complexas no banco de dados, como inserções, atualizações, deleções e operações lógicas.
### Estrutura Base
O nome de uma stored procedure (sp) deve ter apenas letras, números, $ e \_. Não pode ultrapassar 64 caracteres.
- seu nome deve ser único dentro do banco.
- o nome da sp é case-sensitive (sensível a letras minúsculas e maiúsculas)
  O comando que deve constar dentro de uma procedure é
```sql
DELIMITER $$
CREATE PROCEDURE 'nome_procedure_'(parâmetros)
    BEGIN
        SELECT '';
    END $$
DELIMITER;
```
Os parâmetros são opcionais e caso não sejam necessários, devem permanecer apenas os parênteses vazios na declaração da procedure.
#### CALL 
Para chamar uma procedure, com esse comando também podemos passar conteúdo de variáveis para o banco e a procedure irá executar conforme a estrutura dela.
- Ex: `CALL nome_procedure;` 
Caso tenha parâmetros para inserir, deve passar por dentro de () utilizando '' se for string, cada conteúdo deve ser separado por vírgula.
### Declarando variáveis
#### DECLARE
Responsável por indicar que uma variável local será declarada com o nome, o tipo de dado e a palavra default que é opcional, é usada quando se deseja definir um valor inicial para a variável. Elas podem ser declaradas e empregadas para tarefas específicas, como armazenar valores temporários, manipular dados e controlar a lógica de execução.
- `DECLARE <nome da variavel> <tipo> DEFAULT <valor inicial>;`
* Passar o valor default é opcional.
Exemplo onde utilizamos:
```sql
CREATE DEFINER=`root`@`localhost` PROCEDURE `novaReserva`()
BEGIN
    DECLARE vReserva VARCHAR(10) DEFAULT 10001;
    DECLARE vCliente VARCHAR(10) DEFAULT 1002;
    DECLARE vHospedagem VARCHAR(10) DEFAULT 8635;
    DECLARE vDataInicio DATE DEFAULT '2023-03-01';
    DECLARE vDataFinal DATE DEFAULT '2023-03-05';
    DECLARE VPrecoTotal DECIMAL (10,2) DEFAULT 550.23;
    SELECT vReserva, vCliente, vHospedagem, vDataInicio,
    vDataFinal, vPrecoTotal;
END$$
DELIMITER ;
```
A declaração de variáveis deve ser feita logo no início do corpo da procedure.
_Variáveis declaradas com DECLARE dentro de um BEGIN...END só existem ali._
#### Variáveis de sessão
São definidas e acessadas utilizando o prefixo @. Não requerem uma declaração explícita com DECLARE e existem durante a sessão do usuário. Exemplo de sintaxe:
```sql
SET @nome_da_variavel = valor;
-- ou
SELECT @nome_da_variavel := valor;
```
São úteis quando você precisa manter informações entre chamadas de funções ou procedimentos, ou quando os dados precisam ser acessados por várias partes da aplicação durante a mesma sessão de conexão ao banco de dados.
#### Procedures com parâmetros
Para que uma procedure receba parâmetros, é necessários seguir a sintaxe:
**(nome TIPO, nome TIPO)**
Exemplo onde utilizamos:
```sql
CREATE DEFINER=`root`@`localhost` PROCEDURE `novaReserva3`
(vReserva VARCHAR(10),vCliente VARCHAR(10),
vHospedagem VARCHAR(10),vDataInicio DATE, vDataFinal DATE,
 vPrecoTotal DECIMAL (10,2))
BEGIN
    INSERT INTO reservas VALUES
    (vReserva, vCliente, vHospedagem, vDataInicio,
    vDataFinal, vPrecoTotal);
END$$
DELIMITER ;
```
##### Parâmetros como referência
Os parâmetros podem ser definidos com três modos diferentes que determinam como eles interagem com o programa chamado. Exemplo de sintaxe básico:
**(MODO nome TIPO, MODO nome TIPO)**
Os modos disponíveis são:
- `IN`: entrada é o modo padrão, que passa um valor para a procedure. Ideal para filtros com where, cálculos e inserção de dados. Caso não seja definido o modo, assume como IN.
- `OUT`: Saída é o modo em que retorna um valor de dentro da procedure para o programa chamador. O procedimento modifica a variável passada e esse valor modificado fica disponível. Ideal para retornar dados calculados ou ID de novos registros.
- `INOUT`: é uma combinação dos dois onde recebe um valor, permite modificar dentro da procedure e retorna o valor modificado. Ideal para contadores onde o valor original é necessário antes de ser alterado.
### Excluindo procedures
Para excluir uma procedure é necessário utilizar uma das opções disponíveis para isso.
- DROP PROCEDURE nome_procedure;
- DROP PROCEDURE IF EXISTS nome_procedure;
Ambos os comandos excluem uma stored procedure que tenha sido criada anteriormente.
### Atribuindo valores a variáveis
#### SET
Utilizado para atribuir valores a variáveis locais, variáveis de sessão ou variáveis de usuários. É essencial para manipular dados temporários, realizar cálculos ou armazenar resultados de consultas (SELECT INTO) para usar na lógica da procedure.
- `SET nome_da_variavel = valor;`
Também é possível utilizar para atualizar o valor de uma variável existente.
- `SET variavel = variavel + 1;`
#### SELECT INTO
Para um procedimento onde é necessário criar uma nova tabela e popular ela com dados existentes no banco. Por exemplo:
- `SELECT cliente_id INTO vCliente FROM clientes WHERE nome = vClienteNome;`
Neste caso estamos selecionando a coluna cliente_id da tabela clientes e inserindo na tabela criada para essa procedure onde o nome for igual a outra variável definida nessa procedure.
**Diferença entre SET e SELECT INTO**
- SET: Melhor para atribuir valores literais (números, strings, datas) ou resultados de expressões simples (ex: SET x = 10;).
- SELECT ... INTO: Necessário quando o valor da variável vem de uma tabela (ex: SELECT col INTO var FROM tab;).
Exemplo onde utilizamos as duas cláusulas:
```sql
BEGIN
    DECLARE vCliente VARCHAR(10);
    DECLARE vDias INT DEFAULT 0;
    DECLARE vPrecoTotal DECIMAL(10,2);
    SET vDias = (SELECT DATEDIFF (vDataFinal, vDataInicio));
    SET vPrecoTotal = vDias * vPrecoUnitario;
END$$
```
### Estruturas condicionais
#### IF-THEN-ELSE
É uma instrução de controle de fluxo que avalia uma expressão e executa um bloco de código específico. Sendo a estrutura básica:
```sql
IF <condição> THEN
    -- comandos
ELSE
    -- comandos
END IF;
```
*   É necessário que cada if termine com END IF;
Exemplo onde utilizamos:
```sql
    IF vNumCliente > 1 THEN
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva pelo nome';
        SELECT vMensagem;
    ELSE
        SET vMensagem = 'Reserva incluida na base de dados com sucesso.';
        SELECT vMensagem;
    END IF;
```
#### IF-ELSEIF
É uma estrutura if else porém utilizado quando há múltiplas condições em cascata.
Exemplo onde utilizamos:
```sql
    IF vNumCliente > 1 THEN
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva pelo nome';
        SELECT vMensagem;
    ELSEIF vNumCliente = 0 THEN
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva porque não existe.';
        SELECT vMensagem;
    ELSE
        SET vMensagem = 'Reserva incluída na base de dados com sucesso.';
        SELECT vMensagem;
    END IF;
```
#### CASE
Ideal para quando se quer comparar uma única variável com vários valores específicos. Fica mais limpo do que vários IFs. Estrutura básica:
```sql
CASE variável
    WHEN <condição> THEN
    WHEN <condição2> THEN
    ELSE
END CASE;
```
Exemplo onde utilizamos:
```sql
CASE vNumCliente
    WHEN 0 THEN
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva porque não existe.';
        SELECT vMensagem;
    WHEN 1 THEN
        SET vMensagem = 'Reserva incluída na base de dados com sucesso.';
        SELECT vMensagem;
    ELSE
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva pelo nome';
        SELECT vMensagem;
END CASE;
```
#### CASE CONDITIONAL
Essa estrutura é mais flexível, pois ao invés de testar uma variável fixa é possível colocar expressões lógicas em cada WHEN.
Exemplo onde utilizamos:
```sql
CASE
    WHEN vNumCliente = 0 THEN
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva porque não existe.';
        SELECT vMensagem;
    WHEN vNumCliente = 1 THEN
        SET vMensagem = 'Reserva incluída na base de dados com sucesso.';
        SELECT vMensagem;
    WHEN vNumCliente > 1 THEN
        SET vMensagem = 'Este cliente não pode ser usado para incluir a reserva pelo nome';
        SELECT vMensagem;
END CASE;
```
**Terminação:** Dentro de Procedures, sempre termina com END IF; ou END CASE; (com ponto e vírgula).
### Estrutura de repetição
WHILE é a estrutura utilizada para repetir eventos ou blocos de comando enquanto uma condição for verdadeira. Sua sintaxe básica é a seguinte:
```sql
WHILE <condição> DO
    -- comandos
END WHILE;
```
Exemplo onde utilizamos:
```sql
WHILE vContador < vDias DO
    SET vDiaSemana = (SELECT DAYOFWEEK(STR_TO_DATE(vDataFinal, '%Y-%m-%d'))); -- contador de dia da semana
    IF (vDiaSemana <> 7 AND vDiaSemana <> 1) THEN -- sabado e domingo não conta diaria
        SET vContador = vContador + 1;
    END IF;
    SET vDataFInal = (SELECT vDataFinal + INTERVAL 1 DAY);
END WHILE;
```
### Cursor
É uma estrutura que permite uma interatividade linha a linha através de uma determinada ordem.
### Expressões úteis
- Para demonstrar uma maneira de calcular automaticamente o próximo ID para um novo aluguel. Esta expressão é especialmente útil quando não se pode ou não se quer usar o auto_increment.
    *   `SELECT CAST(MAX(CAST(reserva_id AS UNSIGNED)) + 1 AS CHAR) INTO vReserva FROM reservas;`