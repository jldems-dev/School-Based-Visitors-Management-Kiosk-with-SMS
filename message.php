<?php

include "bottom_body.php";

echo "
<script>
  $(function() {
var Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});
Toast.fire({
    icon: '$icon',
    title: '$msg'
  }).then((result) => {
    $location;
  })
});
</script>";

?>