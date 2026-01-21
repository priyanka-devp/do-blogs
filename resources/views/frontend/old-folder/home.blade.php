@extends('frontend.layouts.app')
@section('content')
<style>
	.home-new-slider .owl-prev {
	top: 50%;
	position: absolute;
	left:10px;
	}
	.home-new-slider .owl-next {
	top: 50%;
	position: absolute;
	right: 10px;
	}
	.home-new-slider .owl-next:focus{
	outline: none;
	}
	.home-new-slider .owl-nav{
	font-size: 30px;
	color: #fff;
	}
	.home-new-slider .owl-nav:focus{
	outline: none;
	}
	.home-new-slider .owl-item.active .banner-text h2 {
	transform: scale(0.94);
	animation: scale 3s forwards cubic-bezier(0.5, 1, 0.89, 1);
	filter: blur(0);
	}
	.compaany-title {
        color: #6b8e78;
        font-family: 'Sofia Pro';
        font-size: 30px;
        font-weight: normal;
        margin-bottom: 20px;
        text-transform: capitalize;
        line-height: 40px;
    }
	@keyframes scale {
	100% {
	transform: scale(1);
	}
	}
	@keyframes fade-in {
	100% {
	opacity: 1;
	filter: blur(0);
	}
	}
	.brand-logo-item {
	width: 100%;
	padding: 10px 15px;
	border: 1px solid #dfdfc7;
	}
	.team-item {
	display: flex;
	flex-wrap: wrap;
	border: 2px solid #dfdfc7;
	/*max-height: 550px;
	min-height: 550px;*/
	}    
	.team-text-info p{
	font-family: 'Sofia Pro';
	font-size: 18px;
	color: #181713;
	line-height: 28px;
	margin-top: 30px;
	font-weight: 300;
	}
	.team-img {
	position: relative;
	width: 100%;
	overflow: hidden;
	vertical-align: middle;
	padding: 16px;
	}
	.team-info {
	width: 100%;
	}
	.equ-img{
	width: 100%;
	}
	.matrix-eq-main{
	margin-top: 20px;
	background-color: transparent;
	padding: 0;
	border: 1px solid #6b8e78;
	min-height: 328px;
	}
	.brand-logo-section .owl-nav {
	display: block !important;
	}
	.brand-logo-item {
	width: 100%;
	padding: 10px 15px;
	}
	.brand-logo-section .owl-nav .owl-prev {
	position: absolute;
	top: 30%;
	left: -18px;
	}
	.brand-logo-section .owl-nav .owl-next {
	position: absolute;
	top: 30%;
	right: -18px;
	}
	.brand-logo-section .owl-nav .owl-next:focus{
	outline: none;
	}
	.brand-logo-section .owl-nav .owl-prev:focus{
	outline:none;
	}
	.brand-logo-section .owl-nav span {
	font-size: 38px;
	color: #909090;
	}
	.trending-blocks .owl-nav .owl-prev {
	position: absolute;
	top: 50%;
	left: 0;
	}
	.trending-blocks .owl-nav .owl-next {
	position: absolute;
	top: 50%;
	right: 0;
	}
	.trending-blocks .owl-nav .owl-next:focus{
	outline: none;
	}
	.trending-blocks .owl-nav .owl-prev:focus{
	outline: none;
	}
	.trending-blocks .owl-nav span {
	font-size: 38px;
	color: #909090;
	}
	.view-events-btn{
	text-align: right;
	padding-right: 15px;
	padding-top: 14px;
	padding-bottom: 14px;
	}
	.view-events-btn a {
	display: inline-block;
	font-family: 'Sofia Pro';
	font-size: 16px;
	background-color: #6b8e78;
	color: #fff;
	padding: 5px 20px;
	}
	.view-events-btn a:hover{
	background-color: #000;
	}
	.matrix-info p{
	font-family: 'Sofia Pro';
	color: #181713;
	font-size: 18px;
	line-height: 28px;
	font-weight: 300;
	}
	.matrix-info ul li{
	font-family: 'Sofia Pro';
	color: #181713;
	font-size: 18px;
	line-height: 28px;
	font-weight: 300;
	}
	.trending-info p{
	font-family: 'Sofia Pro';
	font-size: 18px;
	color: #181713;
	line-height: 28px;
	font-weight: 300;
	}
	.trending-info ul li{
	font-family: 'Sofia Pro';
	font-size: 18px;
	color: #181713;
	line-height: 28px;
	font-weight: 300;
	}
	.sustainability-item{
	height:60vh;
	background-position: center;
	background-repeat: no-repeat;
	background-size: cover;
	}
	.quoteParagraph{
	    font-size: 20px !important;
        font-weight: 600 !important;
        color: #6b8e78 !important;
        font-style: italic;
	}
	.matrix-equilbrum {
        background-color: #ffffff  !important;
    }
    .trending-section {
        background-color: #fffff4  !important;
    }
