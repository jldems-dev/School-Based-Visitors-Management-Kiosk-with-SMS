<?php

include "config.php";

date_default_timezone_set("Asia/Manila");

function logs($vb, $fullname, $subject)
{

  global $db;

  $stmt = $db->prepare('INSERT INTO logs (log_type,`status`,`subject`) VALUES (?,?,?)');
  $stmt->bind_param('sss',  $vb, $fullname, $subject);
  $stmt->execute();
  $stmt->close();
}
function message($icon, $msg, $location)
{

  include "bottom_body.php";
  echo "
  <script>
    $(function() {
  var Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
  });
  Toast.fire({
      icon: '$icon',
      title: '$msg'
    }).then((result) => {
      $location;
    })
  });
  </script>";
}

/* employee functions */
function add_employee(
  $e_id,
  $fname = NULL,
  $mname = NULL,
  $lname = NULL,
  $position = NULL,
  $work_status = NULL,
  $gender = NULL,
  $date_birth = NULL,
  $email = NULL,
  $phone_no = NULL,
  $address = NULL,
  $dp_office = NULL
) {

  $fname = ucfirst($fname);
  $lname = ucfirst($lname);
  $date = date("Y-m-d h:i:s A");

  $fileinfo = @getimagesize($_FILES['file_input']['tmp_name']);

  $width = $fileinfo[0];
  $height = $fileinfo[1];

  $allowed_image_extension = array("jpg", "jpeg");

  $file_extension = pathinfo($_FILES['file_input']['name'], PATHINFO_EXTENSION);

  if (!in_array($file_extension, $allowed_image_extension)) {
    $icon = "error";
    $msg = "Invalid File Extension Only (jpg , jpeg)!";
    $location = "location.href = 'add_employee.php'";
    message($icon, $msg, $location);
  } else if (($_FILES["file_input"]["size"] > 2000000)) {
    $icon = "error";
    $msg = "Maximum 2mb Image Size!";
    $location = "location.href = 'add_employee.php'";
    message($icon, $msg, $location);
  } else if ($width > "512" || $height > "512") {
    $icon = "error";
    $msg = "You Need To Crop Image to 512 x 512!";
    $location = "location.href = 'add_employee.php'";
    message($icon, $msg, $location);
  } else {

    $uploadname = $e_id . "." . $file_extension;
    $target = "employee_photo/" . basename($uploadname);

    if (move_uploaded_file($_FILES["file_input"]["tmp_name"], $target)) {

      global $db;
      $stmt = $db->prepare('INSERT INTO employee (id_no,photo,fname,mname,lname,position,work_status,gender,date_birth,email,phone_no,address,dp_office, date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
      $stmt->bind_param('isssssssssssss', $e_id, $uploadname, $fname, $mname, $lname, $position, $work_status, $gender, $date_birth, $email, $phone_no, $address, $dp_office, $date);
      $stmt->execute();
      $stmt->close();

      $status = "Employee";
      $fullname = "Admin";
      $vb = "add";
      $icon = "success";
      $msg = "Employee add Successful!";
      $location = "location.href = 'add_employee.php'";
      logs($vb, $fullname, $status);
      message($icon, $msg, $location);
    }
  }
}
/* Add Schedule */
function add_employee_sched($e_id, $day1 = NULL, $time1 = NULL, $time2 = NULL)
{

  $time1 = date("h:i A", strtotime($time1));
  $time2 = date("h:i A", strtotime($time2));
  $status = "Input1";
  global $db;
  $stmt = $db->prepare('INSERT INTO employee_schedule (employee_id,day,time,time_to,status) VALUES (?,?,?,?,?)');
  $stmt->bind_param('issss', $e_id, $day1, $time1, $time2, $status);
  $stmt->execute();
  $stmt->close();
}
function add_employee_sched1($e_id, $day2 = NULL, $time3 = NULL, $time4 = NULL)
{

  $time3 = date("h:i A", strtotime($time3));
  $time4 = date("h:i A", strtotime($time4));
  $status = "Input2";
  global $db;
  $stmt = $db->prepare('INSERT INTO employee_schedule (employee_id,day,time,time_to,status) VALUES (?,?,?,?,?)');
  $stmt->bind_param('issss', $e_id, $day2, $time3, $time4, $status);
  $stmt->execute();
  $stmt->close();
}
function add_employee_sched2($e_id, $day3 = NULL, $time5 = NULL, $time6 = NULL)
{

  $time5 = date("h:i A", strtotime($time5));
  $time5 = date("h:i A", strtotime($time6));
  $status = "Input3";
  global $db;
  $stmt = $db->prepare('INSERT INTO employee_schedule (employee_id,day,time,time_to,status) VALUES (?,?,?,?,?)');
  $stmt->bind_param('issss', $e_id, $day3, $time5, $time6, $status);
  $stmt->execute();
  $stmt->close();
}
function add_employee_sched3($e_id, $day4 = NULL, $time7 = NULL, $time8 = NULL)
{

  $time7 = date("h:i A", strtotime($time7));
  $time7 = date("h:i A", strtotime($time7));
  $status = "Input4";
  global $db;
  $stmt = $db->prepare('INSERT INTO employee_schedule (employee_id,day,time,time_to,status) VALUES (?,?,?,?,?)');
  $stmt->bind_param('issss', $e_id, $day4, $time7, $time8, $status);
  $stmt->execute();
  $stmt->close();
}
/* Add Schedule End*/

/* Edit Schedule */
function edit_employee_sched($e_id, $day1, $time1, $time2, $employee_id)
{

  $status = "Input1";
  global $db;
  $stmt = $db->prepare('UPDATE employee_schedule SET day=?,time=?,time_to=? WHERE employee_id=? AND status=?');
  $stmt->bind_param('sssis', $day1, $time1, $time2, $e_id, $status);
  $stmt->execute();
  $stmt->close();

  echo '<script>window.location.href="all_csav_employee_edit.php?id=' . "$employee_id" . '"</script>';
}
function edit_employee_sched1($e_id, $day2, $time3, $time4, $employee_id)
{
  $status = "Input2";
  global $db;
  $stmt = $db->prepare('UPDATE employee_schedule SET day=?,time=?,time_to=? WHERE employee_id=? AND status=?');
  $stmt->bind_param('sssis', $day2, $time3, $time4, $e_id, $status);
  $stmt->execute();
  $stmt->close();

  echo '<script>window.location.href="all_csav_employee_edit.php?id=' . "$employee_id" . '"</script>';
}
function edit_employee_sched2($e_id, $day3, $time5, $time6, $employee_id)
{
  $status = "Input3";
  global $db;
  $stmt = $db->prepare('UPDATE employee_schedule SET day=?,time=?,time_to=? WHERE employee_id=? AND status=?');
  $stmt->bind_param('sssis', $day3, $time5, $time6, $e_id, $status);
  $stmt->execute();
  $stmt->close();
  echo '<script>window.location.href="all_csav_employee_edit.php?id=' . "$employee_id" . '"</script>';
}
function edit_employee_sched3($e_id, $day4, $time7, $time8, $employee_id)
{
  $status = "Input4";
  global $db;
  $stmt = $db->prepare('UPDATE employee_schedule SET day=?,time=?,time_to=? WHERE employee_id=? AND status=?');
  $stmt->bind_param('sssis', $day4, $time7, $time8, $e_id, $status);
  $stmt->execute();
  $stmt->close();
  echo '<script>window.location.href="all_csav_employee_edit.php?id=' . "$employee_id" . '"</script>';
}
/* Edit Schedule End*/

function edit_employee(
  $e_id,
  $photo,
  $fname,
  $lname,
  $position,
  $work_status,
  $gender,
  $date_birth,
  $email,
  $phone_no,
  $address,
  $dp_office,
  $employee_id
) {

  global $db;
  $stmt = $db->prepare('UPDATE employee SET photo=?,id_no=?, fname=?, lname=?, position=?, work_status=?, gender=?, date_birth=?, email=? ,phone_no=?, address=?, dp_office=? WHERE id=?');
  $stmt->bind_param('sissssssssssi', $photo, $e_id, $fname, $lname, $position, $work_status, $gender, $date_birth, $email, $phone_no, $address, $dp_office, $employee_id);


  if ($stmt->execute()) {

    $fullname = "Admin";
    $vb = "edit";
    $status = "Employee";

    logs($vb, $fullname, $status);

    $icon = "success";
    $msg = "Update Information Employee Successful!";
    $location = "location.href = 'all_csav_employee_edit.php?id=$employee_id'";

    message($icon, $msg, $location);
  }
}

/* employee functions */

/*Adding functions */

function add_dp($dp_name = NULL, $dp_coordinator = NULL)
{
  include "upload.php";
  $status = "Department";

  global $db;
  $stmt = $db->prepare('INSERT INTO tbl_dp_office (name,head,photo,status) VALUES (?,?,?,?)');
  $stmt->bind_param('ssss', $dp_name, $dp_coordinator, $uploadname, $status);
  $stmt->execute();
  $stmt->close();

  $fullname = "Admin";
  $vb = "add";
  $icon = "success";
  $msg = "Department add Successfull!";
  $location = "location.href = 'add_department.php'";

  logs($vb, $fullname, $status);
  message($icon, $msg, $location);
}

function add_office($office_name = NULL, $head_office = NULL)
{
    include "upload.php";
    $status = "Office";

    global $db;
    $stmt = $db->prepare('INSERT INTO tbl_dp_office (name,head,photo,status) VALUES (?,?,?,?)');
    $stmt->bind_param('ssss', $office_name, $head_office, $uploadname, $status);
    $stmt->execute();
    $stmt->close();

    $fullname = "Admin";
    $vb = "add";
    $icon = "success";
    $msg = "Office add Successfull!";
    $location = "location.href = 'add_offices.php'";

    logs($vb, $fullname, $status);
    message($icon, $msg, $location);
}

function add_room($room_name = NULL)
{

  include "upload.php";

  $room_name = strtoupper($room_name);
  $status = "Room";

  global $db;
  $stmt = $db->prepare('INSERT INTO tbl_rooms (name,photo,status) VALUES (?,?,?)');
  $stmt->bind_param('sss', $room_name, $uploadname, $status);
  $stmt->execute();
  $stmt->close();

  $fullname = "Admin";
  $vb = "add";
  $icon = "success";
  $msg = "Room add Successfull!";
  $location = "location.href = 'add_rooms.php'";

  logs($vb, $fullname, $status);
  message($icon, $msg, $location);
}

/* Edit Functions */
function edit_dp_office($dp_name, $dp_coordinator, $photo, $dp_office_id, $type)
{

  include "upload.php";

  global $db;
  $stmt = $db->prepare('UPDATE tbl_dp_office SET `name`=?, head=?, photo=? WHERE id=?');
  $stmt->bind_param('sssi', $dp_name, $dp_coordinator, $uploadname, $dp_office_id);
  $stmt->execute();
  $stmt->close();

  $fullname = "Admin";
  $vb = "edit";
  $status = $type;

  logs($vb, $fullname, $status);
  echo "<script>window.location = 'all_dp_offices_edit.php?type=$type&id=$dp_office_id&msg'</script>";
  
}

function edit_rooms($room_name, $photo, $room_id)
{

  include "upload.php";

  global $db;
  $stmt = $db->prepare('UPDATE tbl_rooms SET name=?, photo=? WHERE id=?');
  $stmt->bind_param('ssi', $room_name, $uploadname, $room_id);
  $stmt->execute();
  $stmt->close();

  $fullname = "Admin";
  $vb = "edit";
  $status = "Room";

  logs($vb, $fullname, $status);

  echo "<script>window.location = 'all_rooms_edit.php?id=$room_id&msg=Message'</script>";
}
/* department & office functions */

/* user visitors functions */
function add_user_visitor(
  $fname = NULL,
  $mname = NULL,
  $lname = NULL,
  $gender = NULL,
  $date_birth = NULL,
  $phone_no = NULL,
  $address = NULL,
  $appoint_purpose = NULL,
  $person = NULL
) {

  global $db;
  $value = false;
  $visitor_data = mysqli_query($db, "SELECT * FROM tbl_visitors");
  $date1 = date("Y-m-d");


  while ($row_visitors = mysqli_fetch_array($visitor_data)) {

    if (!empty($visitor_date = date("Y-m-d", strtotime($row_visitors['date'])))) {

      if ($row_visitors['lname'] == $lname && $visitor_date == $date1 && $row_visitors['fname'] == $fname) {
        $value = true;
      }
    }
  }

  if ($value == true) {

    $icon = "error";
    $msg = "You have been completing this form!";
    $location = "location.href = 'visitor.php'";

    include_once "message.php";
  } else {

    $img = $_POST['file_input'];
    $folderPath = "../visitor_photo/";
    $name = $lname . ", " . $fname;
    $fetch_imgParts = explode(";base64,", $img);
    $image_type_aux = explode("image/", $fetch_imgParts[0]);
    $image_type = $image_type_aux[1];
    $image_base64 = base64_decode($fetch_imgParts[1]);
    $img_name = $name . '.jpg';
    $file = $folderPath . $img_name;
    file_put_contents($file, $image_base64);

    $get_employee = mysqli_query($db, "SELECT * FROM employee WHERE id='$person'");
    $row_ge = mysqli_fetch_assoc($get_employee);

    $full_name = $row_ge['fname'] . " " . $row_ge['mname'] . ". " . $row_ge['lname'];



    $stmt = $db->prepare('INSERT INTO tbl_visitors (photo,fname,mname,lname,gender,date_birth,phone_no,`address`,appointment,name_person) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('ssssssssss', $img_name, $fname, $mname, $lname, $gender, $date_birth, $phone_no, $address, $appoint_purpose, $full_name);

    if ($stmt->execute()) {

      $fullname = $fname . ' ' . $mname . '. ' . $lname;
      $vb = "visitor";
      $status1 = "Success";

      $number = $row_ge['phone_no'];
      $message = "Hi " . $full_name;
      $message .= " This is an automated message to let you know that someone named " . $fullname . " wan't to visit you at the school.";
      $message .= " Thank you";
      include "sms.php";

      /* For Logs Function */
      logs($vb, $fullname, $status1);

      $status = "1";

      $stmt = $db->prepare('INSERT INTO sms (number,name,message,status) VALUES (?,?,?,?)');
      $stmt->bind_param('ssss', $phone_no, $fullname, $message, $status);
      $stmt->execute();

      $title = "New Visitor Form Submission Received";
      $url = "http://localhost/S-BVMKSMS/all_visitor.php";
      $description = "New visitor has just filled out visitor's form. The visitor's name is $fullname Thank you! ";
      $statuss = "unsent";

      $stmt = $db->prepare('INSERT INTO notifications (title,`url`,`description`,`status`) VALUES (?,?,?,?)');
      $stmt->bind_param('ssss', $title, $url, $description, $statuss);
      $stmt->execute();

      echo "
        <script language='javascript'>
        let timerInterval
        Swal.fire({
          title: 'Successful Fill Out Form',
          icon: 'success',
          html: 'Loading.....',
          timer: 5000,
          timerProgressBar: true,
          didOpen: () => {
            Swal.showLoading()
            const b = Swal.getHtmlContainer().querySelector('b')
            timerInterval = setInterval(() => {
              b.textContent = Swal.getTimerLeft()
            }, 100)
          },
          willClose: () => {
            clearInterval(timerInterval)
          }
        }).then((result) => {
          if (result.dismiss === Swal.DismissReason.timer) {
            console.log('I was closed by the timer')
            window.location.href = 'thank_you.php';
            send_notif();
          }
        })
        </script>";
    }
  }
}
/* user visitors functions */
function edit_visitor(
  $visitor_id,
  $fname,
  $mname,
  $lname,
  $gender,
  $date_birth,
  $phone_no,
  $address,
  $appoint_purpose,
  $name_person
){
  global $db;

  $stmt = $db->prepare('UPDATE tbl_visitors SET fname=?,mname=?,lname=?,gender=?,date_birth=?,phone_no=?,`address`=?,appointment=?,name_person=? WHERE id=?');
  $stmt->bind_param('sssssssssi', $fname,$mname,$lname,$gender,$date_birth,$phone_no,$address,$appoint_purpose,$name_person,$visitor_id);
  $stmt->execute();
  $stmt->close();

  $fullname = "Admin";
  $vb = "edit";
  $status = "Visitor";

  logs($vb, $fullname, $status);

  $icon = "success";
  $msg = "Update Visitor Successful!";
  $location = "location.href = 'all_visitor_edit.php?id=$visitor_id'";

  message($icon, $msg, $location);
}
/* upload photo employee */
function upload_photo($employee_id, $e_id)
{

  $fileinfo = @getimagesize($_FILES['file_input']['tmp_name']);

  $width = $fileinfo[0];
  $height = $fileinfo[1];

  $allowed_image_extension = array(
    "jpg",
    "jpeg"
  );

  $file_extension = pathinfo($_FILES['file_input']['name'], PATHINFO_EXTENSION);

  if (!in_array($file_extension, $allowed_image_extension)) {

    $icon = "error";
    $msg = "Invalid File Extension Only (jpg , jpeg)!";
    $location = "location.href = 'all_csav_employee_edit.php?id=$employee_id'";

    include_once "message.php";
  } else if (($_FILES["file_input"]["size"] > 2000000)) {

    $icon = "error";
    $msg = "Maximum 2mb Image Size!";
    $location = "location.href = 'all_csav_employee_edit.php?id=$employee_id'";

    include_once "message.php";
  } else if ($width > "512" || $height > "512") {

    $icon = "error";
    $msg = "You Need To Crop Image to 512 x 512!";
    $location = "location.href = 'all_csav_employee_edit.php?id=$employee_id'";

    include_once "message.php";
  } else {

    $uploadname = $e_id . "." . $file_extension;
    $target = "employee_photo/" . basename($uploadname);

    if (move_uploaded_file($_FILES["file_input"]["tmp_name"], $target)) {

      $icon = "success";
      $msg = "Upload Employee Profile Photo Successful!";
      $location = "location.href = 'all_csav_employee_edit.php?id=$employee_id'";

      include_once "message.php";

      global $db;
      $stmt = $db->prepare('UPDATE employee SET photo=? WHERE id=?');
      $stmt->bind_param('si', $uploadname, $employee_id);
      $stmt->execute();
      $stmt->close();

      $fullname = "Admin";
      $vb = "edit";
      $type = "Employee";
      $status = $type;

      logs($vb, $fullname, $status);
    }
  }
}
/* upload photo employee end*/

/* delete functions*/
function minus1($e_id)
{

  global $db;
  $status = "Input2";
  $stmt = $db->prepare('DELETE FROM employee_schedule WHERE employee_id=? AND status=?');
  $stmt->bind_param('is', $e_id, $status);
  $stmt->execute();
  $stmt->close();
}
function minus2($e_id)
{

  global $db;
  $status = "Input3";
  $stmt = $db->prepare('DELETE FROM employee_schedule WHERE employee_id=? AND status=?');
  $stmt->bind_param('is', $e_id, $status);
  $stmt->execute();
  $stmt->close();
}
function minus3($e_id)
{

  global $db;
  $status = "Input4";
  $stmt = $db->prepare('DELETE FROM employee_schedule WHERE employee_id=? AND status=?');
  $stmt->bind_param('is', $e_id, $status);
  $stmt->execute();
  $stmt->close();
}

/* delete functions end*/

function edit_admin_data(
  $e_id,
  $fname,
  $mname,
  $lname,
  $position,
  $gender,
  $date_birth,
  $email,
  $phone_no,
  $address,
  $id_no
) {

  include "bottom_body.php";

  global $db;
  $stmt = $db->prepare('UPDATE user_data SET id_no=?,fname=?, mname=?, lname=?, position=?, gender=?, date_birth=?,email=?,phone_no=?,address=? WHERE id=?');
  $stmt->bind_param('ssssssssssi', $e_id, $fname, $mname, $lname, $position, $gender, $date_birth, $email, $phone_no, $address,  $id_no);


  if ($stmt->execute()) {

    $icon = "success";
    $msg = "Edit Profile Settings Successful!";
    $location = "location.href = 'profile_settings.php'";

    include_once "message.php";

    $subject = "Profile";
    $status = $subject;
    $fullname = "Admin";
    $vb = "edit";

    logs($vb, $fullname, $status);
  }
}

function edit_admin_photo($id_no, $e_id)
{

  include "bottom_body.php";

  $fileinfo = @getimagesize($_FILES['file_input']['tmp_name']);

  $width = $fileinfo[0];
  $height = $fileinfo[1];

  $allowed_image_extension = array(
    "jpg",
    "jpeg"
  );

  $file_extension = pathinfo($_FILES['file_input']['name'], PATHINFO_EXTENSION);

  if (!in_array($file_extension, $allowed_image_extension)) {

    $icon = "error";
    $msg = "Invalid File Extension Only (jpg , jpeg)!";
    $location = "location.href = 'profile_settings.php'";

    include_once "message.php";
  } else if (($_FILES["file_input"]["size"] > 2000000)) {

    $icon = "error";
    $msg = "Maximum 2mb Image Size!";
    $location = "location.href = 'profile_settings.php'";

    include_once "message.php";
  } else if ($width > "512" || $height > "512") {

    $icon = "error";
    $msg = "You Need To Crop Image to 512 x 512!";
    $location = "location.href = 'profile_settings.php'";

    include_once "message.php";
  } else {

    $uploadname = "admin" . $e_id . "." . $file_extension;
    $target = "employee_photo/" . basename($uploadname);

    if (move_uploaded_file($_FILES["file_input"]["tmp_name"], $target)) {

      $icon = "success";
      $msg = "Upload Admin Profile Photo Successful!";
      $location = "location.href = 'profile_settings.php'";

      include_once "message.php";

      global $db;
      $stmt = $db->prepare('UPDATE user_data SET photo=? WHERE id=?');
      $stmt->bind_param('si', $uploadname, $id_no);
      $stmt->execute();
      $stmt->close();

      $fullname = "Admin";
      $vb = "edit";
      $type = "Profile";
      $status = $type;
      logs($vb, $fullname, $status);
    }
  }
}
function edit_admin_pass($new_pass = NULL, $userid)
{

  $new_pass_var = md5($new_pass);

  include "bottom_body.php";

  global $db;
  $stmt = $db->prepare('UPDATE user_login SET password=? WHERE id=?');
  $stmt->bind_param('si', $new_pass_var, $userid);

  if ($stmt->execute()) {

    $fullname = "Admin";
    $vb = "edit";
    $type = "Profile";
    $status = $type;

    logs($vb, $fullname, $status);

    $icon = "success";
    $msg = "Update Password Successful!";
    $location = "location.href = 'logout.php';
                 session_destroy();";

    include_once "message.php";
  }
}
function send_visitor($from = NULL, $number = NULL, $name = NULL, $message = NULL)
{

  include "bottom_body.php";
  $fullname = "Admin";
  $vb = "send";
  $type = "Visitor";
  $status = $type;

  global $db;

  $stmt = $db->prepare('INSERT INTO sms_sent (froms,number,name,message) VALUES (?,?,?,?)');
  $stmt->bind_param('ssss', $from, $number, $name, $message);

  if ($stmt->execute()) {

    include "sms.php";

    logs($vb, $fullname, $status);

    echo "
    <script>
      $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });
    Toast.fire({
        icon: 'success',
        title: 'Sent Message Successful!'
      }).then((result) => {
        location.href = 'visitor_sms_send.php?name=$name&number=$number';
        session_destroy();
      })
    });
    </script>";
  }
}
function send_sms($number, $message)
{

  $ch = curl_init();
  $parameters = array(
    'apikey' => '7483a90f7bb91432f37d3d2c33463d20',
    'number' => $number,
    'message' => $message,
    'sendername' => 'SEMAPHORE'
  );
  curl_setopt($ch, CURLOPT_URL, 'https://semaphore.co/api/v4/messages');
  curl_setopt($ch, CURLOPT_POST, 1);

  curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));

  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $output = curl_exec($ch);
  curl_close($ch);
  echo $output;

  $_SESSION['number'] = $number;
  header("location: user_otp.php");
  exit();
}
