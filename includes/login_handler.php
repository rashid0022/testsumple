<?php
session_start();
require_once '../dbconfig.php'; // inatumia $pdo

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // PDO prepare
    $stmt = $pdo->prepare("SELECT user_id, username, password, user_role FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Angalia password (plaintext kwa sasa)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['user_role'];

            $role = strtoupper($user['user_role']);
            if ($role === 'ADMIN') {
                header("Location: ../admin/dashboard.php");
            } elseif ($role === 'READER') {
                header("Location: ../reader/dashboard.php");
            }
            exit();
        }
    }

    // Login imeshindwa
    $_SESSION['error'] = "Username au password sio sahihi";
    header("Location: index.php");
    exit();
}