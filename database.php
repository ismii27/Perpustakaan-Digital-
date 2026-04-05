<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'perpustakaan';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function query($sql) {
    global $conn;
    return mysqli_query($conn, $sql);
}

function fetchAll($result) {
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function fetchAssoc($result) {
    return mysqli_fetch_assoc($result);
}

function numRows($result) {
    return mysqli_num_rows($result);
}

function escapeString($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}
?>