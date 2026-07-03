<?php
require_once 'config/db.php';

if (isset($_POST['add_user'])) {
    $stmt = $pdo->prepare("INSERT INTO users (username, email) VALUES (?, ?)");
    $stmt->execute([$_POST['username'], $_POST['email']]);
    header('Location: manage_users.php'); exit;
}

if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header('Location: manage_users.php'); exit;
}

$users = $pdo->query("SELECT * FROM users")->fetchAll();


include 'templates/manage_users.html.php';
?>