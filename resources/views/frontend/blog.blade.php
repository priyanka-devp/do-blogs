@extends('frontend.layout.app')
@section('content')
<main>
<style>
p{
    font-family: 'Poppins', sans-serif;
}
h2{
    font-family: 'Poppins', sans-serif;
}
.recent-post-section .nav-item {
    margin-bottom: -1px;
    width: 50%;
}
.do-layout{
    font-size: 12px;
    color: #1852fe;
    font-weight: 500;
    font-family: 'Poppins', sans-serif;
}
.nav-tabs {
 border-bottom:none; 
}
a:hover{
    border:none;
}
.blog-list-content h2 {
    font-size: calc((100vw - 5em) / 78);
    /*min-height: 130px;*/
}
.blog-slide-read-btn a {
    font-size: calc((100vw - 5em) / 97);
}
.join-us{
    font-size: 18px;
    font-weight: 600;
    margin-right: 23px;
}
.social-icons{
        width: 6%;
        margin: 10px;
}
.recent-post-section{
    margin-left: 30px;
    background: #8080801f;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
}
.tab-content{
    padding-left: 18px;
}
.recent-item-content {
    /*padding-top: 10px;*/
    margin-bottom: 38px;
}
.recent-post-item .recent-item-thumb {
    width: 85px;
    height: 75px;
}
#nav-tab{
    margin-left: -20px;
        font-family: 'Poppins', sans-serif;
}
#icons{
    text-align: end;
}
.recent-sidebar-content{
    line-height:1.7;
}
.blog-content{
    font-size: calc((100vw - 5em) / 72);
    line-height: 35px;
    word-break: break-word;
    color: rgb(36, 36, 36);
    font-family: 'Poppins', sans-serif;
}
.get-in-touch{
    margin-left: 35px;
    margin-right: -2px;
    height: 49vh;
    background: #315ffd;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
}
.btn-danger{
    background:red;
    border-radius: 22px;
    width: 50%;
    font-size: 18px;
}
.catname{
    margin-right: 15px;
}
.recent-post-item {
  display: none;
}
.slider-recent-post-section h1 {
    font-family: 'Poppins', sans-serif;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 0;
}
#leadH{
    min-height:72px;
}
@media (max-width: 767px){
.blog-list-content h2 {
    font-size: calc((100vw - 5em) / 20);
    min-height: 70px;
}
.blog-slide-read-btn a {
   font-size: calc((100vw - 5em) / 27);
}
#icons {
   text-align: start; 
}
.recent-post-section{
    margin-left: 0px;
    background: #8080801f;
}
.get-in-touch {
    margin-left: 2px;
    margin-right: -2px;
    height: 57vh;
    background: #1852fe;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
}
.blog-list-img{
    height: 201px;!important
}
.blog-content {
    font-size: calc((100vw - 5em) / 29);
    line-height: 23px;
    word-break: break-word;
    color: rgb(36, 36, 36);
    font-family: 'Poppins', sans-serif;
}
.catname{
    margin-right: 0px;
}
}
@media only screen and (min-width: 768px) and (max-width: 1000px){
    .blog-list-content h2 {
        font-size: calc((100vw - 5em) / 63);
        min-height: 100px;
  }
  .blog-slide-read-btn a {
    font-size: calc((100vw - 5em) / 57);
 }
.blog-list-content h2 {
    font-size: calc((100vw - 5em) / 63);
    min-height: 62px;
 }
 .blog-list-img {
    height: 103px;!mportant
}
.blog-content {
    font-size: calc((100vw - 5em) / 50);
    line-height: 29px;
    word-break: break-word;
    color: rgb(36, 36, 36);
    font-family: 'Poppins', sans-serif;
}
}
</style>
<!-- ======= Latest Blog- ======= -->  

