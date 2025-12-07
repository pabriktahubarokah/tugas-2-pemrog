<?php
// db.php - update these if your XAMPP/MySQL uses different credentials
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'whiteglow_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    // If database doesn't exist, show friendly installer link
    die("<p>Gagal terhubung ke database MySQL: " . $mysqli->connect_error . 
        ".<br>Lihat file <strong>create_tables.sql</strong> untuk membuat database dan tabel, atau jalankan installer di phpMyAdmin.</p>");
}
$mysqli->set_charset('utf8mb4');
?>
