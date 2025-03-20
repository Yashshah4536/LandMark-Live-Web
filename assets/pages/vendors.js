$(document).ready(function ()
{
  /* Start - Datatable Permission listing  */
  var buttons;
  var table = $('#dt_vendor').DataTable(
          {
            ajax: SITE_URL + "vendor/lists",
            order: [[0, "asc"]],
             "scrollX": true,
            columns: [
              {"data": "id", visible: false},
              {"data": "name"},
              {"data": "mobile_no"},
              {"data": "aname"},
              {"data": "cname"},
              {"data": "fcnt"},
              {"data": "mcnt"},
              {"data": "action",
                render: function (data, type, row) {
                  var btn_edit = btn_delete = '';

                  btn_edit = '<span class="btn default btn-xs bg-purple" id="edit" ><i class="fa fa-edit i_link" title="Edit"></i>Edit</span>';
                  btn_delete = '<span class="btn default btn-xs bg-red" id="delete" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>';

                  buttons = btn_edit + "  " + btn_delete;
                  return buttons;
                }
              }
            ]
          });

  $('#frm_vendor').on('submit', function (event)
  {
    event.preventDefault();

    var formData = new FormData(this);

    var chk_name = input_require($('#txtName'), 'Name cannot be empty');

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "vendor/manage",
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
                  window.location = SITE_URL + "vendor";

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


  /* Start - Edit Hamali */
  $(document).on("click", "#edit", function ()
  {
    clear_data($('#frm_vendor'), 'Edit Vendor');
    var data = table.row($(this).parents('tr')).data();
    var params =
            {
              'id': data['id']
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "vendor/edit",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                  var res = response.data;
                  console.log(res);
                  $('#txt_id').val(data['id']);
                  $('#txtName').val(res.name);
                  $('#txtMobile').val(res.mobile_no);
                  $('#txtAddress').val(res.address);
                  $('#txtEmail').val(res.email);
                  $('#ddlCity').select2("val", res.city_id);
                  $('#ddlArea').select2("val", res.area_id);
                  $('#txtOthers').val(res.others);
                  $('#txtBankName').val(res.bank_name);
                  $('#txtBranchName').val(res.branch_name);
                  $('#txtAccountName').val(res.account_name);
                  $('#txtAccountNo').val(res.account_no);
                  $('#txtIfsc').val(res.ifsc_code);

                  if (res.cheque_file_name != null)
                  {
                    $('#cheque').attr("href", res.cheque_file_url);
                    $('#cheque').html('<img src="' + res.cheque_file_url + '" width="25%" />');
                  }

                  $('#add_new').modal({backdrop: 'static', keyboard: false});
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              }
            });
  });

  /* Start - Delete Hamali */
  $(document).on("click", "#delete", function ()
  {

    if (confirm('Are you sure you want to delete vendor?'))
    {
      var data = table.row($(this).parents('tr')).data();
      var params =
              {
                'id': data['id']
              };
      $.ajax(
              {
                type: "POST",
                url: SITE_URL + "vendor/delete",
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
                      window.location = SITE_URL + "vendor";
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

$(document).on("click", "#view", function ()
{
  clear_data($('#frm_vendor'), 'View  Vendor');
  /*
   var data = table.row($(this).parents('tr')).data();
   var params =
   {
   'id': data['id']
   };
   $.ajax(
   {
   type: "POST",
   url: SITE_URL + "group/edit",
   data: params,
   cache: false,
   dataType: 'json',
   success: function (response)
   {
   try
   {
   var res = response.data;
   console.log(res);
   $('#txt_id').val(data['id']);
   $('#txtName').val(res.name);
   $('#txtColor').val(res.text_color);
   $('#add_new').modal({backdrop: 'static', keyboard: false});
   } catch (e)
   {
   var message = "Exception while request. Please try again." + e;
   notify_user("error", "Error", message);
   }
   }
   });
   */
});

function back_click()
{
  window.location = SITE_URL + "vendor";
}

function get_areas()
{
  cid = $('#ddlCity').val();
  $('#ddlArea').find('option').not(':first').remove();
  var params =
          {
            'cid': cid,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "vendor/get_areas",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var status = response.status;
                var areas = response.areas;
                if (status == true)
                {
                  $.each(areas, function (index, value) {
                    if (areas.length == 1)
                    {
                      $('#ddlArea').append('<option selected value="' + value.id + '">' + value.name + '</option>');
                    } else
                    {
                      $('#ddlArea').append('<option value="' + value.id + '">' + value.name + '</option>');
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