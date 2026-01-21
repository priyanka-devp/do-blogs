<?php
function curPageURL1() {
    $pageURL = 'http';
    if ($_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
    $pageURL .= "://";
    if ($_SERVER["SERVER_PORT"] != "80") {
    $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
    } else {
    $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
    }
    return $pageURL;
}

function curPageName() {
  $pagename = explode('.',substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1));
  return $pagename[0];
}

if(curPageName()=="index"){
         $title = "DO Communication";
         $description = "";
         $keywords = "";

}else if(curPageName()=="about-us"){
         $title = "About Us - DO Communication";
         $description = "";
         $keywords = "";
         
}else if(curPageName()=="service"){
         $title = "Service - DO Communication";
         $description = "";
         $keywords = "";
         
}else if(curPageName()=="blog"){
         $title = "Blog - DO Communication";
         $description = "";
         $keywords = "";
         
}else if(curPageName()=="get-in-touch"){
         $title = "Contact Us - DO Communication";
         $description = "";
         $keywords = "";
         
}else if(curPageName()=="privacy-policy"){
         $title = "Terms of Service &amp; Privacy Policy | DO Communication";
         $description = "Terms of Service &amp; Privacy Policy | DO Communication";
         $keywords = "";
         
}else {
        $title = "DO Communication";
         $description = "";
         $keywords = "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) --> 
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-FH0LNYFHKR"></script> 
    <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'G-FH0LNYFHKR'); </script>

  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">
<?php
	$uriArr  = array_values(array_filter(explode("/", Request::path())));
	$urlStart = current($uriArr);
	$urlBase = end($uriArr);
	//print_r($urlBase);
?>

<?php if(!$urlBase): ?>
	<title><?php echo CommonFunction::getTitle(); ?></title>
	<meta name="description" content="<?php echo CommonFunction::getDescription(); ?>">
	<meta property="og:title" content="<?php echo CommonFunction::getTitle(); ?>">
	<meta property="og:description" content="<?php echo CommonFunction::getDescription(); ?>">
<?php else: ?>
	<title><?php echo CommonFunction::getTitle($urlBase); ?></title>
	<meta name="description" content="<?php echo CommonFunction::getDescription($urlBase); ?>">
	<meta property="og:title" content="<?php echo CommonFunction::getTitle($urlBase); ?>">
	<meta property="og:description" content="<?php echo CommonFunction::getDescription($urlBase); ?>">
<?php endif; ?>

<meta property="og:image" content="<?php echo URL::to('/').CommonFunction::getOGImage($urlBase); ?>">
<meta itemprop="image" content="<?php echo URL::to('/').CommonFunction::getOGImage($urlBase); ?>">
<meta property="og:image:secure_url" content="<?php echo URL::to('/').CommonFunction::getOGImage($urlBase); ?>" /> 
<meta property="og:image:width" content="600" /> 
<meta property="og:image:height" content="600" />
   

<meta property="og:url" content="<?php echo Request::url(); ?>">
    <?php if(Request::url()=="https://www.docommunication.io/blog"): ?>
        <link rel="canonical" href="https://www.docommunication.io/blog/" /> 
        
    <?php else: ?>
        <link rel="canonical" href="<?php echo Request::url(); ?>" /> 
        
    <?php endif; ?>
    

<link rel="shortcut icon" href="{{ env('WEBSITE_URL') }}/public/assets/images/favicon.png">

  <!-- CSS Files -->	
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/font-awesome.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/style.css" rel="stylesheet">
  <!--<link href="{{ url('/public/assets/css/style.css')}}">-->
  <!--<link href="{{ env('WEBSITE_URL') }}/public/assets/css/all.css" rel="stylesheet">-->
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/responsive.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/owl.carousel.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/owl.theme.default.min.css" rel="stylesheet">
  <!--<link href="{{ env('WEBSITE_URL') }}/public/assets/css/swiper-bundle.min.css" rel="stylesheet">-->

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&amp;display=swap" rel="stylesheet">  
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '2949291455240680');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=2949291455240680&ev=PageView&noscript=1"
/></noscript>


<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TJRXCW6');</script>
<!-- End Google Tag Manager -->

<!-- End Meta Pixel Code -->
  <style>
      #frmFooter label.error, #contactForm label.error {
        color: #fff;
    }
    .DTMO03mOcjhOlZDxENDxgDhuZgNEMDTtheme--dark{
    display: none !important;
}
  </style>
  <style>

.footer-links a{
    position: relative;
}

#footer-left-block .footer-links a{
    font-size: 1rem;
    color:white!important;
}
.custom-container {
    width: 80vw!important;
    margin: 0px auto;
}
.footer-links a:after {
    content: "";
    width: 1px;
    height: 100%;
    position: absolute;
    right: -10px;
    background-color: #b7b5b6;
    top: 0;
}

.footer-links a:last-child:after{
    display: none;
}

.footer-links a:hover{
    color: #1852fe!important;
}
    #footer-left-block .accordionItem {
    border-bottom: 1px solid #4c4c4c;
    padding: 10px 0px;
}

