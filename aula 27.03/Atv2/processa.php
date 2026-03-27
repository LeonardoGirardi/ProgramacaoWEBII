<?php

$nome1 = $_POST['nome1'];
$telefone1 = $_POST['telefone1'];
$email1 = $_POST['email1'];

$nome2 = $_POST['nome2'];
$telefone2 = $_POST['telefone2'];
$email2 = $_POST['email2'];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dados Recebidos</title>
</head>
<body>

    <h2>Contatos Cadastrados</h2>

    <h3>Contato 1</h3>
    <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome1); ?></p>
    <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone1); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email1); ?></p>

    <h3>Contato 2</h3>
    <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome2); ?></p>
    <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone2); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email2); ?></p>

    <a href="formulario.html">Voltar</a>

</body>
</html>
