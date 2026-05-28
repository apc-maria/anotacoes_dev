requisições em php
file get content 


```php
// echo json_encode($filme);

var_dump(json_decode('{"nome":"Avatar: Fogo e Cinzas","ano":2025,"nota":7.8,"genero":"Fic\u00e7\u00e3o Ci\u00eantifica"}', true));
```


Para escrever em um arquivo
```php
$filmeComoStringJson = json_encode($filme);

file_put_contents(__DIR__ . '/filme.json', $filmeComoStringJson);
```


parametros nomeados

estrutura de projetos 
src ou app


require X include

Warnings e Errors.

