@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Edit Gallery </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Our People</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/edit-matrix-family-gallery') }}/<?php echo $gallery_data->intID; ?>">Edit Gallery</a>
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
				<?php if(!empty($gallery_data)): ?>		
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/update-matrix-family-gallery" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Event Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-12">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<input type="hidden" name="annID" value="<?php echo $gallery_data->intID; ?>">
															<label for="strTitle" >Title</label>
															<input type="text" class="form-control" id="strTitle" name="strTitle" placeholder="Title" value="<?php echo $gallery_data->strTitle; ?>">
														</div>
													</div>
													<div class="form-group">
														<label for="strDescription">Description</label>
														<textarea class="form-control" id="strDescription" name="strDescription"><?php echo $gallery_data->strDescription; ?></textarea>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Image Details <br/><small>(All banner size must be under 100Kb for Better Page Speed)</small></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileBnrDsktp">Image <small>(Dimension must be 520x616px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="strImageURL">														
														<div id="bnrDsktploading"></div>
														<?php if(strlen($gallery_data->strImageURL)>0): ?>
														    <img id="prevBnrDsktp" src="<?php echo URL::to('/').$gallery_data->strImageURL; ?>" class="" width="50%"/>
														<?php else: ?>
														    <img id="prevBnrDsktp" src="#" class="" width="50%" style="display:none;"/>
														<?php endif; ?>
														<input type="hidden" id="strImageURL" name="strImageURL" value="<?php echo $gallery_data->strImageURL; ?>">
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
										<h3 class="block-title">Status & Permalink</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="intStatus">Status</label>
														<select class="form-control" id="intStatus" name="intStatus">
															<option value="1" <?php echo ($gallery_data->intStatus==1)? 'selected':''; ?>>Enable</option>
															<option value="2" <?php echo ($gallery_data->intStatus==2)? 'selected':''; ?>>Disable</option>
														</select>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/backend/matrix-family-gallery-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
