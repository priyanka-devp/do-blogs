@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">
                               All Orders <?php // echo uniqid(); ?>
                            </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="">Orders</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- END Hero -->
<?php //print_r($services_list); ?>
                <!-- Page Content -->
				@if(Session::has('msg'))
					<small class="alert" style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;">  {{Session::get('msg')}} </small>
				@endif
							
                <div class="content">
                    <!-- Dynamic Table with Export Buttons -->
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title"></h3>
                        </div>
                        <div class="block-content block-content-full">
                            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
                            <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 80px;">S. No</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Order ID</th>
                                        <th class="d-none d-sm-table-cell" style="width: 30%;">Customer Name</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Total Quantity</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Total Amount</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Order Date</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
									@foreach($pending_order_list as $var)
										<tr>
											<td class="text-center font-size-sm">{{($loop->index+1)}}</td>
											<td class="d-none d-sm-table-cell font-size-sm">{{$var->strOrderID}}</td>
											<td class="d-none d-sm-table-cell font-size-sm">{{$var->strFirstName.' '.$var->strLastName}}</td>
											<td class="d-none d-sm-table-cell font-size-sm">{{$var->intTotalQuantity}}</td>
											<td class="d-none d-sm-table-cell font-size-sm">{{$var->strGrossValue}}</td>
											<td class="d-none d-sm-table-cell font-size-sm">{{$var->dtCreated}}</td>
											<td class="text-center">
												<div class="btn-group">
													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="<?php echo URL::to('/'); ?>/admin/view-order/{{$var->intID}}" target="_blank">
														<i class="fa fa-fw fa-eye"></i>
													</a>
													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove" onclick="return confirm('Are you sure you want to delete this brand?');" href="<?php echo URL::to('/'); ?>/admin/delete-order/{{$var->intID}}">
														<i class="fa fa-fw fa-times"></i>
													</a>
												</div>
											</td>
										</tr>
									@endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- END Dynamic Table with Export Buttons -->
                </div>
                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
@endsection
