@extends('backend.layouts.frontend')

@section('content')
<?php
//if($_SERVER['HTTP_HOST']) $DOMAIN = $_SERVER['HTTP_HOST']; else $DOMAIN = $_SERVER['SERVER_NAME'];
//if($_SERVER['HTTPS']) $SERV = "https"; else $SERV = "http";
//define("SITEURL",$SERV."://".$DOMAIN);
?>
            <!-- Main Container -->
            <main id="main-container">
                <!-- Hero -->
                <div class="bg-body-light">
                    <div class="content content-full">
                        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                            <h1 class="flex-sm-fill h3 my-2">
                                Featured Image List 
								
								<a type="button" class="btn btn-primary mr-1 float-lg-right" title="Add New"  href="<?php echo URL::to('/'); ?>/admin/new-featured-section-form"><i class="fa fa-fw fa-plus mr-1"></i> Add New </a>
                            </h1>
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
                                        <th>Banner Img</th>
                                        <th class="d-none d-sm-table-cell" style="width: 30%;">Main Heading</th>
                                        <th class="d-none d-sm-table-cell" style="width: 15%;">Status</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
									@foreach($banner_list as $var)
										<tr>
											<td class="text-center font-size-sm">{{($loop->index+1)}}</td>
											<td class="font-w600 font-size-sm">
												<img src="{{ URL::to('/').$var->txtBnrDsktp}}" alt="" style="width:200px;"/>
											</td>
											<td class="d-none d-sm-table-cell font-size-sm">
												{{$var->txtBnrMainHeading}}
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
													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="<?php echo URL::to('/'); ?>/admin/edit-featured-section-form/{{$var->intID}}">
														<i class="fa fa-fw fa-pencil-alt"></i>
													</a>
													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove"  href="<?php echo URL::to('/'); ?>/admin/delete-featured-section/{{$var->intID}}">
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
