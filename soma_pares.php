<?php
$soma = 0;
$numero =0;
for($i=0; $i<5; $i++) {
    echo "Digite o " . ($i +1)."° " . "número" . ": ";
    $numero = trim(fgets(STDIN));

    if($numero %2 ==0) {
        $soma += $numero;
    } 
}

echo "A soma dos números pares digitados é: $soma";