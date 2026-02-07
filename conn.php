<?php

$hostname = "localhost";
$username = "root";
$password = "";
$db = "belajar_crud_php";

$conn = mysqli_connect($hostname, $username, $password, $db);

if (!$conn)
{
    die("koneksi gagal:" . mysqli_connect_eror());
}