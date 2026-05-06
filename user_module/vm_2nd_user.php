<?php
include "user_body.php";
?>
<section class="content-visitor">
  <div class="container-fluid">
    <div class="row card-visitor">
      <div class="col-lg-12">
        <div class="section-panel">
          <h1>SECOND FLOOR VICINITY MAP</h1>
        </div>
        <div class="row">
          <div class="col-lg-12 vmap text-center">
            <img src="../images/csav_2nd_user.jpg" alt="" style="object-fit: contain; width: 60%;">
          </div>
          <div class="location" style="top: 25%; left: 71.8%;">
            <a href="vm_3rd_user.php"><i class="fas fa-arrow-up arrow_size"></i></a>
          </div>
          <div class="location" style="top: 25%; left: 70.8%;">
            <a href="vm_ground_user.php"><i class="fas fa-arrow-down arrow_size"></i></a>
          </div>
          <div class="location" style="top:38%; left: 58.5%;">
            <a href="vm_3rd_user.php"><i class="fas fa-arrow-left arrow_size"></i></a>
          </div>
          <div class="location" style="top:35.7%; left: 58.5%;">
            <a href="vm_ground_user.php"><i class="fas fa-arrow-right arrow_size"></i></a>
          </div>
          <div class="location stair3" style="top:25%; left: 25.7%;">
            <a href="vm_3rd_user.php"><i class="fas fa-arrow-up arrow_size"></i></a>
          </div>
          <div class="location stair3" style="top:25%; left: 26.5%;">
            <a href="vm_ground_user.php"><i class="fas fa-arrow-down arrow_size"></i></a>
          </div>
          <?php
          include "../label_include/2nd_label.php";
          ?>
          <div class="location right" style="top:24%; left: 75%;">
            <?php if (empty($status_B1)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='B1'></i>";
            } elseif ($status_B1 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B1'></i>";
            } elseif ($status_B1 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B1'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle'  id='B1'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B1)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B1;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B1)) {
                    echo "B1";
                  } else {
                    echo $B1;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 67.5%;">
            <?php if (empty($status_B2)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='B2'></i>";
            } elseif ($status_B2 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B2'></i>";
            } elseif ($status_B2 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B2'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B2'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B2)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B2;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B2)) {
                    echo "B2";
                  } else {
                    echo $B2;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 62%;">
            <?php if (empty($status_B3)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='B3'></i>";
            } elseif ($status_B3 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B3'></i>";
            } elseif ($status_B3 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B3'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B3'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B3)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B3;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B3)) {
                    echo "B3";
                  } else {
                    echo $B3;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 56.5%;">
            <?php if (empty($status_B4)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='B4'></i>";
            } elseif ($status_B4 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B4'></i>";
            } elseif ($status_B4 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B4'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B4'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B4)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B4;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B4)) {
                    echo "B4";
                  } else {
                    echo $B4;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 51.4%;">
            <?php if (empty($status_B5)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='B5'></i>";
            } elseif ($status_B5 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B5'></i>";
            } elseif ($status_B5 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B5'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B5'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B5)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B5;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B5)) {
                    echo "B5";
                  } else {
                    echo $B5;
                  } ?></h3>
            </div>
          </div>
          <div class="location left" style="top: 50%; left: 44.4%;">
            <?php if (empty($status_B10)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='B10'></i>";
            } elseif ($status_B10 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B10'></i>";
            } elseif ($status_B10 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B10'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B10'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B10)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B10;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B10)) {
                    echo "B10";
                  } else {
                    echo $B10;
                  } ?></h3>
            </div>
          </div>
          <div class="location" style="top: 24%; left: 28.8%;">
            <i class="fas fa-restroom text-red"></i>
          </div>
          <div class="location right" style="top: 24%; left: 44.8%;">
            <?php if (empty($status_B6)) {
              echo "<i class='fa-regular fa-circle-dot  icon_circle' id='B6'></i>";
            } elseif ($status_B6 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B6'></i>";
            } elseif ($status_B6 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B6'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B6'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B6)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B6;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B6)) {
                    echo "B6";
                  } else {
                    echo $B6;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 40.8%;">
            <?php if (empty($status_B7)) {
              echo "<i class='fa-regular fa-circle-dot  icon_circle' id='B7'></i>";
            } elseif ($status_B7 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B7'></i>";
            } elseif ($status_B7 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B7'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B7'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B7)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B7;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B7)) {
                    echo "B7";
                  } else {
                    echo $B7;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 36.8%;">
            <?php if (empty($status_B8)) {
              echo "<i class='fa-regular fa-circle-dot  icon_circle' id='B8'></i>";
            } elseif ($status_B8 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B8'></i>";
            } elseif ($status_B8 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B8'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B8'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B8)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B8;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B8)) {
                    echo "B8";
                  } else {
                    echo $B8;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 32.8%;">
            <?php if (empty($status_B9)) {
              echo "<i class='fa-regular fa-circle-dot  icon_circle' id='B9'></i>";
            } elseif ($status_B9 == "Department") {
              echo "<i class='fas fa-building text-orange' id='B9'></i>";
            } elseif ($status_B9 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='B9'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='B9'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_B9)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_B9;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($B9)) {
                    echo "B9";
                  } else {
                    echo $B9;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 73%; left: 49%;">
            <i class="fas fa-utensils text-cyan"></i>
          </div>
          <div class="location top" style="top: 50%; left: 10%;">
            <div class="card">
              <div class="card-body">
                <div class="form-group">
                  <label>Location</label>
                  <select class="form-control" style="width: 100%;" id="location" onchange="get_2ndfloor()">
                    <option selected="selected">Please Select</option>
                    <?php
                    $get_select = mysqli_query($db, "SELECT * FROM label WHERE `value`='2nd Floor' ORDER by roll ASC");
                    while ($row_gs = mysqli_fetch_assoc($get_select)) { ?>
                      <option value="<?php echo $row_gs['roll'] ?>"><?php echo $row_gs['name']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="box-building bg-office"><i class="fas fa-laptop-house"></i> Office</div>
                <div class="box-building bg-dp-room"><i class="fas fa-building"></i> Department Room</div>
                <div class="box-building bg-green"><i class="fas fa-door-closed"></i> Rooms</div>
                <div class="box-building bg-red"><i class="fas fa-restroom"></i> Comfort Room</div>
                <div class="box-building bg-cyan"><i class="fas fa-utensils"></i> Canteen</div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-btn text-center">
          <button type="submit" class="btn pr-color-btn-main" onclick="location.href='vicinity_map_user.php'">Main</button>
          <button type="submit" class="btn pr-color-btn-ground" onclick="location.href='vm_ground_user.php'">Ground</button>
          <button type="submit" class="btn pr-color-btn-3rd" onclick="location.href='vm_3rd_user.php'">3rd Floor</button>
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