@extends('backend.layouts.frontend')

@section('content')
 
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero --> 
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Opening</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Opening</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/current_opening') }}">Opening</a>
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
							
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/current-opening-page" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Opening Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
												<form>
													<div class="form-group">
														<input type="hidden" name="_token" value="{{ csrf_token() }}">
														<label for="currentdate"  class="sr-only">Date</label>
														<input type="date" class="form-control input" id='searchInput' name="currentdate" placeholder="Date">
														
													</div>
													<div class="form-group">
														<label for="currentlocation"  class="sr-only">Location</label>
														<input type="text" class="form-control input" id="txtBnrSubHeading" name="currentlocation" placeholder="Location">
													</div>
													<div class="form-group">
														<label for="currentparagraph"  class="sr-only">Paragraph </label>
														<textarea type="text" class="form-control input" id="txtBnrSubHeading" name="currentparagraph" placeholder="Paragraph"></textarea>
													</div>
                                                        {{-- <div class="d-flex justify-content-around">
                                                        
														<button type="submit" class="btn btn-primary button" id="my-button">Created</button>
														
                                                    </div> --}}
												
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
															<option value="0">Disable</option>
															<option value="1" selected>Enable</option>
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
            </main>
            <!-- END Main Container -->
@endsection
