São tabelas virtuais baseadas no resultado de uma consulta, ela contém linhas e colunas, assim como uma tabela real, mas os dados que ela contém são pré-definidos por uma consulta. Sintaxe básica:
```sql
CREATE VIEW nome_da_view AS
SELECT coluna1, coluna2, ...
FROM tabela
WHERE condição;
```
Quando usar:
*   quando deseja simplificar consultas repetitivas ou complexas;
*   para restringir o acesso a determinados dados, permitindo aos usuários apenas dados específicos.
*   para centralizar e reutilizar lógica de negócios, por ex, se várias consultas precisam calcular um total de vendas de uma maneira específica, essa lógica pode ser encapsulada em uma view.