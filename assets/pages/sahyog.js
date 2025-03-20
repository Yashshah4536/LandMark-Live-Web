function get_requests()
{
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'option': ddlOptions,
            'status': ddlStatus,
          };
  console.log("params" + params);
  var groupColumn = 1;
  table = $('#dt_sahyog').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            ajax: {
              type: 'POST',
              url: SITE_URL + "sahyog/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Sahoyg requests available currently!"
            },
            "scrollX": true,
            order: [[1, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "name"},
              {'data': "mobile_no"},
              {"data": "total_members"},
              {"data": "vs", width: "10%",
                render: function (data, type, row)
                {
                  var btn_row = btn_approved = btn_pending = btn_disapproved = "";
                  btn_row = "<span class='label bg-blue'>" + row.vs + "</span>";
                  btn_approved = " <span class='label bg-green'>" + row.a_vs + "</span> ";
                  btn_pending = " <span class='label bg-yellow'>" + row.p_vs + "</span> ";
                  btn_disapproved = " <span class='label bg-red'>" + row.d_vs + "</span> ";
                  return btn_row + btn_pending + btn_approved + btn_disapproved;
                }

              },
              {"data": "tb", width: "10%",
                render: function (data, type, row)
                {
                  var btn_row = btn_approved = btn_pending = btn_disapproved = "";
                  btn_row = "<span class='label bg-blue'>" + row.tb + "</span>";
                  btn_approved = " <span class='label bg-green'>" + row.a_tb + "</span> ";
                  btn_pending = " <span class='label bg-yellow'>" + row.p_tb + "</span> ";
                  btn_disapproved = " <span class='label bg-red'>" + row.d_tb + "</span> ";
                  return btn_row + btn_pending + btn_approved + btn_disapproved;
                }
              },
              {"data": "vp", width: "10%",
                render: function (data, type, row)
                {
                  var btn_row = btn_approved = btn_pending = btn_disapproved = "";
                  btn_row = "<span class='label bg-blue'>" + row.vp + "</span>";
                  btn_approved = " <span class='label bg-green'>" + row.a_vp + "</span> ";
                  btn_pending = " <span class='label bg-yellow'>" + row.p_vp + "</span> ";
                  btn_disapproved = " <span class='label bg-red'>" + row.d_vp + "</span> ";
                  return btn_row + btn_pending + btn_approved + btn_disapproved;
                }
              },
              {"data": "details",
                render: function (data, type, row) {
                  buttons = '<a class="btn default btn-xs bg-green" id="family"><i class="fa fa-users i_link" style="cursor: pointer;" title="Family Details"></i> View</a>';
                  /*if (row.vendor_id != 0)
                  {
                    buttons = buttons + '<i class="fa fa-shopping-cart i_link" style="cursor: pointer;" title="Vendor Details"></i>';
                  }*/
                  return buttons;
                }
              },
              {"data": "bank",
                render: function (data, type, row) {
                  buttons = '<a class="btn default btn-xs bg-purple" id="bank"><i class="fa fa-credit-card i_link" style="cursor: pointer;" title="Bank Details"></i> View</a>';
                  return buttons;
                }
              },
              {"data": "address", visible: false},
              {"data": "vendor_name"},
              {"data": "city"},
              {"data": "application_date",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              }
            ]
          });

  var params =
          {
            'option': ddlOptions,
            'status': ddlStatus
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "sahyog/get_counts",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var pfc_cnt = response.pfc_cnt;
                var vs_cnt = response.vs_cnt;
                var tb_cnt = response.tb_cnt;
                var vp_cnt = response.vp_cnt;

                $('#total_pfc').html(pfc_cnt);
                $("#vs_cnt").html(vs_cnt);
                $("#tb_cnt").html(tb_cnt);
                $("#vp_cnt").html(vp_cnt);
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}
$(document).on("click", "#activity", function ()
{
  $("#member_family_details").hide();
  $("#member_activity_details").show();

  var params =
          {
            'request_id': $("#request_id").val()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "sahyog/activity_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                $("#activity_details").empty();
                $("#pfc_no").val(pfc_no);

                $.each(response.data, function (index, value) {
                  var member_name = '<div class="col-md-2">' + value.member_name + '</div>';
                  var category_name = '<div class="col-md-3">' + value.category_name + '</div>';
                  var status = '<div class="col-md-1">' + value.status + '</div>';
                  var created = '<div class="col-md-2">' + value.created_by + ' on <br />' + value.created_date + '</div>';

                  var approved = '';
                  if (value.approved_date != '')
                    approved = '<div class="col-md-2">' + value.approved_by + ' on <br />' + value.approved_date + '</div>';

                  var closed = '';
                  if (value.closed_date != '' && value.actual_status == 3)
                    closed = '<div class="col-md-2">' + value.closed_by + ' on <br />' + value.closed_date + '</div>';
                  $("#activity_details").append('<div class="row form-group">' + member_name + category_name + status + created + approved + closed + '</div>');
                });
                //$('#family_details').modal({backdrop: 'static', keyboard: false});
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});

$(document).on("click", "#activity_bank", function ()
{
  $("#request_bank_details").hide();
  $("#bank_activity_details").show();

  var params =
          {
            'request_id': $("#request_id").val()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "sahyog/activity_bank_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                $("#activity_details_bank").empty();

                $.each(response.data, function (index, value) 
                {
                  var bank_name = '<div class="col-md-2" style="margin-right: 5px;">' + value.bank_name + '</div>';
                  var branch_name = '<div class="col-md-1" style="margin-left: 5px;margin-right: 5px;">' + value.branch_name + '</div>';
                  var ifsc_code = '<div class="col-md-1" style="margin-left: 5px;margin-right: 5px;">' + value.ifsc_code + '</div>';
                  var account_name = '<div class="col-md-2" style="margin-left: 5px;margin-right: 5px;">' + value.account_name + '</div>';
                  var account_no = '<div class="col-md-1" style="margin-left: 5px;margin-right: 5px;">' + value.account_no + '</div>';
                  var active = '<div class="col-md-1" style="margin-left: 5px;margin-right: 5px;">' + value.active + '</div>';
                  var created = '<div class="col-md-2" style="margin-left: 5px;margin-right: 5px;">' + value.created_by + ' on <br />' + value.created_date + '</div>';

                  var updated = '';
                  if (value.updated_date != '')
                    updated = '<div class="col-md-2" style="margin-left: 5px;margin-right: 5px;">' + value.updated_by + ' on <br />' + value.updated_date + '</div>';

                  $("#activity_details_bank").append('<div class="row form-group">' + bank_name + branch_name + ifsc_code + account_name + account_no + active + created + updated + '</div>');
                });
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});

//href="<?php echo SITE_URL ?>sahyog/export_summary"
$('#summary_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  window.location = SITE_URL + "sahyog/export_summary?options=" + ddlOptions + "&status=" + ddlStatus;
});
$('#detailed_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  window.location = SITE_URL + "sahyog/export_detailed?options=" + ddlOptions + "&status=" + ddlStatus;
});
$(document).on("click", "#close_activity", function ()
{
  $("#member_activity_details").hide();
  $("#member_family_details").show();
});
$(document).on("click", "#close_bank_activity", function ()
{
  $("#bank_activity_details").hide();
  $("#request_bank_details").show();
});
$(document).on("click", "#export_summary", function ()
{
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "sahyog/export_summary",
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var res = response.data;
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});

