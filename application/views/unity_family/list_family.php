<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">

          <div class="col-md-2" id="div_ddlVatani">
            <label for="ddlVatani">Select Vatani</label>
            <select class="form-control" id="ddlVatani" name="ddlVatani" onchange="get_family_details();">
            <option value="" selected="selected">Vatani</option>
            <?php
            foreach ($vatanis as $vatani)
            {
                echo '<option value = ' . $vatani->id . '>' . $vatani->name . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlVatani"></span>
          </div>
          <div class="col-md-2" id="div_ddlSampraday">
            <label for="ddlSampraday">Select Sampraday</label>
            <select class="form-control" id="ddlSampraday" name="ddlSampraday" onchange="get_family_details();">
            <option value="" selected="selected">Sampraday</option>
            <?php
            foreach ($sampradays as $sampraday)
            {
                echo '<option value = ' . $sampraday->id . '>' . $sampraday->name . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlSampraday"></span>
          </div>
          <div class="col-md-2" id="div_ddlGachchh">
            <label for="ddlGachchh">Select Gachchh</label>
            <select class="form-control" id="ddlGachchh" name="ddlGachchh" onchange="get_family_details();">
            <option value="" selected="selected">Gachchh</option>
            <?php
            foreach ($gachchhs as $gachchh)
            {
                echo '<option value = ' . $gachchh->id . '>' . $gachchh->name . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlSampraday"></span>
          </div>
          <div class="col-md-3" id="div_ddlCountry">
            <label for="ddlCountry">Select Country</label>
            <select class="form-control" id="ddlCountry" name="ddlCountry" onchange="get_country_cities();get_family_details();">
            <option value="" selected="selected">Country</option>
            <?php
            foreach ($countries as $country)
            {
                echo '<option value = ' . $country->id . '>' . $country->name . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlCountry"></span>
          </div>
          <div class="col-md-3" id="div_ddlCity">
            <label for="ddlCity">Select City</label>
            <select class="form-control select2" id="ddlCity" name="ddlCity" multiple="true" onchange="get_family_details();">
            <?php
            foreach ($cities as $city)
            {
                echo '<option value = ' . $city->id . '>' . $city->name . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlCity"></span>
          </div>
        </div>

        <div class="row">
          <div class="col-md-2">
            <a class="btn btn-block btn-primary btn-flat" id="export_head_details" onclick="export_file();" >Export File</a>
          </div>
          <div class="col-md-2">
            <a class="btn btn-block btn-success btn-flat" id="send_whatsapp" onclick="send_whatsapp();" ><i class="fa fa-whatsapp i_link" title="Send Whatsapp"></i> Send Whatsapp</a>
          </div>
          <div class="col-md-2" style="float: right;">
            <a class="btn btn-block btn-primary btn-flat" id="add_family" >Add New Family</a>
          </div>
        </div>
        <br/>
        <div class="row">
          <div class="col-md-12" id="div_ddlGender">
            <strong>Total Families: </strong><span id="total_families"></span>
          </div>
        </div>
      </div>

      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_unity_family_details" width="100%" class="table table-bordered table-hover">
          <thead width="100%">
            <tr width="100%">
              <th>id</th>
              <th>PFC No</th>
              <th>First Name</th>
              <th>Middle Name</th>
              <th>Family Surname</th>
              <th>Postal Surname</th>
              <th>Vatani</th>
              <th>Sampraday</th>
              <th>Gachchh</th>
              <th>City</th>
              <th>Country</th>
              <th>View</th>
            </tr>
          </thead>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<?php include_once('export_excel.php'); ?>
<?php include_once('send_whatsapp.php'); ?>
