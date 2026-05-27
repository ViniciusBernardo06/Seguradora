<?php
session_start();
include_once("../conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONSULTA CLIENTE</title>
</head>
<body>
    <center>
        <h1>LISTA DE CLIENTES CADASTRADOS</h1>
    </center>
    <br>
    <?php
    $result_cliente = "SELECT COD, NOME, CPF, RG, TEL FROM e1_cliente";
    $resultado_cliente = mysqli_query($conn, $result_cliente);

    if(!$resultado_cliente){
        echo "Erro na consulta: " . mysqli_error($conn);
    } else {

    while($row_cliente = mysqli_fetch_assoc($resultado_cliente)){
        echo "COD: " . $row_cliente['COD'] . "<br>";
        echo "NOME: " . $row_cliente['NOME'] . "<br>";
        echo "CPF: " . $row_cliente['CPF'] . "<br>";
        echo "RG: " . $row_cliente['RG'] . "<br>";
        echo "TELEFONE: " . $row_cliente['TEL'] . "<br><hr>";
    }
    }
    ?>
    <hr>
        <center>
        <a href="cliente.html"><img src="../img/botaovoltar.png" width="20" height="20" alt=""></a>
    </center>
</body>
</html>