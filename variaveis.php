

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilo.tabuada.css">

</head>
<body>
<form action="">
<?php
 
 //inteiro
 $idade =30;

 //float
 $altura = 1.75;


 //string
 $nome = "joao";


 //bollean
 $aprovado = true;

//array
 $frutas =["maça", "banana", "laranja"];

//null
$semValor = null;





echo "inteiro  $idade   <br><br>
";
echo "float $altura <br><br>";

echo "string joao $nome  <br><br>";

echo "bollean $aprovado <br><br>";

echo "array     <br><br>";
echo " ";

echo "hoje é: ". date("d/m/y") . "<br><br>";

date_default_timezone_set('America/Sao_Paulo');
$data_hora = date('H:i:s');
echo "hora atual " . $data_hora;


$amanha = new DateTime();
$amanha ->modify("+1 day");
echo "amanha sera: " . $amanha->format("d/m/y") . "<br>";


$timestamp = strtotime("last Friday");
echo "<br><br>ultima sexta feira foi: <br><br>" . date("d/m/y", $timestamp);
print_r($frutas)
    ?>
   </form>
</body>
</html>































?>