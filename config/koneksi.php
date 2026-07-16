<?php

$host = "mysql";
$user = "root";
$pass = "root123";
$db   = "simulasi_phising";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal : " . $conn->connect_error);
}
