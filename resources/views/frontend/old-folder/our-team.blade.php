@extends('frontend.layouts.app')

@section('content')

<?php $teamMngmnt =  DB::table('tblTeam')->select('*')->where(['intType'=>1, 'intStatus' => 1])->orderBy('intOrder','ASC')->get(); ?>
<?php $teamCore =  DB::table('tblTeam')->select('*')->where(['intType'=>2, 'intStatus' => 1])->orderBy('intOrder','ASC')->get(); ?>

<?php $teamSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 9, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

<?php if($teamSlides->count()>0): ?>
<!-- ======= banner-======= -->  
<div class="employee-support-banner">
    <?php foreach($teamSlides as $slideKey => $slideVal): ?>
	    <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
		<div class="em-support-banner-title">
			<div class="custom-container">
				<h2 class="team-banner-heading"><?php echo $slideVal->txtBnrMainHeading; ?></h2></h2>
			</div>
		</div>
    <?php endforeach; ?>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>
 
			<!--team Tabs section-->
			<div class="team-tabs-section">
				<div class="custom-container">
					<ul class="nav nav-tabs tabs-block" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">Management</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">Core</a>
						</li>
					</ul>
					<!-- Tab panes -->
					<div class="tab-content">
						<div class="tab-pane active" id="tabs-1" role="tabpanel">
						    <?php if($teamMngmnt->count() > 0): ?>
						        <?php foreach($teamMngmnt as $mgmKey => $mgmVal): ?>
        							<div class="management-team-block">
        							    
        							    <?php $rowReverse = ""; ?>
    						            <?php if(($mgmKey%2)==0): ?>
        							        <?php $rowReverse = ""; ?>
    						            <?php else: ?>
        							        <?php $rowReverse = "mg-tem-row-reverce"; ?>
    						            <?php endif; ?>
    						            
								        <div class="row <?php echo $rowReverse; ?>">
        									<div class="col-lg-3 col-md-4 col-xs-12">
        										<div class="management-thumb">
        											<img src="<?php echo URL::to('/').$mgmVal->strImageURL; ?>">
        										</div>
        									</div>
        									<div class="col-lg-9 col-md-8 col-xs-12">
        										<div class="management-content">
        											<h2 class="mg-team-name"><?php echo $mgmVal->strName; ?></h2>
        											<h3 class="mg-team-desi"><?php echo $mgmVal->strDesignation; ?></h3>
        											<?php echo $mgmVal->strDescription; ?>
        											<hr class="mg-hr-devider">
        										</div>
        									</div>
        								</div>
        							</div>
						        <?php endforeach;?>
                            <?php endif; ?>
						</div>
						<div class="tab-pane" id="tabs-2" role="tabpanel">
							<div class="core-team-block">
								<div class="row">
        						    <?php if($teamCore->count() > 0): ?>
        						        <?php foreach($teamCore as $coreKey => $coreVal): ?>
        									<div class="col-lg-4 col-md-4 col-xs-12">
        										<div class="core-team-main">
        											<div class="core-team-item">
        												<img src="<?php echo URL::to('/').$coreVal->strImageURL; ?>">
        											</div>
        											<div class="core-team-name">
        												<h2><?php echo $coreVal->strName; ?></h2>
        											</div>
        											<div class="core-team-desi">
        												<h2><?php echo $coreVal->strDesignation; ?></h2>
        											</div>
        										</div>
        									</div>
        						        <?php endforeach;?>
                                    <?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
@endsection