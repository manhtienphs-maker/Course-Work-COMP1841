<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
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
        <h1>Manage Forum Users</h1>
        <form action="manage_users.php" method="POST">
            <label>Username:</label>
            <input type="text" name="username" placeholder="e.g., JohnDoe" required>
            
            <label>Email Address:</label>
            <input type="email" name="email" placeholder="e.g., jd1234@gre.ac.uk" required>
            
            <button type="submit" name="add_user" class="btn btn-primary">Add New User</button>
        </form>

        <h2 style="margin-top: 30px;">Registered Users</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td class="action-links">
                            <a href="manage_users.php?delete_id=<?= $u['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>