<?php

    $host = "localhost";
    $db = "ws";
    $user = "root";
    $password = "";

    $conn = new mysqli($host, $user, $password, $db);

    if($conn->connect_error){
        echo "erro de conexão";
    }else{
        echo "sucesso";
    }

?>