function get_report_pfcs()
{
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();

  $('#ddlPFCNos').empty();
  $('#ddlPFCNos').append('<option value="">Select PFC No</option>');

  var params =
          {
            'option': ddlOptions,
            'status': ddlStatus
          };

  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "medical_help/get_medical_pfc_nos",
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
                  $.each(response.pfc_nos, function (index, value) 
                  {
                    $('#ddlPFCNos').append('<option value="' + value.pfc_no + '">' + value.pfc_no + '</option>');
                  });
                } else {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}

function get_report()
{
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var pfc_no = $('#ddlPFCNos').val();

  var buttons;
  var params =
          {
            'option': ddlOptions,
            'status': ddlStatus,
            'pfc_no': pfc_no
          };
  console.log("params" + params);
  var groupColumn = 1;
  table = $('#dt_medical').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "medical_help/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No medical requests available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "member_name"},
              {"data": "expense_type_name"},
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
              },
              {"data": "applied_amount"},
              {"data": "verified_amount"},
              {"data": "approved_amount"},
              {"data": "paid_amount"},
              {"data": "paid_date",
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
                  buttons = '<a class = "btn default btn-xs bg-green" id="view" data-toggle="modal"><i class="fa fa-eye i_link" title="View">View</i></a>' + ' ' +
                  '<a class = "btn default btn-xs bg-green" id="view_details"><i class="fa fa-eye i_link" title="View Details">View Details</i></a>';

                  if (row.actual_status == 2 && row.paid_amount < row.approved_amount)
                  {
                    buttons += ' ' + '<span class="btn default btn-xs bg-purple" data-approved-amt="' + row.approved_amount + '" data-name="' + row.pfc_no + '" data-paid-amt="' + row.paid_amount + '" data-id="' + row.id + '" id="paid_status" ><i class="fa fa-edit i_link" title="Pay"></i>Pay</span>';
                  } 

                  return buttons;
                }
              },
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

              // Total over all pages
              totalcw1 = api
                      .column(6)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw2 = api
                      .column(7)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw3 = api
                      .column(8)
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

              // Total over this page
              pageTotalCW1 = api
                      .column(6, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW2 = api
                      .column(7, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW3 = api
                      .column(8, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(5).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(6).footer()).html(
                      pageTotalCW1.toFixed(2) + ' (' + totalcw1.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(7).footer()).html(
                      pageTotalCW2.toFixed(2) + ' (' + totalcw2.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(8).footer()).html(
                      pageTotalCW3.toFixed(2) + ' (' + totalcw3.toFixed(2) + ' total)'
                      );
            }
          });
}

$(document).on("click", "#view_details", function ()
{
  var table = $('#dt_medical').DataTable();
  var data = table.row($(this).parents('tr')).data();
  
  window.location = SITE_URL + "medical_help/view_list/" + data['pfc_no'] + "/" + data['id'];
});