function get_category_div(member_id, category_id, category_exists, status)
{
  var checked = disabled = custom_css = title = '';

  if (category_exists == 1)
  {
    if (status == -1)
    {
      checked = "checked";

      custom_css = "alert-danger";
      title = "Requested to close for this category, Uncheck to DISAPPROVE, Default it will get APPROVED";
    }
    else if (status == 0)
    {
      checked = "checked";

      custom_css = "alert-warning";
      title = "Requested for this category, Uncheck to DISAPPROVE, Default it will get APPROVED ";
    }
    else if(status == 1)
    {
      checked = "checked";

      custom_css = "alert-success";
      title = "This request is already APPROVED, Uncheck to close the request"; 
    }
    else if (status == 2)
    {
      custom_css = "alert-danger";
      title = "This request is already DISAPPROVED, Check to close the request";
    }
    else if (status == 3)
    {
      disabled = "disabled";

      custom_css = "alert-danger";
      title = "This request is already CLOSED";
    }
  }
  else if (category_exists == 0)
  {
    status = null;

    custom_css = "alert-warning";
    title = "Not requested for this category";
  }
  else if (category_exists == -1)
  {
    disabled = "disabled";
    status = null;

    custom_css = "alert-dark";
    title = "Not eligible to do request for this category";
  }

  var category_div = 
    '<div class="col-md-1 col-xs-1">' +
      '<input type="hidden" name="hid_status_' + category_id + '[' + member_id + ']" id="hid_status_' + category_id + '_' + member_id + '" value=' + status + '>' +
      '\n\<label class="container">' +
        '<input type="checkbox" value=' + member_id + ' id="status_' + category_id + '_' + member_id + '" name="status_' + category_id + '[' + member_id + ']" ' + checked + disabled + ' />' +
        '<span class="checkmark ' + custom_css + '" id="status"  data-toggle="tooltip" title="' + title + '" ></span>' +
      '</label>' + 
    '</div>';

  return category_div;
}

