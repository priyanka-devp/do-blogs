@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Update Category </h1>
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
				
				<?php if(!empty($category_data)): ?>					
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/admin/update-category" method="POST" enctype="multipart/form-data">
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
															<input type="hidden" name="catID" value="<?php echo $category_data->intID; ?>">
															<label for="strName">Name</label>
															<input type="text" class="form-control" id="strName" name="strName" placeholder="Category Name"  value="<?php echo $category_data->strName; ?>">
														</div>
														<div class="col-12 col-lg-6">
														    <label for="intParentCategoryID">Parent Category</label>
    														<select class="form-control" id="intParentCategoryID" name="intParentCategoryID">
    															<?php if(isset($category_list)): ?>
    															<?php foreach($category_list as $key => $val): ?>
    															    <?php if($val->intParentCategoryID<>999): ?>
        															    <?php if($val->intParentCategoryID==1): ?>
        															        <option value="<?php echo $val->intID; ?>" <?php echo ($val->intID==$category_data->intParentCategoryID)? 'selected':''; ?> style="font-weight:bold;padding-left:10px;" ><?php echo $val->strName; ?></option>
        															    <?php else: ?>
        															        <option value="<?php echo $val->intID; ?>" <?php echo ($val->intID==$category_data->intParentCategoryID)? 'selected':''; ?> style="font-weight:normal;margin-left:100px;"><?php echo '--'.$val->strName; ?></option>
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
														<textarea class="form-control" id="strDescription" name="strDescription"><?php echo $category_data->strDescription; ?></textarea>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Include in Menu</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkMenu" name="chkMenu" dbChkValCtrl="txtMenuChkVal"  <?php echo ($category_data->isMenu==1)? 'checked':''; ?>>
                                                                <label class="custom-control-label" for="chkMenu"><?php echo ($category_data->isMenu==1)? 'Yes':'No'; ?></label>
                                                                <input type="hidden" class="txtMenuChkVal" id="isMenu" name="isMenu" value="<?php echo $category_data->isMenu; ?>">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Is New</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkNew" name="chkNew"  dbChkValCtrl="txtNewChkVal" <?php echo ($category_data->isNew==1)? 'checked':''; ?>>
                                                                <label class="custom-control-label" for="chkNew"><?php echo ($category_data->isNew==1)? 'Yes':'No'; ?></label>
                                                                <input type="hidden" class="txtNewChkVal" id="isNew" name="isNew" value="<?php echo $category_data->isNew; ?>" >
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Is Sale</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkSale" name="chkSale"  dbChkValCtrl="txtSaleChkVal" <?php echo ($category_data->isSale==1)? 'checked':''; ?>>
                                                                <label class="custom-control-label" for="chkSale"><?php echo ($category_data->isSale==1)? 'Yes':'No'; ?></label>
                                                                <input type="hidden" class="txtSaleChkVal" id="isSale" name="isSale" value="<?php echo $category_data->isSale; ?>">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Show Category Popular</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkPopular" name="chkPopular"  dbChkValCtrl="txtPopularChkVal" <?php echo ($category_data->isPopular==1)? 'checked':''; ?>>
                                                                <label class="custom-control-label" for="chkPopular"><?php echo ($category_data->isPopular==1)? 'Yes':'No'; ?></label>
                                                                <input type="hidden" class="txtPopularChkVal" id="isPopular" name="isPopular" value="<?php echo $category_data->isPopular; ?>">
                                                            </div>
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-3">
                                                            <label class="d-block">Is Featured</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkFeatured" name="chkFeatured" dbChkValCtrl="txtFeaturedChkVal" <?php echo ($category_data->isFeatured==1)? 'checked':''; ?>>
                                                                <label class="custom-control-label" for="chkFeatured"><?php echo ($category_data->isFeatured==1)? 'Yes':'No'; ?></label>
                                                                <input type="hidden" class="txtFeaturedChkVal" id="isFeatured" name="isFeatured" value="<?php echo $category_data->isFeatured; ?>">
                                                            </div>
														</div>
														<div class="col-12 col-lg-3">
    														<label for="intFeatureOrder" class="">Featured Position</label>
    														<input type="text" class="form-control" id="intFeatureOrder" name="intFeatureOrder" placeholder="Featured Position" value="<?php echo $category_data->intFeatureOrder; ?>">
														</div>
														<div class="col-12 col-lg-3">
    														<label for="intStatus">Enable Category</label>
    														<select class="form-control" id="intStatus" name="intStatus">
    															<option value="1" <?php echo ($category_data->intStatus==1)? 'selected':''; ?>>Enable</option>
    															<option value="2" <?php echo ($category_data->intStatus==2)? 'selected':''; ?>>Disable</option>
    														</select>
														</div>
														<div class="col-12 col-lg-3">
    														<label for="intOrder" class="">Position</label>
    														<input type="text" class="form-control" id="intOrder" name="intOrder" placeholder="Position" value="<?php echo $category_data->intOrder; ?>">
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
														<img id="prevBnrCatThumb" src="<?php echo URL::to('/').$category_data->strCatThumbnail; ?>" class="" width="130px"/>
														<input type="hidden" id="strCatThumbnail" name="strCatThumbnail" value="<?php echo $category_data->strCatThumbnail; ?>">
													</div>
													<div class="form-group">
														<label for="fileCatImage">Category Desktop Banner <small>(Dimension must be 1600x500px)</small></label>
														<input class="form-control" type="file" id="fileCatImage" name="fileCatImage">														
														<div id="bnrCatImgloading"></div>
														<img id="prevBnrCatImg" src="<?php echo URL::to('/').$category_data->strCatImage; ?>" class="" width="100%"/>
														<input type="hidden" id="strCatImage" name="strCatImage" value="<?php echo $category_data->strCatImage; ?>">
													</div>
													<?php /* ?>
													<div class="form-group">
														<label for="filePopThumb">Popular Thumbnail <small>(Image size must be less that 1MB)</small></label>
														<input class="form-control" type="file" id="filePopThumb" name="filePopThumb">														
														<div id="bnrPopThumbloading"></div>
														<img id="prevBnrPopThumb" src="<?php echo URL::to('/').$category_data->strPopularThumbnail; ?>" class="" width="100%"/>
														<input type="hidden" id="strPopularThumbnail" name="strPopularThumbnail" value="<?php echo $category_data->strPopularThumbnail; ?>">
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
															<input type="text" class="form-control" id="strCatURL" name="strCatURL" placeholder="URL (Leave blank for default URL)" value="<?php echo $category_data->strCatURL; ?>">
													</div>
													<?php /* ?>
													<div class="form-group">
														<label for="strSEOFooterTitle">Footer Title</label>
														<input type="text" class="form-control" id="strSEOFooterTitle" name="strSEOFooterTitle" placeholder="Footer Title" value="<?php echo $category_data->strSEOFooterTitle; ?>">
													</div>
													<?php */ ?>
													<div class="form-group">
														<label for="txtPageMetaTitle">Meta Title</label>
														<input type="text" class="form-control" id="txtPageMetaTitle" name="txtPageMetaTitle" placeholder="Meta Title" value="<?php echo $category_data->txtPageMetaTitle; ?>">
													</div>
													<div class="form-group">
														<label for="txtPageMetaDescription">Meta Description</label>
														<textarea class="form-control" id="txtPageMetaDescription" name="txtPageMetaDescription" rows="7"><?php echo $category_data->txtPageMetaDescription; ?></textarea>
													</div>
													<div class="form-group">
														<label for="txtPageMetaKeywords">Meta Keywords</label>
														<textarea class="form-control" id="txtPageMetaKeywords" name="txtPageMetaKeywords" rows="7"><?php echo $category_data->txtPageMetaKeywords; ?></textarea>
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
						<div class="row">
							<div class="col-md-8">
								<div class="block block-rounded" style="margin-bottom:0;">
									<div class="block-header">
										<h3 class="block-title">Related Product</h3>
							            <small class="prdvrnterror" style="text-align:center; color:red;background: white;margin: 0;font-size: 16px;font-weight: 600;"> </small>
									</div>
									<div class="block-content block-content-full" style="padding-bottom: 0;padding-top: 0;">
										<div class="row">
											<div class="col-lg-12">
				                                <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                                                    <thead>
                                                        <tr>
                                                            <th class="d-none d-sm-table-cell"> </th>
                                                            <th class="text-center" style="width: 100px;">Image</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 30%;">Name</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 30%;">Type</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 15%;">Stock</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 15%;">MRP</th>
                                                            <th style="width: 15%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(isset($get_product_category)): ?>
        									                <?php foreach($get_product_category as $varprdcat): ?>
        									                    <?php $get_product_variant = DB::table('tblProductVariant')->select('*')->where('intProductID', $varprdcat->intProductID)->get(); ?> 
                                                                <?php if(isset($get_product_variant)): ?>
        									                        <?php foreach($get_product_variant as $key => $var): ?>
                									                     <?php $isProductVariantOk = DB::table('tblProductBestSeller')->select('*')->where(['intCategoryID' =>  $category_data->intID, 'intPrdVariantID' =>  $var->intID])->get(); ?>
                                    										<tr>
                                    											<td class="font-w600 font-size-sm text-center">
                                    											    <?php if(count($isProductVariantOk)>0): ?>
                                											            <input type="checkbox" class="isRelatedPrd" id="intRelatedPrd{{$key+1}}" name="intRelatedPrd[]" value="{{$var->intID}}" pid="{{$var->intProductID}}" checked/>
                                    											    <?php else: ?>
                                											            <input type="checkbox" class="intBestSellerPrd" id="intRelatedPrd{{$key+1}}" name="intRelatedPrd[]" value="{{$var->intID}}" pid="{{$var->intProductID}}"/>
                                    											    <?php endif; ?>
                                											    </td>
                                    											<td class="text-center font-size-sm">
                                    											    <?php $srcImg = DB::table('tblProductImages')->where('intPrdVariantID', $var->intID)->pluck('strImageURL')->first(); ?>
                                    											    <?php if(strlen($srcImg)>0): ?>
                                    											        <img src="<?php echo URL::to('/').$srcImg; ?>" width="80"/>
                                    											    <?php else: ?>
                                    											        <img src="<?php echo URL::to('/')."/public/assets/image-upload.jpg"; ?>" width="80"/>
                                    											    <?php endif; ?>
                                    											</td>
                                    											<td class="font-w600 font-size-sm">{{$var->strName}}</td>
                                    											<td class="d-none d-sm-table-cell font-size-sm">
                                    											    <?php $optionID = DB::table('tblProductAttributesOptionValue')->where('intID', $var->intPAOptionValueID)->pluck('intPAOptionID')->first(); ?>
                                    											    <?php echo DB::table('tblProductAttributesOption')->where('intID', $optionID)->pluck('strName')->first(); ?>
                                    											</td>
                                    											<td class="d-none d-sm-table-cell font-size-sm">{{$var->intQuantity}}</td>
                                    											<td class="d-none d-sm-table-cell font-size-sm">{{$var->strMRP}}</td>
                                    											<td class="text-center">
                                    												<div class="btn-group">
                                    													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="<?php echo URL::to('/'); ?>/admin/edit-product-variant/{{$varprdcat->intProductID}}/{{$var->intID}}">
                                    														<i class="fa fa-fw fa-pencil-alt"></i>
                                    													</a>
                                    													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove"  onclick="return confirm('Are you sure you want to delete this item?');" href="<?php echo URL::to('/'); ?>/admin/delete-product-variant/{{$var->intID}}">
                                    														<i class="fa fa-fw fa-times"></i>
                                    													</a>
                                    												</div>
                                    											</td>
                                    										</tr>
        									                        <?php endforeach; ?>
                									            <?php endif;  ?>
        									                <?php endforeach; ?>
                									    <?php endif;  ?>
                                                    </tbody>
                                                </table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-8">
								<div class="block block-rounded" style="margin-bottom:0;">
									<div class="block-header">
										<h3 class="block-title">Bestseller Product</h3>
							            <small class="prdvrnterror" style="text-align:center; color:red;background: white;margin: 0;font-size: 16px;font-weight: 600;"> </small>
									</div>
									<div class="block-content block-content-full" style="padding-bottom: 0;padding-top: 0;">
										<div class="row">
											<div class="col-lg-12">
				                                <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                                                    <thead>
                                                        <tr>
                                                            <th class="d-none d-sm-table-cell"> </th>
                                                            <th class="text-center" style="width: 100px;">Image</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 30%;">Name</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 30%;">Type</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 15%;">Stock</th>
                                                            <th class="d-none d-sm-table-cell" style="width: 15%;">MRP</th>
                                                            <th style="width: 15%;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php if(isset($get_product_category)): ?>
        									                <?php foreach($get_product_category as $varprdcat): ?>
        									                    <?php $get_product_variant = DB::table('tblProductVariant')->select('*')->where('intProductID', $varprdcat->intProductID)->get(); ?> 
                                                                <?php if(isset($get_product_variant)): ?>
        									                        <?php foreach($get_product_variant as $key => $var): ?>
                									                     <?php $isProductVariantOk = DB::table('tblProductRelated')->select('*')->where(['intCategoryID' =>  $category_data->intID, 'intPrdVariantID' =>  $var->intID])->get(); ?>
                                    										<tr>
                                    											<td class="font-w600 font-size-sm text-center">
                                    											    <?php if(count($isProductVariantOk)>0): ?>
                                											            <input type="checkbox" class="isRelatedPrd" id="intBestSellerPrd{{$key+1}}" name="intBestSellerPrd[]" value="{{$var->intID}}" pid="{{$var->intProductID}}" checked/>
                                    											    <?php else: ?>
                                											            <input type="checkbox" class="intBestSellerPrd" id="intBestSellerPrd{{$key+1}}" name="intBestSellerPrd[]" value="{{$var->intID}}" pid="{{$var->intProductID}}"/>
                                    											    <?php endif; ?>
                                											    </td>
                                    											<td class="text-center font-size-sm">
                                    											    <?php $srcImg = DB::table('tblProductImages')->where('intPrdVariantID', $var->intID)->pluck('strImageURL')->first(); ?>
                                    											    <?php if(strlen($srcImg)>0): ?>
                                    											        <img src="<?php echo URL::to('/').$srcImg; ?>" width="80"/>
                                    											    <?php else: ?>
                                    											        <img src="<?php echo URL::to('/')."/public/assets/image-upload.jpg"; ?>" width="80"/>
                                    											    <?php endif; ?>
                                    											</td>
                                    											<td class="font-w600 font-size-sm">{{$var->strName}}</td>
                                    											<td class="d-none d-sm-table-cell font-size-sm">
                                    											    <?php $optionID = DB::table('tblProductAttributesOptionValue')->where('intID', $var->intPAOptionValueID)->pluck('intPAOptionID')->first(); ?>
                                    											    <?php echo DB::table('tblProductAttributesOption')->where('intID', $optionID)->pluck('strName')->first(); ?>
                                    											</td>
                                    											<td class="d-none d-sm-table-cell font-size-sm">{{$var->intQuantity}}</td>
                                    											<td class="d-none d-sm-table-cell font-size-sm">{{$var->strMRP}}</td>
                                    											<td class="text-center">
                                    												<div class="btn-group">
                                    													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="<?php echo URL::to('/'); ?>/admin/edit-product-variant/{{$varprdcat->intProductID}}/{{$var->intID}}">
                                    														<i class="fa fa-fw fa-pencil-alt"></i>
                                    													</a>
                                    													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove"  onclick="return confirm('Are you sure you want to delete this item?');" href="<?php echo URL::to('/'); ?>/admin/delete-product-variant/{{$var->intID}}">
                                    														<i class="fa fa-fw fa-times"></i>
                                    													</a>
                                    												</div>
                                    											</td>
                                    										</tr>
        									                        <?php endforeach; ?>
                									            <?php endif;  ?>
        									                <?php endforeach; ?>
                									    <?php endif;  ?>
                                                    </tbody>
                                                </table>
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
