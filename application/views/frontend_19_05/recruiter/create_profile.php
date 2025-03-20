<div class="row">
  <div class="col-lg-12">
    <h2 class="section-title">Recruiter Profile</h2>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mb-4 mb-lg-0">
    <form method="post" class="form-horizontal" id="frm_recruiter" name="frm_recruiter" action="<?php echo SITE_URL ?>job_seeker/manage" enctype="multipart/form-data" >

      <div class="row">
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Company Name">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Employer's Name">
        </div>
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Sector</option>
            <?php
            $skills = $skills['data'];
            foreach ($skills as $skill)
            {
                if (strpos($data->skills, $skill->name) !== false)
                {
                    echo '<option value = ' . $skill->id . ' selected>' . $skill->name . '</option>';
                }
                else
                {
                    echo '<option value = ' . $skill->id . '>' . $skill->name . '</option>';
                }
            }
            ?>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <textarea class="form-control mb-3" placeholder="Address"></textarea> 
        </div>
      </div>

      <div class="row">
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Landline No">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Mobile No">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Email">
        </div>
      </div>


  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Create Profile</button>
  </div>

</form>
</div>
</div>