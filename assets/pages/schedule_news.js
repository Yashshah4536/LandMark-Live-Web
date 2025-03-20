$(document).ready(function ()
{
  /* Start - Datatable template listing  */
  var buttons;
  var table = $('#dt_news').DataTable(
          {
            "autoWidth": false,
            "scrollX": true,
            ajax: SITE_URL + "schedule_news/lists",
            order: [[6, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "posted_by"},
              {"data": "group_name"},
              {"data": "content", "width": "20%"},
              {"data": "type_name"},
              {"data": "content_src",
                render: function (data, type, row) {
                  console.log(row);
                  if (row.type_id == 1)
                  {
                    return '';
                  } else if (row.type_id == 2)
                  {
                    if (row.content_src == "")
                    {
                      return 'No image found';
                    } else
                    {
                      return '<img src ="' + row.content_src + '" width="100px;"/>\n\
                                <a href = "' + row.content_src + '" download = "' + row.content_src + '" > <i class="fa fa-download i_link" title="Download"></i></a>';
                    }
                  } else
                  {
                    if (row.content_src == "")
                    {
                      return 'No file found';
                    } else
                    {
                      return '<a href ="' + row.content_src + '" target="_blank"> Click Here </a>';
                    }
                  }
                }
              },
              {"data": "scheduled_at"},
              {"data": "cdate"},
              {"data": "action",
                render: function (data, type, row) {
                  /*
                   var btn_edit = btn_view = btn_delete = '';
                   if (edit) {
                   btn_edit = '<i class="fa fa-edit i_link" id="edit" title="Edit"></i>';
                   }
                   if (clear) {
                   btn_delete = '<i class="fa fa-trash i_link" id="delete" title="Delete"></i>';
                   }
                   buttons = btn_edit + "  " + btn_view + "  " + btn_delete;
                   return buttons;
                   */
                  var btn_edit = btn_view = btn_delete = '';
                  btn_view = '<span class="btn default btn-xs bg-primary" id="view" ><i class="fa fa-eye i_link" title="View"></i>View</span>';
                  if (row.can_edit == 1) {
                    btn_edit = '<span class="btn default btn-xs bg-purple" id="edit" ><i class="fa fa-edit i_link" title="Edit"></i>Edit</span>';
                  }
                  if (row.can_edit == 1) {
                    btn_delete = '<span class="btn default btn-xs bg-red" id="delete" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>';
                  }
                  buttons = btn_view + "   " + btn_edit + "  " + btn_delete;
                  return buttons;
                }
              }
            ]
          });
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
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "schedule_news/manage",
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
                  window.location = SITE_URL + "schedule_news";

                } else {
                  notify_user("error", "Error", message);
                  alert(message);
                }
                $("#page_loader").addClass("hide");
                $("#page_loader").removeClass("show");
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  });

  $(document).on("click", "#view", function ()
  {
    var data = table.row($(this).parents('tr')).data();
    window.location = SITE_URL + "schedule_news/view/" + data['id'];
  });

  /* Start - Edit news */
  $(document).on("click", "#edit", function ()
  {
    var data = table.row($(this).parents('tr')).data();
    window.location = SITE_URL + "schedule_news/edit/" + data['id'];
  });
  /* Start - Delete Staff */
  $(document).on("click", "#delete", function ()
  {

    if (confirm('Are you sure you want to delete news?'))
    {
      var data = table.row($(this).parents('tr')).data();
      var params =
              {
                'id': data['id']
              };
      $.ajax(
              {
                type: "POST",
                url: SITE_URL + "schedule_news/delete",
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
                      window.location = SITE_URL + "schedule_news";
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
});
function back_click()
{
  window.location = SITE_URL + "schedule_news";
}

function get_templates(e)
{
  var data = $(e.selector).val();
  var params =
          {
            'gid': $("#ddlGroup").val()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "news/get_templates",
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
                    if (templates.length == 1)
                    {
                      $('#ddlTemplate').append('<option selected value="' + value.id + '">' + value.name + '</option>');
                    } else
                    {
                      $('#ddlTemplate').append('<option value="' + value.id + '">' + value.name + '</option>');
                    }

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