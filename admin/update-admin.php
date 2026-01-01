<?php include('partials/menu.php')  ?>


<div class="main-content">
  <div class="wrapper">

    <br><br>

    <?php
    // get the id of selected admin
    $id = $_GET['id'];

    // Crate sql query to get the details
    $sql = "SELECT * FROM admin WHERE id=$id";

    // execute
    $res = mysqli_query($conn, $sql);

    //chech exequtuion
    if ($res == true) {
      // check data availability
      $count = mysqli_num_rows($res);

      //
      if ($count == 1) {
        //get data
        $row = mysqli_fetch_assoc($res);
        $full_name = $row['full_name'];
        $username = $row['username'];
      } else {
        header('location:' . SITEURL . 'admin/admin.php');
      }
    }
    ?>

    <form action="" method="post">

      <table class="tbl-30">
        <tr>
          <td>Full Name:</td>
          <td>
            <input type="text" name="full_name" value="<?php echo $full_name; ?>">
          </td>
        </tr>

        <tr>
          <td>Username:</td>
          <td>
            <input type="text" name="username" value="<?php echo $username; ?>">
          </td>
        </tr>

        <tr>
          <td colspan="3">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="submit" name="submit" value="update admin" class="btn-secondary">
          </td>
        </tr>

      </table>

    </form>

  </div>
</div>

<?php
if (isset($_POST['submit'])) {
  $id = $_POST['id'];
  $full_name = $_POST['full_name'];
  $username = $_POST['username'];

  $sql = "UPDATE admin SET
        full_name='$full_name',
        username='$username'
        WHERE id='$id'
        ";

  $res = mysqli_query($conn, $sql);

  if ($res == true) {
    $_SESSION['update'] = "<div class='success'>Admin Updated</div>";

    // redirect to admin page
    header('location:' .SITEURL. 'admin/admin.php');
  } else { {
      $_SESSION['update'] = "<div class='error'>Update Failed</div>";

      // redirect to admin page
      header('location:' .SITEURL. 'admin/admin.php');
    }
  }
}
?>

<?php include('partials/footer.php')  ?>