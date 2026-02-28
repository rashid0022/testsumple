<!DOCTYPE html>
<html lang="sw">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/add.css">
    <title>Admin Dashboard</title>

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
                <div class="content">
                    <strong>ADD USER</strong>
                    <div class="form-container">
                        <div class="form-title">Create New User</div>
                        <form action="user_handler.php" method="POST">
                            <div class="form-group">
                                <label>Username: <span class="required">*</span></label>
                                <input type="text" name="username" required minlength="3" maxlength="50" placeholder="Enter username">
                            </div>
                            <div class="form-group">
                                <label>Full Name: <span class="required">*</span></label>
                                <input type="text" name="fullname" required minlength="2" maxlength="100" placeholder="Enter full name">
                            </div>
                            <div class="form-group">
                                <label>Password: <span class="required">*</span></label>
                                <input type="password" name="password" required minlength="6" maxlength="100" placeholder="Enter password (min 6 characters)">
                            </div>
                            <div class="form-group">
                                <label>Role: <span class="required">*</span></label>
                                <select name="role" required>
                                    <option value="">--Select Role--</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Reader">Reader</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-submit">Submit</button>
                        </form>
                        <script>
                            document.getElementById('userForm').addEventListener('submit', function(e) {
                                const rules = {
                                    username: {
                                        min: 3,
                                        msg: 'Username must be at least 3 characters'
                                    },
                                    fullname: {
                                        min: 2,
                                        msg: 'Full name must be at least 2 characters'
                                    },
                                    password: {
                                        min: 6,
                                        msg: 'Password must be at least 6 characters'
                                    },
                                    role: {
                                        min: 1,
                                        msg: 'Please select a role'
                                    }
                                };

                                for (let id in rules) {
                                    const el = document.getElementById(id);
                                    const val = el.value.trim();
                                    const rule = rules[id];

                                    if (val.length < rule.min) {
                                        alert(rule.msg);
                                        el.focus();
                                        e.preventDefault();
                                        return;
                                    }
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">SUZA @COPYRIGHT 2026</div>
    </div>

</body>

</html>