<?php
include "user_body.php";
?>
<section class="content-visitor">
  <div class="container-fluid">
    <div class="row card-visitor">
      <div class="col-lg-12">
        <div class="section-panel">
          <h1>VICINITY MAP OF COLLEGE CSAV</h1>
        </div>
        <div class="row">
          <div class="col-lg-12 vmap text-center">
            <img src="../images/csav_ground_user.jpg" alt="" style="object-fit: contain; width: 60%;">
          </div>
          <div class="location" style="top: 25%; left: 71.1%;">
            <a href="vm_2nd_user.php"><i class="fas fa-arrow-up arrow_size"></i></a>
          </div>
          <div class="location" style="top:38%; left: 58.5%;">
            <a href="vm_2nd_user.php"><i class="fas fa-arrow-left arrow_size"></i></a>
          </div>
          <div class="location stair3" style="top:28%; left: 26.4%;">
            <a href="vm_2nd_user.php"><i class="fas fa-arrow-up arrow_size"></i></a>
          </div>
          <div class="location top" style="top: 50%; left: 10%;">
            <div class="card">
              <div class="card-body">
                <div class="form-group">
                  <label>Location</label>
                  <select class="form-control" style="width: 100%;" id="location" onchange="get_ground()">
                    <option selected="selected">Please Select</option>
                    <option value="1">CSAV Entrance</option>
                    <option value="2">CSAV Waiting Area</option>
                    <option value="3">CSAV Lobby</option>
                    <?php
                    $get_select = mysqli_query($db, "SELECT * FROM label WHERE `value`='Ground'");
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
          <div class="location" style="top: 24%; left: 51.4%;">
            <i class="fas fa-restroom text-red"></i>
          </div>
          <div class="location" style="top: 73%; left: 49%;">
            <i class="fas fa-utensils text-cyan"></i>
          </div>
          <div class="location bottom" style="top: 39%; left: 78.5%;">
            <i class="fa-solid fa-location-dot icon" id="1"></i>
            <div class="texttool">
              <img src="../images/entrance.JPG" alt="" width="50%">
              <h3>CSAV Entrance</h3>
            </div>
          </div>
          <div class="location bottom" style="top: 39%; left: 75%;">
            <i class="fa-solid fa-location-dot icon" id="2"></i>
            <div class="texttool">
              <img src="../images/waiting_area.JPG" alt="" width="50%">
              <h3>CSAV Waiting Area</h3>
            </div>
          </div>
          <div class="location bottom" style="top: 39%; left: 71%;">
            <i class="fa-solid fa-location-dot icon" id="3"></i>
            <div class="texttool">
              <img src="../images/lobby.JPG" alt="" width="50%">
              <h3>CSAV Lobby</h3>
            </div>
          </div>
          <?php
          include "../label_include/ground_label.php";
          ?>
          <div class="location bottom" style="top:30%; left: 76.8%;">
            <?php if (empty($status_A1)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A1'></i>";
            } elseif ($status_A1 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A1'></i>";
            } elseif ($status_A1 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A1'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A1'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A1)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A1;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A1)) {
                    echo "A1";
                  } else {
                    echo $A1;
                  } ?></h3>
            </div>
          </div>
          <div class="location bottom" style="top: 30%; left: 75.3%;">
            <?php if (empty($status_A2)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A2'></i>";
            } elseif ($status_A2 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A2'></i>";
            } elseif ($status_A2 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A2'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A2'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A2)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A2;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A2)) {
                    echo "A2";
                  } else {
                    echo $A2;
                  } ?></h3>
            </div>
          </div>
          <div class="location bottom" style="top: 30%; left: 74%;">
            <?php if (empty($status_A3)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A3'></i>";
            } elseif ($status_A3 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A3'></i>";
            } elseif ($status_A3 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A3'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A3'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A3)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A3;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A3)) {
                    echo "A3";
                  } else {
                    echo $A3;
                  } ?></h3>
            </div>
          </div>
          <div class="location bottom" style="top: 30%; left: 72.6%;">
            <?php if (empty($status_A4)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A4'></i>";
            } elseif ($status_A4 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A4'></i>";
            } elseif ($status_A4 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A4'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A4'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A4)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A4;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A4)) {
                    echo "A4";
                  } else {
                    echo $A4;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 21%; left: 76%;">
            <?php if (empty($status_A5)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A5'></i>";
            } elseif ($status_A5 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A5'></i>";
            } elseif ($status_A5 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A5'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A5'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A5)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A5;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A5)) {
                    echo "A5";
                  } else {
                    echo $A5;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 21%; left: 73.3%;">
            <?php if (empty($status_A6)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A6'></i>";
            } elseif ($status_A6 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A6'></i>";
            } elseif ($status_A6 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A6'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A6'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A6)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A6;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A6)) {
                    echo "A6";
                  } else {
                    echo $A6;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 16%; left: 74.5%;">
            <?php if (empty($status_A7)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A7'></i>";
            } elseif ($status_A7 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A7'></i>";
            } elseif ($status_A7 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A7'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A7'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A7)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A7;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A7)) {
                    echo "A7";
                  } else {
                    echo $A7;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 67.5%;">
            <?php if (empty($status_A8)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A8'></i>";
            } elseif ($status_A8 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A8'></i>";
            } elseif ($status_A8 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A8'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A8'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A8)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A8;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A8)) {
                    echo "A8";
                  } else {
                    echo $A8;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 62%;">
            <?php if (empty($status_A9)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A9'></i>";
            } elseif ($status_A9 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A9'></i>";
            } elseif ($status_A9 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A9'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A9'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A9)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A9;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A9)) {
                    echo "A9";
                  } else {
                    echo $A9;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 56.5%;">
            <?php if (empty($status_A10)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A10'></i>";
            } elseif ($status_A10 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A10'></i>";
            } elseif ($status_A10 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A10'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A10'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A10)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A10;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A10)) {
                    echo "A10";
                  } else {
                    echo $A10;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 55%; left: 45.7%;">
            <?php if (empty($status_A11)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A11'></i>";
            } elseif ($status_A11 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A11'></i>";
            } elseif ($status_A11 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A11'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A11'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A11)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A11;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A11)) {
                    echo "A11";
                  } else {
                    echo $A11;
                  } ?></h3>
            </div>
          </div>
          <div class="location left" style="top: 50%; left: 44%;">
            <?php if (empty($status_A12)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A12'></i>";
            } elseif ($status_A12 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A12'></i>";
            } elseif ($status_A12 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A12'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A12'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A12)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A12;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A12)) {
                    echo "A12";
                  } else {
                    echo $A12;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 45%; left: 45.7%;">
            <?php if (empty($status_A13)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A13'></i>";
            } elseif ($status_A13 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A13'></i>";
            } elseif ($status_A13 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A13'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A13'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A13)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A13;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A13)) {
                    echo "A13";
                  } else {
                    echo $A13;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 44.8%;">
            <?php if (empty($status_A14)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A14'></i>";
            } elseif ($status_A14 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A14'></i>";
            } elseif ($status_A14 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A14'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A14'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A14)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A14;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A14)) {
                    echo "A14";
                  } else {
                    echo $A14;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 40.8%;">
            <?php if (empty($status_A15)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A15'></i>";
            } elseif ($status_A15 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A15'></i>";
            } elseif ($status_A15 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A15'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A15'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A15)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A15;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A15)) {
                    echo "A15";
                  } else {
                    echo $A15;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 36.8%;">
            <?php if (empty($status_A16)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A16'></i>";
            } elseif ($status_A16 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A16'></i>";
            } elseif ($status_A16 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A16'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A16'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A16)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A16;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A16)) {
                    echo "A16";
                  } else {
                    echo $A16;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 32.8%;">
            <?php if (empty($status_A17)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A17'></i>";
            } elseif ($status_A17 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A17'></i>";
            } elseif ($status_A17 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A17'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A17'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A17)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A17;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A17)) {
                    echo "A17";
                  } else {
                    echo $A17;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 24%; left: 28.8%;">
            <?php if (empty($status_A18)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='A18'></i>";
            } elseif ($status_A18 == "Department") {
              echo "<i class='fas fa-building text-orange' id='A18'></i>";
            } elseif ($status_A18 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='A18'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='A18'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_A18)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../" . $photo_A18;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($A18)) {
                    echo "A18";
                  } else {
                    echo $A18;
                  } ?></h3>
            </div>
          </div>
        </div>
        <div class="card-btn text-center">
          <button type="submit" class="btn pr-color-btn-main" onclick="location.href='vicinity_map_user.php'">Main</button>
          <button type="submit" class="btn pr-color-btn-2nd" onclick="location.href='vm_2nd_user.php'">2nd Floor</button>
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