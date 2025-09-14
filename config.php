<?php
// config.php

// Mulai session jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Path database
$dbDir = __DIR__ . '/database';
$dbPath = $dbDir . '/portfolio.db';

// Buat folder database jika belum ada
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0777, true);
}

// Koneksi ke SQLite
try {
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