#footer-left-block .accordionTitle2 {
    cursor: pointer;
    -moz-user-select: none;
    -webkit-user-select: none;
    -ms-user-select: none;
    user-select: none;
    color: #ffffff!important;
    font-weight: 400;
    font-size: 1.8rem!important;
    padding: 18px 38px 18px 0px;
    position: relative;
    font-family: 'Poppins', sans-serif;
}

#footer-left-block .footer-address {
    color: #fff!important;
    font-family: 'Poppins', sans-serif;
    font-weight: normal;
    font-size: 1rem;
    line-height: normal;
    margin-top: 10px;
    text-align: left;
}

#footer-left-block .footer-address.ad-h {
    font-size: 1.1rem;
}

#footer-left-block .accordionTitle2.is-open + .accordionContent {
    display: block;
}

#footer-left-block .accordionTitle2 + .accordionContent {
    display: none;
}

#footer-left-block .accordionTitle2::before {
    content: "";
    display: inline-block;
    position: absolute;
    right: 1px;
    width: 36px;
    height: 36px;
    
    top: 8px;
    border-radius: 50%;
}

#footer-left-block .accordionTitle2.is-open::after {
    transform: rotate(44deg);
    top: 28px;
    right: 13px;
}
#footer-left-block .accordionTitle2::after {
    content: "";
    display: inline-block;
    position: absolute;
    width: 14px;
    height: 14px;
    background: transparent;
    text-indent: -9999px;
    border-top: 2px solid #fff;
    border-left: 2px solid #fff;
    transition: all 250ms ease-in-out;
    text-decoration: none;
    color: transparent;
    transform: rotate(223deg);
    right: 13px;
    top: 30px;
}

#footer-left-block .foot-contact-btns{
    margin-top: 20px;
    margin-bottom: 20px;
}

#footer-left-block .foot-contact-btns a {
    padding: 0px 20px;
    border: 1px solid #fff;
    display: inline-block;
    width: 250px;
    font-family: 'Poppins', sans-serif;
    height: 50px;
    line-height: 48px;
    text-align: center;
    font-size: 16px;
    border-radius: 10px;
    color: #fff!important;
}

#footer-left-block .foot-contact-btns a:hover{
    background-color: #1852fe;
    border-color: #1852fe ;
}

#footer-left-block .dirbtn{
    margin-left: 10px;
}

#footer-left-block .map-icon {
    font-size: 22px !important;
    position: relative;
    top: 0px;
}

.footer-social-block {
    position: relative;
    margin-top: 34px;
}

.footer-social-block:after {
    content: "";
    width: 100%;
    height: 1px;
    background-color: #525252;
    position: absolute;
    top: 50%;
}

.footer-social-block .footer-social{
    text-align: center;
}

.footer-social-block .footer-social span {
    display: inline-block;
    background-color: #0a0609;
    position: relative;
    padding: 0 17px;
    z-index: 1;
}

.footer-social-block .footer-social a{
    margin-top: 0px;
    width: 42px;
    height: 42px;
}
.footer-social a {
    background-color: #fff;
    padding: 6px 8px;
    display: inline-block;
    width: 42px;
    height: 42px;
    text-align: center;
    line-height: 30px;
    border-radius: 50%;
    font-size: 18px;
    color: #1852fe!important;
    margin-top: 12px;
    margin-left: 8px;
}
.footer-social a:hover {
    background-color: #1852fe;
    color:#fff!important;
}
.footer-form .foot-form-heading {
    font-family: 'Poppins', sans-serif;
    color: #fff!important;
    text-align: center;
    font-size: calc((100vw - 5em) / 72);
    margin-bottom: 30px;
    font-weight: 600;
}
@media (max-width: 767px) {
    
    #footer-left-block .accordionTitle2{
        font-size: 1.3rem;
        padding: 14px 38px 14px 0px;
    }
    
    .f-abreak{
        display: none;
    }
    
    #footer-left-block .footer-address {
        font-size: 0.8rem;
        display: block;
    }
    
    #footer-left-block .footer-address.ad-h {
    font-size: 1.3rem;
}
    
     #footer-left-block .footer-links a{
        font-size: 0.8rem;
   }
    
    #footer-left-block .foot-contact-btns a{
       ;
        margin-top: 14px;
    }
    
    #footer-left-block .dirbtn {
    margin-left: 0px;
   }
   
   #footer-left-block .map-icon {
    font-size: 18px !important;
   }
   
   #footer-left-block .foot-contact-btns {
    margin-top: 10px;
    margin-bottom: 12px;
  }
  
  #footer-left-block .foot-contact-btns a{
          margin-top: 10px;
  }
  
   #footer-left-block .banglore-address {
    margin-top: 26px;
  }
  
  #footer-left-block .accordionTitle2::after{
      top: 18px;
  }
}

@media only screen and (min-width: 768px) and (max-width: 1000px)  {
    #footer-left-block .accordionTitle2{
        font-size: 1.6rem;
    }
    
    #footer-left-block .footer-address{
        font-size: 0.9rem;
    }
    
      #footer-left-block .footer-address.ad-h {
    font-size: 1rem;
}
    
     #footer-left-block .footer-links a{
        font-size: 0.9rem;
   }
    
   
    
    #footer-left-block .foot-contact-btns a{
        margin-top: 10px;
    }
    
    #footer-left-block .dirbtn {
       margin-left: 0px;
    }
    
    #footer-left-block .map-icon {
    font-size: 18px !important;
    }
    
}

