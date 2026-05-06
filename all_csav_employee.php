<?php
include "body.php";
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - All Department & Offices List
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
                <h3 class="card-title">All Department & Offices</h3>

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
                  <thead>
                  <tr>
                    <th>Roll</th>
                    <th>ID No.</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Work Status</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Email</th>
                    <th>Phone No</th>
                    <th>Department Office</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php

                    $count = 1;
                      $employeedata = mysqli_query($db, "SELECT * FROM employee");

                      while($row = mysqli_fetch_assoc($employeedata)){
                    ?>
                  <tr>
                    <td><?php echo $count++;?></td>
                    <td><?php echo $row['id_no'];?></td>
                    <td><img alt="Profile" class="table-avatar" src="employee_photo/<?php echo $row['photo'];?>" width="32px"></td>
                    <td><?php echo $row['fname']." ".$row['lname'];?></td>
                    <td><?php echo $row['position'];?></td>
                    <td><?php echo $row['work_status'];?></td>
                    <td><?php echo $row['gender'];?></td>
                    <td><?php echo $row['date_birth'];?></td>
                    <td><?php echo $row['email'];?></td>
                    <td><?php echo $row['phone_no'];?></td>
                    <td><?php echo $row['dp_office'];?></td>
                    <td>
                      <a href="all_csav_employee_show.php?employee_id=<?php echo $row['id'];?>" class="button_eye"><i class="fa-solid fa-eye"></i></a>
                      <a href="all_csav_employee_edit.php?id=<?php echo $row['id'];?>" class="button_pen-to-square"><i class="fa-solid fa-pen-to-square"></i></a>
                      <a href="#" data-id="<?php echo $row['id'];?>" data-photo="<?php echo $row['photo'];?>" data-schedid="<?php echo $row['id_no'];?>" data-status="Employee" class="button_trash" id="delete_employee"><i class="fa-solid fa-trash"></i></a>
                    </td>
                  </tr>
                  <?php
                    }
                  ?>
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>Roll</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Work Status</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Email</th>
                    <th>Phone No</th>
                    <th>Address</th>
                    <th>Department Office</th>
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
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