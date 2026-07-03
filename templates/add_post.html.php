<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ask a Question</title>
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
        <h1>Ask a New Question</h1>
        <form action="add_post.php" method="POST" enctype="multipart/form-data">
            <label>Question Title:</label>
            <input type="text" name="title" placeholder="What is your question about?" required>
            
            <label>Select Module:</label>
            <select name="module_id" required>
                <option value="">-- Choose Module --</option>
                <?php foreach ($modules as $mod): ?>
                    <option value="<?= $mod['id'] ?>"><?= htmlspecialchars($mod['module_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Select User (Author):</label>
            <select name="user_id" required>
                <option value="">-- Choose User --</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['username']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Explain your problem:</label>
            <textarea name="content" placeholder="Provide details about your query..." required></textarea>

            <label>Attach Screenshot (Optional):</label>
            <input type="file" name="screenshot" accept="image/*">

            <div style="margin-top: 10px;">
                <button type="submit" class="btn btn-success">Publish Question</button> 
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>