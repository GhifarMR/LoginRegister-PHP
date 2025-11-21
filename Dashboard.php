<?php
    session_start();
    if(isset($_POST["logout"])){
        session_unset();
        session_destroy();
        header("location: Index.php");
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

    <h3>Welcome <?= $_SESSION["username"]?></h3>

    <form action="Dashboard.php" method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>

    <?php include "Layout/Footer.html" ?>
    
</body>
</html>