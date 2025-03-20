$(document).ready(function ()
{
  /* Start - Datatable template listing  */
  var buttons;
  var table = $('#dt_template').DataTable(
          {
            ajax: SITE_URL + "template/lists",
            order: [[2, "desc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "name"},
              {"data": "gname"},
              {"data": "content"},
              {"data": "cdate"},
              {"data": "action",
                render: function (data, type, row) {
                  var btn_edit = btn_view = btn_delete = '';

                  /*if (row.variables_count == 0)
                    btn_edit = '<i class="fa fa-edit i_link" id="edit" title="Edit"></i>';*/
                  btn_edit = '<i class="fa fa-edit i_link" id="edit" title="Edit"></i>';
                  btn_delete = '<i class="fa fa-trash i_link" id="delete" title="Delete"></i>';

                  buttons = btn_edit + "  " + btn_view + "  " + btn_delete;
                  return buttons;
                }
              }
            ]
          });

  $('#frm_template').on('submit', function (event)
  {
    event.preventDefault();

    // update_template();

    var txtName = $('#txtName').val();
    var ddlGroup = $('#ddlGroup').val();
    var txtContent = CKEDITOR.instances.txtContent.getData();
    var txt_id = $("#txt_id").val();

    var chk_txtName = input_require($('#txtName'), 'Name cannot be empty');

    if (chk_txtName == true && txtContent != '')
    {
      /*var variables = new Array();
      var codes = new Array();
      var length = new Array();

      $('#dt_variables > tbody > tr > td label').each(function()
      {
        variables.push($(this).text());
      });
      $('#dt_variables > tbody > tr > td select').each(function()
      {
        codes.push($(this).val());
      });
      $('#dt_variables > tbody > tr > td input').each(function()
      {
        length.push($(this).val());
      });*/

      var formData = new FormData(this);

      formData.append("txtName", txtName);
      formData.append("ddlGroup", ddlGroup);
      formData.append("txtContent", txtContent);
      formData.append("id", txt_id);
      /*formData.append("variables", variables.toString());
      formData.append("codes", codes.toString());
      formData.append("length", length.toString());*/

      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "template/manage",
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
                    window.location = SITE_URL + "template";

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

  /* Start - Edit template */
  $(document).on("click", "#edit", function ()
  {
    var data = table.row($(this).parents('tr')).data();
    window.location = SITE_URL + "template/edit/" + data['id'];
  });

  /* Start - Delete Staff */
  $(document).on("click", "#delete", function ()
  {

    if (confirm('Are you sure you want to delete template?'))
    {
      var data = table.row($(this).parents('tr')).data();
      var params =
              {
                'id': data['id']
              };
      $.ajax(
              {
                type: "POST",
                url: SITE_URL + "template/delete",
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
                      window.location = SITE_URL + "template";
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

/*function get_template_variables()
{
  var template = CKEDITOR.instances.txtContent.getData();
  $('#hdnTemplate').val(template);

  var myRegex = new RegExp("{#var[0-9]*#}", "g");
  var matches = template.match(myRegex);

  if (matches == null)
  {
  }
  else
  {
    var variables = matches.toString().split(",");

    var params =
            {
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "template/get_message_codes",
              data: params,
              cache: false,
              dataType: 'json',
            })
            .done(function (response)
            {
              try
              {
                var status = response.status;
                var message = response.message;

                if (status == true)
                {
                  var message_codes = response.message_codes;

                  var select_message_codes = '';
                  $.each(message_codes, function (index, message_code) 
                  {
                    select_message_codes += '<option value = ' + message_code.code + '>' + message_code.code + '</option>';
                  });

                  $('#dt_variables > tbody').empty();
                  $('#dt_variables > tbody').append('<tr></tr>');

                  for (var i=0; i<variables.length; i++)
                  {
                    var rowCount = $('#dt_variables > tbody > tr').length;

                    $('#dt_variables > tbody > tr').eq(rowCount - 1).after(
                        '<tr>' + 
                        '<td>' + '<label>' + variables[i] + '</label>' + '</td>' + 
                        '<td>' + 
                            '<select class="form-control" id="ddlMessageCode" name="ddlMessageCode" data-name="' + variables[i] + '">' +
                            '<option value="" selected="selected"></option>' +
                            select_message_codes +
                            '</select>' + 
                        '</td>' + 
                        '<td>' + '<input type="text" class="form-control" id="txtLength" name="txtLength" maxlength="3" value="100">' + '</td>' + 
                        '</tr>'
                    );  
                  }

                  $('#div_update_template').show();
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
            });
  }
}

function update_template()
{
  var variables = new Array();
  var codes = new Array();
  var length = new Array();

  $('#dt_variables > tbody > tr > td label').each(function()
  {
    variables.push($(this).text());
  });
  $('#dt_variables > tbody > tr > td select').each(function()
  {
    codes.push($(this).val());
  });
  $('#dt_variables > tbody > tr > td input').each(function()
  {
    length.push($(this).val());
  });

  var template = $('#hdnTemplate').val();

  var count = variables.length;

  if (count > 0)
  {
    for (var i=0; i<count; i++)
    {
      var variable = variables[i];
      var code = codes[i];

      template = template.replace(variable, code);
    }

    CKEDITOR.instances.txtContent.setData(template);
  }
}*/

function back_click()
{
  window.location = SITE_URL + "template";
}