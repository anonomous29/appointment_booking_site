<?php
include 'db.php';
$id = $_GET['id'];

$conn->query("UPDATE appointments SET status='Cancelled' WHERE id='$id'");
header("Location: admin_dashboard.php");
?>