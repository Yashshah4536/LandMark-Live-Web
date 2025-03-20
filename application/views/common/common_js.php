<!-- jQuery 2.2.3 -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
<!-- Bootstrap 3.3.6 -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>bootstrap/js/bootstrap.min.js"></script>
<!-- DataTables -->
<!--
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/datatables/dataTables.bootstrap.min.js"></script>

<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/select/1.3.0/js/dataTables.select.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
-->

<script src="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/datatables.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/DataTables-1.10.20/js/dataTables.bootstrap.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/Buttons-1.6.1/js/buttons.bootstrap.min.js"></script>


<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/dataTables.select.min.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/dataTables.buttons.min.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/jszip.min.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/pdfmake.min.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/vfs_fonts.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/buttons.html5.min.js"></script>
<script type="text/javascript" language="javascript" src="<?php echo ADMIN_ASSETS_URL; ?>/cdns/buttons.print.min.js"></script>

<!-- FastClick -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/app.js"></script>
<!-- <script src="<?php echo ADMIN_ASSETS_URL; ?>js/app.min.js"></script> -->
<!-- AdminLTE for demo purposes -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/demo.js"></script>


<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/bootstrap-toastr/toastr.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/ui-toastr.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/datepicker/bootstrap-datepicker.js"></script>

<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>

<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/timepicker/bootstrap-timepicker.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/colorpicker/bootstrap-colorpicker.min.js"></script>

<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/datetimepicker/bootstrap-datetimepicker.min.js"></script>
<?php $controller_name = $this->uri->segment(1); ?>


    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>
    <script>

        $(function () {
          $(".select2").select2();
          $(".my-colorpicker2").colorpicker();
        });
    </script>

<script>
    var SITE_URL = '<?php echo SITE_URL; ?>';
    $('.datepicker').datepicker({
      autoclose: true,
      format: "dd/mm/yyyy"
    });
    $('.datepicker1').datepicker({
      autoclose: true,
      format: "dd/mm/yyyy",
      endDate: "today"
    });
    $(".timepicker").timepicker({
      showInputs: false,
      timeFormat: 'HH:mm',
      showMeridian: false
    });
    $('.datemonth').datepicker({
      autoclose: true,
      format: "dd/mm"
    });

    $.extend(
    {
      redirectPost: function(location, args)
      {
          var form = '';
          $.each( args, function( key, value ) {
              form += '<input type="hidden" name="' + key + '" value="' + value + '">';
          });

          $('<form action="' + location + '" method="POST">' + form + '</form>').appendTo('body').submit();
      }
    });

    function manage_event(event_id)
    { 
      var params =
      {
        'event_id': event_id
      }

      $.redirectPost(SITE_URL + 'event/manage', params);
    }
</script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>pages/validations.js"></script>
<?php

if ($controller_name == 'sahyog')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/sahyog.js"></script>

    <style>
      table.dataTable {
        text-transform: uppercase;
      }
    </style>
    <script>
    $(document).ready(function ()
    {
      get_requests();
    });
    </script>
    <?php
}

if ($controller_name == 'permission')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/permissions.js"></script>
    <?php
}

