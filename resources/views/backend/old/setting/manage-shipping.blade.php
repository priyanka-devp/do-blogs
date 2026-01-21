@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">Add Tax </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('admin/manage-tax') }}">Add Tax</a>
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
							
				<form class="mb-5" action="<?php echo URL::to('/'); ?>/admin/add-tax" method="POST" enctype="multipart/form-data">
					<div class="content">
						<div class="row">
							<div class="col-md-2">
                            </div>  
							<div class="col-md-8">		
								<div class="block block-rounded">
									<div class="block-header">
										<h3 class="block-title">Tax Rates(in %)</h3>
									</div>
									<div class="block-content block-content-full">
										<div class="row">
											<div class="col-lg-12">
												<div class="mb-5">
													<div class="form-group row">
														<div class="col-12 col-lg-6">
															<input type="hidden" name="_token" value="{{ csrf_token() }}">
															<label for="intCGST">CGST</label>
															<input type="text" class="form-control" id="intCGST" name="intCGST" placeholder="CGST">
														</div>
														<div class="col-12 col-lg-6">
															<label for="intIGST">IGST</label>
															<input type="text" class="form-control" id="intIGST" name="intIGST" placeholder="IGST">
														</div>
													</div>
													<div class="form-group row">
														<div class="col-12 col-lg-4">
                                                            <label class="d-block">Shipment Included in Tax</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkIndividualOnly" name="chkIndividualOnly" dbChkValCtrl="txtIndividualOnlyChkVal">
                                                                <label class="custom-control-label" for="chkIndividualOnly">No</label>
                                                                <input type="hidden" class="txtIndividualOnlyChkVal" id="isIndividualOnly" name="isIndividualOnly" value="0">
                                                            </div>
														</div>
														<div class="col-12 col-lg-4">
                                                            <label class="d-block">Shipment Excluded in Tax</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkSaleOnly" name="chkSaleOnly" dbChkValCtrl="txtSaleOnlyChkVal">
                                                                <label class="custom-control-label" for="chkSaleOnly">No</label>
                                                                <input type="hidden" class="txtSaleOnlyChkVal" id="isSaleOnly" name="isSaleOnly" value="0">
                                                            </div>
														</div>
														<div class="col-12 col-lg-4">
                                                            <label class="d-block">Tax not Incuded on Product Price</label>
                                                            <div class="custom-control custom-switch custom-control-lg custom-control-inline mb-2">
                                                                <input type="checkbox" class="custom-control-input chkControlYesNo" id="chkShippingFree" name="chkShippingFree" dbChkValCtrl="txtShippingFreeChkVal">
                                                                <label class="custom-control-label" for="chkShippingFree">No</label>
                                                                <input type="hidden" class="txtShippingFreeChkVal" id="isShippingFree" name="isShippingFree" value="0">
                                                            </div>
														</div>
													</div>
													<div class="form-group">
														<button type="submit" class="btn btn-primary"><i class="fa fa-fw fa-check mr-1"></i> Update</button>
														<a href="{{ url('/admin/coupons-list') }}" class="btn btn-danger pull-right"><i class="fa fa-fw fa-times mr-1"></i> Cancel</a>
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
