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
                        for($i=1; $i <= 18; $i++){

                          $dp_office_data = mysqli_query($db,"SELECT * FROM tbl_dp_office");
                          $room_data = mysqli_query($db,"SELECT * FROM tbl_rooms");

                          $input_date = mysqli_query($db, "SELECT * FROM label");
                        ?>
                      <tr>
                        <td style="font-size:16px; vertical-align: middle"><?php echo "A".$i; ?></td>
                        <td style="vertical-align: middle;">
                            <select id="<?php echo "A".$i; ?>" data-name="<?php echo "A".$i; ?>" class="form-control A" style="width: 100%;">
                              <option value="" selected disabled>
                              <?php 
                              while($row_id = mysqli_fetch_array($input_date)){
                                if($row_id['roll'] == "A".$i){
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
                        <td style="vertical-align: middle;"><a href="#" data-id="<?php echo "A".$i;?>" data-status="<?php echo "A".$i;?>" class="button_trash" id="delete_cl_map"><i class="fa-solid fa-trash"></i></a></td>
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
                  <label>Ground Floor</label>
                  <div class="divider"></div>
                </div>
                <div class="row" style="background-color: #E6E6E6; margin-top: 50px">
                  <div class="vmap" >
                    <img src="images/csav_ground.svg" alt="">
                    <div class="location" style="top: 58.5%; left: 62%;">
                      <a href="vicinitymap_2nd_floor.php"><i class="fas fa-arrow-up"></i></a>
                    </div>
                    <div class="location" style="top:78%; left: 78%;">
                      <a href="vicinitymap_2nd_floor.php"><i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="location stair3" style="top:11%; left: 75%;">
                    <a href="vicinitymap_2nd_floor.php"><i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="location left" style="top: 88.5%; left: 60%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/entrance.JPG" alt="" width="50%">
                        <h3>CSAV Entrance</h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 83%; left: 60%;" >
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/waiting_area.JPG" alt="" width="50%">
                        <h3>CSAV Waiting Area</h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 78%; left: 60%;">
                      <i class="fa-solid fa-location-dot icon"></i>
                      <div class="texttool">
                        <img src="images/lobby.JPG" alt="" width="50%">
                        <h3>CSAV Lobby</h3>
                      </div>
                    </div>
                    <?php
                    include "label_include/ground_label.php";
                    ?>
                    <div class="location left" style="top: 80.3%; left: 72%;">
                      <i class="fa-regular fa-circle-dot <?php if(empty($status_A1)){echo "icon_circle";}elseif($status_A1 == "Department"){echo "text-orange";}elseif($status_A1 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A1)){echo "images/no_photo.jpg";}else{echo $photo_A1;}?>" alt="" width="50%">
                        <h3><?php if(empty($A1)){echo "A1";}else{echo $A1;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 82.3%; left: 72%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A2)){echo "icon_circle";}elseif($status_A2 == "Department"){echo "text-orange";}elseif($status_A2 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A2)){echo "images/no_photo.jpg";}else{echo $photo_A2;}?>" alt="" width="50%">
                        <h3><?php if(empty($A2)){echo "A2";}else{echo $A2;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 84.3%; left: 72%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A3)){echo "icon_circle";}elseif($status_A3 == "Department"){echo "text-orange";}elseif($status_A3 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A3)){echo "images/no_photo.jpg";}else{echo $photo_A3;}?>" alt="" width="50%">
                        <h3><?php if(empty($A3)){echo "A3";}else{echo $A3;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 86.5%; left: 72%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A4)){echo "icon_circle";}elseif($status_A4 == "Department"){echo "text-orange";}elseif($status_A4 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A4)){echo "images/no_photo.jpg";}else{echo $photo_A4;}?>" alt="" width="50%">
                        <h3><?php if(empty($A4)){echo "A4";}else{echo $A4;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 85.5%; left: 82%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A5)){echo "icon_circle";}elseif($status_A5 == "Department"){echo "text-orange";}elseif($status_A5 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A5)){echo "images/no_photo.jpg";}else{echo $photo_A5;}?>" alt="" width="50%">
                        <h3><?php if(empty($A5)){echo "A5";}else{echo $A5;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 81%; left: 82%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A6)){echo "icon_circle";}elseif($status_A6 == "Department"){echo "text-orange";}elseif($status_A6 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A6)){echo "images/no_photo.jpg";}else{echo $photo_A6;}?>" alt="" width="50%">
                        <h3><?php if(empty($A6)){echo "A6";}else{echo $A6;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 83.5%; left: 88%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A7)){echo "icon_circle";}elseif($status_A7 == "Department"){echo "text-orange";}elseif($status_A7 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A7)){echo "images/no_photo.jpg";}else{echo $photo_A7;}?>" alt="" width="50%">
                        <h3><?php if(empty($A7)){echo "A7";}else{echo $A7;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 73%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A8)){echo "icon_circle";}elseif($status_A8 == "Department"){echo "text-orange";}elseif($status_A8 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A8)){echo "images/no_photo.jpg";}else{echo $photo_A8;}?>" alt="" width="50%">
                        <h3><?php if(empty($A8)){echo "A8";}else{echo $A8;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 65%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A9)){echo "icon_circle";}elseif($status_A9 == "Department"){echo "text-orange";}elseif($status_A9 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A9)){echo "images/no_photo.jpg";}else{echo $photo_A9;}?>" alt="" width="50%">
                        <h3><?php if(empty($A9)){echo "A9";}else{echo $A9;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 56.5%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A10)){echo "icon_circle";}elseif($status_A10 == "Department"){echo "text-orange";}elseif($status_A10 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A10)){echo "images/no_photo.jpg";}else{echo $photo_A10;}?>" alt="" width="50%">
                        <h3><?php if(empty($A10)){echo "A10";}else{echo $A10;}?></h3>
                      </div>
                    </div>
                    <div class="location" style="top: 48.5%; left: 79%;">
                      <i class="fas fa-restroom text-red"></i>
                    </div>
                    <div class="location left" style="top: 45%; left: 21.5%;">
                      <i class="fas fa-utensils text-cyan"></i>
                    </div>
                    <div class="location left" style="top: 40%; left: 42%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A11)){echo "icon_circle";}elseif($status_A11 == "Department"){echo "text-orange";}elseif($status_A11 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A11)){echo "images/no_photo.jpg";}else{echo $photo_A11;}?>" alt="" width="50%">
                        <h3><?php if(empty($A11)){echo "A11";}else{echo $A11;}?></h3>
                      </div>
                    </div>
                    <div class="location top" style="top: 37.4%; left: 48.3%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A12)){echo "icon_circle";}elseif($status_A12 == "Department"){echo "text-orange";}elseif($status_A12 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A12)){echo "images/no_photo.jpg";}else{echo $photo_A12;}?>" alt="" width="50%">
                        <h3><?php if(empty($A12)){echo "A12";}else{echo $A12;}?></h3>
                      </div>
                    </div>
                    <div class="location left"  style="top: 40%; left: 55%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A13)){echo "icon_circle";}elseif($status_A13 == "Department"){echo "text-orange";}elseif($status_A13 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A13)){echo "images/no_photo.jpg";}else{echo $photo_A13;}?>" alt="" width="50%">
                        <h3><?php if(empty($A13)){echo "A13";}else{echo $A13;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 39%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A14)){echo "icon_circle";}elseif($status_A14 == "Department"){echo "text-orange";}elseif($status_A14 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A14)){echo "images/no_photo.jpg";}else{echo $photo_A14;}?>" alt="" width="50%">
                        <h3><?php if(empty($A14)){echo "A14";}else{echo $A14;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 33%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A15)){echo "icon_circle";}elseif($status_A15 == "Department"){echo "text-orange";}elseif($status_A15 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A15)){echo "images/no_photo.jpg";}else{echo $photo_A15;}?>" alt="" width="50%">
                        <h3><?php if(empty($A15)){echo "A15";}else{echo $A15;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 26.5%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A16)){echo "icon_circle";}elseif($status_A16 == "Department"){echo "text-orange";}elseif($status_A16 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A16)){echo "images/no_photo.jpg";}else{echo $photo_A16;}?>" alt="" width="50%">
                        <h3><?php if(empty($A16)){echo "A16";}else{echo $A16;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 20.5%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A17)){echo "icon_circle";}elseif($status_A17 == "Department"){echo "text-orange";}elseif($status_A17 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A17)){echo "images/no_photo.jpg";}else{echo $photo_A17;}?>" alt="" width="50%">
                        <h3><?php if(empty($A17)){echo "A17";}else{echo $A17;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 15%; left: 79%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_A18)){echo "icon_circle";}elseif($status_A18 == "Department"){echo "text-orange";}elseif($status_A18 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_A18)){echo "images/no_photo.jpg";}else{echo $photo_A18;}?>" alt="" width="50%">
                        <h3><?php if(empty($A18)){echo "A18";}else{echo $A18;}?></h3>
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

  $('select.A').on('change', function() {
  var val = "Ground";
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
          location.href = 'vicinitymap_ground.php';
        });
       }else if(data == "warning2"){
        Toast.fire({
          icon: 'warning',
          title: 'Name Already Selected'
        }).then((result) => {
          location.href = 'vicinitymap_ground.php';
        });
       }else{
        location.href = 'vicinitymap_ground.php';
       }
      } 
      });
  }); 
  });
</script>