fazer um projeto de conta bancária que apresente oq foi aprendido nos cursos de php

criar classe para banco 
-> apresentar um menu para criar conta
~~-> criar enum para tipo de conta~~
-> criar classe de operações (sacar, depositar, consultar saldo)
criar classe conta onde a partir do tipo de conta faça as operações com as devidas taxas, se tiver. 

fazer isso conversar com um formulário html com bootstrap, e trazer os dados com json 

```php
<?php

  

namespace ContaBanco\Model;

  

enum TipoConta :string {

    case Corrente = 'corrente';

    case Poupanca = 'poupanca';

    case Investimento = 'investimento';

    case Universitaria = 'universitaria';

  

    public function taxa($taxa) {

        if ($this === TipoConta::Corrente) {

            return 0.05;

        } elseif ($this === TipoConta::Investimento){

            return 0.5;

        } else {

            return 0;

        }

    }

}
```


já possui conta

```php
  <div>
	  <p class="mb-0">Já possui conta?
         <a href="#!" class="fw-bold">Entrar</a>
      </p>
  </div>
```

tentando chamar no menu
```
$conta = new Conta($nomeTitular, $tipoConta);

$dadosConta = $conta->buscarConta();
```

```php
<?php if(!empty($mensagem->get())) {?>

<div class="container">

<?php } ?>
```
	usando php pra chamar mensagem no menu (essencia)


```php
  

    public function mensagemTipoConta(){

        $taxa = $this->tipoConta->taxa();

        $mensagemTaxa = new Mensagem();

        $conteudoJson = file_get_contents(self::CAMINHO_JSON);

        $conteudoMensagem = json_decode($conteudoJson, true);

  

        if ($this->tipoConta === TipoConta::Corrente) {

            $mensagem = ['taxa'] = 'Essa conta possui taxa de saque de R$'. number_format($taxa, 2, ',', '.').'!'];

  

            $mensagemTaxa->gravarMensagem($mensagem);

            return $mensagem;

        }

        if ($this->tipoConta === TipoConta::Investimento) {

            $mensagem = ['taxa'] = 'Essa conta possui taxa de saque de R$'. number_format($taxa, 2, ',', '.').'!'];

  

            $mensagemTaxa->gravarMensagem($mensagem);

            return $mensagem;

        }

    }
    
    
    
    
    
    <?php $mensagem = $conta->mensagemTipoConta(); ?>

                                            <?php if (!empty($mensagem)) { ?>

                                                    <p><?php echo $mensagem['taxa']; ?></p>

                                            <?php } ?>
```

