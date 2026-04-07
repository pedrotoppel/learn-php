<?php
include("../connection.php");

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Deletado com sucesso";
} else {
    echo "Erro ao deletar";
}