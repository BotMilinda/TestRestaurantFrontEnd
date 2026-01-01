<?php include('partials/menu.php') ?>

<div class="main-content">
  <div class="wrapper">
    <h1>Add Admin</h1>
    <br>
    <br>
    <?php
      if(isset($_SESSION['add']))//checking whether session is set or not
      {
        echo $_SESSION['add'];
        unset($_SESSION['add']);//removing session
      }
    ?>

    <form action="" method="post">

      <table class="tbl-30">
        <tr>
          <td>Full Nmae: </td>
          <td><input type="text" name="full_name" placeholder="Enter Your Name"></td>
        </tr>
        <tr>
          <td>Username: </td>
          <td><input type="text" name="Username" placeholder="Your Username"></td>
        </tr>
        <tr>
          <td>Password: </td>
          <td><input type="password" name="password" placeholder="Your Password"></td>
        </tr>
        <tr>
          <td colspan="2">
            <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
          </td>
        </tr>
      </table>

    </form>
  </div>
</div>


<?php include('partials/footer.php') ?>

<?php
//process the value from form and save it in databasse

if (isset($_POST['submit'])) {
  //get data from form
  $full_name = $_POST['full_name'];
  $username = $_POST['Username'];
  $password = md5($_POST['password']); //password encryption

  //sql
  $sql = "INSERT INTO admin SEt
              full_name='$full_name',
              username='$username',
              password='$password'
            ";
  $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

  if ($res == TRUE) {
    $_SESSION['add'] = "Admin added Succesfully";
    header("location:" . SITEURL . 'admin/admin.php');
  } else {
    $_SESSION['add'] = "Failed TO Add Admin";
    header("location:" . SITEURL . 'admin/add-admin.php');
  }
}
?>