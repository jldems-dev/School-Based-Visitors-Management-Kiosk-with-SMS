<?php
include "config.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $msg = '';

    $userlogin = mysqli_query($db,"SELECT * FROM user_login WHERE username='$username' AND `password`='$password'");
    if(mysqli_num_rows($userlogin) > 0){
	
        $row = mysqli_fetch_array($userlogin);

        $_SESSION['userid'] = $row['id'];
        $_SESSION['id_no'] = $row['id_no'];

        header('location: index.php'); 

    }else{
		$error = 'Invalid Username & Password';
    }
}
if(isset( $_SESSION['userid'])){
	header('location: index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>S-BVMKSMS SYSTEM</title>

  <link rel="icon" type="image/png" href="images/S-BVMK ICON.png">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="fontawesome-free/css/all.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="css/adminlte.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body class="hold-transition login-page logn-body">
<div class="login-box">
  <div class="card">
    <div class="card-body login-card-body">
		<div class="login-logo">
			<a href="login.php"><img src="images/S-BVMK ICON.png" alt="" width="100px"></a>
		</div>
      <p class="login-box-msg">Login to your account.</p>
      <?php
      if (isset($error)) {
      ?>
        <div class="alert alert-danger text-center">
          <?php echo $error; ?>
        </div>
      <?php
        unset($error);
      }
      ?>
      <form action="login.php" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" id="username" name="username" placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope primary"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" id="password" name="password" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock primary"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12 pt-3">
            <button type="submit" class="btn btn-block login-button" id="login" name="login">Login</button>
          </div>
        </div>
      </form>

      <p class="mt-4 text-center">
        <a href="forgot_password.php">I forgot my password</a>
      </p>
    </div>
  </div>
</div>
<?php
include "bottom_body.php";
?>