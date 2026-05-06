<?php include "body.php"; ?>
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="index.php" class="b-color">Home</a> - Logs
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
          <form action="" method="post">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Logs</h3>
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
                <table id="logs_table" class="table table-striped">
                  <thead>
                    <tr>
                      <th>Roll</th>
                      <th>Date</th>
                      <th>Log Type</th>
                      <th>Subject</th>
                      <th>Done By</th>
                      <th><input type="checkbox" class="checkboxs" onClick="toggle(this)" /></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $count = 1;
                    $logs = mysqli_query($db, "SELECT * FROM logs ORDER BY id DESC");

                    while ($row = mysqli_fetch_assoc($logs)) {
                    ?>
                      <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
                          <?php
                          if ($row['log_type'] == "visitor") {

                            echo ' <span class="badge badge-success">Fill Up Form</span>
                          <span> from Visitor</span>';
                          } elseif ($row['log_type'] == "add") {

                            echo ' <span class="badge badge-primary">Add</span>
                          <span> from Admin</span>';
                          } elseif ($row['log_type'] == "edit") {

                            echo ' <span class="badge badge-warning">Edit</span>
                          <span> from Admin</span>';
                          } elseif ($row['log_type'] == "send") {

                            echo ' <span class="badge badge-info">Send</span>
                          <span> from Admin</span>';
                          }
                          ?>
                        </td>
                        <td><?php echo $row['subject']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                          <div class="icheck-primary">
                            <input type="checkbox" class="checked" name="select[]" id="select[]" value="<?php echo $row['id']; ?>">
                            <label for="check1"></label>
                          </div>
                        </td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <th>Roll</th>
                      <th>Date</th>
                      <th>Log Type</th>
                      <th>Subject</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </form>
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