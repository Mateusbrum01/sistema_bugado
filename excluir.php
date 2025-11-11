<?php
require_once 'conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID inválido');
}

$id = intval($_GET['id']);

$sql = "DELETE FROM clientes WHERE id = $id";
mysqli_query($conn, $sql);

header('Location: index.php');
exit;
?>
