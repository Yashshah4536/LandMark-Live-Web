<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 

        <div class="row">
          <div class="col-md-4">
            <label>PFC No: </label>
            <?php echo $pfc_no; ?>
          </div>
        </div>
      </div>

      <!-- /.box-header -->
      <div class="box-body">
        <?php
        if (count($details) > 0) 
        {
        ?>
        <div style="position: relative; overflow: auto;width: 100%;">
        <table id="dt_task_details" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Name</th>
              <th>Request Type</th>
              <th>Field Name</th>
              <?php
              if ($status == 1)
              {
              ?>
                <th>Field Value</th>
              <?php
              }
              else
              {
              ?>
                <th>Original Field Value</th>
                <th width="25%">New Field Value</th>
              <?php
              }
              ?>
              <th width="8%">Status</th>
              <th width="10%">Application Date</th>
              <th width="10%">Operation Date</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($details as $list) 
            {
              $field_name = $list->field_name;
            ?>
              <tr>
                <input type="hidden" id="ids" name="ids" class="ids" value="<?php echo $list->id; ?>" >
                <td><?php echo $list->member_name; ?></td>
                <td><?php echo $list->request_type; ?></td>
                <td><?php echo $list->field_display_name; ?></td>
                <td>
                <?php
                if ($status == 1)
                {
                  if ($field_name == "file_name")
                  {
                ?>
                  <a href="<?php echo $list->field_original_value; ?>" target="_blank">
                    <img src ="<?php echo $list->field_original_value; ?>" width="50px;"/>
                  </a>
                <?php
                  }
                  else if ($field_name == "send_sms" || $field_name == "whatsapp" || $field_name == "send_email" || $field_name == "is_exists")
                  {
                    echo $list->field_value == 1 ? 'Yes' : 'No';
                  }
                  else
                  {
                    echo $list->field_value;
                  }
                }
                else
                {
                  if ($field_name == "file_name")
                  {
                ?>
                  <a href="<?php echo $list->field_original_value; ?>" target="_blank">
                    <img src ="<?php echo $list->field_original_value; ?>" width="50px;"/>
                  </a>
                <?php
                  }
                  else
                  {
                    echo $list->field_original_value;
                  }
                  ?>
                </td>
                <td width="25%">
                  <?php
                  if ($status == 0 && $list->actual_request_type == 0)
                  {
                    if ($field_name == "send_sms" || $field_name == "whatsapp" || $field_name == "send_email" || $field_name == "is_exists")
                    {
                  ?>
                      <select class="form-control" id="value_<?php echo $list->id;?>" name="value_<?php echo $list->id;?>">
                        <option value = "1" <?php if ($list->field_value == 1) echo 'selected="selected"';?>>Yes</option>
                        <option value = "0" <?php if ($list->field_value == 0) echo 'selected="selected"';?>>No</option>
                      </select>
                  <?php
                    }
                    else if ($field_name == "birthdate" || $field_name == "death_date")
                    {
                  ?>
                      <input class="form-control datepicker" type="text" id="value_<?php echo $list->id; ?>" name="value_<?php echo $list->id; ?>" value="<?php echo $list->field_value; ?>">
                  <?php
                    }
                    else if ($field_name == "file_name")
                    {
                  ?>
                      <a href="<?php echo $list->field_value; ?>" target="_blank">
                        <img src ="<?php echo $list->field_value; ?>" width="50px;"/>
                      </a>
                      <br/><br/>
                      <input type="file" class="form-control" id="value_<?php echo $list->id; ?>" name="value_<?php echo $list->id; ?>" value="<?php echo $list->field_value; ?>" >
                  <?php
                    }
                    else if ($field_name == "no_change")
                    {
                  ?>
                      <?php echo $list->field_value; ?>
                  <?php
                    }
                    else
                    {
                  ?>
                      <input class="form-control" style="width: 280px;" type="text" id="value_<?php echo $list->id; ?>" name="value_<?php echo $list->id; ?>" value="<?php echo $list->field_value; ?>">
                  <?php
                    }
                  }
                  else
                  {
                    echo $list->field_value;
                  }
                }
                ?>
                </td>
                <td><?php echo $list->status; ?></td>
                <td><?php echo $list->cdate; ?></td>
                <td><?php echo $list->udate; ?></td>
              </tr>
            <?php
            }
            ?>          
          </tbody>
        </table>
        </div>
        <?php
        }
        ?>
        <?php
        if (count($landline_numbers) > 0) 
        {
        ?>
        <div style="position: relative; overflow: auto;width: 100%;">
        <table id="dt_landline_nos" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th width="30%">Landline Name</th>
              <th>Landline Number</th>
              <th width="8%">Status</th>
              <th width="10%">Application Date</th>
              <th width="10%">Operation Date</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($landline_numbers as $list) 
            {
            ?>
              <tr>
                <input type="hidden" id="l_ids" name="l_ids" class="l_ids" value="<?php echo $list->id; ?>" >
                <?php
                if ($status == 0)
                {
                ?>
                  <td> 
                    <input class="form-control" type="text" id="l_name_<?php echo $list->id; ?>" name="l_name_<?php echo $list->id; ?>" value="<?php echo $list->landline_name; ?>">
                  </td>
                  <td> 
                    <input class="form-control" type="text" id="l_no_<?php echo $list->id; ?>" name="l_no_<?php echo $list->id; ?>" value="<?php echo $list->landline_no; ?>">
                  </td>
                <?php
                }
                else
                {
                ?>
                  <td><?php echo $list->landline_name; ?></td>
                  <td><?php echo $list->landline_no; ?></td>
                <?php
                }
                ?>
                <td><?php echo $list->status; ?></td>
                <td><?php echo $list->cdate; ?></td>
                <td><?php echo $list->udate; ?></td>
              </tr>
            <?php
            }
            ?>          
          </tbody>
        </table>
        </div>
        <?php
        }
        ?>          
        <?php
        if (count($mobile_numbers) > 0) 
        {
        ?>
        <div style="position: relative; overflow: auto;width: 100%;">
        <table id="dt_mobile_nos" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th width="30%">Mobile Name</th>
              <th>Mobile Number</th>
              <th width="8%">Send SMS</th>
              <th width="8%">Whatsapp</th>
              <th width="8%">Status</th>
              <th width="10%">Application Date</th>
              <th width="10%">Operation Date</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($mobile_numbers as $list) 
            {
            ?>
              <tr>
                <input type="hidden" id="m_ids" name="m_ids" class="m_ids" value="<?php echo $list->id; ?>" >
                <?php
                if ($status == 0)
                {
                ?>
                  <td> 
                    <input class="form-control" type="text" id="m_name_<?php echo $list->id; ?>" name="m_name_<?php echo $list->id; ?>" value="<?php echo $list->mobile_name; ?>">
                  </td>
                  <td> 
                    <input class="form-control" type="text" id="m_no_<?php echo $list->id; ?>" name="m_no_<?php echo $list->id; ?>" value="<?php echo $list->mobile_no; ?>">
                  </td>
                  <td>
                    <select class="form-control" id="m_send_<?php echo $list->id;?>" name="m_send_<?php echo $list->id;?>">
                      <option value = "1" <?php if ($list->send_sms == 1) echo 'selected="selected"';?>>Yes</option>
                      <option value = "0" <?php if ($list->send_sms == 0) echo 'selected="selected"';?>>No</option>
                    </select>
                  </td>
                  <td>
                    <select class="form-control" id="m_whatsapp_<?php echo $list->id;?>" name="m_whatsapp_<?php echo $list->id;?>">
                      <option value = "1" <?php if ($list->whatsapp == 1) echo 'selected="selected"';?>>Yes</option>
                      <option value = "0" <?php if ($list->whatsapp == 0) echo 'selected="selected"';?>>No</option>
                    </select>
                  </td>
                <?php
                }
                else
                {
                ?>
                  <td><?php echo $list->mobile_name; ?></td>
                  <td><?php echo $list->mobile_no; ?></td>
                  <td><?php echo $list->send_sms_name; ?></td>
                  <td><?php echo $list->whatsapp_name; ?></td>
                <?php
                }
                ?>
                <td><?php echo $list->status; ?></td>
                <td><?php echo $list->cdate; ?></td>
                <td><?php echo $list->udate; ?></td>
              </tr>
            <?php
            }
            ?>          
          </tbody>
        </table>
        </div>
        <?php
        }
        ?>
        <?php
        if (count($emails) > 0) 
        {
        ?>
        <div style="position: relative; overflow: auto;width: 100%;">
        <table id="dt_emails" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th width="30%">Email Name</th>
              <th>Email Address</th>
              <th width="8%">Send Email</th>
              <th width="8%">Status</th>
              <th width="10%">Application Date</th>
              <th width="10%">Operation Date</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($emails as $list) 
            {
            ?>
              <tr>
                <input type="hidden" id="e_ids" name="e_ids" class="e_ids" value="<?php echo $list->id; ?>" >
                <?php
                if ($status == 0)
                {
                ?>
                  <td> 
                    <input class="form-control" type="text" id="e_name_<?php echo $list->id; ?>" name="e_name_<?php echo $list->id; ?>" value="<?php echo $list->email_name; ?>">
                  </td>
                  <td> 
                    <input class="form-control" type="text" id="e_address_<?php echo $list->id; ?>" name="e_address_<?php echo $list->id; ?>" value="<?php echo $list->email_address; ?>">
                  </td>
                  <td>
                    <select class="form-control" id="e_send_<?php echo $list->id;?>" name="e_send_<?php echo $list->id;?>">
                      <option value = "1" <?php if ($list->send_email == 1) echo 'selected="selected"';?>>Yes</option>
                      <option value = "0" <?php if ($list->send_email == 0) echo 'selected="selected"';?>>No</option>
                    </select>
                  </td>
                <?php
                }
                else
                {
                ?>
                  <td><?php echo $list->email_name; ?></td>
                  <td><?php echo $list->email_address; ?></td>
                  <td><?php echo $list->send_email_name; ?></td>
                <?php
                }
                ?>
                <td><?php echo $list->status; ?></td>
                <td><?php echo $list->cdate; ?></td>
                <td><?php echo $list->udate; ?></td>
              </tr>
            <?php
            }
            ?>          
          </tbody>
        </table>
        </div>
        <?php
        }
        ?>
      </div>
      <!-- /.box-body -->
      <div class="box-footer">
        <?php
        if ($status == 0)
        {
        ?>
        <div class="row">
          <div class="col-md-4" id="div_ddlStatus">
            <label>Reason</label><br/>
            <select class="form-control" id="ddlReason" name="ddlReason" required>
              <option value="">Select Reason</option>
              <option value="Wrong Address">Wrong Address</option>
              <option value="Wrong Other Details">Wrong Other Details</option>
            </select>
          </div>
        </div>
        <?php
        }
        ?>
        <br/>
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        <?php
        if ($status == 0)
        {
        ?>
          <button type="button" id="btn_approve" class="btn btn-primary" style="background: green;" onclick="approve_all(this);">Approve All</button>
          <button type="button" id="btn_reject" class="btn btn-primary" style="background: red;" onclick="reject_all(this);">Reject All</button>
        <?php
        }
        ?>
      </div>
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
