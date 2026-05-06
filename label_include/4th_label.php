<?php
$count = 1;
$fetch_label = mysqli_query($db, "SELECT * FROM label ORDER BY roll ASC");

while($row_fl = mysqli_fetch_assoc($fetch_label)){

  if($row_fl['roll'] == "D1"){
      $D1 = $row_fl['name'];
      $status_D1 = $row_fl['status'];
      $photo_D1 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D2"){
      $D2 = $row_fl['name'];
      $status_D2 = $row_fl['status'];
      $photo_D2 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D3"){
      $D3 = $row_fl['name'];
      $status_D3 = $row_fl['status'];
      $photo_D3 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D4"){
      $D4 = $row_fl['name'];
      $status_D4 = $row_fl['status'];
      $photo_D4 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D5"){
    $D5 = $row_fl['name'];
    $status_D5 = $row_fl['status'];
    $photo_D5 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D6"){
    $D6 = $row_fl['name'];
    $status_D6 = $row_fl['status'];
    $photo_D6 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D7"){
    $D7 = $row_fl['name'];
    $status_D7 = $row_fl['status'];
    $photo_D7 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D8"){
    $D8 = $row_fl['name'];
    $status_D8 = $row_fl['status'];
    $photo_D8 = $row_fl['photo_link'];
  }
  if($row_fl['roll'] == "D9"){
    $D9 = $row_fl['name'];
    $status_D9 = $row_fl['status'];
    $photo_D9 = $row_fl['photo_link'];
  }
}
?>