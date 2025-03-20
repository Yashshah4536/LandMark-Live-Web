<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_admin" name="frm_admin" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-6">
              <div class="box-header with-border">
                <h3 class="box-title">Generate Sahyog Help</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6" id="div_txtName">
                    <label for="txtName">Vendor Name:</label> 
                    <select name="ddlStatus" id="ddlStatus" class="form-control select2" >
                      <option value="0">Select Vendor Name</option>
                      <option value="0">Select Vendor Name</option>
                      <option value="0">Select Vendor Name</option>
                      <option value="0">Select Vendor Name</option>
                      <option value="0">Select Vendor Name</option>
                    </select>
                  </div>
                  <div class="col-md-6" id="div_txtName">
                    <label for="txtName">Month Name:</label> 
                    <select name="ddlStatus" id="ddlStatus" multiple class="form-control select2" >
                      <option value="0">Select Month</option>
                      <option value="0">Jan</option>
                      <option value="0">Feb</option>
                      <option value="0">Mar</option>
                      <option value="0">Apr</option>
                      <option value="0">May</option>
                      <option value="0">June</option>
                      <option value="0">July</option>
                    </select>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12" id="div_txtMobile">
                    <br /><br/>
                    <label for="txtMobile">Address: </label>  A/1 Sakar VII, Opp Girish Cold drinks, Nehrubridge, Ashram Road, Ahmedabad
                  </div>
                  <div class="col-md-12" id="div_txtUsername">
                    <label for="txtUsername">Area: </label> Nehrubridge
                  </div>
                  <div class="col-md-12" id="div_txtPassword">
                    <label for="txtPassword">City</label> Ahmedabad
                  </div>
                </div>
              </div> 
            </div>
            <!-- Permissions -->
            <div class="col-md-6">
              <div class="box-header with-border">
                <h3 class="box-title">Select Items from Vendor</h3>
              </div>
              <div class="box-body">
                <div class="row form-group">
                  <div class="col-md-12">
                    <div>
                      <div class="col-md-2"><label></label></div>
                      <div class="col-md-4"><label>Item Name</label></div>
                      <div class="col-md-4"><label>Qty/person/month</label></div>
                    </div><br /><br />
                    <div id="tbody_id">
                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-4"><input type="text" /></div>
                        
                      </div>
                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-4"><input type="text" /></div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-4"><input type="text" /></div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-4"><input type="text" /></div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-4"><input type="text" /></div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-4"><input type="text" /></div>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="col-md-2 align-right"><input type="checkbox" /> Select All</div>
                    </div>
                    <div>
                      <div class="col-md-12 has-error"><span class="help-block err" id="err_permission"></span></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="box-header with-border">
                <h3 class="box-title">List of applicable PFCs.</h3>
              </div>
              <div class="box-body">
                <div class="row form-group">
                  <div class="col-md-12">
                    <div>
                      <div class="col-md-1"><label></label></div>
                      <div class="col-md-4"><label>PFC No</label></div>
                      <div class="col-md-4"><label>Family Head Name</label></div>
                      <div class="col-md-2"><label>Contact No</label></div>
                      <div class="col-md-1"><label>Total Family Members</label></div>
                    </div><br /><br />
                    <div id="tbody_id">
                      <div class="form-group">
                        <div class="col-md-1 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">6097</div>
                        <div class="col-md-4">DIPAKBHAI CHANDUBHAI SHIROIYA</div>
                        <div class="col-md-2">+919653129268 </div>
                        <div class="col-md-1">5</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-1 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">6097</div>
                        <div class="col-md-4">DIPAKBHAI CHANDUBHAI SHIROIYA</div>
                        <div class="col-md-2">+919653129268 </div>
                        <div class="col-md-1">5</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-1 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">6097</div>
                        <div class="col-md-4">DIPAKBHAI CHANDUBHAI SHIROIYA</div>
                        <div class="col-md-2">+919653129268 </div>
                        <div class="col-md-1">5</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-1 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">6097</div>
                        <div class="col-md-4">DIPAKBHAI CHANDUBHAI SHIROIYA</div>
                        <div class="col-md-2">+919653129268 </div>
                        <div class="col-md-1">5</div>
                      </div><div class="form-group">
                        <div class="col-md-1 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">6097</div>
                        <div class="col-md-4">DIPAKBHAI CHANDUBHAI SHIROIYA</div>
                        <div class="col-md-2">+919653129268 </div>
                        <div class="col-md-1">5</div>
                      </div><div class="form-group">
                        <div class="col-md-1 align-right"><input type="checkbox" /></div>
                        <div class="col-md-4">6097</div>
                        <div class="col-md-4">DIPAKBHAI CHANDUBHAI SHIROIYA</div>
                        <div class="col-md-2">+919653129268 </div>
                        <div class="col-md-1">5</div>
                      </div>


                      <div class="form-group">
                        <div class="col-md-2 align-right"><input type="checkbox" /> Select All</div>
                      </div>
                      <div>
                        <div class="col-md-12 has-error"><span class="help-block err" id="err_permission"></span></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Summary.</h3>
              </div>
              <div class="box-body">
                <div class="row form-group">
                  <div class="col-md-12">
                    <div>
                      <div class="col-md-2"><label>PFC No</label></div>
                      <div class="col-md-4"><label>Item Name</label></div>
                      <div class="col-md-2"><label>Family Count</label></div>
                      <div class="col-md-2"><label>Total Item Qty</label></div>
                      <div class="col-md-2"><label>Total Item Amt</label></div>
                    </div><br /><br />
                    <div id="tbody_id">
                      <div class="form-group">
                        <div class="col-md-2">6097</div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-2">5</div>
                        <div class="col-md-2">25</div>
                        <div class="col-md-2">2500</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2">6097</div>
                        <div class="col-md-4">Item 2</div>
                        <div class="col-md-2">5</div>
                        <div class="col-md-2">10</div>
                        <div class="col-md-2">500</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4"><strong>Total</strong></div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2"><strong>3000</strong></div>
                      </div>
                    </div>
                    <div id="tbody_id">
                      <div class="form-group">
                        <div class="col-md-2">6098</div>
                        <div class="col-md-4">Item 1</div>
                        <div class="col-md-2">5</div>
                        <div class="col-md-2">25</div>
                        <div class="col-md-2">2500</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2">6098</div>
                        <div class="col-md-4">Item 2</div>
                        <div class="col-md-2">5</div>
                        <div class="col-md-2">10</div>
                        <div class="col-md-2">500</div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4"><strong>Total</strong></div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2"><strong>3000</strong></div>
                      </div>
                    </div>
                    <hr />
                    <div id="tbody_id">
                      <div class="form-group">
                        <div class="col-md-2"></div>
                        <div class="col-md-4"><strong>Grand Total</strong></div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2"></div>
                        <div class="col-md-2"><strong>6000</strong></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
          <div class="box-footer">
            <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">View Summary</button>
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
    }</script>