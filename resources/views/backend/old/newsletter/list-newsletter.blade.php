@extends('backend.layouts.frontend')

@section('content')
	<?php $intDBROle = (int)Session::get('userRole'); ?>
	<?php $intDBUserID = (int)Session::get('userID'); ?>
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">
                                Subscriber List 
                            </h1>
                        </div>
                    </div>
                </div>
                <!-- END Hero -->
                <!-- Page Content -->
				@if(Session::has('msg'))
					<small class="alert" style="text-align:center; color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;">  {{Session::get('msg')}} </small>
				@endif
							
                <div class="content">
                    <!-- Dynamic Table with Export Buttons -->
                    <div class="block block-rounded">
                      
                        <div class="block-header block-header-default">
                            <div class="block-title">
                                <?php /*
                                <div class="searchContainer">
                                    <input type="text" id="txtSearch" name="txtSearch" class="form-control" placeholder="Type to search...." onkeyup="myFunction()"/>
                                </div>
                                */ ?>
                            </div>
                            <div class="block-options">
                                <a href="{{ url('backend/export-newsletter-data') }}" class="btn btn-sm btn-success">
                                    Export Data
                                </a>
                            </div>
                        </div>
                        <div class="block-content block-content-full">
                            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
                            <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 80px;">ID</th>
                                        <th class="d-none d-sm-table-cell" style="width: 30%;">Name</th>
                                        <th class="d-none d-sm-table-cell" style="width: 60%;">Email</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
									@foreach($newsletter_list as $var)
										<tr>
											<td class="text-center font-size-sm" style="width: 80px;">{{($loop->index+1)}}</td>
											<td class="d-none d-sm-table-cell font-size-sm" style="width: 30%;">
												<?php echo $var->strFirstName; ?>
											</td>
											<td class="d-none d-sm-table-cell font-size-sm" style="width: 60%;">
												<?php echo $var->strEmail; ?>
											</td>
											<td class="text-center" style="width: 15%;">
												<div class="btn-group">
    													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove" onclick="return confirm('Are you sure you want to delete this subscriber? Once done this can not be recovered/reversed');" href="<?php echo URL::to('/'); ?>/backend/delete-newsletter/{{$var->intID}}">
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
