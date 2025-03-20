function get_report()
{
  var buttons;
  /*
   var params =
   {
   'option': ddlOptions,
   };
   */
  //console.log("params" + params);
  var params =
          {
            'cname': $("#ddlCities").val(),
          };
  table = $('#dt_posted_jobs').DataTable(
          {
            "bDestroy": true,
            "pageLength": 200,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "posted_job/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Recruiters' Profile available currently!"
            },
            order: [[0, "desc"]],
            columns: [

              {"data": "job_id", visible: false},
              {"data": "company_name"},
              {"data": "employer_name"},
              {"data": "designation"},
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
  var data = table.row($(this).parents('tr')).data();
  window.location = SITE_URL + "posted_job/edit/" + data['job_id'];
});

$(document).on("click", "#view", function ()
{
  var data = table.row($(this).parents('tr')).data();
  window.location = SITE_URL + "posted_job/view/" + data['job_id'];
});

/* Start - Delete Staff */
$(document).on("click", "#delete", function ()
{

  if (confirm('Are you sure you want to delete this recruiter profile?'))
  {
    var data = table.row($(this).parents('tr')).data();
    var params =
            {
              'id': data['job_id']
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "posted_job/delete",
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
                    window.location = SITE_URL + "posted_job";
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

  if (confirm('Are you sure you want to approve this recruiter profile?'))
  {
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

$('#posted_jobs_report').click(function () {
  event.preventDefault();
  var ddlOptions = $('#ddlOptions').val();
  var ddlStatus = $('#ddlStatus').val();
  //window.location = SITE_URL + "posted_job/report?options=" + ddlOptions + "&status=" + ddlStatus;
  window.location = SITE_URL + "posted_job/report";
});