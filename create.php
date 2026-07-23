<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Server-side Validation
    if (empty($title) || empty($content)) {
        echo "All fields are required.";
    } else {

        // Prepared Statement
        $stmt = $conn->prepare("INSERT INTO posts(title, content) VALUES(?, ?)");
        $stmt->bind_param("ss", $title, $content);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>

<h2>Create New Post</h2>

<form method="POST">

    Title:<br>
    <input type="text" name="title" required minlength="3"><br><br>

    Content:<br>
    <textarea name="content" rows="5" cols="40" required></textarea><br><br>

    <button type="submit" name="submit">Create Post</button>

</form>

<br>

<a href="index.php">Back to Home</a>

</body>
</html>