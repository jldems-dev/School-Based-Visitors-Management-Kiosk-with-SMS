<?php
include "user_body.php";

date_default_timezone_set("Asia/Manila");

$date = date("Y-m-d");

if(isset($_POST['save_visitor'])){

  include "user_bottom_body.php";

  if($_POST['file_input'] == ""){

    echo"
    <script language='javascript'>
    Swal.fire({
      position: 'center',
      icon: 'error',
      title: 'You Need To Take A Picture',
      showConfirmButton: false,
      timer: 1500
    }).then( () => {
      location.href = 'visitor.php'
    })</script>";

  }else{

     add_user_visitor($_POST['fname'], $_POST['mname'], $_POST['lname'], $_POST['gender'], $_POST['date_birth'],
    $_POST['phone_no'], $_POST['address'], $_POST['appoint_purpose'], $_POST['person']);
    }
}
?>
  <section class="content-visitor">
    <div class="container-fluid">
      <div class="row card-visitor">
        <div class="col-lg-8">
          <div class="section-panel">
              <h1>VISITOR'S FORM</h1>
              <p>Welcome to this page! Here, you can find a visitor's form which will help you get the information you need in order to complete your visit. </p>
          </div>
          <div class="card">
            <div class="card-body pt-0">
              <form action="visitor.php" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12 profile-img">
                      <div id="response">
                        <img src="../images/avatar.png" alt="Avatar">
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>First Name</label>
                        <input type="text" class="form-control text-capitalize" name="fname" placeholder="John" required>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Middle Initial</label>
                        <select class="form-control select2" style="width: 100%;" name="mname" required>
                          <option selected="selected">Please Select Initial</option>
                          <?php
                          foreach( range('A', 'Z') as $elements) {
                            echo "<option>$elements</option>";
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" class="form-control text-capitalize" name="lname" placeholder="Doe" required>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Gender</label>
                        <select class="form-control select2" style="width: 100%;" name="gender" required>
                          <option selected="selected">Please Select Gender</option>
                          <option>Male</option>
                          <option>Female</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Date Of Birth</label>
                        <input type="date" class="form-control" name="date_birth" required>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Phone No</label>
                        <input type="number" class="form-control" name="phone_no" placeholder="09000000000" onkeypress="limitKeypress(event,this.value,11)" required>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control text-capitalize" name="address" placeholder="Victorias City" required>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Name of Person to Meet</label>
                        <select class="form-control select2" style="width: 100%;" name="person" required>
                          <option selected="selected">Please Select Person</option>
                          <?php
                          $employee_data = mysqli_query($db, "SELECT * FROM employee");
                          while($row_ed = mysqli_fetch_assoc($employee_data)){
                          ?>
                          <option value="<?php echo $row_ed['id']; ?>"><?php echo $row_ed['fname'].' '.$row_ed['mname'].'. '.$row_ed['lname'];?></option>
                          <?php
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Purpose to Visit</label>
                        <select class="form-control select2" style="width: 100%;" id="appoint_purpose" name="appoint_purpose" required>
                          <option selected="selected">Please Select Purpose</option>
                          <option>Personal</option>
                          <option>Educational Purpose</option>
                        </select>
                      </div>
                    </div>
                </div>
                <div class="card-btn">
                  <button type="submit" class="btn pr-color-btn" id="save_visitor" name="save_visitor">Save</button>
                  <button type="button" class="btn sc-color-btn camera" data-toggle="modal" data-target="#modal-cam" id="tap">Take a Photo</button>
                  <button type="button" class="btn th-color-btn" data-toggle="modal" data-target="#modal-info">Info</button>
                  <input type="hidden" name="file_input" id="file_input" class="image-tag">
                </div>
              </form>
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
            <p>To view the vicinity map, please make sure to complete all required fields in the form. This includes your name, email address, and any other relevant information that may be required. Once you have filled out all of the necessary fields, you will be able to view the map.&hellip;</p>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="modal-cam">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <i class="fas fa-camera secondary" style="font-size: 24px;"></i>
            <button type="button" class="close icon-times" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <div class="row text-center">
                  <div class="col-md-12">
                      <div id="web_cam" style="margin-left: 80px; border-radius: 10px;"></div>
                      <br/>
                      <input type="button" class=" close-modal btn secondary-bg text-white " value="Take Snapshot" onClick="take_snapshot()" data-dismiss="modal" aria-label="Close">
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php
include "user_bottom_body.php";
?>
