<?php

# é necessário passar notas para calculo de média junto do comando php screen-match.php 

// busca por arquivo por caminho absoluto
require __DIR__ . "/app/funcoes.php";

echo "Bem-vindo(a) ao screen match!\n";

$nomeFilme = "Avatar - Fogo e Cinzas";
$anoLancamento = 2020;

$quantidadeDeNotas = $argc - 1;
$notas = [];

for ($contador = 1; $contador < $argc; $contador++) {
    $notas[] = (float) $argv[$contador];
}

$somaDeNotas = 0;
for ($i = 0; $i < count($notas); $i++) {
    $somaDeNotas += $notas[$i];
}

$notaFilme =  array_sum($notas) / $quantidadeDeNotas;
$planoPrime = true;

$incluidoNoPlano = incluidoNoPlano($planoPrime, $anoLancamento);

echo "Nome do filme: " . $nomeFilme . "\n";
echo "Nota do filme: $notaFilme\n";
echo "Ano Lançamento: $anoLancamento\n";

exibeMensagemLancamento($anoLancamento);

$genero = match ($nomeFilme) {
    "Avatar - Fogo e Cinzas" => "Ficção Ciêntifica",
    default => "Gênero Desconhecido"
};

echo "Seu gênero é: $genero\n";

$filme = criaFilme(nome: "Blade Runner: 2049", anoLancamento: 2017,
    nota: 8, genero: "Ficção Ciêntifica");

var_dump($notas);
sort($notas);
var_dump($notas);
$menorNota = min($notas);
var_dump($menorNota);

var_dump($filme['nome']);
$posisaoDoisPontos = strpos($filme['nome'], ':');
var_dump($posisaoDoisPontos);
var_dump(substr($filme['nome'], 0, $posisaoDoisPontos));

$filmeComoStringJson = json_encode($filme);
file_put_contents(__DIR__ . '/filme.json', $filmeComoStringJson);
