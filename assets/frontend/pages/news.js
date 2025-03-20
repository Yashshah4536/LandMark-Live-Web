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
            url: SITE_URL + "fe_news/get_templates",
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
            'member_id': $("#ddlPFCMembers").val(),
            'tid': $("#ddlTemplate").val()
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_news/get_template_content",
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
                  CKEDITOR.instances["txtContent"].setData(content);
                  $('#txtTemplate').val(response.template);

                  $('#dt_variables > tbody').empty();

                  if (response.variables.length > 0)
                  {
                    var rowCount = 1;
                    $.each(response.variables, function (index, variable) 
                    {
                      var style = 'style="text-transform:uppercase;"';
                      if (variable.value.length > variable.length)
                        style = 'style="text-transform:uppercase;border:1px solid #ff0000;"';

                      $('#dt_variables > tbody').append(
                          '<tr>' + 
                          '<td>' + variable.code + '</td>' + 
                          '<td>' + variable.length + '</td>' + 
                          '<td>' + '<input type="text" class="form-control" ' + style + ' id="txtValue" name="txtValue" onfocusout="show_message(this);" data-id="' + rowCount + '" data-name="' + variable.code + '" data-length="' + variable.length + '" value="' + variable.value.toUpperCase() + '">' + '</td>' + 
                          '<td id="txtLength_' + rowCount + '">' + '(' + variable.value.length + ')' + '</td>' + 
                          '</tr>'
                      );

                      rowCount++;  
                    });
                  }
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

function show_message(element)
{ 
  var value = $(element).val().toUpperCase();
  var id = $(element).attr('data-id');
  var length = $(element).attr('data-length');

  if (value.length > length)
    $(element).attr('style', "text-transform:uppercase;border:1px solid #ff0000;");
  else
    $(element).attr('style', "text-transform:uppercase;");

  $('#txtLength_' + id).text('(' + value.length + ')');

  var variables = {};
  $('#dt_variables > tbody > tr > td > input').each(function() 
  {
    variables[$(this).attr('data-name')] = $(this).val().replaceAll(";","<br/>").toUpperCase();
  });

  var template = $('#txtTemplate').val();
  $.each(variables , function (name, value) 
  {
    //if (value != '')
      template = template.replaceAll(name, value);
  });

  CKEDITOR.instances["txtContent"].setData(template);
}

$('#frm_post_news').on('submit', function (event)
{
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
              url: SITE_URL + "fe_news/send_request",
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
                  window.location = SITE_URL;
                } 
                else 
                {
                  notify_user("error", "Error", message);
                }
              } 
              catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  } 
  else
  {
    alert("One or more required field is empty");
  }
});
