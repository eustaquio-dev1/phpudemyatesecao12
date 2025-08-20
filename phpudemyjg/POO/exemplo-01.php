<?php

class Pessoa {

      public $nome;  //atributo
      
      public function falar(){//metodo

        return "O meu nome é:" .$this->nome;

      }


}

$joao = new Pessoa();
$joao->nome = "João Guilherme";
 echo $joao->falar();
?>