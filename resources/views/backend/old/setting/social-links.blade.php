@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Modify Social Links</h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Home</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('backend/modify-social-links') }}">Modify Social Links</a>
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
					<div class="content">
						<div class="row">
							<div class="col-md-12">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Social Links Information</h3>
									</div>
									<div class="block-content block-content-full">
    				                    <form class="" action="<?php echo URL::to('/'); ?>/backend/update-social-links" method="POST" enctype="multipart/form-data">
    										<div class="row">
    											<div class="col-lg-12">
												</div>
											</div>
    										<div class="row">
    											<div class="col-lg-12">
        									            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                          <div class="form-group row">
                                                                <div class="col-sm-10">  
                                                                    <label>Social Links</label>
                                                                </div>
                                                                <div class="col-sm-2">  
                                                                    <label>Show/Hide</label>
                                                                </div>
                                                          </div>
        											<?php foreach($socialLinks as $key => $val): ?>
                                                          <div class="form-group row">
                                                            <label for="socialLink{{$key}}" class="col-sm-2 col-form-label"><img src="<?php echo URL::to('/').$val->strFieldValue2 ; ?>" style="width:30px;"/>&nbsp;&nbsp;<?php echo $val->strField ; ?></label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" id="socialLink{{$key}}"  name="socialLink[]" value="<?php echo $val->strFieldValue ; ?>">
        									                  <input type="hidden" name="intType[]" value="<?php echo $val->intType ; ?>">
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <label class="sr-only">Show/Hide</label>
                                                                <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                    <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkShowHide{{$key}}" name="chkShowHide[]" dbChkValCtrl="txtShowHide{{$key}}" <?php echo ($val->intStatus==1)? 'checked':''; ?>>
                                                                    <label class="custom-control-label" for="chkShowHide{{$key}}"><?php echo ($val->intStatus==1)? 'Yes':'No'; ?></label>
                                                                    <input type="hidden" class="txtShowHide{{$key}}" id="isShowHide{{$key}}" name="isShowHide[]" value="<?php echo $val->intStatus ; ?>">
                                                                </div>
                                                            </div>
                                                          </div>
        											<?php endforeach; ?>
													<div class="form-group row">
														<div class="col-12 col-lg-12 text-right">
														    <button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
				                                        </div>
													</div>
    											</div>
    										</div>
    				                    </form>
									</div>
								</div>
							</div>
						</div>
					</div>
                <!-- END Page Content -->		
				<?php //endif; ?>	
            </main>
            <!-- END Main Container -->
@endsection
