### Charset (Conjunto de Caracteres)
*   Uso em Bancos de Dados: Ao criar uma tabela ou banco de dados, especificar o conjunto de caracteres determina que tipos de caracteres podem ser armazenados. Por exemplo, UTF-8 é um conjunto de caracteres popular que pode representar quase todos os caracteres usados nas línguas escritas humanas, tornando-o uma escolha comum para bancos de dados que precisam armazenar textos multilíngues.
#### Collation (Regras de Comparação e Ordenação)
*   Uso em Bancos de Dados: Ao especificar uma collation para uma coluna de texto em um banco de dados, você define como as consultas que usam operações como `ORDER BY` e `WHERE` (para comparações de igualdade e diferença) tratarão os dados. Por exemplo, uma collation que não é sensível a maiúsculas e minúsculas tratará as letras 'A' e 'a' como equivalentes, enquanto uma collation sensível a maiúsculas e minúsculas não o fará.
utf8\_unicode\_ci
*   Características: Também para UTF-8, é mais precisa na comparação de caracteres internacionais que `utf8_general_ci`, seguindo o padrão Unicode para comparação de caracteres. É case-insensitive e leva em conta diferenças de acentuação na ordenação.
*   Vantagens: Melhor suporte para comparação de caracteres em diversos idiomas, mas pode ser ligeiramente mais lenta do que collations mais simples devido à complexidade adicional.
### Tipos de dados
#### Numéricos
*   `INT`: tipo de dado inteiro que pode ser assinado (negativo e positivo) ou não assinado (apenas positivo)
*   `TINYINT`, `SMALLINT`, `MEDIUMINT`, `BIGINT`: variações do tipo inteiro que oferecem intervalos de valores diferentes.
    *   TINYINT: utilizado para valores booleanos (0 ou 1)
*   `FLOAT`, `DOUBLE`: tipos de dados de ponto flutuante para armazenamento de números reais, com DOUBLE oferecendo maior precisão.
*   `DECIMAL`: utilizado para valores decimais exatos, como valores monetários.
#### Data e Hora
*   `DATE`: armazena datas no formato AAAA-MM-DD
*   `TIME`: representa horários no formato HH:MM:SS
*   `DATATIME`: combinação de data e hora, util para registrar eventos exatos no tempo.
*   `TIMESTAMP`: é semelhante a datatime, mas usado para rastrear mudanças em registros, ele é atualizado automaticamente quando o registro é modificado
*   `YEAR`: armazena um ano no formato AA ou AAAA.
#### String
*   `CHAR` e `VARCHAR`: são usados para armazenar cadeias de caracteres, char para comprimentos fixos e varchar para comprimentos variáveis.
*   `TEXT`: para textos longos, como comentários ou artigos. Existem variações como TINYTEXT, `MEDIUMTEXT` e `LONGTEXT`, que diferencia pelo tamanho máximo do texto que podem armazenar.
*   `BINARY` e `VARBINARY`: são semelhantes a char e varchar mas para dados binários.
#### Dados especiais - Conjuntos e enumerações
São úteis para armazenar informações geográficas, como pontos, linhas e polígonos. São essenciais para aplicações que realizam cálculos geográficos ou armazenam dados de localização.
*   `ENUM`: permite definir uma lista de possíveis valores em uma coluna e cada registro nessa coluna deve ser um desses valores ou NULL.
*   `SET`: semelhante ao enum mas permite armazenar zero ou mais valores de uma lista predefinida.
#### Tipos de dados para Chaves Primária
*   inteiro - pode utilizar função AUTO\_INCREMENT, vai criando ids automaticamente.
*   uuid: combinação de letras e números
*   char, varchar
**chaves compostas:** formadas por informações de duas ou mais colunas, são uteis quando a unicidade de cada valor depende de uma combinação de informações que estão em diferentes colunas. As consultas ficam mais complexas quando utilizado esse tipo de chave primária.
## Manipulação de Dados
SELECT: utilizado para consultar dados de uma ou mais tabelas, ele não altera informações do banco apenas exibe. Sintaxe básica:

```sql
SELECT * FROM tabela;
```

