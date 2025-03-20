$(document).ready(function ()
{
  get_news_requests();
});

function get_news_requests()
{
  var ddlStatus = $('#ddlStatus').val();

  var params =
        {
          'status': ddlStatus
        };

  var buttons;
  var table = $('#dt_news_requests').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "news_requests/lists",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[1, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "group_name"},
              {"data": "content", "width": "20%"},
              {"data": "type_name"},
              {"data": "content_src",
                render: function (data, type, row) {
                  if (row.type_id == 1)
                  {
                    return '';
                  }
                  else if (row.type_id == 2)
                  {
                    if (row.content_src == "")
                    {
                      return 'No image found';
                    } else
                    {
                      return '<img src ="' + row.content_src + '" width="100px;"/>\n\
                      <a href="' + row.content_src + '" download="' + row.content_src + '"><i class="fa fa-download i_link" title="Download"></i></a>';
                    }
                  } 
                  else
                  {
                    if (row.content_src == "")
                    {
                      return 'No file found';
                    } else
                    {
                      return '<a href ="' + row.content_src + '" target="_blank"> Click Here </a>\n\
                      <a href="' + row.content_src + '" download="' + row.content_src + '" ><i class="fa fa-download i_link" title="Download"></i></a>';
                    }
                  }
                }
              },
              {"data": "status"},
              {"data": "cdate"},
              {"data": "action",
                render: function (data, type, row) {
                  var btn_edit = btn_view = btn_delete = btn_approve = btn_reject = '' ;

                  btn_view = '<span class="btn default btn-xs bg-primary" id="view" data-id="' + row.id + '" ><i class="fa fa-eye i_link" title="View"></i>View</span>';

                  if (row.actual_status == 0 && row.can_edit)
                  {
                    btn_edit = '<span class="btn default btn-xs bg-purple" id="edit" data-id="' + row.id + '" ><i class="fa fa-edit i_link" title="Edit"></i>Edit</span>';                  
                    btn_delete = '<span class="btn default btn-xs bg-red" id="delete" data-id="' + row.id + '" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>';

                    btn_approve = '<span class="btn default btn-xs bg-green" id="approve" data-id="' + row.id + '" ><i class="fa fa-edit i_link" title="Approve"></i>Approve</span>';                  
                    btn_reject = '<span class="btn default btn-xs bg-red" id="reject" data-id="' + row.id + '" ><i class="fa fa-edit i_link" title="Reject"></i>Reject</span>';
                  }
                  
                  buttons = btn_view + "   " + btn_edit + "  " + btn_approve + " " + btn_reject;

                  return buttons;
                }
              }
            ]
          });
}

$('#frm_news').on('submit', function (event)
{
  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");
  event.preventDefault();
  var ddlGroup = $('#ddlGroup').val();
  var ddlType = $('#ddlType').val();
  var ddlTemplate = $('#ddlTemplate').val();
  var txtContent = CKEDITOR.instances.txtContent.getData();
  var txt_id = $("#txt_id").val();

  var formData = new FormData(this);

  formData.append("ddlGroup", ddlGroup);
  formData.append("ddlType", ddlType);
  formData.append("ddlTemplate", ddlTemplate);
  formData.append("txtContent", txtContent);
  formData.append("id", txt_id);

  if (ddlGroup > -1 && ddlType > -1 && txtContent != '')
  {

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "news_requests/manage",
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

                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");

                  window.location = SITE_URL + "news_requests";

                } else {
                  notify_user("error", "Error", message);
                  window.location = SITE_URL + "news_requests";

                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  } else
  {
    alert("One or more required field is empty");
    $("#page_loader").addClass("hide");
    $("#page_loader").removeClass("show");
  }
});

/* Start - Edit news */
$(document).on("click", "#edit", function ()
{
  var id = $(this).attr('data-id');
  window.location = SITE_URL + "news_requests/edit/" + id;
});

$(document).on("click", "#view", function ()
{
  var id = $(this).attr('data-id');
  window.location = SITE_URL + "news_requests/view/" + id;
});

$(document).on("click", "#approve", function ()
{
  if (confirm('Are you sure you want to approve news request?'))
  {
    var id = $(this).attr('data-id');
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "news_requests/approve",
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

$(document).on("click", "#reject", function ()
{
  if (confirm('Are you sure you want to reject news request?'))
  {
    var id = $(this).attr('data-id');
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "news_requests/reject",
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

/* Start - Delete Staff */
$(document).on("click", "#delete", function ()
{

  if (confirm('Are you sure you want to delete news request?'))
  {
    var id = $(this).attr('data-id');
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "news_requests/delete",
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

function back_click()
{
  window.location = SITE_URL + "news_requests";
}

function show_fileupload(e)
{
  var data = $(e.selector).val();
  if (data != 1)
  {
    $("#div_fuUpload").show();
  } else
  {
    $("#div_fuUpload").hide();
  }
}

function get_templates(e)
{
  var data = $(e.selector).val();
  $('#ddlTemplate').find('option').not(':first').remove();
  var params =
          {
            'gid': $("#ddlGroup").val()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "news_requests/get_templates",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var templates = response.templates;
                if (status == true)
                {
                  $.each(templates, function (index, value) {
                    $('#ddlTemplate').append('<option value="' + value.id + '">' + value.name + '</option>');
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

function get_template_content()
{
  var params =
          {
            'tid': $("#ddlTemplate").val()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "news_requests/get_template_content",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var content = response.content;
                if (status == true)
                {
                  console.log(content);
                  CKEDITOR.instances["txtContent"].setData(content);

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
};
