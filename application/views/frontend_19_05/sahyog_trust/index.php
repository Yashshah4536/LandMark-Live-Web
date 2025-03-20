<style>
  #header { background: rgba(0, 0, 0, 0.9);
            padding: 20px 0;
            height: 72px;
            transition: all 0.5s; }
  #footer {
    width: 100%;
    bottom: 0;
    position: fixed;
  }
  .section-bg { background-color: #fff; }
</style>

<section id="sahyog_trust" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <header class="section-header">
        <h3>Dhanera Sahyog Trust</h3>
      </header>
      <div class="row about-cols">
        <div class="col-lg-1"></div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a onclick="check_login(2, this);" data="<?php echo SITE_URL; ?>sahyog_trust/sahyog">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/sahyog2.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Sahyog</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a onclick="check_login(2, this);" data="<?php echo SITE_URL; ?>sahyog_trust/education">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/icon_educatiom.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Education</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a onclick="check_login(2, this);" data="#">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/mediacal.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Health Care</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.2s">
          <div class="about-col">
            <a onclick="check_login(2, this);" data="<?php echo SITE_URL; ?>sahyog_trust/donor">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/donationupdates.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Sahyog Donor</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a onclick="check_login(2, this);" data="<?php echo SITE_URL; ?>sahyog_trust/hostel">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/home2.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title"><a onclick="check_login(1, this);" data="#">Rooms</a></h2>
            </a>  
          </div>
        </div>
      </div>
    </div>
  </section>
</section>  