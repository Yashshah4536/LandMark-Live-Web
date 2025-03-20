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
        <h3>News</h3>
      </header>
      <div class="row about-cols">
        <div class="col-lg-3 col-sm-4 wow fadeInUp">
          <div class="about-col">
            <a href="<?php echo base_url() . "service/news/0"; ?>">
              <div class="img">
                <div class="icon"><img src="<?php echo base_url() . 'assets/frontend/img/allnews.png'; ?>" alt="" class="img-fluid"></div>
              </div>
              <h2 class="title">All News</h2>
            </a>  
          </div>
        </div>
        <?php
        if (isset($groups))
        {
            foreach ($groups as $data)
            {
                $category_url = SITE_URL . "social_service/news_details/" . $data->id;
                ?>
                <div class="col-lg-3 col-sm-4 wow fadeInUp">
                  <div class="about-col">
                    <a href="<?php echo $category_url; ?>">
                      <div class="img">
                        <div class="icon"><img src="<?php echo FRONT_ASSETS_URL . '/img/' . $data->icon_name; ?>" alt="" class="img-fluid"></div>
                      </div>
                      <h2 class="title" style="color:<?php echo $data->text_color; ?>"><?php echo $data->name; ?></h2>
                    </a>  
                  </div>
                </div>
                <?php
            }
        }
        ?>
      </div>
    </div>
  </section>
</div>  