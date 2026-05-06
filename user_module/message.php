<?php

 include "user_bottom_body.php";

echo "
  <script>
  Swal.fire({
    icon: '$icon',
    title: '$msg',
    text: '$text'
  }).then( () => {
    location.href = 'visitor.php'
  })
  </script>";
?>