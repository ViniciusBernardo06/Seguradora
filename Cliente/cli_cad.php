<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Cliente</title>
</head>
<body>
    <center>
        <header class="cabecalho">
            <h1 class="titulo">SEGURADORA - ACME</h1>
            <br>
            <h2 class="titulo">Se explodiu agente resolve!!!</h2>
            <br>
            <h2 class="titulo">INCLUSÃO DE CLIENTES</h2>
        </header>

        <br>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>

        <script>
            jQuery(function($) {
                $("#cpf").mask("999.999.999/99");
                $("#tel").mask("(99)9999-9999");
            })
        </script>

<?php
    if(isset($_SESSION['msg'])){
        echo $_SESSION['msg'];
        unset ($_SESSION['msg']);
    }
?>
<div class="form-container">
    <form method="POST" action="cli_pro.php">
        <label>Código:</label>
        <input type="number" name="cod" maxlength="3" required autofocus placeholder="Digite o Código">
        <br>
        <br>
        <label>Nome:</label>
        <input type="text" name="nome" maxlength="50" required placeholder="Digite seu nome">
        <br>
        <br>
        <label>RG:</label>
        <input type="text" name="rg" maxlength="10" required placeholder="Digite seu RG">
        <br>
        <br>
        <label>CPF:</label>
        <input type="text" name="cpf" maxlength="10" required id="cpf" placeholder="999.999.999/99">
        <br>
        <br>
        <label>Telefone:</label>
        <input type="text" name="tel" maxlength="12" required id="tel" placeholder="(99)99999.9999">
        <br>
        <br>
        <input type="submit" value="INCLUIR">

    </form>

</div>
<br>
<br>
<br>
<br>
<br>

<a href="cliente.html"><img src="../img/botaovoltar.png" width="20" alt="Voltar"></a>







    </center>
</body>
</html>