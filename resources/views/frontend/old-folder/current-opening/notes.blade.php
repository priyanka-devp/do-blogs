@extends('frontend.layouts.app')
@section('content')
<style>
  .current-location {
    margin-left: 25px;
  }

  .current-data {
    font-size: 17px;
    padding:9px;
  }

  .current-opening-page {
    padding: 15px 23px;
  }
  .opening-data{
    width: 60%;
    display: block;
    margin-left: auto;
    margin-right: auto;
  }
  .opening-msg{
    border: 1px solid;
    padding: 13px;
    margin-top: 20px;
    margin-bottom: 21px;
  }
  #btnApply{
    background-color: #6b8e78;
    border-color: #6b8e78;
    font-family: 'Sofia Pro';
    font-size: 18px;
  }
  @media only screen and (max-width: 1024px){
    .opening-data{
      width: 100%;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }
  }
</style>
<?php $careerSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 7, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

<?php if($careerSlides->count()>0): ?>
<!-- ======= banner-======= -->
<div class="employee-support-banner">
  <?php foreach($careerSlides as $slideKey => $slideVal): ?>
  <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
  <div class="em-support-banner-title">
    <div class="custom-container">
      <h2 class="emp-banner-heading" style="color: #fff;">Career
      </h2>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<!-- ======= end banner- ======= -->

{{-- /opening form --}}
<div class="current-opening-page">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-xs-12">
        <h2 class="emp-page-heading text-center">Current Opening</h2>
      </div>
    </div>
    <?php 
      $solarSection =  DB::table('tblCurrentOpening')->select('*')->get();
     ?>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-xs-12">
        <div class="opening-data">
          <div class="d-flex current-data">
          @foreach($solarSection as $value)
            <div><b>Date:
                <input type="text" name="currentdate" value="<?php echo $value->currentdate; ?>" />
              </b></div>
            <div class="current-location"><b>Location:
                <input type="text" name="currentlocation" value="<?php echo $value->currentlocation; ?>" />
              </b></div>
          </div>
          <div class="opening-msg">
            <p><b>messages: </b>
            <span><?php echo $value->currentparagraph; ?></span>
            </p>
          </div>
          <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-primary" id="btnApply">Apply</button>
          </div>
        </div>
        @endforeach
      </div>


    </div>
  </div>
</div>
{{-- end --}}


