<?php
include "user_body.php";
?>
  <section class="content-visitor">
    <div class="container-fluid">
      <div class="row card-visitor">
        <div class="col-lg-8">
          <div class="section-panel">
            <h1>NAME</h1>
            <p>Information</p>
          </div>
        </div>
        <div class="cards-list">
          <a href="visitor.php" class="visitor">
            <div class="user_front_card">
              <div class="card_image"> <img src="../images/faculty.png" /> </div>
              <div class="card_title title-white">
                <p>Faculty</p>
              </div>
            </div>
          </a>
          <a href="student.php" class="student">
            <div class="user_front_card">
              <div class="card_image">
              <img src="../images/map.png" />
              </div>
              <div class="card_title title-white">
                <p>Vicinity Map</p>
              </div>
            </div>
          </a>
        </div>
        <div class="cards-back">
            <div class="cards" onclick="location.href='userpanel.php'">
              <div class="card_image"> <img src="../images/logout.png" /> </div>
            </div>
          </div>
      </div>
    </div>
  </section>
</div>
</body>
</html>