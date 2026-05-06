<?php

if(isset($dp_name) == true){

  $id = $dp_name;
  $file = "department_photo";
  
}else if(isset($office_name) == true){

  $id = $office_name;
  $file = "department_photo";

}else if(isset($e_id) == true){
  $id = $e_id;
  $file = "employee_photo";
}
else if(isset($room_name) == true){
  $id = $room_name;
  $file = "room_photo";
}

if($_FILES["file_input"]["tmp_name"] == ""){

  $uploadname = $photo;

}else{

  $fileinfo = @getimagesize($_FILES['file_input']['tmp_name']);

    $width = $fileinfo[0];
    $height = $fileinfo[1];
    
    $allowed_image_extension = array(
        "jpg",
        "jpeg"
    );

    $file_extension = pathinfo($_FILES['file_input']['name'], PATHINFO_EXTENSION);

    if (!file_exists($_FILES["file_input"]["tmp_name"])) {
    } 
    else if (! in_array($file_extension, $allowed_image_extension)) {

    }
    else if (($_FILES["file_input"]["size"] > 2000000)) {
  
    }/* 
    else if ($width > "512" || $height > "512") {

    } */ else {

        $uploadname = $id.".".$file_extension;
        $target = $file."/" . basename($uploadname);
        if (move_uploaded_file($_FILES["file_input"]["tmp_name"], $target)) {

        } else {
        }
    }
  }

?>