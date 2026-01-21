@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Add Category </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Catalog</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('admin/new-category') }}">Add Category</a>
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
							
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/admin/add-category" method="POST" enctype="multipart/form-data">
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
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<label for="strName">Name</label>
															<input type="text" class="form-control" id="strName" name="strName" placeholder="Category Name">
														</div>
														<div class="col-12 col-lg-6">
														    <label for="intParentCategoryID">Parent Category</label>
    														<select class="form-control" id="intParentCategoryID" name="intParentCategoryID">
    															<?php if(isset($category_list)): ?>
    															<?php foreach($category_list as $key => $val): ?>
    															    <?php if($val->intParentCategoryID<>999): ?>
        															    <?php if($val->intParentCategoryID==1): ?>
        															        <option value="<?php echo $val->intID; ?>" <?php echo ($val->intID==1)? 'selected':''; ?> style="font-weight:bold;padding-left:10px;" ><?php echo $val->strName; ?></option>
        															    <?php else: ?>
        															        <option value="<?php echo $val->intID; ?>" <?php echo ($val->intID==1)? 'selected':''; ?> style="font-weight:normal;margin-left:100px;"><?php echo '--'.$val->strName; ?></option>
        															    <?php endif; ?> 
        															<?php else: ?>
        															    <option value="<?php echo $val->intID; ?>" ><?php echo $val->strName; ?></option>
    															    <?php endif; ?>
    															    
    															<?php endforeach; ?>
    															<?php endif; ?>
    														</select>
														</div>
													</div>
													<div class="form-group">
														<label for="strDescription">Description</label>
														<textarea class="form-control" id="strDescription" name="strDescription"></textarea>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Include in Menu</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkMenu" name="chkMenu" dbChkValCtrl="txtMenuChkVal">
                                                                <label class="custom-control-label" for="chkMenu">No</label>
                                                                <input type="hidden" class="txtMenuChkVal" id="isMenu" name="isMenu" value="0">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Is New</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkNew" name="chkNew" checked  dbChkValCtrl="txtNewChkVal">
                                                                <label class="custom-control-label" for="chkNew">Yes</label>
                                                                <input type="hidden" class="txtNewChkVal" id="isNew" name="isNew" value="1">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Is Sale</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkSale" name="chkSale"  dbChkValCtrl="txtSaleChkVal">
                                                                <label class="custom-control-label" for="chkSale">No</label>
                                                                <input type="hidden" class="txtSaleChkVal" id="isSale" name="isSale" value="0">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Show Category Popular</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkPopular" name="chkPopular"  dbChkValCtrl="txtPopularChkVal">
                                                                <label class="custom-control-label" for="chkPopular">No</label>
                                                                <input type="hidden" class="txtPopularChkVal" id="isPopular" name="isPopular" value="0">
                                                            </div>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Is Featured</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkFeatured" name="chkFeatured" dbChkValCtrl="txtFeaturedChkVal">
                                                                <label class="custom-control-label" for="chkFeatured">No</label>
                                                                <input type="hidden" class="txtFeaturedChkVal" id="isFeatured" name="isFeatured" value="0">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
    														<label for="intFeatureOrder" class="">Featured Position</label>
    														<input type="text" class="form-control" id="intFeatureOrder" name="intFeatureOrder" placeholder="Featured Position">
														</div>
														<div class="col-12 col-lg-3">
    														<label for="intStatus">Enable Category</label>
    														<select class="form-control" id="intStatus" name="intStatus">
    															<option value="1" selected>Enable</option>
    															<option value="2">Disable</option>
    														</select>
														</div>
														<div class="col-12 col-lg-3">
    														<label for="intOrder" class="">Position</label>
    														<input type="text" class="form-control" id="intOrder" name="intOrder" placeholder="Position">
														</div>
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
														<label for="fileCatThumb">Featured Image<small>(Image size must be less that 1MB)</small></label>
														<input class="form-control" type="file" id="fileCatThumb" name="fileCatThumb">													
														<div id="bnrCatThumbloading"></div>
														<img id="prevBnrCatThumb" src="#" class="" width="130px"/>
														<input type="hidden" id="strCatThumbnail" name="strCatThumbnail">
													</div>
													<div class="form-group">
														<label for="fileCatImage">Category Desktop Banner <small>(Dimension must be 1600x500px)</small></label>
														<input class="form-control" type="file" id="fileCatImage" name="fileCatImage">														
														<div id="bnrCatImgloading"></div>
														<img id="prevBnrCatImg" src="#" class="" width="130px"/>
														<input type="hidden" id="strCatImage" name="strCatImage">
													</div>
													<?php /* ?>
													<div class="form-group">
														<label for="filePopThumb">Popular Thumbnail <small>(Image size must be less that 1MB)</small></label>
														<input class="form-control" type="file" id="filePopThumb" name="filePopThumb">														
														<div id="bnrPopThumbloading"></div>
														<img id="prevBnrPopThumb" src="#" class="" width="100%"/>
														<input type="hidden" id="strPopularThumbnail" name="strPopularThumbnail">
													</div>
													<?php */ ?>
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
													<div class="form-group">
															<label for="strCatURL">URL</label>
															<input type="text" class="form-control" id="strCatURL" name="strCatURL" placeholder="URL (Leave blank for default URL)">
													</div>
													<?php /* ?>
													<div class="form-group">
														<label for="strSEOFooterTitle">Footer Title</label>
														<input type="text" class="form-control" id="strSEOFooterTitle" name="strSEOFooterTitle" placeholder="Footer Title">
													</div>
													<?php */ ?>
													<div class="form-group">
														<label for="txtPageMetaTitle">Meta Title</label>
														<input type="text" class="form-control" id="txtPageMetaTitle" name="txtPageMetaTitle" placeholder="Meta Title">
													</div>
													<div class="form-group">
														<label for="txtPageMetaDescription">Meta Description</label>
														<textarea class="form-control" id="txtPageMetaDescription" name="txtPageMetaDescription" rows="7">Meta Description</textarea>
													</div>
													<div class="form-group">
														<label for="txtPageMetaKeywords">Meta Keywords</label>
														<textarea class="form-control" id="txtPageMetaKeywords" name="txtPageMetaKeywords" rows="7">Meta Keywords</textarea>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/category-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