<!--company section-->
<div class="emp-work-space-section">
  <div class="custom-container career-form">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-xs-12">
        <h2 class="emp-page-heading text-center">
          <?php echo $careerSlides[0]->txtBnrMainHeading; ?>
        </h2>
      </div>
      <div class="col-lg-12 col-md-12 col-xs-12">&nbsp;</div>
      <div class="col-lg-12 col-md-12 col-xs-12">&nbsp;</div>

      <div class="col-lg-12 col-md-12 col-xs-12 text-center">
        @if(Session::has('msg'))
        <small class="alert"
          style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;">
          {{Session::get('msg')}} </small>
        @endif
      </div>
      <div class="col-lg-12 col-md-12 col-xs-12">&nbsp;</div>
      <div class="col-lg-3 col-md-3 col-xs-12">&nbsp;
      </div>
      <div class="col-lg-6 col-md-6 col-xs-12">
        <form action="<?php echo URL::to('/'); ?>/submit-job-application" method="POST" enctype="multipart/form-data"
          name="frm-job-application" id="frm-job-application">
          <div class="form-row">
            <div class="form-group col-md-4">
              <input type="hidden" name="_token" value="{{ csrf_token() }}">
              <label for="fldFirstName">First Name</label>
              <input type="text" class="form-control" id="fldFirstName" name="fldFirstName" placeholder="First Name">
            </div>
            <div class="form-group col-md-4">
              <label for="fldFirstName">Middle Name</label>
              <input type="text" class="form-control" id="fldMiddleName" name="fldMiddleName" placeholder="Middle Name">
            </div>
            <div class="form-group col-md-4">
              <label for="fldFirstName">Last Name</label>
              <input type="text" class="form-control" id="fldLastName" name="fldLastName" placeholder="Last Name">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="fldEmail">Email</label>
              <input type="email" class="form-control" id="fldEmail" name="fldEmail" placeholder="Email">
            </div>
            <div class="form-group col-md-6">
              <label for="fldPhone">Phone</label>
              <input type="text" class="form-control" id="fldPhone" name="fldPhone" placeholder="Phone">
            </div>
          </div>
          <div class="form-group">
            <label for="fldAddress1">Address</label>
            <input type="text" class="form-control" id="fldAddress1" name="fldAddress1" placeholder="1234 Main St">
          </div>
          <div class="form-group">
            <label for="fldAddress2">Address 2</label>
            <input type="text" class="form-control" id="fldAddress2" name="fldAddress2"
              placeholder="Apartment, studio, or floor">
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="fldCity">City</label>
              <input type="text" class="form-control" id="fldCity" name="fldCity">
            </div>
            <div class="form-group col-md-4">
              <label for="fldState">State</label>
              <select id="fldState" name="fldCity" class="form-control">
                <option value="">Please Select</option>
                <option value="Andhra Pradesh">Andhra Pradesh</option>
                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                <option value="Assam">Assam</option>
                <option value="Bihar">Bihar</option>
                <option value="Chhattisgarh">Chhattisgarh</option>
                <option value="Goa">Goa</option>
                <option value="Gujarat">Gujarat</option>
                <option value="Haryana">Haryana</option>
                <option value="Himachal Pradesh">Himachal Pradesh</option>
                <option value="Jharkhand">Jharkhand</option>
                <option value="Karnataka">Karnataka</option>
                <option value="Kerala">Kerala</option>
                <option value="Madhya Pradesh">Madhya Pradesh</option>
                <option value="Maharashtra">Maharashtra</option>
                <option value="Manipur">Manipur</option>
                <option value="Meghalaya">Meghalaya</option>
                <option value="Mizoram">Mizoram</option>
                <option value="Nagaland">Nagaland</option>
                <option value="Odisha">Odisha</option>
                <option value="Punjab">Punjab</option>
                <option value="Rajasthan">Rajasthan</option>
                <option value="Sikkim">Sikkim</option>
                <option value="Tamil Nadu">Tamil Nadu</option>
                <option value="Telangana">Telangana</option>
                <option value="Tripura">Tripura</option>
                <option value="Uttarakhand">Uttarakhand</option>
                <option value="Uttar Pradesh">Uttar Pradesh</option>
                <option value="West Bengal">West Bengal</option>
              </select>
            </div>
            <div class="form-group col-md-4">
              <label for="fldZip">Zip</label>
              <input type="text" class="form-control" id="fldZip" name="fldZip">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="fldPositionApplied">Position Applied</label>
              <select id="fldPositionApplied" name="fldPositionApplied" class="form-control">
                <option value="">Please Select</option>
                <option value="Marketing Specialist">Marketing Specialist</option>
                <option value="Sales Manager">Sales Manager</option>
                <option value="Product Lead">Product Lead</option>
              </select>
            </div>
            <div class="form-group col-md-6">
              <label for="fldHear">How did you hear about us</label>
              <select id="fldHear" name="fldHear" class="form-control">
                <option value="">Please Select</option>
                <option value="LinkedIn">LinkedIn</option>
                <option value="Event">Event</option>
                <option value="Social Media">Social Media</option>
                <option value="Company Website">Company Website</option>
                <option value="Family / Friend">Family / Friend</option>
                <option value="Other">Other</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="fldResume">Upload Your Resume</label>
            <input type="file" class="form-control" id="fldResume" name="fldResume" ldngID="resumeloading"
              txtBxID="txtResume">
            <div id="resumeloading"></div>
            <input type="hidden" id="txtResume" name="txtResume">
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary" id="btnApply" name="btnApply">Apply</button>
          </div>
          
        </form>
      </div>
      <div class="col-lg-3 col-md-3 col-xs-12">
      </div>
    </div>
  </div>
</div>
@endsection