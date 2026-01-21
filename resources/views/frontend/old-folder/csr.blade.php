@extends('frontend.layouts.app')

@section('content')
<style>
   
</style>
<?php $csrSlides =  DB::table('tblPageBanner')->select('*')->where(['intPageID' => 3, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get(); ?>

<?php if($csrSlides->count()>0): ?>
<!-- ======= banner-======= -->  
<div class="employee-support-banner">
    <?php foreach($csrSlides as $slideKey => $slideVal): ?>
	    <img src="<?php echo URL::to('/').$slideVal->txtBnrDsktp; ?>">
    <?php endforeach; ?>
</div>
<!-- ======= banner- ======= -->  
<?php endif; ?>
<?php $ngoList =  DB::table('tblNGOs')->select('*')->where(['intStatus' => 1])->orderBy('intID','ASC')->get(); ?>

			<!--company section-->
			<div class="our-society-section">
				<div class="custom-container">
					<h2 class="our-society-heading">Our society</h2>
					<p class="society-info">Every business has a moral responsibility towards the society it draws its  resources from. We regularly participate in social and community  
						development projects both in our areas, and in other parts of the country.
					</p>
					<h3 class="society-sub-heading">We work very closely with two NGOs :</h3>
				</div>
			</div>
			
		    <?php if($ngoList->count() > 0): ?>
		        <?php foreach($ngoList as $ngoKey => $ngoVal): ?>
		        
				    <?php $prntContainerCls = "impact-section"; ?>
		            <?php if(($ngoKey%2)==0): ?>
				        <?php $prntContainerCls = "impact-section"; ?>
		            <?php else: ?>
				        <?php $prntContainerCls = "balaak-trust-section"; ?>
		            <?php endif; ?>
    						            
        			<div class="<?php echo $prntContainerCls; ?>">
        				<div class="custom-container">
        					<div class="row">
            		            <?php if(($ngoKey%2)==0): ?>
            						<div class="col-lg-6 col-md-6 col-xs-12">
            							<div class="impact-imgblock">
        								    <img src="<?php echo URL::to('/').$ngoVal->strImageURL; ?>">
            							</div>
            						</div>
            						<div class="col-lg-6 col-md-6 col-xs-12">
            							<div class="impact-content-block">
            								<h2 class="our-society-heading impact-heading text-center"><span class="heading-underline"><?php echo $ngoVal->strTitle; ?></span></h2>
            								<div class="impact-content">
            								    <?php echo $ngoVal->strDescription; ?>
            								</div>
            							</div>
            						</div>
            		            <?php else: ?>
            						<div class="col-lg-6 col-md-6 col-xs-12">
            							<div class="balak-trust-content">
            								<h2 class="balak-trust-heading"><span class="balak-trust-heading-underline"><?php echo $ngoVal->strTitle; ?></span></h2>
            								<div class="">
            								    <?php echo $ngoVal->strDescription; ?>
            								</div>
            							</div>
            						</div>
            						<div class="col-lg-6 col-md-6 col-xs-12">
            							<div class="balak-trust-img">
        								    <img src="<?php echo URL::to('/').$ngoVal->strImageURL; ?>">
            							</div>
            						</div>
            		            <?php endif; ?>
        					</div>
        				</div>
        			</div>
		        <?php endforeach;?>
            <?php endif; ?>
@endsection