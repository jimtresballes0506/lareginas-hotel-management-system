<?php
require_once "db/db.php";
require_once "db/config.php";

if (isset($_POST['signup'])) {

    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';

    $ok = $username !== ''
        && strlen($username) <= 100
        && strlen($password) >= 8
        && hash_equals($password, $cpassword);

    if ($ok) {
        $check = $conn->prepare("SELECT 1 FROM tbl_users WHERE username = ? LIMIT 1");
        $check->bind_param("s", $username);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$exists) {
            // Store only a salted hash; new accounts are always regular clients.
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'client';
            $ins = $conn->prepare("INSERT INTO tbl_users (username, password, role) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $username, $hash, $role);
            $ins->execute();
            $ins->close();

            header("Location: signup.php?success=true");
            exit();
        }
    }

    header("Location: signup.php?success=false");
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
    <h2>Sign-up Form</h2>
      <div class="form-group">
        <label for="username">Username:</label>
        <input type="text" name="username" autocomplete="off" placeholder="Enter your username" onblur="checkUser()" id = "username"  autofocus required>
      </div>
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" autocomplete="off" minlength="8" placeholder="Enter your password" required>
      </div>
      <div class="form-group">
        <label for="password">Confirm Password:</label>
        <input type="password" id="password" name="cpassword" autocomplete="off" minlength="8" placeholder="Enter your password" required>
      </div>
      <div class="form-group" style="text-align:right;">
        <input type="submit" name="signup" value="Sign-up">
      </div>
      <div class="form-group">
        <label>Already have an account? Sign in <a href = "login.php"> here!</a></label>
      </div>
    </form>
  </div>
  <script src="js/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/promise-polyfill@8.2.0/dist/promise.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.8/dist/umd/popper.min.js"></script>
  <script>

  function checkUser() {
     
  var username = $("#username").val();

      $.ajax({
          type: "GET",
          url: "process/check_user.php", 
          data: { username: username },
          success: function(response) {
              if(response == 1){
                  alert("Username already exist!");
                  $("#username").val("");
              }
          }
      });
  }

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
            title: 'Failed!',
            text: 'Username taken, passwords do not match, or password is shorter than 8 characters.',
            icon: 'warning'
        });
    }

</script>

</body>
</html>