*   Asterisco (\*): utilizado para selecionar todas as colunas disponíveis na tabela.
*   DISTINCT: cláusula que remove duplicatas do conjunto de resultados e mostra apenas valores únicos.
    *   Ex: `SELECT DISTINCT coluna_nome FROM tabela;`

`JOIN`: conecta linhas de duas tabelas criando um conjunto de resultados que inclui todas as colunas das tabelas envolvidas. Existem outros tipos:
*   `INNER JOIN` que retorna apenas linhas que tem correspondência em ambas as telas. É o tipo mais comum de join.
*   `LEFT JOIN` retorna todas as linhas da tabela à esquerda e as linhas correspondentes da tabela à direita. se não houver correspondência o resultado é NULL no lado direito.
*   `RIGHT JOIN` é o inverso do left join, retorna todas as linhas da tabela à direita e as correspondentes da tabela à esquerda.
*   `FULL OUTER JOIN` combina left join e right join, retorna todas as linhas quando há uma correspondência em uma das tabelas. Ele diretamente não é suportado pelo MySQL, porém é possível simular esse comportamento com UNION.
Utilizado para combinar dados relacionados armazenados em tabelas separadas, como clientes e pedidos, onde cada pedido está associado a um cliente em específico.
Para realizar análises que requerem a combinação de múltiplas fontes de dados
Para enriquecer conjuntos de resultados com informações adicionais de tabelas relacionadas.

`AS` (aliases): nome temporário dado a uma tabela ou coluna durante a duração da query, são utilizadas para deixar os nomes de colunas mais claras, encurtar nomes de tabelas para facilitar joins, etc.
*   Colunas: para renomear o cabeçalho de saída de um conjunto de resultados, é util ao realizar cálculos ou usar funções de agregação
    *   Ex: `SELECT coluna_nome AS nome FROM table_name;`
*   Tabelas: para se referir a uma tabela por um nome abreviado, são essenciais nas joins para evitar digitar repetidamente os nomes completos das tabelas
    *   Ex: `SELECT c.cliente_nome FROM clientes AS c;`

`ALTER`: modifica estrutura de tabelas existentes em um banco, pode ser aplicada de diversas maneiras, sendo as principais possibilidades:
Modificar Estruturas
*   `ADD`: permite adicionar uma ou mais colunas a uma tabela existente, é útil quando novos tipos de informações precisam ser armazenados em registros existentes. É utilizado também para adicionar chaves e índices.
    ```sql
    Ex: ALTER TABLE tabela ADD COLUMN nova_coluna TIPO_DE_DADO;
    ```
*   `DROP`: remove uma ou mais colunas de uma tabela, essencial quando certos dados não são mais necessários. É utilizado também para remover chaves e índices.
    ```sql
    Ex: ALTER TABLE tabela DROP COLUMN coluna;
    ```
*   `MODIFY`: altera o tipo de dados, o tamanho ou outras propriedades de uma coluna existente, frequentemente usado para otimizar o armazenamento de dados ou corrigir estruturas inadequadas.
    ```sql
    Ex: ALTER TABLE tabela MODIFY COLUMN coluna NOVO_TIPO_DE_DADO;
    ```
*   `RENAME`: para mudar nome de uma coluna, que é útil para corrigir erros de digitação ou realizar reestruturações no esquema de dados.
    ```sql
    Ex: ALTER TABLE tabela RENAME COLUMN coluna_atual TO nova_coluna;
    ```

`UPDATE`: utilizado para a atualização de registros, ou seja modificar valores em colunas de registros que já existem no banco. A sintaxe básica é:

    ```sql
    UPDATE FROM nome_tabela SET coluna = novo_valor WHERE condição;
    ```

*   `SET`: especifica as colunas a serem alteradas com seus novos valores, múltiplas colunas podem ser atualizadas, basta separar por vírgula.
*   `WHERE`: se a condição for omitida, todos os registros da tabela serão atualizados
Por segurança é recomendado utilizar um select antes de um uptade para garantir que apenas os dados desejados serão modificados.

`DELETE`: é utilizado para remover registros de uma ou mais tabelas, seu uso pode ser diretamente influenciado por restrições definidas no esquema do banco de dados, particularmente as restrições de chave estrangeira. O delete permite remover registros específicos baseando-se em condições especificadas. A sintaxe básica é:

