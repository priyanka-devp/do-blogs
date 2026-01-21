@extends('backend.layouts.frontend')


@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Add Head Tags</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Home</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/head-tags') }}">Add Head Tags</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- END Hero -->
				
                <!-- Page Content -->
				
				@if(Session::has('msg'))
					<small class="alert" style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;">  {{Session::get('msg')}} </small>
				@endif
				
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/add-head-tags" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-12">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Head Tags Details <?php //echo $pwd; ?></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<input type="hidden" name="headGoogleMetaVerificationID" value="<?php echo (isset($headGoogleMetaVerification->intType)? $headGoogleMetaVerification->intType : '0' ); ?>">
															<label for="txtGoogleVerification">Google Meta Verification</label>
														    <textarea class="form-control" id="txtGoogleVerification" name="txtGoogleVerification" placeholder="Google Meta Verification" rows="15"><?php echo (isset($headGoogleMetaVerification->strFieldValue)? $headGoogleMetaVerification->strFieldValue : '' ); ?></textarea>
														</div>
														<div class="col-12 col-lg-6">
															<input type="hidden" name="headGoogleAnalyticsID" value="<?php echo (isset($headGoogleAnalytics->intType)? $headGoogleAnalytics->intType : '0' ); ?>">
															<label for="txtGoogleAnalytics" >Google Analytics</label>
														    <textarea class="form-control" id="txtGoogleAnalytics" name="txtGoogleAnalytics" placeholder="Google Analytics" rows="15"><?php echo (isset($headGoogleAnalytics->strFieldValue)? $headGoogleAnalytics->strFieldValue : '' ); ?></textarea>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<input type="hidden" name="headFacebookPixelID" value="<?php echo (isset($headFacebookPixel->intType)? $headFacebookPixel->intType : '0' ); ?>">
															<label for="txtFacebookPixel" >Facebook Pixel</label>
														    <textarea class="form-control" id="txtFacebookPixel" name="txtFacebookPixel" placeholder="Facebook Pixel" rows="15"><?php echo (isset($headFacebookPixel->strFieldValue)? $headFacebookPixel->strFieldValue : '' ); ?></textarea>
														</div>
														<div class="col-12 col-lg-6">
															<input type="hidden" name="headJSONSchemaCodeID" value="<?php echo (isset($headJSONSchemaCodeID->intType)? $headJSONSchemaCodeID->intType : '0' ); ?>">
															<label for="txtJSONSchema" >JSON Schema Code</label>
														    <textarea class="form-control" id="txtJSONSchema" name="txtJSONSchema" placeholder="JSON Schema Code" rows="15"><?php echo (isset($headJSONSchemaCode->strFieldValue)? $headJSONSchemaCode->strFieldValue : '' ); ?></textarea>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-12">
														    <button type="submit" class="btn btn-primary float-right"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
				                                        </div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
@endsection
