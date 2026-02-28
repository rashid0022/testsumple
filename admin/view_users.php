<?php
session_start();
include '../dbconfig.php';


if (isset($_GET['del_id'])) {
    $del_id = $_GET['del_id'];
    
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$del_id]);
    
    
    header("Location: view_users.php");
    exit();
}


$sql = "SELECT user_id, username, full_name, user_role FROM users";
$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="sw">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>View Users</title>
    <style>
        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .user-table th,
        .user-table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        .user-table th {
            background-color: #5bc0de;
            color: white;
            font-weight: bold;
        }
        
        .user-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .user-table tr:hover {
            background-color: #f5f5f5;
        }
        
        .delete-link {
            color: #dc3545;
            text-decoration: none;
            font-weight: bold;
        }
        
        .delete-link:hover {
            text-decoration: underline;
        }
        
        .view-title {
            font-size: 18px;
            font-weight: bold;
            display: block;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="main-wrapper">
        <div class="header">ONLINE BOOK REVIEW SYSTEM</div>

        <div class="body-section">
            <div class="sidebar">
                <h3><a href="dashboard.php">MENU</a></h3>
                <a href="add_user.php">Add User</a>
                <a href="view_users.php">View Users</a>
                <a href="view_reviews.php">View Reviews</a>
                <a href="../logout.php">Logout</a>
            </div>

            <div class="main-content">
                <span class="view-title">VIEW USERS</span>
                
                <?php
                if ($result->rowCount() > 0) {
                ?>
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                            $user_id = htmlspecialchars($row['user_id']);
                            $username = htmlspecialchars($row['username']);
                            $full_name = htmlspecialchars($row['full_name']);
                            $user_role = htmlspecialchars($row['user_role']);
                            
                            echo "<tr>
                                <td>{$username}</td>
                                <td>{$full_name}</td>
                                <td>{$user_role}</td>
                                <td><a class='delete-link' href='delete_user.php?del_id={$user_id}' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a></td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <?php
                } else {
                    echo "<p>No users found in the database.</p>";
                }
                ?>
            </div>
        </div>

        <div class="footer">SUZA @COPYRIGHT 2026</div>
    </div>

</body>

</html>
