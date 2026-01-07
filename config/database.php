<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "arima_app";

$db = mysqli_connect($host, $user, $pass, $dbname);

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
