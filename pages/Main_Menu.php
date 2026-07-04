<?php

include("../includes/header.php");

if(isset($_POST['Register'])){
    header("Location: Register.php");
    exit();
}
if(isset($_POST['Login'])){
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration System</title>
</head>
<body>
    <center>
    <form method="post" action="" >
        <section class="link-border">
            <article class="link">
                <button class="Login" type="submit" name="Login">Login</button> 
                <button class="Register" button type="submit" name="Register">Register</button>
            </article>
        </section>
    </form>
    </center>
</body>
</html>