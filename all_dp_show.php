<?php
include "body.php";

$name = $_GET['name'];
$head = $_GET['head'];
$status = $_GET['status'];
$photo= $_GET['photo'];
$id = $_GET['id'];


?>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="index.php" class="b-color">Home</a> - <?php echo $status." Details";?>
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
                <h3 class="card-title"><?php echo $name;?></h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
                    <i class="fas fa-times icon-times"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <img alt="Profile" class="table-avatar" src="department_photo/<?php echo $photo;?>" style="width: 300px; height: 200px; object-fit: cover;">
                  </div>
                  <div class="col-md-3 ">
                    <div class="pt-5 show_info">
                      <p>Name:</p>
                      <p><?php if($status == "Department"){ echo "Department Coordinator: "; }else{ echo "Head Office: "; }?></p>
                      <p >Status:</p>
                    </div>
                  </div>
                  <div class="col-md-3 ">
                    <div class="pt-5 show_value">
                      <p><?php echo $name;?></p>
                      <p><?php echo $head;?></p>
                      <p><?php echo $status;?></p>
                    </div>
                  </div>
                </div>
                <div class="card-btn">
                  <button class="btn pr-color-btn" onclick="location.href='all_dp_offices_edit.php?id=<?php echo $id; ?>&type=<?php echo $status;?>'" >Edit</button>
                  <button class="btn sc-color-btn" onclick="location.href='all_dp_offices.php'">Back</button>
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
