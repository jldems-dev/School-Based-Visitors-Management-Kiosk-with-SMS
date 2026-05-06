<?php
include "functions.php";

if(!isset($_SESSION['userid']))
{
    header('location:login.php');
    exit;
}else{
  $id_no = $_SESSION['id_no'];
  $user_id = $_SESSION['userid'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <title>S-BVMKSMS SYSTEM</title>

  <link rel="icon" type="image/png" href="images/S-BVMK ICON.png">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@900&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="fontawesome-free/css/all.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="css/adminlte.min.css">
  <link rel="stylesheet" href="css/style.css">
 

  <!-- croppie images -->
  <link rel="stylesheet" href="css/croppie.css">

   <!-- DataTables -->
  <link rel="stylesheet" href="css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="css/buttons.bootstrap4.min.css">
  <!-- DataTables -->

  <!-- sweetalert and toastr -->
  <link rel="stylesheet" href="css/toastr.min.css">
  <link rel="stylesheet" href="css/bootstrap-4.min.css">

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <?php
  include "nav_bar.php";
  include "sidebar.php";
  ?>