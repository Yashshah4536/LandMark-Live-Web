<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_admin" name="frm_admin" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-6">
              <div class="box-header with-border">
                <h3 class="box-title">Non PFC User</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6" id="div_txtName">
                    <label for="txtName">NON PFC No:</label> <?php echo $user_details->non_pfc_no; ?>
                  </div>
                  <div class="col-md-6" id="div_txtName">
                    <label for="txtName">Name:</label> 
                    <a href="<?php echo SITE_URL . "apis/" . $user_details->file_name; ?>" target="_blank"><?php echo $user_details->name; ?></a>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">PFC No: </label> <?php echo $user_details->pfc_no; ?>
                  </div>
                  <div class="col-md-6" id="div_txtPassword">
                    <label for="txtPassword">Relation with Parent: </label> <?php echo $user_details->relation; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtMobile">
                    <label for="txtMobile">Mobile No: </label>  <?php echo $user_details->mobile_no; ?>
                  </div>
                  <div class="col-md-6" id="div_txtEmail">
                    <label for="txtEmail">Email: </label>  <?php echo $user_details->email; ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtBirthday">
                    <label for="txtBirthday">Birthday:</label>  <?php echo $user_details->birthdate; ?>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12" id="div_txtBirthday">
                    <label for="txtBirthday">Address: </label>  <?php echo $user_details->address; ?>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6" id="div_txtBirthday">
                    <label for="txtBirthday">Aadhar No:</label>  <?php echo $user_details->adhar_no; ?>
                  </div>
                  <div class="col-md-6" id="div_txtBirthday">
                    <label for="txtBirthday"><a href="<?php echo SITE_URL . "apis/" . $user_details->adhar_img; ?>" target="_blank">Aadhar Card </a></label>  
                  </div>
                </div>
              </div> 
            </div>
            <!-- Permissions -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Member Information</h3>
              </div>			  
			      	 <div class="box-body" style="    position: relative; overflow: auto;width: 100%;">
        	<table id="dt_education1" width="100%" class="table table-bordered table-hover">
              <thead width="100%">
            <tr width="100%">
                  <th>Name</th>
					<th>Photo</th>
					<th>Relation</th>
					<th>Mobile No</th>
					<th>Email</th>
					<th>Birthdate</th>
					<th>Action</th>
                </tr>
                </thead>
                <tbody >
				
				 <?php
                      foreach ($member_details as $list)
                      {
                          ?>
                          <tr>
                            <td><?php echo $list->name; ?></td>
                            <td><a href="<?php echo SITE_URL . $list->file_name; ?>" target="_blank">Photo</a></td>
                            <td><?php echo $list->relation; ?></td>
                            <td><?php echo $list->mobile_no; ?></td>
                            <td><?php echo $list->email; ?></td>
                            <td><?php echo $list->birthdate; ?></td>
                            <td>
                              <span class="btn default btn-xs bg-purple" id="edit_member" data="<?php echo $list->id; ?>" parent_id ="<?php echo $id; ?>"  ><i class="fa fa-edit i_link" title="Edit"></i>Edit</span>
                              <span class="btn default btn-xs bg-red" id="delete_member"data="<?php echo $list->id; ?>" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>
                            </td>
                          </tr>
                          <?php
                      }
                      ?>
				</tbody>
				</table>
      </div>
 		   </div>
          </div>
          <div class="row">
          </div>
        </div>
        <input type="hidden" id="parent_id" name="parent_id" value="<?php echo $id; ?>" />
        <div class="box-footer">
          <a href=" <?php echo SITE_URL; ?>report/non_pfc_edit/<?php echo $id; ?>" class="btn btn-primary">Edit</a>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>
<?php include_once('edit_nonpfc_user.php'); ?>
<script>


    function go_back()
    {
      history.go(-1);
    }
	</script>