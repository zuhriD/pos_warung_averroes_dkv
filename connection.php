<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database = "pos_warung_averroes_dkv";

$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    echo 'koneksi gagal';
}
