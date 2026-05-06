 <!-- Navbar -->
<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
  <div class="container">
    <a href="index.php">
      <img src="../images/S-BVMK lOGO.png" alt="" style="width: 200px; padding: 10px;">
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav ml-auto shadow-box">
        <li class=" mr-2 m-res">
          <a href="index.php" class="nav-link text-center"><i class="fas fa-home secondary"></i></a>
        </li>
        <li class=" mr-2 m-res">
          <a href="mission_vision.php" class="nav-link text-center"><i class="fa-solid fa-eye secondary"></i></a>
        </li>
        <li class=" mr-2 m-res">
          <a href="about_us.php" class="nav-link text-center"><i class="fas fa-address-card secondary"></i></a>
        </li>
        <li class=" mr-2 m-res">
          <a href="<?php echo $_SERVER['HTTP_REFERER']; ?>" class="nav-link text-center"><i class="fas fa-backward secondary"></i></a>
        </li>
      </ul>
    </div>
  </div>
</nav>
  <!-- /.navbar -->