<?php
include("conexao.php");

$sql = "SELECT * FROM livros";
$result = $conn->query($sql);

$livros = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $livros[] = $row;
    }
}
?>