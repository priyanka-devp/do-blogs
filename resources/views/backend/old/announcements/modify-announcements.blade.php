@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Edit Announcement </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Announcements</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('edit-announcements') }}/<?php echo $announcement_data->intID; ?>">Edit Announcement</a>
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
				<?php if(!empty($announcement_data)): ?>		
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/update-announcements" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Announcements Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-12">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<input type="hidden" name="annID" value="<?php echo $announcement_data->intID; ?>">
															<label for="strTitle" >Title</label>
															<input type="text" class="form-control" id="strTitle" name="strTitle" placeholder="Title" value="<?php echo $announcement_data->strTitle; ?>">
														</div>
													</div>
													<div class="form-group">
														<label for="strExcerpt">Excerpt</label>
														<textarea class="form-control" id="strExcerpt" name="strExcerpt"><?php echo $announcement_data->strExcerpt; ?></textarea>
													</div>
													<div class="form-group">
														<label for="strDescription">Description</label>
														<textarea class="form-control" id="strDescription" name="strDescription"><?php echo $announcement_data->strDescription; ?></textarea>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Banner Details <br/><small>(All banner size must be under 100Kb for Better Page Speed)</small></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileBnrDsktp">Desktop Banner <small>(Dimension must be 1600x500px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="strBannerURL" scrtype="desktop">														
														<div id="bnrDsktploading"></div>
														<?php if(strlen($announcement_data->strBannerURL)>0): ?>
														    <img id="prevBnrDsktp" src="<?php echo URL::to('/').$announcement_data->strBannerURL; ?>" class="" width="100%"/>
														<?php endif; ?>
														<input type="hidden" id="strBannerURL" name="strBannerURL" value="<?php echo $announcement_data->strBannerURL; ?>">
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
															<option value="1" <?php echo ($announcement_data->intStatus==1)? 'selected':''; ?>>Enable</option>
															<option value="2" <?php echo ($announcement_data->intStatus==2)? 'selected':''; ?>>Disable</option>
														</select>
													</div>
													<div class="form-group">
														<label for="strUrl">URL</label>
														<input type="text" class="form-control" id="strUrl" name="strUrl" placeholder="URL (Leave blank for default URL)" value="<?php echo $announcement_data->strUrl; ?>">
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
														<input type="text" class="form-control" id="txtPageMetaTitle" name="txtPageMetaTitle" placeholder="Meta Title" value="<?php echo $announcement_seo_data->txtPageMetaTitle; ?>">
													</div>
													<div class="form-group">
														<label for="txtPageMetaDescription" class="sr-only">Meta Description</label>
														<textarea class="form-control" id="txtPageMetaDescription" name="txtPageMetaDescription" rows="7"><?php echo $announcement_seo_data->txtPageMetaDescription; ?></textarea>
													</div>
													<div class="form-group">
														<label for="txtPageMetaKeywords" class="sr-only">Meta Keywords</label>
														<textarea class="form-control" id="txtPageMetaKeywords" name="txtPageMetaKeywords" rows="7"><?php echo $announcement_seo_data->txtPageMetaKeywords; ?></textarea>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/announcements-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
