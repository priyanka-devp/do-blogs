@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Edit Featured Image </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Featured Image</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('admin/edit-featured-section-form') }}/<?php echo $banner_data->intID; ?>">Edit Featured Image</a>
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
				<?php //print(count($service_description_list)); ?>	
				<?php if(!empty($banner_data)): ?>		
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/admin/update-featured-section" method="POST" enctype="multipart/form-data">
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
														<input type="hidden" name="bnrID" value="<?php echo $banner_data->intID; ?>">
														<label for="txtBnrMainHeading"  class="sr-only">Main Heading</label>
														<input type="text" class="form-control" id="txtBnrMainHeading" name="txtBnrMainHeading" placeholder="Main Heading" value="<?php echo $banner_data->txtBnrMainHeading; ?>">
													</div>
													<div class="form-group">
														<label for="txtBnrSubHeading"  class="sr-only">Sub Heading</label>
														<input type="text" class="form-control" id="txtBnrSubHeading" name="txtBnrSubHeading" placeholder="Sub Heading" value="<?php echo $banner_data->txtBnrSubHeading; ?>">
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="txtBtnName" class="sr-only">Button Name</label>
															<input type="text" class="form-control" id="txtBtnName" name="txtBtnName" placeholder="Button Name" value="<?php echo $banner_data->txtBtnName; ?>">
														</div>
														<div class="col-12 col-lg-6">
															<label for="txtBtnURL" class="sr-only">Button URL</label>
															<input type="text" class="form-control" id="txtBtnURL" name="txtBtnURL" placeholder="Button URL" value="<?php echo $banner_data->txtBtnURL; ?>">
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="intOrder">Position</label>
															<input type="text" class="form-control" id="intOrder" name="intOrder" placeholder="Position" value="<?php echo $banner_data->intOrder; ?>">
														</div>
														<div class="col-12 col-lg-6">
															<label for="intAlign">Alignment</label>
															<select class="form-control" id="intAlign" name="intAlign">
																<option value="1" <?php echo ($banner_data->intAlign==1)? 'selected':''; ?>>Center</option>
																<option value="2" <?php echo ($banner_data->intAlign==2)? 'selected':''; ?>>Left</option>
																<option value="3" <?php echo ($banner_data->intAlign==3)? 'selected':''; ?>>Right</option>
															</select>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="intBlackOverlay">Black Overlay</label>
															<select class="form-control" id="intBlackOverlay" name="intBlackOverlay">
																<option value="1" <?php echo ($banner_data->intBlackOverlay==1)? 'selected':''; ?> >True</option>
																<option value="0" <?php echo ($banner_data->intBlackOverlay==0)? 'selected':''; ?>>False</option>
															</select>
														</div>
														<div class="col-12 col-lg-6">
															<label for="intStatus">Status</label>
															<select class="form-control" id="intStatus" name="intStatus">
																<option value="1" <?php echo ($banner_data->intStatus==1)? 'selected':''; ?> >Enable</option>
																<option value="2" <?php echo ($banner_data->intStatus==2)? 'selected':''; ?>>Disable</option>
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
														<img id="prevBnrDsktp" src="<?php echo URL::to('/').$banner_data->txtBnrDsktp; ?>" class="" width="100%"/>
														<input type="hidden" id="txtBnrDsktp" name="txtBnrDsktp" value="<?php echo $banner_data->txtBnrDsktp; ?>">
													</div>
													<div class="form-group">
														<label for="fileBnrTab">Tablet Banner <small>(Dimension must be 768x360px)</small></label>
														<input class="form-control fileBannerImg" type="file" id="fileBnrTab" name="fileBnrTab" ldngID="bnrTabloading" prvID="prevBnrTab" txtBxID="txtBnrTab" scrtype="tablet">													
														<div id="bnrTabloading"></div>
														<img id="prevBnrTab" src="<?php echo URL::to('/').$banner_data->txtBnrTab; ?>" class="" width="100%"/>
														<input type="hidden" id="txtBnrTab" name="txtBnrTab" value="<?php echo $banner_data->txtBnrTab; ?>">
													</div>
													<div class="form-group">
														<label for="fileBnrMob">Mobile Banner <small>(Dimension must be 480x260px)</small></label>
														<input class="form-control fileBannerImg" type="file" id="fileBnrMob" name="fileBnrMob" ldngID="bnrMobloading" prvID="prevBnrMob" txtBxID="txtBnrMob" scrtype="mobile">													
														<div id="bnrMobloading"></div>
														<img id="prevBnrMob" src="<?php echo URL::to('/').$banner_data->txtBnrMob; ?>" class="" width="100%"/>
														<input type="hidden" id="txtBnrMob" name="txtBnrMob" value="<?php echo $banner_data->txtBnrMob; ?>">
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{  url('admin/featured-section-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
				<?php endif; ?>	
            </main>
            <!-- END Main Container -->
@endsection