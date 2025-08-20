<?php

function test($callback){
          //processo lente

          $callback();
}

test(function(){

  echo "Terminou!";

});

?>