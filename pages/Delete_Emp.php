<?php
$servername="localhost";
$username="root";
$password="";
$dbname="employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed. " . mysqli_connect_error());
}
$msg="";
if(isset($_POST['delete'])){
    $id = trim($_POST['id']);
    
    $sql = "DELETE FROM emp_details WHERE id=?";
    $stmt = mysqli_prepare($conn,$sql);
    if($stmt){
        mysqli_stmt_bind_param($stmt,"i",$id);
        mysqli_stmt_execute($stmt);

        if(mysqli_stmt_affected_rows($stmt)>0){
            $msg = "Recored Deleted Successfully";
        }

    }else{
        echo "Prepare Error ." . mysqli_error($conn); 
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
    <script src="../js/Delete_Emp.js"></script>
    <link rel="stylesheet" href="../css/Delete_Emp.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Delete Page</h2>
    <form class="border" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit = "return validateForm()">
        <label class="form-label">Employee Id: </label>
        <input class="form-input" type="number" name="id" placeholder="Enter Employee Id">
        <span class="error" id="iderr"></span><br>
        <p class="message"><?php echo $msg; ?></p>
        <button class="btn-delete" type="submit" name="delete">Delete</button>
        <button class="btn-view" type="button" onclick="window.location.href='View_Emp.php'">View</button>
    </form>
    </center>
</body>
</html>