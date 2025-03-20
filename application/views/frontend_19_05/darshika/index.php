<div class="row">
  <div class="col-lg-12">
    <h2 class="section-title">Darshika Book</h2>
  </div>
</div>
<div class="row">
  <div class="col-lg-12 mb-4 mb-lg-0">
    <h5>Enter searching text below and get family details</h5>
    <form method="post" class="form-horizontal" id="frm_darshika" name="frm_darshika" action="<?php echo SITE_URL ?>social/darshika/search/result" enctype="multipart/form-data" >
      <div class="row">
        <div class="col-3">
          <input type="text" class="form-control mb-3" id="txtPfcno" name="txtPfcno" placeholder="PFC No">
        </div>
        <div class="col-3">
          <input type="text" class="form-control mb-3" id="txtFirstName" name="txtFirstName" placeholder="First Name">
        </div>
        <div class="col-3">
          <input type="text" class="form-control mb-3" id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name">
        </div>
        <div class="col-3">
          <select class="form-control select2" id="ddlFamilySurname" name="ddlFamilySurname">
            <option value="0">Family Surname</option>
            <?php
            foreach ($family_surnames as $family_surname)
            {
                echo '<option value = ' . $family_surname->id . '>' . $family_surname->name . '</option>';
            }
            ?>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="col-3">
          <select class="form-control select2" id="ddlVatani" name="ddlVatani">
            <option value="0">Vatani</option>
            <?php
            foreach ($vatanis as $vatani)
            {
                echo '<option value = ' . $vatani->id . '>' . $vatani->name . '</option>';
            }
            ?>
          </select>
        </div>
        <div class="col-3">
          <select class="form-control select2" id="ddlCountry" name="ddlCountry">
            <option value="0">Country</option>
            <?php
            foreach ($countries as $country)
            {
                echo '<option value = ' . $country->id . '>' . $country->name . '</option>';
            }
            ?>
          </select>
        </div>
        <div class="col-3">
          <select class="form-control select2" id="ddlCity" name="ddlCity">
            <option value="0">City</option>
            <?php
            foreach ($cities as $city)
            {
                echo '<option value = ' . $city->id . '>' . $city->name . '</option>';
            }
            ?>
          </select>
        </div>
      </div>

  </div>
  <br/><br/><br/>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Search Family</button>
  </div>
</form>
</div>
<div class="row">


  <div class="col-6">
    <div class="text-center">
      <h3 class="text-center">Dhanera Statistics</h3> <br />
    </div>

    <table style="border: 1px solid; width: 100%" border="1" >
      <tr>
        <th style="padding: 10px;">City</th>
        <th style="padding: 10px;">Families</th>
        <th style="padding: 10px;">Members</th>
      </tr>
      <tr>
        <td style="padding: 10px;">Mumbai</td>
        <td><?php echo get_total_families("Dhanera", "Mumbai", "India") ?></td>
        <td><?php echo get_total_members("Dhanera", "Mumbai", "India") ?></td>
      </tr>

      <tr>
        <td style="padding: 10px;">Surat</td>
        <td><?php echo get_total_families("Dhanera", "Surat", "India") ?></td>
        <td><?php echo get_total_members("Dhanera", "Surat", "India") ?></td>
      </tr>

      <tr>
        <td style="padding: 10px;">Rest</td>
        <td><?php echo get_total_families("Dhanera", "Rest", "India") ?></td>
        <td><?php echo get_total_members("Dhanera", "Rest", "India") ?></td>
      </tr>

      <tr>
        <td style="padding: 10px;">Foreign</td>
        <td><?php echo get_total_families("Dhanera", "", "World") ?></td>
        <td><?php echo get_total_members("Dhanera", "", "World") ?></td>
      </tr>
    </table>
  </div>
  
  <div class="col-6">
    <div class="text-center">
      <h3 class="text-center">Khimat Statistics</h3> <br />
    </div>

    <table style="border: 1px solid; width: 100%" border="1" >
      <tr>
        <th style="padding: 10px;">City</th>
        <th style="padding: 10px;">Families</th>
        <th style="padding: 10px;">Members</th>
      </tr>
      <tr>
        <td style="padding: 10px;">Mumbai</td>
        <td><?php echo get_total_families("Khimat", "Mumbai", "India") ?></td>
        <td><?php echo get_total_members("Khimat", "Mumbai", "India") ?></td>
      </tr>

      <tr>
        <td style="padding: 10px;">Surat</td>
        <td><?php echo get_total_families("Khimat", "Surat", "India") ?></td>
        <td><?php echo get_total_members("Khimat", "Surat", "India") ?></td>
      </tr>

      <tr>
        <td style="padding: 10px;">Rest</td>
        <td><?php echo get_total_families("Khimat", "Rest", "India") ?></td>
        <td><?php echo get_total_members("Khimat", "Rest", "India") ?></td>
      </tr>

      <tr>
        <td style="padding: 10px;">Foreign</td>
        <td><?php echo get_total_families("Khimat", "", "World") ?></td>
        <td><?php echo get_total_members("Khimat", "", "World") ?></td>
      </tr>
    </table>
  </div>
</div>
</div>