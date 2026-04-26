<?php
session_start();
include 'db.php';

$email = $_SESSION['user'];
$user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
$user_id = $user['id'];

$result = $conn->query("SELECT * FROM appointments WHERE user_id='$user_id'");
?>

<link rel="stylesheet" href="css/style.css">

<div class="nav">
    <a href="dashboard.php">Home</a>
    <a href="book.php">Book</a>
    <a href="logout.php">Logout</a>
</div>

<h2 style="text-align:center;">My Appointments</h2>

<?php
while ($row = $result->fetch_assoc()) {
    echo "<div class='card'>
            Date: ".$row['date']."<br>
            Time: ".$row['time']."<br>
            Status: ".$row['status']."
          </div>";
}
?>