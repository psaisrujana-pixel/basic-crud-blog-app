<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Fetch all posts
$sql = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error fetching posts: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home Page</title>
</head>
<body>

<h2>Welcome <?php echo htmlspecialchars($_SESSION['user']); ?></h2>

<a href="create.php">Add Post</a> |
<a href="logout.php">Logout</a>

<hr>

<table border="1" cellpadding="10" cellspacing="0">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Created At</th>
    <th>Actions</th>
</tr>

<?php
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo htmlspecialchars($row['title']); ?></td>

    <td><?php echo htmlspecialchars($row['content']); ?></td>

    <td><?php echo $row['created_at']; ?></td>

    <td>

        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

        <?php
        // Only admin can delete posts
        if (isset($_SESSION['role']) && $_SESSION['role'] == "admin") {
        ?>
            |
            <a href="delete.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Are you sure you want to delete this post?');">
                Delete
            </a>
        <?php
        }
        ?>

    </td>

</tr>

<?php
    }

} else {
?>

<tr>
    <td colspan="5">No Posts Available</td>
</tr>

<?php
}
?>

</table>

</body>
</html>