function get_pfc_members()
{
  var pfc_no = $('#ddlPFCNo').val();
  if (pfc_no == '')
  {
    $('#ddlMember').empty();
    $('#txtMobileNo').val('');
    $('#txtAddress').val('');

    return;
  }

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_family_members",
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
                    $('#txtMobileNo').val('');
                    $('#txtAddress').val('');

                    $('#ddlMember').empty();
                    $('#ddlMember').append('<option value="" selected="selected"></option>');

                    var data = response.data;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlMember').append('<option value="' + list.id + '"> ' + list.first_name + ' ' + list.middle_name + ' ' + list.family_surname + '</option>');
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

function get_member_details()
{
  var pfc_no = $('#ddlPFCNo').val();

  var member_id = $('#ddlMember').val();
  if (member_id == '')
  {
    $('#txtMobileNo').val('');
    $('#txtAddress').val('');

    return;
  }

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
            url: SITE_URL + "event/get_member_details",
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
                    var pfc_details = response.pfc_details;
                    var member_details = response.member_details;

                    $('#txtMobileNo').val(member_details.mobile_no);
                    $('#txtAddress').val(pfc_details.address1 + ', ' + pfc_details.address2 + ', ' + pfc_details.address3 + ', ' + pfc_details.sub_city + ', ' + pfc_details.city + ', ' + pfc_details.state + ', ' + pfc_details.country);
                  } 
                  else 
                  {
                    alert(message);

                    $('#ddlPFCNo').val('');
                    $('#ddlPFCNo').trigger('change');
                  }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
}

function get_volunteers()
{
  var params =
          {
          };

  var table = $('#dt_volunteers').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_volunteers",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "name"},
              {"data": "mobile_no"},
              {"data": "address"},
              {"data": "action",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-purple" id="edit_volunteer" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>';
                  buttons += ' ' + '<a class = "btn default btn-xs bg-blue" id="forgot_pwd" data-id="' + row.id + '"><i class="fa fa-key i_link" title="Forgot Password"></i> Forgot Password</a>';
                  // '<span class="btn default btn-xs bg-red" id="delete_volunteer" data-id="' + row.id + '" ><i class="fa fa-trash i_link" title="Delete"></i> Delete</span>';
                  return buttons;
                }
              }
            ]
          });
}

$(document).on("click", "#edit_volunteer", function ()
{
  var id = $(this).attr("data-id");

  window.location = SITE_URL + "event/edit_volunteer/" + id;
});