<div class="slider-recent-post-section mt-5">
	<div class="custom-container">
	    <div class="row">
        <div class="col-lg-8 col-md-6 col-xs-12">
            <h1 style="color: #1852fe; font-size:33px;">KNOWLEDGE CENTER</h1>
            <p class="mt-3 blog-content">Welcome to DO Blogs. Discover the latest trends, top-notch tips, and success stories that will boost your digital presence. Join the SEO party and fuel your obsession for digital success!</p>
             <div class="do-layout">
                <a href="https://www.docommunication.io/"><span>Home</span></a>
                <span>&gt;</span>
                <a href="https://www.docommunication.io/blog/"><span>Blog </span></a>
            </div>
            <div class="mt-3">
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
    				<a class="nav-item nav-link " data-toggle="tab" href="#" style="color: black;font-size: 18px;font-weight: 600;">Tag:</a>
    				<?php foreach($categoryData as $catkey => $catval): ?>
    				<a class="mt-2" data-toggle="tab" href="#nav-1-tab"><span class="catname"><?php echo $catval->txtName ?></span></a>
    				<?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-xs-12" id="icons">
            <span class="text-center join-us">Join Us</span>
            <span>
                <a href="https://www.facebook.com/digiobsession/" target="_blank"><img class="social-icons" src="{{ env('WEBSITE_URL') }}/public/images/blog-copy/icon-1.png" alt="Facebook"></a>
                <a href="https://www.linkedin.com/company/digital-obsession-communication-pvt-ltd" target="_blank"><img class="social-icons" src="{{ env('WEBSITE_URL') }}/public/images/blog-copy/icon-2.png" alt="Linkedin"></a>
                <a href="https://www.instagram.com/docommunication.in/" target="_blank"><img class="social-icons" src="{{ env('WEBSITE_URL') }}/public/images/blog-copy/icon-3.png" alt="Instagram"></a>
            </span>
        </div>
    </div>
		<div class="row">
		        <div class="col-lg-12 col-md-12 col-xs-12">
		            <div class="blog-silder-section">
		                <div class="row">
		                        <?php foreach($allBlogData as $key => $val): ?>
		                            <div class="col-lg-4 col-md-4 col-xs-12">
                	                <div class="blog-listitem">
                	                     <a href="{{ env('WEBSITE_URL') }}/<?php echo $val->txtURL ?>"><div class="blog-list-img" alt="<?php echo $val->txtName ?>" style="background-image: url('{{ env('WEBSITE_URL') }}<?php echo $val->txtFeature?>');">
                	                    </div></a>
                	                    <div class="blog-list-content">
                	                        <a href="{{ env('WEBSITE_URL') }}/<?php echo $val->txtURL ?>"><h2 id="leadH"><?php echo \Illuminate\Support\Str::limit($val->txtName, 50, $end='...'); ?></h2></a>
                	                            <div class="blog-read-more blog-slide-read-btn">
                                                   <a href="{{ env('WEBSITE_URL') }}/<?php echo $val->txtURL ?>" style="float:right;  margin-top: -33px;">Read More  <span>&gt;</span></a>
                                                </div>
                	                    </div>
                	                </div>
		                           </div>
                	          <?php endforeach; ?>
		                </div>
		            </div>
		        </div>
		        <!-- ======= Recent Blog- ======= --> 
		        <?php /*?>
		        <div class="col-lg-4 col-md-6 col-xs-12" id="results">
		            <div class="recent-post-section mt-5 ajax-loading">
		                <ul class="nav nav-tabs" role="tablist">
                        	<li class="nav-item">
                        		<a class="nav-link active" data-toggle="tab"  role="tab">RECENT</a>
                        	</li>
                        	<li class="nav-item nav-item2">
                        		<a class="nav-link" data-toggle="tab" id="nav-popular" role="tab">Popular</a>
                        	</li>
                        </ul>
                        <div class="tab-content">
                        	<div class="tab-pane active" id="tabs-1" role="tabpanel">
                        	    <?php if(count($recentBlogData)>0): ?>
                        	       <?php foreach($recentBlogData as $key => $values): ?>
                            	   <div class="recent-post-item">
                            	       <div class="recent-item-thumb" style="background-image: url('{{ env('WEBSITE_URL') }}/<?php echo $values->txtFeature?>');"></div>
                            	         <div class="recent-item-content">
                            	           <h2 class="recent-sidebar-content"><a href="{{ env('WEBSITE_URL') }}/<?php echo $values->txtURL ?>"><?php echo $values->txtName ?></a></h2>
                            	       </div>
                            	   </div>
                        	      <?php endforeach; ?>
                        	   <?php endif; ?>
                        	   <a href="#" id="loadMore">Load More</a>
                        	</div>
                        </div>
                    </div>
                    <div class="row mt-4 get-in-touch">
                            <div class="col-lg-12 col-md-12 col-xs-12 " id="sideBar" style="background: #315ffd;">
                                <div>
                                    <p class="mt-5" style="color:white;">"Unlock the secrets to digital success! Dive into our blogs for expert 
                                    insights on SEO, PPC, performance marketing, web development, and more. 
                                    Stay ahead of trends with our valuable tips and tricks. Elevate your 
                                    online presence and drive results. Explore now for a brighter digital 
                                    future!"</p>
                                </div>
                                <a href="https://www.digitalobsession.in/get-in-touch.php">
                                    <div class="text-center">
                                        <button class="btn btn-danger">Get In Touch</button>
                                    </div>
                                </a>
                            </div>
                        </div>
		        </div>
		        <?php */?>
		  </div>
	</div>
</div>
	</main>
	<!--  JS Files -->

	<script>
	$(document).ready(function () {
	  $('#blog-slider-1').owlCarousel({
		  
		loop: true,
		thumbs: true,
		stagePadding: 15,
		items: 1,
		center: false,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: false,
		dots: true,
		margin: 30,
		autoplayTimeout: 3000,
		nav: true,
		navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
		onInitialized  : counter, 
        onTranslated : counter,
		responsive: {
		  0: {
			items: 1,
			margin: 15,
			stagePadding: 10,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 15,
			stagePadding: 10,
		  },
		  768: {
			items: 1,
			nav: true,
			margin: 15,
			stagePadding: 10,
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
		stagePadding: 15,
		items: 1,
		center: false,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: false,
		dots: true,
		margin: 30,
		autoplayTimeout: 3000,
		nav: true,
		navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
		onInitialized  : counter, 
        onTranslated : counter,
		responsive: {
		  0: {
			items: 1,
			margin: 20,
			stagePadding: 10,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 20,
			stagePadding: 10,
		  },
		  768: {
			items: 1,
			nav: true,
			margin: 30,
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
<script>
          $(document).ready(function(){
          $(".recent-post-item").slice(0, 4).show();
          $("#loadMore").on("click", function(e){
            e.preventDefault();
            $(".recent-post-item:hidden").slice(0, 4).slideDown();
            if($(".recent-post-item:hidden").length == 0) {
              $("#loadMore").text("No Content").addClass("noContent");
            }
          });
          
        })
    </script>
</main>  
@endsection

 