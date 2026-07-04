<?php
session_start();
$servername= "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed. " . mysqli_connect_error());
}

$msg="";
if (isset($_SESSION['message'])) {
    $msg = $_SESSION['message'];
    unset($_SESSION['message']); 
}

if(isset($_POST['submit'])){
    
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$dept = trim($_POST['dept']);
$designation = trim($_POST['designation']);
$salary = trim($_POST['salary']);

$sql = "INSERT INTO emp_details(Name,Email,Department,Designation,Salary) VALUES(?,?,?,?,?)";

$stmt = mysqli_prepare($conn,$sql);
if($stmt){
    mysqli_stmt_bind_param($stmt,"ssssi",$name,$email,$dept,$designation,$salary);
    if(mysqli_stmt_execute($stmt)){

        $_SESSION['message'] = "Employee Added Successfully";

        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}else {
    $msg = "Prepare Failed: " . mysqli_error($conn);
} 
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="../js/Add_Emp.js"></script>
    <link rel="stylesheet" href="../css/Add_Emp.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Add Employees</h2>
    <form class="border" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit = "return validateForm()">
        <label class="form-label">Name:</label>
        <input class="form-input" type="text" name="name" placeholder="Enter your Name">
        <span id="nameerr" class="error"></span><br>
        <label class="form-label">Email:</label>
        <input class="form-input" type="email" name="email" placeholder="Enter your Email">
        <span id="emailerr" class="error"></span><br>
        <label class="form-label">Department:</label>
        <input class="form-input" type="text" name="dept" placeholder="Enter your Department">
        <span id="departmenterr" class="error"></span><br>
        <label class="form-label">Designation:</label>
        <input class="form-input" type="text" name="designation" placeholder="Enter your Designation">
        <span id="designationerr" class="error"></span><br>
        <label class="form-label">Salary:</label>
        <input class="form-input" type="number" name="salary" placeholder="Enter your Salary">
        <span id="salaryerr" class="error"></span><br>

        <p class="message"><?php echo $msg; ?></p>
        <button class="btn-icon btn-submit" type="submit" name="submit">Submit</button>
        <button class="btn-icon" type="button" onclick="window.location.href='Dashboard.php'">Back</button>
        <button class="btn-icon" type="button" onclick="window.location.href='Add_Emp.php'">Add</button>
        <button class="btn-icon" type="button" onclick="window.location.href='View_Emp.php'">View</button>
    </form>
    </center>
</body>
</html>