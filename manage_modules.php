<?php
require_once 'config/db.php';

if (isset($_POST['add_module'])) {
    $stmt = $pdo->prepare("INSERT INTO modules (module_name) VALUES (?)");
    $stmt->execute([$_POST['module_name']]);
    header('Location: manage_modules.php'); exit;
}

if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header('Location: manage_modules.php'); exit;
}

$modules = $pdo->query("SELECT * FROM modules")->fetchAll();


include 'templates/manage_modules.html.php';
?>