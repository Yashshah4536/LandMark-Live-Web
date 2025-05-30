<style>
  @media (max-width: 767px) {
    td a img {
      width: 70% !important; /* Increase image size on small devices */
    }
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <div class="row">
          <div class="col-md-12">
            <table class="table text-center" width="100%" style="color: BLACK;">
              <tr style="font-size: 25px; font-weight: bold; text-align: center; color: red;">
                <td colspan="3">SR NO: <?php echo $details->SN; ?></td>
              </tr>
              <tr style="font-size: 12px; font-weight: bold; text-align: center; color: #3c8dbc;">
                <td colspan="3"><?php echo "Last Updated On " . $details->udate; ?></td>
              </tr>
              <tr>
                <td style="width: 30%; text-align: center; vertical-align: middle;">
                  <a href="<?php echo $details->Candidate_Father_Photo_Url; ?>">
                    <img class="img-responsive" src="<?php echo $details->Candidate_Father_Photo_Url; ?>" style="width: 45%; height: auto; display: block; margin: 0 auto;">
                  </a>
                </td>
                <td style="width: 40%; text-align: center; vertical-align: middle;">
                  <a href="<?php echo $details->Candidate_Photo_Url; ?>">
                    <img class="img-responsive" src="<?php echo $details->Candidate_Photo_Url; ?>" style="width: 50%; height: auto; display: block; margin: 0 auto;">
                  </a>
                </td>
                <td style="width: 30%; text-align: center; vertical-align: middle;">
                  <a href="<?php echo $details->Candidate_Mother_Photo_Url; ?>">
                    <img class="img-responsive" src="<?php echo $details->Candidate_Mother_Photo_Url; ?>" style="width: 45%; height: auto; display: block; margin: 0 auto;">
                  </a>
                </td>
              </tr>
              <tr style="background-color: green; font-size: 20px; font-weight: bold; text-align: center; color: white;">
                <td colspan="3">BASIC DETAILS</td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>NAME</td>
                <td colspan="2"><?php echo $details->Candidate_Name; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>DATE OF BIRTH</td>
                <td colspan="2"><?php echo $details->Date_Of_Birth; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>HEIGHT</td>
                <td colspan="2"><?php echo $details->Height; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>MARITAL STATUS</td>
                <td colspan="2"><?php echo $details->Maritial_Status; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>FOOD</td>
                <td colspan="2"><?php echo $details->Food; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>BLOOD GROUP</td>
                <td colspan="2"><?php echo $details->Blood_Group; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>PHYSICAL DISABLITY</td>
                <td colspan="2"><?php echo $details->Special; ?></td>
              </tr>
              <tr style="background-color: blue; font-size: 20px; font-weight: bold; text-align: center; color: white;">
                <td colspan="3">FAMILY DETAILS</td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>FAMILY SURNAME</td>
                <td colspan="2"><?php echo $details->Family_Surname; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>POSTAL SURNAME</td>
                <td colspan="2"><?php echo $details->Postal_Surname; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>FATHER NAME</td>
                <td colspan="2"><?php echo $details->Father_Name; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>MOTHER NAME</td>
                <td colspan="2"><?php echo $details->Mother_Name; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>GRAND FATHER</td>
                <td colspan="2"><?php echo $details->Grand_Father; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>GREAT GRAND FATHER</td>
                <td colspan="2"><?php echo $details->Great_Grand_Father; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>GRAND MOTHER</td>
                <td colspan="2"><?php echo $details->Grand_Mother; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>NO. OF BROTERS</td>
                <td colspan="2"><?php echo $details->No_Of_Brothers; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>NO. OF SISTERS</td>
                <td colspan="2"><?php echo $details->No_Of_Sisters; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>NATIVE PLACE</td>
                <td colspan="2"><?php echo $details->Native_Place; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>GACHCHH</td>
                <td colspan="2"><?php echo $details->Gachchh; ?></td>
              </tr>
              <tr style="background-color: orange; font-size: 20px; font-weight: bold; text-align: center; color: white;">
                <td colspan="3">PROFESSIONAL INFORMATION</td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>CURRENT EDUCATION</td>
                <td colspan="2"><?php echo $details->Study_Running; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>DEGREE</td>
                <td colspan="2"><?php echo $details->Degree; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>DEGREE DETAIL</td>
                <td colspan="2"><?php echo $details->Degree_Details; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>PRESENT ACTIVITY</td>
                <td colspan="2"><?php echo $details->Present_Work; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>BUSINESS TYPE</td>
                <td colspan="2"><?php echo $details->Type_Of_Business; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>BUSINESS COMPANY</td>
                <td colspan="2"><?php echo $details->Business_Company_Name; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>JOB TYPE</td>
                <td colspan="2"><?php echo $details->Type_Of_Job; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>JOB POST</td>
                <td colspan="2"><?php echo $details->Post_Of_Job; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>JOB COMPANY</td>
                <td colspan="2"><?php echo $details->Job_Company_Name; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>STAYING CITY</td>
                <td colspan="2"><?php echo $details->Stay_City; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>COUNTRY</td>
                <td colspan="2"><?php echo $details->Stay_Country; ?></td>
              </tr>
              <tr style="background-color: yellowgreen; font-size: 20px; font-weight: bold; text-align: center; color: white;">
                <td colspan="3">KUNDLI INFORMATION</td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>BELIEVE IN JANMAKSHAR</td>
                <td colspan="2"><?php echo $details->Janmakshar; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>WISH TO MATCH JANMAKSHAR</td>
                <td colspan="2"><?php echo $details->Kundali_Melap; ?></td>
              </tr>
              <tr style="background-color: blueviolet; font-size: 20px; font-weight: bold; text-align: center; color: white;">
                <td colspan="3">MOSAL INFROMATION</td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>GRAND FATHER</td>
                <td colspan="2"><?php echo $details->Mosal_Grand_Father; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>GREAT GRAND FATHER</td>
                <td colspan="2"><?php echo $details->Mosal_Great_Grand_Father; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>GRAND MOTHER</td>
                <td colspan="2"><?php echo $details->Mosal_Grand_Mother; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>FAMILY SURNAME</td>
                <td colspan="2"><?php echo $details->Mosal_Family_Surname; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>NATIVE NAME</td>
                <td colspan="2"><?php echo $details->Mosal_Native; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>RELIGION</td>
                <td colspan="2"><?php echo $details->Mosal_Religion; ?></td>
              </tr>
              <tr style="background-color: gray; font-size: 20px; font-weight: bold; text-align: center;">
                <td colspan="3">CONTACT DETAILS</td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>RESPONSIBLE CONTACT PERSONE</td>
                <td colspan="2"><?php echo $details->Vadil_Name; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>LANDMARK PFC</td>
                <td colspan="2"><?php echo $details->Landmark_Pfc; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>RELATION WITH CANDIDATE</td>
                <td colspan="2"><?php echo $details->Relation; ?></td>
              </tr>
              <tr style="background-color: white;">
                <td>MOBILE NUMBER</td>
                <td colspan="2"><?php echo $details->Mobile; ?></td>
              </tr>
              <tr style="background-color: lightgray;">
                <td>LANDLINE NUMBER</td>
                <td colspan="2"><?php echo $details->LandLine; ?></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
      </div>
    </div>
  </div>
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
<?php include_once('view_image.php'); ?>
