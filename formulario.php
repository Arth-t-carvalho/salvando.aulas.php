<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


</head>

<body>
    <form method="post">
        <label for="nome">Digite seu nome</label>
        <input name="nome" type="text">
        <br><br>

        <label for="age">Digite sua idade</label>
        <input type="number" name="idade">
        <br><br>

        <label for="email" name="gmail">Digite seu email</label>
        <input type="email" name="gmail">
        <label for="">Senha</label>
        <input type="password" name="senha" id="">
        <br><br>

        <p>escolha seu genero</p>
        <input type="radio" name="genero" value="Feminino">
        <label>feminino</label><br>
        <input type="radio" name="genero" value="Masculino">
        <label>masculino</label><br>

        <br><br>

        <label for="day">Dia do cadastro</label>
        <input type="date" name="" id="">


        <br><br>
        <label for="">Coloque seu curriculo</label>
        <input type="file" name="" id="">
        <br><br>

        <input type="submit" value="ver seus dados">


    </form>
    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $idade = $_POST["idade"];
        $gmail = $_POST["gmail"];
        $genero = $_POST["genero"];
        $senha = $_POST["senha"];
        date_default_timezone_set('America/Sao_Paulo');
        $data_hora = date('H:i:s');

        $linha = "$gmail | $nome | $idade | $genero | $data_hora | $senha \n";

        file_put_contents("DADOS/registro2.txt", $linha, FILE_APPEND);


        $arquivo = "DADOS/registro2.txt";

    
        if (file_exists($arquivo)) {
            $linhas = file($arquivo);
            $dados_linhas = [];
            $max_campos = 0;
    
            foreach ($linhas as $linha) {
                $dados = explode('|', trim($linha));
                $dados_linhas[] = $dados;
                if (count($dados) > $max_campos) {
                    $max_campos = count($dados);
                }
            }
    
            echo "<table border='1' cellpadding='8' cellspacing='0'>";
    
            echo "<tr>";
            for ($i = 1; $i <= $max_campos; $i++) {
                echo "<th>Campo $i</th>";
            }
            echo "</tr>";
    
            foreach ($dados_linhas as $linha_dados) {
                echo "<tr>";
                for ($i = 0; $i < $max_campos; $i++) {
                    $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : "";
                    echo "<td>$valor</td>";
                }
                echo "</tr>";
            }
    
            echo "</table>";
        } else {
            echo "Arquivo não encontrado";
        }



        






        
        
    }

   $linha = "$gmail | $nome | $idade | $genero | $data_hora | $senha \n";

        file_put_contents("DADOS/registro.txt", $linha, FILE_APPEND);


        $arquivo = "$nome | $idade | $gmail | $genero | $data_hora | $senha";

        
    ?>

</body>

</html>