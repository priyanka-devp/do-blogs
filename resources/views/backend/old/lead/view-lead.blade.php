@extends('backend.layouts.frontend')
@section('content')
<!-- Main Container -->
<main id="main-container">
	<!-- Page Content -->
	<?php date_default_timezone_set('Asia/Kolkata'); ?>
	<div class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="block block-rounded">
					<div class="block-header">
						<h2 class="block-title" style="font-size: 1rem;"><i class="fa fa-fw fa-reply"></i> View Lead</h2>
					</div>
					<div class="block-content block-content-full">
						<div class="row">
							<div class="col-lg-12">
								<div class="mb-5">
									<div class="form-group row">
										<table class="table table-striped table-vcenter">
											<thead>
												<tr>
													<th class="d-none d-sm-table-cell" style="width: 33.33%;background: #272e38;color: #fff;" colspan="5">Query Details</th>
												</tr>
											</thead>
											<thead>
												<tr>
													<th class="d-none d-sm-table-cell" style="width:20%;">Name</th>
													<th class="d-none d-sm-table-cell" style="width:20%;">Email</th>
													<th class="d-none d-sm-table-cell" style="width:20%;">Phone</th>
													<th class="d-none d-sm-table-cell" style="width:40%;" colspan="2">Query</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->strName; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->strEmail; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->strPhone; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm" colspan="2">
														<p><b><?php echo $view_lead->strComments; ?></b></p>
													</td>
												</tr>
											</tbody>
											<thead>
												<tr>
													<th class="d-none d-sm-table-cell" style="width: 33.33%;background: #272e38;color: #fff;" colspan="5">Campaign Details</th>
												</tr>
											</thead>
											<thead>
												<tr>
													<th class="d-none d-sm-table-cell">Source</th>
													<th class="d-none d-sm-table-cell">Medium</th>
													<th class="d-none d-sm-table-cell">Campaign</th>
													<th class="d-none d-sm-table-cell">Term</th>
													<th class="d-none d-sm-table-cell">Content</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->utm_source; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->utm_medium; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->utm_campaign; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->utm_term; ?></b></p>
													</td>
													<td class="d-none d-sm-table-cell font-size-sm">
														<p><b><?php echo $view_lead->utm_content; ?></b></p>
													</td>
												</tr>
											</tbody>
										</table>
									    <a class="btn btn-primary" href="<?php echo URL::to('/'); ?>/backend/lead-list"><i class="fa fa-fw fa-reply"></i> Back to Leads</a>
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