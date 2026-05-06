<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.bundle.min.js"></script>
<script src="../js/jquery.overlayScrollbars.min.js"></script>
<script src="../fontawesome-free/js/all.min.js"></script>
<script src="../js/adminlte.min.js"></script>
<script src="../js/bs-custom-file-input.min.js"></script>
<script src="../js/sweetalert2.min.js"></script>
<script src="../js/toastr.min.js"></script>
<script src="../js/webcam.js"></script>
<script src="../js/activate_pulse_min.js"></script>

<script language="JavaScript">

      Webcam.set({
        width: 300,
        height: 300,
        dest_width: 640,
        dest_height: 480,
        image_format: 'jpg',
        jpeg_quality: 100
    });
  
    Webcam.attach( '#web_cam' );
  
    function take_snapshot() {
        Webcam.snap( function(web_cam_data) {
            $("#file_input").val(web_cam_data);
            document.getElementById('response').innerHTML = '<img src="'+web_cam_data+'"/>';
        } );
    }
    function limitKeypress(event, value, maxLength) {
    if (value != undefined && value.toString().length >= maxLength) {
        event.preventDefault();
    }
}
</script>
</body>
</html>
