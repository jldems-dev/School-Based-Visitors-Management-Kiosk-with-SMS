<?php

include "config.php";

if(isset($_POST['action']) == "delete"){

    $id = $_POST['dpid'];
    $photo = $_POST['photo'];
    $status = $_POST['status'];

    if($status == "Department" || $status == "Office"){
        $delete = mysqli_query($db, "DELETE FROM tbl_dp_office WHERE id=$id");
        unlink("department_photo/".$photo);
    }
    if($status == "Room"){

        $delete = mysqli_query($db, "DELETE FROM tbl_rooms WHERE id=$id");
        unlink("room_photo/".$photo);
    }
    if($status == "Visitor"){
        $delete_visitors = mysqli_query($db, "DELETE FROM tbl_visitors WHERE id=$id");
        unlink("visitor_photo/".$photo);
    }
}
if(isset($_POST['action']) == "delete_employee"){

    $id = $_POST['id'];
    $id_no = $_POST['schedid'];
    $photo = $_POST['photo'];
    $status = $_POST['status'];

    $delete_employee = mysqli_query($db, "DELETE FROM employee WHERE id=$id");
    unlink("employee_photo/".$photo);

    $delete_employee = mysqli_query($db, "DELETE FROM employee_schedule WHERE employee_id=$id_no");
}
if(isset($_POST['action']) == "delete_label"){

    $id = $_POST['id'];

    $delete_label = mysqli_query($db,"DELETE FROM label WHERE roll='$id'");
}
if(isset($_POST['action']) == "delete_sms"){

    $value = $_POST['sms_delete'];
    
    $newvalue = explode(",",$value);
    foreach($newvalue as $val){
        $delete_all = mysqli_query($db, "DELETE FROM sms WHERE id='$val'");
    }
}
if(isset($_POST['action']) == "delete_sms"){

    $value = $_POST['sms_delete'];
    
    $newvalue = explode(",",$value);
    foreach($newvalue as $val){
        $delete_all = mysqli_query($db, "DELETE FROM sms_sent WHERE id='$val'");
    }
}
if(isset($_POST['action']) == "delete_logs"){

    $value = $_POST['logs_delete'];
    
    $newvalue = explode(",",$value);
    foreach($newvalue as $val){
        $delete_all = mysqli_query($db, "DELETE FROM logs WHERE id='$val'");
    }
}
?>