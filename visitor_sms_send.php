<?php

include "body.php";

$name = $_GET['name'];
$number = $_GET['number'];

if(isset($_POST['view_sched'])){

  if(!empty($_POST['employee_no'])){
    $employee_no = $_POST['employee_no'];

    $employee_date_sched = mysqli_query($db, "SELECT * FROM employee_schedule WHERE employee_id='$employee_no'");
    $employee_data_view = mysqli_query($db, "SELECT * FROM employee WHERE id_no=' $employee_no'");
    $row_edv = mysqli_fetch_assoc($employee_data_view);
  }else{
    $employee_date_sched = "Empty";
  }
 
}else{
  $employee_date_sched = "Empty";
}
if(isset($_POST['send_visitor'])){
  send_visitor($_POST['from'], $_POST['number'], $_POST['name'], $_POST['message']);
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Send Message
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row" >
          <div class="col-3" >
            <div class="card">
              <div class="card-header">
                <label class="card-title">Vacant Schedule</label>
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
                <form action="" method="post">
                  <label for="">Select Employee</label>
                  <div class="btn-group">
                    <select name="employee_no" id="employee_no" class="form-control" style="width: 220px;">
                    <option disabled selected>Select Employee</option>
                      <?php
                      $employee_data = mysqli_query($db,"SELECT * FROM employee");

                      while($row_d = mysqli_fetch_assoc($employee_data)){
                      ?>
                      <option value="<?php echo $row_d['id_no'];?>"><?php echo $row_d['fname']." ".$row_d['mname'].". ".$row_d['lname']; ?></option>
                      <?php
                      }
                      ?>
                    </select>
                  <button type="submit" name="view_sched" class="btn btn-default"><i class="fas fa-eye"></i></button>
                </div>
                </form>
                <div class="col-12 pt-4">
                  <div class="table-responsive">
                    <p class="text-center py-4"><?php  if($employee_date_sched != "Empty"){echo $row_edv['fname']." ".$row_edv['mname'].". ".$row_edv['lname']; }?></p>
                    <table class="table text-center">
                      <thead>
                        <tr>
                          <th><i class="fas fa-calendar-alt"></i></th>
                          <th><i class="fas fa-clock"></i></th>
                        </tr>
                      </thead>
                      <?php
                      if($employee_date_sched != "Empty"){
                        if(mysqli_num_rows($employee_date_sched) > 0){
                          while($row_eds = mysqli_fetch_assoc($employee_date_sched)){
                      ?>
                      <tbody>
                        <tr>
                          <td><?php echo $row_eds['day'];?></td>
                          <td><?php echo $row_eds['time'];?></td>
                        </tr>
                      </tbody>
                      <?php
                          }
                      }else{
                        echo "<td>Empty</td>";
                        echo "<td>Empty</td>";
                      }
                      }else{
                        echo "<td>Select</td>";
                        echo "<td>Select</td>";
                      }
                      ?>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-9">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Send Message</label>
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
                <form action="" method="post">
                  <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>To</label>
                          <input type="text" class="form-control" name="name" value="<?php echo $name;?>" style="pointer-events:none;">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>Number</label>
                          <input type="number" class="form-control" name="number" value="<?php echo $number;?>" style="pointer-events:none;">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label>From</label>
                          <input type="text" class="form-control" name="from" value="CSAV HR">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="d-block">Message</label>
                          <textarea name="message" id="message" cols="60" rows="5" required></textarea>
                        </div>
                      </div>
                    </div>
                    <div class="card-btn">
                      <button type="submit" class="btn pr-color-btn" id="send_visitor" name="send_visitor" >Send</button>
                      <button type="button" class="btn sc-color-btn" onclick="location.href='visitor_sms.php'" >Back</button>
                    </div>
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