$(document).on("click", "#delete_volunteer", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete this volunteer?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_volunteer",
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
                      notify_user("success", "Success", response.message);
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

$(document).on("click", "#forgot_pwd", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to receive the Password on Whatsapp?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/forgot_pwd_volunteer",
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
                      notify_user("success", "Success", response.message);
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

$('#frm_volunteer').on('submit', function (event)
{
  event.preventDefault();

  var formData = new FormData(this);
  formData.append('member_name', $('#ddlMember option:selected').text());

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "event/save_volunteer",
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
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                window.location = SITE_URL + "event/volunteers";
              } else {
                notify_user("error", "Error", message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function get_events()
{
  var params =
          {
          };

  var table = $('#dt_events').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_events",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "action",
                render: function (data, type, row) {

                  // buttons = '<span class="btn default btn-xs bg-blue" style="font-size:14px;margin:2px;" id="event_members" data-id="' + row.id + '" ><i class="fa fa-users i_link" title="Members"></i> Members</span>' + ' ';

                  // buttons += '<br/>' + '<span class="btn default btn-xs bg-green" style="font-size:14px;margin:2px;" id="import_guests" data-id="' + row.id + '" ><i class="fa fa-users i_link" title="Import Guests"></i> Import Guests</span>' + ' ';

                  // buttons += '<br/><br/>' + '<span class="btn default btn-xs bg-green" style="font-size:14px;margin:2px;" id="send_whatsapp" data-id="' + row.id + '" data-code="' + row.event_code + '" ><i class="fa fa-whatsapp i_link" title="Send Whatsapp"></i> Send Whatsapp</span>';
                  
                  buttons = '<a class = "btn default btn-xs bg-purple" style="font-size:14px;margin:2px;" id="edit_event" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>' + ' ';

                  buttons += '<br/>' + '<span class="btn default btn-xs bg-red" style="font-size:14px;margin:2px;" id="delete_event" data-id="' + row.id + '" ><i class="fa fa-trash i_link" title="Delete"></i> Delete</span>';

                  if (row.image_file != null)
                    buttons += '<span class="btn default btn-xs bg-red" style="font-size:14px;margin:2px;" id="delete_event_image" data-id="' + row.id + '" ><i class="fa fa-trash i_link" title="Delete"></i> Delete Image</span>' + ' ';

                 return buttons;
                }
              },
              {"data": "title"},
              {"data": "address"},
              {"data": "city"},
              {"data": "sdate"},
              {"data": "edate"},
              {"data": "groups_names"},
              {"data": "admin_volunteer_name"},
              {"data": "volunteers_names"},
              {"data": "organizer"},
              {"data": "image_file",
                render: function (data, type, row) {
                  if (row.image_file != null)
                    return '<a href="' + row.image_file_path + '" target="_blank"><img src ="' + row.image_file_path + '" width="50px;"/></a>';

                  return '';
                }
              },
              {"data": "is_paid",
                render: function (data, type, row) {
                  if (row.is_paid == 1)
                    return row.amount + ' / ' + (row.amount_type == 1 ? 'Family' : 'Member');

                  return 'Free Event';
                }
              }
              /*{"data": "action",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_messages" data-id="' + row.id + '"><i class="fa fa-eye i_link" title="View"></i> View</a>';
                  
                  return buttons;
                }
              }*/
            ]
          });
}

$(document).on("click", "#import_guests", function ()
{
  var event_id = $(this).attr("data-id");

  $('#eg_event_id').val(event_id);
  $('#event_guests').modal({backdrop: 'static', keyboard: false});
});

$('#frm_event_guests').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to upload the file?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/upload_event_guests",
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
                  notify_user("success", "Success", message);

                  $('#event_guests').modal("hide");
                  get_events();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

$(document).on("click", "#view_messages", function ()
{
  var id = $(this).attr("data-id");

  window.location = SITE_URL + "event/view_event_messages/" + id;
});

$(document).on("click", "#edit_event", function ()
{
  var id = $(this).attr("data-id");

  window.location = SITE_URL + "event/edit_event/" + id;
});

$(document).on("click", "#delete_event", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete this event?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_event",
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
                      notify_user("success", "Success", response.message);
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

$(document).on("click", "#delete_event_image", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete this event image?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_event_image",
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
                      notify_user("success", "Success", response.message);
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

$(document).on("click", "#event_members", function ()
{
  var id = $(this).attr("data-id");

  window.location = SITE_URL + 'event/event_members/' + id;
});

$(document).on("click", "#send_whatsapp", function ()
{
  var event_id = $(this).attr("data-id");
  var event_code = $(this).attr("data-code");

  $('#event_id').val(event_id);
  $('#txtMessage').text(SITE_URL + 'events/' + event_code + '\r\n' + SITE_URL + 'events/dharmshala/' + event_code);

  $('#event_send_whatsapp').modal({backdrop: 'static', keyboard: false});
});

$('#frm_event_send_whatsapp').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to send whatsapp message?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);
    formData.append("send_to_name", $('#ddlSendTo option:selected').text());

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/send_whatsapp",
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
                  notify_user("success", "Success", message);
                  location.reload();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

$('#frm_event').on('submit', function (event)
{
  event.preventDefault();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var formData = new FormData(this);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "event/save_event",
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
                notify_user("success", "Success", message);
                window.location = SITE_URL + "event";
              } else {
                notify_user("error", "Error", message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function show_paid_event()
{
  var is_paid = $('#chkPaid').is(":checked");
  if (is_paid)
  {
    $('#txtAmount').removeAttr('disabled');
    $('#ddlAmountType').removeAttr('disabled');

    $('#txtCancelCharges').removeAttr('disabled');
    $('#ddlCancelChargeDetail').removeAttr('disabled');
    $('#ddlCancelChargeType').removeAttr('disabled');
  }
  else
  {
    $('#txtAmount').val('');
    $('#ddlAmountType').val(1);

    $('#txtAmount').attr('disabled', 'disabled');
    $('#ddlAmountType').attr('disabled', 'disabled');

    $('#txtCancelCharges').val('');
    $('#ddlCancelChargeDetail').val(1);
    $('#ddlCancelChargeType').val(1);

    $('#txtCancelCharges').attr('disabled', 'disabled');
    $('#ddlCancelChargeDetail').attr('disabled', 'disabled');
    $('#ddlCancelChargeType').attr('disabled', 'disabled');
  }
}

$(document).on("click", "#btnAddQue", function ()
{
  var count = parseInt($(this).attr('data'));

  $(".questionnaire_details").append
  (
    '<div class="row">' +
      '<div class="col-md-5">' +
        '<input type="text" class="form-control" id="txtFieldTitle_' + count + '" name="txtFieldTitle[]" placeholder="Field Title">' +
        '<span class="help-block err" id="err_txtAmount"></span>' +
      '</div>' +
      '<div class="col-md-5">' +
        '<input type="text" class="form-control" id="txtFieldValues_' + count + '" name="txtFieldValue[]" placeholder="Field Values">' +
        '<span class="help-block err" id="err_txtAmount"></span>' +
      '</div>' +
      '<div class="col-md-2">' +
      '</div>' +
    '</div>'
  );

  $(this).attr('data', count+1);
});

$(document).on("click", "#btnDeleteQue", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete this question?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_event_question",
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
                      notify_user("success", "Success", response.message);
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

function get_event_messages()
{
  var params =
          {
            'event_id': $('#event_id').val()
          };

  var table = $('#dt_event_messages').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_event_messages",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "desc"]],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div style='white-space:normal;word-wrap: break-word;width:500px;'>" + data + "</div>";
                    },
                    targets: 5
                }
             ],
             columns: [

              {"data": "id", visible: false},
              {"data": "message"},
              {"data": "image_file",
                render: function (data, type, row) {
                  if (row.image_file != '')
                    return '<a href="' + row.image_file_path + '" target="_blank"><img src ="' + row.image_file_path + '" width="50px;"/></a>';

                  return '';
                }
              },
              {"data": "send_to"},
              {"data": "mobile_count"},
              {"data": "mobile_numbers"},
              {"data": "sdate",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.send_ordering_date + '</span>' + row.sdate;
                }
              },
              {"data": "response_msg"}
            ]
          });
}

