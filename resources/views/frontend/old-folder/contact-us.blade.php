@extends('frontend.layouts.app')

@section('content')
<style>

    .emp-work-space-section .about-comp-list{
        margin-left: 40px;
    }

    .emp-work-space-section .about-comp-list p {
        font-family: 'Sofia Pro';
        color: #181713;
        font-size: 18px;
        line-height: 28px;
        font-weight: 300;
        margin-top: 20px;
        position: relative;
        list-style: none;
    }
    
    .emp-work-space-section .about-comp-list p:before {
        content: "";
        width: 16px;
        height: 5px;
        background-color: #6b8e78;
        position: absolute;
        left: -32px;
        top: 14px;
    }
</style>
<?php $contactSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 8, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

<?php if($contactSlides->count()>0): ?>
<!-- ======= banner-======= -->  
<div class="employee-support-banner">
    <?php foreach($contactSlides as $slideKey => $slideVal): ?>
	    <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
		<div class="em-support-banner-title">
			<div class="custom-container">
				<h2 class="emp-banner-heading">Contact Us</h2>
			</div>
		</div>
    <?php endforeach; ?>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>
 
            <?php $footerContactInformation =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1005, 'intType' =>1])->first(); ?>	
			<!--company section-->
			<div class="emp-work-space-section">
				<div class="custom-container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-xs-12">
							<h2 class="emp-page-heading"><?php echo $contactSlides[0]->txtBnrMainHeading; ?></h2>
						</div>
						<div class="col-lg-12 col-md-12 col-xs-12">&nbsp;</div>
								
						<div class="col-lg-12 col-md-12 col-xs-12">		
            				@if(Session::has('msg'))
            					<small class="alert" style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;">  {{Session::get('msg')}} </small>
            				@endif
				        </div>
						<div class="col-lg-6 col-md-6 col-xs-12">
                            <form action="<?php echo URL::to('/'); ?>/submit-contact-query" method="POST" enctype="multipart/form-data" id="frmContactform">
                              <div class="form-row">
                                <div class="form-group col-md-6">
								    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                  <label for="fldFirstName">First Name</label>
                                  <input type="text" class="form-control" id="fldFirstName" name="fldFirstName" placeholder="First Name">
                                </div>
                                <div class="form-group col-md-6">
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
                                <label for="fldAddress2">Comments</label>
                                <textarea class="form-control" id="fldComments" name="fldComments" placeholder="Comments" rows="4"></textarea>
                              </div>
                              <button type="submit" class="btn btn-primary" id="btnSubmit" name="btnSubmit">Submit</button>
                            </form>
						</div>
						<div class="col-lg-6 col-md-6 col-xs-12">
						    <div class="address">
    							
						        <div class="about-comp-list">
    								<?php if(strlen($footerContactInformation->strFieldValue)>0): ?>
    								    <?php echo $footerContactInformation->strFieldValue ; ?>
    								<?php endif; ?>
    							</div>		
                            </div>
						</div>
					</div>
				</div>
			</div>
@endsection