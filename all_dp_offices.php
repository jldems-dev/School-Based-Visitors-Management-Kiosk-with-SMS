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
                <a href="index.php" class="b-color">Home</a> - All Department & Offices List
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
                <h3 class="card-title">All Department & Offices</h3>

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
              <table id="mytable" class="table table-striped">
                  <thead>
                  <tr>
                    <th>Roll</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Coordinator</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                    $roll = 1;
                      $tbldepartment = mysqli_query($db, "SELECT * FROM tbl_dp_office");

                      while($row = mysqli_fetch_assoc($tbldepartment)){
                    ?>
                  <tr>
                    <td><?php echo $roll++;?></td>
                    <td class="tb-img"><img alt="Profile" class="table-avatar" src="department_photo/<?php echo $row['photo'];?>" width="32px"></td>
                    <td><?php echo $row['name'];?></td>
                    <td><?php echo $row['head'];?></td>
                    <td><?php echo $row['status'];?></td>
                    <td>
                      <a href="all_dp_show.php?name=<?php echo $row['name']; ?>&head=<?php echo $row['head'];?>&status=<?php echo $row['status'];?>&photo=<?php echo $row['photo'];?>&id=<?php echo $row['id'];?>" class="button_eye"><i class="fa-solid fa-eye"></i></a>
                      <a href="all_dp_offices_edit.php?type=<?php echo $row['status'];?>&id=<?php echo $row['id'];?>" class="button_pen-to-square"><i class="fa-solid fa-pen-to-square"></i></a>
                      <a href="#" class="button_trash" id="delete_dp" data-id="<?php echo $row['id'];?>" data-photo="<?php echo $row['photo'];?>" data-status="<?php echo $row['status'];?>"><i class="fa-solid fa-trash"></i></a>
                    </td>
                  </tr>
                  <?php
                    }
                  ?>
                  </tbody>
                  <tfoot>
                  <tr>
                    <th>Roll</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Coordinator</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </tfoot>
                </table>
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
