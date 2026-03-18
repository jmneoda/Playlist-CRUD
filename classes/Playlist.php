<?php
class Playlist {
    private $conn;
    private $table = "songs";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create($title, $artist, $genre) {
        $stmt = $this->conn->prepare("INSERT INTO " . $this->table . " (title, artist, genre) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $artist, $genre);
        return $stmt->execute();
    }

    // READ ALL
    public function read() {
        $result = $this->conn->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $result;
    }

    // READ ONE (For editing)
    public function readOne($id) {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // UPDATE
    public function update($id, $title, $artist, $genre) {
        $stmt = $this->conn->prepare("UPDATE " . $this->table . " SET title=?, artist=?, genre=? WHERE id=?");
        $stmt->bind_param("sssi", $title, $artist, $genre, $id);
        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>