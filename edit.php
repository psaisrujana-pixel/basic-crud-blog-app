<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get Post ID
$id = $_GET['id'];

// Fetch existing post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

// Update Post
if (isset($_POST['update'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        echo "All fields are required.";
    } else {

        $update = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $update->bind_param("ssi", $title, $content, $id);

        if ($update->execute()) {
            header("Location: index.php");
            exit();
        } else {
            echo "Update Failed";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">

Title:<br>
<input type="text" name="title"
value="<?php echo htmlspecialchars($post['title']); ?>"
required><br><br>

Content:<br>
<textarea name="content" rows="5" cols="40" required><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>

<button type="submit" name="update">Update Post</button>

</form>

<br>

<a href="index.php">Back</a>

</body>
</html>