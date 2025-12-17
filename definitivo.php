<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="funcionario.css">
</head>

<body>
    <form method="post" enctype="multipart/form-data">
        <label for="iniciar">Pesquisar Nome</label>
        <input type="text" name="iniciar">

        <br><br>
        <label fo>Pesquisar Endereço</label>
        <input type="text" name="cep">

        <br><br>
        <label for="iniciar">Pesquisar horas</label>
        <input type="number" name="horas">

        <br><br>
        <input type="submit" value="Ver dados do funcionário">
    </form>
    <!-- ///////////////////////////////////////////////////////////////////////////////////// -->

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $arquivo = "./DADOS/registro_funcionario.txt";
        $nomezin = $_POST["iniciar"];
        $endereco = $_POST["cep"];
        $horas = $_POST["horas"];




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
                echo "<th>nome $i</th>";
            }
            echo "</tr>";
            // /////////////////////////////////////////////////////////////////////////////////////////////////
            foreach ($dados_linhas as $linha_dados) {
                if ($linha_dados[0] == $nomezin ) {
                    echo "<tr>";
                    for ($i = 0; $i < $max_campos; $i++) {
                        $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : "";
                        if ($i == 7) {
                            $valor = "<img src='./curriculo/$valor'>";
                        }


                        echo "<td>$valor</td>";
                    }

                    $primeiro = (int)$linha_dados[4];
                    $segundo = (int)$linha_dados[5];
                    $salario =  $primeiro *  $segundo;
                    echo "<th>salario</th><td>$salario</td>";
                }
                // ///////////////////////////////////////////////////////////////////////////////////////////////////////////
                if ($linha_dados[3] == $endereco) {
                    echo "<tr>";
                    for ($i = 0; $i < $max_campos; $i++) {
                        $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : "";
                        if ($i == 7) {
                            $valor = "<img src='./curriculo/$valor'>";
                        }


                        echo "<td>$valor</td>";
                    }

                    $primeiro = (int)$linha_dados[4];
                    $segundo = (int)$linha_dados[5];
                    $salario =  $primeiro *  $segundo;
                    echo "<th>salario</th><td>$salario</td>";
                }
                // /////////////////////////////////////////////////////////////////////////////////////////////////////

                if ($linha_dados[4] == $horas) {
                    echo "<tr>";
                    for ($i = 0; $i < $max_campos; $i++) {
                        $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : "";
                        if ($i == 7) {
                            $valor = "<img src='./curriculo/$valor'>";
                        }


                        echo "<td>$valor</td>";
                    }

                    $primeiro = (int)$linha_dados[4];
                    $segundo = (int)$linha_dados[5];
                    $salario =  $primeiro *  $segundo;
                    echo "<th>salario</th><td>$salario</td>";
                }
            }



            echo "</table>";
        } else {
            echo "Arquivo não encontrado";
        }
    } ?>

</body>

</html>