<div id="view_request" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_request" name="frm_request" enctype="multipart/form-data" >
    <div class="modal-dialog" style="width: 60%">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Medical Requests</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-2">
              <label for="txtName">PFC No</label> 
              <div id="div_pfc"></div>
            </div>
            <div class="col-md-4">
              <label for="txtName">Applicant Name</label> 
              <div id="div_applicantName"></div>
            </div>
            <div class="col-md-3">
              <label for="txtName">Famliy Head No</label> 
              <div id="div_FamilyHeadNo"></div>
            </div>
            <div class="col-md-3">
              <label for="txtName">Applicant No</label> 
              <div id="div_applicantNo"></div>
            </div>
          </div>
        </div>
        <div class="modal-body" style="position: relative; overflow: auto;width: 100%;">
          <table id="dt_medical_request_view" width="100%" class="table table-bordered table-hover">
            <thead width="100%">
              <tr width="100%">
                <th>Expense Type</th>
                <th>Application Date</th>
                <th>Hospital Name /<br/>Insurance Company Name</th>
                <th>Applied Amount</th>
                <th>Verified Amount</th>
                <th>Approved Amount</th>
                <th>Amount Paid</th>
                <th>Paid Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody >
            </tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
