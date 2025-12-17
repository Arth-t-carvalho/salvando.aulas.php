<?php
$tabuada = 1;
do($tabuada <= 10) {
    $numero = 1;
    while ($numero <= 10) {
        $resultado = $tabuada * $numero;
        echo" $tabuada x $numero = $resultado";
        ++$tabuada
    }
    ++$numero;
}
 
 
 ?>