<?php

$count = 1;
$fetch_label = mysqli_query($db, "SELECT * FROM label ORDER BY roll ASC");

while($row_fl = mysqli_fetch_assoc($fetch_label)){

if($row_fl['roll'] == "E1"){
    $E1 = $row_fl['name'];
    $status_E1 = $row_fl['status'];
    $photo_E1 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "E2"){
    $E2 = $row_fl['name'];
    $status_E2 = $row_fl['status'];
    $photo_E2 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "E3"){
    $E3 = $row_fl['name'];
    $status_E3 = $row_fl['status'];
    $photo_E3 = $row_fl['photo_link'];
}
if($row_fl['roll'] == "E4"){
    $E4 = $row_fl['name'];
    $status_E4 = $row_fl['status'];
    $photo_E4 = $row_fl['photo_link'];
}
}
?>