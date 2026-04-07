<?php
include("../connection.php");

$result = $conn->query("SELECT * FROM users");

while ($row = $result->fetch_assoc()) {
    echo $row["username"] . " - " . $row["email"];
    echo " <a href='edit.php?id=" . $row["id"] . "'>Editar</a>";
    echo " <a href='delete.php?id=" . $row["id"] . "'>Excluir</a><br>";
}