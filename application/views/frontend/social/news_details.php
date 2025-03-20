<?php
foreach ($data as $news)
{
?>
  <div class="row bg-gray" style="margin: 10px; padding: 10px;">
    <div class="col-md-12">
      <img src="<?php echo $news->fileUpload; ?>" alt="<?php echo $news->newsGroupName; ?>" class="img-fluid w-100" style="height: 200px !important; width: 150px !important;">
    </div>
    <div class="col-md-12">
      <label>Posted By: <?php echo $news->postBy; ?></label> 
      <br/>         
      <label>Date: <?php echo $news->cdate; ?></label>
    </div>
    <div class="col-md-12" style="color: <?php echo $news->text_color; ?> !important;">
      <?php echo $news->description; ?>
    </div>
  </div>
<?php 
} 
?>