@media only screen and (min-width: 1001px) and (max-width: 1199px)  {
    #footer-left-block .accordionTitle2{
        font-size: 1.6rem;
    }
    
   #footer-left-block .footer-address {
    font-size: 1rem;
   }
     #footer-left-block .footer-address.ad-h {
    font-size: 1.1rem;
}
   
    #footer-left-block .footer-links a{
        font-size: 1rem;
   }
    
   
    
    #footer-left-block .foot-contact-btns a{
        margin-top: 10px;
    }
    
    #footer-left-block .dirbtn {
       margin-left: 0px;
    }
    
    #footer-left-block .map-icon {
    font-size: 18px !important;
    }
    
}

@media only screen and (min-width: 1200px) and (max-width: 1280px)  {
    #footer-left-block .footer-links a{
        font-size: 0.882rem;
   }
    #footer-left-block .footer-address{
        font-size: 0.882rem;
    }
    
      #footer-left-block .footer-address.ad-h {
    font-size: 1rem;
}
   
    
    #footer-left-block .accordionTitle2{
        font-size: 1.6rem;
    }
}

@media only screen and (min-width: 1281px) and (max-width: 1366px)  {
     #footer-left-block .footer-links a{
        font-size: 0.893rem;
   }
    
    #footer-left-block .footer-address{
        font-size: 0.893rem;
    }
    
      #footer-left-block .footer-address.ad-h {
    font-size: 1rem;
}
   
    
    #footer-left-block .accordionTitle2{
        font-size: 1.4rem;
        padding: 15px 38px 15px 0px;
    }
}

@media only screen and (min-width: 1367px) and (max-width: 1440px)  {
    #footer-left-block .accordionTitle2{
        font-size: 1.4rem;
        padding: 15px 38px 15px 0px;
    }
    
    #footer-left-block .footer-address{
        font-size: 0.813rem;
    }
    
      #footer-left-block .footer-address.ad-h {
    font-size: 1rem;
}
}


</style>
    <!--  JS Files -->
   <script src="{{ env('WEBSITE_URL') }}/public/assets/js/jquery.min.js"></script>
    <!--<script src="js/popper.min.js"></script>-->
   <script src="{{ env('WEBSITE_URL') }}/public/assets/js/bootstrap.min.js"></script>
  
   <script src="{{ env('WEBSITE_URL') }}/public/assets/js/bootstrap.bundle.min.js"></script>
   <script src="{{ env('WEBSITE_URL') }}/public/assets/js/owl.carousel.min.js"></script>
   <!--<script src="{{ env('WEBSITE_URL') }}/public/assets/js/swiper-bundle.min.js"></script>-->
 
<script src="{{ env('WEBSITE_URL') }}/public/assets/js/jquery.validate.min.js"></script>

