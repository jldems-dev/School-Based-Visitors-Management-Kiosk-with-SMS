<?php
include "body.php";

if(isset($_GET['id'])){

  $visitor_id = $_GET['id'];

  $visitor_data = mysqli_query($db, "SELECT * FROM tbl_visitors WHERE id=$visitor_id");
  $row_visitor_data = mysqli_fetch_assoc($visitor_data);

}

if(isset($_POST['edit_visitor'])){
edit_visitor($_POST['visitor_id'], $_POST['fname'], $_POST['mname'], $_POST['lname'], $_POST['gender'], $_POST['date_birth'],
$_POST['phone_no'], $_POST['address'], $_POST['appoint_purpose'], $_POST['name_person']);
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Edit Visitor Records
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
                <label class="card-title">Visitor Edit Form</label>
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
                    <label>Visitor Information</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>First Name</label>
                          <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $row_visitor_data['fname'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                      <div class="form-group">
                        <label>Middle Initial</label>
                        <select class="form-control select2" style="width: 100%;" name="mname" required>
                          <option selected="selected"><?php echo $row_visitor_data['mname'];?></option>
                          <?php
                          foreach( range('A', 'Z') as $elements) {
                            echo "<option>$elements</option>";
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>Last Name</label>
                          <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $row_visitor_data['lname'];?>">
                        </div>
                      </div>
                      <div class="col-md-4">
                      <div class="form-group">
                        <label>Gender</label>
                        <select class="form-control select2" style="width: 100%;" name="gender" required>
                          <option selected="selected"><?php echo $row_visitor_data['gender'];?></option>
                          <option>Male</option>
                          <option>Female</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Date Of Birth</label>
                        <input type="date" class="form-control" name="date_birth" value="<?php echo $row_visitor_data['date_birth'];?>" required>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Phone No</label>
                        <input type="number" class="form-control" name="phone_no" value="<?php echo $row_visitor_data['phone_no'];?>" onkeypress="limitKeypress(event,this.value,11)" required>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control text-capitalize" name="address" value="<?php echo $row_visitor_data['address'];?>" required>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Name of Person to Meet</label>
                        <select class="form-control select2" style="width: 100%;" name="name_person" required>
                          <option selected="selected"><?php echo $row_visitor_data['name_person'];?></option>
                          <?php
                          $employee_data = mysqli_query($db, "SELECT * FROM employee");
                          while($row_ed = mysqli_fetch_assoc($employee_data)){
                          ?>
                          <option value="<?php echo $row_ed['id']; ?>"><?php echo $row_ed['fname'].' '.$row_ed['mname'].'. '.$row_ed['lname'];?></option>
                          <?php
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Purpose to Visit</label>
                        <select class="form-control select2" style="width: 100%;" id="appoint_purpose" name="appoint_purpose" required>
                          <option selected="selected"><?php echo $row_visitor_data['appointment'];?></option>
                          <option>Personal</option>
                          <option>Educational Purpose</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="edit_visitor" name="edit_visitor" >Save</button>
                    <button type="button" class="btn sc-color-btn" onclick="location.href='all_visitor.php'">Back</button>
                    <input type="hidden" id="visitor_id" name="visitor_id" value="<?php echo $visitor_id; ?>">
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
