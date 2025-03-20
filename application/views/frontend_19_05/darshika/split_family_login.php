<div class="row">
  <div class="col-lg-12">
    <h2 class="section-title">Split Family Request</h2>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mb-4 mb-lg-0">
    <form method="post" class="form-horizontal" id="frm_split_family_login" name="frm_split_family_login" enctype="multipart/form-data" >
      <div class="row">
        <div class="col-3">
          <label>Enter PFC No</label>
          <input type="text" class="form-control mb-3" id="txtPfcno" name="txtPfcno" placeholder="PFC No">
        </div>
        <div class="col-3">
          <label>Mobile No</label>
          <input type="text" class="form-control mb-3" id="txtMobileNo" name="txtMobileNo" disabled="true">
        </div>
        <div class="col-3">
          <label>Email</label>
          <input type="text" class="form-control mb-3" id="txtEmail" name="txtEmail" disabled="true">
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <button type="button" class="btn btn-primary btn-xs mb-3" id="btnSendOTP" name="btnSendOTP" onclick="send();">Send OTP</button>
        </div>
        <div class="col-6">
          <span id="message" style="color: green;"></span>
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <label>Enter OTP</label>
          <input type="text" class="form-control mb-3" id="txtOTP" name="txtOTP">
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <button type="button" class="btn btn-primary btn-sm" id="submit" onclick="verify();">Submit</button>
        </div>
      </div>
    </form>
    </div>
  </div>
<script>

function send()
{
  var pfc_no = $('#txtPfcno').val();
  
  if (pfc_no == '')
    return;

  var params =
          {
            'pfc_no': pfc_no,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_darshika/send_otp",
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
                  $('#message').html(message);
                } else {
                  $('#message').html(response.message);
                  notify_user("error", "Error", response.message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
  };

function verify()
{
  var pfc_no = $('#txtPfcno').val();  
  var otp = $('#txtOTP').val();
  
  var params = {
    'pfc_no': pfc_no,
    'otp': otp,
  }
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_darshika/verify_otp",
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
                  $('#message').html(message);

                  setTimeout(function () {
                    window.location = SITE_URL + "social/darshika/split_family";
                  }, 800);

                } else {
                  notify_user("error", "Error", response.message);
                  $('#txtPfcno').val("");
                  $('#txtMobileNo').val("");
                  $('#txtEmail').val("");
                  $('#txtOTP').val("");
                  $('#message').html("");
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
