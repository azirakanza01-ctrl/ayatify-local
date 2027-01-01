<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "ayatify";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {die("Koneksi database gagal.");} ?>