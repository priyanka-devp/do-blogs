@extends('frontend.layouts.app')
@section('content')
<?php $capabilitiesSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 6, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>
<?php if($capabilitiesSlides->count()>0): ?>
<!-- ======= banner-======= --> 
<style>
  .associates-heading_s {
    color: #fff;
    font-family: 'Sofia Pro';
    font-size: 28px;
    text-align: center;
}

.associates-heading_s span {
    font-size: 46px;
}
.manufacturing-banner img {
    width: 100%;
    display: block;
    margin: 0 auto;
}
.product_section {
    position: relative;
    clear: both;
    display: block;
    margin: 25px 0;
}

.product_section nav {
    position: relative;
    margin-top: 35px;
}
.product_section .nav-item {
    border: 1px solid #6b8e78;
    cursor: pointer;
}
.product_section .nav-item.active {
   background-color: #fcfce2;
    border: 1px solid #6b8e78;
}
.product_section .nav-item:hover {
   background-color: #fcfce2;
    border: 1px solid #6b8e78;
}
.product_section .tab-content .tab-pane{
    border: 1px solid #6b8e78;
}

.product_section .tab-content .tab-pane.active{
    border: 1px solid #6b8e78;
}

.product_section .nav-item h3 {
    font-family: 'Sofia Pro';
    color: #181713;
    font-size: 16px;
    border: 0px;
}

.imgdiv {
    height: 350px;
    position: relative;
    clear: both;
}
.imgdiv img{
    margin:0 auto;
}
.imgdiv+h3{
    font-family: 'Sofia Pro';
    color: #181713;
    font-size: 16px;
    border: 0px;
    text-align:center;
    
}

@media (max-width: 767px) {
    .associates-heading_s{
        font-size: 20px;
    }
    
    .associates-heading_s span {
    font-size: 28px;
}
}
</style>

<div class="employee-support-banner">
	<?php foreach($capabilitiesSlides as $slideKey => $slideVal): ?>
	<img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
	<div class="em-support-banner-title  capabilities-banner-title">
		<div class="custom-container">
			<h2 class="emp-banner-heading"><?php echo $slideVal->txtBnrMainHeading; ?></h2>
		</div>
	</div>
	<?php endforeach; ?>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>	
<?php $capabilityContent =  DB::table('tblPageSection')->select('*')->where(['intID' => 16, 'intStatus' => 1])->first(); ?>
<?php if(strlen($capabilityContent->txtMainTitle)>0): ?>
<!--company section-->
<div class="emp-work-space-section">
	<div class="custom-container">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-xs-12">
				<h2 class="emp-page-heading"><?php echo $capabilityContent->txtMainTitle; ?></h2>
			</div>
			<div class="col-lg-12 col-md-12 col-xs-12">
				<div class="capability-listing">
					<?php echo $capabilityContent->txtSectionDesc; ?>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>	

<div class="associates-section">
	<div class="custom-container">
		<div class="row" id="counter">
			<div class="col-lg-4 col-md-4 col-xs-12">
				<h2 class="associates-heading_s">Sewing <br><span class="big-text count" data-count="1">0</span> <br>million pcs/month </h2>
			</div>
			<div class="col-lg-4 col-md-4 col-xs-12">
				<h2 class="associates-heading_s">Embroidery <br> <span class="big-text count" data-count="42">0</span> <br> billion stitches/month</h2>
			</div>
			<div class="col-lg-4 col-md-4 col-xs-12">
				<h2 class="associates-heading_s">Embroidery machinery <br><span class="big-text count" data-count="18">0</span></h2>
			</div>
		</div>
	</div>
</div>


