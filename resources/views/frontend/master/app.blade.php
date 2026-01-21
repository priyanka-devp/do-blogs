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
        <?php $headGoogleMetaVerification =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1001, 'intType' =>1])->first(); $headGoogleAnalytics =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1001, 'intType' =>2])->first(); ?>
        <?php $headFacebookPixel =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1001, 'intType' =>3])->first();  $headJSONSchemaCode =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1001, 'intType' =>4])->first(); ?>	
		<?php if(strlen($headGoogleMetaVerification->strFieldValue)>0): echo $headGoogleMetaVerification->strFieldValue; endif; ?>
		<?php if(strlen($headGoogleAnalytics->strFieldValue)>0): echo $headGoogleAnalytics->strFieldValue; endif; ?>
		<?php if(strlen($headFacebookPixel->strFieldValue)>0): echo $headFacebookPixel->strFieldValue; endif; ?>
		
		<meta charset="utf-8">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta content="width=device-width, initial-scale=1.0" name="viewport">
		<title></title>
		<meta content="" name="description">
		<meta content="" name="keywords">
		<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700;800;900&display=swap" rel="stylesheet">
		<!-- CSS Files -->	
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/bootstrap.min.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/font-awesome.min.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/style.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/responsive.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/owl.carousel.min.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/owl.theme.default.min.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/animate.min.css" rel="stylesheet">
		<link href="<?php echo URL::to('/'); ?>/public/assets/frontend/css/swiper.min.css" rel="stylesheet">
		<!-- <link href="assets/css/slick.css" rel="stylesheet">
			<link href="assets/css//slick-theme.css" rel="stylesheet">-->
			
		<?php if(strlen($headJSONSchemaCode->strFieldValue)>0): ?>
		    <?php echo $headJSONSchemaCode->strFieldValue ; ?>
		<?php endif; ?>
		<style>
		    .fixed-header{
		        position: fixed !important;
		    }
		    
		    .tptoggle-icon{
		        position: fixed !important;
		    }
		</style>
		
		
	</head>
	<body>
		<main>
			<!-- ======= header  ======= -->
		     <div class=" mob-menu">
				<div class="toggle-btn">
					<button class="burgermenu" type="button" id="navToggle">
					<span></span> 
					</button>
				</div>
			</div>
			<div class="menu-wrapper">
				<div class="menu-section">
					<nav class="navbar navbar-expand-lg  shadow navbar-dark navbar-offcanvas">
						<div class="navbar-collapse offcanvas-collapse">
							<ul class="navbar-nav mr-auto">
								<li class="nav-item">
									<a class="nav-link " href="<?php echo URL::to('/'); ?>"><span>Home </span></a>
								</li>
							
								
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/about-company"><span>About Company</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/our-team"><span>Our Team</span></a>
								</li>
								
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/employee-support"><span>Our People</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/capabilities"><span>Capabilities</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/csr"><span>CSR</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/sustainability"><span>Sustainability</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/career"><span>Career</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/contact-us"><span>Contact us</span></a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo URL::to('/'); ?>/current-opening"><span>Current opening</span></a>
								</li>
							</ul>
						</div>
					</nav>
				</div>
			</div>
			
			<header id="header">
			   
			
				<div class="navigation-wrap  start-header start-style">
					<div class="custom-container">
						<div class="row">
							<div class="col-11">
								<nav class="navbar navbar-expand-md navbar-light">
									<div class="logo">
										<a class="navbar-brand" href="<?php echo URL::to('/'); ?>" ><img src="<?php echo URL::to('/'); ?>/public/assets/frontend/images/matrix-logo.png" alt=""></a>
									</div>
									<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
									<span class="navbar-toggler-icon"></span>
									</button>
									<!--	<a class="csr-sutainbility" href="#">CSR & Sustainability</a>   -->           
									<!--<div class="collapse navbar-collapse" id="navbarSupportedContent">
										<ul class="navbar-nav ml-auto py-4 py-md-0">
											<li class="nav-item pl-4 pl-md-0 ml-0 ">
												<a class="nav-link" href="#">Home  </a>
											</li>
										
											<li class="nav-item pl-4 pl-md-0 ml-0 ">
												<a class="nav-link" href="#">About Us </a>
											</li>
										
											
											
											<li class="nav-item pl-4 pl-md-0 ml-0 ">
												<a class="nav-link" href="#">CSR & Sustainability</a>
											</li>
											
											<li class="nav-item pl-4 pl-md-0 ml-0 ">
												<a class="nav-link" href="#">Career</a>
											</li>
											<li class="nav-item pl-4 pl-md-0 ml-0">
												<a class="nav-link other-service-link" href="#"> Contact us </a>
											</li>
										</ul>
										</div>-->
								</nav>
							</div>
						</div>
					</div>
				</div>
				<!-- ==== Nav bar ====-->
			</header>
			
			<!-- ======= header ======= -->  
				@yield('content')
			<!-- =======footer section ======= -->  
	
            <?php $footerContactInformation =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1005, 'intType' =>1])->first(); ?>	
            <?php $footerAbout =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1005, 'intType' =>2])->first(); ?>		
			<div class="footer-section">
				<div class="custom-container">
					<div class="row">
						<div class="col-lg-4 col-md-4 col-xs-12">
							<div class="footer-logo">
								<?php if(strlen($footerAbout->strFieldValue2)>0): ?>
								    <img src="<?php echo URL::to('/').$footerAbout->strFieldValue2; ?>" alt="">
								<?php endif; ?>
							</div>
							<div class="footer-about-text">
								<?php if(strlen($footerAbout->strFieldValue)>0): ?>
								    <?php echo $footerAbout->strFieldValue ; ?>
								<?php endif; ?>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-xs-12">
							<div class="footer-links">
								<h2 class="footer-heading">Helpful Links</h2>
								<ul>
									<li><a href="<?php echo URL::to('/'); ?>">Home</a></li>
									<li><a href="<?php echo URL::to('/'); ?>/about-company">About Us</a></li>
									<li><a href="<?php echo URL::to('/'); ?>/csr">CSR</a></li>
									<li><a href="<?php echo URL::to('/'); ?>/sustainability">Sustainability</a></li>
									<li><a href="<?php echo URL::to('/'); ?>/capabilities">Capabilities</a></li>
									<li><a href="<?php echo URL::to('/'); ?>/career">Careers </a></li>
									<li><a href="#">Contact Us </a></li>
								</ul>
							</div>
						</div>
						<div class="col-lg-4 col-md-4 col-xs-12">
							<div class="footer-address-block">
								<h2 class="footer-heading">Get in Touch</h2>
							</div>
							<div class="footer-about-text">
								<?php if(strlen($footerContactInformation->strFieldValue)>0): ?>
								    <?php echo $footerContactInformation->strFieldValue ; ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
		<!--  JS Files -->
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/jquery.min.js"></script>
		<!--<script src="js/popper.min.js"></script>-->
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/bootstrap.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/bootstrap.bundle.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/owl.carousel.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/swiper.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/TweenMax.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/home-slider.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/timeline.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/frontend/js/jquery.validate.min.js"></script>
    
    <script>
		    $(window).scroll(function(){
              if ($(window).scrollTop() >= 150) {
                $('#header').addClass('fixed-header');
               }
               else {
                $('#header').removeClass('fixed-header');
               }
            });
		</script>
		
		<script>
		    $(window).scroll(function(){
              if ($(window).scrollTop() >= 150) {
                $('.burgermenu').addClass('tptoggle-icon');
               }
               else {
                $('.burgermenu').removeClass('tptoggle-icon');
               }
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
			$('.slider').on('initialized.owl.carousel changed.owl.carousel', function(e) {
			    if (!e.namespace)  {
			      return;
			    }
			    var carousel = e.relatedTarget;
			    $('.slider-counter').text(carousel.relative(carousel.current()) + 1 + '/' + carousel.items().length);
			  }).owlCarousel({
			    items: 3,
			    loop:true,
				autoplay: true,
			    margin:20,
			    nav:true,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/team-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/team-next-arrow.png'></span>"],
				responsiveClass:true,
			    responsive:{
			        0:{
			            items:1,
			            nav:true
			        },
			        600:{
			            items:1,
			            nav:true
			        },
			        1000:{
			            items:3,
			            nav:true,
			            
			        }
			    }
			
			  });
			
		</script>
		
		<script>
			$('.matrix-family-slider').on('initialized.owl.carousel changed.owl.carousel', function(e) {
			    if (!e.namespace)  {
			      return;
			    }
			    var carousel = e.relatedTarget;
			    $('.family-slider-counter').text(carousel.relative(carousel.current()) + 1 + '/' + carousel.items().length);
			  }).owlCarousel({
			    items: 2,
			    loop:true,
			    dots: false,
			    autoplay: true,
			    margin:20,
			    nav:true,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/team-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/team-next-arrow.png'></span>"],
				responsiveClass:true,
			    responsive:{
			        0:{
			            items:1,
			            nav:true
			        },
			        600:{
			            items:1,
			            nav:true
			        },
			        1000:{
			            items:2,
			            nav:true,
			            
			        }
			    }
			
			  });
			
		</script>
		
		<script>
			$('.slider-stories').on('initialized.owl.carousel changed.owl.carousel', function(e) {
			    if (!e.namespace)  {
			      return;
			    }
			    var carousel = e.relatedTarget;
			    $('.stories-counter').text(carousel.relative(carousel.current()) + 1 + '/' + carousel.items().length);
			  }).owlCarousel({
			    items: 1,
			    loop:true,
			    margin:0,
			    nav:true,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/stories-arrow-prev.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/stories-arrow-next.png'></span>"],
			  });
			
		</script>
		<script>
			var counted = 0;
			$(window).scroll(function() {
			
			  var oTop = $('#counter').offset().top - window.innerHeight;
			  if (counted == 0 && $(window).scrollTop() > oTop) {
				$('.count').each(function() {
				  var $this = $(this),
					countTo = $this.attr('data-count');
				  $({
					countNum: $this.text()
				  }).animate({
					  countNum: countTo
					},
			
					{
			
					  duration: 2000,
					  easing: 'swing',
					  step: function() {
						$this.text(Math.floor(this.countNum));
					  },
					  complete: function() {
						$this.text(this.countNum);
						//alert('finished');
					  }
			
					});
				});
				counted = 1;
			  }
			
			});
			
		</script>
		<!--<script>
			const video = document.getElementById("video");
			const circlePlayButton = document.getElementById("circle-play-b");
			
			function togglePlay() {
			if (video.paused || video.ended) {
				video.play();
			} else {
				video.pause();
			}
			}
			
			circlePlayButton.addEventListener("click", togglePlay);
			video.addEventListener("playing", function () {
			circlePlayButton.style.opacity = 0;
			});
			video.addEventListener("pause", function () {
			circlePlayButton.style.opacity = 1;
			});
			
			</script>  -->
		<script>
			$(document).ready(function () {
			  console.log("document is ready");
			  $('[data-toggle="offcanvas"], #navToggle').on('click', function () {
				  $('.offcanvas-collapse').toggleClass('open')
			  })
			});
			window.onload = function () {
			  console.log("window is loaded");
			};
			
		</script>
		<script>
			opened = false;
			window.onload = function() {
			var btn = document.getElementsByTagName('button')[0];
			btn.addEventListener('click', onBtnClick)
			}
			
			function onBtnClick(e) {
			this.classList.toggle('opened');
			}
		</script>
		
		<script>
			$(document).ready(function () {
			  $('#home-main-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				animateIn: 'fadeIn',
                animateOut: 'fadeOut',
                 mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 5000,
			    navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
				responsive: {
				  0: {
					items: 1,
					nav: false,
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
			  $('#sustainbility-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				// mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 3000,
				//navText : ["<span><img src='images/blog-arrow-prev.png'></span>","<span><img src='images/blog-arrow-next.png'></span>"],
				responsive: {
				  0: {
					items: 1,
					nav: false,
				  },
				  360: {
					items: 1,
					nav: false,
				  },
				  768: {
					items: 1,
					nav: false,
				  },
				  1000: {
					items: 1,
					nav: false,
					loop: true
				  }
				}
			  });
			  
			  });
			
		</script>
		
		<?php if(Request::path()=='career'): ?>
		
			<script>

		    $(document).ready(function(){

			// validate signup form on keyup and submit

			jQuery.validator.addMethod("lettersonly", function(value, element) {

			return this.optional(element) || /^[a-zA-Z\s]*$/i.test(value);

			}, "please Enter only Letters.");

			

			jQuery.validator.addMethod("numbersonly", function(value, element) {

			return this.optional(element) || /^[0-9]*$/i.test(value);

			}, "please Enter only numbers.");


			jQuery.validator.addMethod("noSpace", function(value, element) { 
			return value == '' || value.trim().length != 0;  
			}, "No space please and don't leave it empty");


			jQuery.validator.addMethod("limitString", function(value, element) { 
				if (value.length > 20) {
					element.value = element.value.substring(0, 20);
					// alert("you have reached a limit of 20 characters.");
				}
				// return value.length <= 20; 
			}, );

			var validtor = $("#frm-job-application").validate({

				rules: {

					fldFirstName: {

						required: true,

					//	minlength: 2,

					//	maxlength: 20,

						lettersonly:true,

						noSpace: true,

						limitString:20

					},

					fldLastName: {

						required: true,

						minlength: 2,

						lettersonly:true,

						noSpace: true

					},

					fldEmail: {

						required: true,

						email: true,

						noSpace: true

					},

					fldPhone: {

						required: true,

						minlength: 10,

						maxlength: 10,

						numbersonly:true,

						noSpace: true

					},

					fldAddress1: {

						required: true,

						noSpace: true

					},

					fldCity: {

						required: true,

						noSpace: true

					},

					fldZip: {

						required: true,

						noSpace: true

					},

					fldResume: {

					required: true,

					noSpace: true

					}

				},

				messages: {

					fldFirstName: {

						required: "Please enter your name",

						//minlength: "Please enter minimum 2 characters",

						//maxlength:"you have reached a limit of 20 characters",

						lettersonly: "Please use only letters",

						limitString: "you have reached a limit of 20 characters"


					},

					fldLastName: {

						required: "Please enter your name",

						minlength: "Please enter minimum 2 characters",

						lettersonly: "Please use only letters"

					},

					fldEmail: {

						required: "Please enter your email",

						email: "Please enter a valid email address"

					},

					fldPhone: {

						required: "Please enter your contact number",

						minlength:"Please enter 10 digit number",

						maxlength:"Please enter 10 digit number",

						numbersonly: "Please use only numbers"

					},

					fldAddress1: {

						required: "Please enter your street Address",

					},

					fldCity: {

						required:  "Fill your city"

					},

					fldZip: {

						required:  "Fill your zip code"

					},

					fldResume: {

						required:  "Upload your resume"

					}

				}

			});

			$('[name="fldFirstName"]').on('input', function () {
				validtor.element('[name="fldFirstName"]');
			});


		});

		</script>			
           <!-- <script>
			jQuery.validator.addMethod("integer", function(value, element) {

			return this.optional(element) || /^(?=.+)(?:[1-9]\d*)?(?:\.\d+)?$/.test(value);

			}, "please Enter only integers and float values.");
			$("#frm-job-application").validate({
			rules: {
				fldFirstName: {
					integer: true
				}
			}
			});
		   </script> -->
			
		<script>
				$(document).on('change', '#fldResume', function(){
					var fileID =  $(this).attr('id');
					var txtBxID =  $(this).attr('txtBxID');
					var ldngID =  $(this).attr('ldngID');
			
					var name = document.getElementById(fileID).files[0].name;
					var form_data = new FormData();
					var ext = name.split('.').pop().toLowerCase();
					if(jQuery.inArray(ext, ['doc','docx','pdf','jpeg']) == -1){
						alert("Invalid Image File");
					}
					var oFReader = new FileReader();
					oFReader.readAsDataURL(document.getElementById(fileID).files[0]);
					var f = document.getElementById(fileID).files[0];
					var fsize = f.size||f.fileSize;
					if(fsize > 5000000){
						alert("Image File Size is very big");
					} else {
						form_data.append("file", document.getElementById(fileID).files[0]);
						$.ajax({
							url:"<?php echo URL::to('/'); ?>/upload-resume",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							method:"POST",
							data: form_data,
							contentType: false,
							cache: false,
							processData: false,
							beforeSend:function(){
								$('#'+ldngID).html("<label class='text-success'>Resume Uploading...</label>");
							},    
							success:function(data)
							{
								$('#'+txtBxID).val('/public/resume/'+data);
								$('#'+ldngID).html("<label class='text-success'>"+data+" Uploaded.</label>");
								$('#'+fileID).val("");
							}							
						});					
					}
				});	
		</script>
		<?php endif; ?>

		
		<?php if(Request::path()=='contact-us'): ?>
		
		<script>
			$(document).ready(function(){
				// validate signup form on keyup and submit
				jQuery.validator.addMethod("lettersonly", function(value, element) {
				return this.optional(element) || /^[a-zA-Z\s]*$/i.test(value);
				}, "please Enter only Letters.");
				
				jQuery.validator.addMethod("numbersonly", function(value, element) {
				return this.optional(element) || /^[0-9]*$/i.test(value);
				}, "please Enter only numbers.");
					
				$("#frmContactform").validate({
					rules: {
						fldFirstName: {
							required: true,
							minlength: 2,
							lettersonly:true
						},
						fldLastName: {
							required: true,
							minlength: 2,
							lettersonly:true
						},
						fldEmail: {
							required: true,
							email: true
						},
						fldPhone: {
							required: true,
							minlength: 10,
							maxlength: 10,
							numbersonly:true
						}
					},
					messages: {
						fldFirstName: {
							required: "Please enter your name",
							minlength: "Please enter minimum 2 characters",
							lettersonly: "Please use only letters"
						},
						fldLastName: {
							required: "Please enter your name",
							minlength: "Please enter minimum 2 characters",
							lettersonly: "Please use only letters"
						},
						fldEmail: {
							required: "Please enter your email",
							email: "Please enter a valid email address"
						},
						fldPhone: {
						    required: "Please enter your contact number",
							minlength:"Please enter 10 digit number",
							maxlength:"Please enter 10 digit number",
							numbersonly: "Please use only numbers"
						},
					}
				});
			  });
		</script>		
		<?php endif; ?>		
		<script>
			$(document).ready(function () {
			  $('#capability-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				// mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 3000,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-next-arrow.png'></span>"],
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
			  $('#garmenting-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				// mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 3000,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-next-arrow.png'></span>"],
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
			  $('#certification-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				// mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 3000,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-next-arrow.png'></span>"],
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
			  $('#manufacturing-excellence-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				// mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 3000,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-next-arrow.png'></span>"],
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
			  $('#awards-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				// mouseDrag:false,
				//slideSpeed: 1000,
				//paginationSpeed: 900,
				//thumbsPrerendered: true,
			    autoplayTimeout: 3000,
				navText : ["<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-prev-arrow.png'></span>","<span><img src='<?php echo URL::to('/'); ?>/public/assets/frontend/images/compatibility-next-arrow.png'></span>"],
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
			  $('#our-values-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				autoplayTimeout: 3000,
			    navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
			  $('#capabiliti-award-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				autoplayTimeout: 3000,
			    navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
					items: 4,
					nav: true,
					loop: true
				  }
				}
			  });
			  
			  });
			
		</script>
		
			<script>
			$(document).ready(function () {
			  $('#matrix-equilibrium-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				
			    autoplayTimeout: 3000,
			   navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
					items: 2,
					nav: true,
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
			  $('#emp-award-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				
			    autoplayTimeout: 3000,
			   navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
					items: 2,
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
			$(document).ready(function () {
			  $('#emp-event-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				
			    autoplayTimeout: 3000,
			   navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
					items: 2,
					nav: true,
				  },
				  1000: {
					items: 4,
					nav: true,
					loop: true
				  }
				}
			  });
			  
			  });
			
		</script>
		<script>
			$(document).ready(function () {
			  $('#event-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 1,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 0,
				
			    autoplayTimeout: 3000,
			   navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
					items: 2,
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
			$(document).ready(function () {
			  $('#brand-carsouel').owlCarousel({
				loop: true,
				thumbs: true,
				items: 6,
				responsiveClass: true, 
				autoplayHoverPause: false,
				autoplay: true,
				dots: false,
				margin: 15,
				
			    autoplayTimeout: 3000,
				navText : ["<span><i class='fa fa-angle-left' aria-hidden='true'></i></span>","<span><i class='fa fa-angle-right' aria-hidden='true'></i></span>"],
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
					items: 3,
					nav: true,
				  },
				  1000: {
					items: 6,
					nav: true,
					loop: true
				  }
				}
			  });
			  
			  });
			
		</script>
		{{-- <script>
		   $('#textareaID').bind('input', function() {
				if (this.value.length > 20) {
					$("#textareaID").val($("#textareaID").val().substring(0,20));
					alert("you have reached a limit of 20 characters");
				}
			});
		</script> --}}
		 <script>
			var minLength = 0;
			var maxLength = 20;
			$(document).ready(function(){
				$('#fldFirstName').on('keydown keyup change', function(){
					var char = $(this).val();
					var charLength = $(this).val().length;
					if(charLength < minLength){
						$('#warning-message').text('Length is short, minimum '+minLength+' required.');
					}else if(charLength > maxLength){
						$('#warning-message').text('you have reached a limit of 20 characters.');
						$(this).val(char.substring(0, maxLength));
					}else{
						$('#warning-message').text('');
					}
				});
			});
		</script>
		
		
		
		
        <?php $footerScriptTagField1 =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1002, 'intType' =>1])->first();  $footerScriptTagField2 =  DB::table('tblConfigSetting')->select('*')->where(['intConfigCategoryID' => 1002, 'intType' =>2])->first(); ?>	
		<?php if(strlen($footerScriptTagField1->strFieldValue)>0): echo $footerScriptTagField1->strFieldValue; endif; ?>
		<?php if(strlen($footerScriptTagField2->strFieldValue)>0): echo $footerScriptTagField2->strFieldValue; endif; ?>
	</body>
</html>