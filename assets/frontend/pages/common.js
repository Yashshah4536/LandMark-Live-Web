function set_member_details(obj)
{
  var file_name = obj.options[obj.selectedIndex].getAttribute('data-img');
  var dob = obj.options[obj.selectedIndex].getAttribute('data-dob');
  var occupation = obj.options[obj.selectedIndex].getAttribute('data-occupation');
  var mobile = obj.options[obj.selectedIndex].getAttribute('data-mobile');
  var address = obj.options[obj.selectedIndex].getAttribute('data-address');

  $("#imgUser").attr("src", file_name);
  $("#txtDob").val(dob);
  $("#txtOccupation").val(occupation);
  $("#txtMobile").val(mobile);
  $("#txtAddress").val(address);

}

function show_image(id)
{  
  var value = $('#photo_img_' + id).attr("src");
  $('#img_url').attr("src", value);

  $('#view_image').modal({backdrop: 'static', keyboard: false});
}

function get_lifeline_all_data()
{
  var params =
          {
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_social/get_lifeline_all_data",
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
                    $('#ddlFamilySurname').empty();
                    $('#ddlFamilySurname').append('<option value="" selected="selected"></option>');

                    $('#ddlVatani').empty();
                    $('#ddlVatani').append('<option value="" selected="selected"></option>');

                    $('#ddlSubCity').empty();
                    $('#ddlSubCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCity').empty();
                    $('#ddlCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCountry').empty();
                    $('#ddlCountry').append('<option value="" selected="selected"></option>');

                    var data = response.family_surnames;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlFamilySurname').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.vatanis;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlVatani').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.sub_cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlSubCity').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCity').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.countries;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCountry').append('<option value = "' + list.id + '">' + list.name + '</option>');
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

function get_lifeline_data()
{
  var ddlFamilySurname = $('#ddlFamilySurname').val();
  var ddlVatani = $('#ddlVatani').val();
  var ddlCountry = $('#ddlCountry').val();
  var ddlCity = $('#ddlCity').val();
  var ddlSubCity = $('#ddlSubCity').val();

  var params =
          {
            'ddlFamilySurname': ddlFamilySurname,
            'ddlVatani': ddlVatani,
            'ddlSubCity': ddlSubCity,
            'ddlCity': ddlCity,
            'ddlCountry': ddlCountry,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_social/get_lifeline_data",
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
                    $('#ddlFamilySurname').empty();
                    $('#ddlFamilySurname').append('<option value="" selected="selected"></option>');

                    $('#ddlVatani').empty();
                    $('#ddlVatani').append('<option value="" selected="selected"></option>');

                    $('#ddlSubCity').empty();
                    $('#ddlSubCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCity').empty();
                    $('#ddlCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCountry').empty();
                    $('#ddlCountry').append('<option value="" selected="selected"></option>');

                    var data = response.family_surnames;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlFamilySurname').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.vatanis;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlVatani').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.sub_cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlSubCity').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCity').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.countries;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCountry').append('<option value = "' + list + '">' + list + '</option>');
                    });
                  
                    $('#ddlFamilySurname').val(ddlFamilySurname);
                    $('#ddlVatani').val(ddlVatani);
                    $('#ddlSubCity').val(ddlSubCity);
                    $('#ddlCity').val(ddlCity);
                    $('#ddlCountry').val(ddlCountry);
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

function get_directory_all_data()
{
  var params =
          {
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_social/get_directory_all_data",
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
                    $('#ddlFirstName').empty();
                    $('#ddlFirstName').append('<option value="" selected="selected"></option>');

                    $('#ddlMiddleName').empty();
                    $('#ddlMiddleName').append('<option value="" selected="selected"></option>');

                    $('#ddlFamilySurname').empty();
                    $('#ddlFamilySurname').append('<option value="" selected="selected"></option>');

                    $('#ddlSubCity').empty();
                    $('#ddlSubCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCity').empty();
                    $('#ddlCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCountry').empty();
                    $('#ddlCountry').append('<option value="" selected="selected"></option>');

                    var data = response.first_names;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlFirstName').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.middle_names;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlMiddleName').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.family_surnames;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlFamilySurname').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.sub_cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlSubCity').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCity').append('<option value = "' + list.id + '">' + list.name + '</option>');
                    });

                    var data = response.countries;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCountry').append('<option value = "' + list.id + '">' + list.name + '</option>');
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

function get_directory_data()
{
  var ddlFirstName = $('#ddlFirstName').val();
  var ddlMiddleName = $('#ddlMiddleName').val();
  var ddlFamilySurname = $('#ddlFamilySurname').val();
  var ddlCountry = $('#ddlCountry').val();
  var ddlCity = $('#ddlCity').val();
  var ddlSubCity = $('#ddlSubCity').val();

  var params =
          {
            'ddlFirstName': ddlFirstName,
            'ddlMiddleName': ddlMiddleName,
            'ddlFamilySurname': ddlFamilySurname,
            'ddlSubCity': ddlSubCity,
            'ddlCity': ddlCity,
            'ddlCountry': ddlCountry,
          };
  $.ajax(
          {
            type: "POST",
            url: SITE_URL + "fe_social/get_directory_data",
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
                    $('#ddlFirstName').empty();
                    $('#ddlFirstName').append('<option value="" selected="selected"></option>');

                    $('#ddlMiddleName').empty();
                    $('#ddlMiddleName').append('<option value="" selected="selected"></option>');

                    $('#ddlFamilySurname').empty();
                    $('#ddlFamilySurname').append('<option value="" selected="selected"></option>');

                    $('#ddlSubCity').empty();
                    $('#ddlSubCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCity').empty();
                    $('#ddlCity').append('<option value="" selected="selected"></option>');

                    $('#ddlCountry').empty();
                    $('#ddlCountry').append('<option value="" selected="selected"></option>');

                    var data = response.first_names;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlFirstName').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.middle_names;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlMiddleName').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.family_surnames;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlFamilySurname').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.sub_cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlSubCity').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.cities;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCity').append('<option value = "' + list + '">' + list + '</option>');
                    });

                    var data = response.countries;
                    $.each(data, function (index, list) 
                    {
                      $('#ddlCountry').append('<option value = "' + list + '">' + list + '</option>');
                    });
                  
                    $('#ddlFirstName').val(ddlFirstName);
                    $('#ddlMiddleName').val(ddlMiddleName);
                    $('#ddlFamilySurname').val(ddlFamilySurname);
                    $('#ddlSubCity').val(ddlSubCity);
                    $('#ddlCity').val(ddlCity);
                    $('#ddlCountry').val(ddlCountry);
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
