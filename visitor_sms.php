<?php
include "body.php";

if(isset($_POST['search_btn'])){

  $name = $_POST['search'];
  $sms_data = mysqli_query($db, "SELECT * FROM sms WHERE name LIKE '%$name%'");

}else{
  $sms_data = mysqli_query($db, "SELECT * FROM sms ORDER by id DESC");
}
if(isset($_POST['view_sched'])){
  if(!empty($_POST['employee_no'])){
    $employee_no = $_POST['employee_no'];

    $employee_date_sched = mysqli_query($db, "SELECT * FROM employee_schedule WHERE employee_id='$employee_no'");
    $employee_data_view = mysqli_query($db, "SELECT * FROM employee WHERE id_no=' $employee_no'");
    $row_edv = mysqli_fetch_assoc($employee_data_view);
  }else{
    
    $icon = "error";
    $msg = "Please Select Employee!";
    $location = "location.href = 'visitor_sms.php'";
    
    include_once "message.php";

    $employee_date_sched = "Empty";
  }
}else{
  $employee_date_sched = "Empty";
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - SMS
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row" >
          <div class="col-lg-3 col-md-12">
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
                    <table class="table">
                      <thead>
                        <tr>
                          <th>Name</th>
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
                          <td><?php  if($employee_date_sched != "Empty"){echo $row_edv['fname']." ".$row_edv['mname'].". ".$row_edv['lname']; }?></td>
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
          <div class="col-lg-9 col-md-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Visitors Message</label>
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
                  <div class="mailbox-controls">
                    <div class="btn-group">
                      <button class="btn btn-default"><input type="checkbox" class="checkboxs" onClick="toggle(this)"/></button>
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default" id="delete-all" name="delete-all">
                        <i class="far fa-trash-alt"></i>
                      </button>
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default" onclick="location.href='visitor_sms.php'">
                        <i class="fas fa-sync-alt"></i>
                      </button>
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default" onclick="location.href='visitor_send_list.php'">
                        <i class="fas fa-list-alt"></i>
                      </button>
                    </div>
                    <div class="btn-group">
                      <input type="search" class="form-control" size="20" id="search" name="search">
                      <button type="submit" class="btn search-btn"  id="search_btn" name="search_btn">
                      <i class="fas fa-search"></i>
                    </button>
                    </div>
                  </div>
                  <div class="table-responsive">
                  <table class="table table-striped">
                    <tbody>
                      <?php
                      if(mysqli_num_rows($sms_data) > 0){
                      while($row_sd = mysqli_fetch_assoc($sms_data)){
                        $time = date('H:i:s', strtotime($row_sd['date']));
                      ?>
                    <tr>
                      <td>
                        <div class="icheck-primary">
                          <input type="checkbox" class="checked" name="select[]" id="select[]" value="<?php echo $row_sd['id'];?>">
                          <label for="check1"></label>
                        </div>
                      </td>
                      <td class="mailbox-name text-capitalize" width="10%"><a href="#"><?php echo $row_sd['name'];?></a></td>
                      <td class="mailbox-subject" width="70%"><b>Visitor</b> - <?php echo $row_sd['message'];?>
                      </td>
                      <td class="mailbox-date" width="10%"><?php echo Time_Convert($time);?></td>
                      <td width="10%"><a href="visitor_sms_send.php?name=<?php  echo $row_sd['name'];?>&number=<?php echo $row_sd['number'];?>"><i class="fas fa-paper-plane secondary"></i></a></td>
                    </tr>
                    <?php 
                      }
                    }else{
                      echo  "<div class='pt-5 pl-2 text-left'>No SMS Found!</div>";
                    }
                    ?>
                    </tbody>
                  </table>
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
