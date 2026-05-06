<?php
include "body.php";

if (isset($_POST['save_office'])) {

  if (isset($_POST['office_name']) != "" && isset($_POST['head_office']) != "") {

    $all_dp_of = mysqli_query($db, "SELECT * FROM tbl_dp_office WHERE name= '" . $_POST['office_name'] . "' AND head = '" . $_POST['head_office'] . "'");

    if (mysqli_num_rows($all_dp_of) > 0) {

      $icon = 'warning';
      $msg = 'Office already exists.';
      $location = "location.href = 'add_offices.php'";

      message($icon, $msg, $location);
    } else {
      add_office($_POST['office_name'], $_POST['head_office']);
    }
  } else {
    $icon = 'error';
    $msg = 'Please complete the office form...!';
    $location = "location.href = 'add_offices.php'";

    message($icon, $msg, $location);
  }
}
if (isset($_POST['reset_office'])) {
  echo "<script>window.location.href='add_offices.php'</script>";
}
?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="index.php" class="b-color">Home</a> - Add New Office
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
              <label class="card-title">Office Form</label>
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
              <form action="add_offices.php" method="post" enctype="multipart/form-data">
                <div class="form-title">
                  <label>Office Information</label>
                  <div class="divider"></div>
                </div>
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Office Name</label>
                      <input type="text" class="form-control" id="office_name" name="office_name" placeholder="Registrar" required>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Program Heads</label>
                      <select class="form-control" style="width: 100%;" id="head_office" name="head_office" required>
                        <option selected disabled>Please Select Program Heads</option>
                        <?php
                        $employee_data = mysqli_query($db, "SELECT * FROM employee WHERE position='Program Heads'");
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
                      <label>Office Photo</label>
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="file_input" id="file_input" required>
                        <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-btn">
                  <button type="submit" class="btn pr-color-btn" id="save_office" name="save_office">Save</button>
                  <button type="submit" class="btn sc-color-btn" id="reset_office" name="reset_office" formnovalidate>Reset</button>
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