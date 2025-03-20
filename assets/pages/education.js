function get_report_pfcs()
{
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var ddlStartdate = $('#ddlStartdate').val();

  $('#ddlPFCNo').empty();
  $('#ddlPFCNo').append('<option value="">Select PFC No</option>');

  var params =
          {
            'option': ddlOptions,
            'status': ddlStatus,
            'startdate': ddlStartdate
          };

  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "education/get_education_pfc_nos",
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
                    $('#ddlPFCNo').append('<option value="' + value.pfc_no + '">' + value.pfc_no + '</option>');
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
  var ddlStartdate = $('#ddlStartdate').val();
  var pfc_no = $('#ddlPFCNo').val();

  var buttons;
  var params =
          {
            'option': ddlOptions,
            'status': ddlStatus,
            'startdate': ddlStartdate,
            'pfc_no': pfc_no
          };
  console.log("params" + params);
  var groupColumn = 1;
  table = $('#dt_education').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "education/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Education requests available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "applicant_name"},
              {"data": "cdate1",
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
              {"data": "applied_amt",
                render: function (data, type, row) {                
                  return row.applied_amt + ' ' + '(' + row.total_requests + ')';
                }
              },
              {"data": "approved_amt"},
              {"data": "approval_date",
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
              {"data": "paid_amt"},
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<i class="fa fa-list i_link" id="view" title="View Details"></i> ';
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
                      .column(4)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw1 = api
                      .column(5)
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

              // Total over this page
              pageTotalCW = api
                      .column(4, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW1 = api
                      .column(5, {page: 'current'})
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

              // Update footer
              $(api.column(4).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(5).footer()).html(
                      pageTotalCW1.toFixed(2) + ' (' + totalcw1.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(7).footer()).html(
                      pageTotalCW2.toFixed(2) + ' (' + totalcw2.toFixed(2) + ' total)'
                      );
            }
          });
}

