<?php
session_start();

if (!isset($_SESSION['admin'])) {
    die("Access Denied");
}

echo "<h1>Welcome Admin</h1>";
echo "<pre>";
readfile("flag.txt");
echo "</pre>";

