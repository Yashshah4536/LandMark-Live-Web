<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_renew" name="frm_renew" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <div class="col-md-4">
              <label>Renew Date</label>
              <input class="form-control datepicker" type="text" id="txtDate" name="txtDate" value="<?php echo $details->rdate; ?>">
              <span class="help-block err"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <label>Message</label>
              <textarea class="form-control" rows="10" id="txtMessage" name="txtMessage"><?php echo $details->message; ?></textarea>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $details->id; ?>" />
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
