@extends('frontend.layouts.app')

@section('content')
<style>
    .value-listing-img img{
        margin: 0 auto;
        border: 1px solid #6b8e78;
    }
    .emp-page-heading{
        text-transform:uppercase;
    }
    .mile-stone-left {
        position: relative;
        width: 15%;
    }
    .mile-stone-year {
        background-color: #6b8e78;
        padding: 8px 20px;
        height: 100%;
    }
    .mile-stone-content {
        padding-left: 28px;
        padding-top: 10px;
        padding-bottom: 10px;
        width: 75%;
    }
    .mile-stone-year p {
        margin-bottom: 0px;
        color: #fff;
        font-size: 45px;
        font-family: 'Sofia Pro';
        line-height: 2em;
        vertical-align: middle;
        text-align: center;
        position: relative;
    }
    .mile-stone-content p {
        font-family: 'Sofia Pro';
        color: #181713;
        font-size: 16px;
        line-height: 15px;
        font-weight: 500;
        margin-bottom: 6px;
        margin-top: 10px;
        text-transform: capitalize;
    }
    .mile-stone-content ul {
        margin-bottom: 0px;
        padding-left: 20px;
        margin-top: 10px;
    }
    .apparel-heading {
        text-transform: uppercase;
    }
</style>
<?php $aboutSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 2, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

<?php if($aboutSlides->count()>0): ?>
<!-- ======= banner-======= -->  
<div class="employee-support-banner">
    <?php foreach($aboutSlides as $slideKey => $slideVal): ?>
	    <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
    <?php endforeach; ?>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>

<?php $ourStory =  DB::table('tblPageSection')->select('*')->where(['intID' => 1, 'intStatus' => 1])->first(); ?>
<?php if(strlen($ourStory->txtMainTitle)>0): ?>
<!--company section-->
<div class="emp-work-space-section">
	<div class="custom-container">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-xs-12">
				<h2 class="emp-page-heading"><?php echo $ourStory->txtMainTitle; ?></h2>
			</div>
			<div class="col-lg-12 col-md-12 col-xs-12">
			        <?php echo $ourStory->txtSectionDesc; ?>
    			    <?php if(strlen($ourStory->txtLinkName)>0): ?>
        			    <div class="our-story-btn">
        				    <a href="<?php echo $ourStory->txtLinkURL; ?>"><?php echo $ourStory->txtLinkName; ?> <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
        			    </div>
    			    <?php endif; ?>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<?php $ourMission =  DB::table('tblPageSection')->select('*')->where(['intID' => 2, 'intStatus' => 1])->first(); ?>
<?php if(strlen($ourMission->txtMainTitle)>0): ?>
<div class="sustainbuilty-section">
	<div class="sustainbuilty-inner">
		<div class="sustainbuilty-block-left">
			<img src="<?php echo URL::to('/').$ourMission->txtSectionImage; ?>">	     
		</div>
		<div class="apparel-skill-development">
			<h2 class="apparel-heading"><?php echo $ourMission->txtMainTitle; ?></h2>
			<div class="our-mission-info">
			    <?php echo $ourMission->txtSectionDesc; ?>
			</div>
			
		    <?php if(strlen($ourMission->txtLinkName)>0): ?>
			    <div class="our-story-btn">
				    <a href="<?php echo $ourMission->txtLinkURL; ?>"><?php echo $ourMission->txtLinkName; ?> <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
			    </div>
		    <?php endif; ?>
		</div>
	</div>
</div>
<?php endif; ?>

<?php $ourVision =  DB::table('tblPageSection')->select('*')->where(['intID' => 5, 'intStatus' => 1])->first(); ?>
<?php if(strlen($ourVision->txtMainTitle)>0): ?>
<!--our vission section -->
<div class="our-vision-section">
	<div class="row" style="margin: 0px;">
		<div class="col-lg-5 col-md-5 col-xs-12">
			<div class="vision-content">
				<h2 class="apparel-heading our-vision-heading"><?php echo $ourVision->txtMainTitle; ?></h2>
				<p class="emp-info"><?php echo $ourVision->txtSubTitle; ?></p>
				<div class="vision-listing"><?php echo $ourVision->txtSectionDesc; ?></div>
    		    <?php if(strlen($ourVision->txtLinkName)>0): ?>
    			    <div class="our-story-btn">
    				    <a href="<?php echo $ourVision->txtLinkURL; ?>"><?php echo $ourVision->txtLinkName; ?> <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
    			    </div>
    		    <?php endif; ?>
			</div>
		</div>
		<div class="col-lg-7 col-md-7 col-xs-12 vs-img">
			<div class="our-vision-img">
				<img src="<?php echo URL::to('/').$ourVision->txtSectionImage; ?>">
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<?php $ourValues =  DB::table('tblOurValues')->select('*')->where(['intPageID' => 2, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intID', 'ASC')->get(); ?>
<?php if($ourValues->count()>0): ?>
<!--our values section  -->
<div class="our-values-section">
	<div class="custom-container">
		<h2 class="apparel-heading our-vision-heading">Our Values</h2>
		<div class="value-listing">
		    <?php //echo $ourValues->txtSectionDesc; ?>
		</div>
		
		<div id="our-values-carsouel" class="owl-carousel" data-slider-id="1">
            <?php foreach($ourValues as $valueKey => $valueVal): ?>
                 <div class="values-item">
        	             <div class="row">
        	                 <div class="col-lg-3 col-md-4 col-xs-12">
        	                     <div class="value-listing-img">
        	                     <img src="<?php echo URL::to('/').$valueVal->strImageURL; ?>">
        	                     </div>
        	                 </div>
        	                 <div class="col-lg-9 col-md-8 col-xs-12">
        	                     <div class="value-listing">
        	                      <h3><?php echo $valueVal->strTitle; ?></h3>
                                  <?php echo $valueVal->strDescription; ?>
                                </div>
        	                </div>
        	            </div>
        	     </div>
            <?php endforeach; ?>
    	</div>
		
	    <?php /*if(strlen($ourValues->txtLinkName)>0): ?>
		    <div class="our-story-btn">
			    <a href="<?php echo $ourValues->txtLinkURL; ?>"><?php echo $ourValues->txtLinkName; ?> <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
		    </div>
	    <?php endif; */?>
	    
</div>	     
</div>
<?php endif; ?>

<?php $timeline =  DB::table('tblTimeline')->select('*')->where(['intStatus' => 1])->orderBy('intID','ASC')->get(); ?>
<?php if($timeline->count() > 0): ?>
    <!--milestone section  -->
    <div class="our-milestone-section">
    	<div class="custom-container">
		<h2 class="apparel-heading our-vision-heading">Our Milestones</h2>
    		<div class="mile-stone-main">
    			<span class="tm-dot"></span>
    			<?php foreach($timeline as $key => $val): ?>
        			<div class="mile-stone-item">
        				<div class="mile-stone-left">
        					<div class="mile-stone-year">
        						<p><?php echo $val->intYear; ?></p>
        					</div>
        				</div>
        				<div class="mile-stone-content">
        					<?php echo $val->strDescription; ?>
        				</div>
        			</div>
    			<?php endforeach; ?>
    		</div>
    	</div>
    </div>
<?php endif; ?>
@endsection