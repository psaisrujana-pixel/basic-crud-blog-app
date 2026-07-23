<?php
session_start();
include "db.php";

// Check Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Only admin can delete
if ($_SESSION['role'] != "admin") {
    die("Access Denied!");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM posts WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Delete Failed";
}

$stmt->close();
?>