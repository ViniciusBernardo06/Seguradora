<?php
session_start();
include_once("../conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConsultaCliente</title>
</head>
<body>
    <center>
    <h1>Pesquisa de Cliente</h1>
    </center>
    
    <form method="POST" action="cli_cons2.php">
        <label>CÓDIGO</label>
        <input type="text" name="cod" placeholder="Digite o código">
        <input type="submit" name="Consultar">
    </form>
    <br>
    <a href="cli_constx.php"><button>Pesquisar todos registros</button></a>
    <br>
    <hr>
    <center>
        <a href="cliente.html"><img src="../img/botaovoltar.png" width="20" height="20" alt=""></a>
    </center>

</body>
</html>