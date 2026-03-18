<?php
require_once 'config/database.php';
require_once 'classes/Playlist.php';

$database = new Database();
$db = $database->connect();
$playlist = new Playlist($db);

// Safety check: redirect to index if no ID is provided in the URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

// Get existing data
$id = $_GET['id'];
$song = $playlist->readOne($id);

// Safety check: if the song was deleted or doesn't exist
if (!$song) {
    die("Song not found.");
}

// Handle update submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($playlist->update($id, $_POST['title'], $_POST['artist'], $_POST['genre'])) {
        header("Location: index.php");
        exit(); // Always exit after a redirect
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Song</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f7f6; 
            display: flex; 
            justify-content: center; 
            padding-top: 50px; 
        }
        .form-container { 
            background-color: #ffffff; 
            padding: 30px; 
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
        }
        h2 { 
            text-align: center; 
            color: #2c3e50; 
            margin-top: 0;
            margin-bottom: 20px;
        }
        label { 
            font-weight: bold; 
            color: #555; 
        }
        input[type="text"] { 
            width: 100%; 
            padding: 10px; 
            margin: 8px 0 20px 0; 
            border: 1px solid #ccc; 
            border-radius: 4px; 
            box-sizing: border-box; 
            font-size: 16px;
        }
        input[type="text"]:focus {
            border-color: #007bff;
            outline: none;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }
        .btn { 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 4px; 
            border: none; 
            cursor: pointer; 
            font-size: 16px;
            text-align: center;
        }
        .btn-update { 
            background-color: #007bff; /* Changed to Blue to match the Edit button on index.php */
            color: white; 
            flex-grow: 1;
            margin-right: 10px;
        }
        .btn-update:hover { background-color: #0069d9; }
        .btn-cancel { 
            background-color: #6c757d; 
            color: white; 
            width: 80px;
        }
        .btn-cancel:hover { background-color: #5a6268; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Edit Song</h2>
        <form method="POST">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($song['title']) ?>" required>
            
            <label for="artist">Artist:</label>
            <input type="text" id="artist" name="artist" value="<?= htmlspecialchars($song['artist']) ?>" required>
            
            <label for="genre">Genre:</label>
            <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($song['genre']) ?>" required>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-update">Update Song</button>
                <a href="index.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>