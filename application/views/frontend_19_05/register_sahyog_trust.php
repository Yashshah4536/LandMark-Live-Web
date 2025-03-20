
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
        <p>Make NON PFC User for Sahyog Trust</p>
      </div>
      <form action="<?php echo SITE_URL; ?>registers/manage_sahyog_user" method="post" role="form" class="contactForm" onsubmit="return confirm('Do you really want to save?');" enctype="multipart/form-data"> 
        <div class="form-row">
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="PFC No" required name="txtPfc" id="txtPfc" value="" onblur="get_parent_details();" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="Head of the Family Name" required name="txtParentName" id="txtParentName" value="" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-4"> 
            <select name="ddlRelation" id="ddlRelation" class="form-control col-md-12">
              <option value="">Select Relation with Head of Family</option>
              <option value="0">Daughter</option>
              <option value="1">Sister</option>
            </select>
          </div>
        </div>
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
          <div class="form-group col-md-12"> 
            <input type="text" placeholder="Address" required name="txtAddress" id="txtAddress" value="" class="form-control col-md-12" />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="City" required name="txtCity" id="txtCity" value="" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-4"> 
            <input type="text" placeholder="Birthdate" required name="txtBirthdate" id="txtBirthdate" value="" class="form-control col-md-12" />
          </div>
          <div class="form-group col-md-4"> 
            <input id='upload' name="fuPhoto" id="fuPhoto" type="file"  />
          </div>
        </div>

        <div class="text-center " style="width: 100%;  clear: both; margin: 60px 0 0 0;"><button type="submit">Save</button></div>
      </form>
    </div>
  </section>
</section>