
<link href="https://www.jquery-az.com/jquery/css/jquery.multiselect.css" rel="stylesheet" type="text/css">
<style>
  .ms-options-wrap > .ms-options > ul li.selected label,
  .ms-options-wrap > .ms-options > ul label:hover {
    background-color: #63B1B1;
  }
  .ms-options ul{
    list-style: none;
    padding-left: 7px;
  }
  #footer {
    width: 100%;
    bottom: 0;
    position: relative;
  }
</style>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/plugins/select2/select2.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

<section id="sahyog_trust" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <div class="section-header">
        <h3>Sahyog</h3>
        <p>Make Sahyog Loan Request</p>
      </div>
      <div class="form">
        <?php
        $error_message = $this->session->flashdata('error_message');
        if (isset($error_message) && $error_message != '')
        {
            ?>
            <div class="msg"><?php echo $error_message; ?></div>
        <?php }
        ?>
        <div id="errormessage"></div>
        <form action="<?php echo SITE_URL ?>sahyog_trust/manage_loan" method="post" role="form" class="contactForm" onsubmit="return confirm('Do you really want to save?');"  enctype="multipart/form-data"> 

      </div>
      <div class="form-row">
        <div class="form-group col-md-6"> 
          <select class="form-control select2" style="border-radius: none; height: 30px;"  name="txtApplicantName" id="txtApplicantName">
            <option value="0">Select Applicant Name</option>
            <?php
            foreach ($family as $member)
            {
                ?>
                <option value="<?php echo $member->name; ?>"><?php echo $member->name; ?></option>
                <?php
            }
            ?>
          </select>
        </div>
        <div class="form-group col-md-6"> 
          <input type="text" name="txtAmount" id="txtAmount" required placeholder="Loan Amount" value="" class="form-control col-md-12" />
        </div> 
      </div>
      <div class="form-row">

        <div class="form-group col-md-6"> 
          <input type="text" name="txtAccountName" id="txtAccountName" required placeholder="A/C Holder Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-6"> 
          <input type="text" name="txtAccountNo" id="txtAccountNo" required placeholder="A/C No" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4"> 
          <input type="text" name="txtBank" id="txtBank" required placeholder="Bank Name" value="" class="form-control col-md-12" />
        </div> 


        <div class="form-group col-md-4"> 
          <input type="text" name="txtBranchName" id="txtBranchName" required placeholder="Branch Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-4"> 
          <input type="text" name="txtCode" id="txtCode" required placeholder="IFSC Code" value="" class="form-control col-md-12" />
        </div> 
      </div>
      <div class="form-group  col-md-6" style="float:left; padding-left:0px">
        <input type="text" class="form-control col-md-12" name="filename" id="filename" placeholder="Enter File name"   style="float:left"/>
        <!-- <div id="unit" class="col-md-1" style="float:right"></div>
         <input type="hidden" name="unit" id="u" value="" />-->
        <div class="validation"></div> 
      </div> 
      <div class="form-group  col-md-6" style="float:right;">
        <label for='upload'>Add Attachment:</label>
        <input id='upload' name="upload" type="file" />
      </div>

      <div class="text-center " style="width: 100%;  clear: both; margin: 60px 0 0 0;"><button type="submit">Save</button></div>
      </form>
    </div>
  </section>

</section>