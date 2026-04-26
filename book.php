<?php
session_start();
include 'db.php';

$email = $_SESSION['user'];
$user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
$user_id = $user['id'];
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h2>Book Appointment</h2>

    <form method="POST">
        <input type="date" name="date" required>
        <input type="time" name="time" required>
        <button name="book">Book</button>
    </form>
</div>

<?php
if (isset($_POST['book'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];

    $conn->query("INSERT INTO appointments (user_id,date,time)
    VALUES ('$user_id','$date','$time')");

    echo "<p style='color:green;text-align:center;'>Booked!</p>";
}
?>