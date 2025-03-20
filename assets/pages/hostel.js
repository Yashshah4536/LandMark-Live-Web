function get_report()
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
  table = $('#dt_hostel').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "hostel/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No hostel requests available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "applicant_name"},
              {"data": "occupation"},
              {"data": "mobile_no"},
              {"data": "office_name"},
              {"data": "reference"},
              {"data": "status"},
              {"data": "cdate"},
              {"data": "action",
                render: function (data, type, row) {
                  var btn_edit = btn_view = btn_delete = '';
                  //       btn_disapprove = '<span class="btn default btn-xs bg-red" id="disapprove" ><i class="fa fa-edit i_link" title="Edit"></i>Disapprove</span>';
                  btn_approve = '<span class="btn default btn-xs bg-green" id="approve" ><i class="fa fa-edit i_link" title="Edit"></i>Change Status</span>';
                  buttons = btn_approve;
                  return buttons;
                }
              }
            ]
          });
}
$(document).on("click", "#bank", function ()
{
  var table = $('#dt_education').DataTable();
  var data = table.row($(this).parents('tr')).data();
  var id = data['id'];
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
                $('#txt_id').val(id);
                $('#txtBankName').val(res.bank);
                $('#txtBranchName').val(res.branch_name);
                $('#txtAccountName').val(res.account_name);
                $('#txtAccountNo').val(res.account_no);
                $('#txtIfsc').val(res.ifsc_code);
                $('#check').prop("href", SITE_URL +  res.file_name);

                $('#bank_details').modal({backdrop: 'static', keyboard: false});
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});
$(document).on("click", "#approve", function ()
{
  event.preventDefault();
  var table = $('#dt_hostel').DataTable();
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  $("#ddlStatus").val(1);
  $("#txt_id").val(data['id']);
  $('#txtAmount').show();
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});
$('#education_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  window.location = SITE_URL + "hostel/report?options=" + ddlOptions + "&status=" + ddlStatus;
});
//
//

$('#bank_education_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  window.location = SITE_URL + "hostel/bank_report?options=" + ddlOptions + "&status=" + ddlStatus;
});
$(document).on("click", "#disapprove", function ()
{
  event.preventDefault();
  var table = $('#frm_hostel').DataTable();
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  $("#ddlStatus").val(2);
  $('#txtAmount').hide();
  $("#txt_id").val(data['id']);
  $('#add_new').modal({backdrop: 'static', keyboard: false});
});

$('#frm_hostel').on('submit', function (event)
{
  event.preventDefault();
  var ddlStatus = $('#ddlStatus').val();
  var txtRemarks = $('#txtRemarks').val();
  var txt_id = $("txt_id").val();

  var formData = new FormData(this);
  formData.append("ddlStatus1", ddlStatus);
  formData.append("txtRemarks", txtRemarks);
  formData.append("id", txt_id);


  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "hostel/change_status",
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
                window.location = SITE_URL + "hostel/";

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

$('#hostel_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  window.location = SITE_URL + "hostel/hostel_report?options=" + ddlOptions + "&status=" + ddlStatus;
});
