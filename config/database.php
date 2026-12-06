<?php

// Konfigurasi database
$host = "localhost";
$dbname = "meloire_mvvm_db";
$username = "root";
$password = "";

// Membuat koneksi menggunakan PDO
try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Mengaktifkan error handling PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Mengatur hasil query agar berbentuk associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("Koneksi database gagal: " . $e->getMessage());

}

?>
