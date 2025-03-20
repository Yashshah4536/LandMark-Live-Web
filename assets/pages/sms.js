$('#frm_sms').on('submit', function (event)
{
  event.preventDefault();

  var chk_month = dd_require($('#ddlCategory'), 'Please select Month');
  chk_month = $("#ddlCategory").val();
  console.log(chk_month);
  if (chk_month != null)
  {

    event.preventDefault();
    var txtSms = $('#txtSms').val();
    var ddlCategory = $("#ddlCategory").val();
    var data = $("#frm_sms").serialize() + "&ddlCategory=" + $("#ddlCategory").val()
    var formData = new FormData(this);
    formData.append("txtSms", txtSms);
    formData.append("ddlCategory", ddlCategory);
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "send_sms/send",
              data: data,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                  var status = response.status;
                  var details = response.details;
                  var message = response.message;
                  if (status == true)
                  {
                    // redirect to delivery order listing page.
                    //    window.location = SITE_URL + "send_sms";
                  } else {
                    alert(message);
                    notify_user("error", "Error", message);
                  }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  } else
  {
    alert("Please select month");
  }
});