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
  #about .about-col{min-height:150px;}
</style>

<section id="contact" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <header class="section-header">
        <h3>Dhanera Panjrapole</h3>
      </header>
      <div class="row about-cols">
        <div class="col-lg-3"></div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a href="<?php echo SITE_URL; ?>donor">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/donor.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Sahyog Donor</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a href="#">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/stock_new.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Live Stock</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a href="#">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/donationupdates.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Donation Updates</h2>
            </a>  
          </div>
        </div>
      </div>
    </div>
  </section>
</section>  