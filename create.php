<?php
require_once 'config/database.php';
require_once 'classes/Playlist.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->connect();
    $playlist = new Playlist($db);

    if ($playlist->create($_POST['title'], $_POST['artist'], $_POST['genre'])) {
        header("Location: index.php");
        exit(); // It's a good practice to exit after a header redirect
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Song</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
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
            color: #333; 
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
            box-sizing: border-box; /* Ensures padding doesn't affect width */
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
        .btn-save { 
            background-color: #28a745; 
            color: white; 
            flex-grow: 1;
            margin-right: 10px;
        }
        .btn-save:hover { background-color: #218838; }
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
        <h2>Add New Song</h2>
        <form method="POST">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" placeholder="e.g. Bohemian Rhapsody" required>
            
            <label for="artist">Artist:</label>
            <input type="text" id="artist" name="artist" placeholder="e.g. Queen" required>
            
            <label for="genre">Genre:</label>
            <input type="text" id="genre" name="genre" placeholder="e.g. Rock" required>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-save">Save Song</button>
                <a href="index.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
    </div>

</body>
</html>