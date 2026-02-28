<?php
require_once '../dbconfig.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = $_POST['password']; 
    $role = $_POST['role'];

    
    $sql = "INSERT INTO users (username, full_name, password, user_role) VALUES (?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $fullname, $password, $role]);

    if ($stmt->rowCount() > 0) {
        
        header("Location: view_users.php");
        exit();
    } else {
        header("Location: add_user.php?error=Unable to add user");
    }
}
?>