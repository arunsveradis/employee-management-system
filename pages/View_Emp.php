<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed." . mysqli_connect_error());
}

$sql = "SELECT Id,Name,Email,Department,Designation,Salary FROM emp_details";

$stmt = mysqli_prepare($conn,$sql);

if($stmt){
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    echo "<center>";
    echo "<h2> Employee List</h2>";
    if(mysqli_num_rows($result)>0){
        echo "<table border='2' cellpadding='10'cellspacing='0'>";
        echo"<tr>   
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Salary</th>
            </tr>";

        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>{$row['Id']}</td>    
                    <td>{$row['Name']}</td>    
                    <td>{$row['Email']}</td>    
                    <td>{$row['Department']}</td>    
                    <td>{$row['Designation']}</td>    
                    <td>{$row['Salary']}</td>    
                </tr>";
        }
        echo "</table>";
        echo "</center>";
    }else{
        echo "No Records are Found";
    }
    mysqli_stmt_close($stmt);
}else{
    echo "Prepare Failed." . mysqli_error($conn);
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="../js/View_Emp.js"></script>
    <link rel="stylesheet" href="../css/View_Emp.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
        <form class="action-form" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <button type="button" class="btn-action btn-add" onclick="window.location.href='Add_Emp.php'">Add</button>
            <button type="button" class="btn-action btn-back" onclick="window.location.href='Dashboard.php'">Back</button>
            <button type="button" class="btn-action btn-update" onclick="window.location.href='Update_Emp.php'">Update</button>
            <button type="button" class="btn-action btn-delete" onclick="window.location.href='Delete_Emp.php'">Delete</button>
        </form>
    </center>
</body>
</html>