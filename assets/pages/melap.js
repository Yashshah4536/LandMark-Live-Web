function get_melap_pending_tasks()
{
  var params =
          {
          };

  var table = $('#dt_pending_tasks').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "melap/lists_pending_tasks",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id"},
              {"data": "SN"},
              {"data": "entry_type",
                render: function (data, type, row) {
                  if (row.entry_type == 'New')
                    return '<a class = "btn default btn-xs bg-green">New</a>';
                  else if (row.entry_type == 'Modification')
                    return '<a class = "btn default btn-xs bg-red">Modification</a>';
                }
              },
              {"data": "Sex"},
              {"data": "Candidate_Name"},
              {"data": "Father_Name"},
              {"data": "Family_Surname"},
              {"data": "Mother_Name"},
              {"data": "cdate", 
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.odate + '</span>' + row.cdate;
                }
              },
              {"data": "action",
                render: function (data, type, row) {
                  return '<a class = "btn default btn-xs bg-purple" id="edit_melap" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>';
                }
              }
            ]
          });
}

function get_melap_approved_tasks()
{
  var params =
          {
            'active': $('#ddlActive').val()
          };

  var table = $('#dt_approved_tasks').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "melap/lists_approved_tasks",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            columnDefs: [
                {
                    searchable: false,
                    orderable: false,
                    targets: 0
                }
            ],
            order: [[9, "desc"]],
            columns: [

              {"data": "SN"},
              {"data": "SN"},
              {"data": "Sex"},
              {"data": "Candidate_Name"},
              {"data": "Father_Name"},
              {"data": "Family_Surname"},
              {"data": "Mother_Name"},
              {"data": "dob"},
              {"data": "Stay_City"},
              {"data": "active"},
              {"data": "udate", 
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.odate + '</span>' + row.udate;
                }
              },
              {"data": "active",
                render: function (data, type, row) {
                  if (row.Is_Active == 1)
                    return '<span class="btn btn-xs bg-green" data-sn="' + row.SN + '">Active</span>';
                  else
                    return '<span class="btn btn-xs bg-red" data-sn="' + row.SN + '">Deactive</span>';
                }
              },
              {"data": "action",
                render: function (data, type, row) {
                  var buttons = '<a class = "btn default btn-xs bg-purple" id="edit_melap" href="' + SITE_URL + "melap/edit_approved/" + row.SN + '" ><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>';
                  buttons += '<a class = "btn default btn-xs bg-green" id="view_melap" href="' + SITE_URL + "melap/view_details/" + row.SN + '" ><i class="fa fa-eye i_link" title="View"></i> View</a>'; 
                  return buttons;
                }
              }
            ]
          });

  table
    .on('order.dt search.dt', function () {
        let i = 1;
 
        table
            .cells(null, 0, { search: 'applied', order: 'applied' })
            .every(function (cell) {
                this.data(i++);
            });
    })
    .draw();
}

$(document).on("click", "#active_melap", function ()
{
  var SN = $(this).attr("data-sn");
  if (confirm("Are you sure you want to deactivate this member?"))
  {
    var params =
            {
              'SN': SN,
              'Is_Active': 0
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "melap/change_active",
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
                      get_melap_approved_tasks();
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

$(document).on("click", "#deactive_melap", function ()
{
  var SN = $(this).attr("data-sn");
  if (confirm("Are you sure you want to activate this member?"))
  {
    var params =
            {
              'SN': SN,
              'Is_Active': 1
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "melap/change_active",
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
                      get_melap_approved_tasks();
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

function get_melap_rejected_tasks()
{
  var params =
          {
          };

  var table = $('#dt_rejected_tasks').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "melap/lists_rejected_tasks",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[8, "desc"]],
            columns: [

              {"data": "id"},
              {"data": "SN"},
              {"data": "entry_type",
                render: function (data, type, row) {
                  if (row.entry_type == 'New')
                    return '<a class = "btn default btn-xs bg-green">New</a>';
                  else if (row.entry_type == 'Modification')
                    return '<a class = "btn default btn-xs bg-red">Modification</a>';
                }
              },
              {"data": "Sex"},
              {"data": "Candidate_Name"},
              {"data": "Father_Name"},
              {"data": "Family_Surname"},
              {"data": "Mother_Name"},
              {"data": "cdate", 
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.odate + '</span>' + row.cdate;
                }
              },
              {"data": "action",
                render: function (data, type, row) {
                  return '<a class = "btn default btn-xs bg-purple" id="edit_melap" data-id="' + row.id + '"><i class="fa fa-edit i_link" title="Edit"></i> Edit</a>';
                }
              }
            ]
          });
}

$('#frm_melap_modification_approved').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to update the details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "melap/manage_update",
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
                  window.location = SITE_URL + "melap/approved_tasks";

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

$(document).on("click", "#edit_melap", function ()
{
  var id = $(this).attr("data-id");
  window.location = SITE_URL + "melap/edit/" + id;
});

$('#frm_melap_modification').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to approve the task?'))
  {    
    var method = "approve_modification_task";
    if ($('#txtSN').val() == 0)
      method = "approve_new_task";

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "melap/" + method,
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
                  window.location = SITE_URL + "melap";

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

function reject_task(SN)
{
  var method = "reject_modification_task";
  if (SN == 0)
    method = "reject_new_task";

  if (confirm('Are you sure you want to reject the task?'))
  {    
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("txtId", $('#txtId').val());
    formData.append("txtSN", $('#txtSN').val());

    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "melap/" + method,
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
                  window.location = SITE_URL + "melap";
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
