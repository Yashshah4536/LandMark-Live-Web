function send_otp()
{
  var mobile_no = $('#txtMobile').val();
  
  if (mobile_no == '')
    return;

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': $('#ddlEvent').val(),
            'mobile_no': mobile_no
          };

  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/check_visitor_validity",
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
                  $.ajax(
                  {
                    type: "POST",
                    url: SITE_URL + "front/send_otp",
                    data: params,
                    cache: false,
                    dataType: 'json',
                    success: function (response)
                    {
                      try
                      {
                        var status = response.status;
                        var message = response.message;

                        $("#page_loader").addClass("hide");
                        $("#page_loader").removeClass("show");  

                        if (status == true)
                        {
                          $('#div_details').show();

                          $('#danger_msg_div').removeClass('show');
                          $('#danger_msg_div').addClass('hide');

                          $('#success_msg_div').removeClass('hide');
                          $('#success_msg_div').addClass('show');
                          $('#success_msg').html(message);

                          $('#txtMobile').attr("disabled", "true");
                          $('#div_send_otp').hide();

                          $('#div_verify_otp').show();
                          $('#txtOTP').val('');

                          $('#div_submit').show();
                        } 
                        else 
                        {
                          $('#success_msg_div').removeClass('show');
                          $('#success_msg_div').addClass('hide');

                          $('#danger_msg_div').removeClass('hide');
                          $('#danger_msg_div').addClass('show');
                          $('#danger_msg').html(message);

                          // $('#txtPFCNo').removeAttr("disabled");
                          $('#div_send_otp').show();

                          $('#div_veridy_otp').hide();
                        }
                      } 
                      catch (e)
                      {
                        var message = "Exception while request. Please try again." + e;
                        notify_user("error", "Error", message);
                      }
                    }
                  });
                }
                else 
                {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");

                  alert(message);
                }
              } 
              catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}

function verify_otp()
{
  var mobile_no = $('#txtMobile').val();  
  var otp = $('#txtOTP').val();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");
  
  var params = {
    'mobile_no': mobile_no,
    'otp': otp
  }

  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/verify_otp",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                $("#page_loader").addClass("hide");
                $("#page_loader").removeClass("show");  

                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  $('#danger_msg_div').removeClass('show');
                  $('#danger_msg_div').addClass('hide');

                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#div_verify_otp').hide();
                  $('#div_send_otp').hide();
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  // $('#txtPFCNo').removeAttr("disabled");
                  $('#div_send_otp').show();
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}

function get_pfc_members()
{
  var pfc_no = $('#txtPFCNo').val();

  if (pfc_no == '')
  {
    $('#ddlPFCMembers').empty();
    return;
  }

  $('#ddlPFCMembers').removeAttr('disabled');

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/get_pfc_members",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");  

                  var status = response.status;
                  var message = response.message;

                  if (status == true)
                  {
                    $('#members').show();

                    $('#ddlPFCMembers').empty();
                    $('#ddlPFCMembers').append('<option value="">Select Member</option');

                    var data = response.data;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlPFCMembers').append('<option value="' + list.id + '">' + list.first_name + ' ' + list.middle_name + ' ' + list.family_surname + '</option>');
                    });
                  } 
                  else 
                  {
                    alert(message);
                  }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
}

function get_pfc_member_details()
{
  var pfc_no = $('#txtPFCNo').val();
  var member_id = $('#ddlPFCMembers').val();

  if (member_id == '')
  {
    return;
  }

  $('#member_details').show();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'pfc_no': pfc_no,
            'member_id': member_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/get_member_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");  

                  var status = response.status;
                  var message = response.message;

                  if (status == true)
                  {
                    var data = response.data;
                    
                    $('#txtName').val(data.first_name + ' ' + data.middle_name + ' ' + data.family_surname);
                    // $('#div_name').hide();
                    $('#txtMobile').val(data.mobile_no);
                    $('#ddlGender').val(data.gender);
                    $('#txtAge').val(data.age);
                    $('#ddlGender').trigger('change');

                    $('#ddlGender').attr('disabled', 'true');
                    $('#txtAge').attr('disabled', 'true');

                    $('#danger_msg_div').removeClass('show');
                    $('#danger_msg_div').addClass('hide');

                    $('#success_msg_div').removeClass('show');
                    $('#success_msg_div').addClass('hide');

                    $('#div_verify_otp').hide();
                    $('#div_send_otp').show();

                    $('#div_submit').hide();
                  } 
                  else 
                  {
                    alert(message);
                  }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
}

function show_visitor_form()
{
  var cbPFCNo = $('#cbPFCNo').is(":checked");
  if (cbPFCNo)
  {
    $('#div_name').show();
    $('#member_details').show();
    $('#pfc_member').hide();

    $('#txtPFCNo').val('');
    $('#txtName').val('');
    $('#ddlGender').val('');
    $('#txtAge').val('');
    $('#txtMobile').val('');
    $('#ddlGender').trigger('change');

    $('#ddlGender').removeAttr('disabled');
    $('#txtAge').removeAttr('disabled');
    $('#txtMobile').removeAttr('disabled');
  }
  else
  {
    $('#pfc_member').show();
    $('#member_details').hide();
    $('#div_name').hide();
  }

  $('#members').hide();

  $('#danger_msg_div').removeClass('show');
  $('#danger_msg_div').addClass('hide');

  $('#success_msg_div').removeClass('show');
  $('#success_msg_div').addClass('hide');

  $('#div_verify_otp').hide();
  $('#div_send_otp').show();

  $('#div_submit').hide();
}

$('#frm_visitor').on('submit', function (event)
{
  event.preventDefault();

  var mobile_no = $('#txtMobile').val();  
  var otp = $('#txtOTP').val();

  var formData = new FormData(this);
  formData.append('txtPFCNo', $('#txtPFCNo').val());
  formData.append('ddlGender', $('#ddlGender').val());
  formData.append('txtAge', $('#txtAge').val());
  formData.append('txtMobile', $('#txtMobile').val());

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");
  
  var params = {
    'mobile_no': mobile_no,
    'otp': otp
  }

  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/verify_otp",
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

                  $('#div_verify_otp').hide();
                  $('#div_send_otp').hide();
                
                  $.ajax(
                          {
                            method: 'POST',
                            url: SITE_URL + "front/register_visitor",
                            data: formData,
                            processData: false,
                            contentType: false,
                            cache: false,
                            dataType: 'json'
                          })
                          .done(function (response)
                          {
                            try
                            {
                              $("#page_loader").addClass("hide");
                              $("#page_loader").removeClass("show");

                              var status = response.status;
                              var message = response.message;

                              if (status == true)
                              {
                                alert(message);
                                location.reload();
                              } 
                              else 
                              {
                                alert(message);

                                $('#div_send_otp').show();
                                $('#txtOTP').val("");

                                $('#div_submit').hide();
                              }
                            } catch (e)
                            {
                              var message = "Exception while request. Please try again." + e;
                              notify_user("error", "Error", message);
                            }
                          });
                } 
                else 
                {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");  

                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  // $('#txtPFCNo').removeAttr("disabled");
                  $('#div_send_otp').show();

                  $('#txtOTP').val("");
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});
