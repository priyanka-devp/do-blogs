@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Edit Blog Category </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Blogs</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="">Edit Blog Category</a>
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

				<?php if(!empty($blog_category_data)): ?>		
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/update-blog-category" method="POST" enctype="multipart/form-data">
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
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<input type="hidden" name="bgID" value="<?php echo $blog_category_data->intID; ?>">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<label for="txtName" class="sr-only">Name</label>
															<input type="text" class="form-control" id="txtName" name="txtName" placeholder="Category Name" value="<?php echo $blog_category_data->txtName; ?>">
														</div>
														<div class="col-12 col-lg-6">
															<label for="txtURL" class="sr-only">URL</label>
															<input type="text" class="form-control" id="txtURL" name="txtURL" placeholder="Category URL (Leave blank for default URL)" value="<?php echo $blog_category_data->txtURL; ?>">
														</div>
													</div>
													<div class="form-group">
														<label for="intParentCategoryID">Parent Category</label>
														<select class="form-control" id="intParentCategoryID" name="intParentCategoryID">
															<option value="0">none</option>
															<?php if(!empty($blogCategory)): ?>
																<?php foreach($blogCategory as $key => $val): ?>																									
																	<option value="<?php echo $val->intID; ?>"  <?php echo ($blog_category_data->intParentCategoryID==$val->intID)? 'selected':''; ?>><?php echo $val->txtName; ?></option>
																<?php endforeach; ?>
															<?php endif; ?>
														</select>
													</div>
													<div class="form-group">
														<label for="txtShortDescription">Description</label>
														<textarea class="form-control" id="txtShortDescription" name="txtShortDescription"><?php echo $blog_category_data->txtShortDescription; ?></textarea>
													</div>
													<div class="form-group">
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
							<div class="col-md-4">
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Banner Details <br/><small>(All banner size must be under 100Kb for Better Page Speed)</small></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileCatDsktp">Desktop Banner <small>(Dimension must be 1600x500px)</small></label>
														<input class="form-control" type="file" id="fileCatDsktp" name="fileCatDsktp">														
														<div id="bnrCatDsktploading"></div>
														<img id="prevCatDsktp" src="<?php echo URL::to('/').$blog_category_data->txtCatDsktp; ?>" class="" width="100%"/>
														<input type="hidden" id="txtCatDsktp" name="txtCatDsktp" value="<?php echo $blog_category_data->txtCatDsktp; ?>">
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">SEO Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="txtPageMetaTitle" class="sr-only">Meta Title</label>
														<input type="text" class="form-control" id="txtPageMetaTitle" name="txtPageMetaTitle" placeholder="Meta Title" value="<?php echo $blog_category_data->txtPageMetaTitle; ?>">
													</div>
													<div class="form-group">
														<label for="txtPageMetaDescription" class="sr-only">Meta Description</label>
														<textarea class="form-control" id="txtPageMetaDescription" name="txtPageMetaDescription" rows="7"><?php echo $blog_category_data->txtPageMetaDescription; ?></textarea>
													</div>
													<div class="form-group">
														<label for="txtPageMetaKeywords" class="sr-only">Meta Keywords</label>
														<textarea class="form-control" id="txtPageMetaKeywords" name="txtPageMetaKeywords" rows="7"><?php echo $blog_category_data->txtPageMetaKeywords; ?></textarea>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/blog-category-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
				<?php endif; ?>	
                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
@endsection
