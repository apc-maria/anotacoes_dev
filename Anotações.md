Repositório criado para acompanhar evolução durante o processo de aprendizagem. Tendo como objetivo funcionar como um material de apoio durante a trajetória. 
* Cada curso realizado terá suas principais informações contidas nesse documento, porém também contará com um material especifico dentro de sua devida pasta.
* * *
## Formatação de classes
* **Classes**: utilizam kebab-case para separar. 
    * ex: `.card-de-produto`
* **IDs**: utiliza snake_case para separar. 
    * ex: `menu_id`

## **Convenção de [[Versionamento Git]]**
É uma ferramenta de controle de versão, tem como função: registrar alterações e criar ramificações (branches) para testar novas implementações e reverter erros. 

### **Criação de branches**
São criadas diretamente no gitlab, utilizam um padrão de criação.

Formato feature/hotfix: `<tipo>-<#tarefa>-<descrição>`
* ex: feature-#86e0p7hu8-versionamento
* a id/# está na tarefa criada no clickup

### **Comandos úteis**
* `git fetch --prune`: para puxar novas branches criadas
* `git remote prune origin`: para limpar branchs em nuvem

## **[[Git FLow]]**
### **Padrões de [[Branch]] de produção**
* feature - branch de implementação criada a partir de dev, que quando terminada retorna a dev.
* hotfix - branch de correção criada a partir de master, quando terminada retorna a master e retorna a dev. 
* release - branch criada a partir de dev para o conjunto de features e hotfix que envia para a branch master. 

### **Padrões de commit** 
As principais são essas a baixo, porém existem outras para situações específicas, consultar documento na pasta versionamento 
* fix: Uma correção de bug - utilizada em hotfixs
* feat: Um novo recurso - utilizada em features
* chore: Alteração ou correção que não será lançada na nota de atualização 

Formato Commit: `<tipo>: <#tarefa> - <descrição>`
* ex: feat: #86e0p7hu8 - commit para teste
* ex para Code-Review: 
    * `chore: #tarefa CodeReview - descrição`

## **Dicas** 
*   `alt + shift + F` Para identar o código (formatar);
*   `ctrl + shift + V` para ver preview de documentos em md(markdown);

*   Temos alguns atalhos para facilitar:
    *   `link:favicon` - para ter acesso a link do favicon;
    *   `div*(n)>div(n)` - para criar elementos em maior quantidade, no lugar de (n) deve ser adicionado o número de elementos.

*   Utilizar (https://icons.getbootstrap.com/) para ícones de fácil acesso.
* * *

## **[[Front-End]]** 

### **[[JavaScript]]**
* Para realizar a comunicação entre javascript, html e dom, é necessário inserir a tag `<script>` no arquivo html, que pode ser inserido no head ou no body, contudo, se nosso js depende da estrutura html pronta e carregada, devemos colocar logo antes do fechamento do body e não dentro do head.

#### Boas Práticas 
*   Use sempre variáveis com nomes pronunciáveis e que façam sentido com o que armazenam.
*   Sempre use ponto e vírgula (`;`) ao final das instruções.
*   Uma função deve ter apenas uma responsabilidade.
*   JavaScript é sensível a letras maiúsculas e minúsculas — atenção ao escrever.
*   Para seletores de busca, utilize aspas `('')`.

#### Quando utilizar? 
*   `querySelector` - quando precisar "pegar" um elemento do HTML para fazer algo com ele.
*   `addEventListener` - quando quiser que o JS "reaja" a algo (clique, digitação, sáida de campo).
*   `input.validity` - quando quiser que o navegador te diga o que está errado (vazio, formato errado, etc).
*   `setCustomValidity('')` - é crucial usar para dizer ao navegador se um campo está inválido conforme os códigos feitos. (ex: validar se é maior de 18 anos).
*   `dataset` - para identificar elementos sem usar IDs ou classes do css, é ótimo para lógica. 

### Ferramentas de Controle do DevTools 
*   f8 - libera o código para rodar normalmente até o fim ou até encontrar o próximo breakpoint.
*   f9 - percorre o código linha a linha.
*   f10 - passa para a próxima linha, usa para ver o código executado passo a passo.
*   f11 - se a linha for uma função, ela entra na função para ver o que acontece dentro.
*   f11 + shift - serve para sair da função e voltar para o fluxo principal.
*   f12 - abrir e fechar o devtools.

# [[Banco de Dados]]

## [[Back-End]]
**CLI - Command Line Interface**: é uma interface baseada em texto onde podemos interagir com o sistema operacional ou programas digitando comandos diretos.
##### Comandos
- cd pasta - para caminhar até pasta
- cd .. - para voltar uma pasta
- php arquivo.php - para executar arquivo
- `php -S localhost:8001 -t public` : para iniciar o servidor local