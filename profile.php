<?php
include "body.php";

$user_data = mysqli_query($db, "SELECT * FROM user_data WHERE id='$id_no'");
$row_ud = mysqli_fetch_assoc($user_data);
$user_data_chck = mysqli_query($db, "SELECT * FROM user_login WHERE id='$user_id'");
$row_udc = mysqli_fetch_assoc($user_data_chck);

$password = str_repeat("*",strlen($row_udc['password']));

?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Profile Setting
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">User Profile</label>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 pt-3">
                    <img alt="Profile" class="table-avatar" src="employee_photo/<?php echo $row_ud['photo'];?>" width="256px">
                  </div>
                  <div class="col-md-3 ">
                    <div class="pt-3 show_info">
                      <p>ID No:</p>
                      <p>Name:</p>
                      <p>Position: </p>
                      <p>Gender</p>
                      <p>Day of Birth: </p>
                      <p>Email: </p>
                      <p>Phone Number: </p>
                      <p>Address: </p>
                      <p><hr></p>
                      <p>Username: </p>
                      <p>Password: </p>
                    </div>
                  </div>
                  <div class="col-md-3 ">
                    <div class="pt-3 show_value">
                      <p><?php echo $row_ud['id_no'];?></p>
                      <p><?php echo $row_ud['fname']." ".$row_ud['mname'].". ".$row_ud['lname'];?></p>
                      <p><?php echo $row_ud['position'];?></p>
                      <p><?php echo $row_ud['gender'];?></p>
                      <p><?php echo $row_ud['date_birth'];?></p>
                      <p><?php echo $row_ud['email'];?></p>
                      <p><?php echo $row_ud['phone_no'];?></p>
                      <p><?php echo $row_ud['address'];?></p>
                      <p><hr></p>
                      <p><?php echo $row_udc['username'];?></p>
                      <p><?php echo $password;?></p>
                    </div>
                  </div>
                </div>
                <div class="card-btn">
                  <button class="btn pr-color-btn" onclick="location.href='profile_settings.php'" >Edit</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
<?php
 include "footer.php";
?>
  <aside class="control-sidebar control-sidebar-dark">
  </aside>
</div>
<?php
include "bottom_body.php";
?>
