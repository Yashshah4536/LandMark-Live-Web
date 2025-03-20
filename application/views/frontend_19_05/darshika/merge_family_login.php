<div class="row">
  <div class="col-lg-12">
    <h2 class="section-title">Merge Family Request</h2>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mb-4 mb-lg-0">
    <form method="post" class="form-horizontal" id="frm_merge_family" name="frm_merge_family" enctype="multipart/form-data" >
      <div class="row">
        <div class="col-3">
          <label>Enter Source PFC No</label>
          <input type="text" class="form-control mb-3" id="txtSrcPfcno" name="txtSrcPfcno" placeholder="PFC No">
        </div>
        <div class="col-3 mt-4">
          <button type="button" class="btn btn-primary btn-xs" id="btnSrcSendOTP" name="btnSrcSendOTP" onclick="send_otp_src();">Send OTP</button>
        </div>
        <div class="col-3">
          <label>Enter Destination PFC No</label>
          <input type="text" class="form-control mb-3" id="txtDestPfcno" name="txtDestPfcno" placeholder="PFC No">
        </div>
        <div class="col-3 mt-4">
          <button type="button" class="btn btn-primary btn-xs" id="btnDestSendOTP" name="btnDestSendOTP" onclick="send_otp_dest();">Send OTP</button>
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <label>Mobile No</label>
          <input type="text" class="form-control mb-3" id="txtSrcMobileNo" name="txtSrcMobileNo" disabled="true">
        </div>
        <div class="col-3">
          <label>Email</label>
          <input type="text" class="form-control mb-3" id="txtSrcEmail" name="txtSrcEmail" disabled="true">
        </div>
        <div class="col-3">
          <label>Mobile No</label>
          <input type="text" class="form-control mb-3" id="txtDestMobileNo" name="txtDestMobileNo" disabled="true">
        </div>
        <div class="col-3">
          <label>Email</label>
          <input type="text" class="form-control mb-3" id="txtDestEmail" name="txtDestEmail" disabled="true">
        </div>
      </div>
      <div class="row">
        <div class="col-6">
          <span id="src_message" style="color: green;"></span>
        </div>
        <div class="col-6">
          <span id="dest_message" style="color: green;"></span>
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <label>Enter OTP</label>
          <input type="text" class="form-control mb-3" id="txtSrcOTP" name="txtSrcOTP">
        </div>
        <div class="col-3">
        </div>
        <div class="col-3">
          <label>Enter OTP</label>
          <input type="text" class="form-control mb-3" id="txtDestOTP" name="txtDestOTP">
        </div>
        <div class="col-3">
        </div>
      </div>
      <br/><br/>
      <div class="row">
        <div class="col-3">
          <button type="button" class="btn btn-primary btn-sm" id="submit" onclick="verify();">Submit</button>
        </div>
      </div>
    </form>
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
                  $('#txtSrcMobileNo').val(response.mobile_no);
                  $('#txtSrcEmail').val(response.email_address);
                  $('#src_message').html(message);
                }
                else 
                {
                  $('#src_message').html(response.message);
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
                  $('#txtDestMobileNo').val(response.mobile_no);
                  $('#txtDestEmail').val(response.email_address);
                  $('#dest_message').html(message);
                }
                else 
                {
                  $('#dest_message').html(response.message);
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

function verify()
{
  var src_pfc_no = $('#txtSrcPfcno').val();  
  var src_otp = $('#txtSrcOTP').val();
  var dest_pfc_no = $('#txtDestPfcno').val();  
  var dest_otp = $('#txtDestOTP').val();
  
  var params = {
    'src_pfc_no': src_pfc_no,
    'src_otp': src_otp,
    'dest_pfc_no': dest_pfc_no,
    'dest_otp': dest_otp,
  }
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_darshika/verify_otp_merge",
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
                    window.location = SITE_URL + "social/darshika/merge_family";
                } 
                else 
                {
                  notify_user("error", "Error", response.message);
                  $('#txtSrcPfcno').val("");
                  $('#txtDestPfcno').val("");
                  $('#txtSrcMobileNo').val("");
                  $('#txtDestMobileNo').val("");
                  $('#txtSrcEmail').val("");
                  $('#txtDestEmail').val("");
                  $('#txtSrcOTP').val("");
                  $('#txtDestOTP').val("");
                  $('#src_message').html("");
                  $('#dest_message').html("");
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
