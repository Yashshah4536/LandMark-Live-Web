<style>
  .input-group-addon{padding: 6px 10px;}
  .news_active {   font-weight: bold;
                   border-block-end: 1px solid;
                   padding: 10px; }
  </style> 
  <div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_user" name="frm_user" action="<?php echo SITE_URL ?>user/manage" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-6">
              <div class="box-header with-border">
                <h3 class="box-title">User Information</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12" id="div_txtName">
                    <label for="txtName">Name:</label>   <?php echo $details->name; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">Username:</label>   <?php echo $details->username; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtMobile">
                    <label for="txtMobile">Mobile No:</label>    <?php echo $details->phone_no; ?>
                  </div>
                  <div class="col-md-6" id="div_txtEmail">
                    <label for="txtEmail">Email:</label>    <?php echo $details->email; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_ddlGender">
                    <label for="ddlGender">Gender: </label>   <?php
                    if ($details->gender == 0)
                    {
                        echo 'Male';
                    }
                    else if ($details->gender == 1)
                    {
                        echo "Female";
                    }
                    else
                    {
                        echo " ";
                    }
                    ?>
                  </div>
                  <div class="col-md-6" id="div_txtBirthday">
                    <label for="txtBirthday">Birthday: </label>    <?php echo $details->birthday; ?>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6" id="div_imgProfile">
                    <label for="imgProfile">Profile Image:</label>
                    <?php
                    if ($details->profile_pic == "")
                    {
                        ?>
                        <img src ="http://landmarklive.in/uploads/user.png" width="100px;"/>
                        <?php
                    }
                    else
                    {
                        ?>
                        <img src ="http://landmarklive.in/uploads/<?php echo $details->profile_pic; ?>" width="100px;"/>
                    <?php }
                    ?>
                  </div>
                </div>
              </div> 
            </div>

                <div class="col-md-6" id="assign_news">
                  <div class="btn-group">
                    <a class="btn btn-block btn-primary" data-toggle="modal" href="#change_password" onclick="clear_data($('#change_password'), 'Change Password');">Change Password</a>
                  </div>
                </div>
          </div>
          <div class="row">
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $details->id; ?>" />
        <div class="box-footer">
          <a href=" <?php echo SITE_URL; ?>user/edit/<?php echo $details->id; ?>" class="btn btn-primary">Edit</a>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>

<?php include_once('change_password.php'); ?>
<script>

    function back_click()
    {
      window.location = SITE_URL + "user";
    }

</script>