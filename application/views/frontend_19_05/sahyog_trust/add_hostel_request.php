<style>
  #header { background: rgba(0, 0, 0, 0.9);
            padding: 20px 0;
            height: 72px;
            transition: all 0.5s; }

  #contact { padding-top:120px}
</style>     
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
</style>

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/select2.min.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

<section id="sahyog_trust" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">

      <div class="section-header">
        <div style="text-align:right">
          <!-- <a href="<?php echo base_url(); ?>view_sadharmikrequest">View My Request</a> -->
        </div>
        <h3>Rooms</h3>
        <p>Make Hostel Request</p>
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
        <form action="<?php echo SITE_URL ?>sahyog_trust/manage_hostel_request" method="post" role="form" class="contactForm" onsubmit="return confirm('Do you really want to save?');" multipart="" enctype="multipart/form-data"> 
          <div class="form-row">
            <?php
            $cnt = 0;
            ?>
            <div class="form-row col-md-12"> 
              <label>Member Name</label>
              <select class="form-control select2 col-md-5" onchange="fillMemberDetails();" style="border-radius: none; height: 30px;" name="ddlMemberName" id="ddlMemberName">
                <option value="0">Select Member Name</option>
                <?php
                foreach ($family as $member)
                {
                    $cnt++;
                    ?>
                    <option value="<?= $member->name; ?>"><?= $member->name; ?></option>
                    <?php
                }
                ?>
              </select>
            </div>
            <?php
            ?>
          </div>
      </div>
      <br />
      <div class="form-row">
        <div class="form-group col-md-8"> 
          <label>Address</label>
          <input type="text" name="txtAddress" id="txtAddress" required placeholder="Address" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4" style="height: 150px;"> 
          <img name="imgUser" id="imgUser" style="height: 100%;">
          <input type="hidden" name="hidImage" id="hidImage" />
        </div> 
      </div>
      <div class="form-row">
        <div class="form-group col-md-4"> 
          <label>Occupation</label>
          <input type="text" name="txtOccupation" id="txtOccupation" required placeholder="Occupation" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4"> 
          <label>Mobile No</label>
          <input type="text" name="txtMobileNo" id="txtMobileNo" required placeholder="Mobile No" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4"> 
          <label>Date of birth</label>
          <input type="text" name="txtDob" id="txtDob" required placeholder="Date of birth" value="" class="form-control col-md-12" />
        </div> 


        <div class="form-group col-md-4"> 
          <label>Office Name</label>
          <input type="text" name="txtOfficeName" id="txtOfficeName" required placeholder="Office Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-4"> 
          <label>Address of Office</label>
          <input type="text" name="txtOfficeAddress" id="txtOfficeAddress" required placeholder="Address of Office" value="" class="form-control col-md-12" />
        </div> 
      </div>
      <div class="form-row">
        <div class="form-group col-md-4"> 
          <label>Office Contact no</label>
          <input type="text" name="txtOfficeContact" id="txtOfficeContact" required placeholder="Office Contact no" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4"> 
          <label>Reference</label>
          <input type="text" name="txtReference" id="txtReference" required placeholder="Reference" value="" class="form-control col-md-12" />
        </div> 
      </div>
      <div class="text-center " style="width: 100%;  clear: both; margin: 60px 0 0 0;"><button type="submit">Save</button></div>
      </form>
    </div>
    </div>
  </section> 
</section>
  <!--<script src="https://www.jquery-az.com/jquery/js/multiselect-checkbox/jquery.multiselect.js"></script> -->
<script>
    /*      $('select[multiple]').multiselect({
     columns: 1,
     placeholder: 'Select Members'
     });*/

    function fillMemberDetails()
    {
      var val = $("#ddlMemberName").val();
      $.ajax({
        url: "<?php echo SITE_URL ?>sahyog_trust/get_member_detail",
        type: "post",
        data: {cid: val},
        dataType: 'json',
        success: function (resdata) {
          var status = resdata.status;
          var result = resdata.result;
          $("#txtAddress").val(result.address);
          $("#txtOccupation").val(result.PresentActivity);
          $("#txtMobileNo").val(result.MobileNo);
          $("#txtDob").val(result.DateofBirth);
          $("#imgUser").attr('src', result.Photo);
          $("#hidImage").val(result.Photo);
        }
      });
    }
</script>
