<?php 
include('connection.php');

$sql = "SELECT username, email, password FROM user";
$result = $conn->query($sql);

$row = $result->fetch_assoc();

echo "<br>" . $row['username']. "<br>";
echo $row['password']. "<br>";
echo $row['email']. "<br>";

?>