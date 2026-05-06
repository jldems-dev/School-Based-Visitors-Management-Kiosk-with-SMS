<?php
include "functions.php";

$number = $_SESSION['number'];

if($number == false){
  header('Location: login.php');
}
if(isset($_POST['chg_password'])){

  $n_password = $_POST['n_password'];
  $c_password = $_POST['c_password'];

  if($n_password != $c_password){
    $errors['password-error'] = "New password & Confirm password don't match!";
  }else{
    $get_data = mysqli_query($db, "SELECT * FROM user_data WHERE phone_no='$number'");
    $row_gd = mysqli_fetch_assoc($get_data);
    $user_id = $row_gd['id'];
    $newvalue = md5($c_password);
    $update_user = mysqli_query($db, "UPDATE user_login SET `password`='$newvalue' WHERE id_no='$user_id'");
   
    session_unset($number);
    header("location: change_password_msg.php");
    exit();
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
      <h4 class="text-center text-uppercase">Change New Password</h4>
      <form action="change_password.php" method="post">
        <div class="input-group my-3">
          <input type="password" class="form-control" name="n_password" placeholder="New Password">
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="c_password" placeholder="Confirm Password">
        </div>
        <div class="row">
          <div class="col-12 pt-3">
            <button type="submit" class="btn btn-block login-button" name="chg_password">Conitnue</button>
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