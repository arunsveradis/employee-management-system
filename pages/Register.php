<?php
session_start();
$servername="localhost";
$user="root";
$password="";
$dbname="employee";
$conn = mysqli_connect($servername,$user,$password,$dbname);
if(!$conn){
    die("Error: Connection Failed" . mysqli_connect_error());
}

$msg = "";
if (isset($_SESSION['message'])) {
    $msg = $_SESSION['message'];
    unset($_SESSION['message']); 
}

if(isset($_POST['submit'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if($username === "" || $password === "" || $confirm_password === ""){
        $msg = "Fields cannot be empty";
    }
    else {
        $sql = "INSERT INTO register(username,password,confirm_password) VALUES (?,?,?)";
        $stmt = mysqli_prepare($conn,$sql);
        if($stmt){
            mysqli_stmt_bind_param($stmt,"sss",$username,$password,$confirm_password);
            if(mysqli_stmt_execute($stmt)){
                $_SESSION['message'] = "Employee Added Successfully";
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            }else{
                $msg = "Database Error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="../css/Register.css">
    <script src="../js/Register.js"></script>
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Registration Page</h2>
    <form class="border" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit="return validateForm()">
        
        <label class="form-label">UserName:</label>
        <input type="text" class="form-input" name="username" placeholder="Enter Your Username">
        <span id="usernameerr" class="error"></span><br><br>
        
        <label class="form-label">Password:</label>
        <input type="password" class="form-input" name="password" placeholder="Enter Your Password">
        <span id="passworderr" class="error"></span><br><br>
        
        <label class="form-label">Confirm Password:</label>
        <input type="password" class="form-input" name="confirm_password" placeholder="Enter Your Confirm Password">
        <span id="confirm_passworderr" class="error"></span><br>
        
        <p class="message"><?php echo $msg ?></p>
        
        <div class="button-group">
            <button type="submit" class="btn-register" name="submit">Register</button>
            <button type="button" class="btn-login" onclick="window.location.href='Login.php'">Login</button>
        </div>
    </form>
    </center>
</body>
</html>
