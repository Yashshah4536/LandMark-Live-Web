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
            ajax: {
              type: 'POST',
              url: SITE_URL + "sahyog/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Sahoyg requests available currently!"
            },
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
                  buttons = '<i class="fa fa-users i_link" style="cursor: pointer;" id="family" title="Family Details"></i>';
                  return buttons;
                }
              },
              {"data": "bank",
                render: function (data, type, row) {
                  buttons = '<i class="fa fa-credit-card i_link" style="cursor: pointer;" id="bank" title="Family Details"></i>';
                  return buttons;
                }
              },
              {"data": "address", visible: false},
              {"data": "vendor", visible: false,
                render: function (data, type, row)
                {
                  buttons = "";

                  if (row.vid != 0)
                  {
                    buttons = row.vname;
                  }
                  buttons = buttons + '  <i class="fa fa-shopping-cart i_link" style="cursor: pointer;" id="vendor" title="Vendor Details"></i>';
                  return buttons;
                }
              },
              {"data": "city"},
              {"data": "cdate"},
              {"data": "created_date", visible: false}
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
                var total_pfc = response.total_pfc;
                var vs_cnt = response.vs;
                var vp_cnt = response.vp;
                var tb_cnt = response.tb;
                $('#total_pfc').html(total_pfc);
                $("#vs_cnt").html(vs_cnt);
                $("#vp_cnt").html(vp_cnt);
                $("#tb_cnt").html(tb_cnt);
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
  $("#activity_details").empty();
  console.log("pfc_no" + $("#pfc_no").val());
  var params =
          {
            'pfc_no': $("#pfc_no").val()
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
                var res = response.data;
                $("#pfc_no").val(pfc_no);
                $.each(res, function (index, value) {
                  var member_name = '<div class="col-md-3">' + value.member_name + '</div>';
                  var category_name = '<div class="col-md-3">' + value.cname + '</div>';
                  var status = '<div class="col-md-1">' + value.status + '</div>';
                  var created = '<div class="col-md-2">' + value.created_by + ' on <br />' + value.created_date + '</div>';
                  var updated = '<div class="col-md-2">' + value.updated_by + ' on <br />' + value.updated_date + '</div>';
                  $("#activity_details").append('<div class="row form-group">' + member_name + category_name + status + created + updated + '</div>');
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
//href="<?php echo SITE_URL ?>sahyog/export_summary"
$('#summary_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  window.location = SITE_URL + "sahyog/export_summary?options=" + ddlOptions + "&status=" + ddlStatus;

});
$(document).on("click", "#close_activity", function ()
{
  $("#member_activity_details").hide();
  $("#member_family_details").show();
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
$(document).on("click", "#family", function ()
{
  $("#member_activity_details").hide();
  $("#member_family_details").show();
  $("#member_details").empty();
  var data = table.row($(this).parents('tr')).data();
  var pfc_no = data['pfc_no'];
  $("#pfc_no").val(pfc_no);
  var params =
          {
            'pfc_no': pfc_no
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
                console.log(response);
                var res = response.data;
                console.log(response.vid);
                $("#pfc_no").val(pfc_no);
                $.each(res, function (index, value) {
                  var member_name = '<div class="col-md-4"><label for="txtName">' + value.member_name + '</label><span id="txtAddress"></span></div>';
                  var vs_status = tb_status = vp_status = remarks = '';
                  var chk_vs_status = chk_tb_status = chk_vp_status = '';
                  var ro_vs_status = ro_tb_status = ro_vp_status = '';
                  var msg_vs_status = msg_tb_status = msg_vp_status = '';
                  var custom_css = '';
                  if (value.vs_status == null)
                  {
                    msg_vs_status = 'Not requested for this category';
                    custom_css = "alert-warning";
                  }
                  if (value.vs_status == 0)
                  {
                    chk_vs_status = "checked";
                    msg_vs_status = "Requested for this category, Uncheck to DISAPPROVE, Default it will get APPROVED ";
                    custom_css = "alert-warning";
                  }
                  if (value.vs_status == 1)
                  {
                    chk_vs_status = "checked";
                    msg_vs_status = "This request is already APPROVED, Uncheck to close the request";
                    custom_css = "alert-success";
                  }
                  if (value.vs_status == 2)
                  {
                    msg_vs_status = "This request is already DISAPPROVED, Check to close the request";
                    custom_css = "alert-danger";
                  }
                  if (value.vs_status == 4)
                  {
                    ro_vs_status = 'disabled';
                    msg_vs_status = "This request is already CLOSED, Ask user to resend the request";
                    custom_css = "alert-info";
                  }
                  vs_status = '<div class="col-md-1"><input type="hidden" name="hid_vs_status[' + value.id + ']" id="hid_vs_status_"' + value.id + ' value=' + value.vs_status + '> \n\
                                      <label class="container"><input type="checkbox" value=' + value.id + ' id=vs_status_' + value.id + ' name="vs_status[' + value.id + ']" ' + chk_vs_status + ro_vs_status + ' /><span class="checkmark ' + custom_css + '" id="txtAddress"  data-toggle="tooltip" title="' + msg_vs_status + '" ></span></label> </div>';
                  if (value.tb_status == null)
                  {
                    msg_tb_status = 'Not requested for this category';
                    custom_css = "alert-warning";
                  }
                  if (value.tb_status == 0)
                  {
                    chk_tb_status = "checked";
                    msg_tb_status = "Requested for this category, Uncheck to DISAPPROVE, Default it will get APPROVED ";
                    custom_css = "alert-warning";
                  }
                  if (value.tb_status == 1)
                  {
                    chk_tb_status = "checked";
                    msg_tb_status = "This request is already APPROVED, Uncheck to close the request";
                    custom_css = "alert-success";
                  }
                  if (value.tb_status == 2)
                  {
                    msg_tb_status = "This request is already DISAPPROVED, Check to close the request";
                    custom_css = "alert-danger";
                  }
                  if (value.tb_status == 4)
                  {
                    ro_tb_status = 'disabled';
                    msg_tb_status = "This request is already CLOSED, Ask user to resend the request";
                    custom_css = "alert-info";
                  }
                  tb_status = '<div class="col-md-1"> <input type="hidden" name="hid_tb_status[' + value.id + ']" id="hid_tb_status_"' + value.id + ' value=' + value.tb_status + '> \n\
                                                 <label class="container"> <input type="checkbox"  value=' + value.id + ' id=tb_status_' + value.id + ' name="tb_status[' + value.id + ']" ' + chk_tb_status + ro_tb_status + ' /><span class="checkmark ' + custom_css + '" id="txtAddress"  data-toggle="tooltip" title="' + msg_tb_status + '" ></span></label> </div>';
                  if (value.vp_status == null)
                  {
                    ro_vp_status = 'disabled';
                    msg_vp_status = 'Not requested for this category';
                    custom_css = "alert-warning";
                  }
                  if (value.vp_status == 0)
                  {
                    chk_vp_status = "checked";
                    msg_vp_status = "Requested for this category, Uncheck to DISAPPROVE, Default it will get APPROVED ";
                    custom_css = "alert-warning";
                  }
                  if (value.vp_status == 1)
                  {
                    chk_vp_status = "checked";
                    msg_vp_status = "This request is already APPROVED, Uncheck to close the request";
                    custom_css = "alert-success";
                  }
                  if (value.vp_status == 2)
                  {
                    msg_vp_status = "This request is already DISAPPROVED, Check to close the request";
                    custom_css = "alert-danger";
                  }
                  if (value.vp_status == 4)
                  {
                    ro_vp_status = 'disabled';
                    msg_vp_status = "This request is already CLOSED, Ask user to resend the request";
                    custom_css = "alert-info";
                  }
                  vp_status = '<div class="col-md-1"> <input type="hidden" name="hid_vp_status[' + value.id + ']" id="hid_vp_status_"' + value.id + ' value=' + value.vp_status + '>\n\
                                            <label class="container"> <input type="checkbox"  value=' + value.id + ' id=vp_status_' + value.id + ' name="vp_status[' + value.id + ']" ' + chk_vp_status + ro_vp_status + ' /><span class="checkmark ' + custom_css + '" id="txtAddress"  data-toggle="tooltip" title="' + msg_vp_status + '" ></span></label> </div>';
                  remarks = '<div class="col-md-5"> <input type="text" name="txt_remarks[' + value.id + ']" value="' + value.remarks + '" /><span id="txtAddress"></span> </div>';
                  $("#member_details").append('<div class="row form-group">' + member_name + vs_status + tb_status + vp_status + remarks + '</div>');
                });

                console.log(response.vid.vendor_id);
                //   $("#ddlName").select2("val", parseInt(response.vid.vendor_id));
                $('select[name^="ddlName"] option:selected').attr("selected", null);
                $('select[name^="ddlName"] option[value=' + response.vid.vendor_id + ']').attr("selected", "selected");
                //$("#ddlName").val(parseInt(response.vid.vendor_id));
                $('#family_details').modal({backdrop: 'static', keyboard: false});
              } catch (e)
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
  var data = table.row($(this).parents('tr')).data();
  var pfc_no = data['pfc_no'];
  var params =
          {
            'pfc_no': pfc_no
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
                var res = response.data;
                $('#txt_id').val(pfc_no);
                $("#ddlName").select2("val", res.vid);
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
});
$('#frm_family_details').on('submit', function (event)
{
  var pfc_no = $('#pfc_no').val();
  var frm_family = $("#frm_family_details").serialize();
  var formData = new FormData(this);
  formData.append("frm_family", frm_family);
  formData.append("pfc_no", pfc_no);
  event.preventDefault();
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
          //      window.location = SITE_URL + "sahyog/";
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
  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();
  var ddlName = $("#ddlName").val();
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
  formData.append("vid", ddlName);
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
  formData.append("id", txt_id);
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
