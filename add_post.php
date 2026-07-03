<?php
require_once 'config/db.php';

$users = $pdo->query("SELECT id, username FROM users")->fetchAll();
$modules = $pdo->query("SELECT id, module_name FROM modules")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_POST['user_id'];
    $module_id = $_POST['module_id'];
    $image_path = null;

    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        $image_path = $target_dir . time() . '_' . basename($_FILES['screenshot']['name']);
        move_uploaded_file($_FILES['screenshot']['tmp_name'], $image_path);
    }

    $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id, module_id, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $content, $user_id, $module_id, $image_path]);

    header('Location: index.php');
    exit;
}


include 'templates/add_post.html.php';
?>