<?php
include "body.php";

$visitor_id = $_GET['visitor_id'];

$visitor_show = mysqli_query($db,"SELECT * FROM tbl_visitors WHERE id = $visitor_id");
$row_visitor = mysqli_fetch_assoc($visitor_show);

$mname = substr($row_visitor['mname'], 0, 1);
$v_date = date("Y-m-d",strtotime($row_visitor['date']));
$v_time = date("h:i:s A",strtotime($row_visitor['date']));
  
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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <!-- Default box -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"><?php echo $row_visitor['fname']." ".$mname.". ".$row_visitor['lname'];?></h3>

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
                  <div class="col-md-3 pt-3">
                    <img alt="Profile" class="table-avatar" src="visitor_photo/<?php echo $row_visitor['photo'];?>" width="250px" height="250px">
                  </div>
                  <div class="col-md-3 ">
                    <div class="pt-3 show_info">
                      <p>Name:</p>
                      <p>Gender</p>
                      <p>Day of Birth: </p>
                      <p>Phone Number: </p>
                      <p>Address: </p>
                      <p>Name of Person to Meet :</p>
                      <p>Appointment Purpose: </p>
                      <p>Date: </p>
                      <p>Time: </p>
                    </div>
                  </div>
                  <div class="col-md-3 ">
                    <div class="pt-3 show_value">
                      <p><?php echo $row_visitor['fname']." ".$mname.". ".$row_visitor['lname'];?></p>
                      <p><?php echo $row_visitor['gender'];?></p>
                      <p><?php echo $row_visitor['date_birth'];?></p>
                      <p><?php echo $row_visitor['phone_no'];?></p>
                      <p><?php echo $row_visitor['address'];?></p>
                      <p><?php echo $row_visitor['name_person'];?></p>
                      <p><?php echo $row_visitor['appointment'];?></p>
                      <p><?php echo $v_date;?></p>
                      <p><?php echo $v_time;?></p>
                    </div>
                  </div>
                </div>
                <div class="card-btn pt-5">
                  <button class="btn pr-color-btn" onclick="location.href='all_csav_employee_edit.php?id=<?php echo $employee_id;?>'" >Edit</button>
                  <button class="btn sc-color-btn" onclick="location.href='all_visitor.php'">Back</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<?php
 include "footer.php";
 ?>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<?php
include "bottom_body.php";
?>
