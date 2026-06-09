<?php

include('conexao.php');

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_GET["id"];
$id = $conn->real_escape_string($id);

$sql = "DELETE FROM usuarios WHERE id=$id";

$conn->query($sql);

header("Location: index.php?msg=deletado");
exit();
?>
