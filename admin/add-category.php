<?php include('partials/menu.php'); ?>

<div class="main-content">
  <div class="wrapper">
    <h1>Add Category</h1>
    <br><br>

    <!-- Add Category -->
    <form action="" method="POST">
      <table class="tbl-30">
        <tr>
          <td>title</td>
          <td>
            <input type="text" name="tittle" placeholder="category Title">
          </td>
        </tr>

        <tr>
          <td>
            Featured:
          </td>
          <td>
            <input type="radio" name="featured" value="Yes">Yes
            <input type="radio" name="featured" value="No">No
          </td>
        </tr>

        <tr>
          <td>Active</td>
          <td>
          <input type="radio" name="featured" value="Yes">Yes
          <input type="radio" name="featured" value="No">No
          </td>
        </tr>

      </table>
    </form>
    <!-- Add Category End-->

  </div>
</div>

<?php include('partials/footer.php'); ?>