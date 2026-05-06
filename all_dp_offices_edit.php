<?php
include "body.php";

if(isset($_GET['type']) && isset($_GET['id'])){

  $type = $_GET['type'];
  $dp_office_id = $_GET['id'];

  $dp_office_data = mysqli_query($db, "SELECT * FROM tbl_dp_office WHERE id=$dp_office_id");
  $row_dp_office = mysqli_fetch_assoc($dp_office_data);
}
if(isset($_POST['save_dp_office'])){
 edit_dp_office($_POST['dp_name'], $_POST['dp_coordinator'], $_POST['photo'], $_POST['dp_office_id'], $_POST['type']);
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Edit <?php echo $type; ?>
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
                <label class="card-title"><?php echo $type; ?> Edit Form</label>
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
                <form action="all_dp_offices_edit.php" method="post" enctype="multipart/form-data">
                  <div class="form-title">
                    <label><?php echo $type; ?> Information</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Department Name</label>
                        <input type="text" class="form-control" id="dp_name" name="dp_name" value="<?php echo $row_dp_office['name'];?>">
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Department Coordinator</label>
                        <select class="form-control select2" style="width: 100%;" id="dp_coordinator" name="dp_coordinator" required>
                          <option selected><?php echo $row_dp_office['head'];?></option>
                          <?php
                          if($type == "Department"){
                            $newtype = "Coordinator";
                          }else{
                            $newtype = "Head Office";
                          }
                          
                          $employee_data = mysqli_query($db, "SELECT * FROM employee WHERE position='$newtype'");

                          while ($row_ed = mysqli_fetch_assoc($employee_data)) {
                          ?>
                          <option value="<?php echo $row_ed['fname']." ".$row_ed['lname'];?>"><?php echo $row_ed['fname']." ".$row_ed['lname'];?></option>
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
                          <input type="file" class="custom-file-input" name="file_input" id="file_input" value="<?php echo $row_dp_office['status'];?>">
                          <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="save_dp_office" name="save_dp_office" >Save</button>
                    <button type="button" class="btn sc-color-btn" onclick="location.href='all_dp_offices.php'">Back</button>
                    <input type="hidden" id="photo" name="photo" value="<?php echo $row_dp_office['photo']; ?>">
                    <input type="hidden" id="dp_office_id" name="dp_office_id" value="<?php echo $dp_office_id; ?>">
                    <input type="hidden" id="type" name="type" value="<?php echo $type; ?>">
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

if(isset($_GET['msg'])){
?>
<script>
  $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
  });
    Toast.fire({
      icon: 'success',
      title: 'Update Successful'
    })
  });
  
</script>
<?php
}
?>