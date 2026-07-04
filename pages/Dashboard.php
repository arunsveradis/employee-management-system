<?php
include("../includes/header.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="../js/Dashboard.js"></script>
    <link rel="stylesheet" href="../css/Dashboard.css">
</head>
<body>
    <center>
    <form class="nav-container" method="post" action="<?php htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        
    <div class="nav-links">
        <button class="nav-btn" type="button" onclick="window.location.href='Add_Emp.php'">Add_Employee</button>
        <button class="nav-btn" type="button" onclick="window.location.href='View_Emp.php'">View_Employee</button>
        <button class="nav-btn" type="button" onclick="window.location.href='Search_Emp.php'">Search_Employee</button>
        <button class="nav-btn" type="button" onclick="window.location.href='Update_Emp.php'">Update_Employee</button>
        <button class="nav-btn" type="button" onclick="window.location.href='Delete_Emp.php'">Delete_Employee</button>
        <button class="nav-btn" type="button" onclick="window.location.href='Reports.php'">Reports</button>
        <button class="nav-btn btn-logout" type="button" onclick="window.location.href='Login.php'">Logout</button>
    </div>
    </form>
    </center>
</body>
</html>