<?php
require_once 'config/db.php';
require_once 'functions/library.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die('Question not found');
}

$modules = $pdo->query("SELECT * FROM modules")->fetchAll();
$users = $pdo->query("SELECT * FROM users")->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $module_id = $_POST['module_id'];
    $user_id = $_POST['user_id'];

    $update_stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, module_id = ?, user_id = ? WHERE id = ?");
    $update_stmt->execute([$title, $content, $module_id, $user_id, $id]);

    header('Location: index.php');
    exit;
}

include 'templates/edit_post.html.php';
?>