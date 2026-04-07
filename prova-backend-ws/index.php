<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user["email"];
        header("Location: dashboard.php");
    } else {
        echo "Email ou senha inválidos<br>";
    }
}
?>

<form method="POST">
    Email: <input type="email" name="email"><br>
    Senha: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>