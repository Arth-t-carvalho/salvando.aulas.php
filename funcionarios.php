<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="funcionario.css">
</head>

<body>
    <h1>Pagina de funcionarios</h1>
    <form method="post" enctype="multipart/form-data">
        <label for="nome">Digite o Nome do funcionario</label>
        <input name="nome" type="text">
        <br><br>

        <label for="age">Digite a idade do Funcionario</label>
        <input type="number" name="idade">
        <br><br>
        <label for="nome">Digite o endereço</label>
        <input type="text" name="endereco">
        <br><br>

        <label for="">Telefone</label>
        <input type="tel" name="tell">
        <br><br>
        <label for="">Quanto ganhar por hora</label>
        <input type="number" name="quanth">
        <label for="">Quantas horas trabalha por mes </label>
        <input type="number" name="quantm" id="">
        <br><br>

        <label for="day">Dia do cadastro</label>
        <input type="date" name="date" id="">
        <br><br>
        <label for="">Curriculo do funcionario</label>
        <input type="file" name="cur" id="">
        <br><br>

        <input type="submit" value="ver dados do funcionario">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $idade = $_POST["idade"];
        $telefone = $_POST["tell"];
        $ende = $_POST["endereco"];
        $mes = $_POST["quantm"];
        $hora = $_POST["quanth"];
        $data = $_POST["date"];
        $nome_arquivo = "";
        $pasta_destino = "curriculo/";
        $curriculo = $_FILES["cur"];




        if ($curriculo["error"] === UPLOAD_ERR_OK) {
            $nome_temp = $curriculo["tmp_name"];
            $nome_final = $pasta_destino . basename($curriculo["name"]);
            $nome_arquivo = basename($curriculo["name"]);

            if (!file_exists($pasta_destino)) {
                mkdir($pasta_destino, 0755, true);
            }

            if (move_uploaded_file($nome_temp, $nome_final)) {
                echo "Arquivo enviado com sucesso!";
            } else {
                echo "falha ao mover arquivo";
            }
        } else {
            echo "erro no upload" . $curriculo["error"];
        }

        if (!empty($nome) && !empty($idade)) {
            $linha = " $nome | $idade | $telefone | $ende | $mes  | $hora | $data| $valor |$nome_arquivo\n";
            file_put_contents("DADOS/registro_funcionario.txt", $linha, FILE_APPEND);
        }
    }

    $arquivo = "DADOS/registro_funcionario.txt";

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









    ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////









    ?>
</body>

</html>