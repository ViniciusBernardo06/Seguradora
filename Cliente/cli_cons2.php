<?php
session_start();
include_once("../conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Clientes</title>
</head>
<body>
    <?php
    $cod = filter_input(INPUT_POST, 'cod', FILTER_SANITIZE_NUMBER_INT);
    $result_cliente = "SELECT cod, nome, cpf, rg, tel FROM e1_cliente WHERE cod=$cod";
    $resultado_cliente = mysqli_query($conn, $result_cliente);

    if($resultado_cliente && $row_cliente = mysqli_fetch_assoc($resultado_cliente)){
        echo "CÓDIGO: " . $row_cliente['cod'] . "<br>";
        echo "NOME: " . $row_cliente['nome'] . "<br>";
        echo "CPF: " . $row_cliente['cpf'] . "<br>";
        echo "RG: " . $row_cliente['rg'] . "<br>";
        echo "TELEFONE: " . $row_cliente['tel'] . "<br>";
    }else{
        echo "Cliente não cadastrado!!!";
    }
    ?>
    <hr>
        <center>
        <a href="cliente.html"><img src="../img/botaovoltar.png" width="20" height="20" alt=""></a>
        </center>




    
</body>
</html>