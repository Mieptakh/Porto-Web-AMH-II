<?php
// File: init_db.php

try {
    // Pastikan folder database ada
    $dbDir = __DIR__ . '/database';
    if (!is_dir($dbDir)) mkdir($dbDir, 0777, true);

    $dbPath = $dbDir . '/portfolio.db';

    // Buat koneksi SQLite
    $db = new PDO('sqlite:' . $dbPath);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // =========================
    // Tabel projects
    // =========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS projects (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            tags TEXT,
            image TEXT,
            live_demo TEXT,
            source_code TEXT
        );
    ");

    // =========================
    // Tabel messages
    // =========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // =========================
    // Tabel testimonials
    // =========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS testimonials (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            client_name TEXT NOT NULL,
            company TEXT,
            content TEXT NOT NULL,
            rating INTEGER DEFAULT 5
        );
    ");

    // =========================
    // Tabel certificates
    // =========================
    $db->exec("
        CREATE TABLE IF NOT EXISTS certificates (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            issuer TEXT,
            year TEXT,
            image TEXT
        );
    ");

    // =========================
    // Dummy data projects
    // =========================
    $count = $db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    if ($count == 0) {
        $db->exec("
            INSERT INTO projects (title, description, tags, image, live_demo, source_code) VALUES
            ('Sistem Manajemen Inventori', 'Aplikasi web untuk mengelola stok inventori dengan laporan real-time.', 'PHP,Laravel,SQLite,Vue.js', 'project1.jpg', 'https://demo.example.com/inventory', 'https://github.com/username/inventory'),
            ('Aplikasi E-Commerce', 'Platform e-commerce lengkap dengan sistem pembayaran, keranjang belanja, dan admin dashboard.', 'PHP,JavaScript,MySQL,Stripe API', 'project2.jpg', 'https://demo.example.com/ecommerce', 'https://github.com/username/ecommerce'),
            ('Sistem Reservasi Online', 'Aplikasi booking online untuk bisnis hospitality dengan kalender integrasi dan konfirmasi otomatis.', 'React,Node.js,MongoDB,Express', 'project3.jpg', 'https://demo.example.com/reservasi', 'https://github.com/username/reservasi');
        ");
    }

    // =========================
    // Dummy data testimonials
    // =========================
    $count = $db->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
    if ($count == 0) {
        $db->exec("
            INSERT INTO testimonials (client_name, company, content, rating) VALUES
            ('Budi Santoso', 'Perusahaan XYZ', 'Bekerja dengan Miftakhul Huda adalah pengalaman menyenangkan. Dedikasinya sangat mengesankan.', 5),
            ('Sari Wijaya', 'Startup ABC', 'Proyek kami selesai tepat waktu dan melebihi ekspektasi. Sangat komunikatif.', 5),
            ('Anton Pratama', 'Tech Company', 'Keterampilan teknis dan kemampuan problem-solving luar biasa.', 4),
            ('Dewi Kusuma', 'Product Manager', 'Developer yang berbakat, cepat memahami kebutuhan bisnis.', 5);
        ");
    }

    // =========================
    // Dummy data certificates
    // =========================
    $count = $db->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
    if ($count == 0) {
        $db->exec("
            INSERT INTO certificates (title, issuer, year, image) VALUES
            ('Full Stack Developer Certification', 'XYZ Academy', '2023', 'cert1.jpg'),
            ('Laravel Expert', 'ABC Training', '2022', 'cert2.jpg'),
            ('React Advanced', 'Online Course', '2021', 'cert3.jpg');
        ");
    }

    echo "<b>✅ Database & dummy data siap untuk development!</b>";

} catch (PDOException $e) {
    echo "❌ Terjadi kesalahan: " . $e->getMessage();
}
