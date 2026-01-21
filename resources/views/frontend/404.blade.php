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
    min-height: 130px;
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
}
</style>
<!-- ======= Latest Blog- ======= -->  
<style>
						.btn-homepage:hover {
    background: #000 none repeat scroll 0 0;
    }
    .btn-homepage {
    background: #ed5d2a none repeat scroll 0 0;
    border: medium none;
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    line-height: 1;
    margin: 0 auto;
    padding: 17px 26px;
    text-transform: uppercase;
    transition: .3s;
    border-radius: 28px;
    cursor: pointer;
}
						   .brand-partner-logo{
						       text-align: center;
						   }
						
							.brand-partner-logo img {
							width: 260px;
							}
							.brand-partner-logo a img{
							margin: 10px 20px;
							}
						</style>
					
<div class="slider-recent-post-section mt-5">
	<div class="custom-container">
	    <div class="row">
        <div class="col-lg-12 col-md-6 col-xs-12">
            <h2 style="color: #1852fe; font-size:33px;">404 Page Not Found</h2>
            						    <img src="https://www.digitalobsession.in/assets/images/404-error-page.webp" width="100%">
						    <a href="https://www.digitalobsession.in/"><button class="btn-homepage" type="submit">Go To Home Page</button></a>

           
        </div>
        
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
</main>  
@endsection

 