@if(isset($breadcrumb_type) && in_array($breadcrumb_type, ['blog', 'detail']))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://www.docommunication.io/"
    }
    @if($breadcrumb_type === 'blog')
    ,
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Blog",
      "item": "{{ url('/') }}"
    }
    @elseif($breadcrumb_type === 'detail')
    ,
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Blog",
      "item": "{{ url('/') }}"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "{{ $post_title ?? 'Post' }}",
      "item": "{{ url('/' . $post_slug) }}"
    }
    @endif
  ]
}
</script>
@endif

  </head>
  
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TJRXCW6"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header id="header">

	
	<div class="mobile-menu">
		<div class="mobile-logo">
			<a class="navbar-brand" href="https://www.docommunication.io/" ><img src="{{ env('WEBSITE_URL') }}/public/assets/images/do-logo.png" alt="DO Communication Logo"></a>
		  </div>
		<label for="menu-control" class="hamburger">
			<i class="hamburger__icon"></i>
			<i class="hamburger__icon"></i>
			<i class="hamburger__icon"></i>
		  </label>
		  
		  <input type="checkbox" id="menu-control" class="menu-control">
		                                                
		  
		  <aside class="sidebar">
			
			<div class="sidebar-navigation">
  
				<ul>
					<li><a href="https://www.docommunication.io/about-us.php">About  </a></li>

					<li><a href="https://www.docommunication.io/services.php">Services </a> <em class="fa fa-angle-down" aria-hidden="true"></em>
					
					<ul>
                   	<li ><a href="https://www.docommunication.io/seo-services-company.php" style="padding-left: 20px;">SEO Services</a></li>
                    <li ><a href="https://www.docommunication.io/ppc-management-services.php" style="padding-left: 20px;">Paid Marketing (SEM/PPC)</a></li>
                    <li ><a href="https://www.docommunication.io/website-development.php" style="padding-left: 20px;">Web Development</a></li>
                    </ul>

					</li>
                 	<li><a href="{{ env('WEBSITE_URL') }}/" >Blog </a></li>
                 	<li><a href="https://www.docommunication.io/get-in-touch.php"> Contact  </a></li>
				</ul>
			  </div>
			
			<label for="menu-control" class="sidebar__close"></label>
			
		   
		  </aside>
		  
	</div>

	<div class="navigation-wrap  start-header start-style">
		<div class="topnav-container">

			<div class="top-header">
				<div class="row tp-nav-row">
					<div class="col-lg-3 col-md-3 col-xs-12">
						<div class="logo">
							<a class="navbar-brand" href="https://www.docommunication.io/" ><img src="{{ env('WEBSITE_URL') }}/public/assets/images/do-logo.png" alt="Logo of Do Communication"></a>
						  </div>
					</div>

					
					
					<div class="col-lg-9 col-md-9 col-xs-12 desk-nav">
						<div class="row">
							<div class="col-12">
								<nav class="navbar navbar-expand-md navbar-light">
			
									                                            
								  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
										<span class="navbar-toggler-icon"></span>
									</button>
									   
									<div class="collapse navbar-collapse" id="navbarSupportedContent">
										<ul class="navbar-nav ml-auto  py-4 py-md-0">
											                                               
										<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4 active">
												<a class="nav-link "  href="https://www.docommunication.io/about-us.php" > About    </a></li>

											<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
												<!--<a class="nav-link"  href="#"> Services </a>-->
											   <a class="nav-link dropdown-toggle"  href="https://www.docommunication.io/services.php" role="button" aria-haspopup="true" aria-expanded="false" style="color:white!important;"> Services <em class="fa fa-angle-down" aria-hidden="true"></em></a>
												<div class="dropdown-menu">
													<a class="dropdown-item" href="https://www.docommunication.io/seo-services-company.php">SEO Services</a>
													<a class="dropdown-item" href="https://www.docommunication.io/ppc-management-services.php">Paid Marketing (SEM/PPC)</a>
													<a class="dropdown-item" href="https://www.docommunication.io/website-development.php">Web Development</a>
												</div>
											</li>

											
											<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
												<a class="nav-link" href="{{ env('WEBSITE_URL') }}/" style="color:white!important;">Blog  </a>
											</li>
											
										
											
											<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
												<a class="nav-link nav-contact-btn"  href="https://www.docommunication.io/get-in-touch.php" >Contact </a>
											</li>
											
											
										</ul>
									</div>
									
								</nav>		
							</div>
						</div>
					</div>
					
				</div>
			</div>

			
		</div>
	</div>
<!-- ==== Nav bar ====-->
</header>		<!-- ======= header ======= --> 

