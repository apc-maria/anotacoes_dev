É uma consulta que é incorporada dentro de outra consulta e retorna um único valor ou uma tabela inteira. Podemos inserir uma subconsulta em cláusulas como WHERE, FROM ou SELECT.: Exemplo de onde utilizamos:
```sql
SELECT
    (SELECT COUNT(*) FROM reservas) as reservas,
    (SELECT COUNT(*) FROM avaliacoes) as avaliações,
    (SELECT COUNT(*) FROM clientes) as clientes,
    (SELECT COUNT(*) FROM enderecos) as enderecos,
    (SELECT COUNT(*) FROM hospedagens) as hospedagens,
    (SELECT COUNT(*) FROM proprietarios) as proprietarios;
```
Que foi executada para contar o número total de registros de cada tabela especificada na consulta.
*   São uma maneira eficaz de incluir resultados agregados ou valores específicos de uma tabela em uma consulta principal, fornecendo uma maneira conveniente de realizar operações de contagem ou agregação em conjunto com as outras operações,
### Tipos de SubQueries
#### Subquerie Scalar
É quando uma subconsulta retorna um unico valor ou exatamente uma linha e exatamente uma coluna, é frequentemente usado na cláusula WHERE para filtrar os resultados da consulta principal. São usadas com os operadores =, <, >, <=, >=, !=. Ex: para ver apenas as avaliações em que a nota da hospedagem foi maior que a média de notas. 
``` sql
SELECT * FROM avaliacoes 
WHERE nota > (SELECT AVG(nota) FROM avaliacoes);
```
As subconsultas escalares também podem ser usadas na declaração SELECT da consulta principal. Ex: para ver o preço médio de todas as reservas ao lado do preço de cada hospedagem. 
```sql
SELECT hospedagem_id, preco_total,
(SELECT AVG(preco_total) FROM reservas) AS mediaPreco 
FROM reservas;
```
#### Subquerie de Múltiplas Linhas/Colunas
É quando a subconsulta retorna mais de uma linha ou coluna. Que são frequentemente incluídas na cláusula WHERE. Neste caso elas são normalmente usadas com operadores IN, NOT IN, ANY, ALL, EXISTS ou NOT EXISTS. Ex: para ver hospedagens onde o endereço seja no estado de SC.
```sql
SELECT * FROM hospedagens 
WHERE endereco_id IN (
    SELECT endereco_id 
    FROM enderecos 
    WHERE estado = 'SC');
```
#### Subquerie Correlacionadas
É quando a consulta interna se baseia em informações obtidas da consulta externa. As subconsultas correlatas são comumente usadas nas instruções SELECT, WHERE e FROM.
Ex: para calcular o número de hospedagens em cada cidade e seu estado.
```sql
SELECT cidade, estado, (SELECT COUNT(*)
FROM hospedagens h 
WHERE e.endereco_id = h.endereco_id) total_hospedagens
FROM enderecos e;
```
Nesse exemplo a consulta interna depende da consulta externa, pois informamos o id somente na consulta interna, então não é possível executar a consulta interna como uma consulta independente. 
*   Este mesmo exemplo de mostrar a quantidade de hospedagens em cada cidade poderia utilizar um JOIN que normalmente realizam as consultas mais rápido.
   ```sql
    SELECT e.cidade, e.estado, count(h.hospedagem_id) AS total_hospedagem
    FROM enderecos e
    JOIN hospedagens h
    ON e.endereco_id = h.endereco_id
    GROUP BY e.cidade, e.estado; 
```
Também pode ser usado na declaração WHERE e FROM. O join também é possível ser utilizado dentro de subqueries relacionadas.
Ex: relatório de reservas dentro do ano de 2022, valor medio gasto, total de reservas realizadas e valor total de reservas em hospedagens ativas.
```sql
SELECT AVG(preco_total) AS media_preco, SUM(preco_total) AS total_reservas, COUNT(preco_total) AS qnt_reservas
FROM (SELECT 
	r.reserva_id,
    r.preco_total, 
    r.data_inicio, 
    h.hospedagem_id,
    h.ativo 
FROM reservas AS r
INNER JOIN hospedagens h
ON r.hospedagem_id = h.hospedagem_id
WHERE h.ativo = 1
AND r.data_inicio BETWEEN '2022-01-01' AND '2022-12-31'
) as relatorio_hospedagens;
```