</style>
<?php $homeSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 1, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>
<?php //print_r($homeSlides); ?>
<?php if($homeSlides->count()>0): ?>
<!-- ======= banner-======= -->  
<div class="home-banner">
	<div class="home-new-slider">
		<div id="home-main-carsouel" class="owl-carousel" data-slider-id="1">
			<?php foreach($homeSlides as $slideKey => $slideVal): ?>
			<div class="sustainability-item" style="background-image:url('<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>')">
				<div class="banner-text">
					<h2><?php echo $slideVal->txtBnrMainHeading; ?></h2>
					<h3><?php echo $slideVal->txtBnrSubHeading; ?></h3>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>
<?php $ourstory =  DB::table('tblPageSection')->select('*')->where(['intID' => 3])->first(); ?>
<?php //print($ourstory->txtMainTitle); ?>
<?php if(strlen($ourstory->txtMainTitle)>0): ?>
<!--company section-->
<div class="company-section">
	<div class="custom-container">
		<div class="company-info-block">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-xs-12">
					<h2 class="compaany-title"> <?php echo $ourstory->txtMainTitle; ?>
					</h2>
					<p class="quoteParagraph"><?php echo $ourstory->txtSectionDesc2; ?></p>
				</div>
				<div class="col-lg-12 col-md-12 col-xs-12">&nbsp;</div>
				<div class="col-lg-12 col-md-12 col-xs-12">
					<h2 class="compaany-title"> 
						<?php echo $ourstory->txtSubTitle; ?>
					</h2>
					<div><?php echo $ourstory->txtSectionDesc; ?></div>
					<div class="our-story-btn">
						<?php if(strlen($ourstory->txtLinkURL)>0): ?>
						<a href="<?php echo $ourstory->txtLinkURL; ?>"><?php echo $ourstory->txtLinkName; ?> <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
						<?php else: ?>
						<a href="#"><?php echo $ourstory->txtLinkName; ?> <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>
<div class="associates-section">
	<div class="custom-container">
		<div class="row" id="counter">
			<div class="col-lg-3 col-md-3 col-xs-12">
				<h2 class="associates-heading"><span class="big-text count plus-num" data-count="5000">0</span> <span class="associates-small-text">Associates</span></h2>
			</div>
			<div class="col-lg-3 col-md-3 col-xs-12">
				<h2 class="associates-heading"><span class="big-text count plus-num" data-count="41">0</span> <span class="associates-small-text">Years of delighting customer</span></h2>
			</div>
			<div class="col-lg-3 col-md-3 col-xs-12">
				<h2 class="associates-heading"><span class="big-text count plus-num" data-count="17">0</span> <span class="associates-small-text">Brands with Matrix Products</span></h2>
			</div>
			<div class="col-lg-3 col-md-3 col-xs-12">
				<h2 class="associates-heading"><span class="big-text count plus-num" data-count="2100">0</span> <span class="associates-small-text">Sewing Stations</span></h2>
			</div>
		</div>
	</div>
</div>
<div class="sustainbuilty-section">
	<div class="sustainbuilty-inner">
		<div class="sustainbuilty-block-left">
			<div id="sustainbility-carsouel" class="owl-carousel" data-slider-id="1">
				<div class="sustainability-item">
					<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/sustainability.jpg">
				</div>
				<div class="sustainability-item">
					<img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/matrix-wind-turbine-1.jpg">
				</div>
			</div>
		</div>
		<?php $sustainbuilty =  DB::table('tblPageSection')->select('*')->where(['intID' => 4])->first(); ?>
		<div class="sustainbuilty-block-right">
			<?php if(strlen($sustainbuilty->txtMainTitle)>0): ?>
			<h2 class="sustainbuilty-heading"><?php echo $sustainbuilty->txtMainTitle; ?>
			</h2>
			<div class="our-sustain-info">
				<?php echo $sustainbuilty->txtSectionDesc; ?>
			</div>
			<div class="our-story-btn">
				<?php if(strlen($sustainbuilty->txtLinkURL)>0): ?>
				<a href="<?php echo $sustainbuilty->txtLinkURL; ?>"><?php echo $sustainbuilty->txtLinkName; ?>  <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
				<?php else: ?>
				<a href="#"><?php echo $sustainbuilty->txtLinkName; ?>  <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php $teamMngmnt =  DB::table('tblTeam')->select('*')->where(['intType'=>1, 'intStatus' => 1])->orderBy('intOrder','ASC')->get(); ?>
