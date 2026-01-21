@extends('backend.layouts.frontend')
@section('content')
<style>
.catList{
    list-style-type: none;
   
}
.catList:hover{
    background:skyblue;
    color:#fff;
}
#cat{
    overflow-y: scroll;
    height: 20vh;
}
.frm-select-checklist ul li {
    position: relative;
    clear: both;
    margin-left: 0;
    width: 100%;
}

.frm-select-checklist ul li label{
    font-size: 14px;
    padding:10px;
  display: block;
    font-weight: 400;
    }
.frm-select-checklist ul li input[type=checkbox] {
    position: absolute;
    margin: 0;
    width: 20%;
    height: 20px;
    right: 0;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border: none;
    outline: none;
}
.chkMark {
    position: absolute;
    right: 25px;
    content: '';
    display: none;
    width: 0.5em;
    height: 1em;
    border-style: solid;
    border-width: 0 0.26em 0.26em 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    -o-transform: rotate(45deg);
    transform: rotate(45deg);
}

#filter_users{
  width:100%;
  padding:10px;
}

#users-list{
  margin:0;
  padding:0;
}

#users-list li{
  list-style:none;
  margin:5px 0;
  border: 1px solid #e4e4e4;
}
.frm-custom-control {
	position: static;
	clear: both;
	width: 100%;
	padding: 0;
	z-index: 99999;
	background: #fff;
	}
	.frm-select-input {
	position: relative;
	clear: both;
	display: block;
	width: 100%;
	height: calc(1.5em + .75rem + 2px);
	padding: .375rem .75rem;
	font-size: 1rem;
	font-weight: 400;
	line-height: 1.5;
	color: #343a40;
	background-color: #fff;
	background-clip: padding-box;
	border: 1px solid #d5dce1;
	border-radius: .25rem;
	transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
	}
	.frm-select-input-focus {
	color: #343a40;
	background-color: #fff;
	border-color: #b8c8ee;
	outline: 0;
	box-shadow: 0 0 0 0.2rem rgb(81 121 214 / 25%);
	}
	.frm-select-checklist {
	position: absolute;
	clear: both;
	width: 100%;
	z-index: 999;
	background: #fff;
	border: 1px solid #cccc;
	display: none;
	height: auto;
	overflow: hidden;
	}
	.frm-select-checklist ul{
	position: relative;
	clear: both;
	width: 100%;
	list-style: none;
	/*border-left: 1px dashed #222;*/
	padding-left: 0;
	margin-left: 15px;
	}
	.frm-select-checklist ul li{
	position: relative;
	clear: both;
	margin-left: 18px
	}
	.frm-select-checklist ul li.subcatlist {
	margin-left: 36px;
	}
	.frm-select-checklist ul li.sub2catlist {
	margin-left: 54px;
	}
	.frm-select-checklist ul li input[type=checkbox]{
	position: relative;
	margin:0 5px;
	}
	#multiCat{
	    margin-top:-20px;
	}
