<?php
include "body.php";

if(isset($_GET['id'])){

  $rooms_id = $_GET['id'];

  $rooms_data = mysqli_query($db, "SELECT * FROM tbl_rooms WHERE id=$rooms_id");
  $row_rd = mysqli_fetch_assoc($rooms_data);
}
if(isset($_POST['save_room'])){
 edit_rooms($_POST['room_name'], $_POST['photo'], $_POST['room_id']);
}
if(isset($_POST['back'])){
  echo "<script>window.location.href='all_rooms.php'</script>";
}
?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - Edit Room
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
                <label class="card-title">Room Edit Form</label>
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
                <form action="all_rooms_edit.php" method="post" enctype="multipart/form-data">
                  <div class="form-title">
                    <label>Room Information</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Room Name</label>
                        <input type="text" class="form-control" id="room_name" name="room_name" value="<?php echo $row_rd['name'];?>">
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Room Photo</label>
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" name="file_input" id="file_input" value="<?php echo $row_rd['status'];?>">
                          <label class="custom-file-label" for="exampleInputFile">No file choosen</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-btn">
                    <button type="submit" class="btn pr-color-btn" id="save_room" name="save_room" >Save</button>
                    <button type="submit" class="btn sc-color-btn" id="back" name="back" formnovalidate>Back</button>
                    <input type="hidden" id="photo" name="photo" value="<?php echo $row_rd['photo']; ?>">
                    <input type="hidden" id="room_id" name="room_id" value="<?php echo $rooms_id; ?>">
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

if(isset($_GET['msg']) == 'Message'){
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