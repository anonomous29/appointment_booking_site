<?php include 'db.php'; ?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="register">Register</button>
    </form>

    <a href="login.php">Already have account?</a>
</div>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn->query("INSERT INTO users (name,email,password)
    VALUES ('$name','$email','$password')");

    echo "<p style='color:green;text-align:center;'>Registered!</p>";
}
?>