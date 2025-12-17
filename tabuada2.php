<?php
$tabuada = 1;
while ($tabuada <= 10) {
    $numero = 1;
    while ($j <= 10) {
        $resultado = $tabuada * $numero;
        echo "$tabuada x $numero = $resultado <br>";
        $numero++;
    }
    $tabuada++;
}
?>