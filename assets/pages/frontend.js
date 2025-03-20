$('#frm_sahyog_loan').on('submit', function (event)
{
  event.preventDefault();

  var params = {
    txtAmount: $('#txtAmount').val(),
    password: $('#txtPassword').val(),
  }

  $.ajax(
          {
            method: 'POST',
            url: SITE_URL + "login/login",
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
                $('#danger_msg_div').removeClass('show');
                $('#danger_msg_div').addClass('hide');

                $('#success_msg_div').removeClass('hide');
                $('#success_msg_div').addClass('show');
                $('#success_msg').html(message);
                setTimeout(function () {
                  window.location = SITE_URL + "dashboard";
                }, 800);
              } else
              {
                $('#success_msg_div').removeClass('show');
                $('#success_msg_div').addClass('hide');

                $('#danger_msg_div').removeClass('hide');
                $('#danger_msg_div').addClass('show');
                $('#danger_msg').html(message);
              }
            } catch (e)
            {
              var message = "Exception while request. Please try again." + e;
              $('#danger_msg').html(message);
            }
          });
});