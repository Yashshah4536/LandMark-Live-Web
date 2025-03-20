<div id="add_new_payment" class="modal fade"  aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_payment" name="frm_payment" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Pay to Requested Education Loan.</h4>
        </div>
        <div class="modal-body">
          <div class="row form-group">
            <div class="col-xs-12" id="div_txtAmount">
              <label for="txtAmountToPay">Amount To Pay</label>
              <input type="text" class="form-control" id="txtAmountToPay" required name="txtAmountToPay" onblur="input_require($('#txtAmountToPay'), 'Amount cannot be empty');" placeholder="Amount">
              <span class="help-block err" id="err_txtAmount"></span>
            </div>
          </div>
          <div class="row form-group">
            <div class="col-xs-12" id="div_datepicker">
              <label for="datepicker">Date</label>
              <input type="text" class="form-control" class=" datepicker" required id="datepicker" name="datepicker" placeholder="Date" required>
              <span class="help-block err" id="err_datepicker"></span>
            </div>
          </div>
          <div class="row form-group">
            <div class="col-xs-12" id="div_txtRemarks">
              <label for="txtRemarks">Remarks</label>
              <textarea class="form-control" id="txtRemarks" name="txtRemarks" required onblur="input_require($('#txtRemarks'), 'Remarks cannot be empty');" placeholder="Remarks"></textarea>
              <span class="help-block err" id="err_txtRemarks"></span>
            </div>
          </div>
          <input type="hidden" id="is_edit" name="is_edit" value="0" />
          <input type="hidden" id="payment_id" name="payment_id" value="" />
          <input type="hidden" id="request_id" name="request_id" value="" />
          <input type="hidden" id="paidpfc_no" name="paidpfc_no" value="" />
          <input type="hidden" id="pending_amt" name="pending_amt" value="" />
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
                    $("#datepicker").datepicker({autoclose: true, format: "dd/mm/yyyy"});
                    $("#datepicker").on('change', function () {

                      var dateParts = $(this).val().split("/");

                      var dateObject = new Date(dateParts[2], dateParts[1] - 1, dateParts[0]); 

                      var todaysDate = Date.now();

                      if (dateObject > todaysDate) {
                        alert('Selected date must be less than today date');
                        $(this).val('');
                      }
                    });
                  });
</script>
