<?php
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $note_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Get note info
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$note_id, $user_id]);
    $note = $stmt->fetch();

    if($note){

        // Delete file from uploads folder
        $file_path = "uploads/" . $note['filename'];
        if(file_exists($file_path)){
            unlink($file_path);
        }

        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt->execute([$note_id]);
    }
}

header("Location: index.php");
exit();