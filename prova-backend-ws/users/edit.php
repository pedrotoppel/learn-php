<?php
include("../connection.php");

$id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
?>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    
    Nome: <input type="text" name="username" value="<?= $user['username'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>"><br>
    
    <button type="submit">Atualizar</button>
</form>