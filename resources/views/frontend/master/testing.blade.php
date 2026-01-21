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

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-678513956"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'AW-678513956');
    </script>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">


  <title></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

 <link rel="shortcut icon" href="{{ env('WEBSITE_URL') }}/public/assets/images/favicon.png">

  <!-- CSS Files -->	
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/font-awesome.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/style.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/all.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/responsive.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/owl.carousel.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/owl.theme.default.min.css" rel="stylesheet">
  <link href="{{ env('WEBSITE_URL') }}/public/assets/css/swiper-bundle.min.css" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&amp;display=swap" rel="stylesheet">  
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <style>
      #frmFooter label.error, #contactForm label.error {
        color: #fff;
    }
  </style>
  </head>
<header id="header">

	
	<div class="mobile-menu">
		<div class="mobile-logo">
			<a class="navbar-brand" href="{{ env('WEBSITE_URL') }}" ><img src="{{ env('WEBSITE_URL') }}/public/assets/images/do-logo.png" alt=""></a>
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
					<li><a href="{{ env('WEBSITE_URL') }}/about-us.php">About  </a></li>

					<li><a href="{{ env('WEBSITE_URL') }}/services.php">Services </a> <em class="fa fa-angle-down" aria-hidden="true"></em>
					
					<ul>
                   	<li ><a href="{{ env('WEBSITE_URL') }}/seo.php" style="padding-left: 20px;">SEO Services</a></li>
                    <li ><a href="{{ env('WEBSITE_URL') }}/ppc.php" style="padding-left: 20px;">Paid Marketing (SEM/PPC)</a></li>
                    </ul>

					</li>
                 	<li><a href="https://www.digitalobsession.in/blog/">Blogs </a></li>
                 	<li><a href="{{ env('WEBSITE_URL') }}/get-in-touch.php"> Contact  </a></li>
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
							<a class="navbar-brand" href="{{ env('WEBSITE_URL') }}" ><img src="{{ env('WEBSITE_URL') }}/public/assets/images/do-logo.png" alt=""></a>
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
												<a class="nav-link "  href="{{ env('WEBSITE_URL') }}/about-us.php" > About    </a></li>

											<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
												<!--<a class="nav-link"  href="#"> Services </a>-->
											   <a class="nav-link dropdown-toggle"  href="{{ env('WEBSITE_URL') }}/services.php" role="button" aria-haspopup="true" aria-expanded="false"> Services <em class="fa fa-angle-down" aria-hidden="true"></em></a>
												<div class="dropdown-menu">
													<a class="dropdown-item" href="{{ env('WEBSITE_URL') }}/seo.php">SEO Services</a>
													<a class="dropdown-item" href="{{ env('WEBSITE_URL') }}/ppc.php">Paid Marketing (SEM/PPC)</a>
													
												</div>
											</li>

											
											<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
												<a class="nav-link" href="https://www.digitalobsession.in/blog/">Blogs  </a>
											</li>
											
										
											
											<li class="nav-item pl-4 pl-md-0 ml-0 ml-md-4">
												<a class="nav-link nav-contact-btn"  href="{{ env('WEBSITE_URL') }}/get-in-touch.php" >Contact </a>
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
				<div class="footer-left">
					<hr class="footer-divider">
					<div class="footer-logo">
						<img src="{{ env('WEBSITE_URL') }}/public/assets/images/footer-logo.jpg">
					</div>
					<p class="footer-address"> <i class="fa fa-location-arrow"></i> Digital Obsession Communication Pvt Ltd <br>
						B-8, Hartron Complex, Electronic City, Udyog Vihar, <br>
						Sector 18, Gurugram, Haryana, India - 122015
					</p>
					<p class="footer-phone"> <i class="fa fa-phone"></i> +91-9999661915</p>
					<p class="footer-phone"><i class="fa fa-map-marker map-icon"></i> <a class="fmap-link" href="https://goo.gl/maps/jtc2yYymVE6oDe4y8" rel="nofollow" target="_blank"> DIRECTIONS</a></p>
					<div class="footer-social">
						<a href="https://www.facebook.com/digiobsession/" target="blank"><i class="fa fa-facebook"></i></a>
						<a href="https://www.instagram.com/docommunication.in/" target="blank"><i class="fa fa-instagram"></i></a>
						<a href="https://www.linkedin.com/company/digital-obsession-communication-pvt-ltd/mycompany/" target="blank"><i class="fa fa-linkedin"></i></a>
					</div>
					<p class="footer-links"> <a href="{{ env('WEBSITE_URL') }}/about-us.php">About</a>   <a href="{{ env('WEBSITE_URL') }}/services.php">Services </a>    <a href="https://www.digitalobsession.in/blog/">Blogs   </a>  <a href="{{ env('WEBSITE_URL') }}/get-in-touch.php">Contact </a></p>
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-xs-12">
			    <?php if(curPageName()!="thankyou"): ?>
				<div id="foot-form" class="footer-form">
					<div class="contact-form-section">
						<h2>Send Me My Free Website Audit</h2>
						<form action="#" method="post" class="sign-up-form" id="frmFooter">
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="text" name="frmName" class="form-control form-field" placeholder="Name">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="text" name="frmPhone" class="form-control form-field" placeholder="Email">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="email" name="frmEmail" class="form-control form-field" placeholder="Mobile Number">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<input type="text" name="frmWebsite" class="form-control form-field" placeholder="Website url">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<textarea name="frmMessage" id="msg" class="form-control" placeholder="Message" cols="30" rows="2" style="margin-top: 15px;"></textarea>
								<?php $token = md5(date("Ymd")); $_SESSION['token'] = $token; ?>
								<input type="hidden" class="form-control" id="frmToken" name="frmToken" value="<?php echo $token; ?>">
							</div>
							<div class="col-lg-12 col-md-12 col-xs-12">
								<div class="g-recaptcha" data-sitekey="6LfV7TghAAAAAGBhksy54bhyvG167SQBuvL4MGkg" style="margin-top: 15px;"></div>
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
	</div>
</div>
<div class="footer-bottom">
	<div class="custom-container">
		<div class="row">
			<div class="col-lg-6 col-md-6 col-xs-12">
				<p class="footer-copy-right">Copyright © 2023 Digital Obsession, All rights reserved</p>
			</div>
			<div class="col-lg-6 col-md-6 col-xs-12">
				<p class="footer-bottom-links"> <a href="#">Privacy Policy</a>  | <a href="#">Terms of Use</a></p>
			</div>
		</div>
	</div>
</div>