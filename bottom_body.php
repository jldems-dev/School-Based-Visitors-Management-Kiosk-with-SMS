<!-- jQuery -->
<script src="js/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="js/jquery.overlayScrollbars.min.js"></script>

<script src="fontawesome-free/js/all.min.js"></script>
<!-- AdminLTE App -->
<script src="js/adminlte.min.js"></script>

<!-- DataTables  & Plugins -->
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap4.min.js"></script>
<script src="js/dataTables.responsive.min.js"></script>
<script src="js/responsive.bootstrap4.min.js"></script>
<script src="js/dataTables.buttons.min.js"></script>
<script src="js/buttons.bootstrap4.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>
<script src="js/buttons.colVis.min.js"></script>
<!-- DataTables  & Plugins -->

<!-- bs-custom-file-input -->
<script src="js/bs-custom-file-input.min.js"></script>

<!-- Crop Images -->
<script src="js/croppie.js"></script>

<!-- sweetalert and toastr -->
<script src="js/sweetalert2.min.js"></script>
<script src="js/toastr.min.js"></script>

<script src="vendor/login_js/select2.min.js"></script>
<script src="vendor/login_js/animsition.min.js"></script>
<script src="vendor/login_js/popper.js"></script>
<script src="vendor/login_js/moment.min.js"></script>
<script src="vendor/login_js/daterangepicker.js"></script>
<script src="vendor/login_js/countdowntime.js"></script>
<script src="vendor/login_js/main.js"></script>

<script src="js/Employee_schedule.js"></script>
<script src="js/notifications.js"></script>

<script src="js/sweetalert2.all.min.js"></script>
<script src="js/delete_min.js"></script>

<script>
  $(function () {

    $("#mytable").DataTable({
      "responsive": true, 
      "lengthChange": false, 
      "autoWidth": false,
      "bDestroy": true,
      "buttons": ["csv", "excel", "pdf", "print", { extend: 'colvis', text: 'Filter' }]
    }).buttons().container().appendTo('#mytable_wrapper .col-md-6:eq(0)');
    bsCustomFileInput.init();

    $("#logs_table").DataTable({
      "responsive": true, 
      "lengthChange": false, 
      "autoWidth": false,
      "bDestroy": true,
      "buttons": ["csv", "excel", "pdf", "print", { extend: 'colvis', text: 'Filter' }, 
      {
            text: 'Delete',
            action: function (e, dt, node, config) {

              var logs_delete = [];  
              $('.checked').each(function(){  
                  if($(this).is(":checked"))  
                  {  
                    logs_delete.push($(this).val());  
                  }  
              }); 
              logs_delete = logs_delete.toString();
                var action = "delete_logs";
                if (logs_delete == "") {
                    Swal.fire({
                        position: 'center',
                        icon: 'error',
                        text: 'Please Select Logs to Delete',
                        confirmButtonColor: '#FDC200',
                    })
                } else {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#FDC200',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $.ajax({
                                url: "functions_delete.php",
                                method: "POST",
                                data: {
                                    action: action,
                                    logs_delete: logs_delete
                                }, success: function (data) {
                                    Swal.fire({
                                        position: 'center',
                                        icon: 'success',
                                        title: 'Delete Logs Successful!',
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then((result) => {
                                        location.reload(true);
                                    });
                                }
                            });
                        }
                    })
                }
            }
        }]
    }).buttons().container().appendTo('#logs_table_wrapper .col-md-6:eq(0)');
 
  });
  function selects(){
        var ele=document.getElementsByName('select[]');
        for(var i=0; i<ele.length; i++){  
            if(ele[i].type=='checkbox'){
                ele[i].checked=true;
            }
        }  
    }
    function toggle(source) {
        checkboxes = document.getElementsByName('select[]');
        for(var i=0, n=checkboxes.length;i<n;i++) {
            checkboxes[i].checked = source.checked;
        }
    }
    function limitKeypress(event, value, maxLength) {
    if (value != undefined && value.toString().length >= maxLength) {
        event.preventDefault();
    }
  }

  $(document).ready(function(){
  wpn_ask_permission();
  send_notif();
  })
</script>
<script>
  $(document).on("click", ".button_eye", function () {
     var name = $(this).data('name');
     var number = $(this).data('number');
     var message = $(this).data('message');
     var from = $(this).data('from');
     $("#name").val(name);
     $("#number").val(number);
     $("#message").val(message);
     $("#from").val(from);
});
</script>
</body>
</html>
