<?php
include "db.php";

if(isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = "user";

    // Server-side Validation
    if(empty($username) || empty($password)){
        die("All fields are required.");
    }

    // Check if username already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        echo "Username already exists!";
    } else {

        // Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert User
        $stmt = $conn->prepare("INSERT INTO users(username, password, role) VALUES(?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashedPassword, $role);

        if($stmt->execute()){
            echo "Registration Successful";
        } else {
            echo "Registration Failed";
        }

        $stmt->close();
    }

    $check->close();
}
?>

<form method="POST">

Username:
<input type="text" name="username" required minlength="4"><br><br>

Password:
<input type="password" name="password" required minlength="6"><br><br>

<button type="submit" name="register">Register</button>

</form>