function get_event_members()
{
  var params =
          {
            'event_id': $('#event_id').val(),
            'payment': $('#ddlPayment').val()
          };

  var table = $('#dt_event_members').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_event_members",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div style='width:250px;'>" + data + "</div>";
                    },
                    targets: 4
                }
             ],
            columns: [

              {"data": "id", visible: false},
              {"data": "action",
                render: function (data, type, row) {

                  buttons = '';
                  if (row.is_received == 0)
                    buttons += '<span class="btn default btn-xs bg-primary" id="payment_received" data-id="' + row.id + '" data-pfc="' + row.pfc_no + '"><i class="fa fa-credit-card i_link" title="Payment Received"></i> Payment Received</span>';
                  else if (row.is_received == 1)
                    buttons += '<span class="btn default btn-xs bg-green"><i class="fa fa-check i_link"></i> Received</span>' + '<br/>' + ' (' + row.received_by_name + ')';

                  if (row.is_refunded == 0 && row.refund_amount > 0)
                    buttons += '<br/><br/>' + '<span class="btn default btn-xs bg-primary" id="refund_payment" data-id="' + row.id + '" data-pfc="' + row.pfc_no + '"><i class="fa fa-credit-card i_link" title="Refund Payment"></i> Refund Payment</span>';
                  else if (row.is_refunded == 1)
                    buttons += '<br/><br/>' + '<span class="btn default btn-xs bg-red"><i class="fa fa-check i_link"></i> Refunded</span>' + '<br/>' + ' (' + row.refunded_by_name + ')';

                  return buttons;
                }
              },
              {"data": "token_number"},
              {"data": "pfc_no"},
              {"data": "member_names"},
              {"data": "total_members"},
              {"data": "total_amount"},
              {"data": "cdate",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.created_ordering_date + '</span>' + row.cdate;
                }
              },
              {"data": "received_amount"},
              {"data": "rdate",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.received_ordering_date + '</span>' + row.rdate;
                }
              },
              {"data": "refund_amount"},
              {"data": "rfdate"}
            ],
            footerCallback: function (row, data, start, end, display) {
              var api = this.api(), data;

              // Remove the formatting to get integer data for summation
              var intVal = function (i) {
                return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
              };

              // Total over all pages
              totalcw = api
                      .column(5)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(5, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(5).footer()).html(
                      pageTotalCW + ' (' + totalcw + ' total)'
                      );

              // Total over all pages
              totalcw = api
                      .column(6)
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(6, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Update footer
              $(api.column(6).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Total over all pages
              totalcw = api
                      .column(8)
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(8, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Update footer
              $(api.column(8).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Total over all pages
              totalcw = api
                      .column(10)
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(10, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Update footer
              $(api.column(10).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );
            }
          });
}

$(document).on("click", "#payment_received", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to confirm payment for this member?'))
  {
    var params =
            {
              'event_id': $("#event_id").val(),
              'event_pfc_id': id,
              'pfc_no': pfc_no
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/confirm_payment",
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
                    alert(message);
                    location.reload();
                  } else {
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
});

$(document).on("click", "#refund_payment", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to refund payment for this member?'))
  {
    var params =
            {
              'event_id': $("#event_id").val(),
              'event_pfc_id': id,
              'pfc_no': pfc_no
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/refund_payment",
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
                    alert(message);
                    location.reload();
                  } else {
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
});

function get_event_volunteers()
{
  var event_id = $('#ddlEvent').val();
  if (event_id == '')
  {
    $('#ddlVolunteers').val('');
    $('#ddlVolunteers').trigger('change');

    return;
  }

  var params =
          {
            'event_id': event_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_volunteers",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    $('#ddlVolunteers').val(response.volunteers);
                    $('#ddlVolunteers').trigger('change');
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

$('#frm_event_volunteers').on('submit', function (event)
{
  event.preventDefault();

  var formData = new FormData(this);
  formData.append("event_id", $('#event_id').val());

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "event/save_event_volunteers",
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
              var status = response.status;
              var message = response.message;

              if (status == true)
              {
                notify_user("success", "Success", message);
                location.reload();
              } else {
                notify_user("error", "Error", message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

function get_event_payment_volunteers()
{
  var event_id = $('#ddlEvent').val();
  if (event_id == '')
  {
    $('#ddlVolunteer').empty();
    $('#ddlVolunteer').append('<option value="" selected="selected">Select Volunteer</option>');

    return;
  }

  var params =
          {
            'event_id': event_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_volunteers",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    $('#ddlVolunteer').empty();
                    $('#ddlVolunteer').append('<option value="" selected="selected">Select Volunteer</option>');

                    var data = response.volunteers;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlVolunteer').append('<option value="' + list.id + '"> ' + list.name + '</option>');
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

function get_payment_report()
{
  var params =
          {
            'event_id': $('#event_id').val(),
            'volunteer_id': $('#ddlVolunteer').val(),
            'date': $('#txtDate').val()
          };

  var table = $('#dt_payment_report').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_payment_report",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div style='width:250px;'>" + data + "</div>";
                    },
                    targets: 4
                }
             ],
            columns: [

              {"data": "id", visible: false},              
              {"data": "received_by_name"},
              {"data": "token_number"},
              {"data": "pfc_no"},
              {"data": "member_names"},
              {"data": "total_members"},
              {"data": "total_amount"},
              {"data": "cdate",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.created_ordering_date + '</span>' + row.cdate;
                }
              },
              {"data": "rdate"},
              {"data": "refund_amount"},
              {"data": "rfdate",
                render: function (data, type, row) {
                  if (row.is_refunded == 1)
                    return '<span style="display:none !important;">' + row.refunded_ordering_date + '</span>' + row.rfdate;

                  return '';
                }
              }
            ],
            footerCallback: function (row, data, start, end, display) {
              var api = this.api(), data;

              // Remove the formatting to get integer data for summation
              var intVal = function (i) {
                return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
              };

              // Total over all pages
              totalcw = api
                      .column(5)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(5, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(5).footer()).html(
                      pageTotalCW + ' (' + totalcw + ' total)'
                      );

              // Total over all pages
              totalcw = api
                      .column(6)
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(6, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Update footer
              $(api.column(6).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Total over all pages
              totalcw = api
                      .column(9)
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(9, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Update footer
              $(api.column(9).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );
            }
          });
}

function get_member_report()
{
  var event_id = $('#event_id').val();
  var member_type = $('#ddlMemberType').val();
  var train_type = $('#ddlTrainType').val();
  var requested = $('#ddlRequested').val();

  var params =
          {
            'event_id': event_id,
            'is_confirm': member_type,
            'train_type': train_type,
            'requested': requested
          };

  var table = $('#dt_member_report').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_member_report",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[2, "asc"]],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div style='width:250px;'>" + data + "</div>";
                    },
                    targets: 3
                }
            ],
            columns: [
              {"data": "id", visible: false},              
              {"data": "pfc_no"},
              {"data": "registration_number"},
              {"data": "member_name"},
              {"data": "gender"},
              {"data": "age"},
              {"data": "mobile_no"},
              {"data": "departure",
                render: function (data, type, row) {
                  var buttons = row.departure;

                  if (row.departure_id != null && row.is_departure == 0)
                      buttons += '<br/>' + '<a class = "btn default btn-xs bg-red" id="release_departure" data-id="' + row.id + '" data-train-id="' + row.departure_id + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-trash i_link" title="Release Train"></i> Release Ticket</a>';

                  if (row.cancelled_departure > 0)
                  {
                    if (row.departure_id != null)
                      buttons += '<br/>';

                    if (row.departure_id == null || row.is_departure == 1)
                      buttons += '<a class = "btn default btn-xs bg-blue" id="assign_departure" data-id="' + row.id + '" data-event-id="' + event_id + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-edit i_link" title="Assign Train"></i> Assign Ticket</a>';
                  }

                  return buttons;
                }
              },
              {"data": "arrival",
                render: function (data, type, row) {
                  var buttons = row.arrival;

                  if (row.arrival_id != null && row.is_arrival == 0)
                      buttons += '<br/>' + '<a class = "btn default btn-xs bg-red" id="release_arrival" data-id="' + row.id + '" data-train-id="' + row.arrival_id + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-trash i_link" title="Release Train"></i> Release Ticket</a>';

                  if (row.cancelled_arrival > 0)
                  {
                    if (row.arrival_id != null)
                      buttons += '<br/>';

                    if (row.arrival_id == null || row.is_arrival == 1)
                      buttons += '<a class = "btn default btn-xs bg-blue" id="assign_arrival" data-id="' + row.id + '" data-event-id="' + event_id + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-edit i_link" title="Assign Train"></i> Assign Ticket</a>';
                  }

                  return buttons;
                }
              },
              {"data": "d_bus_no"},
              {"data": "a_bus_no"},
              {"data": "dharmshala_name"},
              {"data": "room_no"},
              {"data": "action",
                render: function (data, type, row) {
                  if (row.cancelled_trains > 0)
                  {
                    buttons = '';
                    if (row.departure_id == null && row.arrival_id == null)
                        buttons += '<a class = "btn default btn-xs bg-blue" id="assign_train" data-id="' + row.id + '" data-event-id="' + event_id + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-edit i_link" title="Assign Train"></i> Assign Tickets</a>';
                    else if (row.departure_id != null && row.arrival_id != null && row.is_departure == 0 && row.is_arrival == 0)
                      buttons += '<a class = "btn default btn-xs bg-purple" id="replace_train" data-id="' + row.id + '" data-event-id="' + event_id + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-edit i_link" title="Replace Train"></i> Replace Tickets</a>';

                    buttons += '<br/>' + '<a class = "btn default btn-xs bg-green" id="send_ticket" data-id="' + row.id + '" data-mobile="' + row.mobile_no + '" data-confirm="' + row.is_confirm + '"><i class="fa fa-whatsapp i_link" title="Send Ticket"></i> Send Ticket</a>';
                  }

                  return buttons;
                }
              }
            ]
          });
}

function send_all_tickets()
{
  var event_id = $('#event_id').val();

  if (event_id == '')
    return;

  $('#sat_event_id').val(event_id);
  $('#txtMessage').text('');
  $('#event_send_all_tickets').modal({backdrop: 'static', keyboard: false});
}

$('#frm_event_send_all_ticket').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to send tickets to all?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/send_all_tickets",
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
                  notify_user("success", "Success", message);
                  $('#event_send_all_tickets').modal("hide");
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function view_tickets()
{
  var event_id = $('#event_id').val();
  window.location = SITE_URL + 'event/view_sent_tickets?event_id=' + event_id;
}

function get_sent_tickets()
{
  var params =
          {
            'event_id': $('#event_id').val()
          };

  var table = $('#dt_sent_tickets').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_sent_tickets",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[1, "asc"]],            
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "mobile_no"},
              {"data": "total_members"},
              {"data": "ticket_file",
                render: function (data, type, row) {
                  if (row.ticket_file != '')
                    return '<a href="' + row.ticket_file_url + '" download="' + row.ticket_file + '">Download</a>';
                  return '';
                }
              },
              {"data": "sent_name"},
              {"data": "sent_date",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.sent_ordering_date + '</span>' + row.sent_date;
                }
              },
              {"data": "sent_date",
                render: function (data, type, row) {
                  return '<span class="btn default btn-xs bg-green" id="resend_ticket" data-id="' + row.id + '" data-mobile="' + row.mobile_no + '"><i class="fa fa-whatsapp i_link" title="Resend"></i> Resend</span>';
                }
              }
            ],
            footerCallback: function (row, data, start, end, display) {
              var api = this.api(), data;

              // Remove the formatting to get integer data for summation
              var intVal = function (i) {
                return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
              };

              // Total over all pages
              totalcw = api
                      .column(3)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(3, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(3).footer()).html(
                      pageTotalCW + ' (' + totalcw + ' total)'
                      );
            }
          });
}