if ($controller_name == 'group')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/groups.js"></script>
    <?php
}
if ($controller_name == 'admin')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/admin.js"></script>
    <?php
}
if ($controller_name == 'user')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/users.js"></script>

    <script type="text/javascript">
    $('#ddlCompany').select2().val([<?php echo $data->cid ?>]).trigger("change");
    </script>
    <?php
    $page_name = $this->uri->segment(2);
    if ($page_name == "")
    {
        ?>
        <script>
            $(document).ready(function ()
            {
            });
        </script>
        <?php
    }

    if ($page_name == "add" || $page_name == "edit")
    {
        ?>
        <script>
            $(document).ready(function ()
            {
              $("#assign_news").show();
        <?php
        if ($data->schedule_news == 1)
        {
            ?>
                  $("#assign_news").show();
        <?php } ?>

            });
        </script>
        <?php
    }

    if ($page_name == "mobile")
    {
        ?>
        <script>
            $(document).ready(function ()
            {
              dt_mobile_users();
            });
        </script>
        <?php
    }
    if ($page_name == "visitors")
    {
        ?>
        <script>
            $(document).ready(function ()
            {
              dt_visitors();
            });
        </script>
        <?php
    }
    if ($page_name == "otp_details")
    {
        ?>
        <script>
            $(document).ready(function ()
            {
              dt_otp();
            });
        </script>
    <?php }
    ?>

    <?php
}
if ($controller_name == 'news')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/news.js?version=<?php echo time(); ?>"></script>
    <script type="text/javascript">
        CKEDITOR.replace('txtContent');
        $(document).ready(function ()
        {
          $('#div_ddlMobileType').hide();
          $('#div_ddlGroupType').hide();
          $('#div_ddlGroupNames').hide();
        });
    </script>
    <?php
}
if ($controller_name == 'schedule_news')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/schedule_news.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('txtContent');
    </script>
    <script type="text/javascript">
        $(".form_datetime").datetimepicker({format: 'yyyy-mm-dd hh:ii', minuteStep: 15});
    </script>  
    <?php
}
/*if ($controller_name == 'news_requests')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/news_requests.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('txtContent');
    </script>
    <?php
}*/
if ($controller_name == 'template')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/templates.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('txtContent');
    </script>
    <?php
}
if ($controller_name == 'report')
{
    ?>
    <style>
      table.dataTable {
        text-transform: uppercase;
      }
    </style>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/reports.js"></script>
    <?php
    $page_name = $this->uri->segment(2);
    if ($page_name == "sahyog_requests" || $page_name == "sahyog_disapproved_requests" ||
            $page_name == "sahyog_pending_requests" || $page_name == "sahyog_approved_requests" ||
            $page_name == "sahyog_delivered_requests" || $page_name == "non_pfc_sahyog_pending_requests" ||
            $page_name == "non_pfc_sahyog_approved_requests" || $page_name == "non_pfc_sahyog_disapproved_requests" ||
            $page_name == "non_pfc_sahyog_under_process_requests" || $page_name == "non_pfc_sahyog_delivered_requests")
    {
        ?>
        <script>
        $(document).ready(function ()
        {
          get_sahyog_report(<?php
        if (isset($status))
        {
            echo $status;
        }
        ?>, <?php
        if (isset($non_pfc))
        {
            echo $non_pfc;
        }
        ?>);

        });
        </script>
        <?php
    }
    if ($page_name == "hostel_requests")
    {
        ?>
        <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/hostel.js"></script>
        <script>
        $(document).ready(function ()
        {
          get_hostel_report();

        });
        </script>
        <?php
    }
    if ($page_name == "nopfc_hostel_requests")
    {
        ?>
        <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/hostel.js"></script>
        <script>
        $(document).ready(function ()
        {
          get_nopfc_hostel_report();

        });
        </script>
        <?php
    }
    if ($page_name == "non_pfc_users")
    {
        ?>
        <script>
            $(document).ready(function ()
            {
              get_nonpfc_users();

            });
        </script>
        <?php
    }/*
      else
      {
      ?>
      <script>
      $(document).ready(function ()
      {
      get_nopfc_sahyog_report();

      });
      </script>
      <?php
      } */
}
if ($controller_name == 'city')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/cities.js"></script>
    <?php
}
if ($controller_name == 'category')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/category.js"></script>
    <?php
}
if ($controller_name == 'area')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/areas.js"></script>
    <?php
}
if ($controller_name == 'item')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/items.js"></script>
    <?php
}
if ($controller_name == 'vendor')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/vendors.js"></script>
    <?php
}
if ($controller_name == 'vendor_item')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/vendor_items.js"></script>
    <?php
}
if ($controller_name == 'sahyog_help')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/sahyog_help.js"></script>
    <?php
}
if ($controller_name == 'monthly_help')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/monthly_help.js"></script>
    <?php
}
if ($controller_name == 'addon_help')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/addon_help.js"></script>
    <?php
}
if ($controller_name == 'send_sms')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/sms.js"></script>
    <?php
}
if ($controller_name == 'sahyog_loan')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/sahyog_loan.js"></script>

    <script>
        $(document).ready(function ()
        {
          get_loans();
        });
    </script>
    <?php
}
if ($controller_name == 'education')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/education.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();
          get_report_pfcs();
          get_payment_listing();
          get_payment_report();
        });
    </script>
    <?php
}
if ($controller_name == 'marketplace')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/marketplace.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();
          get_report1();

        });
    </script>
    <?php
}
if ($controller_name == 'job_seeker')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/job_seeker.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();

        });
    </script>
    <?php
}
if ($controller_name == 'hostel')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/hostel.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();

        });
    </script>
    <?php
}
if ($controller_name == 'recruiter')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/recruiters.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();
          dt_registerd_recruiters();
        });
    </script>
    <?php
}
if ($controller_name == 'posted_job')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/posted_jobs.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();
                    
        });
    </script>
    <?php
}

