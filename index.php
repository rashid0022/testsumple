<!DOCTYPE html>
<html>
<head>
  <title>Online Book Review System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #f4f4f4;
    }

    .login-box {
      border: 1px solid #add8e6;
      width: 300px;
      background: white;
      text-align: center;
    }

    .header {
      background-color: #5bc0de;
      color: white;
      padding: 10px;
      font-weight: bold;
    }

    .form-content {
      padding: 20px;
      text-align: left;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 8px;
      margin: 5px 0 15px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }

    input[type="submit"] {
      width: 100%;
      padding: 10px;
      background: #5bc0de;
      color: white;
      border: none;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background: #31b0d5;
    }

    .error {
      color: red;
      font-size: 12px;
      text-align: center;
      margin-bottom: 10px;
    }

    .required {
      color: red;
    }
  </style>
</head>

<body>
  <div class="login-box">
    <div class="header">LOGIN</div>
    <div class="form-content">
      <?php
      session_start();
      if (isset($_SESSION['error'])) {
          echo '<p class="error">' . $_SESSION['error'] . '</p>';
          unset($_SESSION['error']);
      }
      ?>
      <form action="includes/login_handler.php" method="POST">
        <label for="username">Username: <span class="required">*</span></label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password: <span class="required">*</span></label>
        <input type="password" id="password" name="password" required autocomplete="new-password">

        <input type="submit" value="Login">
      </form>
    </div>
    <p style="font-size: 10px;">SUZA &copy; 2026</p>
  </div>
</body>
</html>