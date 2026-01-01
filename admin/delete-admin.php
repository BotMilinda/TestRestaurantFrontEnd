<?php

    //include constansts.php
    include('../config/constants.php');

    //Get the ID of admin to be deleted
    // $id = $_GET['id'];
    $id = $_GET['id'];

    // Create sql query to delete admin
    $sql = "Delete FROM admin WHERE id=$id";

    // Execute the query
    $res = mysqli_query($conn, $sql);
    
    // Chech whether the query executed 
    if($res==true)
    {
        //create session variable to diplay message
        $_SESSION['delete'] = "<div class='success'>Admin Deleted<div>";
        //redirect to manage admin page
        header('location:'.SITEURL.'admin/admin.php');
    } 
    else{

      $_SESSION['delete'] = "<div class'error'>Failed to delete Admin<div>";
      header('location'.SITEURL.'admin/admin.php');
    }

    // redirect to manage admin page with message(success/error)


?>