$(document).on("click", "#resend_ticket", function ()
{
  var pfc_ticket_id = $(this).attr("data-id");
  var mobile_no = $(this).attr("data-mobile");

  $('#pfc_ticket_id').val(pfc_ticket_id);
  $('#txtMobileNo').val(mobile_no);

  $('#event_resend_ticket').modal({backdrop: 'static', keyboard: false});
});

$('#frm_event_resend_ticket').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to resend ticket?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/resend_ticket",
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
                  notify_user("success", "Success", message);
                  $('#event_resend_ticket').modal("hide");
                  get_sent_tickets();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

$(document).on("click", "#release_departure", function ()
{
  var event_member_id = $(this).attr("data-id");
  var train_id = $(this).attr("data-train-id");
  var is_confirm = $(this).attr("data-confirm");

  if (confirm('Are you sure you want to release departure train details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'event_member_id': event_member_id,
              'train_id': train_id,
              'is_confirm': is_confirm
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/release_departure_train",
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

                  var details = response.details;

                  if (status == true)
                  {
                    alert(message);
                    get_member_report();
                  } else {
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
});

$(document).on("click", "#release_arrival", function ()
{
  var event_member_id = $(this).attr("data-id");
  var train_id = $(this).attr("data-train-id");
  var is_confirm = $(this).attr("data-confirm");

  if (confirm('Are you sure you want to release arrival train details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'event_member_id': event_member_id,
              'train_id': train_id,
              'is_confirm': is_confirm
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/release_arrival_train",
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

                  var details = response.details;

                  if (status == true)
                  {
                    alert(message);
                    get_member_report();
                  } else {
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
});

$(document).on("click", "#assign_departure", function ()
{
  var event_member_id = $(this).attr("data-id");
  var event_id = $(this).attr("data-event-id");
  var is_confirm = $(this).attr("data-confirm");
  var train_type = 1;

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'event_member_id': event_member_id,
            'is_confirm': is_confirm
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_member_details",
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

                var details = response.details;

                if (status == true)
                {
                  $('#reg_code').html(details.registration_number);
                  $('#pfc_no').html(details.pfc_no);
                  $('#member_name').html(details.member_name);

                  $('#assign_type').val(0);
                  $('#train_type').val(train_type);
                  $('#event_id').val(event_id);
                  $('#event_member_id').val(event_member_id);
                  $('#event_member_confirm').val(is_confirm);
                  $('#btnSubmit').text('Assign');
                  $('#event_assign_train').modal({backdrop: 'static', keyboard: false});

                  dt_cancelled_trains(train_type);
                } else {
                  alert(message);
                }

              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
});

$(document).on("click", "#assign_arrival", function ()
{
  var event_member_id = $(this).attr("data-id");
  var event_id = $(this).attr("data-event-id");
  var is_confirm = $(this).attr("data-confirm");
  var train_type = 2;

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'event_member_id': event_member_id,
            'is_confirm': is_confirm
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_member_details",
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

                var details = response.details;

                if (status == true)
                {
                  $('#reg_code').html(details.registration_number);
                  $('#pfc_no').html(details.pfc_no);
                  $('#member_name').html(details.member_name);

                  $('#assign_type').val(0);
                  $('#train_type').val(train_type);
                  $('#event_id').val(event_id);
                  $('#event_member_id').val(event_member_id);
                  $('#event_member_confirm').val(is_confirm);
                  $('#btnSubmit').text('Assign');
                  $('#event_assign_train').modal({backdrop: 'static', keyboard: false});

                  dt_cancelled_trains(train_type);
                } else {
                  alert(message);
                }

              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
});

$(document).on("click", "#replace_train", function ()
{
  var event_member_id = $(this).attr("data-id");
  var event_id = $(this).attr("data-event-id");
  var is_confirm = $(this).attr("data-confirm");

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'event_member_id': event_member_id,
            'is_confirm': is_confirm
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_member_details",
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

                var details = response.details;

                if (status == true)
                {
                  $('#reg_code').html(details.registration_number);
                  $('#pfc_no').html(details.pfc_no);
                  $('#member_name').html(details.member_name);

                  $('#assign_type').val(1);
                  $('#train_type').val(0);
                  $('#event_id').val(event_id);
                  $('#event_member_id').val(event_member_id);
                  $('#event_member_confirm').val(is_confirm);
                  $('#btnSubmit').text('Replace');
                  $('#event_assign_train').modal({backdrop: 'static', keyboard: false});

                  dt_cancelled_trains(0);
                } else {
                  alert(message);
                }

              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
});

$(document).on("click", "#assign_train", function ()
{
  var event_member_id = $(this).attr("data-id");
  var event_id = $(this).attr("data-event-id");
  var is_confirm = $(this).attr("data-confirm");

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'event_id': event_id,
            'event_member_id': event_member_id,
            'is_confirm': is_confirm
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_member_details",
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

                var details = response.details;

                if (status == true)
                {
                  $('#reg_code').html(details.registration_number);
                  $('#pfc_no').html(details.pfc_no);
                  $('#member_name').html(details.member_name);

                  $('#assign_type').val(0);
                  $('#train_type').val(0);
                  $('#event_id').val(event_id);
                  $('#event_member_id').val(event_member_id);
                  $('#event_member_confirm').val(is_confirm);
                  $('#btnSubmit').text('Assign');
                  $('#event_assign_train').modal({backdrop: 'static', keyboard: false});

                  dt_cancelled_trains(0);
                } else {
                  alert(message);
                }

              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                alert(message);
              }
            }
          });
});

$(document).on("click", "#send_ticket", function ()
{
  var event_member_id = $(this).attr("data-id");
  var is_confirm = $(this).attr("data-confirm");
  var mobile = $(this).attr("data-mobile");

  if (mobile == 'null')
    mobile = '';

  $('#st_event_member_id').val(event_member_id);
  $('#st_is_confirm').val(is_confirm);
  $('#txtSTMobileNo').val(mobile);
  $('#txtSTMessage').text('');
  $('#event_send_ticket').modal({backdrop: 'static', keyboard: false});
});

$('#frm_event_send_ticket').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to send ticket?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/send_ticket",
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
                  notify_user("success", "Success", message);
                  $('#event_send_ticket').modal("hide");
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function dt_cancelled_trains(train_type)
{
  var event_id = $('#event_id').val();

  var params =
          {
            'event_id': event_id,
            'train_type': train_type
          };

  var table = $('#dt_cancelled_trains').DataTable(
          {
            "bDestroy": true,
            "pageLength": 50,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_cancelled_trains",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id",
               className: 'dt-body-center',
                render: function (data, type, row) {                  
                  return '<input type="radio" name="train_id" value="' + $('<div/>').text(data).html() + '">';
                }
              },
              {"data": "member_details"},
              {"data": "departure"},
              {"data": "arrival"}
            ]
          });

  if (train_type == 1)
    table.column(3).visible(false);
  else if (train_type == 2)
    table.column(2).visible(false);
}