$(document).on("click", "#family", function ()
{
  $('select[name^="ddlName"] option[value=0]').attr("selected", "selected");
  $("#member_activity_details").hide();
  $("#member_family_details").show();
 
  var data = table.row($(this).parents('tr')).data();

  var id = data['id'];
  var pfc_no = data['pfc_no'];

  $("#pfc_no").val(pfc_no);

  var params =
          {
            'request_id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "sahyog/get_family_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                $("#member_details").empty();
              
                $("#pfc_no").val(pfc_no);
                $("#request_id").val(id);
                
                $.each(response.request_members, function (index, request_member) 
                {
                  var member_name = 
                    '<div class="col-md-4 col-xs-4">' +
                      '<label for="txtName">' + request_member.name + '</label>' + 
                      '<span id="txtAddress"></span>' + 
                    '</div>';

                  var vs_status = get_category_div(request_member.member_id, 1, request_member.vs, request_member.vs_status);
                  var tb_status = get_category_div(request_member.member_id, 2, request_member.tb, request_member.tb_status);
                  var vp_status = get_category_div(request_member.member_id, 3, request_member.vp, request_member.vp_status);

                  $("#member_details").append('<div class="row form-group">' + member_name + vs_status + tb_status + vp_status + '</div>');
                });

                $('#txtRemarks').val(response.sahyog_request.remarks);
                $('#ddlName').val(response.sahyog_request.vendor_id);

                $('#ddlName').trigger('change');
                // $('select[name^="ddlName"] option[value=' + response.sahyog_request.vendor_id + ']').attr("selected", "selected");
                
                $('#family_details').modal({backdrop: 'static', keyboard: false});
              } 
              catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});
$(document).on("click", "#vendor", function ()
{
  var data = table.row($(this).parents('tr')).data();
  var pfc_no = data['pfc_no'];
  $('#txt_id').val(pfc_no);
  $('#vendor_details').modal({backdrop: 'static', keyboard: false});

});
$(document).on("click", "#bank", function ()
{
  $("#bank_activity_details").hide();
  $("#request_bank_details").show();

  var data = table.row($(this).parents('tr')).data();

  var id = data['id'];
  var pfc_no = data['pfc_no'];

  var params =
          {
            'request_id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "sahyog/get_bank_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {                
                $("#request_id").val(id);

                var bank_details = response.data;
              
                $('#txtAddress').html(bank_details.address);
                $('#txt_id').val(bank_details.id);
                $('#txtBankName').val(bank_details.bank_name);
                $('#txtBranchName').val(bank_details.branch_name);
                $('#txtAccountName').val(bank_details.account_name);
                $('#txtAccountNo').val(bank_details.account_no);
                $('#txtIfsc').val(bank_details.ifsc_code);
                $('#cheque').prop("href", bank_details.cheque_file_name);

                if (bank_details.status == 0)
                {
                  $('#btnApprove').show();
                }
                else
                {
                  $('#btnApprove').hide();
                }

                $('#bank_details').modal({backdrop: 'static', keyboard: false});
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});
$('#frm_family_details').on('submit', function (event)
{
  event.preventDefault();

  var request_id = $('#request_id').val();
  var pfc_no = $('#pfc_no').val();

  var frm_family = $("#frm_family_details").serialize();

  var formData = new FormData(this);
  formData.append("frm_family", frm_family);
  formData.append("request_id", request_id);
  formData.append("pfc_no", pfc_no);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "sahyog/update_requests",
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
$('#frm_vendor_details').on('submit', function (event)
{
  event.preventDefault();
  var pfc_no = $('#txt_id').val();
  var ddlName = $("#ddlName").val();
  var formData = new FormData(this);
  formData.append("pfc_no", pfc_no);
  formData.append("vid", ddlName);
  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "sahyog/update_vendor_details",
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
                window.location = SITE_URL + "sahyog/";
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
$('#frm_bank_details').on('submit', function (event)
{
  event.preventDefault();

  var request_id = $('#request_id').val();
  var id = $('#txt_id').val();
  var txtBankName = $('#txtBankName').val();
  var txtBranchName = $('#txtBranchName').val();
  var txtAccountName = $('#txtAccountName').val();
  var txtAccountNo = $('#txtAccountNo').val();
  var txtIfsc = $('#txtIfsc').val();

  var formData = new FormData(this);
  formData.append("txtBankName", txtBankName);
  formData.append("txtBranchName", txtBranchName);
  formData.append("txtAccountName", txtAccountName);
  formData.append("txtAccountNo", txtAccountNo);
  formData.append("txtIfsc", txtIfsc);
  formData.append("id", id);
  formData.append("request_id", request_id);

  var files = $('#imgProfile')[0].files[0];
  formData.append('imgProfile', files);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "sahyog/update_bank_details",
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
                $('#bank_details').modal('hide');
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

function approve_bank_details()
{
  var request_id = $('#request_id').val();
  var id = $('#txt_id').val();
  var txtBankName = $('#txtBankName').val();
  var txtBranchName = $('#txtBranchName').val();
  var txtAccountName = $('#txtAccountName').val();
  var txtAccountNo = $('#txtAccountNo').val();
  var txtIfsc = $('#txtIfsc').val();

  var formData = new FormData();
  formData.append("txtBankName", txtBankName);
  formData.append("txtBranchName", txtBranchName);
  formData.append("txtAccountName", txtAccountName);
  formData.append("txtAccountNo", txtAccountNo);
  formData.append("txtIfsc", txtIfsc);
  formData.append("id", id);
  formData.append("request_id", request_id);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "sahyog/approve_bank_details",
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
                window.location = SITE_URL + "sahyog";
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

$('#frm_renew').on('submit', function (event)
{
  event.preventDefault();

  var formData = new FormData(this);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "sahyog/update_renew",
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
