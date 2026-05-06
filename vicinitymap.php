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
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <label class="card-title">Top View Vicinity Map</label>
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
                <div class="label_vmap text-center">
                  <label>Vicinity Map of CSAV</label>
                  <div class="divider"></div>
                </div>
                <div class="row">
                  <div class="col-lg-12 vmap">
                    <img src="images/csav map.JPG" alt="" width="100%">
                  </div>
                  <div class="location top" style="top: 70%; left: 47%">
                      <a href="vicinitymap_ground_is.php">
                        <i class="fa-solid fa-location-dot icon"></i>
                      </a>
                    <div class="texttool">
                      <img src="images/frontcsavis.JPG" alt="" width="50%">
                      <h3>CSAV Intergrated School</h3>
                      <p>W33G+R43, Osmeña Ave, Victorias City, Negros Occidental</p>
                    </div>
                  </div>
                  <div class="location top" style="top: 68%; left: 32%;" >
                    <a href="vicinitymap_ground.php">
                      <i class="fa-solid fa-location-dot icon"></i>
                    </a>
                    <div class="texttool">
                      <img src="images/frontcsav.JPG" alt="" width="50%">
                      <h3>CSAV College School</h3>
                      <p>W33G+R43, Osmeña Ave, Victorias City, Negros Occidental</p>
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