$('#frm_event_assign_train').on('submit', function (event)
{
  event.preventDefault();

  var assign_type = 'assign';
  if ($('#assign_type').val() == 1)
    assign_type = 'replace';

  if ($("input[name='train_id']:checked").val() === undefined)
  {
    alert('Please select atleast one train ticket.');
    return;
  }

  if (confirm('Are you sure you want to ' + assign_type + ' the selected train details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/assign_event_train_details",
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
                  notify_user("success", "Success", message);

                  $('#event_assign_train').modal("hide");
                  get_member_report();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function export_members_excel()
{
  var event_id = $('#event_id').val();
  var payment = $('#ddlPayment').val();

  if (event_id != '')
    window.location = SITE_URL + 'event/export_event_members_excel?event_id=' + event_id + '&payment=' + payment;
}

function export_excel()
{
  var event_id = $('#event_id').val();
  var is_confirm = $('#ddlMemberType').val();
  var train_type = $('#ddlTrainType').val();
  var requested = $('#ddlRequested').val();

  if (event_id != '')
    window.location = SITE_URL + 'event/export_event_member_report?event_id=' + event_id + '&is_confirm=' + is_confirm + '&train_type=' + train_type + '&requested=' + requested;
}

function export_railway_file()
{
  var event_id = $('#event_id').val();
  var is_confirm = $('#ddlMemberType').val();
  var train_type = $('#ddlTrainType').val();
  var requested = $('#ddlRequested').val();

  if (event_id != '')
    window.location = SITE_URL + 'event/export_event_member_railway_file?event_id=' + event_id + '&is_confirm=' + is_confirm + '&train_type=' + train_type + '&requested=' + requested;
}

function import_train_details()
{
  var event_id = $('#event_id').val();

  if (event_id != '')
  {
    $('#add_new_title').html('Event Train Details');
    $('#file_type').val(1);
    $('#et_event_id').val(event_id);
    $('#event_train_details').modal({backdrop: 'static', keyboard: false});
  }
}

function import_bus_details()
{
  var event_id = $('#event_id').val();

  if (event_id != '')
  {
    $('#add_new_title').html('Event Bus Details');
    $('#file_type').val(2);
    $('#et_event_id').val(event_id);
    $('#event_train_details').modal({backdrop: 'static', keyboard: false});
  }
}

$('#frm_event_train_details').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to upload the file?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/upload_event_details",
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
                  notify_user("success", "Success", message);

                  $('#event_train_details').modal("hide");
                  get_member_report();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function get_event_pfc_numbers()
{
  var event_id = $('#ddlEvent').val();
  if (event_id == '')
  {
    $('#ddlPFCNo').empty();
    $('#ddlPFCNo').append('<option value="" selected="selected">Select PFC No</option>');

    return;
  }

  var params =
          {
            'event_id': event_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_pfc_numbers",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    $('#ddlPFCNo').empty();
                    $('#ddlPFCNo').append('<option value="" selected="selected">Select PFC No</option>');

                    var data = response.pfc_numbers;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlPFCNo').append('<option value="' + list.pfc_no + '"> ' + list.pfc_no + '</option>');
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

function get_event_pfc_members()
{
  var event_id = $('#event_id').val();
  var pfc_no = $('#ddlPFCNo').val();

  if (pfc_no == '')
  {
    $('#event_pfc_members').empty();
    $('#btnSubmit').attr('disabled', 'disabled');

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
            url: SITE_URL + "event/get_event_pfc_members",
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

                  if (status == true)
                  {
                    $('#event_pfc_members').empty();
                    $('#event_pfc_members').append('<label>Event Registered Members</label><br/>');

                    var data = response.pfc_members;
                    $.each(data, function (index, list) 
                    {
                      $('#event_pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkEventMembers[]" value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                    });

                    var data = response.pfc_guests;
                    $.each(data, function (index, list) 
                    {
                      $('#event_pfc_members').append('<span><input type="checkbox" id="chkGuest_' + list.id + '" name="chkEventGuests[]" value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                    });

                    $('#btnSubmit').removeAttr('disabled');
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

$('#frm_cancel_application').on('submit', function (event)
{
  event.preventDefault();

  var members_arr = $('input[type=checkbox]:checked').map(function(){
      return this.value;
  }).get();

  if (members_arr.length == 0)
  {
    alert('Please select atleast one member.');
    return;
  }

  if (confirm('Are you sure you want to cancel the application for the selected members?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);
    formData.append("ddlEvent", $('#event_id').val());
    
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/submit_cancel_application",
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

function get_rooms_capacity()
{
  var event_id = $('#ddlEvent').val();

  if (event_id == '')
  {
    $('#ddlRooms').empty();
    $('#ddlRooms').append('<option value="">Select Room Capacity</option>');
    
    return;
  }

  var params =
          {
            'event_id': event_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_rooms_capacity",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    $('#ddlRooms').empty();
                    $('#ddlRooms').append('<option value="">Select Room Capacity</option>');

                    var data = response.data;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlRooms').append('<option value="' + list.capacity + '">' + list.capacity + '</option>');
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

function add_dharmshala_request()
{
  window.location = SITE_URL + 'event/add_dharmshala_request?event_id=' + $('#event_id').val();
}

$(document).on("click", "#add_dharmshala_request", function ()
{
  $('#event_add_dharmshala_request').modal({backdrop: 'static', keyboard: false});
});

$(document).on("click", "#edit_dharmshala_request", function ()
{
  var request_id = $(this).attr("data-id");
  var event_id = $('#event_id').val();

  var params =
          {
            'event_id': event_id,
            'request_id': request_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_dharmshala_request_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    var data = response.data;

                    $('#request_id').val(data.id);
                    $('#txtEditPFCNo').val(data.pfc_no);
                    $('#txtOtherPFCNos').val(data.other_pfc_nos);

                    var member_names = '';

                    if (data.pfc_members_names != null)
                    {
                      var pfc_members = data.pfc_members_names.split("<br/>");//explode("<br/>", $details->pfc_members_names);
                      $.each(pfc_members, function (index, list) 
                      {
                        member_names += '<span><input type="checkbox" id="chkMember" name="chkMembers[]" checked disabled value="' + list + '"> ' + list + '</span><br/>';
                      });
                    }

                    if (data.other_pfc_members_names != null)
                    {
                      member_names += '<br/><label>Requested Other PFC Members</label><br/>';

                      var other_pfc_members = data.other_pfc_members_names.split("<br/>");//explode("<br/>", $details->pfc_members_names);
                      $.each(other_pfc_members, function (index, list) 
                      {
                        member_names += '<span><input type="checkbox" id="chkMember" name="chkMembers[]" checked disabled value="' + list + '"> ' + list + '</span><br/>';
                      });
                    }

                    $('#div_member_names').empty();
                    $('#div_member_names').append(member_names);

                    $('#ddlEditRoomCapacity').empty();
                    $('#ddlEditRoomCapacity').append('<option value="">Select Room Capacity</option>');

                    $.each(response.rooms_capacity, function (index, list)
                    {
                      var selected = '';

                      if (data.room_capacity == list.capacity)
                        selected = 'selected="selected"';

                      $('#ddlEditRoomCapacity').append('<option value="' + list.capacity + '" ' + selected + '>' + list.capacity + '</option>');
                    });

                    $('#ddlEditDharmshala').empty();
                    $('#ddlEditDharmshala').append('<option value="">Select Dharmshala</option>');

                    $.each(response.dharmshalas, function (index, list)
                    {
                      var selected = '';
                      if (data.dharmshala_name == list.name)
                        selected = 'selected="selected"';

                      $('#ddlEditDharmshala').append('<option value="' + list.name + '" ' + selected + '>' + list.name + '</option>');
                    });

                    $('#ddlEditOtherPFC').empty();

                    $.each(response.confirm_pfc_numbers, function (index, list) 
                    {
                      $('#ddlEditOtherPFC').append('<option value="' + list.pfc_no + '" >' + list.pfc_no + '</option>');
                    });

                    $('#txtEditRoomNo').val(data.room_no);

                    $('#event_edit_dharmshala_request').modal({backdrop: 'static', keyboard: false});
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
    $('#div_dharmshala_room').hide();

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
            url: SITE_URL + "event/get_confirm_members",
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
                      $('#div_dharmshala_room').hide();

                      $('#pfc_members').append('<label>No Confirm/Not Requested Members found for this event.</label><br/>');
                    }
                    else
                    {
                      $('#div_dharmshala').show();
                      $('#div_dharmshala_room').show();

                      $('#pfc_members').append('<label>PFC Members</label><br/>');

                      var data = response.confirm_members;
                      $.each(data, function (index, list) 
                      {
                        var checked = 'checked';

                        $('#pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkMembers[]" ' + checked + ' value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });

                      var data = response.confirm_guests;
                      $.each(data, function (index, list) 
                      {
                        var checked = 'checked';

                        $('#pfc_members').append('<span><input type="checkbox" id="chkGuest_' + list.id + '" name="chkGuests[]" ' + checked + ' value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });

                      $('#ddlRoomCapacity').empty();
                      $('#ddlRoomCapacity').append('<option value="">Select Room Capacity</option>');

                      $.each(response.rooms_capacity, function (index, list)
                      {
                        $('#ddlRoomCapacity').append('<option value="' + list.capacity + '" >' + list.capacity + '</option>');
                      });

                      $('#ddlDharmshala').empty();
                      $('#ddlDharmshala').append('<option value="">Select Dharmshala</option>');

                      $.each(response.dharmshalas, function (index, list)
                      {
                        $('#ddlDharmshala').append('<option value="' + list.name + '" >' + list.name + '</option>');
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
            url: SITE_URL + "event/get_other_pfc_members",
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

function get_edit_other_pfc_members()
{
  var event_id = $('#event_id').val();
  var pfc_nos = $('#ddlEditOtherPFC').val();

  if (pfc_nos == null)
  {
    $('#edit_other_pfc_members').empty();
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
            url: SITE_URL + "event/get_other_pfc_members",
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
                    $('#edit_other_pfc_members').empty();                    

                    if (response.confirm_members.length > 0 || response.confirm_guests.length > 0)
                    {
                      $('#edit_other_pfc_members').append('<label>Other PFC Members</label><br/>');

                      var data = response.confirm_members;
                      $.each(data, function (index, list) 
                      {
                        $('#edit_other_pfc_members').append('<span><input type="checkbox" id="chkMember_' + list.id + '" name="chkOtherMembers[]" value="' + list.id + '"> ' + list.member_name + '</span><br/>');
                      });

                      var data = response.confirm_guests;
                      $.each(data, function (index, list) 
                      {
                        $('#edit_other_pfc_members').append('<span><input type="checkbox" id="chkGuest_' + list.id + '" name="chkOtherGuests[]" value="' + list.id + '"> ' + list.member_name + '</span><br/>');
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

  var isHidden = $('#div_dharmshala').is(':hidden');
  if (isHidden)
  {
    get_confirm_pfc_members();
    return;
  }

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
              url: SITE_URL + "event/submit_dharmshala_application",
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
                  
                  $('#event_add_dharmshala_request').modal("hide");
                  get_dharmshala_requests();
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

$('#frm_event_dharmshala_edit').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to update Dharmshala Request?'))
  {
    var members_arr = $('input[type=checkbox]:checked').map(function(){
        return this.value;
    }).get();


    if (members_arr.length == 0)
    {
      alert('Please select atleast one member.');
      return;
    }

    var roomCapacity = $('#ddlEditRoomCapacity').val();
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
    
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/update_dharmshala_application",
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

                  $('#event_edit_dharmshala_request').modal("hide");
                  get_dharmshala_requests();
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

function get_event_dharmshala()
{
  var event_id = $('#event_id').val();

  var params =
          {
            'event_id': event_id            
          };

  var table = $('#dt_event_dharmshala').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_event_dharmshala",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[2, "asc"]],
            columns: [
              {"data": "id", visible: false},              
              {"data": "event_title"},
              {"data": "name"},
              {"data": "address"},
              {"data": "city"},
              {"data": "mobile_no"},
              {"data": "room_details"},
              {"data": "action",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-purple" id="edit_dharmshala" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>';
                  buttons += ' ' + '<a class = "btn default btn-xs bg-red" id="delete_dharmshala" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete"></i> Delete</a>';

                  return buttons;
                }
              }
            ]
          });
}

function get_dharmshala_requests()
{
  var event_id = $('#event_id').val();
  var capacity = $('#ddlRooms').val();

  var params =
          {
            'event_id': event_id,
            'capacity': capacity
          };

  var table = $('#dt_dharmshala_requests').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_dharmshala_requests",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div style='white-space:normal;word-wrap: break-word;width:250px;'>" + data + "</div>";
                    },
                    targets: 2
                },
                {
                    render: function (data, type, full, meta) {
                        return "<div style='white-space:normal;word-wrap: break-word;width:290px;'>" + data + "</div>";
                    },
                    targets: 5
                }
             ],
            order: [[8, "desc"]],
            columns: [
              {"data": "id", visible: false},              
              {"data": "pfc_no"},
              {"data": "pfc_members_names"},
              {"data": "total_pfc_members"},
              {"data": "other_pfc_nos"},
              {"data": "other_pfc_members_names"},
              {"data": "total_other_pfc_members"},
              {"data": "room_capacity_value"},
              {"data": "r_date",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.ordering_date + '</span>' + row.r_date;
                }
              },
              {"data": "dharmshala_name"},
              {"data": "room_no"},
              {"data": "action",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-purple" id="edit_dharmshala_request" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>';
                  buttons += ' ' + '<a class = "btn default btn-xs bg-red" id="delete_dharmshala_request" data-id="' + row.id + '"><i class="fa fa-trash i_link" title="Delete"></i> Delete</a>';

                  return buttons;
                }
              }
            ],
            footerCallback: function (row, data, start, end, display) {
              var api = this.api(), data;

              // Remove the formatting to get integer data for summation
              var intVal = function (i) {
                return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
              };

              // Total over all pages
              totalcw = api
                      .column(3)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(3, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(3).footer()).html(
                      pageTotalCW + ' (' + totalcw + ' total)'
                      );

              // Total over all pages
              totalcw = api
                      .column(6)
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(6, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return parseFloat(a) + parseFloat(b);
                      }, 0);

              // Update footer
              $(api.column(6).footer()).html(
                      pageTotalCW + ' (' + totalcw + ' total)'
                      );
            }
          });
}

function export_dharmshala_requests()
{
  var event_id = $('#event_id').val();
  var capacity = $('#ddlRooms').val();

  if (event_id == '')
    return;

  window.location = SITE_URL + "event/export_dharmshala_requests?event_id=" + event_id + '&capacity=' + capacity;
}

function import_room_details()
{
  var event_id = $('#event_id').val();

  if (event_id == '')
    return;

  $('#edr_event_id').val(event_id);
  $('#event_dharmshala_rooms').modal({backdrop: 'static', keyboard: false});  
}

$('#frm_event_dharmshala_rooms').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to upload the file?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/upload_event_dharmshala_rooms",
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
                  notify_user("success", "Success", message);

                  $('#event_dharmshala_rooms').modal("hide");
                  get_dharmshala_requests();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

$("#append").click(function (e) 
{
  $("#div_rooms").append(
    '<div class="row">' +
      '<div class="col-md-3" id="div_txtCapacity">' +
        '<input type="text" class="form-control" id="txtCapacity[]" name="txtCapacity[]" placeholder="Capacity">' +
        '<span class="help-block err" id="err_txtCapacity"></span>' +
      '</div>' +
      '<div class="col-md-3" id="div_txtRooms">' +
        '<input type="text" class="form-control" id="txtRooms[]" name="txtRooms[]" placeholder="No of Rooms">' +
        '<span class="help-block err" id="err_txtRooms"></span>' +
      '</div>' +
    '</div>');
});

$(document).on("click", "#add_dharmshala", function ()
{
  $('#event_add_dharmshala').modal({backdrop: 'static', keyboard: false});
});

$('#frm_dharmshala').on('submit', function (event)
{
  event.preventDefault();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var formData = new FormData(this);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "event/manage_dharmshala",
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
                notify_user("success", "Success", message);

                $('#event_add_dharmshala').modal("hide");
                get_event_dharmshala();
              } else {
                notify_user("error", "Error", message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
});

$(document).on("click", "#edit_dharmshala", function ()
{
  var id = $(this).attr("data-id");
  edit_dharmshala(id);
});

function edit_dharmshala(id)
{
  var params =
          {
            'id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_dharmshala_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    var data = response.details;

                    $('#txt_id').val(data.id);
                    $('#txtName').val(data.name);
                    $('#txtMobile').val(data.mobile_no);
                    $('#txtAddress').val(data.address);
                    $('#txtCity').val(data.city);

                    var rooms_html = '';

                    $.each(data.rooms, function (index, list) 
                    {
                      rooms_html +=
                      '<div class="row">' +
                        '<div class="col-md-3" id="div_txtCapacity">' +
                          '<input type="text" class="form-control" id="txtCapacity_' + list.id + '" name="txtCapacity_' + list.id + '" value="' + list.capacity + '" placeholder="Capacity">' +
                          '<span class="help-block err" id="err_txtCapacity"></span>' +
                        '</div>' +
                        '<div class="col-md-3" id="div_txtRooms">' +
                          '<input type="text" class="form-control" id="txtRooms_' + list.id + '" name="txtRooms_' + list.id + '" value="' + list.rooms + '" placeholder="Capacity">' +
                          '<span class="help-block err" id="err_txtRooms"></span>' +
                        '</div>' +
                        '<div class="col-md-2" id="div_append">' +
                          '<span class="btn btn-danger" name="delete_room" id="delete_room" data-id="' + list.id + '" data-parent-id="' + id + '"><i class="fa fa-trash"></i> Delete</span>' +
                        '</div>' +
                      '</div>';                      
                    });

                    $("#divRoomsExist").empty();
                    $("#divRoomsExist").append(rooms_html);

                    $('#txtCapacity').val('');
                    $('#txtRooms').val('');

                    $('#div_rooms').empty();

                    $('#event_add_dharmshala').modal({backdrop: 'static', keyboard: false});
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

$(document).on("click", "#delete_dharmshala", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete this dharmshala?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_dharmshala",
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
                      notify_user("success", "Success", response.message);
                      get_event_dharmshala();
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

$(document).on("click", "#delete_room", function ()
{
  var id = $(this).attr("data-id");
  var parent_id = $(this).attr("data-parent-id");

  if (confirm('Are you sure you want to delete this room?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_room",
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
                      notify_user("success", "Success", response.message);
                      edit_dharmshala(parent_id);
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

$(document).on("click", "#delete_dharmshala_request", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete this dharmshala request?'))
  {
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "event/delete_dharmshala_request",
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
                      notify_user("success", "Success", response.message);
                      get_dharmshala_requests();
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

function get_event_visitors()
{
  var params =
          {
            'event_id': $('#ddlEvent').val()
          };

  var table = $('#dt_event_visitors').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_event_visitors",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[1, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "event_title"},
              {"data": "registration_no"},
              {"data": "pfc_no"},
              {"data": "name"},
              {"data": "mobile_no"},
              {"data": "gender"},
              {"data": "age"},
              {"data": "cdate"},
              {"data": "is_cancelled",
                render: function (data, type, row) {
                  if (row.is_cancelled == 1)
                    return '<span style="font-size: 14px; color: blue;"><b>Yes</b></span>';

                  return '';
                }
              }
            ]
          });
}

function export_event_visitors()
{
  var event_id = $('#ddlEvent').val();
  window.location = SITE_URL + 'event/export_event_visitors?event_id=' + event_id;
}

function lucky_draw()
{
  $('#ddlFrom').val('');
  $('#ddlTo').val('');

  $('.select2').select2();

  $('#lucky_draw').modal({backdrop: 'static', keyboard: false});
}

function get_event_visitor_numbers()
{
  $('#ddlFrom').empty();
  $('#ddlTo').empty();

  var event_id = $('#ddlEventDraw').val();

  var params =
          {
            'event_id': event_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "event/get_event_visitor_numbers",
            data: params, 
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  var status = response.status;

                  if (status == true)
                  {
                    $('#last_reg_no').html(response.last_reg_no);

                    if (event_id != -1)
                    {
                      $('#ddlFrom').append('<option value="">Select</option>');
                      $('#ddlTo').append('<option value="">Select</option>');

                      $.each(response.visitors, function (index, list) 
                      {
                        $('#ddlFrom').append('<option value="' + list.registration_no + '">' + list.registration_no + '</option>');
                        $('#ddlTo').append('<option value="' + list.registration_no + '">' + list.registration_no + '</option>');
                      });
                    }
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

$('#frm_lucky_draw').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to declare lucky draw winner?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "event/declare_lucky_winner",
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
                  notify_user("success", "Success", message);
                  $('#lucky_draw').modal("hide");

                  location.reload();
                } else {
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function get_lucky_draws()
{
  var params =
          {
            'event_id': $('#ddlEvent').val()
          };

  var table = $('#dt_lucky_draws').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "event/lists_lucky_draws",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "event_title"},
              {"data": "from_reg_no"},
              {"data": "to_reg_no"},
              {"data": "lucky_visitor_details"},
              {"data": "cdate"}
            ]
          });
}

function export_lucky_draws()
{
  var event_id = $('#ddlEvent').val();
  window.location = SITE_URL + 'event/export_lucky_draws?event_id=' + event_id;
}
