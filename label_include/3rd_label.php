<?php
$count = 1;
$fetch_label = mysqli_query($db, "SELECT * FROM label ORDER BY roll ASC");

while($row_fl = mysqli_fetch_assoc($fetch_label)){

  if($row_fl['roll'] == "C1"){
      $C1 = $row_fl['name'];
      $status_C1 = $row_fl['status'];
      $photo_C1 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C2"){
      $C2 = $row_fl['name'];
      $status_C2 = $row_fl['status'];
      $photo_C2 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C3"){
      $C3 = $row_fl['name'];
      $status_C3 = $row_fl['status'];
      $photo_C3 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C4"){
      $C4 = $row_fl['name'];
      $status_C4 = $row_fl['status'];
      $photo_C4 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C5"){
    $C5 = $row_fl['name'];
    $status_C5 = $row_fl['status'];
    $photo_C5 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C6"){
    $C6 = $row_fl['name'];
    $status_C6 = $row_fl['status'];
    $photo_C6 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C7"){
    $C7 = $row_fl['name'];
    $status_C7 = $row_fl['status'];
    $photo_C7 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C8"){
    $C8 = $row_fl['name'];
    $status_C8 = $row_fl['status'];
    $photo_C8 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "C9"){
    $C9 = $row_fl['name'];
    $status_C9 = $row_fl['status'];
    $photo_C9 = $row_fl['photo_link'];
  }
}
?>