$(document).on("click", "#view", function ()
{
  var table = $('#dt_medical').DataTable();
  var data = table.row($(this).parents('tr')).data();
  
  var pfc_no = data['pfc_no'];
  var id = data['id'];
  
  var params =
          {
            'pfc_no': pfc_no,
            'id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "medical_help/get_request",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var data = response.data;
                if (status == true)
                {
                  var pfc_no = '';
                  var applicant_name = '';
                  var family_head_no = '';
                  var applicant_no = '';

                  $('#div_pfc').empty();
                  $('#div_applicantName').empty();
                  $('#div_FamilyHeadNo').empty();
                  $('#div_applicantNo').empty();

                  $('#dt_medical_request_view > tbody').empty();
                  $('#dt_medical_request_view > tbody').append('<tr></tr>');

                  $.each(data, function (index, value) 
                  {
                    pfc_no = value.pfc_no;
                    applicant_name = value.member_name;
                    family_head_no = value.family_head_no;
                    applicant_no = value.mobile_no;

                    if (value.applied_amt == null) value.applied_amt = '';
                    if (value.verified_amt == null) value.verified_amt = '';
                    if (value.approved_amt == null) value.approved_amt = '';
                    if (value.paid_amt == null) value.paid_amt = '';

                    var rowCount = $('#dt_medical_request_view > tbody > tr').length;

                    $('#dt_medical_request_view > tbody > tr').eq(rowCount - 1).after(
                        '<tr>' + 
                        '<td>' + value.expense_type + '</td>' + 
                        '<td>' + value.application_date + '</td>' + 
                        '<td>' + value.name + '</td>' + 
                        '<td>' + value.applied_amt + '</td>' + 
                        '<td>' + value.verified_amt + '</td>' + 
                        '<td>' + value.approved_amt + '</td>' + 
                        '<td>' + value.paid_amt.replace(',', '<br />') + '</td>' + 
                        '<td>' + value.paid_date.replace(',', '<br />') + '</td>' + 
                        '<td>' + value.status + '</td>' + 
                        '</tr>'
                    );  
                  });

                  $('#div_pfc').append(pfc_no);
                  $('#div_applicantName').append(applicant_name);
                  $('#div_FamilyHeadNo').append(family_head_no);
                  $('#div_applicantNo').append(applicant_no);

                  $('#view_request').modal({backdrop: 'static', keyboard: false});

                } else {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});

$(document).on("click", "#bank", function ()
{
  var id = $(this).attr("data-id");
  var params =
          {
            'id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "medical_help/get_bank_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var res = response.data;
                $('#txt_ids').val(res.id);
                $('#txt_id').val(res.id);
                $('#txtBankName').val(res.bank_name);
                $('#txtBranchName').val(res.branch_name);
                $('#txtAccountName').val(res.account_name);
                $('#txtAccountNo').val(res.account_no);
                $('#txtIfsc').val(res.ifsc_code);
                $('#txtpfc_noBank').val(res.pfc_no);
                if (res.file_name != '') {
                  $('#check').prop("href", SITE_URL + "uploads/medical/" + res.file_name);
                } else {
                  $('#check').html('No Image');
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


$(document).on("click", "#delete_file", function ()
{
  if (confirm('Are you sure you wish to delete the file?'))
  {

    var id = $(this).attr("data-id");
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "medical_help/delete_file",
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
                    //  window.location = SITE_URL + "user";
                    location.reload();
                  } else {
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

$(document).on("click", "#add_img", function ()
{
  var request_id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");
  var file_type = $(this).attr("data-type");

  $('#request_id').val(request_id);  
  $('#pfc_no').val(pfc_no);  
  $('#file_type').val(file_type);  

  $('#div_txtAmount').hide();
  if (file_type == 2)
    $('#div_txtAmount').show();

  $('#add_new_image').modal({backdrop: 'static', keyboard: false});
});

$('#frm_add_image').on('submit', function (event)
{
  event.preventDefault();

  var request_id = $('#request_id').val();
  var pfc_no = $('#pfc_no').val();
  var file_type = parseInt($('#file_type').val());
  
  var amount = 0;
  if (file_type == 2)
    amount = parseFloat($('#txtAmount').val());

  var formData = new FormData();
  formData.append("request_id", request_id);
  formData.append("pfc_no", pfc_no);
  formData.append("file_type", file_type);
  formData.append("amount", amount);
  formData.append("file_obj", $('#uploadFile')[0].files[0]);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "medical_help/add_file",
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

$(document).on("click", "#verify_bill", function ()
{
  if ($(this).text() == 'Verified')
    return;

  if (confirm('Are you sure you wish to verify the amount?'))
  {
    var id = $(this).attr("data-id");
    var verified_amt = parseFloat($("#txtVerified_Amt_Bill" + id).val());
    var applicable_amt = parseFloat($("#hidVerified_Amt_Bill" + id).val());

    console.log(verified_amt);
    console.log(applicable_amt);
    if (verified_amt >= 0)
    {

      var params =
              {
                'id': id,
                'verified_amt': verified_amt,
              };
      $.ajax(
              {
                type: "POST",
                url: SITE_URL + "medical_help/verify_bill",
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
                    } else {
                      notify_user("error", "Error", response.message);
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
      alert("You can not verify negative amount.");
    }
  }
});

$(document).on("click", "#verify_bill_all", function ()
{
  if ($(this).text() == 'Verified')
    return;

  if (confirm('Are you sure you wish to verify all the bills?'))
  {
    var request_id = $(this).attr("data-id");
    var pfc_no = $(this).attr("data-pfc");

    var formData = new FormData();
    formData.append("request_id", request_id);

    var arr_ids = [];
    var arr_amount = [];
    var total_verified_amt = 0;

    $('.idsValue_bill').each(function()
    {
      var value = this.value;
      var verified_amt = parseFloat($('#txtVerified_Amt_Bill' + value).val());

      arr_ids.push(value);
      arr_amount.push(verified_amt);

      total_verified_amt += verified_amt;
    });

    formData.append("file_ids", arr_ids);
    formData.append("verified_amts", arr_amount);

    if (total_verified_amt >= 0)
    {
      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "medical_help/verify_bill_all",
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
    } else
    {
      alert("You can not verify negative amount.");
    }
  }
});

$(document).on("click", "#verify_amt", function ()
{
  if ($(this).text() == 'Verified')
    return;

  if (confirm('Are you sure you wish to verify the amount?'))
  {

    var id = $(this).attr("data-id");
    var verified_amt = parseFloat($("#txtVerified_Amt_" + id).val());
    var applicable_amt = parseFloat($("#hidVerified_Amt_" + id).val());

    console.log(verified_amt);
    console.log(applicable_amt);

    if (verified_amt >= 0)
    {

      var params =
              {
                'id': id,
                'verified_amt': verified_amt,
              };
      $.ajax(
              {
                type: "POST",
                url: SITE_URL + "medical_help/verify_amt",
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
                    } else {
                      notify_user("error", "Error", response.message);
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
      alert("You can not verify negative amount.");
    }
  }
});

$(document).on("click", "#verify_amt_all", function ()
{
  if ($(this).text() == 'Verified')
    return;

  if (confirm('Are you sure you wish to verify all the member insurance amount?'))
  {
    var request_id = $(this).attr("data-id");
    var pfc_no = $(this).attr("data-pfc");

    var formData = new FormData();
    formData.append("request_id", request_id);

    var arr_ids = [];
    var arr_amount = [];
    var total_verified_amt = 0;

    $('.idsValue_insurance').each(function()
    {
      var value = this.value;
      var verified_amt = parseFloat($('#txtVerified_Amt_' + value).val());

      arr_ids.push(value);
      arr_amount.push(verified_amt);

      total_verified_amt += verified_amt;
    });

    formData.append("file_ids", arr_ids);
    formData.append("verified_amts", arr_amount);

    if (total_verified_amt >= 0)
    {
      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "medical_help/verify_amt_all",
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
    } 
    else
    {
      alert("You can not verify negative amount.");
    }
  }
});

$(document).on("click", "#rotate_img", function ()
{
  if (confirm('Are you sure you wish to rotate the file?'))
  {

    var img = $(this).attr("data-id");

    var params =
            {
              'img': img,
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "medical_help/rotate_image",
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
                  } else {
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

$(document).on("click", "#approve_amt", function ()
{
  var id = $(this).attr("data-id");
  var disabled = $("#txtApprove_Amt_" + id).prop('disabled');

  if (!disabled)
  {
    if (confirm('Are you sure you wish to approve the amount?'))
    {
      var verified_amt = parseFloat($("#hidVerified_Amt_" + id).val());
      var approve_amt = parseFloat($("#txtApprove_Amt_" + id).val());
      var total_approved_amt = parseFloat($("#txtTotal_Approved_Amt").val());

      console.log(approve_amt);
      console.log(verified_amt);

      if (approve_amt <= verified_amt)
      {      
        $("#txtTotal_Approved_Amt").val(total_approved_amt += approve_amt);
        $("#txtApprove_Amt_" + id).prop('disabled', true);
      } else
      {
        alert("You can not approve amount more than the verified amount.");
      }
    }
  }
});

$('#frm_insurance_change_status').on('submit', function (event)
{
  event.preventDefault();
  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();
  var txtApprovedAmount = parseFloat($("#txtTotal_Approved_Amt").val());
  var expense_type = $("#expense_type").val();
  var pfc_no = $('#txtPfc').val();
  var request_id = $("#txt_id").val();

  var formData = new FormData(this);
  formData.append("ddlStatus", ddlStatus);
  formData.append("txtRemarks", txtRemarks);
  formData.append("txtApprovedAmount", txtApprovedAmount);
  formData.append("expense_type", expense_type);
  formData.append("pfc_no", pfc_no);
  formData.append("id", request_id);

  if (ddlStatus != -1)
  {
      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "medical_help/insurance_update_status",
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
                    window.location = SITE_URL + "medical_help/view_list/" + pfc_no + "/" + request_id;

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

$(document).on("click", "#approve", function ()
{
  event.preventDefault();
  var dataid = $(this).attr("data-id");
  var datastatus = $(this).attr("data-name");
  var dataverifiedamount = $(this).attr("data-value");
  var datapfc = $(this).attr("data-pfc");
  var dataremarks = $(this).attr("data-remarks");
  var expense_type = $(this).attr("data-type");
  var dataamount = dataverifiedamount;
  var minApproveAmount = 3000;

  if (expense_type == 0)
    minApproveAmount = 5000;
    
  if (dataverifiedamount > minApproveAmount)
  {
    dataamount = minApproveAmount;
    dataamount += ((dataverifiedamount - minApproveAmount) / 2);
  }

  $("#ddlStatus").val(datastatus);
  $("#expense_type").val(expense_type);
  $("#txt_id").val(dataid);

  $("#txtVerifiedAmount").val(dataverifiedamount);
  $('#txtApproveAmount').show();
  $("#hidAllowedToApprove").val(dataamount);
  $("#txtApproveAmount").val(dataamount);
  $("#txtPfc").val(datapfc);
  $("#txtRemarks").val(dataremarks);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});

$(document).on("click", "#approve_status", function ()
{
  event.preventDefault();
  var dataid = $(this).attr("data-id");
  var dataverifiedamount = $(this).attr("data-value");
  var datapfc = $(this).attr("data-pfc");
  var dataremarks = $(this).attr("data-remarks");
  var expense_type = $(this).attr("data-type");
  var dataamount = dataverifiedamount;
  var minApproveAmount = 3000;

  if (expense_type == 0)
    minApproveAmount = 5000;
    
  if (dataverifiedamount > minApproveAmount)
  {
    dataamount = minApproveAmount;
    dataamount += ((dataverifiedamount - minApproveAmount) / 2);
  }

  $("#ddlStatus").val(2);
  $("#expense_type").val(expense_type);
  $("#txt_id").val(dataid);

  $("#txtVerifiedAmount").val(dataverifiedamount);
  $('#txtApproveAmount').show();
  $("#hidAllowedToApprove").val(dataamount);
  $("#txtApproveAmount").val(dataamount);
  $("#txtPfc").val(datapfc);
  $("#txtRemarks").val(dataremarks);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});

$('#frm_medical').on('submit', function (event)
{
  event.preventDefault();
  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();
  var txtVerifiedAmount = parseFloat($("#txtVerifiedAmount").val());
  var txtAmount = parseFloat($("#txtApproveAmount").val());
  var txtAllowedToApprove = parseFloat($("#hidAllowedToApprove").val());
  var expense_type = $("#expense_type").val();
  var pfc_no = $('#txtPfc').val();
  var request_id = $("#txt_id").val();

  var formData = new FormData(this);
  formData.append("ddlStatus", ddlStatus);
  formData.append("txtRemarks", txtRemarks);
  formData.append("txtAmount", txtAmount);
  formData.append("expense_type", expense_type);
  formData.append("pfc_no", pfc_no);
  formData.append("id", request_id);

  //if (txtAllowedToApprove >= txtAmount)
  if (ddlStatus != null)
  {
    var proceed = 0;
    if (ddlStatus == 2 && txtVerifiedAmount >= txtAmount)
    {
      proceed = 1;
    }
    else if (ddlStatus == 3)
    {
      proceed = 1;
    }
    else
    {
      alert("Sorry, you can not approve amount more than verified Amount");
    }

    if (proceed)
    {
      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "medical_help/change_status",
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
                    window.location = SITE_URL + "medical_help/view_list/" + pfc_no + "/" + request_id;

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
  }
});

$(document).on("click", "#disapprove", function ()
{
  event.preventDefault();
  var dataid = $(this).attr("data-id");
  var datastatus = $(this).attr("data-name");
  var datapfc = $(this).attr("data-pfc");
  var dataremarks = $(this).attr("data-remarks");
  var expense_type = $(this).attr("data-type");
  $("#ddlStatus").val(datastatus);
  $("#expense_type").val(expense_type);
  $("#txt_id").val(dataid);

  $("#txtPfc").val(datapfc);
  $("#textRemarks").val(dataremarks);
  $('#add_new_disapprove').modal({backdrop: 'static', keyboard: false});
});

$('#frm_medical_disapprove').on('submit', function (event)
{
  event.preventDefault();
  var status = $('#status').val();
  var txtRemarks = $('#textRemarks').val();
  var expense_type = $("#expense_type").val();
  var pfc_no = $('#txtPfc').val();
  var request_id = $("#txt_id").val();

  var formData = new FormData(this);
  formData.append("status", status);
  formData.append("txtRemarks", txtRemarks);
  formData.append("expense_type", expense_type);
  formData.append("pfc_no", pfc_no);
  formData.append("id", request_id);

  if (status != null)
  {
      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "medical_help/disapprove_status",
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
                    window.location = SITE_URL + "medical_help/view_list/" + pfc_no + "/" + request_id;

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

$(document).on("click", "#paid_status", function ()
{
  event.preventDefault();
  var request_id = $(this).attr("data-id"); //table.row($(this).parents('tr')).data();
  var paid_amt = $(this).attr("data-paid-amt"); //table.row($(this).parents('tr')).data();
  var pfc_no = $(this).attr("data-name"); //table.row($(this).parents('tr')).data();
  var approved_amt = $(this).attr("data-approved-amt"); //table.row($(this).parents('tr')).data();

  var amount_to_pay = parseFloat(approved_amt) - parseFloat(paid_amt);
  $("#request_id").val(request_id);
  $("#paidpfc_no").val(pfc_no);
  $("#txtAmountToPay").show();
  $("#txtAmountToPay").val(amount_to_pay);
  $("#pending_amt").val(amount_to_pay);
  $('#add_new_payment').modal({backdrop: 'static', keyboard: false});

});


$('#frm_payment').on('submit', function (event)
{
  event.preventDefault();
  $('#btnPaid').attr('disabled', 'disabled');

  var datepicker = $("#datepicker").val();

  var request_id = $("#request_id").val();
  var pending_amt = parseFloat($("#pending_amt").val());
  var is_edit = $("#is_edit").val();
  var payment_id = $("#payment_id").val();

  var idsValue = $("#idsValue").val();
  var formData = new FormData(this);
  formData.append("datepicker", datepicker);
  formData.append("payment_id", payment_id);
  formData.append("is_edit", is_edit);
  formData.append("request_id", request_id);
  console.log(is_edit);

  if (is_edit != 1)
  {
    console.log("inside if");
    var txtAmountToPay = parseFloat($('#txtAmountToPay').val());
    var txtRemarks = $("#txtRemarks").val();
    formData.append("txtAmountToPay", txtAmountToPay);
    formData.append("txtRemarks", txtRemarks);

    if (pending_amt < txtAmountToPay) {
      alert("You can not paid amount greater than " + pending_amt);
      return false;
    }

    if (txtAmountToPay > 0)
    {

      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "medical_help/paid_amount_add",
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
                    //    window.location = SITE_URL + "education/education_view_list/" + paidpfc_no + "/" + idsValue;
                    //window.reload();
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
    } else
    {
      alert("You can not approve education request amount less than 0");
    }
  } else
  {
    console.log("inside else");
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "medical_help/paid_amount_add",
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
                  //    window.location = SITE_URL + "education/education_view_list/" + paidpfc_no + "/" + idsValue;
                  //window.reload();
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


$('#medical_payment_report').click(function () 
{
  event.preventDefault();

  var start_date = $('#txtStartDate').val();
  var end_date = $('#txtEndDate').val();
  var expense_type = $('#ddlExpenseType').val();

  window.location = SITE_URL + "medical_help/export_payment_report?start_date=" + start_date + "&end_date=" + end_date + "&expense_type=" + expense_type;
});

function get_payment_listing()
{
  var params =
          {
            'id': 1,
          };
  console.log("params" + params);
  var groupColumn = 1;
  table = $('#dt_payments').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "medical_help/payement_lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Payment requests available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "applicant_name"},
              {"data": "expense_type"},
              {"data": "paid_initiate_date"},
              {"data": "approved_amt"},
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<i class="fa fa-calendar i_link" id="pay" title="Paid Date"></i> ';
                  return buttons;
                }
              },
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
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );
            }
          });
}

function get_payment_report()
{
  var params =
          {
            'start_date': $('#txtStartDate').val(),
            'end_date': $('#txtEndDate').val(),
            'expense_type': $('#ddlExpenseType').val()
          };

  table = $('#dt_payment_report').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "medical_help/payement_report_lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "paid_date"},
              {"data": "pfc_no"},
              {"data": "applicant_name"},
              {"data": "expense_type"},
              {"data": "paid_amount"},
              {"data": "applied_amount"},
              {"data": "verified_amount"},
              {"data": "approved_amount"},
              {"data": "application_date"},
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

              // Total over all pages
              totalcw1 = api
                      .column(6)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw2 = api
                      .column(7)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw3 = api
                      .column(8)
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

              // Total over this page
              pageTotalCW1 = api
                      .column(6, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW2 = api
                      .column(7, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW3 = api
                      .column(8, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(5).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(6).footer()).html(
                      pageTotalCW1.toFixed(2) + ' (' + totalcw1.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(7).footer()).html(
                      pageTotalCW2.toFixed(2) + ' (' + totalcw2.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(8).footer()).html(
                      pageTotalCW3.toFixed(2) + ' (' + totalcw3.toFixed(2) + ' total)'
                      );
            }
          });
}


$(document).on("click", "#pay", function ()
{
  var table = $('#dt_payments').DataTable();
  var data = table.row($(this).parents('tr')).data();

  $('#txtAmountToPay').val(data['approved_amt']);
  $("#txtRemarks").val('applicant_name');
  $('#payment_id').val(data['id']);
  $('#is_edit').val(1);
  $('#add_new_payment').modal({backdrop: 'static', keyboard: false});

});


$('#bank_medical_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var ddlStartdate = $('#ddlStartdate').val();

  window.location = SITE_URL + "bank_export/medical?options=" + ddlOptions + "&status=" + ddlStatus + "&startdate=" + ddlStartdate;
});

$('#frm_bank_details').on('submit', function (event)
{
  event.preventDefault();
  var txt_id = $('#txt_id').val();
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
  formData.append("id", txt_id);

  var files = $('#imgProfile')[0].files[0];
  formData.append('imgProfile', files);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "medical_help/update_bank_details",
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
                window.location = SITE_URL + "medical_help/";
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