```sql
DELETE FROM nome_tabela WHERE condição;
```

*   **Restrições de chave estrangeira** desempenham um papel fundamental para a integridade entre as tabelas em um banco de dados relacional. É uma regra aplicada a uma coluna ou conjunto de colunas que identifica a chave primária de outra tabela.
*   Ao tentar deletar um registro o MySQL verificada as restrições e determina se a operação é permitida. O padrão é impedir a exclusão se o registro for referenciado por uma chave em outra tabela. Existem estratégias para lidar com esse cenário
    *   RESTRICT: Impede a exclusão do registro na tabela pai se existirem registros relacionados na tabela filha. Esta é a configuração padrão.
    *   SET NULL: Ao deletar um registro na tabela pai, os valores das chaves estrangeiras nos registros relacionados da tabela filha são definidos como `NULL`.
    *   NO ACTION: Semelhante a `RESTRICT`, mas a verificação é adiada até o final da transação.
    *   CASCADE: Ao deletar um registro na tabela pai, todos os registros relacionados na tabela filha também são deletados automaticamente.

> _É fundamental utilizar a cláusula where para evitar a remoção ou alteração acidental de dados além do pretendido. Caso não utilizar where ou omitir ela todos os registros da tabela serão deletados ou alterados._

Funções de Agregação : realizam cálculos em conjuntos de valores e retornam um único valor resumido.
*   `COUNT`: conta o número de linhas que atendem a um critério específico, pode contar todas as linhas utilizando COUNT (\*) ou valores não nulos de uma coluna específica.
*   `AVG` (average): calcula a média aritmética de uma coluna numérica.
*   `SUM`: soma todos os valores de uma coluna numérica.
*   `MIN` e `MAX`: identificam o menor e maior valor de uma coluna.
> _avg e num ignoram valores null, se a linha estiver vazia ela não entra no cálculo._

`GROUP BY` (agrupamento): agrupa linhas que tem os mesmo valores em colunas específicas para que as funções de agregação possam ser aplicadas a cada grupo. Utilizado sempre que quiser um dado por alguma coisa (vendas por vendedor).
*   `Ex: SELECT coluna, COUNT(*) FROM tabela GROUP BY coluna;`
`ORDER BY` (ordenação): define a ordem em que os registros serão exibidos no resultado da query.
*   ASC: ordena de forma ascendente (crescente), é o comportamento padrão do MySQL.
*   DESC: ordena de forma descendente (decrescente).

`LIMIT`: especifica o número máximo de registros que a coluna deve retornar, útil para tabelas grandes ou para listar os Top X de um ranking após uma ordenação.
*   `Ex: SELECT * FROM tabela ORDER BY coluna DESC LIMIT 10;`

BOAS PRÁTICAS
*   utilizar comando SQL em maiúsculo e nome de tabelas e colunas em minúsculo para conseguir identificar facilmente.
Ordem para executar querys
    1. SELECT
    2. FROM
    3. JOIN
    4. WHERE
    5. GROUP BY
    6. ORDER BY
    7. LIMIT

## [[SubConsultas]]
### Modelagem de Banco 
Para ter acesso ao ER basta seguir o caminho no workbanch.
`database > reverse engenieer > select schema`
## [[Stored Procedures]] X [[Funções]]
**Use procedure quando:**
- necessário executar várias instruções sql como parte de uma operação lógica complexa.
- a operação envolve modificar o estado do banco de dados ou manipular vários conjuntos de dados.
- Deseja controlar transações, rolar para trás em caso de falha e gerenciar erros.
**Use funções quando:**
- precisa de uma operação reutilizável que calcule e retorne um valor que será usado em várias consultas.
- a tarefa é focada na transformação de dados sem necessidade de alterar o estado no banco de dados.
- deseja simplificar suas consultas incorporando lógica que seria repetida em várias partes do aplicativo.
Ambas são ferramentas poderosas para o desenvolvimento de aplicações de banco de dados, a escolha entre uma ou outra deve ser guiada pela necessidade específica da tarefa, considerando fatores de desempenho, re-usabilidade, complexidade e integração com consultas.
### [[Views]]
