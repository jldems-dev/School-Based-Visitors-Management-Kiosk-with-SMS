<?php
include "../config.php";

if(isset($_POST['value'])){

$id = $_POST['value'];
$labelid = $_POST['labelid'];
$val = $_POST['val'];

  $fetch_data = mysqli_query($db, "SELECT * FROM tbl_dp_office WHERE id='$id'");
  $fetch_data_room = mysqli_query($db, "SELECT * FROM tbl_rooms WHERE id='$id'");

  $row_fdr = mysqli_fetch_assoc($fetch_data_room);
  $row_fd = mysqli_fetch_assoc($fetch_data);

  if(empty($row_fd)){

    $label_data = mysqli_query($db, "SELECT * FROM label WHERE roll='$labelid'");

   if(mysqli_num_rows($label_data) > 0){
    echo "warning1";
    }else{

      $label_data1 = mysqli_query($db, "SELECT * FROM label WHERE name='".$row_fdr['name']."'");
      if(mysqli_num_rows($label_data1) > 0){
        echo "warning2";
      }else{
      $photolink = "room_photo/".$row_fdr['photo'];
      mysqli_query($db, "INSERT INTO label (name,status,roll,photo_link) VALUE ('".$row_fdr['name']."','".$row_fdr['status']."', '$labelid','$photolink')");
      }
    } 
  }else{

    $label_data = mysqli_query($db, "SELECT * FROM label WHERE roll='$labelid'");

    if($label_data){
      if(mysqli_num_rows($label_data) > 0){
        echo "warning1";
      }else{

        $label_data1 = mysqli_query($db, "SELECT * FROM label WHERE name='".$row_fd['name']."'");

        if(mysqli_num_rows($label_data1) > 0){
          echo "warning2";
        }else{
          $photolink = "department_photo/".$row_fd['photo'];
          $name = strtoupper($row_fd['name']);
          mysqli_query($db, "INSERT INTO label (name,status,roll,`value`,photo_link) VALUE ('$name','".$row_fd['status']."', '$labelid','$val','$photolink')");
        }
      }
    }
  } 
}
?>