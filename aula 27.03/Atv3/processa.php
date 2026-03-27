<?php
session_start();

$_SESSION['nome'] = $_POST['nome'];
$_SESSION['telefone'] = $_POST['telefone'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Resultado</title>
</head>
<body>

<p>Nome: <?php echo $_SESSION['nome']; ?></p>
<p>Telefone: <?php echo $_SESSION['telefone']; ?></p>

<a href="formulario.html">Voltar</a>

</body>
</html>
