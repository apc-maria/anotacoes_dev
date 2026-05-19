## Branches principais
* dev - é a branch utilizada para criação de features e evoluções comuns, contém todos as atualizações que a master recebe.
* master - é criado branch a partir desta quando existem correções urgentes de produção (hotfix), é a branch utilizada para gerar novas versões de release.

### Padrões de Branch de produção
* Feature - branch de implementação criada a partir de dev, que quando terminada retorna a dev.
* hotfix - branch de correção criada a partir de master, quando terminada retorna a master e retorna a dev. 
* release - branch criada a partir de dev para o conjunto de features e hotfix que envia para a branch master. 

### Criação de branches
São criadas diretamente no gitlab, utilizam o seguinte padrão de criação: 
Formato feature/hotfix: `<tipo>-<#tarefa>-<descrição>`
* ex: feature-#86e0p7hu8-teste
* a id/# está na tarefa criada no clickup