<div class="capability-tabs-section">
	<div class="custom-container">
		<div class="capability-tabs-inner">
			<ul class="nav nav-tabs" role="tablist">
				<!--<li class="nav-item">  
					<a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">Spinning, Knitting & Processing</a>
					</li>-->
				<!--<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab">Weaving & Processing</a>
					</li>-->
				<li class="nav-item">
					<a class="nav-link active" data-toggle="tab" href="#tabs-3" role="tab">Garmenting</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#tabs-4" role="tab">Design</a>
				</li>
				<!--<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#tabs-5" role="tab">Internal Laboratory</a>
					</li>-->
			</ul>
			<!-- Tab panes -->
			<div class="tab-content">
				<!--<div class="tab-pane " id="tabs-1" role="tabpanel">
					<div class="tab-content-inner">
						<h2 class="emp-page-heading">Spinning, Knitting & Processing</h2>
						<p>In 2012, Matrix set up a USD 130 million world-class, spinning-to-shipping facility located in Shimoga, Karnataka. The campus, which is spread over 250-acres, 
							houses best-in-class technology from around the world for automated material flow and quality assurance. It delivers a wide range of knitted fabrics, including jersey, 
							interlock, pique, lacoste, rib, French terry, jacquards, and auto stripes, in cotton and cotton blends, using low to high yarn counts.
						</p>
						<div class="capability-slider-section">
							<div id="capability-carsouel" class="owl-carousel" data-slider-id="1">
								<div class="capability-item">
									<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-slide-1.jpg">
								</div>
								<div class="capability-item">
									<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-slide-2.jpg">
								</div>
							</div>
						</div>
					</div>
					</div>-->
				<div class="tab-pane active" id="tabs-3" role="tabpanel">
					<div class="tab-content-inner">
                        <?php $garmentingContent =  DB::table('tblPageSection')->select('*')->where(['intID' => 20, 'intStatus' => 1])->first(); ?>
                        <?php if(strlen($garmentingContent->txtMainTitle)>0): ?>
                        	<h2 class="emp-page-heading" ><?php echo $garmentingContent->txtMainTitle; ?></h2>
                        	<?php echo $garmentingContent->txtSectionDesc; ?>
                        <?php endif; ?>	

                        <?php $garmentingSlides =  DB::table('tblGarmentingGallery')->select('*')->where(['intStatus' => 1])->orderBy('intID', 'ASC')->get(); ?>
                        <?php if($garmentingSlides->count()>0): ?> 
    						<div class="capability-slider-section">
    							<div id="certification-carsouel" class="owl-carousel" data-slider-id="1">
                                    <?php foreach($garmentingSlides as $slideKey => $slideVal): ?>
        								<div class="capability-item">
        									<img src="<?php echo URL::to('/').$slideVal->strImageURL; ?>">
        								</div>
                                    <?php endforeach; ?>
    							</div>
    						</div>
                        <?php endif; ?>	
					</div>
				</div>
				<div class="tab-pane" id="tabs-4" role="tabpanel">
					<div class="tab-content-inner">
                        <?php $designContent =  DB::table('tblPageSection')->select('*')->where(['intID' => 21, 'intStatus' => 1])->first(); ?>
                        <?php if(strlen($designContent->txtMainTitle)>0): ?>
                        	<h2 class="emp-page-heading" ><?php echo $designContent->txtMainTitle; ?></h2>
                        	<?php echo $designContent->txtSectionDesc; ?>
                        <?php endif; ?>		

                        <?php $designSlides =  DB::table('tblDesignGallery')->select('*')->where(['intStatus' => 1])->orderBy('intID', 'ASC')->get(); ?>
                        <?php if($designSlides->count()>0): ?> 
    						<div class="capability-slider-section">
							    <div id="manufacturing-excellence-carsouel" class="owl-carousel" data-slider-id="1">
                                    <?php foreach($designSlides as $slideKey => $slideVal): ?>
        								<div class="capability-item">
        									<img src="<?php echo URL::to('/').$slideVal->strImageURL; ?>">
        								</div>
                                    <?php endforeach; ?>
    							</div>
    						</div>
                        <?php endif; ?>	
                        
                        <?php $prdCategory =  DB::table('tblProductCategory')->select('*')->where(['intStatus' => 1])->orderBy('intID', 'ASC')->get(); ?>
                        <?php if($prdCategory->count()>0): ?> 
                        <div class="product_section">
                        	<div class="custom-container">
                        		<h2 class="emp-page-heading" >Product Category</h2>
                                    <nav>
                                      <div class="nav nav-tabs nav-justified" id="nav-tab" role="tablist">
                                        <?php foreach($prdCategory as $pcKey => $pcVal): ?>
                                            <div class="nav-item nav-link <?php echo ($pcKey==0)?'active':''; ?>" id="nav-tab-<?php echo $pcVal->strURL; ?>" data-toggle="tab" href="#nav-<?php echo $pcVal->strURL; ?>" role="tab" aria-controls="nav-<?php echo $pcVal->strURL; ?>" aria-selected="true">
            									<img src="<?php echo URL::to('/').$pcVal->strImageURL; ?>" alt="<?php echo $pcVal->strImageURL; ?>">
                                                <h3><?php echo $pcVal->strTitle; ?></h3>
                                            </div>
                                        <?php endforeach; ?>
                                      </div>
                                    </nav>
                                    <div class="tab-content" id="nav-tabContent">
                                        <?php foreach($prdCategory as $pcKey => $pcVal): ?>
                                              <div class="tab-pane fade <?php echo ($pcKey==0)?'show active':''; ?>" id="nav-<?php echo $pcVal->strURL; ?>" role="tabpanel" aria-labelledby="nav-tab-<?php echo $pcVal->strURL; ?>">
                                                  <div>
                                                      <?php echo $pcVal->strDescription; ?>
                                                  </div>
                                              </div>
                                        <?php endforeach; ?>
                                    </div>
                            </div>
                        </div>
                        <?php endif; ?>	
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $manufacturingContent =  DB::table('tblPageSection')->select('*')->where(['intID' => 17, 'intStatus' => 1])->first(); ?>
<?php if(strlen($manufacturingContent->txtMainTitle)>0): ?>
<div class="market-exelence-sec">
	<div class="custom-container">
		<h2 class="emp-page-heading"><?php echo $manufacturingContent->txtMainTitle; ?></h2>
		<div class="manufacturing-banner">
			<img src="<?php echo URL::to('/').$manufacturingContent->txtSectionImage; ?>">
		</div>
		<div class="capability-listing">
			<?php echo $manufacturingContent->txtSectionDesc; ?>
		</div>
	</div>
</div>
<?php endif; ?>	
<?php $awards =  DB::table('tblAwards')->select('*')->where(['intPageID' => 6, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intID', 'ASC')->get(); ?>
<?php if($awards->count()>0): ?>
<div class="award-sec">
	<div class="custom-container">
		<h2 class="emp-page-heading">Award</h2>
		<div id="capabiliti-award-carsouel" class="owl-carousel" data-slider-id="1">
		<?php foreach($awards as $awKey => $awVal): ?>
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
			    <div class="imgdiv">
				<img class="award-ic" src="<?php echo URL::to('/').$awVal->strImageURL; ?>">
			    </div>
				<h3><?php echo $awVal->strTitle; ?></h3>
				
			</div>
			<?php /* ?>
			<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
				<div class="tab-content-inner" style="padding-top: 0px;">
					<h2><?php echo $awVal->strTitle; ?></h2>
					<?php echo $awVal->strDescription; ?>
				</div>
			</div>
			<?php */ ?>
		</div>
		<?php endforeach; ?>
		</div>
	</div>
</div>
<?php endif; ?>	
@endsection