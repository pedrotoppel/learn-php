<?php

include('connection.php');

$id = $_POST['id'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// Hash da senha (se for atualizada)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE user SET username = ?, email = ?, password = ? WHERE id = ?");
$stmt->bind_param("sssi", $username, $email, $hashedPassword, $id);

if ($stmt->execute()) {
    echo "User updated successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>