<div id="add_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_category" name="frm_category" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Category Details</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_txtParent"> 
              <label for="parent_id">Parent Category</label>
			  <select class="form-control" name="parent_id" id="parent_id">
			  <?php
				$CI =& get_instance();
				$CI->load->model('listing_model');
				$result= $CI->listing_model->category_list_parent();   
				echo '<option value="0">Select Parent Category</option>';
				  foreach($result as $row){	
						if($data->parent_id == $row['id']){
							echo '<option selected value="'.$row['id'].'">'.$row['name'].'</option>';
						}else{
							echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
						}
					}
				?>
			</select>
             </div>
			<div class="col-md-12" id="div_txtName">
              <label for="txtName">Category Name</label>
              <input type="text" class="form-control" id="txtName" value="<?php echo $data->name; ?>" onblur="input_require($('#txtName'), 'Name cannot be empty');" placeholder="Name">
              <span class="help-block err" id="err_txtName"></span>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
