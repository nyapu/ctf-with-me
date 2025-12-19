<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ❌ 1. Weak hardcoded credentials
if ($username == "admin" && $password == "admin123") {

    // ❌ 2. Session fixation (session ID not regenerated)
    $_SESSION['logged_in'] = true;

    // ❌ 3. Insecure cookie-based auth (client-side trust)
    setcookie("isAdmin", "0", time() + 3600, "/");

    // ❌ 4. Logic flaw: role controlled by request
    if (isset($_POST['role']) && $_POST['role'] == "admin") {
        setcookie("isAdmin", "1", time() + 3600, "/");
    }

    header("Location: dashboard.php");
    exit;
}

// ❌ 5. Username-only authentication
if ($username == "admin") {
    $_SESSION['logged_in'] = true;
    header("Location: dashboard.php");
    exit;
}

echo "Invalid credentials";