@yield('content')
<!-- ======= footer ======= --> 
<div class="footer-section">
	<div class="custom-container">
		<div class="row">
			<div class="col-lg-6 col-md-6 col-xs-12">
				<div id="footer-left-block" class="footer-left">
				
					<div class="footer-logo">
						<img src="{{ env('WEBSITE_URL') }}/public/assets/images/footer-logo.jpg" alt="DO Communication Logo">
					</div>
					
					
					<div class="accordionItem">
						<h3 class="accordionTitle2 is-open">India Office</h3>
						<div class="accordionContent">
						    
						    <p class="footer-address ad-h" style="font-weight: 500;">Delhi-NCR, Gurugram</p>
							<p class="footer-address">Digital Obsession Communication Pvt Ltd B-8,<br class="f-abreak"> Hartron Complex, Electronic City, Udyog Vihar, <br class="f-abreak"> Sector 18, Gurugram, Haryana, India - 122015 </p>
							
							<div class="foot-contact-btns">
							    <a href="tel:+91-9999661915"><i class="fa fa-phone"></i>   +91-9999661915</a>
							    <a class="dirbtn" href="https://goo.gl/maps/jtc2yYymVE6oDe4y8" rel="nofollow" target="_blank"> <i class="fa fa-map-marker map-icon"></i> Direction</a>
							</div>
							
							<p class="footer-address  banglore-address ad-h" style="font-weight: 500;">Bangalore </p>
							<p class="footer-address">#4/4a, Thindlu Main Road, Vidyaranyapura Post, Bangalore 560097</p>
							
							<div class="foot-contact-btns">
							    <a href="tel:+91-9999661915"><i class="fa fa-phone"></i>   +91-9999661915</a>
							    <a class="dirbtn" href="https://goo.gl/maps/jtc2yYymVE6oDe4y8" rel="nofollow" target="_blank"> <i class="fa fa-map-marker map-icon"></i> Direction</a>
							</div>
							
						</div>
					</div>
					
					<div class="accordionItem">
						<h3 class="accordionTitle2 ">USA Office</h3>
						<div class="accordionContent">
						    <p class="footer-address ad-h" style="font-weight: 500;">USA New York </p>
							<p class="footer-address">1506 Summerwalk Parkway, Tucker, GA, 30084 </p>
							
							<div class="foot-contact-btns">
							    <a href="tel:+91-9999661915"><i class="fa fa-phone"></i>   +91-9999661915</a>
							    <a class="dirbtn" href="https://maps.app.goo.gl/LMgMKY7ecjj9PoVk9" rel="nofollow" target="_blank"> <i class="fa fa-map-marker map-icon"></i> Direction</a>
							</div>
							
						</div>
					</div>
					
						<div class="accordionItem">
						<h3 class="accordionTitle2 "> Dubai Office</h3>
						<div class="accordionContent">
						    
						    <p class="footer-address ad-h" style="font-weight: 500;">Dubai - United Arab Emirates </p>
						    
							<p class="footer-address"> Office 106, Building 5, Dubai Investments Park, <br> Green Community East, Dubai - United Arab Emirates</p>
							
							<div class="foot-contact-btns">
							    <a href="tel:+91-9999661915"><i class="fa fa-phone"></i>   +91-9999661915</a>
							    <a class="dirbtn" href="https://maps.app.goo.gl/i8RBVNsvsZbpyNFK7" rel="nofollow" target="_blank"> <i class="fa fa-map-marker map-icon"></i> Direction</a>
							</div>
						</div>
					</div>
					
					
				
					<p class="footer-links"> <a href="https://www.docommunication.io/about-us.php">About</a>   <a href="https://www.docommunication.io/services.php">Services </a> <a href="{{ env('WEBSITE_URL') }}/">Blog   </a> <a href="https://www.docommunication.io/get-in-touch.php">Contact </a> <a href="https://www.docommunication.io/sitemap.php">Sitemap </a></p>
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-xs-12">
			    <?php if(curPageName()!="thankyou"): ?>
				<div id="foot-form" class="footer-form">
					<div class="contact-form-section">
						<h3 class="foot-form-heading">Send Me My Free Website Audit</h3>
						<form action="#" method="post" class="sign-up-form" id="frmFooter">
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="text" name="frmName" class="form-control form-field" placeholder="Name*">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="text" name="frmPhone" class="form-control form-field" placeholder="Mobile Number*">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="email" name="frmEmail" class="form-control form-field" placeholder="Email*">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="text" name="frmWebsite" class="form-control form-field" placeholder="Website url*">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<textarea name="frmMessage" id="msg" class="form-control" placeholder="Message" cols="30" rows="2" style="margin-top: 15px;"></textarea>
								<?php $token = md5(date("Ymd")); $_SESSION['token'] = $token; ?>
								<input type="hidden" class="form-control" id="frmToken" name="frmToken" value="<?php echo $token; ?>">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<div id="f-captcha" class="g-recaptcha" data-sitekey="6LePQgkpAAAAANbvtf38qpPeXFEobfzi3q4EfuhC" style="margin-top: 15px;"></div>
							</div>
							<div class="contact-form-btn">
								<input class="send-btn" name="btnSubmit" id="btnFooterSubmit" type="submit" value="SEND ENQUIRY">
							</div>
						</form>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</div>
		
		
		<div class="footer-social-block">
		    <div class="footer-social">
		        <span>
    				<a href="https://www.facebook.com/digiobsession/" target="blank" rel="nofollow"><i class="fa fa-facebook"></i></a>
    				<a href="https://www.instagram.com/docommunication.io/" target="blank" rel="nofollow"><i class="fa fa-instagram"></i></a>
    				<a href="https://www.linkedin.com/company/digital-obsession-communication-pvt-ltd" target="blank" rel="nofollow"><i class="fa fa-linkedin"></i></a>
				</span>
			</div>
		</div>
		
	</div>
</div>
<div class="footer-bottom">
	<div class="custom-container">
		<div class="row">
			<div class="col-lg-6 col-md-6 col-xs-12">
				<p class="footer-copy-right">Copyright © 2023 Digital Obsession, All rights reserved</p>
			</div>
			<div class="col-lg-6 col-md-6 col-xs-12">
				<p class="footer-bottom-links"> <a href="https://www.docommunication.io/privacy-policy.php" style="color: #fff !important;">Privacy Policy</a>  </p>
			</div>
		</div>
	</div>
</div>
<style>
    #rc-anchor-container{
     width: 100% !important;
}
</style>

