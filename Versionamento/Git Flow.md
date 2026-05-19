## **Regras por tipo de entrega** 
Cada tipo de tarefa possui um fluxo para cada tipo de [[branch]]
### Feature
Esse será o tipo de tarefa atribuido normalmente
1. Criar uma branch a partir da dev
2. implementar a funcionalidade da tarefa, necessário validar localmente
3. commitar utilizando o prefixo feat e seguindo os padrões de commit.
4. abrir uma merge request com destino à branch dev, deve ser solicitado no GitLab.
5. corrigir apontamentos do review code
6. realizar merge em dev após a aprovação da entrega.
### Hotfix
Será utilizado em casos específicos
1. criar uma branch de hotfix a partir da master.
2. implementar a correção da tarefa, necessário validar localmente.
3. commitar utilizando o prefixo fix e seguindo os padrões de commit.
4. abrir merge request com destino à branch master.
5. corrigir apontamentos do review code.
6. realizar merge em master após aprovação da entrega.
7. realizar merge da master com a hotfix, para que as alterações sejam passadas para o changelog (que utiliza os commits para geração automatica de versão)
8. realizar merge da hotfix com a dev, para que a branch dev tenha as novas correções.
### Release
É uma ramificação de lançamento utilizado para uma estabilidade do código, que isola os ajustes finais e correções de bugs antes da implementação final. Permite que as equipes finalizem o novo lançamento fazendo ajustes de última hora, correções de bugs e garantindo estabilidade do codigo, sem interromper o desenvolvimento de outros recursos. 

* Criar branch de release a partir da dev.
* Validar e ou realizar pequenos ajustes.
* Abrir MR com destino em master.
* Aprovar e realizar o merge.
* Realizar merge da master com a release.
* Realizar merge da release com a dev.
## **Review**
Passos para a aprovação 
- entender o fluxo desenvolvido 
- testar funcionalidade em tela
- validar regra de negócio - ver se faz sentido com a proposta de sistema
- verificar permissões e segurança
- checas consistencia com padrões do projeto
- checar padrões de commit
- checar branch de destino
    - feature e release para dev
    - hotfix para master

# **Semantic Release**
Automatiza o fluxo de trabalho de lançamento, determina o próximo número de versão e gera notas de lançamento (changelog) e publica a versão.
* Utiliza mensagens de commit para determinar as alterações feitas na versão, deve ser configurado em um documento para quais commits ele deve considerar.

## **Configuração**
Para o bom funcionamento dessa ferramenta de automação é necessário uma Integração Continua(CI), que é integrado nativamente na plataforma do GitLab.
* Cria-se um arquivo `.gitlab-ci.yml` que define o fluxo de trabalho (stages, jobs, scripts).
* É necessário também que existam senhas (tokens) liberados no gitlab para que os runners executem a tarefa e possam commitar a alteração no repositório.
* Também é necessário o arquivo de configuração `.releasearc`, que define as opções, o modo e os plugins do semantic-relase. Pode ser configurado da seguinte maneira:
```
{
  "branches": ["master", "next"]
}
```
Define que irá ler a branch master e dar next nas outras.
* **Opções** - lista de módulos ou caminhos de arquivos que contêm configurações compartilháveis, elas serão importadas na ordem em que foram definidas.
* Dentro das configurações deverão ser definidas quais commits a ferramenta deve analisar, qual tag criar, qual commit dar no changelog, etc.

## **Versão**
A definição da versão segue a sequencia de MAJOR . MINOR . PATCH
* feat gera minor 
* fix gera patch 

* `1.0.0` → primeira versão funcional
* `1.1.0` → primeira feature relevante
* `1.2.0` → mais funcionalidades
* `1.2.1` → correções de funcionalidades existentes
* `2.0.0` → re-fatoração completa da arquitetura ou linguagem do sistema