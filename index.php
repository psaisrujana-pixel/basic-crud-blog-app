<?php
session_start();
include "db.php";

// Check Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Search
$search = "";
$limit = 5;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$start = ($page - 1) * $limit;

// Search Query
if (isset($_GET['search']) && trim($_GET['search']) != "") {

    $search = trim($_GET['search']);

    $searchValue = "%" . $search . "%";

    // Fetch Search Results
    $stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? ORDER BY id DESC LIMIT ?,?");
    $stmt->bind_param("sii", $searchValue, $start, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    // Count Search Results
    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM posts WHERE title LIKE ?");
    $countStmt->bind_param("s", $searchValue);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $totalPosts = mysqli_fetch_assoc($countResult)['total'];

} else {

    // Fetch Posts
    $sql = "SELECT * FROM posts ORDER BY id DESC LIMIT $start,$limit";
    $result = mysqli_query($conn, $sql);

    // Count Posts
    $count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM posts");
    $totalPosts = mysqli_fetch_assoc($count)['total'];
}

$totalPages = ceil($totalPosts / $limit);
?>

<!DOCTYPE html>
<html>
<head>

<title>Secure CRUD Blog</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
    margin:40px;
}

.container{
    width:90%;
    margin:auto;
}

h2{
    color:#333;
}

a{
    text-decoration:none;
    color:blue;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#007bff;
    color:white;
}

th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:left;
}

input[type=text]{
    padding:8px;
    width:250px;
}

button{
    padding:8px 15px;
    cursor:pointer;
}

.pagination{
    margin-top:20px;
}

.pagination a{
    padding:8px 12px;
    border:1px solid #333;
    margin:3px;
}

.active{
    background:#007bff;
    color:white;
}

</style>

</head>

<body>

<div class="container">

<h2>Welcome <?php echo htmlspecialchars($_SESSION['user']); ?></h2>

<a href="create.php">Add Post</a> |

<a href="logout.php">Logout</a>

<hr>

<form method="GET">

<input
type="text"
name="search"
placeholder="Search by Title"
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">Search</button>

<a href="index.php">Clear</a>

</form>

<hr>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Created At</th>
<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['content']); ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<?php

if(isset($_SESSION['role']) && $_SESSION['role']=="admin"){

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

}
else{

?>

<tr>

<td colspan="5" align="center">

No Posts Found

</td>

</tr>

<?php
}

?>

</table>

<div class="pagination">

<?php

if($page>1){

?>

<a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">

Previous

</a>

<?php
}

for($i=1;$i<=$totalPages;$i++){

?>

<a
class="<?php if($i==$page) echo 'active'; ?>"
href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>">

<?php echo $i; ?>

</a>

<?php
}

if($page<$totalPages){

?>

<a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">

Next

</a>

<?php
}

?>

</div>

</div>

</body>
</html>