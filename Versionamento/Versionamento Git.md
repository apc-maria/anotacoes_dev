
Quando um projeto utiliza versionamento git, é comum notarmos letras ao lados dos arquivos do projeto na IDE Visual Studio Code, por exemplo.
* M: representa o estado Modified, quer dizer que o arquivo está no repositório porém as alterações ainda não foram commitadas.
* U: representa o estado Untracked (não rastreado), significa que o arquivo não existia no repositório e ainda não teve seu registro no git.
* A: representa o estado Added, significa que é um novo arquivo adicionado ao git.
* D: representa o estado Deleted, signigica que o arquivo foi removido, mas a alteração ainda não foi commitada.
* !: aparece sobre o arquivo quando uma solicitação de merge gera algum conflito, é destacado em vermelho.
É comum também notarmos que as cores dos arquivos também representam o estado em que o arquivo se encontra
* Verde: associado com U ou A, significa que o arquivo foi criado localmente porém ainda não foi commitado ou adicionado no repositório.
* Amarelo: associado com M, arquivo existente que foi alterado desde o último commit.
* Vermelho: associado com D para arquivo removido e também associado com !.
* Branco: arquivo não sofreu alterações desde o ultimo commit. 

### Mensagens de commits:
* Manter a mensagem curta e conscisa, a primeira linha deve ter no máximo 72 caracteres, caso precise de uma descrição maior pula-se uma linha e adicione o restante dos detalhes.
* Usar verbos no infinitivo que descreva a alteração realizada.
* Um commit deve ser realizado sempre que finalizar uma tarefa/demanda ou resolver algum bug. NUNCA realizar commit de um código que contém bug.
Para commits com mais de um autor: pula-se duas linhas após comando de commit e adiciona os autores.

## Padrões de commit
As principais são essas a baixo  
* fix: Uma correção de bug - utilizada em hotfixs
* feat: Um novo recurso - utilizada em features
* chore: Alteração ou correção que não será lançada na nota de atualização
*   **perf:** Uma alteração de código que melhora o desempenho
*   **build:** Alterações que afetam o sistema de compilação ou dependências externas (exemplos: pastas vendor e webroot/componentes)
*   **ci:** Alterações em nossos arquivos e scripts de configuração de CI (exemplos: run\_update.sh)
*   **docs:** Documentação do projeto
*   **style:** Alterações que não afetam o significado do código, provavelmente relacionadas à formatação do código, como espaço em branco, ponto-e-vírgula ausente e assim por diante.
*   **refactor:** Uma alteração de código que não corrige um bug nem adiciona um recurso
*   **test:** Adicionando testes ausentes ou corrigindo testes existentes
*   **revert:** Reverte um commit anterior
*   **config:** Uma alteração no arquivo config.php ou nos inicializadores dos serviços 

Formato Commit: `<tipo>: <#tarefa> - <descrição>`
* ex: feat: #86e0p7hu8 - commit para teste

## Comandos básicos:
* `git add .` - para adicionar os arquivos no repositório local e enviar modificações
* `git commit -m "texto"` - para commitar modificações
* `git remote` - visualiza repositórios remotos linkados com o local
* `git remote add` - para linkar com repositório online
* `git clone # url` - para clonar um repositório já existente para a sua máquina.
* `git status` - para verificar se há alguma modificação que ainda não foi commitada.
* `git push` - enviar mudanças para o repositório
* `git pull` - baixar as mudanças do repositório online para o git local
* `git log` - para verificar lista de commits realizados, contendo nome de autor, data e hora.
* `git revert` - para desfazer um commit, é necessário buscar id do commit no log.
* `git reset` - para apagar alterações em um commit local, é necessário buscar id do commit no log.
* `git commit --amend` - para alterar o ultimo commit sem a necessidade de apagar, por exemplo editar uma mensagem escrita errada e etc git commit --amend -m "novo texto"
* `git merge` - para mesclar versões de código

## [[Git Flow]]

# Criação de [[Branch]]

* * *