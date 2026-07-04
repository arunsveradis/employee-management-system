<?php

session_start();
$servername = "localhost";
$username = "root";
$password="";
$dbname ="employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed." . mysqli_connect_error());
}

$msg="";
$err="";
if(isset($_SESSION['update_msg'])){
    $msg = $_SESSION['update_msg'];
    unset($_SESSION['update_msg']);
}
if(isset($_SESSION['update_err'])){
    $err = $_SESSION['update_err'];
    unset($_SESSION['update_err']);
}
if(isset($_POST['update'])){
    $id = trim($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $salary = trim($_POST['salary']);

        $sql = "UPDATE emp_details SET Name=?,Email=?,Department=?,Designation=?,Salary=? WHERE Id = ?";

        $stmt = mysqli_prepare($conn,$sql);

        if($stmt){
            mysqli_stmt_bind_param($stmt,"ssssii",$name,$email,$department,$designation,$salary,$id);

            if(mysqli_stmt_execute($stmt)){
                if(mysqli_stmt_affected_rows($stmt)>0){
                    $_SESSION['update_msg'] = "Record Updated Successfully";
                }else{
                    $_SESSION['update_err'] = "No Record Found";
                }
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            }
        }else{
            echo "Error: " . mysqli_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="../js/Update_Emp.js"></script>
    <link rel="stylesheet" href="../css/Update_Emp.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Update Page</h2>
    <form class="border" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit="return validateForm()">
    
    <label class="form-label">Id: </label>
    <input class="form-input" type="number" name="id" placeholder="Enter ID">
    <span class="error" id="iderr"></span><br>

    <label class="form-label">Name: </label>
    <input class="form-input" type="text" name="name" placeholder="Enter Name">
    <span class="error" id="nameerr"></span><br>

    <label class="form-label">Email: </label>
    <input class="form-input" type="email" name="email" placeholder="Enter Email">
    <span class="error" id="emailerr"></span><br>

    <label class="form-label">Department: </label>
    <input class="form-input" type="text" name="department" placeholder="Enter Department">
    <span class="error" id="departmenterr"></span><br>

    <label class="form-label">Designation: </label>
    <input class="form-input" type="text" name="designation" placeholder="Enter Designation">
    <span class="error" id="designationerr"></span><br>

    <label class="form-label">Salary: </label>
    <input class="form-input" type="number" name="salary" placeholder="Enter Salary">
    <span class="error" id="salaryerr"></span><br>

    <p class="message"><?php echo $msg; ?></p><p class="err"><?php echo $err; ?></p>
    <div class="btn-border">
        <button class="btn-update" type="submit" name="update">Update</button>
        <button class="btn-view" type="button" onclick="window.location.href='View_Emp.php'">View</button>
    </div>
</form>
</center>
</body>
</html>