<?php if($teamMngmnt->count() > 0): ?>
<!--leading way program section -->
<div class="leading-program">
	<div class="custom-container" style="position: relative;">
		<?php /* ?>
		<h2 class="leading-way-heading">Leading The Way</h2>
		<!--<p class="leading-text">The cultural, social, or political environment in which something originates, develops 
			and grows or a mould in which something is ecouraged to be cast or shaped.
			</p>--> 
		<?php */ ?>
		<p class="meet-team-link"><a href="<?php echo URL::to('/'); ?>/our-team">Meet Our Team  <img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/arrow-icon.png"></a></p>
		<?php /* ?>
		<div class="slider-counter"><span></span></div>
		<?php */ ?>
		<div class="team-slider slider owl-carousel">
			<?php foreach($teamMngmnt as $mgmKey => $mgmVal): ?>
			<div>
				<div class="team-item">
					<div class="team-img">
						<img src="<?php echo URL::to('/').$mgmVal->strImageURL; ?>">
					</div>
					<div class="team-info">
						<hr class="devider-line">
						<h2 class="team-name"><?php echo $mgmVal->strName; ?></h2>
						<h3 class="team-designation"><?php echo $mgmVal->strDesignation; ?></h3>
						<div class="team-text-info">
							<?php echo \Illuminate\Support\Str::limit($mgmVal->strDescription, 150, $end='...') ?>
							<a class="meet-team-link" href="<?php echo URL::to('/'); ?>/our-team">Read More</a>
						</div>
					</div>
				</div>
			</div>
			<?php endforeach;?>
		</div>
	</div>
</div>
<?php endif; ?>

<?php $matrix_equilbrum =  DB::table('tblMatrixEquilibrium')->select('*')->where(['intStatus' => 1])->get(); ?>
<?php if($matrix_equilbrum->count()>0): ?>
<!--Matrix equilbrum section-->
<div class="matrix-equilbrum">
	<div class="custom-container">
		<h2 class="matrix-heading">Matrix Equilibrium</h2>
		<p class="matrix-info">Commitment to generate positive change for people and our partners.</p>
		<div class="row">
			<div id="matrix-equilibrium-carsouel" class="owl-carousel" data-slider-id="1">
				<?php foreach($matrix_equilbrum as $meKey => $meVal): ?>
				<div class="col-lg-12 col-md-12 col-xs-12">
					<div class="innovation-block-main">
						<div class="innovation-block">
							<img src="<?php echo URL::to('/').$meVal->strImageURL; ?>">
							<h2><?php echo $meVal->strTitle ; ?></h2>
							<?php echo $meVal->strDescription ; ?>
						</div>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>

<?php $events =  DB::table('tblEventsGallery')->select('*')->where(['intStatus' => 1, 'intGalleryType' => 1])->get(); ?>
<?php $eventContent =  DB::table('tblPageSection')->select('*')->where(['intID' => 18])->first(); ?>
<?php //print($events->count()); ?>
<?php if($events->count()>0): ?>
<!--trending section  -->
<div class="trending-section">
	<div class="row" style="margin: 0px">
		<div class="col-lg-5 col-md-5 col-xs-12">
			<?php if(strlen($eventContent->txtMainTitle)>0): ?>
			<h2 class="trending-heading"><?php echo $eventContent->txtMainTitle; ?></h2>
			<div class="trending-info"><?php echo $eventContent->txtSectionDesc; ?></div>
			<?php endif; ?>
		</div>
		<div class="col-lg-7 col-md-7 col-xs-12 tr-block">
			<div class="trending-blocks">
				<div class="row">
					<div id="event-carsouel" class="owl-carousel" data-slider-id="1">
						<?php foreach($events as $eveKey => $eveVal): ?>
						<div class="col-lg-12 col-md-12 col-xs-12">
							<div class="trending-img">
								<img src="<?php echo URL::to('/').$eveVal->strImageURL; ?>">
								<p class="trending-block-text"><span><?php echo $eveVal->strTitle;  ?></span></p>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="view-events-btn">
					<a href="<?php echo URL::to('/'); ?>/employee-support#event-celebration-section">View All</a>
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>
<?php $brand =  DB::table('tblBrand')->select('*')->where(['intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>
<?php if($brand->count()>0): ?>
<!--brand section-->
<div class="brands-section">
	<div class="custom-container">
		<div class="row">
			<div class="col-lg-5 col-md-5 col-xs-12">
				<h2 class="brand-section-heading">Brand Partners</h2>
			</div>
			<div class="col-lg-12 col-md-12 col-xs-12">
				<div class="brand-logo-section">
					<div id="brand-carsouel" class="owl-carousel" data-slider-id="1">
						<?php foreach($brand as $brKey => $brVal): ?>
						<div class="brand-logo-item">
							<img src="<?php echo URL::to('/').$brVal->strBrandThumbnail; ?>" alt="<?php echo $brVal->strName; ?>">
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--brand section-->
<?php endif; ?>
<?php $testimonial =  DB::table('tblTestimonial')->select('*')->where(['intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>
<?php if($testimonial->count()>0): ?>
<!-- =======stories section ======= -->  
<div class="stories-section">
	<div class="custom-container">
		<h2 class="stories-heading">Stories that Inspire		</h2>
		<div class="stories slider-stories owl-carousel">
			<?php foreach($testimonial as $testKey => $testVal): ?>
			<div class="stories-item">
				<div class="storis-icon">
					<img src="<?php echo URL::to('/').$testVal->txtUserImg; ?>" alt="<?php echo $testVal->txtName; ?>">
				</div>
				<div class="story-content">
					<h2 class="stroy-name"><?php echo $testVal->txtName; ?></h2>
					<?php echo $testVal->txtComment; ?>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<div class="stories-counter"><span></span></div>
	</div>
</div>
<?php endif; ?>
@endsection