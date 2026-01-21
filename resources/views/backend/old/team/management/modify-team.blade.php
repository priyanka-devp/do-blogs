@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Edit Team </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Team</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/edit-management-team') }}/<?php echo $team_data->intID; ?>">Edit Team</a>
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
				<?php if(!empty($team_data)): ?>		
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/update-management-team" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Team Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<input type="hidden" name="intID" value="<?php echo $team_data->intID; ?>">
															<label for="strName" >Name</label>
															<input type="text" class="form-control" id="strName" name="strName" placeholder="Name" value="<?php echo $team_data->strName; ?>">
														</div>
														<div class="col-12 col-lg-6">
															<label for="strDesignation" >Designation</label>
															<input type="text" class="form-control" id="strDesignation" name="strDesignation" placeholder="Designation" value="<?php echo $team_data->strDesignation; ?>">
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<label for="intGender" >Gender</label>
                                                            <select class="form-control" id="intGender" name="intGender">
    															<option value="1" <?php echo ($team_data->intGender==1)? 'selected':''; ?>>Male</option>
    															<option value="2" <?php echo ($team_data->intGender==2)? 'selected':''; ?>>Female</option>
                                                            </select>
														</div>
														<div class="col-12 col-lg-6">
															<label for="intOrder" >Position</label>
															<input type="text" class="form-control" id="intOrder" name="intOrder" placeholder="Position" value="<?php echo $team_data->intOrder; ?>">
														</div>
													</div>
													<div class="form-group">
														<label for="strDescription">Description</label>
														<textarea class="form-control" id="strDescription" name="strDescription"><?php echo $team_data->strDescription; ?></textarea>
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
														<label for="fileBnrDsktp">Profile Image <small>(Dimension must be 500x500px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="strImageURL" scrtype="desktop">														
														<div id="bnrDsktploading"></div>
														<?php if(strlen($team_data->strImageURL)>0): ?>
														    <img id="prevBnrDsktp" src="<?php echo URL::to('/').$team_data->strImageURL; ?>" class="" width="50%"/>
														<?php else: ?>
														    <img id="prevBnrDsktp" src="#" class="" width="50%"/>
														<?php endif; ?>
														<input type="hidden" id="strImageURL" name="strImageURL" value="<?php echo $team_data->strImageURL; ?>">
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
															<option value="1" <?php echo ($team_data->intStatus==1)? 'selected':''; ?>>Enable</option>
															<option value="2" <?php echo ($team_data->intStatus==2)? 'selected':''; ?>>Disable</option>
														</select>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/backend/management-team-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
