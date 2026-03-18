<?php
require_once 'config/database.php';
require_once 'classes/Playlist.php';

$database = new Database();
$db = $database->connect();
$playlist = new Playlist($db);

// Handle Delete
if (isset($_GET['delete'])) {
    $playlist->delete($_GET['delete']);
    header("Location: index.php");
    exit(); // Always exit after a redirect!
}

$songs = $playlist->read();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Playlist</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f7f6; 
            color: #333; 
            margin: 0; 
            padding: 40px 20px; 
            display: flex; 
            justify-content: center; 
        }
        .container { 
            background-color: #ffffff; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 900px; 
        }
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        h2 { margin: 0; color: #2c3e50; }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        th, td { 
            padding: 12px 15px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        th { 
            background-color: #f8f9fa; 
            color: #495057; 
            font-weight: 600; 
            text-transform: uppercase;
            font-size: 14px;
        }
        tr:hover { background-color: #f1f3f5; }
        .btn { 
            padding: 8px 12px; 
            text-decoration: none; 
            color: white; 
            border-radius: 4px; 
            font-size: 14px;
            display: inline-block;
            transition: background-color 0.2s;
        }
        .btn-add { 
            background-color: #28a745; 
            font-weight: bold;
            padding: 10px 15px;
        }
        .btn-add:hover { background-color: #218838; }
        .btn-edit { background-color: #007bff; margin-right: 5px; }
        .btn-edit:hover { background-color: #0069d9; }
        .btn-delete { background-color: #dc3545; }
        .btn-delete:hover { background-color: #c82333; }
        .genre-pill {
            background: #e9ecef; 
            padding: 4px 8px; 
            border-radius: 12px; 
            font-size: 12px;
            color: #495057;
        }
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #6c757d;
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-container">
            <h2>My Playlist Manager</h2>
            <a href="create.php" class="btn btn-add">+ Add New Song</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Artist</th>
                    <th>Genre</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($songs->num_rows > 0): ?>
                    <?php while ($row = $songs->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                        <td><?= htmlspecialchars($row['artist']) ?></td>
                        <td><span class="genre-pill"><?= htmlspecialchars($row['genre']) ?></span></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this song?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-state">Your playlist is currently empty. Click "+ Add New Song" to get started!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>