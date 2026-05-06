<?php
include "user_body.php";
?>
<section class="content-visitor">
  <div class="container-fluid">
    <div class="row card-visitor">
      <div class="col-lg-12">
        <div class="section-panel">
          <h1>INTEGRATED SCHOOL VICINITY MAP</h1>
        </div>
        <div class="row">
          <div class="col-lg-12 vmap text-center">
            <img src="../images/csav_is_ground.jpg" alt="" style="object-fit: contain; width: 60%;">
          </div>
          <div class="location left" style="top: 44.8%; left: 25.8%;">
            <i class="fas fa-utensils text-cyan"></i>
          </div>
          <div class="location left" style="top: 39%; left: 28%;">
            <i class="fas fa-utensils text-cyan"></i>
          </div>
          <div class="location" style="top: 86.3%; left: 39.5%;">
            <i class="fas fa-restroom text-red"></i>
          </div>
          <div class="location" style="top: 41%; left: 35%;">
            <i class="fas fa-restroom text-red"></i>
          </div>
          <div class="location right" style="top: 73%; left: 30%;">
            <i class="fa-solid fa-location-dot icon" id="is_cc"></i>
            <div class="texttool">
              <img src="../images/covered_court.JPG" alt="" width="50%">
              <h3>IS Covered Court</h3>
            </div>
          </div>
          <div class="location bottom" style="top: 54%; left: 28%;">
            <i class="fa-solid fa-location-dot icon" id="is_fh"></i>
            <div class="texttool">
              <img src="../images/function_hall.JPG" alt="" width="50%">
              <h3>IS Function Hall</h3>
            </div>
          </div>
          <div class="location top" style="top: 93%; left: 27.8%;">
            <i class="fa-solid fa-location-dot icon" id="is_exit"></i>
            <div class="texttool">
              <img src="../images/exit_is.JPG" alt="" width="50%">
              <h3>CSAV IS Exit</h3>
            </div>
          </div>
          <div class="location top" style="top: 91%; left: 39.3%;">
            <i class="fa-solid fa-location-dot icon" id="is_entrance"></i>
            <div class="texttool">
              <img src="../images/entrance.JPG" alt="" width="50%">
              <h3>CSAV IS Entrance</h3>
            </div>
          </div>
          <div class="location right" style="top: 53%; left: 50%;">
            <i class="fa-solid fa-location-dot icon" id="is_cr"></i>
            <div class="texttool">
              <img src="../images/is_rooms.JPG" alt="" width="50%">
              <h3>IS Class Rooms</h3>
            </div>
          </div>
          <div class="location left" style="top: 24%; left: 37%;">
            <i class="fa-solid fa-location-dot icon" id="is_field"></i>
            <div class="texttool">
              <img src="../images/field.JPG" alt="" width="50%">
              <h3>IS Field</h3>
            </div>
          </div>
          <?php include "../label_include/ground_label_is.php" ?>
          <div class="location right" style="top: 45.2%; left: 35.2%;">
            <?php if (empty($status_E1)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='E1'></i>";
            } elseif ($status_E1 == "Department") {
              echo "<i class='fas fa-building text-orange' id='E1'></i>";
            } elseif ($status_E1 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='E1'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='E1'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_E1)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../".$photo_E1;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($E1)) {
                    echo "E1";
                  } else {
                    echo $E1;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 43%; left: 35%;">
            <?php if (empty($status_E2)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='E2'></i>";
            } elseif ($status_E2 == "Department") {
              echo "<i class='fas fa-building text-orange' id='E2'></i>";
            } elseif ($status_E2 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='E2'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='E2'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_E2)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../".$photo_E2;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($E2)) {
                    echo "E2";
                  } else {
                    echo $E2;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 43.5%; left: 32%;">
            <?php if (empty($status_E3)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='E3'></i>";
            } elseif ($status_E3 == "Department") {
              echo "<i class='fas fa-building text-orange' id='E3'></i>";
            } elseif ($status_E3 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='E3'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='E3'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_E3)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../".$photo_E3;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($E3)) {
                    echo "E3";
                  } else {
                    echo $E3;
                  } ?></h3>
            </div>
          </div>
          <div class="location right" style="top: 44%; left: 28.9%;">
            <?php if (empty($status_E4)) {
              echo "<i class='fa-regular fa-circle-dot icon_circle' id='E4'></i>";
            } elseif ($status_E4 == "Department") {
              echo "<i class='fas fa-building text-orange' id='E4'></i>";
            } elseif ($status_E4 == "Room") {
              echo "<i class='fas fa-door-closed text-green' id='E4'></i>";
            } else {
              echo "<i class='fas fa-laptop-house icon_circle' id='E4'></i>";
            } ?>
            <div class="texttool">
              <img src="<?php if (empty($photo_E4)) {
                          echo "../images/no_photo.jpg";
                        } else {
                          echo "../".$photo_E4;
                        } ?>" alt="" width="50%">
              <h3><?php if (empty($E4)) {
                    echo "E4";
                  } else {
                    echo $E4;
                  } ?></h3>
            </div>
          </div>
          <div class="location top" style="top: 50%; left: 10%;">
            <div class="card">
              <div class="card-body">
                <div class="form-group">
                  <label>Location</label>
                  <select class="form-control" style="width: 100%;" id="location" onchange="get_is()">
                    <option selected="selected">Please Select</option>
                    <option value="1">IS Entrance</option>
                    <option value="2">IS Exit</option>
                    <option value="3">IS Covered Court</option>
                    <option value="4">IS Function Hall</option>
                    <option value="5">IS Class Rooms</option>
                    <option value="6">IS Field</option>
                    <?php
                    $get_select = mysqli_query($db, "SELECT * FROM label WHERE `value`='Is' ORDER by roll ASC");
                    while ($row_gs = mysqli_fetch_assoc($get_select)) { ?>
                      <option value="<?php echo $row_gs['roll'] ?>"><?php echo $row_gs['name']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="box-building bg-office"><i class="fas fa-laptop-house"></i> Office</div>
                <div class="box-building bg-red"><i class="fas fa-restroom"></i> Comfort Room</div>
                <div class="box-building bg-cyan"><i class="fas fa-utensils"></i> Canteen</div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-btn text-center">
          <button type="submit" class="btn pr-color-btn-main" onclick="location.href='vicinity_map_user.php'">Main</button>
        </div>
      </div>
    </div>
  </div>
</section>
</div>
<?php
include "user_bottom_body.php";
?>