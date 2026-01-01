<?php include('../config/constants.php'); ?>

<html>

<head>
  <title>Login - Food Order Sys</title>
  <link rel="stylesheet" href="../css/admin.css">
</head>

<body>
  <div class="login">
    <h1 class="text-center">Login</h1><br>

    <?php
    if (isset($_SESSION['login'])) {
      echo $_SESSION['login'];
      unset($_SESSION['login']);
    }
   
    if (isset($_SESSION['login-error'])) {
      echo $_SESSION['login-error'];
      unset($_SESSION['login-error']);
    }
    ?>

    <!-- Login Form -->
    <form action="" method="post" class="text-center">
      username: <br>
      <input type="text" name="username" placeholder="Enter Username"><br><br>
      password: <br>
      <input type="password" name="password" placeholder="Enter Password"><br><br><br>

      <input type="submit" name="submit" value="login" class="btn-primary"><br>
    </form>
    <!-- Login Form -->

  </div>
</body>

</html>


<?php
//  check whether sybmit button is clicked
if (isset($_POST['submit'])) {
  // process for login
  // get the data from login form
  $username = $_POST['username'];
  $password = md5($_POST['password']);

  // SQL to check whter the user with username exists
  $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

  // Execute Query
  $res = mysqli_query($conn, $sql);

  // Count rows to check data availabilty
  $count = mysqli_num_rows($res);

  if ($count == 1) {
    $_SESSION['login'] = "<div class='success'>Login Successful</div>";
    $_SESSION['user'] = $username;
    header('location:' . SITEURL . 'admin/');
  } else {
    $_SESSION['login'] = "<div class='error'>Username or Password Incorrect</div>";
    header('location:' . SITEURL . 'admin/login.php');
  }
}

?>