<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed." . mysqli_connect_error());
}

$msg = "";
$result="";
if(isset($_POST['search'])){
    $id = trim($_POST['id']);

    $sql = "SELECT Id,Name,Email,Department,Designation,Salary FROM emp_details WHERE id=?";

    $stmt = mysqli_prepare($conn,$sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt,"i",$id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }else{
        $msg = "Prepare Failed" . mysqli_error($conn);
    }
}   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="../js/Search_Emp.js"></script>
    <link rel="stylesheet" href="../css/Search_Emp.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Search Employee Page</h2>
    <form class="border" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" onsubmit="return validateForm()">
        <label class="form-label">Employee Id: </label>
        <input class="form-input" type="number" name="id" placeholder="Enter Employee Id">
        <span id="iderr" class="error"></span><br>
        <p class="message"><?php echo $msg; ?></p>
        <div class="btn-border">
            <button class="btn-search" type="submit" name="search">Search</button>
            <button class="btn-back" type="button" onclick="window.location.href='Dashboard.php'">Back</button>
        </div>    
    </form>
    </center>
</body>
</html>

<?php
if($result){
    if(mysqli_num_rows($result)>0){
    echo "<center>";
        echo "<h2>Employee Details</h2>";
        echo "<table border='2' cellpadding='10' cellspacing='0'>";
        echo "<tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Designation</th>
        <th>Salary</th>
        </tr>";

        $row = mysqli_fetch_assoc($result);
        echo "<tr>
            <td>{$row['Id']}</td>
            <td>{$row['Name']}</td>
            <td>{$row['Email']}</td>
            <td>{$row['Department']}</td>
            <td>{$row['Designation']}</td>
            <td>{$row['Salary']}</td>
        </tr>";
        echo "</table>";
        echo "</center>";
    }else{
        echo "<center>";
        echo "<br>" . "No Employee Found";
        echo "</center>";
    }
    mysqli_stmt_close($stmt);
    }
mysqli_close($conn);
?>