<div id="add_new_payment" class="modal fade"  aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_paid" name="frm_paid" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Paid Amount of Education Requests.</h4>
        </div>
        <div class="modal-body">
          <div class="row form-group">
            <div class="col-xs-12" id="div_paidtxtAmount">
              <label for="paidtxtAmount">Amount</label>
              <input type="text" class="form-control" id="paidtxtAmount" required name="paidtxtAmount" onblur="input_require($('#paidtxtAmount'), 'Amount cannot be empty');" placeholder="Amount">
              <span class="help-block err" id="err_paidtxtAmount"></span>
            </div>
          </div>
		  <div class="row form-group">
            <div class="col-xs-12" id="div_datepicker">
              <label for="datepicker">Date</label>
              <input type="text" class="form-control" readonly class="" required id="datepicker" name="paidtxtdatePicker" placeholder="Date">
              <span class="help-block err" id="err_datepicker"></span>
            </div>
          </div>
		  <div class="row form-group">
            <div class="col-xs-12" id="div_txtRemarks">
              <label for="paidtxtRemarks">Remarks</label>
              <textarea class="form-control" id="paidtxtRemarks" name="paidtxtRemarks" required onblur="input_require($('#paidtxtRemarks'), 'Remarks cannot be empty');" placeholder="Remarks"></textarea>
              <span class="help-block err" id="err_paidtxtRemarks"></span>
            </div>
          </div>
		  <input type="hidden" id="paidtxt_id" name="paidtxt_id" value="" />
          <input type="hidden" id="paidpfc_no" name="paidpfc_no" value="" />
          <input type="hidden" id="datamainamttxt" name="datamainamttxt" value="" />
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">To Be Paid</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8/jquery-ui.min.js"></script>
<link type="text/css" rel="Stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/start/jquery-ui.css" />
<script type="text/javascript">
    $(function () {
        Date.prototype.ddmmyyyy = function () {
            var dd = this.getDate().toString();
            var mm = (this.getMonth() + 1).toString();
            var yyyy = this.getFullYear().toString();
            return (dd[1] ? dd : "0" + dd[0]) + "-" + (mm[1] ? mm : "0" + mm[0]) + "-" + yyyy;
        };
        $("#datepicker").datepicker({ dateFormat: "dd-mm-yy" });
        $("#datepicker").on('change', function () {
			
			var todaysDate = new Date().ddmmyyyy();
			var date = Date.parse($(this).val());
			
			if (date > Date.now()) {
				alert('Selected date must be less than today date');
				$(this).val('');
			}
        });
    });            
</script>
