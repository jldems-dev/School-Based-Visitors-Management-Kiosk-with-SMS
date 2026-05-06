<?php
include "body.php";

if(isset($_GET['id'])){

  $csav_employee_id = $_GET['id'];

  $csav_data = mysqli_query($db, "SELECT * FROM employee WHERE id=$csav_employee_id");
  $row_csav_data = mysqli_fetch_assoc($csav_data);

}

if(isset($_POST['edit_csavemployee'])){
edit_employee($_POST['e_id'], $_POST['photo'], $_POST['fname'], $_POST['lname'], $_POST['position'], 
  $_POST['work_status'], $_POST['gender'], $_POST['date_birth'], $_POST['email'],
  $_POST['phone_no'],$_POST['address'],$_POST['dp_office'], $_POST['employee_id']);
}

if(isset($_POST['save_sched'])){

  if($_POST['day1'] && $_POST['time1'] && $_POST['time2']){
    $day1 = "input1";
  }

  $emploee_sched_data = mysqli_query($db, "SELECT * FROM employee_schedule WHERE employee_id='".$_POST['e_id']."'");
 
  if(mysqli_num_rows($emploee_sched_data) > 0){
    while($ro2_esd = mysqli_fetch_assoc($emploee_sched_data)){

      switch($ro2_esd['status']){
        case "Input1":
          $input1 = true;
          break;
        case "Input2":
          $input2 = true;
          break;
        case "Input3":
          $input3 = true;
          break;
        case "Input4":
          $input4 = true;
          break;
        default:
      exit;
      }
    }
  }
    if(isset($input1)){
      edit_employee_sched($_POST['e_id'], $_POST['day1'], $_POST['time1'], $_POST['time2'], $_POST['employee_id']);
    }else{
      if(!empty($_POST['day1']) && !empty($_POST['time1']) && !empty($_POST['time2'])){
        add_employee_sched($_POST['e_id'], $_POST['day1'], $_POST['time1'], $_POST['time2']);
      }
    }
    if(isset($input2)){
      edit_employee_sched1($_POST['e_id'], $_POST['day2'],$_POST['time3'], $_POST['time4'], $_POST['e_id']);
    }else{
      if(!empty($_POST['day2']) && !empty($_POST['time3']) && !empty($_POST['time4'])){
        add_employee_sched1($_POST['e_id'], $_POST['day2'],$_POST['time3'], $_POST['time4']);
      }
    } 
    if(isset($input3)){
      edit_employee_sched2($_POST['e_id'], $_POST['day3'],$_POST['time5'], $_POST['time6'], $_POST['e_id']);
    }else{
      if(!empty($_POST['day3']) && !empty($_POST['time5']) && !empty($_POST['time6'])){
        add_employee_sched2($_POST['e_id'], $_POST['day3'],$_POST['time5'], $_POST['time6']);
      }
    }
    if(isset($input4)){
      edit_employee_sched3($_POST['e_id'], $_POST['day4'],$_POST['time7'], $_POST['time8'], $_POST['e_id']);
    }else{
      if(!empty($_POST['day4']) && !empty($_POST['time7']) && !empty($_POST['time8'])){
        add_employee_sched3($_POST['e_id'], $_POST['day4'],$_POST['time7'], $_POST['time8']);
      }
    }
}
if(isset($_POST['update_photo'])){
  upload_photo($_POST['employee_id'], $_POST['e_id']);
}
if(isset($_POST['minus1'])){
  minus1($_POST['e_id']);
}
if(isset($_POST['minus2'])){
  minus2($_POST['e_id']);
}
if(isset($_POST['minus3'])){
  minus3($_POST['e_id']);
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Edit CSAV Employee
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
          <div class="col-5">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Profile Photo</label>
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
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="row">
                    <div class="col-md-12 text-center"> 
                      <img src="employee_photo/<?php echo $row_csav_data['photo']; ?>" alt="" width="100px">
                      <span>Profile Photo</span>
                    </div>
                    <div class="col-md-12 pt-5">
                      <label>Upload Photo (512 x 512)</label>
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" name="file_input" id="file_input" required>
                          <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                        </div>
                    </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="update_photo" name="update_photo" >Save</button>
                    <input type="hidden" id="e_id" name="e_id" value="<?php echo $row_csav_data['id_no']; ?>">
                    <input type="hidden" id="employee_id" name="employee_id" value="<?php echo $csav_employee_id; ?>">
                  </div>
                </form>
              </div>
            </div>
            <div class="card">
              <div class="card-header">
                <label class="card-title">Vacant Schedule Edit Form</label>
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
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="form-title">
                    <label>CSAV Employee Vacant Schedule</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                    <?php
                   
                      $employee_sched1 = mysqli_query($db,"SELECT * FROM employee_schedule WHERE employee_id = '".$row_csav_data['id_no']."' AND status='Input1'");
                      $employee_sched2 = mysqli_query($db,"SELECT * FROM employee_schedule WHERE employee_id = '".$row_csav_data['id_no']."' AND status='Input2'");
                      $employee_sched3 = mysqli_query($db,"SELECT * FROM employee_schedule WHERE employee_id = '".$row_csav_data['id_no']."' AND status='Input3'");
                      $employee_sched4 = mysqli_query($db,"SELECT * FROM employee_schedule WHERE employee_id = '".$row_csav_data['id_no']."' AND status='Input4'");
                      
                        if($row_es1 = mysqli_fetch_assoc($employee_sched1)){
                          $day1 = $row_es1['day'];
                          $time1 = $row_es1['time'];
                          $time2 = $row_es1['time_to'];
                          $value = "display: none;";
                          $type = "text";
                        }else{
                          $day1 = "";
                          $time1 = "";
                          $time2 = "";
                          $value = "display: block;";
                          $type = "time";
                        }
                        if($row_es2 = mysqli_fetch_assoc($employee_sched2)){
                          $day2 = $row_es2['day'];
                          $time3 = $row_es2['time'];
                          $time4 = $row_es2['time_to'];
                          $value1 = "display: none;";
                          $display2 = "display: block;";
                          $type2 = "text";
                        }else{
                          $value = "display: block;";
                          $day2 = "";
                          $time3 = "";
                          $time4 = "";
                          $display2 = "display: none;";
                          $type2 = "time";
                        }
                        if($row_es3 = mysqli_fetch_assoc($employee_sched3)){

                          $day3 = $row_es3['day'];
                          $time5 = $row_es3['time'];
                          $time6 = $row_es3['time_to'];
                          $value2 = "display: none;";
                          $display3 = "display: block;";
                          $type3 = "text";
                        }else{
                          $value1 = "display: bloc;";
                          $display3 = "display: none;";
                          $day3 = "";
                          $time5 = "";
                          $time6 = "";
                          $type3 = "time";
                        }
                        if($row_es4 = mysqli_fetch_assoc($employee_sched4)){
                          $day4 = $row_es4['day'];
                          $time7 = $row_es4['time'];
                          $time8 = $row_es4['time_to'];
                          $value3 = "display: none;";
                          $display4 = "display: block;";
                          $type4 = "text";
                        }else{
                          $value2 = "display: block;";
                          $display4 = "display: none;";
                          $day4 = "";
                          $time7 = "";
                          $time8 = "";
                          $type4 = "time";
                        }
                    ?>
                    <!-- input 1 -->
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Day</label>
                        <select class="form-control select2" style="width: 100%;" id="day1" name="day1">
                          <option selected><?php echo $day1;?></option>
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
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Time</label>
                        <input type="<?php echo $type;?>" class="form-control" id="time1" name="time1" value="<?php echo $time1;?>">
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>To</label>
                        <input type="<?php echo $type;?>" class="form-control" id="time2" name="time2" value="<?php echo $time2;?>">
                      </div>
                    </div>
                    <div class="col-md-3" style="margin-top: 33px; <?php echo $value; ?>" id="button1">
                        <button type="button" id="toggle1" class="btn secondary-bg text-white"><i class="fas fa-plus"></i></button>
                    </div>
                    <!-- input 1 End -->

                    <!-- input 2 -->
                    <div class="col-lg-12" style="<?php echo $display2; ?> width: 100%;" id="show1">
                      <div class="row">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label> </label>
                            <select class="form-control select2" id="day2" name="day2">
                              <option selected="selected"><?php echo $day2;?></option>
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
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label> </label>
                            <input type="<?php echo $type2;?>" class="form-control" id="time3" name="time3" value="<?php echo $time3;?>">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label> </label>
                            <input type="<?php echo $type2;?>" class="form-control" id="time4" name="time4" value="<?php echo $time4;?>">
                          </div>
                        </div>
                        <div class="col-md-3" style="margin-top: 24px; width: 100%; <?php echo $value1;?>" id="button2">
                            <button type="button" id="toggle2" class="btn secondary-bg text-white"><i class="fas fa-plus"></i></button>
                            <button type="submit" id="minus1" name="minus1" class="btn secondary-bg text-white"><i class="fas fa-minus"></i></button>
                        </div>
                      </div>
                    </div>
                    <!-- input 2 End -->

                    <!-- input 3 -->
                    <div class="col-lg-12" style="<?php echo $display3; ?> width: 100%;" id="show2">
                      <div class="row">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label> </label>
                            <select class="form-control select2" id="day3" name="day3">
                              <option selected="selected"><?php echo $day3;?></option>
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
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label> </label>
                            <input type="<?php echo $type3;?>" class="form-control" id="time5" name="time5" value="<?php echo $time5;?>">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label> </label>
                            <input type="<?php echo $type3;?>" class="form-control" id="time6" name="time6" value="<?php echo $time6;?>">
                          </div>
                        </div>
                        <div class="col-md-3" style="margin-top: 24px; <?php echo $value2;?>" id="button3">
                            <button type="button" id="toggle3" class="btn secondary-bg text-white"><i class="fas fa-plus"></i></button>
                            <button type="submit" id="minus2" name="minus2" class="btn secondary-bg text-white"><i class="fas fa-minus"></i></button>
                        </div>
                      </div>
                    </div>
                    <!-- input 3 End -->

                    <!-- input 4 -->
                    <div class="col-lg-12" style="display: none; width: 100%; <?php echo $display4; ?>" id="show3">
                      <div class="row">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label> </label>
                            <select class="form-control select2" id="day4" name="day4">
                              <option selected="selected"><?php echo $day4;?></option>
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
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label> </label>
                            <input type="<?php echo $type4;?>" class="form-control" id="time7" name="time7" value="<?php echo $time7;?>">
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="form-group">
                            <label> </label>
                            <input type="<?php echo $type4;?>" class="form-control" id="time8" name="time8" value="<?php echo $time8;?>">
                          </div>
                        </div>
                        <div class="col-md-3" style="margin-top: 24px; <?php echo $value3;?>">
                            <button type="submit" id="minus3" name="minus3" class="btn secondary-bg text-white"><i class="fas fa-minus"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="save_sched" name="save_sched" >Save</button>
                    <input type="hidden" id="e_id" name="e_id" value="<?php echo $row_csav_data['id_no']; ?>">
                    <input type="hidden" id="employee_id" name="employee_id" value="<?php echo $csav_employee_id; ?>">
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="col-7">
            <div class="card">
              <div class="card-header">
                <label class="card-title">CSAV Employee Edit Form</label>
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
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="form-title">
                    <label>CSAV Employee Information</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>ID No</label>
                          <input type="number" class="form-control" id="e_id" name="e_id" value="<?php echo $row_csav_data['id_no'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>First Name</label>
                          <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $row_csav_data['fname'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Last Name</label>
                          <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $row_csav_data['lname'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Position</label>
                          <select class="form-control select2" style="width: 100%;" id="position" name="position" required>
                            <option selected="selected"><?php echo $row_csav_data['position'];?></option>
                            <option>Department Coordinator</option>
                            <option>Faculty</option>
                            <option>Utility</option>
                            <option>Security Guard</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Work Status</label>
                          <select class="form-control select2" style="width: 100%;" id="work_status" name="work_status" required>
                            <option selected="selected"><?php echo $row_csav_data['work_status'];?></option>
                            <option>Full Time</option>
                            <option>Part time</option>
                            <option>Regular</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Gender</label>
                          <select class="form-control select2" style="width: 100%;" id="gender" name="gender" required>
                            <option selected="selected"><?php echo $row_csav_data['gender'];?></option>
                            <option>Male</option>
                            <option>Female</option>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Date Of Birth</label>
                          <input type="date" class="form-control" id="date_birth" name="date_birth" value="<?php echo $row_csav_data['date_birth']; ?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>E-mail</label>
                          <input type="email" class="form-control" id="email" name="email" value="<?php echo $row_csav_data['email']; ?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Phone No</label>
                          <input type="number" class="form-control" id="phone_no" name="phone_no" value="<?php echo $row_csav_data['phone_no'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Address</label>
                          <input type="text" class="form-control" id="address" name="address" value="<?php echo $row_csav_data['address'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Department or Office</label>
                          <select class="form-control select2" style="width: 100%;" id="dp_office" name="dp_office" >
                            <option selected="selected"><?php echo $row_csav_data['dp_office'];?></option>
                            <option>None</option>
                            <option>IT Department</option>
                          </select>
                        </div>
                      </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="edit_csavemployee" name="edit_csavemployee" >Save</button>
                    <button type="button" class="btn sc-color-btn" onclick="location.href='all_csav_employee.php'">Back</button>
                    <input type="hidden" id="photo" name="photo" value="<?php echo $row_csav_data['photo']; ?>">
                    <input type="hidden" id="employee_id" name="employee_id" value="<?php echo $csav_employee_id; ?>">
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
<?php include "bottom_body.php";?>
