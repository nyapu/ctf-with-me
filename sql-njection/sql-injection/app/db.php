<?php
$conn = new mysqli("mysql", "root", "root", "ctf");

if ($conn->connect_error) {
    die("DB Connection Failed");
}

