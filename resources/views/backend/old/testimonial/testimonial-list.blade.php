@extends('backend.layouts.frontend')

@section('content')

            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">
                                Testimonial List 
                            </h1>
								<a type="button" class="btn btn-primary mr-1 float-lg-right" title="Add New"  href="<?php echo URL::to('/'); ?>/backend/new-testimonial"><i class="fa fa-fw fa-plus mr-1"></i> Add New </a>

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
                        <div class="block-content block-content-full">
                            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
                            <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 80px;">ID</th>
                                        <th class="d-none d-sm-table-cell">Image</th>
                                        <th class="d-none d-sm-table-cell">Name</th>
                                        <th class="d-none d-sm-table-cell" style="width: 30%;">Comment</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
									@foreach($testimonial_list as $var)
										<tr>
											<td class="text-center font-size-sm">{{($loop->index+1)}}</td>
											<td class="d-none d-sm-table-cell font-size-sm"><img src="<?php echo URL::to('/'); ?>/{{$var->txtUserImg}}" /></td>
											<td class="font-w600 font-size-sm">
												<a href="<?php echo URL::to('/'); ?>/backend/edit-testimonial/{{$var->intID}}">{{$var->txtName}}</a>
											</td>
											<td class="d-none d-sm-table-cell font-size-sm"><?php echo $var->txtComment; ?></td>
											<td class="text-center">
												<div class="btn-group">
													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="<?php echo URL::to('/'); ?>/backend/edit-testimonial/{{$var->intID}}">
														<i class="fa fa-fw fa-pencil-alt"></i>
													</a>
													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove"  href="<?php echo URL::to('/'); ?>/backend/delete-testimonial/{{$var->intID}}">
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
