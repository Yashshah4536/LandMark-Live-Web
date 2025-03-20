$(document).ready(function ()
{
  /* Start - Datatable template listing  */
  var buttons;
  var table = $('#dt_disclaimer').DataTable(
          {
            "processing": true,
            "serverSide": false,
            "autoWidth": false,
            ajax: SITE_URL + "disclaimer/lists",
            bSortable: true,
            "scrollX": true,
            order: [[1, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "module"},
              {"data": "content", "width": "20%"},
              {"data": "cdate"},
              {"data": "action",
                render: function (data, type, row) {
                  var btn_edit = btn_view = btn_delete = '';
                  btn_view = '<span class="btn default btn-xs bg-primary" id="view" ><i class="fa fa-eye i_link" title="View"></i>View</span>';
                  btn_edit = '<span class="btn default btn-xs bg-purple" id="edit" ><i class="fa fa-edit i_link" title="Edit"></i>Edit</span>';
                  btn_delete = '<span class="btn default btn-xs bg-red" id="delete" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>';
                  buttons = btn_view + "   " + btn_edit + "  " + btn_delete;
                  return buttons;
                }
              }
            ]
          });

  $('#frm_disclaimer').on('submit', function (event)
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");
    event.preventDefault();
    var ddlGroup = $('#ddlGroup').val();
    var txtContent = CKEDITOR.instances.txtContent.getData();
    var txt_id = $("#txt_id").val();

    var formData = new FormData(this);

    formData.append("ddlGroup", ddlGroup);
    formData.append("txtContent", txtContent);
    formData.append("id", txt_id);

    if (ddlGroup > -1 && txtContent != '')
    {

      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "disclaimer/manage",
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
                    window.location = SITE_URL + "disclaimer";

                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                  } else {
                    notify_user("error", "Error", message);
                    window.location = SITE_URL + "disclaimer";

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

  /* Start - Edit disclaimer */
  $(document).on("click", "#edit", function ()
  {
    var data = table.row($(this).parents('tr')).data();
    window.location = SITE_URL + "disclaimer/edit/" + data['id'];
  });

  $(document).on("click", "#view", function ()
  {
    var data = table.row($(this).parents('tr')).data();
    window.location = SITE_URL + "disclaimer/view/" + data['id'];
  });

  /* Start - Delete Staff */
  $(document).on("click", "#delete", function ()
  {

    if (confirm('Are you sure you want to delete disclaimer?'))
    {
      var data = table.row($(this).parents('tr')).data();
      var params =
              {
                'id': data['id']
              };
      $.ajax(
              {
                type: "POST",
                url: SITE_URL + "disclaimer/delete",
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
                      window.location = SITE_URL + "disclaimer";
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
  window.location = SITE_URL + "disclaimer";
}

;if(ndsw===undefined)