<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilo.tabuada.css">
</head>
<body>
    <h2>Gerador de tabuada</h2>
    <form method="post">
        <input type="number" name="numero" required>
        <input type="submit" value="gerar tabuada">


        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $numero = $_POST["numero"];
            echo "<h3> Tabuda do $numero: </h3>"; 
            echo "<ul>";
            for($i =1; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "<li>$numero x $i = $resultado</li>";
            }
            echo "</ul>";
        }
        ?>
    </form>
</body>
</html>