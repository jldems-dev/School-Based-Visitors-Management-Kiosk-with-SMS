<?php
$count = 1;
$fetch_label = mysqli_query($db, "SELECT * FROM label ORDER BY roll ASC");

while($row_fl = mysqli_fetch_assoc($fetch_label)){

  if($row_fl['roll'] == "B1"){
      $B1 = $row_fl['name'];
      $status_B1 = $row_fl['status'];
      $photo_B1 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B2"){
      $B2 = $row_fl['name'];
      $status_B2 = $row_fl['status'];
      $photo_B2 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B3"){
      $B3 = $row_fl['name'];
      $status_B3 = $row_fl['status'];
      $photo_B3 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B4"){
      $B4 = $row_fl['name'];
      $status_B4 = $row_fl['status'];
      $photo_B4 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B5"){
    $B5 = $row_fl['name'];
    $status_B5 = $row_fl['status'];
    $photo_B5 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B6"){
    $B6 = $row_fl['name'];
    $status_B6 = $row_fl['status'];
    $photo_B6 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B7"){
    $B7 = $row_fl['name'];
    $status_B7 = $row_fl['status'];
    $photo_B7 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B8"){
    $B8 = $row_fl['name'];
    $status_B8 = $row_fl['status'];
    $photo_B8 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B9"){
    $B9 = $row_fl['name'];
    $status_B9 = $row_fl['status'];
    $photo_B9 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "B10"){
    $B10 = $row_fl['name'];
    $status_B10 = $row_fl['status'];
    $photo_B10 = $row_fl['photo_link'];
  }
}
?>