<?php

for($i=0; $i<5; $i++) {
    echo "Digite o " . ($i +1)."° " . "número" . ": ";
    $numero = trim(fgets(STDIN));

    if($numero %2 ==0) {
        echo "O número $numero  é par\n";
    } else {
        echo "O número $numero é ímpar\n";
    }
}