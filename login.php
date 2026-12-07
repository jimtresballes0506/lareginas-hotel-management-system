<?php
session_start();

require_once "db/db.php";
require_once "db/config.php";

if (isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Prepared statement: user input is never concatenated into SQL.
    $stmt = $conn->prepare("SELECT user_id, username, password, role FROM tbl_users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $valid = false;
    if ($user) {
        if (!empty(password_get_info($user['password'])['algo'])) {
            $valid = password_verify($password, $user['password']);
        } elseif (hash_equals($user['password'], $password)) {
            // Legacy plain-text password from an older database: accept once and upgrade it to a hash.
            $valid = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE tbl_users SET password = ? WHERE user_id = ?");
            $upd->bind_param("si", $newHash, $user['user_id']);
            $upd->execute();
            $upd->close();
        }
    }

    if ($valid) {
        session_regenerate_id(true); // prevent session fixation
        $_SESSION["user_id"]  = (int) $user['user_id'];
        $_SESSION["fullname"] = $user['username'];
        $_SESSION["role"]     = $user['role'];
        header("Location: " . ($user['role'] === 'admin' ? "admin.php" : "index.php"));
        exit();
    }

    header("Location: login.php?success=false");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>La' Reginas Place</title>
  <link rel="shortcut icon" href="assets/images/weblogo.jpg">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #e0e0e0;
      margin: 0;
      padding: 0;
    }
    
    .container {
      max-width: 400px;
      margin: 100px auto;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      background-color: #fff;
    }
    
    .logo {
      text-align: center;
      margin-bottom: 20px;
    }
    
    .logo img {
      width: 150px;
      height: 150px;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
      font-size: 14px;
      color: #36C08F;
    }
    
    .form-group input[type="text"],
    .form-group input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 2px solid #36C08F ;
      border-radius: 4px;
      box-sizing: border-box;
      font-size: 14px;
      color: #000;
      background-color: #f1f1f1;
    }
    
    .form-group input[type="submit"] {
      background-color: #36C08F ;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }
    
    .form-group input[type="submit"]:hover {
      background-color: #660000;
    }

    .form-group .show-password {
      margin-top: 10px;
      color: #000;
      cursor: pointer;
      text-align:right;
      font-size: 14px;
    }


    footer {
    margin-top: 50px;
    text-align: center;
    font-size: 14px;
    color: #888;
    }

    footer hr {
    border: none;
    border-top: 1px solid #ccc;
    margin: 10px 0;
    }

    footer p {
    margin: 5px 0;
    }

    footer a {
    color: #333;
    text-decoration: none;
    }

    .form-group .already {
      margin-top: 10px;
      color: #000;
      cursor: pointer;
      text-align:left;
      font-size: 14px;
    }
    h2 {
      text-align: center;
    }

    .message-box {
      padding: 10px;
      margin: 10px;
      border-radius: 5px;
      font-weight: bold;
      text-align: center;
      width: 95%;
    }

    .success {
      background-color: #4CAF50;
      color: white;
    }

    .error {
      background-color: #f44336;
      color: white;
    }
  </style>

  <script>
    function togglePassword() {
      var passwordInput = document.getElementById("password");
      if (passwordInput.type === "password") {
        passwordInput.type = "text";
      } else {
        passwordInput.type = "password";
      }
    }
  </script>

</head>
<body>
  <div class="container">
    <div class="logo">
      <img src="assets/images/lglogo.png" alt="School Logo">
    </div>
    <form action="" method="POST">
    <h2>Login Form</h2>
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" autocomplete="off" placeholder="Enter your username" autofocus required>
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" autocomplete="off" placeholder="Enter your password" required>
        <div class="show-password" onclick="togglePassword()">Show Password</div>
      </div>
      <div class="form-group" style="text-align:right;">
        <input type="submit" name="login" value="Sign-in">
      </div>
      <div class="form-group">
        <label>Don't have an account yet? Sign up <a href = "signup.php"> here!</a></label>
      </div>
    </form>
  </div>

<footer>
  <hr>
  <p>&copy; <span id="currentYear"></span>  La' Reginas Place Management System. All rights reserved.</p>
</footer>

</body>
</html>
<script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8.2.0/dist/promise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.8/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>

    const urlParams = new URLSearchParams(window.location.search);
    const successParam = urlParams.get('success');

    if (successParam === 'true') {
        // Show success message using SweetAlert
        Swal.fire({
            title: 'Success!',
            text: 'Sign up successfully.',
            icon: 'success'
        });

        setTimeout(function () {
            window.location.href = "login.php";
            }, 2000);

    } else if(successParam === 'false'){
        Swal.fire({
            title: 'Error!',
            text: 'Incorrect Password.',
            icon: 'warning'
        });
    }
        // Get the current year
        var currentYear = new Date().getFullYear();
        // Update the content of the element with the current year
        document.getElementById("currentYear").textContent = currentYear;

    </script>