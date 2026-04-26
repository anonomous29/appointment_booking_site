<?php
session_start();
include 'db.php';

// check admin login
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="nav">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
</div>

<h2 style="text-align:center;">Admin Dashboard</h2>

<?php
$result = $conn->query("
    SELECT appointments.*, users.name 
    FROM appointments 
    JOIN users ON appointments.user_id = users.id
");

while ($row = $result->fetch_assoc()) {
    echo "<div class='card'>
            <b>User:</b> ".$row['name']."<br>
            <b>Date:</b> ".$row['date']."<br>
            <b>Time:</b> ".$row['time']."<br>
            <b>Status:</b> ".$row['status']."<br><br>

            <a href='approve.php?id=".$row['id']."' style='color:green;'>✔ Approve</a> |
            <a href='cancel.php?id=".$row['id']."' style='color:red;'>✖ Cancel</a>
          </div>";
}
?>