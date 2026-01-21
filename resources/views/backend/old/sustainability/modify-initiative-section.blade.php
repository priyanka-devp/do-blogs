@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Edit Initiative Section</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Sustainability</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('/backend/initiative-section') }}">Edit Initiative Section</a>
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
				<?php if(!empty($pagedata)): ?>		
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/update-initiative-section" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<input type="hidden" name="intID" value="<?php echo $pagedata->intID; ?>">
															<label for="txtMainTitle" >Main Title</label>
															<input type="text" class="form-control" id="txtMainTitle" name="txtMainTitle" placeholder="Main Title" value="<?php echo $pagedata->txtMainTitle; ?>">
													</div>
													<div class="form-group">
															<label for="txtSubTitle" >Sub Title</label>
															<input type="text" class="form-control" id="txtSubTitle" name="txtSubTitle" placeholder="Sub Title" value="<?php echo $pagedata->txtSubTitle; ?>">
													</div>
													<div class="form-group">
														<label for="txtSectionDesc">Description</label>
														<textarea class="form-control" id="txtSectionDesc" name="txtSectionDesc"><?php echo $pagedata->txtSectionDesc; ?></textarea>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Image1 Details <br/><small>(All banner size must be under 100Kb for Better Page Speed)</small></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileBnrDsktp">Image <small>(Dimension must be 552x658px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="txtSectionImage" scrtype="section">														
														<div id="bnrDsktploading"></div>
														<?php if(strlen($pagedata->txtSectionImage)>0): ?>
														    <img id="prevBnrDsktp" src="<?php echo URL::to('/').$pagedata->txtSectionImage; ?>" class="" width="50%"/>
														<?php else: ?>
														    <img id="prevBnrDsktp" src="#" class="" width="50%" style="display:none"/>
														<?php endif; ?>
														<input type="hidden" id="txtSectionImage" name="txtSectionImage" value="<?php echo $pagedata->txtSectionImage; ?>">
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Image2 Details <br/><small>(All banner size must be under 100Kb for Better Page Speed)</small></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileBnrDsktp2">Image <small>(Dimension must be 552x658px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp2" name="fileBnrDsktp2" ldngID="bnrDsktploading2" prvID="prevBnrDsktp2" txtBxID="txtSectionImage2" scrtype="section">														
														<div id="bnrDsktploading2"></div>
														<?php if(strlen($pagedata->txtSectionImage2)>0): ?>
														    <img id="prevBnrDsktp2" src="<?php echo URL::to('/').$pagedata->txtSectionImage2; ?>" class="" width="50%"/>
														<?php else: ?>
														    <img id="prevBnrDsktp2" src="#" class="" width="50%" style="display:none"/>
														<?php endif; ?>
														<input type="hidden" id="txtSectionImage2" name="txtSectionImage2" value="<?php echo $pagedata->txtSectionImage2; ?>">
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
										<h3 class="block-title">Status</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="intStatus">Status</label>
														<select class="form-control" id="intStatus" name="intStatus">
															<option value="1" <?php echo ($pagedata->intStatus==1)? 'selected':''; ?>>Enable</option>
															<option value="2" <?php echo ($pagedata->intStatus==2)? 'selected':''; ?>>Disable</option>
														</select>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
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
