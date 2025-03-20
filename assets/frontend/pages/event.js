function send_otp()
{
  var event_id = $('#event_id').val();
  var pfc_no = $('#txtPFCNo').val();
  
  if (pfc_no == '')
    return;

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'pfc_no': pfc_no,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/check_validity",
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
                                  $('#div_details').show();

                                  $('#txtMobileNo').val(response.mobile_no);
                                  $('#txtEmail').val(response.email_address);

                                  $('#danger_msg_div').removeClass('show');
                                  $('#danger_msg_div').addClass('hide');

                                  $('#success_msg_div').removeClass('hide');
                                  $('#success_msg_div').addClass('show');
                                  $('#success_msg').html(message);

                                  $('#txtPFCNo').attr("disabled", "true");
                                  $('#div_send_otp').hide();

                                  $('#div_verify_otp').show();
                                } 
                                else 
                                {
                                  $('#success_msg_div').removeClass('show');
                                  $('#success_msg_div').addClass('hide');

                                  $('#danger_msg_div').removeClass('hide');
                                  $('#danger_msg_div').addClass('show');
                                  $('#danger_msg').html(message);

                                  $('#txtPFCNo').removeAttr("disabled");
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

function verify_otp(dharmshala = 0)
{
  var pfc_no = $('#txtPFCNo').val();  
  var otp = $('#txtOTP').val();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");
  
  var params = {
    'pfc_no': pfc_no,
    'otp': otp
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

                  if (dharmshala == 1)
                  {
                    get_confirm_pfc_members();
                  }
                  else
                  {                    
                    get_pfc_members();
                    $('#div_questionnaire').show();
                  }

                  $('#div_submit').show();
                } 
                else 
                {
                  $('#success_msg_div').removeClass('show');
                  $('#success_msg_div').addClass('hide');

                  $('#danger_msg_div').removeClass('hide');
                  $('#danger_msg_div').addClass('show');
                  $('#danger_msg').html(message);

                  $('#txtPFCNo').removeAttr("disabled");
                  $('#div_send_otp').show();

                  $('#div_verify_otp').hide();

                  $('#txtPFCNo').val("");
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

function get_pfc_members()
{
  var event_id = $('#event_id').val();
  var pfc_no = $('#txtPFCNo').val();

  if (pfc_no == '')
  {
    $('#pfc_members').empty();
    return;
  }

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/get_family_members",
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
                    $('#pfc_members').empty();
                    $('#pfc_members').append('<label>PFC Members</label><br/>');

                    var total_disabled = 0;
                    var selection_type = $('#selection_type').val();

                    var data = response.data;
                    $.each(data, function (index, list) 
                    {
                      var checked = '';
                      if (list.checked == 1)
                        checked = 'checked';

                      var disabled = '';
                      if (list.disabled == 1)
                      {
                        disabled = 'disabled';
                        total_disabled++;
                      }

                      if (selection_type == 1)
                      {
                        $('#pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkMembers[]" ' + checked + ' ' + disabled + ' value="' + list.id + '"> ' + list.first_name + ' ' + list.middle_name + ' ' + list.family_surname + ' [' + list.age + ']' + ' (' + list.gender_name + ')' + '</span><br/>');
                      }
                      else if (selection_type == 2)
                      {
                        if (list.checked == 1)
                          $('#pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkMembers[]" ' + checked + ' ' + disabled + ' value="' + list.id + '"> ' + list.first_name + ' ' + list.middle_name + ' ' + list.family_surname + ' [' + list.age + ']' + ' (' + list.gender_name + ')' + '</span><br/>');
                        else
                          $('#pfc_members').append('<span><input type="radio" id="chkMember_' + list.id + '" name="chkMembers[]" ' + checked + ' ' + disabled + ' value="' + list.id + '"> ' + list.first_name + ' ' + list.middle_name + ' ' + list.family_surname + ' [' + list.age + ']' + ' (' + list.gender_name + ')' + '</span><br/>');
                      }
                    });

                    if (total_disabled == data.length)
                    {
                      $('#btnSubmit').attr('disabled', 'disabled');
                    }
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

$('#frm_event').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to submit the application?'))
  {
    var selection_type = $('#selection_type').val();

    if (selection_type == 1)
    {
      var members_arr = $('input[type=checkbox]:checked').not(':disabled').map(function(){
          return this.value;
      }).get();
    }
    else if (selection_type == 2)
    {
      var members_arr = $('input[type=radio]:checked').not(':disabled').map(function(){
          return this.value;
      }).get();
    }

    if (members_arr.length == 0)
    {
      alert('Please select atleast one member.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);
    formData.append('txtPFCNo', $('#txtPFCNo').val());
    
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "front/submit_application",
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

                  $(".quest").val([]);
                  get_pfc_members();
                  // location.reload();
                } 
                else 
                {
                  alert(message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function get_confirm_pfc_members()
{
  var event_id = $('#event_id').val();
  var pfc_no = $('#txtPFCNo').val();

  if (pfc_no == '')
  {
    $('#pfc_members').empty();
    $('#ddlOtherPFC').empty();
    $('#div_dharmshala').hide();

    return;
  }

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/get_confirm_members",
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
                    $('#pfc_members').empty();                    

                    if (response.confirm_members.length == 0 && response.confirm_guests.length == 0)
                    {
                      $('#div_dharmshala').hide();
                      $('#pfc_members').append('<label>No Confirm/Not Requested Members found for this event.</label><br/>');
                    }
                    else
                    {
                      $('#div_dharmshala').show();

                      $('#pfc_members').append('<label>PFC Members</label><br/>');

                      var data = response.confirm_members;
                      $.each(data, function (index, list) 
                      {
                        var checked = '';
                        if (list.checked == 1)
                          checked = 'checked';

                        $('#pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkMembers[]" ' + checked + ' value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });

                      var data = response.confirm_guests;
                      $.each(data, function (index, list) 
                      {
                        var checked = '';
                        if (list.checked == 1)
                          checked = 'checked';

                        $('#pfc_members').append('<span><input type="checkbox" id="chkGuest_' + list.id + '" name="chkGuests[]" ' + checked + ' value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });

                      $('#ddlOtherPFC').empty();

                      var confirm_pfc_numbers = response.confirm_pfc_numbers;
                      $.each(confirm_pfc_numbers, function (index, list) 
                      {
                        $('#ddlOtherPFC').append('<option value="' + list.pfc_no + '">' + list.pfc_no + '</option>');
                      });
                    }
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

function get_other_pfc_members()
{
  var event_id = $('#event_id').val();
  var pfc_nos = $('#ddlOtherPFC').val();

  if (pfc_nos == null)
  {
    $('#other_pfc_members').empty();
    return;
  }

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'pfc_nos': pfc_nos.toString()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "front/get_other_pfc_members",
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
                    $('#other_pfc_members').empty();                    

                    if (response.confirm_members.length > 0 || response.confirm_guests.length > 0)
                    {
                      $('#other_pfc_members').append('<label>Other PFC Members</label><br/>');

                      var data = response.confirm_members;
                      $.each(data, function (index, list) 
                      {
                        $('#other_pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkOtherMembers[]" value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });

                      var data = response.confirm_guests;
                      $.each(data, function (index, list) 
                      {
                        $('#other_pfc_members').append('<span><input type="checkbox" id="chkGuest_' + list.id + '" name="chkOtherGuests[]" value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });
                    }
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

$('#frm_event_dharmshala').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to submit the selected members for Dharmshala?'))
  {
    var members_arr = $('input[type=checkbox]:checked').map(function(){
        return this.value;
    }).get();

    if (members_arr.length == 0)
    {
      alert('Please select atleast one member.');
      return;
    }

    var roomCapacity = $('#ddlRoomCapacity').val();
    if (roomCapacity == '')
    {
      alert('Please select Room Capacity.');
      return;
    }

    if (roomCapacity != members_arr.length && (parseInt(roomCapacity) + 1) != members_arr.length)
    {
      alert('Please select atleast ' + roomCapacity + ' or ' + (parseInt(roomCapacity) + 1) + ' members.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);
    formData.append('txtPFCNo', $('#txtPFCNo').val());
    
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "front/submit_dharmshala_application",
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
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});
