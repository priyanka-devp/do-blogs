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
                               All Leads <?php // echo uniqid(); ?>
                            </h1>
                            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-alt">
                                    <li class="breadcrumb-item" aria-current="page">
                                        <a class="link-fx" href="">Leads</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <!-- END Hero -->
                <!-- Page Content -->
                <div class="content">
                    <!-- Dynamic Table with Export Buttons -->
                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title"></h3>
                            <div class="block-options">
                                <a href="{{ url('backend/export-lead-data') }}" class="btn btn-sm btn-success">
                                    Export Data
                                </a>
                            </div>
                        </div>
                        <div class="block-content block-content-full">
                            <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
	                            <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
                                    <thead>
                                        <tr>
                                            <th class="text-center">S. No</th>
                                            <th class="d-none d-sm-table-cell" >Name</th>
                                            <th class="d-none d-sm-table-cell" >Email</th>
                                            <th class="d-none d-sm-table-cell" >Phone</th>
                                            <th class="d-none d-sm-table-cell" >Comments</th>
                                            <th class="d-none d-sm-table-cell" >Type</th>
                                            <th class="d-none d-sm-table-cell" >Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($lead_list as $key => $val): ?>
    							            <tr>
    											<td class="text-center font-size-sm"><?php echo ($key+1); ?></td>
    											<td class="d-none d-sm-table-cell font-size-sm"><?php echo $val->strName; ?></td>
    											<td class="d-none d-sm-table-cell font-size-sm"><?php echo $val->strEmail; ?></td>
    											<td class="d-none d-sm-table-cell font-size-sm"><?php echo $val->strPhone; ?></td>
    											<td class="d-none d-sm-table-cell font-size-sm"><?php echo $val->strComments; ?></td>
    											<td class="d-none d-sm-table-cell font-size-sm"><?php echo $val->strQueryType; ?></td>
    											<td class="d-none d-sm-table-cell font-size-sm"><?php echo date('d-m-Y', strtotime($val->dtCreated)); ?></td>
    											<td class="text-center">
    												<div class="btn-group">
    													<a type="button" class="btn btn-sm btn-alt-primary" title="Edit" href="{{ url('backend/view-lead') }}/<?php echo $val->intID; ?>">
    														<i class="fa fa-fw fa-eye"></i>
    													</a>
    													<a type="button" class="btn btn-sm btn-alt-primary" title="Remove" onclick="return confirm('Are you sure you want to delete this lead? Once done this can not be recovered/reversed');" href="<?php echo URL::to('/'); ?>/backend/delete-lead/{{$val->intID}}">
    														<i class="fa fa-fw fa-times"></i>
    													</a>
    												</div>
    											</td>
    										</tr>
                                        <?php endforeach; ?>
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
