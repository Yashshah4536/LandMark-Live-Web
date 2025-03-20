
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
        <p>Make Sahyog Request</p>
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
        <form action="<?php echo SITE_URL ?>sahyog_trust/manage_sahyog_requests" method="post" role="form" class="contactForm" onsubmit="return confirm('Do you really want to save?');" multipart="" enctype="multipart/form-data"> 
          <div class="form-row">
            <?php
            $cnt = 0;
            foreach ($family as $member)
            {
                $cnt++;
                ?>
                <div class="form-row col-md-12"> 
                  <input type="text" class="form-control col-md-4" style="margin-bottom: 10px; margin-right: 20px;" name="txt_name_<?php echo $cnt; ?>" id="txt_name_<?php echo $cnt; ?>" value="<?php echo $member->name; ?>" readonly  />
                  <select class="form-control select2 col-md-5" style="border-radius: none; height: 30px;" multiple="multiple" name="category_<?php echo $cnt; ?>[]" id="category_<?php echo $cnt; ?>[]">
                    <option value="0">Select category</option>
                    <?php
                    if (count($categories) > 0)
                    {
                        for ($k = 0; $k < count($categories); $k++)
                        {
                            if ($member->age > 65 || $categories[$k]->id != 1)
                            {
                                ?>

                                <option value="<?= $categories[$k]->id ?>" data-typeid="<?= $categories[$k]->id ?>"><?= $categories[$k]->name ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                  </select>
                </div>
                <?php
            }
            ?>
          </div>
      </div>
      <label for='upload'>Bank Details:</label>
      <div class="form-row">

        <div class="form-group col-md-6"> 
          <input type="text" name="account_name" id="account_name" required placeholder="A/C Holder Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-6"> 
          <input type="text" name="ac_no" id="ac_no" required placeholder="A/C No" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4"> 
          <input type="text" name="bank_name" id="bank_name" required placeholder="Bank Name" value="" class="form-control col-md-12" />
        </div> 


        <div class="form-group col-md-4"> 
          <input type="text" name="branch_name" id="branch_name" required placeholder="Branch Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-4"> 
          <input type="text" name="ifcs_code" id="ifcs_code" required placeholder="IFSC Code" value="" class="form-control col-md-12" />
        </div> 
      </div>
      <label for='upload'>Bank Details for Vatsalya Purti:</label>
      <div class="form-row">

        <div class="form-group col-md-6"> 
          <input type="text" name="account_name1" id="account_name1" required placeholder="A/C Holder Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-6"> 
          <input type="text" name="ac_no1" id="ac_no1" required placeholder="A/C No" value="" class="form-control col-md-12" />
        </div> 
        <div class="form-group col-md-4"> 
          <input type="text" name="bank_name1" id="bank_name1" required placeholder="Bank Name" value="" class="form-control col-md-12" />
        </div> 


        <div class="form-group col-md-4"> 
          <input type="text" name="branch_name1" id="branch_name1" required placeholder="Branch Name" value="" class="form-control col-md-12" />
        </div> 

        <div class="form-group col-md-4"> 
          <input type="text" name="ifcs_code1" id="ifcs_code1" required placeholder="IFSC Code" value="" class="form-control col-md-12" />
        </div> 
      </div>
      <div class="form-group  col-md-6" style="float:left; padding-left:0px">
        <input type="text" class="form-control col-md-12" name="filename" id="filename" placeholder="Enter File name"   style="float:left"/>
        <!-- <div id="unit" class="col-md-1" style="float:right"></div>
         <input type="hidden" name="unit" id="u" value="" />-->
        <div class="validation"></div> 
      </div> 
      <div class="form-group  col-md-6" style="float:right;">
        <label for='upload'>Add Attachments:</label>
        <input id='upload' name="upload[]" type="file" multiple="multiple" />
      </div>

      <div class="text-center " style="width: 100%;  clear: both; margin: 60px 0 0 0;"><button type="submit">Save</button></div>
      </form>
    </div>
  </section>

</section>