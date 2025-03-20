
<section id="sahyog_trust" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <?php
      if ($status == TRUE)
      {
          ?>
          <div class="alert alert-success show" id="success_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="success_msg"><?php echo $message; ?></span>
          </div>
      <?php } ?>
      <div class="section-header">
        <h3>Register</h3>
        <p>Make User for Social Trust</p>
      </div>
      <form action="<?php echo SITE_URL; ?>registers/manage_social_user" method="post" role="form" class="contactForm" onsubmit="return confirm('Do you really want to save?');" enctype="multipart/form-data"> 
        <div class="form-row">
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="Name" required name="txtName" id="txtName" value="" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="Mobile No" required name="txtMobile" id="txtMobile" value="" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="Email" required name="txtEmail" id="txtEmail" value="" class="form-control col-md-12" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6"> 
            <input type="text" placeholder="Native" required name="txtNative" id="txtNative" value="" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-6"> 
            <input type="text" placeholder="City" required name="txtCity" id="txtCity" value="" class="form-control col-md-12" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6"> 
            <select name="ddlAge" id="ddlAge" class="form-control col-md-12">
              <option value="">Select Age Group</option>
              <option value="Below 18 years">Below 18 years</option>
              <option value="18 - 40 Years">18 - 40 Years</option>
              <option value="40 - 60 Years">40 - 60 Years</option>
              <option value="Above 60 Years">Above 60 Years</option>
            </select>
          </div>
          <div class="form-group col-md-4"> 
            <select name="ddlGender" id="ddlGender" class="form-control col-md-12">
              <option value="">Select Gender</option>
              <option value="0">Male</option>
              <option value="1">Female</option>
            </select>
          </div>
        </div>

        <div class="text-center " style="width: 100%;  clear: both; margin: 60px 0 0 0;"><button type="submit">Save</button></div>
      </form>
    </div>
  </section>
</section>