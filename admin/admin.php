<?php include('partials/menu.php'); ?>

<!-- Main Content Section Start -->
<div class="main-content">
  <div class="wrapper">

    <h1>Admin</h1>
    <br>

    <a href="./add-admin.php" class="btn-primary">Add Admin</a>
    <br>
    <br>

    <?php
    if (isset($_SESSION['add'])) {
      echo $_SESSION['add'];
      unset($_SESSION['add']); //removing session
    }

    if (isset($_SESSION['delete'])) {
      echo $_SESSION['delete'];
      unset($_SESSION['delete']);
    }

    if (isset($_SESSION['update'])) {
      echo $_SESSION['update'];
      unset($_SESSION['update']);
    }

    if (isset($_SESSION['user-not-found'])) {
      echo $_SESSION['user-not-found'];
      unset($_SESSION['user-not-found']);
    }


    if (isset($_SESSION['pwd-not-found'])) {
      echo $_SESSION['pwd-not-found'];
      unset($_SESSION['pwd-not-found']);
    }

    if (isset($_SESSION['Change-pwd'])) {
      echo $_SESSION['Change-pwd'];
      unset($_SESSION['Change-pwd']);
    }

    ?>



    <br><br><br>

    <table class="tbl-full">
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Actions</th>
      </tr>

      <?php
      //get data from admin table
      $sql = "Select * From admin";
      // count rows to check whether we have data
      $res = mysqli_query($conn, $sql); //function to get all the rows from database

      if ($res == TRUE) //chch the num of rows
      {
        $count = mysqli_num_rows($res);
        $sn = 1; //to avoid the id number varasion in database

        if ($count > 0) {
          while ($rows = mysqli_fetch_assoc($res)) {
            //using while loop to get data
            $id = $rows['id'];
            $full_name = $rows['full_name'];
            $username = $rows['username'];

            //display the values in table
      ?>

            <tr>
              <td><?php echo $sn++; ?></td>
              <td><?php echo $full_name; ?></td>
              <td><?php echo $username; ?></td>
              <td>
                <a href="<?php echo SITEURL; ?>admin/update-paassword.php?id=<?php echo $id; ?>" class="btn-primary">Chanage Password</a>
                <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>" class="btn-secondary">Update Admin</a>
                <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-danger">Delete Admin</a>

              </td>
            </tr>

      <?php

          }
        }
      }
      ?>
    </table>

    <div class="clearfix"></div>
  </div>
</div>
<!-- Main Content Section End -->

<?php include('partials/footer.php'); ?>