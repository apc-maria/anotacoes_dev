Gerenciador de dependências e pacotes a linguagem [[PHP]]
## Utilizando Composer 

Packagist é o repositório principal do composer que agrega pacotes php públicos instaláveis com o composer.  
mas é possível configurar o composer para buscar de repositórios privado, de git e etc. 

Bibliotecas
Guzzle http 
https://packagist.org/packages/guzzlehttp/guzzle
`composer require guzzlehttp/guzzle`

DomCrawler
`composer require symfony/dom-crawler`
`composer require symfony/css-selector`

Comandos
`composer install`: lê o arquivo composer.lock e instala as exatas dependências definidas. Caso o comando seja rodado e o arquivo ja estava criado, ele sera lido e caso não haja alterações nada será instalado. 

`composer update`: lê o arquivo composer.json e instala as dependências mais atuais dentro das restrições definidas e atualiza o composer.lock.

Sendo assim, em um projeto em andamento (já tendo o arquivo composer.lock), para instalarmos uma nova dependência precisamos executar o `composer require` ou após adicionar a dependência no arquivo composer.json executar o comando composer update. 

