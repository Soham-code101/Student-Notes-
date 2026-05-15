<?php
session_start();
require_once 'db.php';

// Check login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])) {
    $note_id = $_GET['id'];

    // Get note info
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ?");
    $stmt->execute([$note_id]);
    $note = $stmt->fetch();

    // Check ownership
    if($note && $note['user_id'] == $_SESSION['user_id']) {
        
        // Delete file
        $file_path = "uploads/" . $note['filename'];
        if(file_exists($file_path)) {
            unlink($file_path);
        }

        // Delete DB record
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt->execute([$note_id]);
    }
}

header("Location: index.php");
exit();
?>