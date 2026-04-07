<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: index.php");
}
?>

<h1>Dashboard</h1>

<a href="users/create.php">Cadastrar Usuário</a><br>
<a href="users/list.php">Listar Usuários</a><br>
<a href="logout.php">Sair</a>