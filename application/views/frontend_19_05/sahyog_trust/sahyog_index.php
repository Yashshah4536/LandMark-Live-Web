<section id="contact" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <header class="section-header">
        <h3>Sahyog</h3>
      </header>
      <div class="row about-cols">
        <div class="col-lg-4"></div>

        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a href="<?php echo SITE_URL; ?>sahyog_trust/add_sahyog_requests">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/newmemmber.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Add Request</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a href="<?php echo SITE_URL; ?>sahyog_trust/sahyog_requests">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/darshika.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">View my Requests</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <!--<a onclick="apply_loan();" > -->
            <a href="<?php echo SITE_URL; ?>sahyog_trust/loan">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/donation.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Sahyog Loan</h2>
            </a>  
          </div>
        </div>
      </div>
    </div>
  </section>
</section>
<?php include_once('add_sahyog_loan.php'); ?>
<script>
    $('a[href$="#login"]').on("click", function () {
      $('#login').modal('show');
    });

    function apply_loan()
    {
      $('#sahyog_loan').modal('show');


    }
</script>