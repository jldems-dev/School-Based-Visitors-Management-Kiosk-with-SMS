<?php
include "functions.php";

$errors = array();

if(isset($_POST['enter_otp'])){
  
  $number = $_POST['number'];

  $get_user = mysqli_query($db, "SELECT * FROM user_data WHERE phone_no='$number'");

  if(mysqli_num_rows($get_user) > 0){

    $code = rand(999999, 111111);
    $message = "Your OTP for verification is $code";
    $insert_user = mysqli_query($db, "UPDATE user_data SET code='$code' WHERE phone_no='$number'");

    if($insert_user){
      send_sms("$number", "$message");
    }
  }else{
    $errors['number'] = "Invalid Phone Number!";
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
      <h4 class="text-center text-uppercase">Forgot Password</h4>
      <form action="forgot_password.php" method="post">
        <div class="input-group my-3">
          <input type="number" class="form-control" name="number" placeholder="Enter mobile number">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fa-solid fa-hashtag primary"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12 pt-3">
            <button type="submit" class="btn btn-block login-button" name="enter_otp">Conitnue</button>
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