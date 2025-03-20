
<script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/bootstrap-toastr/toastr.min.js"></script>
<script src="<?php echo ADMIN_ASSETS_URL; ?>js/ui-toastr.js"></script>
<?php
$controller_name = $this->uri->segment(1);
$module_name = $this->uri->segment(2);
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

if ($controller_name == 'social' && $module_name == 'darshika')
{
    ?>
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/darshika.js"></script>
    <?php
}

?>
