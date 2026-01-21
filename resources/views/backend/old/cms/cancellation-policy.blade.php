@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Manage Cancellation Policy</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">CMS</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('admin/cancellation-policy') }}">Manage Cancellation Policy</a>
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
						
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/admin/update-cancellation-policy" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Category Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<input type="hidden" name="_token" value="{{ csrf_token() }}">
														<label for="strDescription">Description</label>
														<textarea class="form-control" id="strDescription" name="strDescription"><?php echo ((strlen($policyCancellation->strFieldValue)>0)? $policyCancellation->strFieldValue : '' ); ?></textarea>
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
										<h3 class="block-title">SEO Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group sr-only">
														<label for="strCatURL">URL</label>
														<input type="text" class="form-control" id="strURL" name="strURL" placeholder="URL (Leave blank for default URL)" value="<?php echo ((strlen($policyCancellationSEO->txtPageURL)>0)? $policyCancellationSEO->txtPageURL : '' ); ?>">
													</div>
													<div class="form-group">
														<label for="txtPageMetaTitle">Meta Title</label>
														<input type="text" class="form-control" id="txtPageMetaTitle" name="txtPageMetaTitle" placeholder="Meta Title" value="<?php echo ((strlen($policyCancellationSEO->txtPageMetaTitle)>0)? $policyCancellationSEO->txtPageMetaTitle : '' ); ?>">
													</div>
													<div class="form-group">
														<label for="txtPageMetaDescription">Meta Description</label>
														<textarea class="form-control" id="txtPageMetaDescription" name="txtPageMetaDescription" rows="7"><?php echo ((strlen($policyCancellationSEO->txtPageMetaDescription)>0)? $policyCancellationSEO->txtPageMetaDescription : '' ); ?></textarea>
													</div>
													<div class="form-group">
														<label for="txtPageMetaKeywords">Meta Keywords</label>
														<textarea class="form-control" id="txtPageMetaKeywords" name="txtPageMetaKeywords" rows="7"><?php echo ((strlen($policyCancellationSEO->txtPageMetaKeywords)>0)? $policyCancellationSEO->txtPageMetaKeywords : '' ); ?></textarea>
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
