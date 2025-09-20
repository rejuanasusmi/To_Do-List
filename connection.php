<?php
    $servername = "localhost"; 
    $username = "todouser";
    $password = "susmi2@@1";
    $dbname = "todo_app";

    
    $conn = new mysqli($servername, $username, $password, $dbname);

    
    if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
    }
?>
