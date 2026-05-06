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
                <a href="index.php" class="b-color">Home</a> - All Visitors List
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
                <h3 class="card-title">All Vistors</h3>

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
                    <th>First Name</th>
                    <th>Middle Initial</th>
                    <th>Last Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Phone No</th>
                    <th>Address</th>
                    <th>Appointment</th>
                    <th>Date & Time</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $roll = 1;
                      $visitorsdata = mysqli_query($db, "SELECT * FROM tbl_visitors");
                      while($row = mysqli_fetch_assoc($visitorsdata)){
                    ?>
                  <tr>
                    <td><?php echo $roll++; ?></td>
                    <td><?php echo $row['fname'];?></td>
                    <td><?php echo $row['mname'];?></td>
                    <td><?php echo $row['lname'];?></td>
                    <td><?php echo $row['gender'];?></td>
                    <td><?php echo $row['date_birth'];?></td>
                    <td><?php echo $row['phone_no'];?></td>
                    <td><?php echo $row['address'];?></td>
                    <td><?php echo $row['appointment'];?></td>
                    <td><?php echo $row['date'];?></td>
                    <td>
                      <a href="all_visitor_show.php?visitor_id=<?php echo $row['id'];?>" class="button_eye"><i class="fa-solid fa-eye"></i></a>
                      <a href="all_visitor_edit.php?id=<?php echo $row['id'];?>" class="button_pen-to-square"><i class="fa-solid fa-pen-to-square"></i></a>
                      <a href="#" data-id="<?php echo $row['id']; ?>" data-photo="<?php echo $row['photo']; ?>" data-status="Visitor" class="button_trash" id="delete_dp"><i class="fa-solid fa-trash"></i></a>
                    </td>
                  </tr>
                  <?php
                    }
                  ?>
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>Roll</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Phone No</th>
                    <th>Address</th>
                    <th>Appointment</th>
                    <th>Date & Time</th>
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