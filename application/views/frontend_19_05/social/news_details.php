<?php

foreach ($data as $news)
{
    ?>
    <section class="section-sm bg-gray">
      <div class="container">
        <div class="row">
          <div class="col-12 mb-4">
            <img src="<?php echo $news->fileUpload; ?>" alt="blog-thumb" class="img-fluid w-100" style="height: 200px !important; width: 150px !important;">
          </div>
          <div class="col-12">
            <ul class="list-inline">
              <li class="list-inline-item mr-4 mb-3 mb-md-0 text-light"><span class="font-weight-bold mr-2">Posted By:</span><?php echo $news->postBy; ?></li>
              <li class="list-inline-item mr-4 mb-3 mb-md-0 text-light"><?php echo $news->cdate; ?></li>
            </ul>
          </div>
          <!-- border -->
          <div class="col-12 mt-4">
            <div class="border-bottom border-primary"></div>
          </div>
          <!-- blog contect -->
          <div class="col-12 mb-5" style="color: <?php echo $news->text_color; ?> !important;">
            <?php echo $news->description; ?>
          </div>
        </div>
      </div>
    </section> <br />
<?php } ?>