<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Stack Overflow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Navigation:</strong> 
        <a href="index.php">Home</a> | 
        <a href="manage_users.php">Manage Users</a> | 
        <a href="manage_modules.php">Manage Modules</a>
    </nav>

    <div class="container">
        <h1>Student Coursework Help Forum</h1>
        <p><a href="add_post.php" class="btn btn-success">Ask a New Question</a></p>
        <hr>

        <?php if (empty($posts)): ?>
            <p>No questions have been posted yet.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="post-card">
                    <h2><?= htmlspecialchars($post['title']) ?></h2>
                    <div class="post-meta">
                        <strong>Module:</strong> <?= htmlspecialchars($post['module_name']) ?> | 
                        <strong>Posted By:</strong> <?= htmlspecialchars($post['username']) ?>
                    </div>
                    <p class="post-content"><?= nl2br(htmlspecialchars($post['content'])) ?></p>

                    <?php if (!empty($post['image_path'])): ?>
                        <img src="<?= htmlspecialchars($post['image_path']) ?>" alt="Screenshot illustration of student code error" class="post-image">
                    <?php endif; ?>

                    <div class="action-links">
                        <a href="edit_post.php?id=<?= $post['id'] ?>" class="edit">Edit</a> 
                        <a href="delete_post.php?id=<?= $post['id'] ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>