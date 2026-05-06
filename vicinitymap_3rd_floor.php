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
                <a href="index.php" class="b-color">Home</a> - Vicinity Map
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-4" >
            <div class="card">
              <div class="card-header">
                <label class="card-title">Edit Label</label>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <form action="add_department.php" method="post" enctype="multipart/form-data">
                  <div class="form-title">
                    <label>Label Information</label>
                    <div class="divider"></div>
                  </div>
                  <div class="row">
                  <table class="table">
                    <thead>
                    <tr>
                      <th>Roll</th>
                      <th>Name</th>
                      <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                      <?php
                        for($i=1; $i <= 9; $i++){

                          $dp_office_data = mysqli_query($db,"SELECT * FROM tbl_dp_office");
                          $room_data = mysqli_query($db,"SELECT * FROM tbl_rooms");

                          $input_date = mysqli_query($db, "SELECT * FROM label");
                        ?>
                      <tr>
                        <td style="font-size:16px;"><?php echo "C".$i; ?></td>
                        <td style="vertical-align: middle;">
                          <select id="<?php echo "C".$i; ?>" data-name="<?php echo "C".$i; ?>" class="form-control C" style="width: 100%;" >
                            <option value="" selected disabled>
                            <?php 
                            while($row_id = mysqli_fetch_array($input_date)){
                              if($row_id['roll'] == "C".$i){
                              echo $row_id['name'];
                              }
                              }
                              ?>
                            </option>
                            <?php
                            while($row_dpod = mysqli_fetch_array($dp_office_data)){
                            ?>
                            <option value="<?php echo $row_dpod['id'];?>" style="text-transform:uppercase"><?php echo $row_dpod['name'];?></option>
                            <?php
                            }
                            while($row_rd = mysqli_fetch_array($room_data)){
                            ?>
                            <option value="<?php echo $row_rd['id'];?>"><?php echo $row_rd['name'];?></option>
                            <?php
                            }
                            ?>
                          </select>
                        </td>
                        <td style="vertical-align: middle;"><a href="#" data-id="<?php echo "C".$i;?>" data-status="<?php echo "C".$i;?>" class="button_trash" id="delete_cl_map" ><i class="fa-solid fa-trash"></i></a></td>
                      </tr>
                      <?php
                        }
                      ?>
                    </tbody>
                  </table>
                  </div>
                </form>
              </div>
            </div>
            <button class="btn pr-color-btn" style="display: block; width: 100%;" onclick="location.href='vicinitymap.php'">Back</button>
          </div>
          <div class="col-8">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Vicinity Map of College CSAV</label>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-title">
                  <label>3RD Floor</label>
                  <div class="divider"></div>
                </div>
                <div class="row" style="background-color: #E6E6E6; margin-top: 50px">
                  <div class="vmap" >
                    <img src="images/csav_3rd_floor.svg" alt="">
                    <div class="location" style="top: 58.5%; left: 62%;">
                      <a href="vicinitymap_4th_floor.php"><i class="fas fa-arrow-up"></i></a>
                    </div>
                    <div class="location" style="top: 58.5%; left: 64.7%;">
                      <a href="vicinitymap_2nd_floor.php"><i class="fas fa-arrow-down"></i></a>
                    </div>
                    <div class="location" style="top:77.4%; left: 78%;">
                      <a href="vicinitymap_4th_floor.php"><i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="location" style="top:78.6%; left: 78%;">
                      <a href="vicinitymap_2nd_floor.php"><i class="fas fa-arrow-left"></i></a>
                    </div>
                    <div class="location stair3" style="top:10%; left: 78%;">
                      <a href="vicinitymap_4th_floor.php"><i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="location stair3" style="top:11.3%; left: 78%;">
                      <a href="vicinitymap_2nd_floor.php"><i class="fas fa-arrow-left"></i></a>
                    </div>
                    <?php include "label_include/3rd_label.php";?>
                    <div class="location left" style="top: 73%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C1)){echo "icon_circle";}elseif($status_C1 == "Department"){echo "text-orange";}elseif($status_C1 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C1)){echo "images/no_photo.jpg";}else{echo $photo_C1;}?>" alt="" width="50%">
                        <h3><?php if(empty($C1)){echo "C1";}else{echo $C1;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 65%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C2)){echo "icon_circle";}elseif($status_C2 == "Department"){echo "text-orange";}elseif($status_C2 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C2)){echo "images/no_photo.jpg";}else{echo $photo_C2;}?>" alt="" width="50%">
                        <h3><?php if(empty($C2)){echo "C2";}else{echo $C2;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 56.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C3)){echo "icon_circle";}elseif($status_C3 == "Department"){echo "text-orange";}elseif($status_C3 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C3)){echo "images/no_photo.jpg";}else{echo $photo_C3;}?>" alt="" width="50%">
                        <h3><?php if(empty($C3)){echo "C3";}else{echo $C3;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 43.2%; left: 81%;">
                      <i class="fas fa-restroom text-red"></i>
                    </div>
                    <div class="location left" style="top: 48.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C4)){echo "icon_circle";}elseif($status_C4 == "Department"){echo "text-orange";}elseif($status_C4 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C4)){echo "images/no_photo.jpg";}else{echo $photo_C4;}?>" alt="" width="50%">
                        <h3><?php if(empty($C4)){echo "C4";}else{echo $C4;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 39%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C5)){echo "icon_circle";}elseif($status_C5 == "Department"){echo "text-orange";}elseif($status_C5 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C5)){echo "images/no_photo.jpg";}else{echo $photo_C5;}?>" alt="" width="50%">
                        <h3><?php if(empty($C5)){echo "C5";}else{echo $C5;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 33%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C6)){echo "icon_circle";}elseif($status_C6 == "Department"){echo "text-orange";}elseif($status_C6 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C6)){echo "images/no_photo.jpg";}else{echo $photo_C6;}?>" alt="" width="50%">
                        <h3><?php if(empty($C6)){echo "C6";}else{echo $C6;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 26.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C7)){echo "icon_circle";}elseif($status_C7 == "Department"){echo "text-orange";}elseif($status_C7 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C7)){echo "images/no_photo.jpg";}else{echo $photo_C7;}?>" alt="" width="50%">
                        <h3><?php if(empty($C7)){echo "C7";}else{echo $C7;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 20.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C8)){echo "icon_circle";}elseif($status_C8 == "Department"){echo "text-orange";}elseif($status_C8 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C8)){echo "images/no_photo.jpg";}else{echo $photo_C8;}?>" alt="" width="50%">
                        <h3><?php if(empty($C8)){echo "C8";}else{echo $C8;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 15%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_C9)){echo "icon_circle";}elseif($status_C9 == "Department"){echo "text-orange";}elseif($status_C9 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_C9)){echo "images/no_photo.jpg";}else{echo $photo_C9;}?>" alt="" width="50%">
                        <h3><?php if(empty($C9)){echo "C9";}else{echo $C9;}?></h3>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-btn">
                  <button type="submit" class="btn pr-color-btn-ground" onclick="location.href='vicinitymap_ground.php'">Ground</button>
                  <button type="submit" class="btn pr-color-btn-2nd"  onclick="location.href='vicinitymap_2nd_floor.php'">2nd Floor</button>
                  <button type="submit" class="btn pr-color-btn-3rd"  onclick="location.href='vicinitymap_3rd_floor.php'">3rd Floor</button>
                  <button type="submit" class="btn pr-color-btn-4th"  onclick="location.href='vicinitymap_4th_floor.php'">4th Floor</button>
                </div>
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
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>
<?php
include "bottom_body.php";
?>
<script type="text/javascript">

var Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});

$(document).ready(function() {

$('select.C').on('change', function() {
  var val = "3rd Floor";
var labelid = $(this).data("name");
var value = $(this).val();

$.ajax({
    type: "POST",
    url: "label_include/insert_label.php",
    data: {value:value, labelid:labelid, val:val},
    success: function(data)
    {
      if(data == "warning1"){
        Toast.fire({
          icon: 'warning',
          title: 'Roll Already Selected Value'
        }).then((result) => {
          location.href = 'vicinitymap_3rd_floor.php';
        });
       }else if(data == "warning2"){
        Toast.fire({
          icon: 'warning',
          title: 'Name Already Selected'
        }).then((result) => {
          location.href = 'vicinitymap_3rd_floor.php';
        });
       }else{
        location.href = 'vicinitymap_3rd_floor.php';
       }
    } 
    }); 
}); 
});
</script>