$('#education_payment_report').click(function () 
{
  event.preventDefault();

  var start_date = $('#txtStartDate').val();
  var end_date = $('#txtEndDate').val();
  var expense_type = $('#ddlExpenseType').val();

  window.location = SITE_URL + "education/export_payment_report?start_date=" + start_date + "&end_date=" + end_date + "&expense_type=" + expense_type;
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
              url: SITE_URL + "education/payement_lists",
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
              url: SITE_URL + "education/payement_report_lists",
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
              {"data": "category"},
              {"data": "sub_category"},
              {"data": "paid_amount"},
              {"data": "applied_amount"},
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
                      .column(6)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw1 = api
                      .column(7)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over all pages
              totalcw2 = api
                      .column(8)
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW = api
                      .column(6, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW1 = api
                      .column(7, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Total over this page
              pageTotalCW2 = api
                      .column(8, {page: 'current'})
                      .data()
                      .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                      }, 0);

              // Update footer
              $(api.column(6).footer()).html(
                      pageTotalCW.toFixed(2) + ' (' + totalcw.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(7).footer()).html(
                      pageTotalCW1.toFixed(2) + ' (' + totalcw1.toFixed(2) + ' total)'
                      );

              // Update footer
              $(api.column(8).footer()).html(
                      pageTotalCW2.toFixed(2) + ' (' + totalcw2.toFixed(2) + ' total)'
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

$(document).on("click", "#view", function ()
{
  var table = $('#dt_education').DataTable();
  var data = table.row($(this).parents('tr')).data();
  window.location = SITE_URL + "education/education_view_list/" + data['pfc_no'] + "/" + data['id'];
});

//delete_check
function delete_check(id)
{
  /*
   var table = $('#dt_education').DataTable();
   var data = table.row($(this).parents('tr')).data();
   window.location = SITE_URL + "education/education_view_list/" + data['pfc_no'] + "/" + data['id'];
   */

  if (confirm('Are you sure you wish to delete the check?'))
  {

    var params =
            {
              'id': $('#txt_id').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "education/delete_bank_check",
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
}
$(document).on("click", "#bank", function ()
{
  //var table = $('#tbody_id');
  // var data = table.row($(this).parents('tr')).data();
  //var id = data['id'];
  var id = $(this).attr("data-id");
  var params =
          {
            'id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "education/get_bank_details",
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
                $('#txtBankName').val(res.bank);
                $('#txtBranchName').val(res.branch_name);
                $('#txtAccountName').val(res.account_name);
                $('#txtAccountNo').val(res.account_no);
                $('#txtIfsc').val(res.ifsc_code);
                $('#txtpfc_noBank').val(res.pfc_no);
                if (res.file_name != '') {
                  $('#check').prop("href", SITE_URL + "uploads/education_checks/" + res.file_name);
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

$(document).on("click", "#documents", function ()
{
  //var table = $('#tbody_id');
  // var data = table.row($(this).parents('tr')).data();
  //var id = data['id'];
  var id = $(this).attr("data-id");
  var params =
          {
            'request_id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "education/get_documents",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var res = response.details;

                $('#txtName').val('');
                $('#uploadFile').val('');
                $('#uploaded_docs').empty();

                var description = '<div class="col-md-3">Description</div>';
                var file_name = '<div class="col-md-3"> Image Link </div>';

                $("#uploaded_docs").append('<div class="row form-group">' + description + file_name + '</div>');
                $.each(res, function (index, value) {
                  var description = '<div class="col-md-3">' + value.description + '</div>';
                  var file_name = '<div class="col-md-3"> <a target="_blank" href="' + SITE_URL + 'uploads/education_checks/' + value.file_name + '">View Image </a></div>';
                  var delete_file = '<div class="col-md-3"><span class="btn default btn-xs bg-red" id="delete_file" onclick="delete_file(' + value.id + ');" data=' + value.id + ' ><i class="fa fa - trash i_link" title="Delete"></i>Delete</span></div>';
//<a target="_blank" href="<?php echo SITE_URL; ?>apis/<?php echo $rowFiles->file_name; ?>"><i class="fa fa-credit-card i_link" style="cursor: pointer;" title="Document"></i></a>
                  $("#uploaded_docs").append('<div class="row form-group">' + description + file_name + delete_file + '</div>');
                });

                $("#txt_id").val(id);

                console.log(response);

                /*
                 $('#txt_ids').val(res.id);
                 $('#txt_id').val(res.id);
                 $('#txtBankName').val(res.bank);
                 $('#txtBranchName').val(res.branch_name);
                 $('#txtAccountName').val(res.account_name);
                 $('#txtAccountNo').val(res.account_no);
                 $('#txtIfsc').val(res.ifsc_code);
                 $('#txtpfc_noBank').val(res.pfc_no);
                 if (res.file_name != '') {
                 $('#check').prop("href", SITE_URL + "apis/" + res.file_name);
                 } else {
                 $('#check').html('No Image');
                 }
                 */
                $('#document_details').modal({backdrop: 'static', keyboard: false});
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});
function delete_file(id)
{
  if (confirm('Are you sure you wish to delete the user document?'))
  {

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "education/delete_file",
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
}
$(document).on("click", "#approve", function ()
{
  event.preventDefault();
  //var table = $('#dt_education').DataTable();
  //var data = table.row($(this).parents('tr')).data();

  var dataid = $(this).attr("data-id");
  var datastatus = $(this).attr("data-name");
  var dataamount = $(this).attr("data-value");
  var datapfc = $(this).attr("data-pfc");
  var dataremarks = $(this).attr("data-remarks");
  $("#ddlStatus").val(datastatus);
  $("#txt_id").val(dataid);
  $('#txtAmount').show();
  $("#txtAmount").val(dataamount);
  $("#txtPfc").val(datapfc);
  $("#txtRemarks").val(dataremarks);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});

$(document).on("click", "#paid_status", function ()
{
  event.preventDefault();
  //var table = $('#dt_education').DataTable();
  var request_id = $(this).attr("data-id"); //table.row($(this).parents('tr')).data();
  var txtAmountToPay = $(this).attr("data-value"); //table.row($(this).parents('tr')).data();
  var datapfc_no = $(this).attr("data-name"); //table.row($(this).parents('tr')).data();
  var pending_amt = $(this).attr("data-mainamt"); //table.row($(this).parents('tr')).data();
  $("#request_id").val(request_id);
  $("#paidpfc_no").val(datapfc_no);
  $("#txtAmountToPay").show();
  $("#txtAmountToPay").val(txtAmountToPay);
  $("#pending_amt").val(pending_amt);
  $('#add_new_payment').modal({backdrop: 'static', keyboard: false});

});


$('#education_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var ddlStartdate = $('#ddlStartdate').val();
  window.location = SITE_URL + "education/report?options=" + ddlOptions + "&status=" + ddlStatus + "&startdate=" + ddlStartdate;
});
//
//

$('#bank_education_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var ddlStartdate = $('#ddlStartdate').val();

  window.location = SITE_URL + "bank_export/education?options=" + ddlOptions + "&status=" + ddlStatus + "&startdate=" + ddlStartdate;
});
$(document).on("click", "#disapprove", function ()
{
  event.preventDefault();
  var table = $('#dt_education').DataTable();
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  $("#ddlStatus").val(2);
  $('#txtAmount').hide();
  $("#txt_id").val(data['id']);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});

$('#frm_education').on('submit', function (event)
{
  event.preventDefault();
  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();
  var txtAmount = $('#txtAmount').val();
  var txtPfc = $('#txtPfc').val();
  var txt_id = $("#txt_id").val();
  var idsValue = $("#idsValue").val();

  var formData = new FormData(this);
  formData.append("ddlStatus1", ddlStatus);
  formData.append("txtRemarks", txtRemarks);
  formData.append("txtAmount", txtAmount);
  formData.append("id", txt_id);

  if ((txtAmount > 0 && ddlStatus == 1) || (ddlStatus == 2) || (txtAmount > 0 && ddlStatus == 3))
  {

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "education/change_status",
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
                  window.location = SITE_URL + "education/education_view_list/" + txtPfc + "/" + txt_id;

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
});

$('#frm_payment').on('submit', function (event)
{
  event.preventDefault();


  var datepicker = $("#datepicker").val();

  var request_id = $("#request_id").val();
  var pending_amt = $("#pending_amt").val();
  var is_edit = $("#is_edit").val();
  var payment_id = $("#payment_id").val();

  var idsValue = $("#idsValue").val();
  var formData = new FormData(this);
  formData.append("datepicker", datepicker);
  formData.append("payment_id", payment_id);
  formData.append("is_edit", is_edit);
  formData.append("request_id", request_id);
  console.log(is_edit);

  if (datepicker == '')
  {
    alert("Please select date.");
    return;
  }

  if (is_edit != 1)
  {
    console.log("inside if");
    var txtAmountToPay = $('#txtAmountToPay').val();
    var txtRemarks = $("#txtRemarks").val();
    formData.append("txtAmountToPay", txtAmountToPay);
    formData.append("txtRemarks", txtRemarks);

    if (parseInt(pending_amt) < parseInt(txtAmountToPay)) {
      alert("You can not paid amount greater than " + pending_amt);
      return false;
    }

    if (txtAmountToPay > 0)
    {

      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "education/paid_amount_add",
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
              url: SITE_URL + "education/paid_amount_add",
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
$('#frm_document_details').on('submit', function (event)
{
  event.preventDefault();
  var txt_id = $('#txt_id').val();
  var txtName = $('#txtName').val();
  var txtpfc_noBank = $('#txtpfc_noBank').val();

  var filename = $('#uploadFile')[0].files[0]['name'];
  if (!filename.endsWith('.png') && !filename.endsWith('.jpg') && !filename.endsWith('.jpeg'))
  {
    alert('File type not supported.');
    return;
  }

  var formData = new FormData(this);
  formData.append("txtName", txtName);
  formData.append("request_id", txt_id);

  var files = $('#uploadFile')[0].files[0];
  formData.append('uploadFile', files);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "education/add_document",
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
                //window.location = SITE_URL + "education/education_view_list/" + txtpfc_noBank + "/" + txt_ids;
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

$('#frm_bank_details').on('submit', function (event)
{
  event.preventDefault();
  var txt_id = $('#txt_id').val();
  var txtBankName = $('#txtBankName').val();
  var txtBranchName = $('#txtBranchName').val();
  var txtAccountName = $('#txtAccountName').val();
  var txtAccountNo = $('#txtAccountNo').val();
  var txtIfsc = $('#txtIfsc').val();
  var txtpfc_noBank = $('#txtpfc_noBank').val();
  var idsValue = $("#idsValue").val();
  var txt_ids = $("#txt_ids").val();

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
            url: SITE_URL + "education/update_bank_details",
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
                window.location = SITE_URL + "education/education_view_list/" + txtpfc_noBank + "/" + txt_ids;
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

$('#education_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  var ddlStartdate = $('#ddlStartdate').val();
  window.location = SITE_URL + "education/report?options=" + ddlOptions + "&status=" + ddlStatus + "&startdate=" + ddlStartdate;
});
