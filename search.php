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
        <label for="iniciar">Pesquisar Funcionário</label>
        <input type="text" name="iniciar" id="iniciar">
        <input type="submit" value="Ver dados do funcionário">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $arquivo = "./DADOS/registro_funcionario.txt";
        $nomezin = $_POST["iniciar"];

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
                echo "<th>Nome $i</th>";
            }
            echo "<th>Salário</th>";
            echo "</tr>";

            foreach ($dados_linhas as $linha_dados) {
                if ($linha_dados[0] == $nomezin) {
                    echo "<tr>";
                    for ($i = 0; $i < $max_campos; $i++) {
                        $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : "";
                        if ($i == 7) {
                            $valor = "<img src='./curriculo/$valor'>";
                        }
                        echo "<td>$valor</td>";
                    }

                    $primeiro = isset($linha_dados[4]) ? (int)$linha_dados[4] : 0;
                    $segundo = isset($linha_dados[5]) ? (int)$linha_dados[5] : 0;
                    $salario = $primeiro * $segundo;
                    echo "<td>$salario</td>";

                    echo "</tr>";
                }
            }

            echo "</table>";
        } else {
            echo "Arquivo não encontrado";
        }
    }
    ?>

</body>

</html>
