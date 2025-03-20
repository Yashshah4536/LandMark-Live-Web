<div class="row">
  <div class="col-xs-12">
    <div class="box">
    <?php
    $data = get_close_date();
    if ($data->remarks != '')
    {
    ?>
      <div class="box-header">
        <h3><?php echo $data->remarks; ?></h3>
      </div>
    <?php
    }
    else
    {
    ?>      
      <div class="box-body">
        <div class="alert alert-danger hide" id="danger_msg_div">
          <button class="close" data-close="alert"></button>
          <span id="danger_msg"></span>
        </div>
        <div class="alert alert-success hide" id="success_msg_div">
          <button class="close" data-close="alert"></button>
          <span id="success_msg"></span>
        </div>
        <div id="src_pfc">
          <div class="row">
            <div class="col-md-3">
              <label>Enter Source PFC No</label>
              <input type="text" class="form-control" id="txtSrcPfcno" placeholder="Enter PFC No">
            </div>
            <div class="col-md-3">
              <label>Mobile No</label>
              <input type="text" class="form-control" id="txtSrcMobileNo" name="txtMobileNo" disabled="true">
            </div>
            <div class="col-md-3">
              <label>Email</label>
              <input type="text" class="form-control" id="txtSrcEmail" name="txtEmail" disabled="true">
            </div>
          </div>
          <br/>
          <div class="row" id="div_src_send_otp">
            <div class="col-md-2">
              <a type="button" id="send_otp_src" class="btn btn-primary btn-block btn-flat" onclick="send_otp_src();">Send OTP</a>  
            </div>
          </div>
          <br/>
          <div class="row" id="div_src_otp" style="display: none;">
            <div class="col-md-3">
              <label>Enter OTP</label>
              <input type="text" class="form-control" id="txtSrcOTP" placeholder="Enter OTP">
            </div>
          </div>
          <br/>
          <div class="row" id="div_src_verify" style="display: none;">
            <div class="col-md-2">
              <input type="button" id="btn_src_verify" name="btn_src_verify" class="btn btn-primary btn-block btn-flat" onclick="verify_src();" value="Verify"/>
            </div>
          </div>
        </div>

        <div id="div_dest_pfc" style="display: none;">
          <div class="row">
            <div class="col-md-3">
              <label>Enter Destination PFC No</label>
              <input type="text" class="form-control" id="txtDestPfcno" placeholder="Enter PFC No">
            </div>
            <div class="col-md-3">
              <label>Mobile No</label>
              <input type="text" class="form-control" id="txtDestMobileNo" name="txtMobileNo" disabled="true">
            </div>
            <div class="col-md-3">
              <label>Email</label>
              <input type="text" class="form-control" id="txtDestEmail" name="txtEmail" disabled="true">
            </div>
          </div>
          <br/>
          <div class="row" id="div_dest_send_otp">
            <div class="col-md-2">
              <a type="button" id="send_otp_dest" class="btn btn-primary btn-block btn-flat" onclick="send_otp_dest();">Send OTP</a>  
            </div>
          </div>
          <br/>
          <div class="row" id="div_dest_otp" style="display: none;">
            <div class="col-md-3">
              <label>Enter OTP</label>
              <input type="text" class="form-control" id="txtDestOTP" placeholder="Enter OTP">
            </div>
          </div>
          <br/>
          <div class="row" id="div_dest_verify" style="display: none;">
            <div class="col-md-2">
              <input type="button" id="btn_dest_verify" name="btn_dest_verify" class="btn btn-primary btn-block btn-flat" onclick="verify_dest();" value="Submit"/>
            </div>
          </div>
        </div>
      </div>
    <?php
    }
    ?>
    </div>
  </div>
</div>

<script>

function send_otp_src()
{
  var pfc_no = $('#txtSrcPfcno').val();
  
  if (pfc_no == '')
    return;

  var params =
          {
            'pfc_no': pfc_no,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_login/send_otp",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  $('#txtSrcMobileNo').val(response.mobile_no);
                  $('#txtSrcEmail').val(response.email_address);

                  $('#danger_msg_div').removeClass('show');
                  $('#danger_msg_div').addClass('hide');

                  $('#success_msg_div').removeClass('hide');
                  $('#success_msg_div').addClass('show');
                  $('#success_msg').html(message);

                  $('#txtSrcPfcno').attr("disabled", "true");
                  $('#div_src_send_otp').hide();

                  $('#div_src_otp').show();
                  $('#div_src_verify').show();
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtSrcPfcno').removeAttr("disabled");
                  $('#div_src_send_otp').show();

                  $('#div_src_otp').hide();
                  $('#div_src_verify').hide();
                }
              } 
              catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                $('#src_message').html(message);
              }
            }
          });
};

function verify_src()
{
  event.preventDefault();

  var src_pfc_no = $('#txtSrcPfcno').val();  
  var src_otp = $('#txtSrcOTP').val();
  
  var params = {
    'pfc_no': src_pfc_no,
    'otp': src_otp,
    'type': 1
  }
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_login/verify_otp",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  $('#danger_msg_div').removeClass('show');
                  $('#danger_msg_div').addClass('hide');

                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#div_src_send_otp').hide();

                  $('#div_src_otp').hide();
                  $('#div_src_verify').hide();

                  $('#div_dest_pfc').show();
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtSrcPfcno').removeAttr("disabled");
                  $('#div_src_send_otp').show();

                  $('#div_src_otp').hide();
                  $('#div_src_verify').hide();

                  $('#txtSrcPfcno').val("");
                  $('#txtSrcMobileNo').val("");
                  $('#txtSrcEmail').val("");
                  $('#txtSrcOTP').val("");
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}

function send_otp_dest()
{
  var pfc_no = $('#txtDestPfcno').val();
  
  if (pfc_no == '')
    return;

  var params =
          {
            'pfc_no': pfc_no,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_login/send_otp",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  $('#txtDestMobileNo').val(response.mobile_no);
                  $('#txtDestEmail').val(response.email_address);

                  $('#danger_msg_div').removeClass('show');
                  $('#danger_msg_div').addClass('hide');

                  $('#success_msg_div').removeClass('hide');
                  $('#success_msg_div').addClass('show');
                  $('#success_msg').html(message);

                  $('#txtDestPfcno').attr("disabled", "true");
                  $('#div_dest_send_otp').hide();

                  $('#div_dest_otp').show();
                  $('#div_dest_verify').show();
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtDestPfcno').removeAttr("disabled");
                  $('#div_dest_send_otp').show();

                  $('#div_dest_otp').hide();
                  $('#div_dest_verify').hide();
                }
              } 
              catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                $('#dest_message').html(message);
              }
            }
          });
  };

function verify_dest()
{
  event.preventDefault();

  var dest_pfc_no = $('#txtDestPfcno').val();  
  var dest_otp = $('#txtDestOTP').val();
  
  var params = {
    'pfc_no': dest_pfc_no,
    'otp': dest_otp,
    'type': 2
  }
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_login/verify_otp",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  $('#danger_msg_div').removeClass('show');
                  $('#danger_msg_div').addClass('hide');

                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#div_dest_send_otp').hide();

                  $('#div_dest_otp').hide();
                  $('#div_dest_verify').hide();

                  window.location = SITE_URL + "social/darshika/merge_family";
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtDestPfcno').removeAttr("disabled");
                  $('#div_dest_send_otp').show();

                  $('#div_dest_otp').hide();
                  $('#div_dest_verify').hide();

                  $('#txtDestPfcno').val("");
                  $('#txtDestMobileNo').val("");
                  $('#txtDestEmail').val("");
                  $('#txtDestOTP').val("");
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}

</script>
