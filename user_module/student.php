<?php
include "../functions.php";

date_default_timezone_set("Asia/Manila");

$date = date("Y-m-d");

  if(isset($_POST['login'])){
    header("location: student_home.php");
  }
?>
<?php
include "user_body.php";
?>
  <section class="content-visitor">
    <div class="container-fluid">
      <div class="card-visitor">
        <div class="col-lg-8">
          <div class="section-panel">
              <h1>STUDENT LOGIN FORM</h1>
              <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. </p>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="card">
                <div class="card-body">
                  <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-title">
                      <label>LOGIN</label>
                      <div class="divider"></div>
                    </div>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label>ID No</label>
                          <input type="number" class="form-control" id="id_no" name="id_no" required>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label>Password</label>
                          <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <a href="">Forgot Password?</a>
                      </div>
                    </div>
                    <div class="card-btn">
                      <button type="submit" class="btn pr-color-btn" id="login" name="login" >Login</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="card primary-bg">
                <div class="card-body">
                  <img class="student-login-card" src="../images/student_login_img.png" alt="">
                </div>
              </div>
            </div>
          </div>
          <div class="cards-back">
            <div class="cards" onclick="location.href='userpanel.php'">
              <div class="card_image"> <img src="../images/previous.png" /> </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="modal-info">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <i class="fas fa-info-circle" style="color: #54B4D3; font-size: 24px;"></i>
            <button type="button" class="close icon-times" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.&hellip;</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php
include "user_bottom_body.php";
?>