<script>
	$(function(){
        jQuery.validator.addMethod("alpha", function(value, element) {
            return this.optional(element) || value == value.match(/^[a-zA-Z\s]+$/);
        });
        
        jQuery.validator.addMethod("alphanumeric", function(value, element) {
            return this.optional(element) || /^[a-z0-9\s]+$/i.test(value);
        }, "Letters, numbers, and underscores only please");
        
        jQuery.validator.addMethod("phoneUS", function (phone_number, element) {
            phone_number = phone_number.replace(/\s+/g, "");
            return this.optional(element) || phone_number.length > 9 &&
            phone_number.match(/^((\+)?[1-9]{1,4})?([-\s\.\/])?((\(\d{1,4}\))|\d{1,4})(([-\s\.\/])?[0-9]{1,6}){2,6}(\s?(ext|x)\s?[0-9]{1,6})?$/);
        });

        $("#frmFooter").validate({
          ignore: [],
          rules: {
            frmName: {
              required: true,
              alpha: true
            },
            frmPhone: {
              required: true,
              number: true,
              minlength: 10,
              maxlength: 11,
            },
            frmEmail: {
              required: true,
              email: true
            },
            frmWebsite: {
              required: true
            },
            frmMessage: {
              alphanumeric: true,
            }
          },
          messages: {
            frmName: {
              required: "Please enter your name.",
              alpha: "Please enter only alphabatic charecters."
            },
            frmPhone: {
              required: "Please enter your phone number.",
              number:  "Please enter a valid 10 digits phone number",
              minlength: "Please enter 10 digits phone number",
              maxlength: "Please enter 10 digits phone number",
            },
            frmEmail: {
              required: "We need your email address to contact you",
              email: "Enter a valid email address."
            },
            frmWebsite: {
              required: "Please enter your Website."
            },
            frmMessage: {
              alphanumeric: "Enter only valid charecters.",
            }
          },
             submitHandler: function(form) { 
                    $("#btnFooterSubmit").val("Submitting..."); 
                    $("#btnFooterSubmit").attr('disabled', true); 
                    form.submit();  
            }
        }); 
   
        $("#frmAbout").validate({
          ignore: [],
          rules: {
            frmName: {
              required: true,
              alpha: true
            },
            frmPhone: {
              required: true,
              number: true,
              minlength: 10,
              maxlength: 11,
            },
            frmEmail: {
              required: true,
              email: true
            },
            frmWebsite: {
              required: true
            },
            frmMessage: {
              alphanumeric: true,
            }
          },
          messages: {
            frmName: {
              required: "Please enter your name.",
              alpha: "Please enter only alphabatic charecters."
            },
            frmPhone: {
              required: "Please enter your phone number.",
              number:  "Please enter a valid 10 digits phone number",
              minlength: "Please enter 10 digits phone number",
              maxlength: "Please enter 10 digits phone number",
            },
            frmEmail: {
              required: "We need your email address to contact you",
              email: "Enter a valid email address."
            },
            frmWebsite: {
              required: "Please enter your Website."
            },
            frmMessage: {
              alphanumeric: "Enter only valid charecters.",
            }
          },
             submitHandler: function(form) { 
                    $("#btnAboutSubmit").val("Submitting..."); 
                    $("#btnAboutSubmit").attr('disabled', true); 
                    form.submit();  
            }
        }); 
        
        $("#contactForm").validate({
          ignore: [],
          rules: {
            frmName: {
              required: true,
              alpha: true
            },
            frmPhone: {
              required: true,
              number: true,
              minlength: 10,
              maxlength: 11,
            },
            frmEmail: {
              required: true,
              email: true
            },
            frmWebsite: {
              required: true
            },
            frmMessage: {
              alphanumeric: true,
            }
          },
          messages: {
            frmName: {
              required: "Please enter your name.",
              alpha: "Please enter only alphabatic charecters."
            },
            frmPhone: {
              required: "Please enter your phone number.",
              number:  "Please enter a valid 10 digits phone number",
              minlength: "Please enter 10 digits phone number",
              maxlength: "Please enter 10 digits phone number",
            },
            frmEmail: {
              required: "We need your email address to contact you",
              email: "Enter a valid email address."
            },
            frmWebsite: {
              required: "Please enter your Website."
            },
            frmMessage: {
              alphanumeric: "Enter only valid charecters.",
            }
          },
             submitHandler: function(form) { 
                    $("#btnSubmit").val("Submitting..."); 
                    $("#btnSubmit").attr('disabled', true); 
                    form.submit();  
             }
        }); 
	});	
</script> 
   <script>
	$(document).ready(function () {
	  $('#bussiness-slider').owlCarousel({
		loop: true,
		thumbs: true,
		items: 1,
		center: true,
		slideTransition: 'linear',
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: false,
		dots: false,
		margin: 25,
		// mouseDrag:false,
		slideSpeed: 4000,
		smartSpeed: 500,
		paginationSpeed: 900,
		//thumbsPrerendered: true,
	    autoplayTimeout: 2000,
		navText : ["<span><img src='{{ env('WEBSITE_URL') }}/public/assets/images/prev-arrow.png'></span>","<span><img src='{{ env('WEBSITE_URL') }}/public/assets/images/next-arrow.png'></span>"],
		responsive: {
		  0: {
			items: 1,
			nav: true,
		  },
		  360: {
			items: 1,
			nav: true,
		  },
		  768: {
			items: 1,
			nav: true,
		  },
		  1000: {
			items: 1,
			nav: true,
			loop: true
		  }
		}
	  });
	  
	  });
	
</script>

<script>
	$(document).ready(function () {
	  $('#review-slider').owlCarousel({
		loop: true,
		thumbs: true,
		items: 1,
		center: false,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: true,
		dots: true,
		margin: 20,
		autoplayTimeout: 3000,
		navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
		responsive: {
		  0: {
			items: 1,
			nav: false,
			margin: 0,
			autoplayTimeout: 5000,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 0,
			autoplayTimeout: 5000,
		  },
		  768: {
			items: 1,
			nav: true,
		  },
		  1000: {
			items: 1,
			nav: true,
			loop: true
		  }
		}
	  });
	  
	  });
	
</script>

