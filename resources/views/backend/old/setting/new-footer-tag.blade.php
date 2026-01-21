@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Add Footer Script Tags</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Home</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/script-tags') }}">Add Footer Script Tags</a>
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
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/backend/add-footer-tags" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-12">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Footer Tags Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-12">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<label for="txtScriptTag1">Script Tag Field 1</label>
															<input type="hidden" name="footerScriptTagField1" value="<?php echo (isset($footerScriptTagField1->intType)? $footerScriptTagField1->intType : '0' ); ?>">
														    <textarea class="form-control" id="txtScriptTag1" name="txtScriptTag1" placeholder="Script Tag Field 1" rows="8"><?php echo (isset($footerScriptTagField1->strFieldValue)? $footerScriptTagField1->strFieldValue : '' ); ?></textarea>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-12">
															<label for="txtScriptTag2">Script Tag Field 2</label>
															<input type="hidden" name="footerScriptTagField2" value="<?php echo (isset($footerScriptTagField2->intType)? $footerScriptTagField2->intType : '0' ); ?>">
														    <textarea class="form-control" id="txtScriptTag2" name="txtScriptTag2" placeholder="Script Tag Field 2" rows="8"><?php echo (isset($footerScriptTagField2->strFieldValue)? $footerScriptTagField2->strFieldValue : '' ); ?></textarea>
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
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
                <!-- END Page Content -->		
				<?php //endif; ?>	
            </main>
            <!-- END Main Container -->
@endsection
