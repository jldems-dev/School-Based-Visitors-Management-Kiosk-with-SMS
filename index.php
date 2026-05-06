<?php
include "body.php";

$department = mysqli_query($db, "SELECT * FROM tbl_dp_office");
$row_dp = mysqli_num_rows($department);

$csav_employee = mysqli_query($db, "SELECT * FROM employee");
$row_csav_em = mysqli_num_rows($csav_employee);

$visitor = mysqli_query($db, "SELECT * FROM tbl_visitors");
$row_visitor = mysqli_num_rows($visitor);

$logs = mysqli_query($db, "SELECT * FROM logs");
$row_logs = mysqli_num_rows($logs);

?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="b-color">Home</a></li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-3 col-md-12">
          <a class="nae-css" href="all_dp_offices.php">
            <div class="small-box">
              <div class="inner">
                <i class="fa-solid fa-building d-icon" style="color: #8BC34A;"></i><span style="font-size: 27px; font-family: 'Poppins';"> DEPARTMENT</span>
                <hr>
                <p class="d-value"><?php echo $row_dp; ?></p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-12">
          <a class="nae-css" href="all_csav_employee.php">
            <div class="small-box">
              <div class="inner">
                <i class="fa-solid fa-chalkboard-user d-icon" style="color: #1E88E5;"></i><span style="font-size: 27px; font-family: 'Poppins';"> CSAV EMPLOYEE</span>
                <hr>
                <p class="d-value"><?php echo $row_csav_em; ?></p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-12">
          <a class="nae-css" href="all_visitor.php">
            <div class="small-box">
              <div class="inner">
                <i class="fa-solid fa-clipboard d-icon" style="color: #FDCD05;"></i><span style="font-size: 27px; font-family: 'Poppins';"> VISITOR</span>
                <hr>
                <p class="d-value"><?php echo $row_visitor; ?></p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-12">
          <a class="nae-css" href="logs.php">
            <div class="small-box">
              <div class="inner">
                <i class="fas fa-file-alt d-icon" style="color: #00BCD4;"></i><span style="font-size: 27px; font-family: 'Poppins';"> LOGS</span>
                <hr>
                <p class="d-value"><?php echo $row_logs; ?></p>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">New Added Employee</h3>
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
              <?php

              $cedate = mysqli_query($db, "SELECT * FROM employee order by date DESC LIMIT 4");
              if (mysqli_num_rows($cedate) != 0) {
                while ($row_cedate = mysqli_fetch_assoc($cedate)) {
              ?>
                  <div class="profile-dashboard">
                    <div>
                      <img src="employee_photo/<?php echo $row_cedate['photo']; ?>" alt="profile" class="img-circle elevation-1 image" width="50px" height="50px">
                    </div>
                    <span><b><a class="nae-css" href="all_csav_employee_show.php?employee_id=<?php echo $row_cedate['id']; ?>"><?php echo $row_cedate['lname'] . ', ' . $row_cedate['fname']; ?></a></b></span>
                    <small style="font-size: 10px; "><?php echo $row_cedate['position']; ?></small>
                  </div>
              <?php
                }
              } else {
                echo "<span>-----Empty Employee-----</span>";
              }
              ?>
            </div>
            <div class="card-footer text-center">
              <a href="all_csav_employee.php" class="secondary">See All Employee</a>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Recient Activities</h3>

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
              <table id="mytable" class="table table-striped">
                <tbody>
                  <?php
                  $logdate = mysqli_query($db, "SELECT * FROM logs order by date DESC LIMIT 6");

                  if (mysqli_num_rows($logdate) != 0) {

                    while ($row_logdate = mysqli_fetch_assoc($logdate)) {
                      if ($row_logdate['log_type'] == "visitor") {
                        $output = ' <span><b>Visitor: </b></span>';
                        $output1 = '<span class="badge badge-success">Fill Up Form</span>';
                        $output2 = '<span>' . $row_logdate['subject'] . '</span>';
                      }
                      if ($row_logdate['log_type'] == "add") {
                        $output = '<span><b>Admin: </b></span>';
                        $output1 = '<span class="badge badge-primary">Add</span>';
                        $output2 = '<span>' . $row_logdate['subject'] . '</span>';
                      } elseif ($row_logdate['log_type'] == "edit") {
                        $output = '<span><b>Admin: </b></span>';
                        $output1 = '<span class="badge badge-warning">Edit</span>';
                        $output2 = '<span>' . $row_logdate['subject'] . '</span>';
                      } elseif ($row_logdate['log_type'] == "send") {

                        $output = '<span><b>Admin: </b></span>';
                        $output1 = '<span class="badge badge-info">Send</span>';
                        $output2 = '<span>' . $row_logdate['subject'] . '</span>';
                      }
                  ?>
                      <tr>
                        <td><?php echo $output; ?></td>
                        <td><?php echo $output1; ?></td>
                        <td><?php echo $output2; ?></td>
                      </tr>
                  <?php
                    }
                  } else {
                    echo "<tr><td class='text-center'>------Empty Activities-----</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer text-center">
              <a href="logs.php" class="secondary">See All Activities</a>
            </div>
          </div>
        </div>

        <div class="col-lg-6 col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">CSAV MAP</h3>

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
              <iframe class="w-100" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3917.7774385506636!2d123.07310801469232!3d10.904511859798465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33af2d2bbd72337f%3A0x377e78750d5407d7!2sColegio%20De%20Sta.%20Ana%20De%20Victorias!5e0!3m2!1sen!2sph!4v1671716389444!5m2!1sen!2sph" frameborder="0" style="height: 457px; border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
            </div>
            <div class="card-footer text-center">
              <a href="vicinitymap.php" class="secondary">See Vicinity Map of the School</a>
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