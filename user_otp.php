<?php
include_once "functions.php";

$number = $_SESSION['number'];

if($number == false){
  header('Location: login.php');
}
if(isset($_POST['otp'])){

  $otp_number = $_POST['otp_number'];
  $code = 0;
  $check_code = mysqli_query($db, "SELECT * FROM user_data WHERE code='$otp_number'");

  if(mysqli_num_rows($check_code) > 0){
    $update_otp = mysqli_query($db, "UPDATE user_data SET code='$code' WHERE code='$otp_number'");

    $_SESSION['number'] = $number;
    header("location: change_password.php");
    exit();

  }else{
    $errors['otp-error'] = "Please enter correct otp number!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>S-BVMKSMS SYSTEM</title>

  <link rel="icon" type="image/png" href="images/S-BVMK ICON.png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="fontawesome-free/css/all.css">
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="css/adminlte.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body class="hold-transition login-page logn-body">
<div class="login-box">
  <div class="card">
    <div class="card-body login-card-body">
    <?php
        if(count($errors) > 0){
            ?>
            <div class="alert alert-danger text-center">
                <?php
                foreach($errors as $showerror){
                    echo $showerror;
                }
                ?>
            </div>
            <?php
        }
      ?>
      <h4 class="text-center text-uppercase">Code verification</h4>
      <form action="user_otp.php" method="post">
        <div class="input-group my-3">
          <input type="number" class="form-control" name="otp_number" placeholder="Enter otp number">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fa-solid fa-hashtag primary"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12 pt-3">
            <button type="submit" class="btn btn-block login-button" name="otp">Submit</button>
          </div>
        </div>
      </form>
      <p class="mt-4 text-center">
        <a href="login.php">Back to Login</a>
      </p>
    </div>
  </div>
</div>
<?php
include "bottom_body.php";
?>