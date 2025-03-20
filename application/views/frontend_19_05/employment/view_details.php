<div class="row">
  <div class="col-md-3 mb-3">
    <img class="img-fluid" style="width: 40%" src="<?php echo $details->profile_pic_url; ?>" alt="teacher">
  </div>
  <div class="col-md-9 mb-9">
    <h3><?php echo $details->name; ?></h3>
    <h6 class="text-color"><?php echo $details->edu_details; ?>, <?php echo $details->designation; ?></h6>
    <p class="mb-9">Experience: <?php echo $details->experience; ?></p>
    <p class="mb-9">Company Name: <?php echo $details->company_name; ?></p>
    <p class="mb-9">Sector Name: <?php echo $details->sector_name; ?></p>
    <p class="mb-9">Exp: <?php echo $details->exp_from . " to " . $details->exp_to; ?></p>
    <div class="row">
      <div class="col-md-6 mb-5 mb-md-0">
        <h4 class="mb-4">CONTACT INFO:</h4>
        <ul class="list-unstyled">
          <li class="mb-3"><strong>Landline No: </strong><?php echo $details->landline_no; ?></li>
          <li class="mb-3"><strong>Email: </strong><?php echo $details->email; ?></li>
          <li class="mb-3"><strong>Address: </strong><?php echo $details->address; ?></li>
          <li class="mb-3"><strong>Mobile No: </strong><?php echo $details->mobile_no; ?></li>
        </ul>
      </div>
      <div class="col-md-6">
        <h4 class="mb-4">SUMMARY OF INTERESTS</h4>
        <ul class="list-unstyled">
          <li class="mb-3"><strong>Hobbies: </strong><?php echo $details->hobbies; ?></li>
          <li class="mb-3"><strong>Known Languages: </strong><?php echo $details->languages; ?></li>
          <li class="mb-3"><strong>Skills: </strong><?php echo $details->skills; ?></li>
          <li class="mb-3"><strong>Competence: </strong><?php echo $details->core_competence; ?></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-12">
    <h4 class="mb-4">Profile Details</h4>
    <p class="mb-5"><?php echo $details->profile; ?></p>
    <p class="mb-5"><?php echo $details->job_profile; ?></p>

  </div>
</div>