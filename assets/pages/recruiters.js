function get_report()
{
  var buttons;
  /*
   var params =
   {
   'option': ddlOptions,
   'status': ddlStatus,
   };
   */
  //console.log("params" + params);

  var params =
          {
            'cname': $("#ddlCities").val(),
            'sector_id': $("#ddlSector").val(),
          };

  table = $('#dt_recruiters').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "recruiter/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Recruiters' Profile available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "company_name"},
              {"data": "employer_name"},
              {"data": "landline_no"},
              {"data": "sector_name"},
              {"data": "cdate"},
              {"data": "action",
                render: function (data, type, row) {
                  var btn_edit = btn_view = btn_delete = btn_approve = '';
                  btn_view = '<span class="btn default btn-xs bg-primary" id="view" ><i class="fa fa-eye i_link" title="View"></i>View</span>';
                  btn_edit = '<span class="btn default btn-xs bg-purple" id="edit" ><i class="fa fa-edit i_link" title="Edit"></i>Edit</span>';
                  btn_delete = '<span class="btn default btn-xs bg-red" id="delete" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>';
                  console.log(row.is_approved);
                  if (row.is_approved == 0)
                  {
                    btn_approve = '<span class="btn default btn-xs bg-green" id="approve" ><i class="fa fa-check i_link" title="Approve"></i>Approve</span>';
                  }
                  buttons = btn_view + "   " + btn_edit + "  " + btn_delete + "  " + btn_approve;
                  return buttons;
                }
              }
            ]
          });
}

/* Start - Edit Staff */
$(document).on("click", "#edit", function ()
{
  var table = $('#dt_recruiters').DataTable();
  var data = table.row($(this).parents('tr')).data();
  window.location = SITE_URL + "recruiter/edit/" + data['id'];
});

$(document).on("click", "#view", function ()
{
  var table = $('#dt_recruiters').DataTable();
  var data = table.row($(this).parents('tr')).data();
  window.location = SITE_URL + "recruiter/view/" + data['id'];
});

/* Start - Delete Staff */
$(document).on("click", "#delete", function ()
{
  var table = $('#dt_recruiters').DataTable();
  if (confirm('Are you sure you want to delete this recruiter profile?'))
  {
    var data = table.row($(this).parents('tr')).data();
    var params =
            {
              'id': data['id']
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "recruiter/delete",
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
                    window.location = SITE_URL + "recruiter";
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

$(document).on("click", "#approve", function ()
{
  var table = $('#dt_recruiters').DataTable();
  if (confirm('Are you sure you want to approve this recruiter profile?'))
  {
    var table = $('#dt_recruiters').DataTable();
    var data = table.row($(this).parents('tr')).data();
    var params =
            {
              'id': data['id']
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "recruiter/change_status",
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
                    window.location = SITE_URL + "recruiter";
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


$(".toggle-password").click(function () {
  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $($(this).attr("toggle"));
  console.log(input.attr("type"));
  if (input.attr("type") == "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }
});


function dt_registerd_recruiters()
{

  var params =
          {
            'cname': $("#ddlCities").val(),
          };

  table = $('#dt_registerd_recruiters').DataTable(
          {
            ajax: {
              type: 'POST',
              url: SITE_URL + "recruiter/register_lists",
              data: params,
            },

            data: params,
            order: [[8, "desc"]],
            "scrollX": true,
            "bDestroy": true,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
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
                  return 'LL_Registered_Recruiters_' + today;
                }
              }
            ],
            columns: [
              {"data": "id", visible: false},
              {"data": "mobile"},
              {"data": "email"},
              {"data": "city"},
              {"data": "native"},
              {"data": "gender"},
              {"data": "age"},
              {"data": "device_type"},
              {"data": "last_login"},
              {"data": "action",
                render: function (data, type, row) {
                  console.log(row);
                  if (row.is_blocked == 0)
                  {
                    btn_edit = '<span class="btn bg-olive btn-xs" id="block" > <i class="fa fa-lock i_link " title="Block" style="font-size: 20px; cursor: pointer;"></i> Block </span>';
                  } else
                  {
                    btn_edit = '<span class="btn bg-orange btn-xs"  id="un_block" >  <i class="fa fa-unlock i_link "title="Un Block" style="font-size: 20px; cursor: pointer;"></i> Unblock</span>';
                  }

                  buttons = btn_edit;
                  return buttons;
                }
              }
            ]
          });
}

$(document).on("click", "#block", function ()
{
  var table = $('#dt_registerd_recruiters').DataTable();
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  console.log("clicked" + data['id']);

  var params =
          {
            'id': data['id'],
            'is_blocked': 1
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "recruiter/block_unblock",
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
                  window.location = SITE_URL + "recruiter/register";

                } else {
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


$(document).on("click", "#un_block", function ()
{
  var table = $('#dt_registerd_recruiters').DataTable();
  var data = table.row($(this).parents('tr')).data();
  console.log(data);
  console.log("clicked" + data['id']);

  var params =
          {
            'id': data['id'],
            'is_blocked': 0
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "recruiter/block_unblock",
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
                  window.location = SITE_URL + "recruiter/register";

                } else {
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