<?php
include "body.php";

if(isset($_POST['save_csavemployee'])){

  $all_employee = mysqli_query($db, "SELECT * FROM employee WHERE id_no='".$_POST['e_id']."'");

  if(mysqli_num_rows($all_employee) > 0){

    $icon = 'warning';
    $msg = 'Employee already exists.';
    $location = "location.href = 'add_employee.php'";
    message($icon, $msg, $location);

  }else{

  add_employee($_POST['e_id'], $_POST['fname'], $_POST['mname'], $_POST['lname'], $_POST['position'], 
   $_POST['work_status'], $_POST['gender'], $_POST['date_birth'], $_POST['email'],
   $_POST['phone_no'],$_POST['address'],$_POST['dp_office']);
  

  if($_POST['day1'] == "Please Select" && $_POST['time1'] == "" && $_POST['time2'] == ""){
    exit();
    }else{
    add_employee_sched($_POST['e_id'], $_POST['day1'], $_POST['time1'], $_POST['time2']);
    }
  if($_POST['day2'] == "Please Select" && $_POST['time3'] == "" && $_POST['time4'] ==""){
    exit();
    }else{
    add_employee_sched1($_POST['e_id'], $_POST['day2'],$_POST['time3'], $_POST['time4']);
    }
  if($_POST['day3'] == "Please Select" && $_POST['time5'] == "" && $_POST['time6'] == ""){
    exit();
    }else{
    add_employee_sched2($_POST['e_id'], $_POST['day3'],$_POST['time5'], $_POST['time6']);
    }
  if($_POST['day4'] == "Please Select" && $_POST['time7'] == "" && $_POST['time8'] == ""){
    exit();
    }else{
    add_employee_sched3($_POST['e_id'], $_POST['day4'],$_POST['time7'], $_POST['time8']);
    }
  } 
}
if(isset($_POST['reset_csavemployee'])){
  echo "<script>window.location.href='add_employee.php'</script>";
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Add New CSAV Employee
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
                <label class="card-title">CSAV Employee Form</label>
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
                <form action="add_employee.php" method="post" enctype="multipart/form-data">
                  <div class="row">
                      <div class="form-title col-md-12 pt-5">
                        <label>Employee Information</label>
                        <div class="divider"></div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>ID No</label>
                          <input type="number" class="form-control" id="e_id" name="e_id" placeholder="xxx-xxx-xx" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>First Name</label>
                          <input type="text" class="form-control text-capitalize" id="fname" name="fname" placeholder="John" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Middle Initial</label>
                          <select class="form-control select2" style="width: 100%;" id="mname" name="mname" required>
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
                          <input type="text" class="form-control text-capitalize" id="lname" name="lname" placeholder="Doe" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Position</label>
                          <select class="form-control select2" style="width: 100%;" id="position" name="position" required>
                            <option selected disabled>Please Select Position</option>
                            <option>Coordinator</option>
                            <option>Program Heads</option>
                            <option>Officers</option>
                            <option>Faculty</option>
                            <option>Utility</option>
                            <option>Security Guard</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Work Status</label>
                          <select class="form-control select2" style="width: 100%;" id="work_status" name="work_status" required>
                            <option selected disabled>Please Work Status</option>
                            <option>Full Time</option>
                            <option>Part time</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Gender</label>
                          <select class="form-control select2" style="width: 100%;" id="gender" name="gender" required>
                            <option selected disabled>Please Select Gender</option>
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
                          <label>E-mail</label>
                          <input type="email" class="form-control" id="email" name="email" placeholder="johndoe@gmail.com" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Phone No</label>
                          <input type="number" class="form-control" id="phone_no" name="phone_no" placeholder="09000000000" onkeypress="limitKeypress(event,this.value,11)" required>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Address</label>
                          <select class="form-control select2" style="width: 100%;" id="address" name="address" required>
                            <option selected disabled>Please Select Address</option>
                            <option>Victorias City</option>
                            <option>Manapla</option>
                            <option>E.B Magalona</option>
                            <option>Cadiz City</option>
                            <option>Sagay City</option>
                            <option>Bacolod City</option>
                            <option>Escalante City</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group">
                          <label>Department or Office</label>
                          <select class="form-control select2" style="width: 100%;" id="dp_office" name="dp_office" required>
                            <option selected disabled>Please Select Department or Office</option>
                            <option>None</option>
                            <?php
                            $dp_of_data = mysqli_query($db, "SELECT * FROM tbl_dp_office");
                            while($row_dod = mysqli_fetch_assoc($dp_of_data)){
                            ?>
                            <option value="<?php echo $row_dod['name'];?>"><?php echo $row_dod['name'];?></option>
                            <?php
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-title mt-4 col-md-12 pt-5">
                        <label>Employee Profile Photo</label>
                        <div class="divider"></div>
                      </div>
                      <div class="col-md-3">
                        <label>Upload Photo (512 x 512)</label>
                          <div class="custom-file">
                            <input type="file" class="custom-file-input" name="file_input" id="file_input" required>
                            <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                          </div>
                      </div>
                      <div class="form-title mt-4 col-md-12 pt-5">
                        <label>Employee Vacant Schedule</label>
                        <div class="divider"></div>
                      </div>
                      <!-- input 1 -->
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>Day</label>
                          <select class="form-control select2" style="width: 100%;" id="day1" name="day1">
                            <option selected="selected">Please Select</option>
                            <option>M</option>
                            <option>T</option>
                            <option>W</option>
                            <option>TH</option>
                            <option>F</option>
                            <option>S</option>
                            <option>M-W-F</option>
                            <option>T-TH</option>
                            <option>S</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>Time</label>
                          <input type="time" class="form-control" id="time1" name="time1">
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group">
                          <label>To</label>
                          <input type="time" class="form-control" id="time2" name="time2">
                        </div>
                      </div>
                      <div class="col-md-3" style="margin-top: 33px;" id="button1">
                          <button type="button" id="toggle1" class="btn secondary-bg text-white"><i class="fas fa-plus"></i></button>
                      </div>
                      <!-- input 1 End -->

                      <!-- input 2 -->
                      <div class="col-lg-12" style="display: none; width: 100%;" id="show1">
                        <div class="row">
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label> </label>
                              <select class="form-control select2" id="day2" name="day2">
                                <option selected="selected">Please Select</option>
                                <option>M</option>
                                <option>T</option>
                                <option>W</option>
                                <option>TH</option>
                                <option>F</option>
                                <option>S</option>
                                <option>M-W-F</option>
                                <option>T-TH</option>
                                <option>S</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label> </label>
                              <input type="time" class="form-control" id="time3" name="time3">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group">
                              <label> </label>
                              <input type="time" class="form-control" id="time4" name="time4">
                            </div>
                          </div>
                          <div class="col-md-3" style="margin-top: 24px; width: 100%;" id="button2">
                              <button type="button" id="toggle2" class="btn secondary-bg text-white"><i class="fas fa-plus"></i></button>
                              <button type="button" id="minus1" class="btn secondary-bg text-white"><i class="fas fa-minus"></i></button>
                          </div>
                        </div>
                      </div>
                      <!-- input 2 End -->

                      <!-- input 3 -->
                      <div class="col-lg-12" style="display: none; width: 100%;" id="show2">
                        <div class="row">
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label> </label>
                              <select class="form-control select2" id="day3" name="day3">
                                <option selected="selected">Please Select</option>
                                <option>M</option>
                                <option>T</option>
                                <option>W</option>
                                <option>TH</option>
                                <option>F</option>
                                <option>S</option>
                                <option>M-W-F</option>
                                <option>T-TH</option>
                                <option>S</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label> </label>
                              <input type="time" class="form-control" id="time5" name="time5">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group">
                              <label> </label>
                              <input type="time" class="form-control" id="time6" name="time6">
                            </div>
                          </div>
                          <div class="col-md-3" style="margin-top: 24px;" id="button3">
                              <button type="button" id="toggle3" class="btn secondary-bg text-white"><i class="fas fa-plus"></i></button>
                              <button type="button" id="minus2" class="btn secondary-bg text-white"><i class="fas fa-minus"></i></button>
                          </div>
                        </div>
                      </div>
                      <!-- input 3 End -->

                      <!-- input 4 -->
                     <div class="col-lg-12" style="display: none; width: 100%;" id="show3">
                        <div class="row">
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label> </label>
                              <select class="form-control select2" id="day4" name="day4">
                                <option selected="selected">Please Select</option>
                                <option>M</option>
                                <option>T</option>
                                <option>W</option>
                                <option>TH</option>
                                <option>F</option>
                                <option>S</option>
                                <option>M-W-F</option>
                                <option>T-TH</option>
                                <option>S</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label> </label>
                              <input type="time" class="form-control" id="time7" name="time7">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group">
                              <label> </label>
                              <input type="time" class="form-control" id="time8" name="time8">
                            </div>
                          </div>
                          <div class="col-md-3" style="margin-top: 24px;">
                              <button type="button" id="minus3" class="btn secondary-bg text-white"><i class="fas fa-minus"></i></button>
                          </div>
                        </div>
                      </div>
                      <!-- input 4 End -->
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="save_csavemployee" name="save_csavemployee">Save</button>
                    <button type="submit" class="btn sc-color-btn" id="reset_csavemployee" name="reset_csavemployee" formnovalidate>Reset</button>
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