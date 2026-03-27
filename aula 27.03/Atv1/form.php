<?php

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dados Recebidos</title>
</head>
<body>

    <h2>Contato Cadastrado</h2>

    <p><strong>Nome:</strong> <?php echo $nome; ?></p>
    <p><strong>Telefone:</strong> <?php echo $telefone; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>

    <br>
    <a href="form.html">Voltar</a>

</body>
</html>