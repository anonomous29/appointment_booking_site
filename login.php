<?php
session_start();
include 'db.php';
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h2>User Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button name="login">Login</button>
    </form>

    <a href="register.php">Create Account</a>
</div>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

    if ($result->num_rows > 0) {
        $_SESSION['user'] = $email;
        header("Location: dashboard.php");
    } else {
        echo "<p style='color:red;text-align:center;'>Invalid login!</p>";
    }
}
?>