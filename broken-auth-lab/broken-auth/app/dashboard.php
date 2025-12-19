<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    die("Access Denied");
}

// ❌ Client-side trust
if (!isset($_COOKIE['isAdmin']) || $_COOKIE['isAdmin'] !== "1") {
    die("Admins only!");
}

echo "<h1>Welcome Admin</h1>";
echo "<pre>";
readfile("flag.txt");
echo "</pre>";

