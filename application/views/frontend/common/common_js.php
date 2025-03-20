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

<!-- FastClick -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/demo.js"></script>


<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/bootstrap-toastr/toastr.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/ui-toastr.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/datepicker/bootstrap-datepicker.js"></script>

<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>

<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/timepicker/bootstrap-timepicker.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/colorpicker/bootstrap-colorpicker.min.js"></script>

<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/datetimepicker/bootstrap-datetimepicker.min.js"></script>
<script>
    var SITE_URL = '<?php echo SITE_URL; ?>';
    $('.datepicker').datepicker({
      autoclose: true,
      format: "dd/mm/yyyy"
    });
    $(".timepicker").timepicker({
      showInputs: false,
      timeFormat: 'HH:mm',
      showMeridian: false
    });

function setCookie(cname, cvalue) 
{
  document.cookie = cname + "=" + cvalue + ";";
}

function check_login(e)
{
  var redirect_url = $(e).attr("data");
  var pfc_no = "<?php echo $this->session->userdata['PFC_NO']; ?>";
  if (pfc_no == '')
  {
    setCookie("redirect_url", redirect_url);
    window.location = SITE_URL + "front/login";
  } 
  else
  {
    window.location = redirect_url;
  }

}

</script>

<?php
$controller_name = $this->uri->segment(1);
$module_name = $this->uri->segment(2);
$page_name = $this->uri->segment(3);
if ($controller_name == 'sahyog' && $module_name == 'hostel')
{
    ?>
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/hostel.js"></script>
    <?php
}


if ($controller_name == 'sahyog' && $module_name == 'loan')
{
    ?>
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/loan.js"></script>
    <?php
}

/*if ($controller_name == 'social' && $module_name == 'news')
{
    ?>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/ckeditor/ckeditor.js" type="text/javascript"></script>
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/news.js"></script>
    <script type="text/javascript">
        CKEDITOR.replace('txtContent');
    </script>
    <?php
}
*/
if ($controller_name == 'social' && ($module_name == 'lifeline' || $module_name == 'directory'))
{
    ?>
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>
    <script>

        $(function () {
          $(".select2").select2();
          $(".my-colorpicker2").colorpicker();
        });
    </script>

    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/common.js"></script>
    <?php
}

if ($controller_name == 'social' && $module_name == 'darshika')
{
    ?>
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>
    <script>

        $(function () {
          $(".select2").select2();
          $(".my-colorpicker2").colorpicker();
        });
    </script>

    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/darshika.js"></script>
    <?php
    if ($page_name == "edit_family")
    {
        if (is_head_request_exists($this->session->userdata['PFC_NO_MOD']))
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

if ($controller_name == 'social' && $module_name == 'melap')
{
    ?>
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>
    <script>

        $(function () {
          $(".select2").select2();
          $(".my-colorpicker2").colorpicker();
        });
    </script>

    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/melap.js"></script>
<?php
}

?>
