<?php
include('../config/constants.php');
// destroy the sessiom
session_destroy(); //unset $_session['user']

// redirect to login
header('location:' . SITEURL . 'admin/login.php');
