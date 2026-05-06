<?php
include "body.php";

$user_data = mysqli_query($db, "SELECT * FROM user_data WHERE id='$id_no'");
$row_ud = mysqli_fetch_assoc($user_data);

if(isset($_POST['save_admin'])){
  edit_admin_data($_POST['e_id'], $_POST['fname'],$_POST['mname'], $_POST['lname'],
   $_POST['position'], $_POST['gender'], $_POST['date_birth'], $_POST['email'],
    $_POST['phone_no'], $_POST['address'], $_POST['id_no']);
}
if(isset($_POST['save_admin_photo'])){
  edit_admin_photo($_POST['id_no'], $_POST['e_id']);
}
if(isset($_POST['save_password'])){

  $user_data_chck = mysqli_query($db, "SELECT * FROM user_login WHERE id='$user_id'");

  $row_udc = mysqli_fetch_assoc($user_data_chck);

  if($row_udc['password'] == md5($_POST['old_pass'])){
    if($_POST['new_pass'] == $_POST['re_new_pass']){
      edit_admin_pass($_POST['new_pass'], $_POST['userid']);
    }else{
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
        icon: 'error',
        title: 'New Password and Retype New Password do not match!'
      }).then((result) => {
        location.href = 'profile_settings.php';
      })
    });
  </script>";
    }
     
  }else{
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
        icon: 'error',
        title: 'Invalid Old Password!'
      }).then((result) => {
        location.href = 'profile_settings.php';
      })
    });
  </script>";
  }
}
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

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-3 col-md-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Profile Photo</label>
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
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="col-md-12 pb-4 text-center"> 
                    <img src="employee_photo/<?php echo $row_ud['photo'];?>" alt="" width="50%">
                    <span>Profile Photo</span>
                  </div>
                  <div class="col-md-12">
                    <label class="text-center">Upload Photo (512 x 512px)</label>
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="file_input" id="file_input" required>
                        <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                      </div>
                  </div>
                  <div class="card-btn pt-5">
                    <button type="submit" class="btn pr-color-btn" id="save_admin_photo" name="save_admin_photo" >Save</button>
                    <input type="hidden" id="id_no" name="id_no" value="<?php echo $id_no; ?>">
                    <input type="hidden" id="e_id" name="e_id" value="<?php echo $row_ud['id_no']?>">
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-lg-6 col-md-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Profile Settings</label>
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
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="row">
                      <div class="col-md-4">
                        <div class="form-group" >
                          <label>ID No</label>
                          <input type="number" class="form-control" id="e_id" name="e_id" value="<?php echo $row_ud['id_no']?>" required>
                        </div>
                      </div>
                      <div class="col-md-9"></div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>First Name</label>
                          <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $row_ud['fname']?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Middle Initial</label>
                          <input type="text" class="form-control" id="mname" name="mname" value="<?php echo $row_ud['mname']?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Last Name</label>
                          <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $row_ud['lname']?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Position</label>
                          <select class="form-control select2" style="width: 100%;" id="position" name="position" required>
                            <option selected><?php echo $row_ud['position']?></option>
                            <option>Coordinator</option>
                            <option>Program Heads</option>
                            <option>Officers</option>
                            <option>HR</option>
                            <option>Faculty</option>
                            <option>Utility</option>
                            <option>Security Guard</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Gender</label>
                          <select class="form-control select2" style="width: 100%;" id="gender" name="gender" required>
                            <option selected="selected"><?php echo $row_ud['gender']?></option>
                            <option value="fa fa-address-card">&#xf2bb; Male</option>
                            <option>Female</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Date Of Birth</label>
                          <input type="date" class="form-control" id="date_birth" name="date_birth" value="<?php echo $row_ud['date_birth']?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>E-mail</label>
                          <input type="email" class="form-control" id="email" name="email" value="<?php echo $row_ud['email']?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Phone No</label>
                          <input type="number" class="form-control" id="phone_no" name="phone_no" value="<?php echo $row_ud['phone_no']?>" required>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Address</label>
                          <input type="text" class="form-control" id="address" name="address" value="<?php echo $row_ud['address']?>" required>
                        </div>
                      </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="save_admin" name="save_admin" >Save</button>
                    <input type="hidden" id="id_no" name="id_no" value="<?php echo $id_no; ?>">
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Profile Password</label>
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
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group" >
                        <label>Old Password</label>
                        <input type="password" class="form-control" id="old_pass" name="old_pass" required>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>New Password</label>
                        <input type="password" class="form-control" id="new_pass" name="new_pass" required>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Retype New Password</label>
                        <input type="password" class="form-control" id="re_new_pass" name="re_new_pass" required>
                      </div>
                    </div>
                  </div>
                  <div class="card-btn pt-5">
                    <button type="submit" class="btn pr-color-btn" id="save_password" name="save_password" >Save</button>
                    <input type="hidden" id="userid" name="userid" value="<?php echo $user_id; ?>">
                  </div>
                </form>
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
