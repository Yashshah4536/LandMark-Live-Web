<style>
  #header { background: rgba(0, 0, 0, 0.9);
            padding: 20px 0;
            height: 72px;
            transition: all 0.5s; }

  #social_services { padding-top:50px}
  #footer {
    width: 100%;
    bottom: 0;
    position: fixed;
  }
  .section-bg { background-color: #fff; }
</style> 

<section id="social_services" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <header class="section-header">
        <h3>Social Service</h3>
      </header>
      <div class="row about-cols">
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a onclick="check_login(1, this);" data="<?php echo SITE_URL ?>social_service/news">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/newss.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">News</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a onclick="check_login(1, this);" data="<?php echo SITE_URL; ?>social_service/darshika">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/darshika.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Darshika</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.2s">
          <div class="about-col">
            <a onclick="check_login(1, this);" data="<?php echo SITE_URL; ?>social_service/melap">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/goodnews.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Melap</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a onclick="check_login(1, this);" data="<?php echo SITE_URL; ?>social_service/vanita">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/vanita.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Vanita</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a onclick="check_login(1, this);" data="http://landmarkunity.com/bgb.aspx">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/blooddonation.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Life line</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.2s">
          <div class="about-col">
            <a onclick="check_login(1, this);" data="http://landmarkunity.com/pd.aspx">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/landlines.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Directory</h2>
            </a>  
          </div>
        </div>
      </div>
    </div>
  </section>
</section>  