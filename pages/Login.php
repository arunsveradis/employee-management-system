
<?php
$servername="localhost";
$username="root";
$password="";
$dbname="employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$msg="";
if (isset($_SESSION['message'])) {
    $msg = $_SESSION['message'];
    unset($_SESSION['message']); 
}
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM register WHERE username=? AND password=?";
    $stmt = mysqli_prepare($conn, $sql);
    if($stmt){
        mysqli_stmt_bind_param($stmt,"ss",$username,$password);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result)>0){
            $_SESSION['message'] = "Employee Login Successfully";
            header("Location:Dashboard.php");
            exit();
        }else{
            $msg = "Username and Password Doesn't Match";
        }
    }
    else{
        $msg = "Query Error";   
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="../js/Login.js"></script>
    <link rel="stylesheet" href="../css/Login.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Login Page</h2>
    <form class="border" method="post" onsubmit="return validateForm()">
        <label class="form-label">UserName:</label>
        <input class="form-input" type="text" name="username" placeholder="Enter Your Username">
        <span id="usernameerr" class="error"></span><br>
        <label class="form-label">Password: </label>
        <input class="form-input" type="password" name="password" placeholder="Enter Your Password">
        <span id="passworderr" class="error"></span><br>
        <p class="error"><?php echo $msg; ?></p>
        <div class="btn-group">
            <button class="btn-login" type="submit" name="login">Login</button>
        </div>
    </form>
    </center>
</body>
</html>