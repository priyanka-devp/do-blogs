@extends('frontend.layouts.app')

@section('content')
<style>
    .apparel-heading {
            text-transform: capitalize;
    }
    .emp-page-heading {
           text-transform: capitalize;
    }
    
</style>
<?php $ourpeopleSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 4, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

<?php if($ourpeopleSlides->count()>0): ?>
<!-- ======= banner-======= -->  
<div class="employee-support-banner">
    <?php foreach($ourpeopleSlides as $slideKey => $slideVal): ?>
	    <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
		<div class="em-support-banner-title">
			<div class="custom-container">
				<h2 class="emp-banner-heading"><?php echo $slideVal->txtBnrMainHeading; ?></h2>
			</div>
		</div>
    <?php endforeach; ?>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>	

<?php $ourContent =  DB::table('tblPageSection')->select('*')->where(['intID' => 7, 'intStatus' => 1])->first(); ?>
<?php if(strlen($ourContent->txtMainTitle)>0): ?>           
	<!--company section-->
	<div class="emp-work-space-section">
		<div class="custom-container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-xs-12">
					<h2 class="emp-page-heading"><?php echo $ourContent->txtMainTitle; ?></h2>
				</div>
				<div class="col-lg-12 col-md-12 col-xs-12">
				    <div class="emp-info">
	                    <?php echo $ourContent->txtSectionDesc; ?>
				    </div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>	

<?php $apparelSkill =  DB::table('tblPageSection')->select('*')->where(['intID' => 8, 'intStatus' => 1])->first(); ?>
<?php if(strlen($apparelSkill->txtMainTitle)>0): ?> 
	<div class="sustainbuilty-section">
		<div class="sustainbuilty-inner">
			<div class="sustainbuilty-block-left">
				<img src="<?php echo URL::to('/').$apparelSkill->txtSectionImage; ?>">	     
			</div>
			<div class="apparel-skill-development">
				<h2 class="apparel-heading"><?php echo $apparelSkill->txtMainTitle; ?></h2>
				<div class="apparel-sec-info">
				    <div class="emp-info">
	                    <?php echo $apparelSkill->txtSectionDesc; ?>
				    </div>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>	


<?php $awards =  DB::table('tblAwards')->select('*')->where(['intPageID' => 4, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intID', 'ASC')->get(); ?>
<?php if($awards->count()>0): ?>
<!--leading way program section -->
<div class="skill-up-program-section award-sec-main">
	<div class="custom-container" style="position: relative;">
		<h2 class="emp-page-heading">Awards</h2>
		<div class="skill-up-team-sec">
			<div class="row">
			    <div id="emp-award-carsouel" class="owl-carousel" data-slider-id="1">
                <?php foreach($awards as $awKey => $awVal): ?>
					<div class="col-lg-12 col-md-12 col-xs-12">
						<div class="team-item skill-up-item">
							<div class="team-img">
								<img src="<?php echo URL::to('/').$awVal->strImageURL; ?>">
							</div>
							<div class="team-info">
								<hr class="devider-line">
								<h2 class="skill-team-name"><?php echo $awVal->strTitle; ?></h2>
								<!--<h3 class="team-designation">Managing Director</h3>-->
								<div class="skill-team-text-info">
								    <?php echo $awVal->strDescription; ?>
								</div>
							</div>
						</div>
					</div>
                <?php endforeach; ?>
			</div>
            </div>
		</div>
	</div>
</div>
<?php endif; ?>	

<?php $matrixFamilySection =  DB::table('tblPageSection')->select('*')->where(['intID' => 9, 'intStatus' => 1])->first(); ?>
<?php $matrixFamilySlider =  DB::table('tblMatrixFamilyGallery')->select('*')->orderBy('intID', 'ASC')->get(); ?>
<!--trending section  -->
<div class="matrix-family-section">
	<div class="row" style="margin: 0px">
		<div class="col-lg-5 col-md-5 col-xs-12">
            <?php if(strlen($matrixFamilySection->txtMainTitle)>0): ?>	
				<h2 class="emp-page-heading" style="font-weight: 700;"><?php echo $matrixFamilySection->txtMainTitle; ?></h2>
				<div class="emp-info">
				    <?php echo $matrixFamilySection->txtSectionDesc; ?>
				</div>
		    <?php endif; ?>	
		</div>
		<div class="col-lg-7 col-md-7 col-xs-12 tr-block">
			<div class="trending-blocks fm-slider">
				<div class="family-slider-counter"><span></span></div>
                <?php if($matrixFamilySlider->count()>0): ?>
					<div class="family-slider matrix-family-slider owl-carousel">
                        <?php foreach($matrixFamilySlider as $mfKey => $mfVal): ?>
							<div>
								<div class="matrix-family-item">
									<div class="matrix-family-img">
										<img src="<?php echo URL::to('/').$mfVal->strImageURL; ?>">
									</div>
								</div>
							</div>
                        <?php endforeach; ?>
					</div>
                <?php endif; ?>	
			</div>
		</div>
	</div>
</div>
<!--Matrix equilbrum section-->


<?php $events =  DB::table('tblEventsGallery')->select('*')->where(['intStatus' => 1, 'intGalleryType' => 1])->orderBy('intID', 'ASC')->get(); ?>
<?php if($events->count()>0): ?>
<!--leading way program section -->
<div class="skill-up-program-section award-sec-main" id="event-celebration-section">
	<div class="custom-container" style="position: relative;">
		<h2 class="emp-page-heading">EVENTS & CELEBRATIONS</h2>
		<div class="skill-up-team-sec">
			<div class="row">
			    <div id="emp-event-carsouel" class="owl-carousel" data-slider-id="1">
			    <?php foreach($events as $eveKey => $eveVal): ?>
					<div class="col-lg-12 col-md-12 col-xs-12">
						<div class="event-item skill-up-item">
							<div class="event-img">
								<img src="<?php echo URL::to('/').$eveVal->strImageURL; ?>">
							</div>
							<div class="event-info">
								<hr class="devider-line">
								<h2 class="skill-team-name"><?php echo $eveVal->strTitle; ?></h2>
							</div>
						</div>
					</div>
                <?php endforeach; ?>
			</div>
            </div>
		</div>
	</div>
</div>
<?php endif; ?>	

			
@endsection