
<section id="contact" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <header class="section-header">
        <h3><?php echo $title; ?></h3>
      </header>
      <div class="row about-cols">
        <div class="<?php echo $class; ?>"></div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a href="<?php echo $book_url; ?>">
              <div class="img">
                <div class="icon"><img src="<?php echo FRONT_ASSETS_URL; ?>img/darshika.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Book</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a href="<?php echo $add_form_url; ?>">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/newmemmber.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">New Entry Form</h2>
            </a>  
          </div>
        </div>
        <div class="col-lg-2 col-sm-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="about-col">
            <a href="<?php echo $edit_form_url; ?>">
              <div class="img">
                <div class="icon"> <img src="<?php echo FRONT_ASSETS_URL; ?>img/modfication.png" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">Modification Form</h2>
            </a>  
          </div>
        </div>
      </div>
    </div>
  </section>
</section>