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
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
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
                        for($i=1; $i <= 4; $i++){

                          $dp_office_data = mysqli_query($db,"SELECT * FROM tbl_dp_office");
                          $room_data = mysqli_query($db,"SELECT * FROM tbl_rooms");

                          $input_date = mysqli_query($db, "SELECT * FROM label");
                        ?>
                      <tr>
                        <td style="font-size:16px; vertical-align: middle"><?php echo "E".$i; ?></td>
                        <td style="vertical-align: middle;">
                            <select id="<?php echo "E".$i; ?>" data-name="<?php echo "E".$i; ?>" class="form-control E" style="width: 100%;">
                              <option value="" selected disabled>
                              <?php 
                              while($row_id = mysqli_fetch_array($input_date)){
                                if($row_id['roll'] == "E".$i){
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
                              while($row_rd = mysqli_fetch_array($room_data)) {
                              ?>
                              <option value="<?php echo $row_rd['id'];?>"><?php echo $row_rd['name'];?></option>
                              <?php
                              }
                              ?>
                            </select>
                        </td>
                        <td style="vertical-align: middle;"><a href="#" data-id="<?php echo "E".$i;?>" data-status="<?php echo "E".$i;?>" class="button_trash" id="delete_cl_map"><i class="fa-solid fa-trash"></i></a></td>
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
                <label class="card-title">Vicinity Map Intergrated School of CSAV</label>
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
                  <label>Intergrated School Office</label>
                  <div class="divider"></div>
                </div>
                <div class="row" style="background-color: #E6E6E6; margin-top: 50px">
                  <div class="vmap" >
                    <img src="images/csav_is_ground.jpg" alt="">
                    <div class="location left" style="top: 44%; left: 9.5%;">
                      <i class="fas fa-utensils text-cyan"></i>
                    </div>
                    <div class="location left" style="top: 36.7%; left: 14%;">
                      <i class="fas fa-utensils text-cyan"></i>
                    </div>
                    <div class="location" style="top: 90%; left: 32.3%;">
                      <i class="fas fa-restroom text-red"></i>
                    </div>
                    <div class="location" style="top: 39.5%; left: 24.5%;">
                      <i class="fas fa-restroom text-red"></i>
                    </div>
                    <div class="location right" style="top: 75%; left: 17%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/covered_court.jpg" alt="" width="50%">
                        <h3>IS Covered Court</h3>
                      </div>
                    </div>
                    <div class="location bottom" style="top: 54%; left: 13%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/function_hall.JPG" alt="" width="50%">
                        <h3>IS Function Hall</h3>
                      </div>
                    </div>
                    <div class="location top" style="top: 97%; left: 12.5%;" >
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/exit_is.JPG" alt="" width="50%">
                        <h3>CSAV IS Exit</h3>
                      </div>
                    </div>
                    <div class="location top" style="top: 96%; left: 32%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/entrance.JPG" alt="" width="50%">
                        <h3>CSAV IS Entrance</h3>
                      </div>
                    </div>
                    <div class="location right" style="top: 52%; left: 50%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/is_rooms.JPG" alt="" width="50%">
                        <h3>IS Class Rooms</h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 19%; left: 28%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/field.JPG" alt="" width="50%">
                        <h3>IS Field</h3>
                      </div>
                    </div>
                    <?php
                    include "label_include/ground_label_is.php";
                    ?>
                    <div class="location right" style="top: 44%; left: 25%;">
                      <i class="fa-regular fa-circle-dot <?php if(empty($status_E1)){echo "icon_circle";}elseif($status_E1 == "Department"){echo "text-orange";}elseif($status_E1 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_E1)){echo "images/no_photo.jpg";}else{echo $photo_E1;}?>" alt="" width="50%">
                        <h3><?php if(empty($E1)){echo "E1";}else{echo $E1;}?></h3>
                      </div>
                    </div>
                    <div class="location right" style="top: 41.7%; left: 24.9%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_E2)){echo "icon_circle";}elseif($status_E2 == "Department"){echo "text-orange";}elseif($status_E2 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_E2)){echo "images/no_photo.jpg";}else{echo $photo_E2;}?>" alt="" width="50%">
                        <h3><?php if(empty($E2)){echo "E2";}else{echo $E2;}?></h3>
                      </div>
                    </div>
                    <div class="location top" style="top: 42%; left: 19.7%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_E3)){echo "icon_circle";}elseif($status_E3 == "Department"){echo "text-orange";}elseif($status_E3 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_E3)){echo "images/no_photo.jpg";}else{echo $photo_E3;}?>" alt="" width="50%">
                        <h3><?php if(empty($E3)){echo "E3";}else{echo $E3;}?></h3>
                      </div>
                    </div>
                    <div class="location top" style="top: 42.5%; left: 14.5%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_E4)){echo "icon_circle";}elseif($status_E4 == "Department"){echo "text-orange";}elseif($status_E4 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_E4)){echo "images/no_photo.jpg";}else{echo $photo_E4;}?>" alt="" width="50%">
                        <h3><?php if(empty($E4)){echo "E4";}else{echo $E4;}?></h3>
                      </div>
                    </div>
                  </div>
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
  <aside class="control-sidebar control-sidebar-dark">
  </aside>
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

  $('select.E').on('change', function() {

  var labelid = $(this).data("name");
  var val = "Is";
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
          location.href = 'vicinitymap_ground_is.php';
        });
       }else if(data == "warning2"){
        Toast.fire({
          icon: 'warning',
          title: 'Name Already Selected'
        }).then((result) => {
          location.href = 'vicinitymap_ground_is.php';
        });
       }else{
        location.href = 'vicinitymap_ground_is.php';
       }
      } 
      });
  }); 
  });
</script>