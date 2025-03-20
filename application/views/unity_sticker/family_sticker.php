<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_family_sticker" name="frm_family_sticker" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-3 " id="div_ddlGroup">
                    <label for="ddlGroup">Family Group</label>
                    <select class="form-control" id="ddlGroup" name="ddlGroup">
                    <option value="0">All</option>
                    <?php
                    foreach ($groups as $group)
                    {
                        echo '<option value = ' . $group->id . '>' . str_pad($group->id, 2,'0', STR_PAD_LEFT) . $group->group_name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlGroup"></span>
                  </div>
                  <div class="col-md-3 " id="div_ddlSortBy">
                    <label for="ddlSortBy">Sort By 1</label>
                    <select class="form-control" id="ddlSortBy1" name="ddlSortBy1">
                      <option value="" selected="selected"></option>
                      <option value="pfc_no">PFC No</option>
                      <option value="first_name">Name</option>
                      <option value="sub_city">Sub City</option>
                      <option value="city">City</option>
                      <option value="country">Country</option>
                      <option value="pincode">Pincode</option>
                    </select>
                    <span class="help-block err" id="err_ddlSortBy"></span>
                  </div>
                  <div class="col-md-3 " id="div_ddlSortBy">
                    <label for="ddlSortBy">Sort By 2</label>
                    <select class="form-control" id="ddlSortBy2" name="ddlSortBy2">
                      <option value="" selected="selected"></option>
                      <option value="pfc_no">PFC No</option>
                      <option value="first_name">Name</option>
                      <option value="sub_city">Sub City</option>
                      <option value="city">City</option>
                      <option value="country">Country</option>
                      <option value="pincode">Pincode</option>
                    </select>
                    <span class="help-block err" id="err_ddlSortBy"></span>
                  </div>
                  <div class="col-md-3 " id="div_ddlSortBy">
                    <label for="ddlSortBy">Sort By 3</label>
                    <select class="form-control" id="ddlSortBy3" name="ddlSortBy3">
                      <option value="" selected="selected"></option>
                      <option value="pfc_no">PFC No</option>
                      <option value="first_name">Name</option>
                      <option value="sub_city">Sub City</option>
                      <option value="city">City</option>
                      <option value="country">Country</option>
                      <option value="pincode">Pincode</option>
                    </select>
                    <span class="help-block err" id="err_ddlSortBy"></span>
                  </div>
                </div>
                <br/>
                <div class="row">
                  <div class="col-md-2">
                    <input type="checkbox" id="cbCustomized" name="cbCustomized" value="Customized Sticker" onclick="show_customized();"> 
                    Customized Sticker
                  </div>
                </div>
                <br/>
                <div id="div_customized">
                  <div class="row">
                    <div class="col-md-3">
                      <label for="ddlFamilySurname">Family Surname</label>
                      <select class="form-control select2" multiple="multiple" id="ddlFamilySurname" name="ddlFamilySurname">
                      <?php
                      foreach ($family_surnames as $family_surname)
                      {
                          echo '<option value = ' . $family_surname->id . '>' . $family_surname->name . '</option>';
                      }
                      ?>
                    </select>
                    </div>
                  </div>
                  <br/>
                  <div class="row">
                    <div class="col-md-3">
                      <label for="ddlCountry">Country</label>
                      <select class="form-control select2" id="ddlCountry" name="ddlCountry" onchange="get_cities();">
                      <option value="" selected="selected"></option>
                      <?php
                      foreach ($countries as $country)
                      {
                          echo '<option value = ' . $country->id . '>' . $country->name . '</option>';
                      }
                      ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="ddlCity">City</label>
                      <select class="form-control select2" id="ddlCity" name="ddlCity" onchange="get_sub_cities();">
                      <option value="" selected="selected"></option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label for="ddlSubCity">Sub City</label>
                      <select class="form-control select2" id="ddlSubCity" name="ddlSubCity">
                      <option value="" selected="selected"></option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <a class = "btn bg-blue" style="margin-top: 25px;" id="add_place" name="add_place"><i class="fa fa-plus i_link" title="Add Landline"></i>  Add</a>
                    </div>
                  </div>
                  <br/><br/>
                  <div class="row">
                    <div class="col-md-8">
                      <table id="dt_places" width="100%" class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th width="30%">Country</th>
                            <th width="30%">City</th>
                            <th width="30%">Sub City</th>
                            <th width="10%">Action</th>
                          </tr>
                        </thead>
                        <tbody>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-3">
                    <button type="button" id="btnView" class="btn btn-primary" onclick="get_family_group_details();">View</button>
                  </div>
                </div>
                <br/>
                <div class="row">
                  <div class="col-md-12">
                    <table id="dt_family_group_stickers" width="100%" class="table table-bordered table-hover">
                      <thead width="100%">
                        <tr width="100%">
                          <th>PFC No</th>
                          <th>Name</th>
                          <th>Address</th>
                          <th>SubCity</th>
                          <th>City</th>
                          <th>Pincode</th>
                          <th>Mobile Number</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Print</button>
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
