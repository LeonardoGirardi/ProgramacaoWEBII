<?php
require("recuperar.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>SisBib</title>
</head>
<body>

<?php require("cabecalho-lista.html"); ?>

<h3>Livros Cadastrados</h3>

<table border="1">
    <tr>
        <th>Código</th>
        <th>Título</th>
        <th>Autor</th>
    </tr>

    <?php foreach ($livros as $livro): ?>
        <tr>
            <td><?php echo $livro['id']; ?></td>
            <td><?php echo $livro['titulo']; ?></td>
            <td><?php echo $livro['autor']; ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>