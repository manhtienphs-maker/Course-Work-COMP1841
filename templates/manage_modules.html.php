<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Modules</title>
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
        <h1>Manage Course Modules</h1>
        <form action="manage_modules.php" method="POST">
            <label>New Module Name:</label>
            <input type="text" name="module_name" placeholder="e.g., COMP1841 - Web Programming 1" required>
            <button type="submit" name="add_module" class="btn btn-primary">Add Module</button>
        </form>

        <h2 style="margin-top: 30px;">Current Modules</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Module Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modules as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['module_name']) ?></td>
                        <td class="action-links">
                            <a href="manage_modules.php?delete_id=<?= $m['id'] ?>" class="delete" onclick="return confirm('Delete this module?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>