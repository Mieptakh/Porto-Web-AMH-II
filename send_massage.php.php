<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new PDO('sqlite:database/portfolio.db');

    $stmt = $db->prepare("INSERT INTO messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
    $stmt->execute([
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':subject' => $_POST['subject'],
        ':message' => $_POST['message']
    ]);

    // Redirect kembali ke halaman utama dengan pesan sukses
    header("Location: index.php?success=1");
    exit;
}
?>
