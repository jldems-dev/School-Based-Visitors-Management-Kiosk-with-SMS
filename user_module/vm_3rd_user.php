<?php
include "user_body.php";
?>
<section class="content-visitor">
  <div class="container-fluid">
    <div class="row card-visitor">
      <div class="col-lg-12">
        <div class="section-panel">
          <h1>THIRD FLOOR VICINITY MAP</h1>
        </div>
        <div class="row">
          <div class="col-lg-12 vmap text-center">
            <img src="../images/csav_3rd_user.jpg" alt="" style="object-fit: contain; width: 60%;">
          </div>
          <div class="location" style="top: 25%; left: 71.4%;">
            <a href="vm_4th_user.php"><i class="fas fa-arrow-up arrow_size"></i></a>
          </div>
          <div class="location" style="top: 25%; left: 70.5%;">
            <a href="vm_2nd_user.php"><i class="fas fa-arrow-down arrow_size"></i></a>
          </div>
          <div class="location" style="top:37.9%; left: 58.5%;">
            <a href="vm_4th_user.php"><i class="fas fa-arrow-left arrow_size"></i></a>
          </div>
          <div class="location" style="top:35.5%; left: 58.5%;">
            <a href="vm_2nd_user.php"><i class="fas fa-arrow-right arrow_size"></i></a>
          </div>
          <div class="location stair3" style="top:25%; left: 25.7%;">
            <a href="vm_4th_user.php"><i class="fas fa-arrow-up arrow_size"></i></a>
          </div>
          <div class="location stair3" style="top:25%; left: 26.5%;">
            <a href="vm_2nd_user.php"><i class="fas fa-arrow-down arrow_size"></i></a>
          </div>
          <div class="location" style="top: 21.8%; left: 48%;">
            <i class="fas fa-restroom text-red"></i>
          </div>
          <?php include "../label_include/3rd_label.php"; ?>
          <div class="location right" style="top: 24%; left: 67.5%;">
            <?php if (empty($status_C1)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C1'></i>";
            } elseif ($status_C1 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C1'></i>";
            } elseif ($status_C1 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C1'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C1'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C1)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C1;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C1)) {
                    echo "C1";
                  } else {
                    echo $C1;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 62%;">
            <?php if (empty($status_C2)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C2'></i>";
            } elseif ($status_C2 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C2'></i>";
            } elseif ($status_C2 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C2'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C2'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C2)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C2;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C2)) {
                    echo "C2";
                  } else {
                    echo $C2;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 56.5%;">
            <?php if (empty($status_C3)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C3'></i>";
            } elseif ($status_C3 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C3'></i>";
            } elseif ($status_C3 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C3'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C3'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C3)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C3;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C3)) {
                    echo "C3";
                  } else {
                    echo $C3;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 51.4%;">
            <?php if (empty($status_C4)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C4'></i>";
            } elseif ($status_C4 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C4'></i>";
            } elseif ($status_C4 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C4'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C4'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C4)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C4;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C4)) {
                    echo "C4";
                  } else {
                    echo $C4;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 44.8%;">
            <?php if (empty($status_C5)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C5'></i>";
            } elseif ($status_C5 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C5'></i>";
            } elseif ($status_C5 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C5'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C5'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C5)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C5;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C5)) {
                    echo "C5";
                  } else {
                    echo $C5;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 40.8%;">
            <?php if (empty($status_C6)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C6'></i>";
            } elseif ($status_C6 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C6'></i>";
            } elseif ($status_C6 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C6'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C6'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C6)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C6;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C6)) {
                    echo "C6";
                  } else {
                    echo $C6;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 36.8%;">
            <?php if (empty($status_C7)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C7'></i>";
            } elseif ($status_C7 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C7'></i>";
            } elseif ($status_C7 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C7'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C7'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C7)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C7;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C7)) {
                    echo "C7";
                  } else {
                    echo $C7;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 32.8%;">
            <?php if (empty($status_C8)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C8'></i>";
            } elseif ($status_C8 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C8'></i>";
            } elseif ($status_C8 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C8'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C8'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C8)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C8;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C8)) {
                    echo "C8";
                  } else {
                    echo $C8;
                  } ?></h3>
            </div>
          </div>
          <div class="location" style="top: 24%; left: 28.8%;">
            <?php if (empty($status_C9)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='C9'></i>";
            } elseif ($status_C9 == "Department") {
              echo "<i class='fas fa-building text-orange' id='C9'></i>";
            } elseif ($status_C9 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='C9'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='C9'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_C9)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_C9;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($C9)) {
                    echo "C9";
                  } else {
                    echo $C9;
                  } ?></h3>
            </div>
          </div>
          <div class="location top" style="top: 50%; left: 10%;" >
            <div class="card">
              <div class="card-body">
                <div class="form-group">
                  <label>Location</label>
                  <select class="form-control" style="width: 100%;" id="location" onchange="get_3rdfloor()">
                    <option selected="selected">Please Select</option>
                    <?php
                    $get_select = mysqli_query($db, "SELECT * FROM label WHERE `value`='3rd Floor' ORDER by roll ASC");
                    while ($row_gs = mysqli_fetch_assoc($get_select)) { ?>
                      <option value="<?php echo $row_gs['roll'] ?>" ><?php echo $row_gs['name']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="box-building bg-office"><i class="fas fa-laptop-house"></i> Office</div>
                <div class="box-building bg-dp-room"><i class="fas fa-building"></i> Department Room</div>
                <div class="box-building bg-green"><i class="fas fa-door-closed"></i> Rooms</div>
                <div class="box-building bg-red"><i class="fas fa-restroom"></i> Comfort Room</div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-btn text-center">
          <button type="submit" class="btn pr-color-btn-main" onclick="location.href='vicinity_map_user.php'">Main</button>
          <button type="submit" class="btn pr-color-btn-ground" onclick="location.href='vm_ground_user.php'">Ground</button>
          <button type="submit" class="btn pr-color-btn-2nd" onclick="location.href='vm_2nd_user.php'">2nd Floor</button>
          <button type="submit" class="btn pr-color-btn-4th" onclick="location.href='vm_4th_user.php'">4th Floor</button>
        </div>
      </div>
    </div>
  </div>
</section>
</div>
<?php
include "user_bottom_body.php";
?>