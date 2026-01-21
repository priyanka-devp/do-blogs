@extends('backend.layouts.frontend')

@section('content')
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">
                               Categories
                            </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item">Catalog</li>
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="{{ url('admin/new-category') }}">Categories</a>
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
                            <div class="block-options">
                                <a href="{{ url('admin/new-category') }}" class="btn btn-sm btn-primary">
                                    Add New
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
                                        <th class="d-none d-sm-table-cell" style="width: 30%;">Parent Category</th>
                                        <th class="d-none d-sm-table-cell" style="width: 30%;">URL</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Status</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
									@foreach($category_list as $var)
										<tr>
											<td class="text-center font-size-sm">{{($loop->index+1)}}</td>
											<td class="font-w600 font-size-sm">
												<a href="<?php echo URL::to('/'); ?>/admin/edit-category/{{$var->intID}}">{{$var->strName}}</a>
											</td>
											<td class="d-none d-sm-table-cell font-size-sm">
											    
                                                <?php 
                                                    $catName = DB::table('tblCategory')->where('intID',$var->intParentCategoryID)->value('strName');
                                                    print($catName);
                                                ?>
											</td>
											<td class="d-none d-sm-table-cell font-size-sm">
												{{$var->strCatURL}}
											</td>
											<td class="d-none d-sm-table-cell">
												@if($var->intStatus==1)
													<span class="badge badge-success">Enable</span>
												@else
													<span class="badge badge-danger">Disable</span>
												@endif
  											</td>
											<td class="text-center">
												<div class="btn-group">
													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="<?php echo URL::to('/'); ?>/admin/edit-category/{{$var->intID}}">
														<i class="fa fa-fw fa-pencil-alt"></i>
													</a>
													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove" onclick="return confirm('Are you sure you want to delete this category?');" href="<?php echo URL::to('/'); ?>/admin/delete-category/{{$var->intID}}">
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
