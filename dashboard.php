
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="nav">
    <a href="dashboard.php">Home</a>
    <a href="book.php">Book</a>
    <a href="mybookings.php">My Bookings</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Welcome <?php echo $_SESSION['user']; ?></h2>
</div>