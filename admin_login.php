<?php
session_start();
include 'db.php';
?>
<link rel="stylesheet" href="css/style.css">
<form method="POST">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $res = $conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");

    if ($res->num_rows > 0) {
        $_SESSION['admin'] = $u;
        header("Location: admin_dashboard.php");
    } else {
        echo "Invalid!";
    }
}
?>