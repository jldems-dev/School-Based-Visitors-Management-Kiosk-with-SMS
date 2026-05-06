<?php
include "body.php";

if(isset($_POST['save_visitor'])){
  add_visitor($_POST['fname'], $_POST['mname'], $_POST['lname'], $_POST['gender'], $_POST['date_birth'],
   $_POST['phone_no'], $_POST['address'], $_POST['person'], $_POST['appoint_purpose'], $_POST['appointment_ext']);
   
}
if(isset($_POST['reset_visitor'])){
  echo "<script>window.location.href='add_visitor.php'</script>";
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Add New Visitors
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Visitors Form</label>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                    <i class="fas fa-times icon-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <form action="add_visitor.php" method="post" enctype="multipart/form-data">
                  <div class="form-title">
                    <label>Visitors Information</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>First Name</label>
                          <input type="text" class="form-control" id="fname" name="fname" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Middle Name</label>
                          <input type="text" class="form-control" id="mname" name="mname" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Last Name</label>
                          <input type="text" class="form-control" id="lname" name="lname" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Gender</label>
                          <select class="form-control select2" style="width: 100%;" id="gender" name="gender" required>
                            <option selected="selected">Please Select Gender</option>
                            <option>Male</option>
                            <option>Female</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Date Of Birth</label>
                          <input type="date" class="form-control" id="date_birth" name="date_birth" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Phone No</label>
                          <input type="number" class="form-control" id="phone_no" name="phone_no" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Address</label>
                          <input type="text" class="form-control" id="address" name="address" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Name of Person to Meet</label>
                          <select class="form-control select2" style="width: 100%;" id="person" name="person" required>
                            <option selected="selected">Please Select Person</option>
                            <option>Visit</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Appointment Purpose</label>
                          <select class="form-control select2" style="width: 100%;" id="appoint_purpose" name="appoint_purpose" required>
                            <option selected="selected">Please Select Appointment Purpose</option>
                            <option>Visit</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>.</label>
                          <textarea class="form-control" rows="3" placeholder="Enter ..." id="appointment_ext" name="appointment_ext"></textarea>
                        </div>
                      </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="save_visitor" name="save_visitor" >Save</button>
                    <button type="submit" class="btn sc-color-btn" id="reset_visitor" name="reset_visitor" formnovalidate>Reset</button>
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
