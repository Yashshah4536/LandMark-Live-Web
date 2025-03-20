function get_sms_sender()
{
  var params =
          {
          };

  table = $('#dt_unity_sms_sender').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_sms_sender",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No SMS Sender Id available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "sender_id"},
              {"data": "sms_api"},
              {"data": "auth_key"},
              {"data": "route"},
              {"data": "country"},
              {"data": "pe_id"},
              {"data": "created_by_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = 
                  '<a class = "btn default btn-xs bg-purple" id="edit_sender" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit">Edit</i></a>' + '  ' + 
                  '<a class = "btn default btn-xs bg-red" id="delete_sender" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete">Delete</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

$(document).on("click", "#edit_sender", function ()
{
  var id = $(this).attr("data-id");
  window.location = SITE_URL + "unity_sms/edit_sms_sender/" + id;
});

$(document).on("click", "#delete_sender", function ()
{
  if (confirm('Are you sure you want to delete the SMS Sender Id?'))
  {    
    var id = $(this).attr("data-id");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/delete_sms_sender",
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
                      notify_user("success", "Success", message);
                      location.reload();
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                    }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  }
});

$('#frm_sms_sender').on('submit', function (event)
{
  event.preventDefault();

  var txt_id = $('#txt_id').val();
  var txtSenderId = $('#txtSenderId').val().toUpperCase();
  var txtSMS_API = $('#txtSMS_API').val();
  var txtAuthKey = $('#txtAuthKey').val();
  var txtRoute = $('#txtRoute').val();
  var txtCountry = $('#txtCountry').val();
  var txtPEID = $('#txtPEID').val();

  if (txtSenderId == '' || txtSMS_API == '' || txtAuthKey == '' || txtRoute == '' || txtCountry == '' || txtPEID == '')
    return;

  var params =
          {
            'id': txt_id,
            'sender_id': txtSenderId,
            'auth_key': txtAuthKey,
            'sms_api': txtSMS_API,        
            'route': txtRoute,
            'country': txtCountry,
            'pe_id': txtPEID,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/manage_sms_sender",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "unity_sms/sms_sender";
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function get_sms_templates()
{
  var params =
          {
          };

  table = $('#dt_unity_sms_templates').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_sms_templates",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No SMS templates available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "sms_sender_id"},
              {"data": "template_id"},
              {"data": "template_name"},
              {"data": "template"},
              {"data": "created_by_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = 
                  //'<a class = "btn default btn-xs bg-purple" id="edit_template" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit Template">Edit</i></a>' + '  ' + 
                  '<a class = "btn default btn-xs bg-red" id="delete_template" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete Template">Delete</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

$(document).on("click", "#edit_template", function ()
{
  var id = $(this).attr("data-id");
  window.location = SITE_URL + "unity_sms/edit_sms_template/" + id;
});

$(document).on("click", "#delete_template", function ()
{
  if (confirm('Are you sure you want to delete the SMS template?'))
  {    
    var id = $(this).attr("data-id");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/delete_sms_template",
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
                      notify_user("success", "Success", message);
                      location.reload();
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                    }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  }
});

function show_count()
{
  var template = $('textarea#txtTemplate').val();
  $('#msg_count').text(template.length + ' characters');
}

function get_variables()
{
  var template = $('textarea#txtTemplate').val();
  $('#hdnTemplate').val(template);

  var myRegex = new RegExp("{#var[0-9]*#}", "g");
  var matches = template.match(myRegex);

  if (matches == null)
  {
  }
  else
  {
    var variables = matches.toString().split(",");

    var params =
            {
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/get_message_codes",
              data: params,
              cache: false,
              dataType: 'json',
            })
            .done(function (response)
            {
              try
              {
                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  var message_codes = response.message_codes;

                  var select_message_codes = '';
                  $.each(message_codes, function (index, message_code) 
                  {
                    select_message_codes += '<option value = ' + message_code.code + '>' + message_code.code + '</option>';
                  });

                  $('#dt_variables > tbody').empty();
                  $('#dt_variables > tbody').append('<tr></tr>');

                  for (var i=0; i<variables.length; i++)
                  {
                    var rowCount = $('#dt_variables > tbody > tr').length;

                    $('#dt_variables > tbody > tr').eq(rowCount - 1).after(
                        '<tr>' + 
                        '<td>' + '<label>' + variables[i] + '</label>' + '</td>' + 
                        '<td>' + 
                            '<select class="form-control" id="ddlMessageCode" name="ddlMessageCode" data-name="' + variables[i] + '">' +
                            '<option value="" selected="selected"></option>' +
                            select_message_codes +
                            '</select>' + 
                        '</td>' + 
                        '<td>' + '<input type="text" class="form-control" id="txtLength" name="txtLength" maxlength="3">' + '</td>' + 
                        '</tr>'
                    );  
                  }

                  $('#div_update_template').show();
                } 
                else 
                {
                  notify_user("error", "Error", response.message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
}

function update_template()
{
  var variables = new Array();
  var codes = new Array();
  var length = new Array();

  $('#dt_variables > tbody > tr > td label').each(function()
  {
    variables.push($(this).text());
  });
  $('#dt_variables > tbody > tr > td select').each(function()
  {
    codes.push($(this).val());
  });
  $('#dt_variables > tbody > tr > td input').each(function()
  {
    length.push($(this).val());
  });

  var template = $('#hdnTemplate').val();

  var count = variables.length;

  if (count > 0)
  {
    for (var i=0; i<count; i++)
    {
      var variable = variables[i];
      var code = codes[i];

      template = template.replace(variable, code);
    }

    $('textarea#txtTemplate').val(template);
  }
}

$('#frm_sms_template').on('submit', function (event)
{
  event.preventDefault();

  update_template();

  var txt_id = $('#txt_id').val();
  var ddlSenderId = $('#ddlSenderId').val();
  var txtTemplateId = $('#txtTemplateId').val();
  var txtTemplateName = $('#txtTemplateName').val();
  var txtTemplate = $('textarea#txtTemplate').val();

  if (txtTemplateId == '' || txtTemplateName == '' || txtTemplate == '')
    return;

  var variables = new Array();
  var codes = new Array();
  var length = new Array();

  $('#dt_variables > tbody > tr > td label').each(function()
  {
    variables.push($(this).text());
  });
  $('#dt_variables > tbody > tr > td select').each(function()
  {
    codes.push($(this).val());
  });
  $('#dt_variables > tbody > tr > td input').each(function()
  {
    length.push($(this).val());
  });

  var params =
          {
            'id': txt_id,
            'sender_id': ddlSenderId,
            'template_id': txtTemplateId,        
            'template_name': txtTemplateName,        
            'template': txtTemplate,        
            'variables': variables.toString(),        
            'codes': codes.toString(),        
            'length': length.toString()        
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/manage_sms_template",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "unity_sms/sms_templates";
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function get_pfc_groups()
{
  var params =
          {
          };

  table = $('#dt_unity_pfc_groups').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_pfc_groups",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No PFC Groups available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "group_name"},
              {"data": "pfc_numbers"},
              {"data": "created_by_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = 
                  '<a class = "btn default btn-xs bg-purple" id="edit_pfc_group" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit">Edit</i></a>' + '  ' + 
                  '<a class = "btn default btn-xs bg-red" id="delete_pfc_group" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete">Delete</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

$(document).on("click", "#edit_pfc_group", function ()
{
  var id = $(this).attr("data-id");
  window.location = SITE_URL + "unity_sms/edit_pfc_group/" + id;
});

$(document).on("click", "#delete_pfc_group", function ()
{
  if (confirm('Are you sure you want to delete the PFC Group?'))
  {    
    var id = $(this).attr("data-id");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/delete_pfc_group",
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
                      notify_user("success", "Success", message);
                      location.reload();
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                    }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  }
});

$('#frm_pfc_group').on('submit', function (event)
{
  event.preventDefault();

  var txt_id = $('#txt_id').val();
  var txtGroupName = $('#txtGroupName').val();
  var selected_pfc = $('#ddlPFC').val();

  if (txtGroupName == '' || selected_pfc == '')
    return;

  var params =
          {
            'id': txt_id,
            'group_name': txtGroupName,
            'pfc_numbers': selected_pfc,        
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/manage_pfc_group",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "unity_sms/pfc_groups";
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function get_pfc_numbers()
{
  var pfc_group_id = $('#ddlPFCGroup').val();
  var params =
          {
            'id': pfc_group_id,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/get_pfc_numbers",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                $('#ddlPFC').empty();

                var pfc_nos = response.pfc_nos;
                $.each(pfc_nos, function (index, pfc_no) 
                {
                  $('#ddlPFC').append('<option value = ' + pfc_no.id + '>' + pfc_no.id + '</option>');
                });
              
                var pfc_numbers = response.pfc_numbers;

                var array = pfc_numbers.split(', ');
                $('#ddlPFC').val(array).change();
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
}

function get_pfc_members()
{
  clear();

  var pfc_no = $('#ddlPFCNo').val();
  var params =
          {
            'pfc_no': pfc_no,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/get_pfc_members",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                $('#ddlPFCMembers').empty();
                $('#ddlPFCMembers').append('<option value="" selected="selected"></option>');

                var pfc_members = response.pfc_members;
                $.each(pfc_members, function (index, pfc_member) 
                {
                  $('#ddlPFCMembers').append('<option value = ' + pfc_member.id + '>' + pfc_member.name + '</option>');
                });
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
}

function clear()
{
  $('#txtSenderId').val('');

  $('#ddlSMSTemplates').val('');

  $('#txtTemplate').val('');
  $('textarea#txtMessage').val('');
  $('#msg_count').text('0 characters');

  $('#div_templateid').empty();
  $('#div_templatename').empty();

  $('#dt_variables > tbody').empty();
  $('#dt_variables > tbody').append('<tr></tr>');
}

function get_message()
{
  var template_id = $('#ddlSMSTemplates').val();
  var pfc_no = $('#ddlPFCNo').val();
  var family_id = $('#ddlPFCMembers').val();

  var sender_id = $('#ddlSMSTemplates option:selected').attr('data-sender');

  if (template_id == '')
  {
    $('#txtSenderId').val('');
    $('#txtTemplate').val('');
    $('textarea#txtMessage').val('');
    $('#msg_count').text('0 characters');

    $('#div_templateid').empty();
    $('#div_templatename').empty();

    $('#dt_variables > tbody').empty();
    $('#dt_variables > tbody').append('<tr></tr>');

    return;
  }

  $('#txtSenderId').val(sender_id);

  if (pfc_no == '' || pfc_no == undefined)
    pfc_no = -1;

  if (family_id == null || family_id == undefined)
    family_id = -1;

  var params =
          {
            'template_id': template_id,
            'pfc_no': pfc_no,
            'family_id': family_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/get_message",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                $('#div_templateid').empty();
                $('#div_templatename').empty();
                $('#div_templateid').append(response.template_id);
                $('#div_templatename').append(response.template_name);
                
                $('textarea#txtMessage').val(response.message);                
                $('#txtTemplate').val(response.template);
                $('#msg_count').text(response.message.length + ' characters');

                $('#dt_variables > tbody').empty();
                $('#dt_variables > tbody').append('<tr></tr>');

                $.each(response.variables, function (index, variable) 
                {
                  var rowCount = $('#dt_variables > tbody > tr').length;
                  
                  var style = 'style="text-transform:uppercase;"';
                  if (variable.value.length > variable.length)
                    style = 'style="text-transform:uppercase;border:1px solid #ff0000;"';

                  $('#dt_variables > tbody > tr').eq(rowCount - 1).after(
                      '<tr>' + 
                      '<td>' + variable.code + '</td>' + 
                      '<td>' + variable.length + '</td>' + 
                      '<td>' + '<input type="text" class="form-control" ' + style + ' id="txtValue" name="txtValue" onfocusout="show_message(this);" data-id="' + rowCount + '" data-name="' + variable.code + '" data-length="' + variable.length + '" value="' + variable.value.toUpperCase() + '">' + '</td>' + 
                      '<td id="txtLength_' + rowCount + '">' + '(' + variable.value.length + ')' + '</td>' + 
                      '</tr>'
                  );  
                });
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
}

function show_message(element)
{ 
  var value = $(element).val().toUpperCase();
  var id = $(element).attr('data-id');
  var length = $(element).attr('data-length');

  if (value.length > length)
    $(element).attr('style', "text-transform:uppercase;border:1px solid #ff0000;");
  else
    $(element).attr('style', "text-transform:uppercase;");

  $('#txtLength_' + id).text('(' + value.length + ')');

  var variables = {};
  $('#dt_variables > tbody > tr > td > input').each(function() 
  {
    variables[$(this).attr('data-name')] = $(this).val().toUpperCase();
  });

  var template = $('#txtTemplate').val();
  $.each(variables , function (name, value) 
  {
    //if (value != '')
      template = template.replace(name, value);
  });

  $('textarea#txtMessage').val(template);
  $('#msg_count').text(template.length + ' characters');
}

function show_schedule()
{
  var cbScheduleSms = $('#cbScheduleSms').is(":checked");
  $('#txtScheduleAt').val('');

  if (cbScheduleSms)
    $('#div_schedule_sms').show();
  else
    $('#div_schedule_sms').hide();
}

$('#frm_send_individual_sms').on('submit', function (event)
{
  event.preventDefault();

  $('#send_sms').attr('disabled', 'true');

  var template_id = $('#ddlSMSTemplates').val();
  var selected_pfc = $('#ddlPFC').val();
  var message = $('textarea#txtMessage').val();
  var scheduled_at = $('#txtScheduleAt').val();

  if (selected_pfc == '')
  {
    alert('PFC Number(s) not selected.');
    return;
  }

  var error = '';

  $('#dt_variables > tbody > tr > td > input').each(function() 
  {
    var name = $(this).attr('data-name');
    var length = $(this).attr('data-length');
    var value = $(this).val();

    if (value.length > length)
    {
      if (error != '')
        error += ', ';

      error += name;
    }
  });

  if (error != '')
  {
    alert("Length of variables " + error + " is mismatch.");
    return;
  }

  var params =
          {
            'template_id': template_id,
            'selected_pfc': selected_pfc,
            'message': message,
            'scheduled_at': scheduled_at
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/send_individual_sms",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "unity_sms/individual_sms";
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

$('#frm_send_pfc_sms').on('submit', function (event)
{
  event.preventDefault();

  $('#send_sms').attr('disabled', 'true');

  var template_id = $('#ddlSMSTemplates').val();
  var pfc_group_id = $('#ddlPFCGroup').val();
  var selected_pfc = $('#ddlPFC').val();
  var message = $('textarea#txtMessage').val();
  var scheduled_at = $('#txtScheduleAt').val();

  if (pfc_group_id == '')
  {
    alert('Group not selected. Please select broadcast group.');
    return;
  }

  var error = '';

  $('#dt_variables > tbody > tr > td > input').each(function() 
  {
    var name = $(this).attr('data-name');
    var length = $(this).attr('data-length');
    var value = $(this).val();

    if (value.length > length)
    {
      if (error != '')
        error += ', ';

      error += name;
    }
  });

  if (error != '')
  {
    alert("Length of variables " + error + " is mismatch.");
    return;
  }

  var params =
          {
            'template_id': template_id,
            'pfc_group_id': pfc_group_id,
            'selected_pfc': selected_pfc,
            'message': message,
            'scheduled_at': scheduled_at
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/send_pfc_sms",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "unity_sms/pfc_sms";
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

$('#frm_send_group_sms').on('submit', function (event)
{
  event.preventDefault();

  $('#send_sms').attr('disabled', 'true');

  var template_id = $('#ddlSMSTemplates').val();
  var selected_group = $('#ddlGroup').val();
  var message = $('textarea#txtMessage').val();
  var scheduled_at = $('#txtScheduleAt').val();

  if (selected_group == '')
  {
    alert('Family Group not selected. Please select broadcast family group.');
    return;
  }

  var error = '';

  $('#dt_variables > tbody > tr > td > input').each(function() 
  {
    var name = $(this).attr('data-name');
    var length = $(this).attr('data-length');
    var value = $(this).val();

    if (value.length > length)
    {
      if (error != '')
        error += ', ';

      error += name;
    }
  });

  if (error != '')
  {
    alert("Length of variables " + error + " is mismatch.");
    return;
  }

  var params =
          {
            'template_id': template_id,
            'selected_group': selected_group,
            'message': message,
            'scheduled_at': scheduled_at
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_sms/send_group_sms",
            data: params,
            cache: false,
            dataType: 'json',
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "unity_sms/group_sms";
              } 
              else 
              {
                notify_user("error", "Error", response.message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function get_sent_individual_sms()
{
  var params =
          {
            'user_id': $('#ddlUser').val(),
            'sender_id': $('#ddlSender').val(),
            'from_created_date': $('#txtFromCreatedDate').val(),
            'to_created_date': $('#txtToCreatedDate').val()
          };

  table = $('#dt_unity_sent_individual_sms').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_sent_individual_sms",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Sent Individual SMS available currently!"
            },
            order: [[0, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "created_by_name"},
              {"data": "sender_id"},
              {"data": "pfc_numbers"},
              {"data": "message"},
              {"data": "sms_count"},
              {"data": "created_date"},
              {"data": "response"},
              {"data": "sent_date"},
              /*{"data": "view",
                render: function (data, type, row) {
                  buttons = 
                  '<a class = "btn default btn-xs bg-green" id="view_pfc_sms" data-id="' + row.id + '"><i class="fa fa-eye i_link" title="View">View</i></a>';
                  return buttons;
                }
              },*/
            ]
          });
}

function get_sent_pfc_sms()
{
  var params =
          {
            'user_id': $('#ddlUser').val(),
            'sender_id': $('#ddlSender').val(),
            'from_created_date': $('#txtFromCreatedDate').val(),
            'to_created_date': $('#txtToCreatedDate').val()
          };

  table = $('#dt_unity_sent_pfc_sms').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_sent_pfc_sms",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Sent PFC SMS available currently!"
            },
            order: [[0, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "created_by_name"},
              {"data": "sender_id"},
              {"data": "group_name"},
              {"data": "pfc_numbers"},
              {"data": "message"},
              {"data": "sms_count"},
              {"data": "created_date"},
              {"data": "response"},
              {"data": "sent_date"},
              /*{"data": "view",
                render: function (data, type, row) {
                  buttons = 
                  '<a class = "btn default btn-xs bg-green" id="view_pfc_sms" data-id="' + row.id + '"><i class="fa fa-eye i_link" title="View">View</i></a>';
                  return buttons;
                }
              },*/
            ]
          });
}

$(document).on("click", "#view_pfc_sms", function ()
{
  var id = $(this).attr("data-id");
  window.location = SITE_URL + "unity_sms/view_pfc_sms/" + id;
});

function get_sent_group_sms()
{
  var params =
          {
            'user_id': $('#ddlUser').val(),
            'sender_id': $('#ddlSender').val(),
            'from_created_date': $('#txtFromCreatedDate').val(),
            'to_created_date': $('#txtToCreatedDate').val()
          };

  table = $('#dt_unity_sent_group_sms').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_sent_group_sms",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Sent Group SMS available currently!"
            },
            order: [[0, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "created_by_name"},
              {"data": "sender_id"},
              {"data": "group_names"},
              {"data": "message"},
              {"data": "sms_count"},
              {"data": "created_date"},
              {"data": "response"},
              {"data": "sent_date"},
              /*{"data": "view",
                render: function (data, type, row) {
                  buttons = 
                  '<a class = "btn default btn-xs bg-green" id="view_group_sms" data-id="' + row.id + '"><i class="fa fa-eye i_link" title="View">View</i></a>';
                  return buttons;
                }
              },*/
            ]
          });
}

$(document).on("click", "#view_group_sms", function ()
{
  var id = $(this).attr("data-id");
  window.location = SITE_URL + "unity_sms/view_group_sms/" + id;
});

function get_scheduled_individual_sms()
{
  var params =
          {
            'user_id': $('#ddlUser').val(),
            'sender_id': $('#ddlSender').val(),
            'from_scheduled_date': $('#txtFromScheduledDate').val(),
            'to_scheduled_date': $('#txtToScheduledDate').val()
          };

  table = $('#dt_unity_scheduled_individual_sms').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_scheduled_individual_sms",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Scheduled Individual SMS available currently!"
            },
            order: [[0, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "created_by_name"},
              {"data": "sender_id"},
              {"data": "pfc_numbers"},
              {"data": "message"},
              {"data": "sms_count"},
              {"data": "created_date"},
              {"data": "scheduled_at"},
              {"data": "response"},
              {"data": "sent_date"},
              {"data": "action",
                render: function (data, type, row) {
                  if (row.sent_date == null)
                    return '<a class = "btn default btn-xs bg-red" id="delete_scheduled_individual_sms" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete">Delete</i></a>';
                  return '';
                }
              },
            ]
          });
}

function get_scheduled_pfc_sms()
{
  var params =
          {
            'user_id': $('#ddlUser').val(),
            'sender_id': $('#ddlSender').val(),
            'from_scheduled_date': $('#txtFromScheduledDate').val(),
            'to_scheduled_date': $('#txtToScheduledDate').val()
          };

  table = $('#dt_unity_scheduled_pfc_sms').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_scheduled_pfc_sms",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Scheduled PFC SMS available currently!"
            },
            order: [[0, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "created_by_name"},
              {"data": "sender_id"},
              {"data": "group_name"},
              {"data": "pfc_numbers"},
              {"data": "message"},
              {"data": "sms_count"},
              {"data": "created_date"},
              {"data": "scheduled_at"},
              {"data": "response"},
              {"data": "sent_date"},
              {"data": "action",
                render: function (data, type, row) {
                  if (row.sent_date == null)
                    return '<a class = "btn default btn-xs bg-red" id="delete_scheduled_pfc_sms" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete">Delete</i></a>';
                  return '';
                }
              },
            ]
          });
}

function get_scheduled_group_sms()
{
  var params =
          {
            'user_id': $('#ddlUser').val(),
            'sender_id': $('#ddlSender').val(),
            'from_scheduled_date': $('#txtFromScheduledDate').val(),
            'to_scheduled_date': $('#txtToScheduledDate').val()
          };

  table = $('#dt_unity_scheduled_group_sms').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_sms/list_scheduled_group_sms",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Scheduled Group SMS available currently!"
            },
            order: [[0, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "created_by_name"},
              {"data": "sender_id"},
              {"data": "group_names"},
              {"data": "message"},
              {"data": "sms_count"},
              {"data": "created_date"},
              {"data": "scheduled_at"},
              {"data": "response"},
              {"data": "sent_date"},
              {"data": "action",
                render: function (data, type, row) {
                  if (row.sent_date == null)
                    return '<a class = "btn default btn-xs bg-red" id="delete_scheduled_group_sms" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete">Delete</i></a>';
                  return '';
                }
              },
            ]
          });
}

$(document).on("click", "#delete_scheduled_individual_sms", function ()
{
  if (confirm('Are you sure you want to delete the scheduled individual SMS?'))
  {    
    var id = $(this).attr("data-id");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/delete_scheduled_individual_sms",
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
                      notify_user("success", "Success", message);
                      location.reload();
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                    }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  }
});

$(document).on("click", "#delete_scheduled_pfc_sms", function ()
{
  if (confirm('Are you sure you want to delete the scheduled pfc SMS?'))
  {    
    var id = $(this).attr("data-id");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/delete_scheduled_pfc_sms",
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
                      notify_user("success", "Success", message);
                      location.reload();
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                    }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  }
});

$(document).on("click", "#delete_scheduled_group_sms", function ()
{
  if (confirm('Are you sure you want to delete the scheduled group SMS?'))
  {    
    var id = $(this).attr("data-id");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_sms/delete_scheduled_group_sms",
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
                      notify_user("success", "Success", message);
                      location.reload();
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                    }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  }
});