$(document).ready(function() {
  
  $(document).on("click", "#delete_dp", function() {

    var dpid = $(this).data("id");
    var photo = $(this).data("photo");
    var status = $(this).data("status");
    var action = "delete";

    Swal.fire({
    title: 'Are you sure?',
    text: "It will permanently deleted !",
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
            dpid: dpid,
            photo:photo,
            status:status
        },success: function(data) {
           Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Delete '+status+' Successful!',
            showConfirmButton: false,
            timer: 1500
            }).then((result) => {
            location.reload(true);
            });
        }
        });
    }
    })
  });

  $(document).on("click", "#delete_employee", function() {

    var id = $(this).data("id");
    var schedid = $(this).data("schedid");
    var photo = $(this).data("photo");
    var status = $(this).data("status");

    var action = "delete_employee";

    Swal.fire({
    title: 'Are you sure?',
    text: "It will permanently deleted !",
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
            id: id,
            photo:photo,
            status:status,
            schedid:schedid
        },success: function(data) {
           Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Delete '+status+' Successful!',
            showConfirmButton: false,
            timer: 1500
            }).then((result) => {
            location.reload(true);
            });
        }
        });
    }
    })
  });

  $(document).on("click", "#delete_cl_map", function() {

    var id = $(this).data("id");
    var status = $(this).data("status");

    var action = "delete_label";

    Swal.fire({
    title: 'Are you sure?',
    text: "It will permanently deleted !",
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
            id: id,
            status:status
        },success: function(data) {
           Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Delete Roll '+status+' Value Successful!',
            showConfirmButton: false,
            timer: 1500
            }).then((result) => {
            location.reload(true);
            });
        }
        });
    }
    })
  });

  $(document).on("click", "#delete-all", function() {

    var sms_delete = [];  
    $('.checked').each(function(){  
         if($(this).is(":checked"))  
         {  
          sms_delete.push($(this).val());  
         }  
    }); 

    sms_delete = sms_delete.toString();

    var action = "delete_sms";
    if(sms_delete == ""){
      Swal.fire({
        position: 'center',
        icon: 'error',
        text: 'Please Select Visitor Message to Delete',
        confirmButtonColor: '#FDC200',
        })

    }else{
    Swal.fire({
    title: 'Are you sure?',
    text: "It will permanently deleted !",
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
            sms_delete: sms_delete
        },success: function(data) {
  
            Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Delete Message Successful!',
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
  });
  $(document).on("click", "#delete-sent-sms", function() {

    var sms_delete = [];  
    $('.checked').each(function(){  
         if($(this).is(":checked"))  
         {  
          sms_delete.push($(this).val());  
         }  
    }); 

    sms_delete = sms_delete.toString();

    var action = "delete_sms";
    if(sms_delete == ""){
      Swal.fire({
        position: 'center',
        icon: 'error',
        text: 'Please Select Visitor Message to Delete',
        confirmButtonColor: '#FDC200',
        })

    }else{
    Swal.fire({
    title: 'Are you sure?',
    text: "It will permanently deleted !",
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
            sms_delete: sms_delete
        },success: function(data) {
  
            Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Delete Message Successful!',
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
  });
});