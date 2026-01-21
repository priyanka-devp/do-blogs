@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Modify Footer Information</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Home</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/modify-footer-info') }}">Modify Footer Information</a>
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
				
                <?php //print_r($head_tags); ?>
                <?php //if(!empty($script_tags)): ?>
					<div class="content">
						<div class="row">
							<div class="col-md-6">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">About us Information</h3>
									</div>
									<div class="block-content block-content-full">
    				                    <form class="" action="<?php echo URL::to('/'); ?>/backend/update-footer-about-info" method="POST" enctype="multipart/form-data">
    										<div class="row">
    											<div class="col-lg-12">
    												<div class="">
    													<div class="form-group">
    														<input type="hidden" name="_token" value="{{ csrf_token() }}">
    														<label for="fileBnrDsktp">Image <small>(Dimension must be 400x400px)</small></label>
    														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="txtSectionImage">														
    														<div id="bnrDsktploading"></div>
    														<?php if(strlen($footerAbout->strFieldValue2)>0):?>
    													        <img id="prevBnrDsktp" src="<?php echo (strlen($footerAbout->strFieldValue2)>0? URL::to('/').$footerAbout->strFieldValue2 : '' ); ?>" class="" width="50%"/>
    														<?php else: ?>
    													        <img id="prevBnrDsktp" src="#" class="" width="50%"/>
    														<?php endif; ?>
    														<input type="hidden" id="txtSectionImage" name="txtSectionImage" value="<?php echo (strlen($footerAbout->strFieldValue2)>0? $footerAbout->strFieldValue2 : '' ); ?>">
    													</div>
    													<div class="form-group row">
    														<div class="col-12 col-lg-12">
    															<label for="strDescription">Description</label>
    														    <textarea class="form-control" id="strDescription" name="strDescription" placeholder="Description" rows="4"><?php echo (isset($footerAbout->strFieldValue)? $footerAbout->strFieldValue : '' ); ?></textarea>
    														</div>
    													</div>
    													<div class="form-group row">
    														<div class="col-12 col-lg-12">
    														    <button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
    				                                        </div>
    													</div>
    												</div>
    											</div>
    										</div>
    				                    </form>
									</div>
								</div>
							</div>
							<div class="col-md-6">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Contact Information</h3>
									</div>
									<div class="block-content block-content-full">
    				                    <form class="" action="<?php echo URL::to('/'); ?>/backend/update-footer-contact-info" method="POST" enctype="multipart/form-data">
    										<div class="row">
    											<div class="col-lg-12">
    												<div class="">
    													<div class="form-group row">
    														<div class="col-12 col-lg-12">
    														<input type="hidden" name="_token" value="{{ csrf_token() }}">
    															<label for="strContactDetails">Contact Details</label>
    														    <textarea class="form-control" id="strContactDetails" name="strContactDetails" placeholder="strContactDetails" rows="4"><?php echo (isset($footerContactInformation->strFieldValue)? $footerContactInformation->strFieldValue : '' ); ?></textarea>
    														</div>
    													</div>
    													<div class="form-group row">
    														<div class="col-12 col-lg-12">
    														    <button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
    				                                        </div>
    													</div>
    												</div>
    											</div>
    										</div>
    				                    </form>
									</div>
								</div>
							</div>
							
						</div>
					</div>
                <!-- END Page Content -->		
				<?php //endif; ?>	
            </main>
            <!-- END Main Container -->
@endsection
