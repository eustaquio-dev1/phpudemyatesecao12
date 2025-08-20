<?php

interface Veiculo {

     public function acelerar ($velocidade);
     public function frenar ($velocidade);
     public function TrocarMarcha ($marcha);

}

class Civic implements Veiculo {

  public function acelerar($velocidade)
  {
    echo "O Veiculo acelerou até" . $velocidade . "km/h";
    
  }

  public function frenar ($velocidade){


    echo "O veiculo frenou até" . $velocidade . "km/h";

  }

  public function TrocarMarcha($marcha)
  {
    echo "O veiculou engatou a marcha " . $marcha;
  }

}

$carro = new Civic();

$carro->TrocarMarcha(1);


?>