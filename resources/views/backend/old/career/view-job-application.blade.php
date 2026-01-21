@extends('backend.layouts.frontend')

@section('content')
<style>
    .customer-edit-sec{
        display:none;
    }
    #orderBoxToPrint{
        display:none;
    }
    @media print {
        .customer-edit-sec{
            visibility: hidden !important;
        }
    }
</style>
            <!-- Main Container -->
            <main id="main-container">
                <!-- Page Content -->
				
				@if(Session::has('msg'))
					<small class="alert" style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;">  {{Session::get('msg')}} </small>
				@endif
					<small class="alertError" style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;"> </small>
							
					<?php date_default_timezone_set('Asia/Kolkata'); ?>
					<div class="content" id="orderBox">
						<div class="row">
							<div class="col-md-12">		
								<div class="block block-rounded">
									<div class="block-header">
										<h2 class="block-title" style="font-size: 1rem;"><i class="fa fa-fw fa-reply"></i> Job Application : <?php echo $jobData->strFirstName.' '.$jobData->strMiddleName.' '.$jobData->strLastName; ?></h2>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
                                                       <table class="table table-striped table-vcenter">
                                                            <thead>
                                                                <tr>
                                                                    <th class="d-none d-sm-table-cell" style="width: 33.33%;">Applicant Information</th>
                                                                    <th class="d-none d-sm-table-cell" style="width: 33.33%;">&nbsp;</th>
                                                                    <th class="d-none d-sm-table-cell" style="width: 33.33%;">&nbsp;</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                        										<tr>
                        											<td class="d-none d-sm-table-cell font-size-sm">
                                                                        <p><b>{{$jobData->strFirstName.' '.$jobData->strMiddleName.' '.$jobData->strLastName}}</b></p>
                                                                        <p><i class="fa fa-fw fa-envelope" aria-hidden="true"></i> {{$jobData->strEmail }}</p>
                                                                        <p><i class="fa fa-fw fa-phone-alt"></i>  {{$jobData->strPhone }}</p>
                                                                        <p><i class="fa fa-map-marker-alt" aria-hidden="true"></i>
                                                                        {{$jobData->strAddress1 }},
                                                                        {{$jobData->strAddress2 }},
                                                                        {{$jobData->strCity }},
                                                                        {{$jobData->strZip }}
                                                                        </p>
                        											</td>
                        											<td class="d-none d-sm-table-cell font-size-sm">
                                                                        <p><strong>Postion Applied For: </strong> {{$jobData->strPositionApplied }}</p>
                                                                        <p><strong>How did you hear about us: </strong> {{$jobData->strHearFrom }}</p>
                                                                        <p><strong>Download Resume: </strong> <a href="<?php echo URL::to('/').$jobData->strResumeURL; ?>" download><?php echo URL::to('/').$jobData->strResumeURL; ?></a></p>
                        											</td>
                        											<td class="d-none d-sm-table-cell font-size-sm">&nbsp;</td>
                                                                </tr>
                                                            </tbody>
                                                            <thead>
                                                                <tr>
                                                                    <th class="d-none d-sm-table-cell" style="width: 33.33%;background: #272e38;color: #fff;" colspan="3">HR Comments</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                        										<tr>
                        											<td class="d-none d-sm-table-cell font-size-sm" style="vertical-align: text-top;" colspan="3">
				                                                        <form action="<?php echo URL::to('/'); ?>/backend/update-job-application-status" method="POST" enctype="multipart/form-data">
                                                    						<div class="row">
                                                    							<div class="col-md-12">	
                                													<div class="form-group ">
                                															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															                                <input type="hidden" name="frmJobID" value="{{$jobData->intID}}">
                                    														<label for="strComments">Comments</label>
                                    														<textarea class="form-control" id="strComments" name="strComments">{{$jobData->strComments }}</textarea>
                                													</div>
                                													<div class="form-group row">
                                														<div class="col-12 col-lg-6">
                                															<label for="intStatus" >Application Status</label>
                                                                                            <select class="form-control" id="intStatus" name="intStatus">
                                                                                                <option value="1" <?php echo ($jobData->intStatus==1)? 'selected':''; ?>>Approved</option>
                                                                                                <option value="2" <?php echo ($jobData->intStatus==2)? 'selected':''; ?>>Consideration</option>
                                                                                                <option value="3" <?php echo ($jobData->intStatus==3)? 'selected':''; ?>>Rejected</option>
                                                                                            </select>
                                														</div>
                                														<div class="col-12 col-lg-6">
                                														</div>
                                													</div>
                                													<div class="form-group">
                                														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
                                													</div>
                                        									    </div>
                                            								</div>
                                                                        </form>
                        											</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
        											</div>
        										</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>					
                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
@endsection
