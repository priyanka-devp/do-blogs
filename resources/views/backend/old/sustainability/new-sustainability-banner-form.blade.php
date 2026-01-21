@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Add Banner </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Banners</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/new-sustainability-banner-form') }}">Add Banner</a>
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
							
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/add-sustainability-banner" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Banner Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<input type="hidden" name="_token" value="{{ csrf_token() }}">
														<label for="txtBnrMainHeading"  class="sr-only">Main Heading</label>
														<input type="text" class="form-control" id="txtBnrMainHeading" name="txtBnrMainHeading" placeholder="Main Heading">
													</div>
													<div class="form-group">
														<label for="txtBnrSubHeading"  class="sr-only">Sub Heading</label>
														<input type="text" class="form-control" id="txtBnrSubHeading" name="txtBnrSubHeading" placeholder="Sub Heading">
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="txtBtnName" class="sr-only">Button Name</label>
															<input type="text" class="form-control" id="txtBtnName" name="txtBtnName" placeholder="Button Name">
														</div>
														<div class="col-12 col-lg-6">
															<label for="txtBtnURL" class="sr-only">Button URL</label>
															<input type="text" class="form-control" id="txtBtnURL" name="txtBtnURL" placeholder="Button URL">
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="intOrder">Position</label>
															<input type="text" class="form-control" id="intOrder" name="intOrder" placeholder="Position">
														</div>
														<div class="col-12 col-lg-6">
															<label for="intAlign">Alignment</label>
															<select class="form-control" id="intAlign" name="intAlign">
																<option value="1" selected>Center</option>
																<option value="2">Left</option>
																<option value="3">Right</option>
															</select>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="intBlackOverlay">Black Overlay</label>
															<select class="form-control" id="intBlackOverlay" name="intBlackOverlay">
																<option value="1" selected>True</option>
																<option value="0">False</option>
															</select>
														</div>
														<div class="col-12 col-lg-6">
															<label for="intStatus">Status</label>
															<select class="form-control" id="intStatus" name="intStatus">
																<option value="1" selected>Enable</option>
																<option value="2">Disable</option>
															</select>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Banner Images <br/><small>(All banner size must be under 100Kb for Better Page Speed)</small></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileBnrDsktp">Desktop Banner <small>(Dimension must be 1600x500px)</small></label>
														<input class="form-control fileBannerImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="txtBnrDsktp" scrtype="desktop">														
														<div id="bnrDsktploading"></div>
														<img id="prevBnrDsktp" src="#" class="" width="100%"/>
														<input type="hidden" id="txtBnrDsktp" name="txtBnrDsktp">
													</div>
													<div class="form-group">
														<label for="fileBnrTab">Tablet Banner <small>(Dimension must be 768x360px)</small></label>
														<input class="form-control fileBannerImg" type="file" id="fileBnrTab" name="fileBnrTab" ldngID="bnrTabloading" prvID="prevBnrTab" txtBxID="txtBnrTab" scrtype="tablet">													
														<div id="bnrTabloading"></div>
														<img id="prevBnrTab" src="#" class="" width="100%"/>
														<input type="hidden" id="txtBnrTab" name="txtBnrTab">
													</div>
													<div class="form-group">
														<label for="fileBnrMob">Mobile Banner <small>(Dimension must be 480x260px)</small></label>
														<input class="form-control fileBannerImg" type="file" id="fileBnrMob" name="fileBnrMob" ldngID="bnrMobloading" prvID="prevBnrMob" txtBxID="txtBnrMob" scrtype="mobile">													
														<div id="bnrMobloading"></div>
														<img id="prevBnrMob" src="#" class="" width="100%"/>
														<input type="hidden" id="txtBnrMob" name="txtBnrMob">
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{  url('backend/sustainability-banner-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
