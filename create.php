<?php
include "db.php";

if(isset($_POST['save'])){

    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content)
            VALUES('$title','$content')";

    mysqli_query($conn,$sql);

    header("Location: index.php");
}
?>

<form method="POST">

    Title:
    <input type="text" name="title" required><br><br>

    Content:
    <textarea name="content" required></textarea><br><br>

    <button type="submit" name="save">
        Add Post
    </button>

</form>