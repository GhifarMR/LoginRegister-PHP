<?php
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database_name = "Guest_book";

    $db = mysqli_connect($hostname, $username, $password, $database_name);

    if($db->connect_error){
        echo "Connection error";
        die("error!");
    }
?>