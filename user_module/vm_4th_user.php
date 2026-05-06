<?php
include "user_body.php";
?>
<section class="content-visitor">
  <div class="container-fluid">
    <div class="row card-visitor">
      <div class="col-lg-12">
        <div class="section-panel">
          <h1>FOURTH FLOOR VICINITY MAP</h1>
        </div>
        <div class="row">
          <div class="col-lg-12 vmap text-center">
            <img src="../images/csav_4th_user.jpg" alt="" style="object-fit: contain; width: 60%;">
          </div>
          <div class="location" style="top: 25%; left: 70.6%;">
            <a href="vm_3rd_user.php"><i class="fas fa-arrow-down arrow_size"></i></a>
          </div>
          <div class="location" style="top:35.6%; left: 58.5%;">
            <a href="vm_3rd_user.php"><i class="fas fa-arrow-right arrow_size"></i></a>
          </div>
          <div class="location stair3" style="top:25%; left: 25.7%;">
            <a href="vm_3rd_user.php"><i class="fas fa-arrow-down arrow_size"></i></a>
          </div>
          <?php include "../label_include/4th_label.php" ?>
          <div class="location right" style="top: 24%; left: 67.5%;">
            <?php if (empty($status_D1)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D1'></i>";
            } elseif ($status_D1 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D1'></i>";
            } elseif ($status_D1 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D1'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D1'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D1)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D1;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D1)) {
                    echo "D1";
                  } else {
                    echo $D1;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 62%;">
            <?php if (empty($status_D2)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D2'></i>";
            } elseif ($status_D2 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D2'></i>";
            } elseif ($status_D2 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D2'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D2'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D2)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D2;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D2)) {
                    echo "D2";
                  } else {
                    echo $D2;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 56.5%;">
            <?php if (empty($status_D3)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D3'></i>";
            } elseif ($status_D3 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D3'></i>";
            } elseif ($status_D3 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D3'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D3'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D3)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D3;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D3)) {
                    echo "D3";
                  } else {
                    echo $D3;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 51.4%;">
            <?php if (empty($status_D4)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D4'></i>";
            } elseif ($status_D4 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D4'></i>";
            } elseif ($status_D4 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D4'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D4'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D4)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D4;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D4)) {
                    echo "D4";
                  } else {
                    echo $D4;
                  } ?></h3>
            </div>
          </div>
          <div class="location" style="top: 21.8%; left: 48%;">
            <i class="fas fa-restroom text-red"></i>
          </div>
          <div class="location right" style="top: 24%; left: 44.8%;">
            <?php if (empty($status_D5)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D5'></i>";
            } elseif ($status_D5 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D5'></i>";
            } elseif ($status_D5 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D5'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D5'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D5)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D5;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D5)) {
                    echo "D5";
                  } else {
                    echo $D5;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 40.8%;">
            <?php if (empty($status_D6)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D6'></i>";
            } elseif ($status_D6 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D6'></i>";
            } elseif ($status_D6 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D6'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D6'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D6)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D6;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D6)) {
                    echo "D6";
                  } else {
                    echo $D6;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 36.8%;">
            <?php if (empty($status_D7)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D7'></i>";
            } elseif ($status_D7 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D7'></i>";
            } elseif ($status_D7 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D7'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D7'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D7)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D7;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D7)) {
                    echo "D7";
                  } else {
                    echo $D7;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 32.8%;">
            <?php if (empty($status_D8)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D8'></i>";
            } elseif ($status_D8 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D8'></i>";
            } elseif ($status_D8 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D8'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D8'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D8)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D8;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D8)) {
                    echo "D8";
                  } else {
                    echo $D8;
                  } ?></h3>
            </div>
          </div>
          <div class="location bottom" style="top: 24%; left: 28.8%;">
            <?php if (empty($status_D9)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='D9'></i>";
            } elseif ($status_D9 == "Department") {
              echo "<i class='fas fa-building text-orange' id='D9'></i>";
            } elseif ($status_D9 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='D9'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='D9'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_D9)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_D9;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($D9)) {
                    echo "D9";
                  } else {
                    echo $D9;
                  } ?></h3>
            </div>
          </div>
          <div class="location top" style="top: 50%; left: 10%;">
            <div class="card">
              <div class="card-body">
                <div class="form-group">
                  <label>Location</label>
                  <select class="form-control" style="width: 100%;" id="location" onchange="get_4thfloor()">
                    <option selected="selected">Please Select</option>
                    <?php
                    $get_select = mysqli_query($db, "SELECT * FROM label WHERE `value`='4th Floor' ORDER by roll ASC");
                    while ($row_gs = mysqli_fetch_assoc($get_select)) { ?>
                      <option value="<?php echo $row_gs['roll'] ?>"><?php echo $row_gs['name']; ?></option>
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
          <button type="submit" class="btn pr-color-btn-3rd" onclick="location.href='vm_3rd_user.php'">3rd Floor</button>
        </div>
      </div>
    </div>
  </div>
</section>
</div>
<?php
include "user_bottom_body.php";
?>