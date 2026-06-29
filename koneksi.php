<?php

$host     = "localhost";
$username = "root";
$password = "";
$database = "travio_db";

$conn = mysqli_connect($host, $username, $password, $database) OR die("Koneksi gagal");

mysqli_select_db($conn, $database) OR die("Database tidak bisa dibuka");

?>