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
                        <td style="font-size:16px;"><?php echo "D".$i; ?></td>
                        <td>
                          <select id="<?php echo "D".$i; ?>" data-name="<?php echo "D".$i; ?>" class="form-control D" style="width: 100%;" >
                            <option value="" selected disabled>
                            <?php 
                            while($row_id = mysqli_fetch_array($input_date)){
                              if($row_id['roll'] == "D".$i){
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
                        <td style="vertical-align: middle;"><a href="#" data-id="<?php echo "D".$i;?>" data-status="<?php echo "D".$i;?>" class="button_trash" id="delete_cl_map"><i class="fa-solid fa-trash"></i></a></td>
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
                  <label>4TH Floor</label>
                  <div class="divider"></div>
                </div>
                <div class="row" style="background-color: #E6E6E6; margin-top: 50px">
                  <div class="vmap" >
                    <img src="images/csav_4th_floor.svg" alt="">
                    <div class="location" style="top: 58.5%; left: 64.7%;">
                      <a href="vicinitymap_3rd_floor.php"><i class="fas fa-arrow-up"></i></a>
                    </div>
                    <div class="location" style="top:77.4%; left: 78%;">
                      <a href="vicinitymap_3rd_floor.php"><i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="location stair3" style="top:10%; left: 78%;">
                      <a href="vicinitymap_3rd_floor.php"><i class="fas fa-arrow-right"></i></a>
                    </div>
                    <?php include "label_include/4th_label.php"?>
                    <div class="location left" style="top: 73%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D1)){echo "icon_circle";}elseif($status_D1 == "Department"){echo "text-orange";}elseif($status_D1 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D1)){echo "images/no_photo.jpg";}else{echo $photo_D1;}?>" alt="" width="50%">
                        <h3><?php if(empty($D1)){echo "D1";}else{echo $D1;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 65%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D2)){echo "icon_circle";}elseif($status_D2 == "Department"){echo "text-orange";}elseif($status_D2 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D2)){echo "images/no_photo.jpg";}else{echo $photo_D2;}?>" alt="" width="50%">
                        <h3><?php if(empty($D2)){echo "D2";}else{echo $D2;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 56.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D3)){echo "icon_circle";}elseif($status_D3 == "Department"){echo "text-orange";}elseif($status_D3 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D3)){echo "images/no_photo.jpg";}else{echo $photo_D3;}?>" alt="" width="50%">
                        <h3><?php if(empty($D3)){echo "D3";}else{echo $D3;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 43.2%; left: 81%;">
                      <i class="fas fa-restroom text-red"></i>
                    </div>
                    <div class="location left" style="top: 48.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D4)){echo "icon_circle";}elseif($status_D4 == "Department"){echo "text-orange";}elseif($status_D4 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D4)){echo "images/no_photo.jpg";}else{echo $photo_D4;}?>" alt="" width="50%">
                        <h3><?php if(empty($D4)){echo "D4";}else{echo $D4;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 43.2%; left: 81%;">
                      <i class="fas fa-restroom text-red"></i>
                    </div>
                    <div class="location left" style="top: 39%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D5)){echo "icon_circle";}elseif($status_D5 == "Department"){echo "text-orange";}elseif($status_D5 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D5)){echo "images/no_photo.jpg";}else{echo $photo_D5;}?>" alt="" width="50%">
                        <h3><?php if(empty($D5)){echo "D5";}else{echo $D5;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 33%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D6)){echo "icon_circle";}elseif($status_D6 == "Department"){echo "text-orange";}elseif($status_D6 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D6)){echo "images/no_photo.jpg";}else{echo $photo_D6;}?>" alt="" width="50%">
                        <h3><?php if(empty($D6)){echo "D6";}else{echo $D6;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 26.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D7)){echo "icon_circle";}elseif($status_D7 == "Department"){echo "text-orange";}elseif($status_D7 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D7)){echo "images/no_photo.jpg";}else{echo $photo_D7;}?>" alt="" width="50%">
                        <h3><?php if(empty($D7)){echo "D7";}else{echo $D7;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 20.5%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D8)){echo "icon_circle";}elseif($status_D8 == "Department"){echo "text-orange";}elseif($status_D8 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D8)){echo "images/no_photo.jpg";}else{echo $photo_D8;}?>" alt="" width="50%">
                        <h3><?php if(empty($D8)){echo "D8";}else{echo $D8;}?></h3>
                      </div>
                    </div>
                    <div class="location left" style="top: 15%; left: 78%;">
                      <i class="fa-regular fa-circle-dot  <?php if(empty($status_D9)){echo "icon_circle";}elseif($status_D9 == "Department"){echo "text-orange";}elseif($status_D9 == "Room"){echo "text-green";}else{echo "icon_circle";}?>"></i>
                      <div class="texttool">
                        <img src="<?php if(empty($photo_D9)){echo "images/no_photo.jpg";}else{echo $photo_D9;}?>" alt="" width="50%">
                        <h3><?php if(empty($D9)){echo "D9";}else{echo $D9;}?></h3>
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

$('select.D').on('change', function() {

var val = "4th Floor";
var labelid = $(this).data("name");
var value = $(this).val();

$.ajax({
    type: "POST",
    url: "label_include/insert_label.php",
    data: {value:value, labelid:labelidm, val:val},
    success: function(data)
    {
      if(data == "warning1"){
        Toast.fire({
          icon: 'warning',
          title: 'Roll Already Selected Value'
        }).then((result) => {
          location.href = 'vicinitymap_4th_floor.php';
        });
       }else if(data == "warning2"){
        Toast.fire({
          icon: 'warning',
          title: 'Name Already Selected'
        }).then((result) => {
          location.href = 'vicinitymap_4th_floor.php';
        });
       }else{
        location.href = 'vicinitymap_4th_floor.php';
       }
    } 
    }); 
}); 
});
</script>