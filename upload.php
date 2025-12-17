<form method="post" enctype="multipart/form-data">
    <label>Selecione o arquivlo:</label><br>
    <input type="file" name="arquivo"><br><br>
    <input type="submit" value="enviar">
</form>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pasta_destino = "pasta/";
    $arquivo = $_FILES["arquivo"];

    if ($arquivo["error"] === UPLOAD_ERR_OK) {
        $nome_temp = $arquivo["tmp_name"];
        $nome_final = $pasta_destino . basename($arquivo["name"]);

        if (!file_exists($pasta_destino)) {
            mkdir($pasta_destino, 0755, true);
        }

        if (move_uploaded_file($nome_temp, $nome_final)) {
            echo "Arquivo enviado com sucesso!";
        } else {
            echo "falha ao mover arquivo";
        }
    } else {
        echo "erro no upload" . $arquivo["error"];
    }
}
?>