<script>
	$(document).ready(function () {
	  $('#blogs-slider').owlCarousel({
		loop: true,
		thumbs: true,
		items: 3,
		center: true,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: true,
		dots: true,
		margin: 82,
		autoplayTimeout: 2000,
		nav: true,
		navText : ["<span><img src='{{ env('WEBSITE_URL') }}/public/assets/images/blog-prev-arrow.png'></span>","<span><img src='{{ env('WEBSITE_URL') }}/public/assets/images/blog-next-arrow.png'></span>"],
		responsive: {
		  0: {
			items: 1,
			margin: 0,
			autoplayTimeout: 4000,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 0,
			autoplayTimeout: 4000,
		  },
		  768: {
			items: 2,
			nav: true,
			margin: 50,
		  },
		  1000: {
			items: 3,
			nav: true,
			loop: true
		  }
		}
	  });
	  
	  });
	
</script>

<script>
	$(document).ready(function () {
	  $('#g-client-testimonial').owlCarousel({
		loop: true,
		thumbs: true,
		items: 1,
		center: false,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: false,
		dots: true,
		margin: 20,
		autoplayTimeout: 3000,
		navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
		responsive: {
		  0: {
			items: 1,
			nav: false,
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
		  },
		  1000: {
			items: 2,
			nav: true,
			loop: true
		  }
		}
	  });
	  
	  });
	
</script>





  <script>
  
  (function ($, window, undefined) {
   
    var $allDropdowns = $();

   
    $.fn.dropdownHover = function (options) {
        
        if('ontouchstart' in document) return this; // don't want to affect chaining

        
        $allDropdowns = $allDropdowns.add(this.parent());

        return this.each(function () {
            var $this = $(this),
                $parent = $this.parent(),
                $dropmenu = $parent.find('.dropdown-menu'),
                defaults = {
                    delay: 500,
                    hoverDelay: 0,
                    instantlyCloseOthers: true
                },
                data = {
                    delay: $(this).data('delay'),
                    hoverDelay: $(this).data('hover-delay'),
                    instantlyCloseOthers: $(this).data('close-others')
                },
                showEvent   = 'show.bs.dropdown',
                hideEvent   = 'hide.bs.dropdown',
                
                settings = $.extend(true, {}, defaults, options, data),
                timeout, timeoutHover;

            $parent.hover(function (event) {
                
                if(!$parent.hasClass('show') && !$this.is(event.target)) {
                    
                    return true;
                }

                openDropdown(event);
            }, function () {
                // clear timer for hover event
                window.clearTimeout(timeoutHover)
                timeout = window.setTimeout(function () {
                    $this.attr('aria-expanded', 'false');
                    $parent.removeClass('show');
                    $dropmenu.removeClass('show');
                    $this.trigger(hideEvent);
                }, settings.delay);
            });

            
            $this.hover(function (event) {
                
                if(!$parent.hasClass('show') && !$parent.is(event.target)) {
                    
                    return true;
                }

                openDropdown(event);
            });

            // handle submenus
            $parent.find('.dropdown-submenu').each(function (){
                var $this = $(this);
                var subTimeout;
                $this.hover(function () {
                    window.clearTimeout(subTimeout);
                    $this.children('.dropdown-menu').show();
                    // always close submenu siblings instantly
                    $this.siblings().children('.dropdown-menu').hide();
                }, function () {
                    var $submenu = $this.children('.dropdown-menu');
                    subTimeout = window.setTimeout(function () {
                        $submenu.hide();
                    }, settings.delay);
                });
            });

            function openDropdown(event) {
                if($this.parents(".navbar").find(".navbar-toggle").is(":visible")) {
                    
                    return;
                }

               
                window.clearTimeout(timeout);
               
                window.clearTimeout(timeoutHover);
                
                
                timeoutHover = window.setTimeout(function () {
                    $allDropdowns.find(':focus').blur();

                    if(settings.instantlyCloseOthers === true)
                        $allDropdowns.removeClass('show');
                    
                    
                    window.clearTimeout(timeoutHover);
                    $this.attr('aria-expanded', 'true');
                    $parent.addClass('show');
                    $dropmenu.addClass('show');
                    $this.trigger(showEvent);
                }, settings.hoverDelay);
            }
        });
    };

    $(document).ready(function () {
        
        $('[data-hover="dropdown"]').dropdownHover();
    });
})(jQuery, window);
  
  
  </script>
  
  <script>
	
	//Menu On Hover
		
	$('body').on('mouseenter mouseleave','.nav-item',function(e){
			if ($(window).width() > 750) {
				var _d=$(e.target).closest('.nav-item');_d.addClass('show');
				setTimeout(function(){
				_d[_d.is(':hover')?'addClass':'removeClass']('show');
				},1);
			}
	});	
</script>

		  
<script>
$(" #dropdownSearchButton .dropdown-menu").click(function(e){
   e.stopPropagation();
})

