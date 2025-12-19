<?php
session_start();
require 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// ❌ SQL Injection vulnerability
$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";

$result = $conn->query($query);

if ($result->num_rows > 0) {
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
    exit;
}

echo "Invalid credentials";