</style>
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Add Blog </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Blogs</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('/blog-list') }}">Blog List</a>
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
							
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/add-blog" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Blog Details</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<label for="txtName">Name</label>
															<input type="text" class="form-control" id="txtName" name="txtName" placeholder="Blog Name">
														</div>
														<div class="col-6 col-lg-6">
															<label for="strCategoryID">Category</label>
                                                            <div class="frm-custom-control">
                                                                <div class="frm-select-box">
                                                                    <div class="frm-select-input">
                                                                        Category
                                                                    </div>
                                                                    <div class="frm-select-checklist" id="cat">
                                                                      
                                                                        <input class="frm-select-search form-control" type="text" id="C" placeholder="Search for names..">
                                                                        <ul id="users-list"> 
                                                                        @foreach($blogCategory as $values)
                                                                            <li class="catList">
                                                                                <label>
                                                                                    <span class="catname">{{$values->txtName}}</span>
                                                                                    <input type="checkbox" name="intCategory[]" id="langOpt" class="chkCat" value="{{$values->intID}}" catName="{{$values->txtName}}">
                                                                                    
                                                                                    <span class="chkMark"></span>
                                                                                </label>
                                                                            </li>
                                                                        @endforeach
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </div>
														</div>
													</div>
													<div class="form-group">
														<label for="txtExcerpt">Summary</label>
														<textarea class="form-control" id="txtExcerpt" name="txtExcerpt"></textarea>
													</div>
													<div class="form-group">
														<label for="txtShortDescription">Description</label>
														<textarea class="form-control" id="txtShortDescription" name="txtShortDescription"></textarea>
													</div>
													<div class="form-group">
														<label for="txtFAQ">FAQ</label>
														<textarea class="form-control" id="txtFAQ" name="txtFAQ"></textarea>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Featured Image<br/></h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group">
														<label for="fileFeature">Featured Image<small>(Dimension must be 515x410px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileFeature" name="fileFeature" ldngID="bnrfileFeature" prvID="prevfileFeature" txtBxID="txtFeature" scrtype="desktop">														
														<div id="bnrfileFeature"></div>
														<img id="prevfileFeature" src="#" class="" width="100%" style="display:none;"/>
														<input type="hidden" id="txtFeature" name="txtFeature">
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
														<input class="form-control fileBlogImg" type="file" id="fileBnrDsktp" name="fileBnrDsktp" ldngID="bnrDsktploading" prvID="prevBnrDsktp" txtBxID="txtBnrDsktp" scrtype="desktop">														
														<div id="bnrDsktploading"></div>
														<img id="prevBnrDsktp" src="#" class="" width="100%"/>
														<input type="hidden" id="txtBnrDsktp" name="txtBnrDsktp">
													</div>
													<div class="form-group">
														<label for="fileBnrTab">Tablet Banner <small>(Dimension must be 768x360px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrTab" name="fileBnrTab" ldngID="bnrTabloading" prvID="prevBnrTab" txtBxID="txtBnrTab" scrtype="tablet">													
														<div id="bnrTabloading"></div>
														<img id="prevBnrTab" src="#" class="" width="100%" style="display:none"/>
														<input type="hidden" id="txtBnrTab" name="txtBnrTab">
													</div>
													<div class="form-group">
														<label for="fileBnrMob">Mobile Banner <small>(Dimension must be 480x260px)</small></label>
														<input class="form-control fileBlogImg" type="file" id="fileBnrMob" name="fileBnrMob" ldngID="bnrMobloading" prvID="prevBnrMob" txtBxID="txtBnrMob" scrtype="mobile">													
														<div id="bnrMobloading"></div>
														<img id="prevBnrMob" src="#" class="" width="100%" style="display:none"/>
														<input type="hidden" id="txtBnrMob" name="txtBnrMob">
													</div>
													<div class="form-group">
														<label for="txtBnrHeading" class="sr-only">Banner Heading</label>
														<input type="text" class="form-control" id="txtBnrHeading" name="txtBnrHeading" placeholder="Banner Heading">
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
															<option value="1" selected>Published</option>
															<option value="2">Draft</option>
														</select>
													</div>
													<div class="form-group">
														<label for="intFeatureCat">Feature Blog</label>
														<select class="form-control" id="intFeatureCat" name="intFeatureCat">
															<option value="2" selected>NO</option>
															<option value="1">Yes</option>
														</select>
													</div>
													<div class="form-group">
														<label for="intAuthor">Author</label>
															<select class="form-control" id="intAuthor" name="intAuthor">
																<option value="0" selected>Author</option>
																@foreach($blogAuthorName as $val)
																	<option value="{{$val->intID}}">{{$val->txtAuthorName}}</option>
																@endforeach
															</select>
													</div>
													<!--<div class="form-group">-->
													<!--	<label for="txtAuthorName">Author Name</label>-->
													<!--	<input type="text" class="form-control" id="txtAuthorName" name="txtAuthorName" placeholder="Author Name">-->
													<!--</div>-->
													<div class="form-group">
														<label for="dtDate">Date</label>
                                                        <input type="text" class="js-datepicker form-control" id="dtDate" name="dtCreated" data-week-start="1" data-autoclose="true" data-today-highlight="true" data-date-format="dd-mm-yyyy"  placeholder="dd-mm-yyyy">
													</div>
													<div class="form-group">
														<label for="txtURL">Permalink</label>
														<input type="text" class="form-control" id="txtURL" name="txtURL" placeholder="Blog URL (Leave blank for default URL)">
													</div>
													<div class="form-group">
														<label for="strReadTime">Read Time</label>
														<input type="text" class="form-control" id="strReadTime" name="strReadTime" placeholder="Read Time">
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
														<input type="text" class="form-control" id="txtPageMetaTitle" name="txtPageMetaTitle" placeholder="Meta Title">
													</div>
													<div class="form-group">
														<label for="txtPageMetaDescription" class="sr-only">Meta Description</label>
														<textarea class="form-control" id="txtPageMetaDescription" name="txtPageMetaDescription" rows="7">Meta Description</textarea>
													</div>
													<div class="form-group">
														<label for="txtPageMetaKeywords" class="sr-only">Meta Keywords</label>
														<textarea class="form-control" id="txtPageMetaKeywords" name="txtPageMetaKeywords" rows="7">Meta Keywords</textarea>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/blog-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
