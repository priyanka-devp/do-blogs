@extends('frontend.layout.app')
@section('content')
<style>
    .thubnail-band span {
      color: #fff;
      display: inline-block;
      font-family: 'Poppins', sans-serif;
      font-size: calc((100vw - 5em) / 100);
      background: #1852fe;
      width: 12%;
      padding: 7px;
      text-align: center;
}
</style>
<main>
<div class="blog-category-heading-sec">
    <div class="custom-container">
        <?php if(!empty($catID)>0): ?>
        <?php 
            $catName = DB::table('tblBlogCategory')->select('*')->where(array('intID'=> $catID, 'intStatus'=>1))->pluck('txtName')->first();
       ?>
        
        <h1 class="blog-category-heading"><span><?php echo $catName; ?></span></h1>
        
        <?php endif?>
    </div>
</div>
<div class="slider-recent-post-section">
	<div class="custom-container">
		 <div class="row">
		     
		     <div class="col-lg-9 col-md-8 col-xs-12">
		          <div class="blog-category-list">
		              <div class="row">
            		      <?php foreach($allBlogData as $key => $val): ?>
            		      <?php 
                                $catName = DB::table('tblBlogCategory')->select('*')->where(array('intID'=> $val->intCategory, 'intStatus'=>1))->pluck('txtName')->first();
                                $catURL = DB::table('tblBlogCategory')->select('*')->where(array('intID'=> $val->intCategory, 'intStatus'=>1))->pluck('txtURL')->first();
                	       ?>
            	            <div class="col-lg-6 col-md-6 col-xs-12">
            	                <div class="blog-listitem">
            	                     <a href="#"> <div class="blog-list-img" style="background-image: url('{{ env('WEBSITE_URL') }}<?php echo $val->txtFeature?>');">
            	                        
            	                    </div></a>
            	                    <div class="blog-list-content">
            	                       <a href="{{ env('WEBSITE_URL') }}/<?php echo $val->txtURL ?>"><h2><?php echo $val->txtName ?></h2></a>
            	                        <?php echo \Illuminate\Support\Str::limit($val->txtExcerpt, 100, $end='...'); ?>
            	                        <div class="blog-read-more blog-slide-read-btn">
                                            <a href="{{ env('WEBSITE_URL') }}/<?php echo $val->txtURL ?>">Read More</a>
                                        </div>
            	                    </div>
            	                </div>
            	            </div>
            	            <?php endforeach; ?>
	                    </div>
		            </div>
		        </div>
		        <div class="col-lg-3 col-md-4 col-xs-12">
		            <div class="recent-post-section blog-category-sidebar">
		                <div class="sidebar-category-block">
		                    <h2>Categories</h2>
		                      <?php if(count($categoryData)>0): ?>
		                         <?php foreach($categoryData as $catkey => $catval): ?>
        		                    <ul>
        		                        <li><a href="{{ env('WEBSITE_URL') }}/category/<?php echo $catval->txtURL?>"><?php echo $catval->txtName?></a></li>
        		                    </ul>
		                        <?php endforeach; ?>
                        	 <?php endif; ?>
		                </div>
		                <ul class="nav nav-tabs" role="tablist">
                        	<li class="nav-item ">
                        		<a class="nav-link active" data-toggle="tab" role="tab">RECENT</a>
                        	</li>
                        </ul><!-- Tab panes -->
                        <div class="tab-content">
                             <div class="tab-pane active" id="tabs-1" role="tabpanel">
                        	    <?php if(count($recentBlogData)>0): ?>
                        	        <?php foreach($recentBlogData as $key => $values): ?>
                                	   <div class="recent-post-item">
                                	       <div class="recent-item-thumb" style="background-image: url('{{ env('WEBSITE_URL') }}<?php echo $values->txtFeature?>');"></div>
                                	         <div class="recent-item-content">
                                	           <a href="{{ env('WEBSITE_URL') }}/<?php echo $values->txtURL ?>"><h2><?php echo $values->txtName ?></h2>
                                	       </div>
                                	   </div>
                        	         <?php endforeach; ?>
                        	   <?php endif; ?>
                        	</div>
                        </div>
		            </div>
		      </div>
		</div>
	</div>
</div>
<div class="blog-list-section">
    <div class="custom-container">
    </div>
</div>
<div class="blog-footer-space"></div>
</main>

	
	<script>
	$(document).ready(function () {
	  $('#blog-slider-1').owlCarousel({
		  
		loop: true,
		thumbs: true,
		stagePadding: 0,
		items: 1,
		center: false,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: false,
		dots: true,
		margin: 0,
		autoplayTimeout: 3000,
		nav: true,
		navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
		onInitialized  : counter, 
        onTranslated : counter,
		responsive: {
		  0: {
			items: 1,
			margin: 0,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 0,
		  },
		  768: {
			items: 1,
			nav: true,
			margin: 0,
		  },
		  1000: {
			items: 1,
			nav: true,
			loop: true
		  }
		}

		
	  });

function counter(event) {
   var element   = event.target;         // DOM element, in this example .owl-carousel
    var items     = event.item.count;     // Number of items
    var item      = event.item.index + 1;     // Position of the current item
  
  // it loop is true then reset counter from 1
  if(item > items) {
    item = item - items
  }
  $('#counter').html(" "+item+" / "+items)
}

  });

</script>

	<script>
	$(document).ready(function () {
	  $('#blog-slider-2').owlCarousel({
		  
		loop: true,
		thumbs: true,
		stagePadding: 0,
		items: 1,
		center: false,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: false,
		dots: true,
		margin: 0,
		autoplayTimeout: 3000,
		nav: true,
		navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
		onInitialized  : counter, 
        onTranslated : counter,
		responsive: {
		  0: {
			items: 1,
			margin: 0,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 0,
		  },
		  768: {
			items: 1,
			nav: true,
			margin: 0,
		  },
		  1000: {
			items: 1,
			nav: true,
			loop: true
		  }
		}

		
	  });

function counter(event) {
   var element   = event.target;         // DOM element, in this example .owl-carousel
    var items     = event.item.count;     // Number of items
    var item      = event.item.index + 1;     // Position of the current item
  
  // it loop is true then reset counter from 1
  if(item > items) {
    item = item - items
  }
  $('#counter2').html(" "+item+" / "+items)
}

  });

</script>
@endsection