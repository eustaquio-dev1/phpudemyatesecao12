<?php

function ola($texto="Mundo", $periodo= ""){

  return "Olá $texto $periodo<br>";
  
}

echo ola("mundo", "Bom dia");
echo ola("" ,"Boa noite");
echo ola("joao", "Boa tarde");
echo ola("guilherme", "");
?>