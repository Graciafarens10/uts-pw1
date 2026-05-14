<?php
try {
    $conn = new PDO("sqlite:jamuku.db");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    session_start();
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>