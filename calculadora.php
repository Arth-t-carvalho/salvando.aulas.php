<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilo.tabuada.css">
</head>
<body>
    <h2>calculadora</h2>
      <form method="post">
        <input type="number" name="numero" required>
        <input type="number" name="numero2" required>
        <select name="operacoes">
        <option value="adica">adiçao</option>
         <option value="sub">subtração</option>
         <option value="multi">multiplicação</option> 
         <option value="divi">Divisão</option>  
 
</select >
<br><br>
<input type="submit" value="gerar tabuada">

</form>


        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $numero = $_POST["numero"];
            $numero2 = $_POST["numero2"];
            $operacao = $_POST["operacoes"];
      
            if($operacao == "adica"){
            $resultado = $numero + $numero2 ;
        }
            if($operacao == "sub"){
            $resultado = $numero - $numero2 ;
        }
            if($operacao == "multi"){
            $resultado = $numero * $numero2 ;
        }
 

        if($operacao == "divi"){
            $resultado = $numero / $numero2 ;
        }

    }
    echo $resultado;


      
        ?>
</body>
</html>