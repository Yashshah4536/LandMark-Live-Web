<div class="row">
  <div class="col-lg-12">
    <h2 class="section-title">Job Seeker Information</h2>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mb-4 mb-lg-0">
    <form method="post" class="form-horizontal" id="frm_employment" name="frm_employment" action="<?php echo SITE_URL ?>job_seeker/manage" enctype="multipart/form-data" >
      <div class="row">
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Select Member Name</option>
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
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Date of Birth">
        </div>
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Select Gender</option>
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
        <div class="col-8">
          <textarea class="form-control mb-3" placeholder="Address"></textarea> 
        </div>
        <div class="col-4">
          <image id="image_url" name="image_url" />

        </div>
      </div>
      <div class="row">
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Mobile No">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Landline No">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Email">
        </div>
      </div>
      <div class="row">
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Education Details">
        </div>
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Languages Known</option>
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
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Hobbies">
        </div>
      </div>
      <div class="row">
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Sector while seeking job</option>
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
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Select Experience</option>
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
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Profile Summary">
        </div>
      </div>

      <div class="row">
        <div class="col-2">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Exp From ">
        </div>
        <div class="col-2">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Exp To ">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Company Name">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Designation">
        </div>
      </div>

      <div class="row">

        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Job Profile">
        </div>
        <div class="col-4">
          <input type="text" class="form-control mb-3" id="loginPassword" name="loginPassword" placeholder="Core Competencies">
        </div>
        <div class="col-4">
          <select class="form-control select2">
            <option value="0">Soft Skills I am good at</option>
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
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Create Profile</button>
  </div>

</form>
</div>
</div>