</script>

	<script>
	$(function(){
  var $ul   =   $('.sidebar-navigation > ul');
  
  $ul.find('li .fa-angle-down').click(function(e){
    var $li = $(this).parent();
    
    if($li.find('ul').length > 0){
      e.preventDefault();
      
      if($li.hasClass('selected')){
        $li.removeClass('selected').find('li').removeClass('selected');
        $li.find('ul').slideUp(400);
        $li.find('a em').removeClass('mdi-flip-v');
      }else{
        
        if($li.parents('li.selected').length == 0){
          $ul.find('li').removeClass('selected');
          $ul.find('ul').slideUp(400);
          $ul.find('li a em').removeClass('mdi-flip-v');
        }else{
          $li.parent().find('li').removeClass('selected');
          $li.parent().find('> li ul').slideUp(400);
          $li.parent().find('> li a em').removeClass('mdi-flip-v');
        }
        
        $li.addClass('selected');
        $li.find('>ul').slideDown(400);
        $li.find('>a>em').addClass('mdi-flip-v');
      }
    }
  });
  
  
  $('.sidebar-navigation > ul ul').each(function(i){
    if($(this).find('>li>ul').length > 0){
      var paddingLeft = $(this).parent().parent().find('>li>a').css('padding-left');
      var pIntPLeft   = parseInt(paddingLeft);
      var result      = pIntPLeft + 20;
      
      $(this).find('>li>a').css('padding-left',result);
    }else{
      var paddingLeft = $(this).parent().parent().find('>li>a').css('padding-left');
      var pIntPLeft   = parseInt(paddingLeft);
      var result      = pIntPLeft + 20;
      
      $(this).find('>li>a').css('padding-left',result).parent().addClass('selected--last');
    }
  });
  
  var t = ' li > ul ';
  for(var i=1;i<=10;i++){
    $('.sidebar-navigation > ul > ' + t.repeat(i)).addClass('subMenuColor' + i);
  }
  
  var activeLi = $('li.selected');
  if(activeLi.length){
    opener(activeLi);
  }
  
  function opener(li){
    var ul = li.closest('ul');
    if(ul.length){
      
        li.addClass('selected');
        ul.addClass('open');
        li.find('>a>em').addClass('mdi-flip-v');
      
      if(ul.closest('li').length){
        opener(ul.closest('li'));
      }else{
        return false;
      }
      
    }
  }
  
});
</script>

<!--<script>
    $(window).scroll(function(){
  if ($(window).scrollTop() >= 150) {
    $('#header').addClass('fixed');
   }
   else {
    $('#header').removeClass('fixed');
   }
});
</script> -->


 <script>
 const accordionTitles = document.querySelectorAll(".accordionTitle");

accordionTitles.forEach((accordionTitle) => {
	accordionTitle.addEventListener("click", () => {
		if (accordionTitle.classList.contains("is-open")) {
			accordionTitle.classList.remove("is-open");
		} else {
			const accordionTitlesWithIsOpen = document.querySelectorAll(".is-open");
			accordionTitlesWithIsOpen.forEach((accordionTitleWithIsOpen) => {
				accordionTitleWithIsOpen.classList.remove("is-open");
			});
			accordionTitle.classList.add("is-open");
		}
	});
});

</script>  

<script>
    $(document).ready(function() {
// Swiper: Slider
    new Swiper('.clients-slider', {
         speed: 600,
            centeredSlides: !0,
            loop: !0,
            autoplay: { delay: 5e3, disableOnInteraction: !1 },
            slidesPerView: "auto",
            pagination: { el: ".swiper-pagination", type: "bullets", clickable: !0 },
            breakpoints: { 320: { slidesPerView: 3, spaceBetween: 20 }, 800: { slidesPerView: 4, spaceBetween: 20 }, 1200: { slidesPerView: 5, spaceBetween: 20 } },
        
    });
});

</script>

<script>
    $(document).ready(function() {
// Swiper: Slider
    new Swiper('.clients-slider-2', {
         speed: 600,
            centeredSlides: !0,
            loop: !0,
             navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
            },
            autoplay: { delay: 5e3, disableOnInteraction: !1 },
            slidesPerView: "auto",
            pagination: { el: ".swiper-pagination", type: "bullets", clickable: !0 },
            breakpoints: { 320: { slidesPerView: 3, spaceBetween: 20 }, 800: { slidesPerView: 4, spaceBetween: 20 }, 1200: { slidesPerView: 5, spaceBetween: 20 } },
        
    });
});

</script>


<script>
    $('.js-anchor-link').click(function(e){
  e.preventDefault();
  var target = $($(this).attr('href'));
  if(target.length){
    var scrollTo = target.offset().top;
    $('body, html').animate({scrollTop: scrollTo+'px'}, 2000);
  }
});
</script>
 <script>
 const accordionTitles2 = document.querySelectorAll(".accordionTitle2");

accordionTitles2.forEach((accordionTitle2) => {
	accordionTitle2.addEventListener("click", () => {
		if (accordionTitle2.classList.contains("is-open")) {
			accordionTitle2.classList.remove("is-open");
		} else {
			const accordionTitles2WithIsOpen = document.querySelectorAll(".is-open");
			accordionTitles2WithIsOpen.forEach((accordionTitle2WithIsOpen) => {
				accordionTitle2WithIsOpen.classList.remove("is-open");
			});
			accordionTitle2.classList.add("is-open");
		}
	});
});

</script>  

</body>
</html>