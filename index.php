<?php
require_once 'config/db.php';

$stmt = $pdo->query('
    SELECT posts.*, users.username, modules.module_name 
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    JOIN modules ON posts.module_id = modules.id
    ORDER BY posts.created_at DESC
');
$posts = $stmt->fetchAll();


include 'templates/index.html.php';
?>