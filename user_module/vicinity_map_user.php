<?php
include "user_body.php";

/* if(isset($_POST['select_loc'])){
  $value = $_POST['location'];

  if($value == 1){
    $activate = "is_pulse";
  }else if($value == 2){
    $activate = "college_pulse";
  }else{
    $activate = "";
  }
} */
?>
<section class="content-visitor">
  <div class="container-fluid">
    <div class="row card-visitor">
      <div class="col-lg-12">
        <div class="section-panel">
          <h1>VICINITY MAP OF CSAV</h1>
        </div>
        <div class="row">
          <div class="col-lg-12 vmap text-center">
            <img src="../images/csav map user.JPG" alt="" width="60%">
          </div>
          <div class="location top" style="top: 60%; left: 48%">
            <a href="vm_is_user.php">
              <i class="fa-solid fa-location-dot icon" id="1_pulse"></i>
            </a>
            <div class="texttool">
              <img src="../images/frontcsavis.JPG" alt="" width="50%">
              <h3>CSAV Intergrated School</h3>
              <p>W33G+R43, Osmeña Ave, Victorias City, Negros Occidental</p>
            </div>
          </div>
          <div class="location top " style="top: 60%; left: 39%;">
            <a href="vm_ground_user.php">
              <i class="fa-solid fa-location-dot icon" id="2_pulse"></i>
            </a>
            <div class="texttool">
              <img src="../images/frontcsav.JPG" alt="" width="50%">
              <h3>CSAV College School</h3>
              <p>W33G+R43, Osmeña Ave, Victorias City, Negros Occidental</p>
            </div>
          </div>
          <div class="location top" style="top: 50%; left: 10%;">
            <div class="card">
              <div class="card-body">
                <div class="form-group">
                  <label>Location</label>
                  <select class="form-control" style="width: 100%;" id="location" onchange="get_value()">
                    <option selected="selected">Please Select</option>
                    <option value="1">CSAV College</option>
                    <option value="2">CSAV IS</option>
                  </select>
                </div>
                <hr>
                <div class="box-building"><i class="fas fa-building"></i> Building</div>
                <div class="box-info"><i class="fas fa-map-marker-alt"></i> Information</div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-btn text-center">
          <button type="submit" class="btn pr-color-btn-ground" onclick="location.href='vm_ground_user.php'">Ground</button>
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