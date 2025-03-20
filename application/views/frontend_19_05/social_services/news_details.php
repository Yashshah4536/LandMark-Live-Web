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
        <h3><?php echo $group_name; ?></h3>
      </header>
      <div class="row about-cols">
        <?php
        if (isset($news))
        {
            foreach ($news as $key => $data)
            {
                ?>
                <div class="col-lg-6 col-sm-4 wow fadeInUp">
                  <div class="about-col">
                    <?php
                    if (!empty($data->fileUpload) && $data->postTypeId == 2)
                    {
                        ?>
                        <div class="col-lg-12">
                          <div class="img">
                            <img src="<?php echo SITE_URL . 'assets/upload/' . $data->fileUpload; ?>" alt="" class="img-fluid">
                          </div>
                        </div>  
                        <?php echo $data->description; ?>
                        <div class="col-lg-12 text-right"> - <?php echo $data->postBy; ?></div>   
                        <?php
                    }
                    else
                    {
                        ?>
                        <?php echo $data->description; ?>
                        <div class="col-lg-12 text-right"> - <?php echo $data->postBy; ?></div>
                        <?php
                    }
                    ?>
                  </div>
                </div>
                <?php
            }
        }
        ?>
      </div>
    </div>
  </section>
</section>  