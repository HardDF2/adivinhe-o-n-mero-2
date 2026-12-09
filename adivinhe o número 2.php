<?php

$numeroSecreto = 42;
    
$chute = (int) readline ("Digite um número: "); 
    
if($chute === $numeroSecreto) {    
    echo "Você ganhou!";
} else {        
    echo "Você perdeu!";
    
    if($chute < $numeroSecreto) {
        echo "\nO número secreto é maior!";
    } else {
        echo "\nO número secreto é menor!";
    }
}

?>
