<?php
include "body.php";

if(isset($_POST['delete-all'])){
  if(isset($_POST['select'])){
    $select_all = $_POST['select'];
    foreach($select_all as $value){

        $delete_all = mysqli_query($db, "DELETE FROM sms_sent WHERE id='$value'");

        if($delete_all){

       $icon = "success";
       $msg = "Delete Selected Sent Successful!";
       $location = "location.href = 'visitor_send_list.php";
       
       include_once "message.php";
        }
    }
  }
}
if(isset($_POST['search_btn'])){

  $name = $_POST['search'];
  $sms_sent_data = mysqli_query($db, "SELECT * FROM sms_sent WHERE name LIKE '%$name%'");

}else{
  $sms_sent_data = mysqli_query($db, "SELECT * FROM sms_sent");
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Send List
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row" >
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Send Message List</label>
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
                      <button type="button" class="btn btn-default" id="delete-sent-sms" name="delete-all">
                        <i class="far fa-trash-alt"></i>
                      </button>
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default" onclick="location.href='visitor_send_list.php'">
                        <i class="fas fa-sync-alt"></i>
                      </button>
                    </div>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default" onclick="location.href='visitor_sms.php'">
                      <i class="fas fa-paper-plane"></i>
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
                    <thead>
                      <tr>
                        <th></th>
                        <th>To</th>
                        <th>Number</th>
                        <th>Message</th>
                        <th></th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if(mysqli_num_rows($sms_sent_data) > 0){

                      while($row_ssd = mysqli_fetch_assoc($sms_sent_data)){

                      ?>
                    <tr>
                      <td>
                        <div class="icheck-primary">
                          <input type="checkbox" class="checked" name="select[]" id="select[]" value="<?php echo $row_ssd['id'];?>">
                          <label for="check1"></label>
                        </div>
                      </td>
                      <td><?php echo $row_ssd['name'];?></td>
                      <td><?php echo $row_ssd['number'];?></td>
                      <td class="mailbox-subject"><b>Admin</b> - <?php echo $row_ssd['message'];?>
                      </td>
                      <td class="mailbox-date"><?php echo Time_Convert($row_ssd['date']);?></td>
                      <td>
                        <a href="#" data-toggle="modal" data-target="#viewsendsms"  class="button_eye" 
                        data-name="<?php echo $row_ssd['name'];?>"
                        data-number="<?php echo $row_ssd['number'];?>"
                        data-message="<?php echo $row_ssd['message'];?>"
                        data-from="<?php echo $row_ssd['froms'];?>">
                        <i class="fa-solid fa-eye"></i></a>
                      </td>
                    </tr>
                    <?php 
                      }
                    }else{
                      echo  "<td class='text-center' colspan='6'>Name Not Found!</td>";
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
  <div class="modal fade" id="viewsendsms" tabindex="-1" role="dialog" aria-labelledby="viewsendsms" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">Message</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="">To</label>
                <input class="form-control" id="name" disabled>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="">Number</label>
                <input class="form-control" id="number" disabled>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="">From</label>
                <input class="form-control" id="from" disabled>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <label >Message</label>
                <textarea id="message" cols="30" rows="5" class="form-control" disabled></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
