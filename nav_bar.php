 <!-- Navbar -->
 <?php

  include "time.php";

  date_default_timezone_set("Asia/Manila");

  $date = date("Y-m-d");

  $user_data = mysqli_query($db, "SELECT * FROM user_data WHERE id='$id_no'");
  $row_ud = mysqli_fetch_assoc($user_data);

  $sms_data = mysqli_query($db, "SELECT * FROM sms");

  $count = 0;
  $count1 = 0;

  while ($row_sdata = mysqli_fetch_assoc($sms_data)) {

    $comp_date = date('Y-m-d', strtotime($row_sdata['date']));
    $time_ct = Time_Convert($row_sdata['date']);

    if ($date == $comp_date) {
      $count++;
    }
  }
  $logs_data = mysqli_query($db, "SELECT * FROM logs ORDER BY id DESC");
  $logs_time = mysqli_query($db, "SELECT * FROM logs ORDER BY id DESC LIMIT 1");
  $row_time = mysqli_fetch_assoc($logs_time);
  $time = date('H:i:s', strtotime($row_time['date']));
  $time_ct = Time_Convert($time);

  while ($row_ldata = mysqli_fetch_assoc($logs_data)) {

    $comp_date = date('Y-m-d', strtotime($row_ldata['date']));

    if ($date == $comp_date) {
      $count1++;
    }
  }
  ?>
 <nav class="main-header navbar navbar-expand navbar-white navbar-light">
   <ul class="navbar-nav">
     <li class="nav-item">
       <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fa-solid fa-bars-staggered nav-icon"></i></a>
     </li>
     <li class="nav-item d-none d-sm-inline-block">
       <a href="index.php" class="nav-link">Welcome To S-BVMKSMS System</a>
     </li>
   </ul>

   <ul class="navbar-nav ml-auto">
     <li class="nav-item dropdown pr-2">
       <a class="nav-link" data-toggle="dropdown" href="#">
         <i class="far fa-bell circle-icon"></i>
         <span class="badge badge-warning navbar-badge"><?php echo  $count + $count1; ?></span>
       </a>
       <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
         <span class="dropdown-item dropdown-header"><?php echo  $count + $count1; ?> Notifications</span>
         <div class="dropdown-divider"></div>
         <?php if ($count > 0) { ?>
           <a href="visitor_sms.php" class="dropdown-item">
             <i class="fas fa-envelope mr-2 nav-icon"></i> <?php echo $count; ?> new messages
             <span class="float-right text-muted text-sm"><?php echo $time_ct; ?></span>
           </a>
         <?php
          }
          if ($count1 > 0) {
          ?>
           <div class="dropdown-divider"></div>
           <a href="logs.php" class="dropdown-item">
             <i class="fas fa-envelope mr-2 nav-icon"></i> <?php echo  $count1; ?> new logs
             <span class="float-right text-muted text-sm"><?php echo $time_ct; ?></span>
           </a>
         <?php }

          if ($count == 0 && $count1 == 0) { ?>
           <a href="#" class="dropdown-item">
             <span>Empty Notifications</span>
           </a>
         <?php } ?>
       </div>
     </li>
     <div class="vl"></div>
     <div class="content d-flex">
       <img src="employee_photo/<?php echo $row_ud['photo']; ?>" class="img-circle elevation-1 image" alt="User Image" width="30px" height="30px">
       <div class="text" data-toggle="dropdown">
         <p><?php echo $row_ud['fname']." ".$row_ud['lname']; ?></p>
         <small><?php echo $row_ud['position']; ?></small>
       </div>
       <li class="nav-item dropdown">
         <i class="fa-solid fa-caret-down ml-2" data-toggle="dropdown"></i>
         <div class="dropdown-menu">
           <a href="profile_settings.php" class="dropdown-item"><i class="fas fa-user-cog nav-icon"></i> Profile Settings</a>
           <div class="dropdown-divider"></div>
           <a href="profile.php" class="dropdown-item"><i class="fas fa-user-circle nav-icon"></i> Profile</a>
           <div class="dropdown-divider"></div>
           <a href="logs.php" class="dropdown-item"><i class="fas fa-file-alt nav-icon"></i> Logs</a>
           <div class="dropdown-divider"></div>
           <a href="logout.php" class="dropdown-item"><i class="fas fa-sign-out-alt nav-icon"></i> Logout</a>
         </div>
       </li>
     </div>
   </ul>
 </nav>
 <!-- /.navbar -->