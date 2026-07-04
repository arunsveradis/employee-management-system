<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="../css/Reports.css">
    <link rel="shortcut icon" href="../images/Logo1.webp" type="image/x-icon">
</head>
<body>
    <center>
    <h2 class="form-title">Employee Report</h2>
    <form class="nav-container" method="post" action="">
        <div class="nav-links">
            <button class="btn-link" type="submit" name="high_sal">Highest Salary Employee</button>
            <button class="btn-link" type="submit" name="low_sal">Lowest Salary Employee</button>
            <button class="btn-link" type="submit" name="Avg_sal">Average Salary</button>
            <button class="btn-link" type="submit" name="emp_by_dept">Employees by Department</button>
            <button class="btn-link" type="button" onclick="window.location.href='Dashboard.php'">Back</button><br><br><br>
        </div>
    </form>
    </center>
</body>
</html>

<!-- Highest Salary Employee -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed ." . mysqli_connect_error());
}

if(isset($_POST['high_sal'])){
    $sql = "SELECT * FROM emp_details ORDER BY salary DESC LIMIT 1";

    $result = mysqli_query($conn,$sql);

    if($result){
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<center>";
                echo "<h2> Employee With Highest Salary </h2>";
                echo "<table border=1 cellpadding=10>";
                echo "<tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Salary</th>
                    </tr>";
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
            }
        }else{
            echo "No Employees Found";
        }
    }else{
        echo "Query Failed:" . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>

<!-- Lowest Salary Employee -->
<?php
$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed." . mysqli_connect_error());
}

if(isset($_POST['low_sal'])){
    $sql = "SELECT * FROM emp_details ORDER BY salary ASC LIMIT 1";

    $result = mysqli_query($conn,$sql);
    if($result){
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<center>";
                echo "<h2>Employee Management System</h2>";
                echo "<table border=1 cellpadding =10>";
                echo "<tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Salary</th>
                    </tr>";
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
            }
        }else{
            echo "No Record Found";
        }
    }else{
        echo "Query Error: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>

<!-- Average Salary -->

<?php
$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn){
    die("Connection Failed." . mysqli_connect_error());
}

if(isset($_POST['Avg_sal'])){
    $sql = "SELECT AVG(salary) as avg_sal FROM emp_details";

    $result = mysqli_query($conn,$sql);
    if($result){
        if(mysqli_num_rows($result)>0){
            $row = mysqli_fetch_assoc($result);
            $avg_sal = round($row['avg_sal']);
            echo "<center>";
            echo "<h2> Average Salary </h2>";
            echo "<table border=1 cellpadding =10>";
            echo "<tr><th>Average Salary</th></tr>";
            echo "<tr><td>{$avg_sal}</td></tr>";
            echo "</table>";
            echo "</center>";
        }else{
            echo "No Record Found";
        }
    }else{
        echo "Query Error:" . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>

<!-- Employees by Department -->

<?php
$conn1 = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn1){
    die("Connection Failed. " . mysqli_connect_error());
}
$sql = "SELECT * FROM emp_details ORDER BY Department";

$result = mysqli_query($conn1,$sql);

if(isset($_POST['emp_by_dept'])){
    if($result){
        $dept = "";
        echo "<center>";
        while($row = mysqli_fetch_assoc($result)){

            if($dept != $row['Department']){

                $dept = $row['Department'];

                echo "<table border=1 cellpadding=10>";
                echo "<h2>Department: " . $dept . "</h2>";
                echo "<tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Designaton</th>
                    <th>Salary</th>
                    </tr>";
            }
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
        echo "Query Error:" . mysqli_error($conn1);
    }
}
mysqli_close($conn1);
?>
