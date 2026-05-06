<?php
include "body.php";

if (isset($_POST['save_dp'])) {

  if (isset($_POST['dp_name']) != "" && isset($_POST['dp_coordinator']) != "") {

    $all_dp_of = mysqli_query($db, "SELECT * FROM tbl_dp_office WHERE name= '" . $_POST['dp_name'] . "' AND head = '" . $_POST['dp_coordinator'] . "'");

    if (mysqli_num_rows($all_dp_of) > 0) {

      $icon = 'warning';
      $msg = 'Department already exists.';
      $location = "location.href = 'add_department.php'";

      message($icon, $msg, $location);
    } else {
      add_dp($_POST['dp_name'], $_POST['dp_coordinator']);
    }
  }else{
    $icon = 'error';
    $msg = 'Please complete the department form...!';
    $location = "location.href = 'add_department.php'";

    message($icon, $msg, $location);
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
              <a href="index.php" class="b-color">Home</a> - Add New Department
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
          <div class="card">
            <div class="card-header">
              <label class="card-title">Department Form</label>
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
              <form action="add_department.php" method="post" enctype="multipart/form-data">
                <div class="form-title">
                  <label>Department Information</label>
                  <div class="divider"></div>
                </div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Department Name</label>
                      <input type="text" class="form-control" id="dp_name" name="dp_name" placeholder="Information Technology" required>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Department Coordinator</label>
                      <select class="form-control select2" style="width: 100%;" id="dp_coordinator" name="dp_coordinator" required>
                        <option selected disabled>Please Select Coordinator</option>
                        <?php
                        $employee_data = mysqli_query($db, "SELECT * FROM employee WHERE position='Coordinator'");

                        while ($row_ed = mysqli_fetch_assoc($employee_data)) {
                        ?>
                          <option value="<?php echo $row_ed['fname'] . " " . $row_ed['lname']; ?>"><?php echo $row_ed['fname'] . " " . $row_ed['lname']; ?></option>
                        <?php
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Department Photo</label>
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="file_input" id="file_input" required>
                        <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-btn">
                  <button type="submit" class="btn pr-color-btn" id="save_dp" name="save_dp">Save</button>
                  <button class="btn sc-color-btn" onclick="location.href='add_department.php'">Reset</button>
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