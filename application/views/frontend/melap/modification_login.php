
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <form method="post" id="frm_modification">
          <div class="alert alert-danger hide" id="danger_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="danger_msg"></span>
          </div>
          <div class="alert alert-success hide" id="success_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="success_msg"></span>
          </div>
          <div class="row">
            <div class="col-md-3">
              <label>Enter SN</label>
              <input type="text" class="form-control" id="txtSN" placeholder="Enter SN">
            </div>
            <div class="col-md-3">
              <label>Mobile No</label>
              <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" disabled="true">
            </div>
            <div class="col-md-3">
              <label>Email</label>
              <input type="text" class="form-control" id="txtEmail" name="txtEmail" disabled="true">
            </div>
          </div>
          <br/>
          <div class="row" id="div_send_otp">
            <div class="col-md-2">
              <a type="button" id="send_otp" class="btn btn-primary btn-block btn-flat" onclick="send();">Send OTP</a>  
            </div>
          </div>
          <br/>
          <div class="row" id="div_otp" style="display: none;">
            <div class="col-md-3">
              <label>Enter OTP</label>
              <input type="text" class="form-control" id="txtOTP" placeholder="Enter OTP">
            </div>
          </div>
          <br/>
          <div class="row" id="div_login" style="display: none;">
            <div class="col-md-2">
              <input type="button" id="btnLogin" name="btnLogin" class="btn btn-primary btn-block btn-flat" onclick="verify();" value="Submit"/>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function send()
{
  var SN = $('#txtSN').val();
  
  if (SN == '')
    return;

  var params =
          {
            'SN': SN,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_melap/send_otp",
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
                  $('#txtMobileNo').val(response.mobile_no);
                  $('#txtEmail').val(response.email_address);

                  $('#danger_msg_div').removeClass('show');
                  $('#danger_msg_div').addClass('hide');

                  $('#success_msg_div').removeClass('hide');
                  $('#success_msg_div').addClass('show');
                  $('#success_msg').html(message);

                  $('#txtSN').attr("disabled", "true");
                  $('#div_send_otp').hide();

                  $('#div_otp').show();
                  $('#div_login').show();
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtSN').removeAttr("disabled");
                  $('#div_send_otp').show();

                  $('#div_otp').hide();
                  $('#div_login').hide();
                }
              } 
              catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
  };

function verify()
{
  event.preventDefault();

  var SN = $('#txtSN').val();  
  var otp = $('#txtOTP').val();
  
  var params = {
    'SN': SN,
    'otp': otp,
  }
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_melap/verify_otp",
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

                  $('#success_msg_div').removeClass('hide');
                  $('#success_msg_div').addClass('show');
                  $('#success_msg').html(message);

                  setTimeout(function () {
                    window.location = SITE_URL + "social/melap/modification_form";
                  }, 800);

                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtSN').removeAttr("disabled");
                  $('#div_send_otp').show();

                  $('#div_otp').hide();
                  $('#div_login').hide();

                  $('#txtSN').val("");
                  $('#txtMobileNo').val("");
                  $('#txtEmail').val("");
                  $('#txtOTP').val("");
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
