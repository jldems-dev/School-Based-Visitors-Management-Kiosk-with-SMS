<?php
include "body.php";

$employee_id = $_GET['employee_id'];

$employee_show = mysqli_query($db,"SELECT * FROM employee WHERE id = $employee_id");
$row_employee = mysqli_fetch_assoc($employee_show);

$employee_show_sched = mysqli_query($db,"SELECT * FROM employee_schedule WHERE employee_id = '".$row_employee['id_no']."'");
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Visitors Details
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
                <h3 class="card-title"><?php echo $row_employee['fname']." ".$row_employee['lname'];?></h3>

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
                <div class="row">
                  <div class="col-sm-3 pt-3">
                    <img alt="Profile" class="table-avatar" src="employee_photo/<?php echo $row_employee['photo'];?>" width="256px">
                  </div>
                  <div class="col-sm-3">
                    <div class="pt-3 show_info">
                      <p>Name:</p>
                      <p>Position: </p>
                      <p>Wrok Status: </p>
                      <p>Gender</p>
                      <p>Day of Birth: </p>
                      <p>Email: </p>
                      <p>Phone Number: </p>
                      <p>Address: </p>
                      <p>Department / Office:</p>
                      <p><hr></p>
                      <p>Vacant Schedule: </p>
                    </div>
                  </div>
                  <div class="col-sm-3">
                    <div class="pt-3 show_value">
                      <p><?php echo $row_employee['fname']." ".$row_employee['mname'].". ".$row_employee['lname'];?></p>
                      <p><?php echo $row_employee['position'];?></p>
                      <p><?php echo $row_employee['work_status'];?></p>
                      <p><?php echo $row_employee['gender'];?></p>
                      <p><?php echo $row_employee['date_birth'];?></p>
                      <p><?php echo $row_employee['email'];?></p>
                      <p><?php echo $row_employee['phone_no'];?></p>
                      <p><?php echo $row_employee['address'];?></p>
                      <p><?php echo $row_employee['dp_office'];?></p>
                      <p><hr></p>
                      <?php
                      if(mysqli_num_rows($employee_show_sched) > 0){
                       
                      }else{
                        echo "<p>No Vacant Schedule Found!</p>";
                      }
                      while($row_ess = mysqli_fetch_assoc($employee_show_sched)){
                      ?>
                      <p><?php echo $row_ess['day'].' '.$row_ess['time'].' - '.$row_ess['time_to'];?></p>
                      <?php
                        }
                      ?>
                    </div>
                  </div>
                </div>
                <div class="card-btn">
                  <button class="btn pr-color-btn" onclick="location.href='all_csav_employee_edit.php?id=<?php echo $employee_id;?>'" >Edit</button>
                  <button class="btn sc-color-btn" onclick="location.href='all_csav_employee.php'">Back</button>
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