if ($controller_name == 'disclaimer')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/disclaimer.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('txtContent');
    </script>
    <?php
}

if ($controller_name == 'medical_help')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/medical.js"></script>
    <script>
        $(document).ready(function ()
        {
          get_report();
          get_report_pfcs();
          get_payment_listing();
          get_payment_report();
        });
    </script>
    <?php
}

if ($controller_name == 'unity_family')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/unity.js"></script>
    <script>
        $(document).ready(function ()
        {
            get_family_details();
            get_groups();
            get_relations();
            get_family_surnames();
            get_birth_death_data();
            get_darshika_close_date();
            get_pfc_messages();
        });
    </script>
    <?php
    $page_name = $this->uri->segment(2);
    if ($page_name == "edit_family")
    {
        if (is_head_request_exists($this->uri->segment(3)))
        {
    ?>
        <script>
            $(document).ready(function ()
            {
                $('#head').find('input, select, button, a').attr('disabled','disabled');
            });
        </script>
    <?php
        }
    }
}

if ($controller_name == 'unity_tasks')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/unity.js"></script>
    <script>
        $(document).ready(function ()
        {
            get_public_tasks();
            get_admin_tasks();

            get_merge_family();
            get_split_family();

            get_new_family();
            get_new_members();
        });
    </script>
    <?php
}

if ($controller_name == 'unity_sms')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/unity_sms.js"></script>
    <script type="text/javascript">
        $(".form_datetime").datetimepicker({format: 'yyyy-mm-dd hh:ii', minuteStep: 15, autoclose: true});
    </script>  
    <script>
        $(document).ready(function ()
        {
            get_sms_sender();
            get_sms_templates();
            get_pfc_groups();

            get_sent_individual_sms();
            get_sent_pfc_sms();
            get_sent_group_sms();

            get_scheduled_individual_sms();
            get_scheduled_pfc_sms();
            get_scheduled_group_sms();
        });
    </script>
    <?php
}

if ($controller_name == 'unity_sticker')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/unity_sticker.js"></script>
    <script>
        $(document).ready(function ()
        {
            get_downloaded_pfc_group_sticker();
            get_downloaded_family_sticker();
        });
    </script>
    <?php
}

if ($controller_name == 'event')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/event.js?version=<?php echo time(); ?>"></script>
    <script>
        $(document).ready(function ()
        {
            $(".nav-tabs a").click(function(){
                $(this).tab('show');
            });

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e){
               $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
            });

            get_volunteers();
            get_events();
            get_event_messages();
            get_event_members();
            get_member_report();
            get_dharmshala_requests();
            get_sent_tickets();
            get_event_dharmshala();
            get_dharmshala_requests();
            get_event_visitors();
            get_lucky_draws();
        });
    </script>
    <?php
}

if ($controller_name == 'melap')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/melap.js?version=<?php echo time(); ?>"></script>
    <script>
        $(document).ready(function ()
        {
            get_melap_pending_tasks();
            get_melap_approved_tasks();
            get_melap_rejected_tasks();
        });
    </script>
    <?php
}

?>