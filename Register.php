<?php
    include "Service/Database.php";
    session_start();


    $register_message = "";
    if(isset($_SESSION["is_login"])){
        header("location: Dashboard.php");
    }

    if(isset($_POST["register"])){
        $username = $_POST["username"];
        $password = $_POST["password"];
        $hash_password = hash("sha256", $password);

        try{
            $sql = "INSERT INTO user (username, password) VALUES ('$username', '$hash_password')";

            if($db->query($sql)){
                $register_message = "Registration succeessful, please login";
            }else {
                $register_message = "Register failed, please try again";
            }
        }catch(mysqli_sql_exception) {
            $register_message = "Username has been used";
        }
        $db->close();
        
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Layout/Style.css">
</head>
<body>
    <?php include "Layout/Header.html" ?>

    <h3>Register</h3>
    <i><?= $register_message ?></i>
    <form action="register.php" method="POST">
        <input type="text" placeholder="Username" name="username"/>
        <input type="text" placeholder="Password" name="password"/>
        <button type="submit" name="register">Register Now</button>
    </form>

    <?php include "Layout/Footer.html" ?>
</body>
</html>