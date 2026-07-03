<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Question</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Navigation:</strong> 
        <a href="index.php">Home</a> | 
        <a href="manage_users.php">Manage Users</a> | 
        <a href="manage_modules.php">Manage Modules</a> |
        <a href="admin.php">Admin Area</a>
    </nav>

    <div class="container">
        <h1>Edit Question</h1>
        <form action="edit_post.php?id=<?= $post['id'] ?>" method="POST">
            <label>Question Title:</label>
            <input type="text" name="title" value="<?= sanitize($post['title']) ?>" required>

            <label>Change Module:</label>
            <select name="module_id" required>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= $mod['id'] ?>" <?= $mod['id'] == $post['module_id'] ? 'selected' : '' ?>>
                        <?= sanitize($mod['module_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Change Author:</label>
            <select name="user_id" required>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= $u['id'] == $post['user_id'] ? 'selected' : '' ?>>
                        <?= sanitize($u['username']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Details:</label>
            <textarea name="content" required><?= sanitize($post['content']) ?></textarea>

            <div style="margin-top: 10px;">
                <button type="submit" class="btn btn-primary">Save Changes</button> 
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>