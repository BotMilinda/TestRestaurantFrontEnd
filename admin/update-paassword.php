<?php include('partials/menu.php'); ?>

<div class="main-content">
  <div class="wrapper">
    <h1>Change Passwerd</h1>
    <br><br>
    <form action="" method="post">

      <?php
      if (isset($_GET['id'])) {
        $id = $_GET['id'];
      }
      ?>

      <table class="tbl-30">
        <tr>
          <td>Current Password: </td>
          <td>
            <input type="password" name="current_password" placeholder="Current Password">
          </td>
        </tr>
        <tr>
          <td>New Password:</td>
          <td>
            <input type="password" name="new_password" placeholder="New Passowrd">
          </td>
        </tr>
        <tr>
          <td>Confirm Passowrd:</td>
          <td>
            <input type="password" name="confirm_password" placeholder="Confirm Password">
          </td>
        </tr>

        <tr>
          <td colspan="3">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="submit" name="submit" value="Change Password" class="btn-secondary">
          </td>
        </tr>
      </table>

    </form>
  </div>
</div>


<?php
if (isset($_POST['submit'])) {
  $id = $_POST['id'];
  $current_password = md5($_POST['current_password']);
  $new_password = md5($_POST['new_password']);
  $confirm_password = md5($_POST['confirm_password']);

  $sql = "SELECT * FROM admin WHERE id='$id' And password='$current_password'";

  $res = mysqli_query($conn, $sql);

  if ($res == true) {
    // cheking data is available or npt
    $count = mysqli_num_rows($res);

    if ($count == 1) {
      //check whether the new password and confirm match
      if ($new_password == $confirm_password) {
        $sql2 = "UPDATE admin SET
            password='$new_password'
            WHERE id=$id
            ";

        $res2 = mysqli_query($conn, $sql2);

        if ($res2 == true) {
          $_SESSION['Change-pwd'] = "<div class='success'>Password Changed</div>";

          // redirect to admin page
          header('location:' . SITEURL . 'admin/admin.php');
        } else {
          $_SESSION['Change-pwd'] = "<div class='error'>Password Dosent Match</div>";

          // redirect to admin page
          header('location:' . SITEURL . 'admin/admin.php');
        }
      } else {
        $_SESSION['pwd-not-found'] = "<div class='error'>Password Dosent Match</div>";

        // redirect to admin page
        header('location:' . SITEURL . 'admin/admin.php');
      }
    } else {
      $_SESSION['user-not-found'] = "<div class='error'>User Not Found.</div>";
      // redirect to admin page
      header('location:' . SITEURL . 'admin/admin.php');
    }
  } else { {
      $_SESSION['user-not-found'] = "<div class='error'>Update Failed</div>";

      // redirect to admin page
      header('location:' . SITEURL . 'admin/admin.php');
    }
  }
}
?>
<?php include('partials/footer.php'); ?>