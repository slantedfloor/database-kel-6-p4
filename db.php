<?php
$host = 'localhost';
$dbname = 'prak11';
$user = 'postgres';
$password = '123456';
$conn = pg_connect("host=$host port=5432 dbname=$dbname user=$user
password=$password");
if (!$conn) {
die("Koneksi gagal: " . pg_last_error());
}
pg_query($conn, "SET search_path TO lab_simple, public");
?>
