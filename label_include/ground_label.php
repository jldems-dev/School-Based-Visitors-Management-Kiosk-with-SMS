<?php

$count = 1;
$fetch_label = mysqli_query($db, "SELECT * FROM label ORDER BY roll ASC");

while($row_fl = mysqli_fetch_assoc($fetch_label)){

if($row_fl['roll'] == "A1"){
    $A1 = $row_fl['name'];
    $status_A1 = $row_fl['status'];
    $photo_A1 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A2"){
    $A2 = $row_fl['name'];
    $status_A2 = $row_fl['status'];
    $photo_A2 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A3"){
    $A3 = $row_fl['name'];
    $status_A3 = $row_fl['status'];
    $photo_A3 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A4"){
    $A4 = $row_fl['name'];
    $status_A4 = $row_fl['status'];
    $photo_A4 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A5"){
  $A5 = $row_fl['name'];
  $status_A5 = $row_fl['status'];
  $photo_A5 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A6"){
  $A6 = $row_fl['name'];
  $status_A6 = $row_fl['status'];
  $photo_A6 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A7"){
  $A7 = $row_fl['name'];
  $status_A7 = $row_fl['status'];
  $photo_A7 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A8"){
  $A8 = $row_fl['name'];
  $status_A8 = $row_fl['status'];
  $photo_A8 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A9"){
  $A9 = $row_fl['name'];
  $status_A9 = $row_fl['status'];
  $photo_A9 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A10"){
  $A10 = $row_fl['name'];
  $status_A10 = $row_fl['status'];
  $photo_A10 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A11"){
  $A11 = $row_fl['name'];
  $status_A11 = $row_fl['status'];
  $photo_A11 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A12"){
  $A12 = $row_fl['name'];
  $status_A12 = $row_fl['status'];
  $photo_A12 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A13"){
  $A13 = $row_fl['name'];
  $status_A13 = $row_fl['status'];
  $photo_A13 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A14"){
  $A14 = $row_fl['name'];
  $status_A14 = $row_fl['status'];
  $photo_A14 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A15"){
  $A15 = $row_fl['name'];
  $status_A15 = $row_fl['status'];
  $photo_A15 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A16"){
  $A16 = $row_fl['name'];
  $status_A16 = $row_fl['status'];
  $photo_A16 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A17"){
  $A17 = $row_fl['name'];
  $status_A17 = $row_fl['status'];
  $photo_A17 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "A18"){
  $A18 = $row_fl['name'];
  $status_A18 = $row_fl['status'];
  $photo_A18 = $row_fl['photo_link'];
}
}
?>