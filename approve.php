<?php
include 'db.php';
$id = $_GET['id'];

$conn->query("UPDATE appointments SET status='Approved' WHERE id='$id'");
header("Location: admin_dashboard.php");
?>