<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

include "db.php";

$result = mysqli_query($conn,"SELECT * FROM posts");
?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="create.php">Add Post</a> |
<a href="logout.php">Logout</a>

<hr>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">
        Edit
    </a>

    |

    <a href="delete.php?id=<?php echo $row['id']; ?>">
        Delete
    </a>
</td>

</tr>

<?php } ?>

</table>