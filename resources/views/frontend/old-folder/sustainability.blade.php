@extends('frontend.layouts.app')

@section('content')
<style>
.emp-page-heading {
    text-transform: uppercase;
}

.sustainability-info ul li:before {
    content: "";
    width: 16px;
    height: 5px;
    background-color: #6b8e78;
    position: absolute;
    left: -32px;
    top: 12px;
}

.rainharvestting-content h2 {
    text-transform: uppercase;
}
.wind-enery-text-info h2 {
    text-transform: uppercase;
}
.recyclled-yern-heading {
    text-transform: uppercase;
}
.matrix-initative-heading {
    text-transform: uppercase;
}
</style>
<?php $sustainabilitySlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 5, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

            <?php if($sustainabilitySlides->count()>0): ?>
            <!-- ======= banner-======= -->  
            <div class="employee-support-banner">
                <?php foreach($sustainabilitySlides as $slideKey => $slideVal): ?>
            	    <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
                <?php endforeach; ?>
            </div>
            <!-- ======= banner- ======= -->  
            <?php endif; ?>			

            <?php $ourMission =  DB::table('tblPageSection')->select('*')->where(['intID' => 10, 'intStatus' => 1])->first(); ?>
            <?php if(strlen($ourMission->txtMainTitle)>0): ?>
			<!--company section-->
			<div class="emp-work-space-section">
				<div class="custom-container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-xs-12">
							<h2 class="emp-page-heading"><?php echo $ourMission->txtMainTitle; ?></h2>
						</div>
						<div class="col-lg-12 col-md-12 col-xs-12">
						    <div class="sustainability-info">
			                    <?php echo $ourMission->txtSectionDesc; ?>
						    </div>
						</div>
					</div>
				</div>
			</div>
            <?php endif; ?>		

            <?php $solarSection =  DB::table('tblPageSection')->select('*')->where(['intID' => 11, 'intStatus' => 1])->first(); ?>
            <?php if(strlen($solarSection->txtMainTitle)>0): ?>	
			<div class="solar-sustainbuilty-section">
				<div class="custom-container">
					<h2 class="emp-page-heading"><?php echo $solarSection->txtMainTitle; ?></h2>
				</div>
				<div class="sustainbuilty-inner">
					<div class="sustainbuilty-block-left">
						<img src="<?php echo URL::to('/').$solarSection->txtSectionImage; ?>">	     
					</div>
					<div class="sustainbuilty-block-right">
						    <div class="sustainability-info">
			                    <?php echo $solarSection->txtSectionDesc; ?>
						    </div>
					</div>
				</div>
			</div>
            <?php endif; ?>		

            <?php $waterHarvestingSection =  DB::table('tblPageSection')->select('*')->where(['intID' => 12, 'intStatus' => 1])->first(); ?>
            <?php if(strlen($waterHarvestingSection->txtMainTitle)>0): ?>	
            <!--our vission section -->
			<div class="rain-water-harvesting-section">
				<div class="custom-container">
					<div class="row">
						<div class="col-lg-6 col-md-6 col-xs-12" style="display:flex;">
							<div class="rain-harvasting-content-main">
								<div class="rainharvestting-content">
									<h2><?php echo $waterHarvestingSection->txtMainTitle; ?></h2>
									<?php echo $waterHarvestingSection->txtSectionDesc; ?>
								</div>
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-xs-12">
							<div class="rainwater-harvesting-img">
								<img src="<?php echo URL::to('/').$waterHarvestingSection->txtSectionImage; ?>">
							</div>
						</div>
					</div>
				</div>
			</div>
            <?php endif; ?>		

            <?php $windEnergySection =  DB::table('tblPageSection')->select('*')->where(['intID' => 13, 'intStatus' => 1])->first(); ?>
            <?php if(strlen($windEnergySection->txtMainTitle)>0): ?>	
			<div class="wind-energy-section">
				<div class="custom-container">
					<div class="row">
						<div class="col-lg-5 col-md-5 col-xs-12">
							<div class="wind-energy-img">
								<img src="<?php echo URL::to('/').$windEnergySection->txtSectionImage; ?>">
							</div>
						</div>
						<div class="col-lg-7 col-md-7 col-xs-12">
							<div class="wind-enery-text-info">
								<h2><?php echo $windEnergySection->txtMainTitle; ?></h2>
								<?php echo $windEnergySection->txtSectionDesc; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
            <?php endif; ?>	

            <?php $yarnSection =  DB::table('tblPageSection')->select('*')->where(['intID' => 14, 'intStatus' => 1])->first(); ?>
            <?php if(strlen($yarnSection->txtMainTitle)>0): ?>		
			<div class="recycle-yarn-section">
				<div class="custom-container">
					<h2 class="recyclled-yern-heading"><?php echo $yarnSection->txtMainTitle; ?></h2>
					<p class="yearn-info text-center"><?php echo $yarnSection->txtSubTitle; ?></p>
				</div>
				<div class="recycle-yern-inner">
					<div class="recycle-yern-left-content">
    					<div class="yearn-info">
    					    <?php echo $yarnSection->txtSectionDesc; ?>
    					</div>
					</div>
					<div class="recycle-yern-right-img">
						<img src="<?php echo URL::to('/').$yarnSection->txtSectionImage; ?>">
					</div>
				</div>
			</div>
            <?php endif; ?>	

            <?php $initiativeSection =  DB::table('tblPageSection')->select('*')->where(['intID' => 15, 'intStatus' => 1])->first(); ?>
            <?php if(strlen($initiativeSection->txtMainTitle)>0): ?>		
            
			<div class="matrix-initative-section">
				<div class="custom-container">
					<h2 class="matrix-initative-heading"><?php echo $initiativeSection->txtMainTitle; ?></h2>
					<p class="matrix-initative-info"><?php echo $initiativeSection->txtSubTitle; ?></p>
				</div>
				<div class="matrix-initative-inner">
					<div class="initative-left-img">
						<img src="<?php echo URL::to('/').$initiativeSection->txtSectionImage; ?>">
					</div>
					<div class="initative-center-text">
					     <?php echo $initiativeSection->txtSectionDesc; ?>
					</div>
					<div class="initative-right-img">
						<img src="<?php echo URL::to('/').$initiativeSection->txtSectionImage2; ?>">
					</div>
				</div>
			</div>
            <?php endif; ?>	
            
            <div class="certification-sec">
				<div class="custom-container">
					<div class="tab-content-inner">
						<h2 class="emp-page-heading" >Certification</h2>
						<ul class="capability-listing">
							<li>ISO 50001-2018</li>
							<li>HIGG –</li>
						</ul>
						<div class="row">
							<div class="col-lg-3 col-md-5 col-xs-12">
								<h3>Sustainability Certifications</h3>
							</div>
							<div class="col-lg-9 col-md-7 col-xs-12">
								<div class="sustainability-icon">
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/certification-iocn-1.jpg">
									</div>
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/certification-iocn-2.jpg">
									</div>
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/certification-iocn-3.jpg">
									</div>
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/certification-iocn-4.jpg">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-3 col-md-5 col-xs-12">
								<h3>Environmental Management</h3>
							</div>
							<div class="col-lg-9 col-md-7 col-xs-12">
								<div class="sustainability-icon">
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/environmental-icon.jpg">
									</div>
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/environmental-icon-2.jpg">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-3 col-md-5 col-xs-12">
								<h3>Compliance</h3>
							</div>
							<div class="col-lg-9 col-md-7 col-xs-12">
								<div class="sustainability-icon">
									<div class="sus-icon-block">
										<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/compliance-icon-1.jpg">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
@endsection