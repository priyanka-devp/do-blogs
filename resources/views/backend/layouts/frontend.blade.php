<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" <?php echo Request::segment(2); ?>>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
		<!-- CSRF Token -->
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<title>{{ config('app.name', 'Laravel') }}</title>
		<meta name="description" content="{{ config('app.name', 'Laravel') }}">
		<meta name="author" content="Do Communication">
		<meta name="robots" content="noindex, nofollow">
		<!-- Open Graph Meta -->
		<meta property="og:title" content="{{ config('app.name', 'Laravel') }}">
		<meta property="og:site_name" content="Kaiindia">
		<meta property="og:description" content="{{ config('app.name', 'Laravel') }}">
		<meta property="og:type" content="website">
		<meta property="og:url" content="<?php echo URL::current(); ?>">
		<meta property="og:image" content="">
		<!-- Icons -->
		<!-- The following icons can be replaced with your own, they are used by desktop and mobile browsers -->
		<link rel="shortcut icon" href="<?php echo URL::to('/'); ?>/public/assets/media/favicons/favicon.png">
		<link rel="icon" type="image/png" sizes="192x192" href="<?php echo URL::to('/'); ?>/public/assets/media/favicons/favicon-192x192.png">
		<link rel="apple-touch-icon" sizes="180x180" href="<?php echo URL::to('/'); ?>/public/assets/media/favicons/apple-touch-icon-180x180.png">
		<!-- END Icons -->
		<!-- Stylesheets -->
		<!-- Fonts and OneUI framework -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
		<link rel="stylesheet" id="css-main" href="<?php echo URL::to('/'); ?>/public/assets/css/oneui.min.css">
		<link rel="stylesheet" href="<?php echo URL::to('/'); ?>/public/assets/js/plugins/select2/css/select2.min.css">
		<link rel="stylesheet" href="<?php echo URL::to('/'); ?>/public/assets/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css">
		<link rel="stylesheet" href="<?php echo URL::to('/'); ?>/public/assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
		<?php if (Request::path() == 'backend/category-list' || Request::path() == 'backend/brand-list' || Request::path() == 'backend/product-list' || Request::path() == 'backend/blog-category-list' || Request::path() == 'backend/blog-list'  || Request::segment(2) == 'edit-coupon'): ?>			
		<!-- Stylesheets -->
		<!-- Page JS Plugins CSS -->
		<link rel="stylesheet" href="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/dataTables.bootstrap4.css">
		<link rel="stylesheet" href="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css">
		<?php endif; ?>
		<!-- Fonts -->
		<link rel="dns-prefetch" href="//fonts.gstatic.com">
		<link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
	</head>
	<body>
		<div id="page-container" class="sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed main-content-narrow">
			<!-- Sidebar -->
			<!--
				Sidebar Mini Mode - Display Helper classes
				
				Adding 'smini-hide' class to an element will make it invisible (opacity: 0) when the sidebar is in mini mode
				Adding 'smini-show' class to an element will make it visible (opacity: 1) when the sidebar is in mini mode
				    If you would like to disable the transition animation, make sure to also add the 'no-transition' class to your element
				
				Adding 'smini-hidden' to an element will hide it when the sidebar is in mini mode
				Adding 'smini-visible' to an element will show it (display: inline-block) only when the sidebar is in mini mode
				Adding 'smini-visible-block' to an element will show it (display: block) only when the sidebar is in mini mode
				-->
			<nav id="sidebar" aria-label="Main Navigation">
				<!-- Side Header -->
				<div class="content-header bg-white-5">
					<!-- Logo -->
					<a class="font-w600 text-dual" href="<?php echo URL::to('/'); ?>/admin/dashboard">
						<span class="smini-visible">
						<i class="fa fa-circle-notch text-primary"></i>
						</span>
						<span class="smini-hide font-size-h5 tracking-wider">
							<h2 style="font-size: 2rem; color: #fff; margin: 0px auto; display: block; ">{{ config('app.name', 'Laravel') }}</h2>
						</span>
					</a>
					<!-- END Logo -->
					<!-- Extra -->
					<div>
						<!-- Options -->
						<div class="dropdown d-inline-block ml-2">
							<a class="btn btn-sm btn-dual" id="sidebar-themes-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="#">
							<img src="<?php echo URL::to('/'); ?>/public/assets/media/color-change-icon.png" />
							</a>
							<div class="dropdown-menu dropdown-menu-right font-size-sm smini-hide border-0" aria-labelledby="sidebar-themes-dropdown">
								<!-- Color Themes -->
								<!-- Layout API, functionality initialized in Template._uiHandleTheme() -->
								<a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="default" href="#">
								<span>Default</span>
								<i class="fa fa-circle text-default"></i>
								</a>
								<a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="<?php echo URL::to('/'); ?>/public/assets/css/themes/amethyst.min.css" href="#">
								<span>Amethyst</span>
								<i class="fa fa-circle text-amethyst"></i>
								</a>
								<a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="<?php echo URL::to('/'); ?>/public/assets/css/themes/city.min.css" href="#">
								<span>City</span>
								<i class="fa fa-circle text-city"></i>
								</a>
								<a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="<?php echo URL::to('/'); ?>/public/assets/css/themes/flat.min.css" href="#">
								<span>Flat</span>
								<i class="fa fa-circle text-flat"></i>
								</a>
								<a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="<?php echo URL::to('/'); ?>/public/assets/css/themes/modern.min.css" href="#">
								<span>Modern</span>
								<i class="fa fa-circle text-modern"></i>
								</a>
								<a class="dropdown-item d-flex align-items-center justify-content-between font-w500" data-toggle="theme" data-theme="<?php echo URL::to('/'); ?>/public/assets/css/themes/smooth.min.css" href="#">
								<span>Smooth</span>
								<i class="fa fa-circle text-smooth"></i>
								</a>
								<!-- END Color Themes -->
								<div class="dropdown-divider"></div>
								<!-- Sidebar Styles -->
								<!-- Layout API, functionality initialized in Template._uiApiLayout() -->
								<a class="dropdown-item font-w500" data-toggle="layout" data-action="sidebar_style_light" href="#">
								<span>Sidebar Light</span>
								</a>
								<a class="dropdown-item font-w500" data-toggle="layout" data-action="sidebar_style_dark" href="#">
								<span>Sidebar Dark</span>
								</a>
								<!-- Sidebar Styles -->
								<div class="dropdown-divider"></div>
								<!-- Header Styles -->
								<!-- Layout API, functionality initialized in Template._uiApiLayout() -->
								<a class="dropdown-item font-w500" data-toggle="layout" data-action="header_style_light" href="#">
								<span>Header Light</span>
								</a>
								<a class="dropdown-item font-w500" data-toggle="layout" data-action="header_style_dark" href="#">
								<span>Header Dark</span>
								</a>
								<!-- Header Styles -->
							</div>
						</div>
						<!-- END Options -->
						<!-- Close Sidebar, Visible only on mobile screens -->
						<!-- Layout API, functionality initialized in Template._uiApiLayout() -->
						<a class="d-lg-none btn btn-sm btn-dual ml-1" data-toggle="layout" data-action="sidebar_close" href="javascript:void(0)">
						<i class="fa fa-fw fa-times"></i>
						</a>
						<!-- END Close Sidebar -->
					</div>
					<!-- END Extra -->
				</div>
				<!-- END Side Header -->
				<!-- Sidebar Scrolling -->
				<div class="js-sidebar-scroll">
					<!-- Side Navigation -->
					<div class="content-side">
						<ul class="nav-main">
							<li class="nav-main-item">
								<a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#">
    								<i class="nav-main-link-icon si si-pencil"></i>
    								<span class="nav-main-link-name">Blogs</span>
								</a>
								<ul class="nav-main-submenu">
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('new-blog-form') }}">
										<span class="nav-main-link-name">Add Blog</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('blog-list') }}">
										<span class="nav-main-link-name">All Blogs</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('new-blog-category-form') }}">
										<span class="nav-main-link-name">Add New Category</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('blog-category-list') }}">
										<span class="nav-main-link-name">All Category</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('add-new-author') }}">
										<span class="nav-main-link-name">Add New Author</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('get-author-list') }}">
										<span class="nav-main-link-name">Author List</span>
										</a>
									</li>
								</ul>
							</li>
						</ul>
							<li class="nav-main-item">
								<a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#">
								<img src="<?php echo URL::to('/'); ?>/public/assets/media/setting-icon.png" />
								<span class="nav-main-link-name">Setting</span>
								</a>
								<ul class="nav-main-submenu">
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('head-tags') }}">
										<span class="nav-main-link-name">Manage Header Tags</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('footer-tags') }}">
										<span class="nav-main-link-name">Manage Footer Tags</span>
										</a>
									</li>
									<li class="nav-main-item">
										<a class="nav-main-link" href="{{ url('modify-footer-info') }}">
										<span class="nav-main-link-name">Manage Footer Information</span>
										</a>
									</li>
								</ul>
							</li>
						</ul>
					</div>
					<!-- END Side Navigation -->
				</div>
				<!-- END Sidebar Scrolling -->
			</nav>
			<!-- END Sidebar -->
			<!-- Header -->
			<header id="page-header">
				<!-- Header Content -->
				<div class="content-header">
					<!-- Left Section -->
					<div class="d-flex align-items-center">
						<!-- Toggle Sidebar -->
						<!-- Layout API, functionality initialized in Template._uiApiLayout()-->
						<button type="button" class="btn btn-sm btn-dual mr-2 d-lg-none" data-toggle="layout" data-action="sidebar_toggle">
						<i class="fa fa-fw fa-bars"></i>
						</button>
						<!-- END Toggle Sidebar -->
						<!-- Toggle Mini Sidebar -->
						<!-- Layout API, functionality initialized in Template._uiApiLayout()-->
						<button type="button" class="btn btn-sm btn-dual mr-2 d-none d-lg-inline-block" data-toggle="layout" data-action="sidebar_mini_toggle">
						<i class="fa fa-fw fa-ellipsis-v"></i>
						</button>
						<!-- END Toggle Mini Sidebar -->
					</div>
					<!-- END Left Section -->
					<!-- Right Section -->
					<div class="d-flex align-items-center">
						<!-- User Dropdown -->
						<div class="dropdown d-inline-block ml-2">
							<button type="button" class="btn btn-sm btn-dual d-flex align-items-center" id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<img class="rounded-circle" src="<?php echo URL::to('/'); ?>/public/assets/media/avatars/avatar10.jpg" alt="Header Avatar" style="width: 21px;">
							<span class="d-none d-sm-inline-block ml-2">Admin</span>
							<i class="fa fa-fw fa-angle-down d-none d-sm-inline-block ml-1 mt-1"></i>
							</button>
							<div class="dropdown-menu dropdown-menu-md dropdown-menu-right p-0 border-0" aria-labelledby="page-header-user-dropdown">
								<div class="p-3 text-center bg-primary-dark rounded-top">
									<img class="img-avatar img-avatar48 img-avatar-thumb" src="<?php echo URL::to('/'); ?>/public/assets/media/avatars/avatar10.jpg" alt="">
									<p class="mt-2 mb-0 text-white font-w500">Admin</p>
								</div>
								<div class="p-2">
									<a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
									<span class="font-size-sm font-w500">Settings</span>
									</a>
									<div role="separator" class="dropdown-divider"></div>
									<a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ url('/admin') }}" >
									<span class="font-size-sm font-w500">{{ __('Logout') }}</span>
									</a>
								</div>
							</div>
						</div>
						<!-- END User Dropdown -->
					</div>
					<!-- END Right Section -->
				</div>
				<!-- END Header Content -->
			</header>
			<!-- END Header -->
			<!-- Main Container -->
			<main id="main-container">
				@yield('content')
			</main>
			<!-- END Main Container -->
			<!-- Footer -->
			<footer id="page-footer" class="bg-body-light">
				<div class="content py-3">
					<div class="row font-size-sm">
						<div class="col-sm-6 order-sm-2 py-1 text-center text-sm-right">
							Powered by <a class="font-w600" href="#" target="_blank">Keeninsites</a>
						</div>
						<div class="col-sm-6 order-sm-1 py-1 text-center text-sm-left">
							<a class="font-w600" href="#" target="_blank">{{ config('app.name', 'Laravel') }}</a> &copy; <span data-toggle="year-copy"></span>
						</div>
					</div>
				</div>
			</footer>
			<!-- END Footer -->
		</div>
		<!-- END Page Container -->
		<!--
			OneUI JS Core
			
			Vital libraries and plugins used in all pages. You can choose to not include this file if you would like
			to handle those dependencies through webpack. Please check out assets/_js/main/bootstrap.js for more info.
			
			If you like, you could also include them separately directly from the assets/js/core folder in the following
			order. That can come in handy if you would like to include a few of them (eg jQuery) from a CDN.
			
			assets/js/core/jquery.min.js
			assets/js/core/bootstrap.bundle.min.js
			assets/js/core/simplebar.min.js
			assets/js/core/jquery-scrollLock.min.js
			assets/js/core/jquery.appear.min.js
			assets/js/core/js.cookie.min.js
			-->
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/oneui.core.min.js"></script>
		<!--
			OneUI JS
			
			Custom functionality including Blocks/Layout API as well as other vital and optional helpers
			webpack is putting everything together at assets/_js/main/app.js
			-->
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/oneui.app.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/jquery.validate.min.js"></script>		
		<!-- Page JS Plugins -->
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/chart.js/Chart.bundle.min.js"></script>
		<!-- Page JS Code -->
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/pages/be_pages_dashboard.min.js"></script>		
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/ckeditor/ckeditor.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/select2/js/select2.full.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
		<!-- Page JS Helpers (jQuery Sparkline Plugins) -->
		<script>jQuery(function(){One.helpers(['sparkline', 'datepicker', 'colorpicker', 'ckeditor', 'select2']);});</script>	
		<?php if (Request::path() == 'admin/category-list' || Request::path() == 'admin/brand-list' || Request::path() == 'admin/product-list' || Request::path() == 'admin/blog-category-list' || Request::path() == 'admin/blog-list'  || Request::segment(2) == 'edit-coupon'): ?>	
		<!-- Page JS Plugins -->
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/jquery.dataTables.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/dataTables.bootstrap4.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/buttons/dataTables.buttons.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/buttons/buttons.print.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/buttons/buttons.html5.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/buttons/buttons.flash.min.js"></script>
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/plugins/datatables/buttons/buttons.colVis.min.js"></script>
		<!-- Page JS Code -->
		<script src="<?php echo URL::to('/'); ?>/public/assets/js/pages/be_tables_datatables.min.js"></script>
		<?php endif; ?>		
		<script>
			/*	var initTopPosition= $('.actionBar').offset().top;   
			       $(window).scroll(function(){
			           if($(window).scrollTop() > initTopPosition)
			               $('.actionBar').css({'position':'fixed','top':'0px'});
			           else
			               $('.actionBar').css({'position':'relative','top':initTopPosition+'px'});
			       });*/
			       
		</script>
		<?php /* ?>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"
			integrity="sha512-BNaRQnYJYiPSqHHDb58B0yaPfCu+Wgds8Gp/gU33kqBtgNS4tSPHuGibyoeqMV/TJlSKda6FXzoEyYGjTe+vXA=="
			crossorigin="anonymous" referrerpolicy="no-referrer"></script>
		<link href="https://netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
		<script src="https://netdna.bootstrapcdn.com/bootstrap/3.1.0/js/bootstrap.min.js"></script>
		<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.8.0/html2pdf.bundle.min.js" ></script>
		<?php */ ?>
		<?php if(Request::segment(2) == 'reports'): ?>
		<script>
			$(document).ready(function(){	
			        $("#dtFromSpecialPrice").on('changeDate', function(ev){	
			            var frmDate = this.value;
			            var toDate = $("#dtToSpecialPrice").val();
			            if(toDate.length>0){
			                $('#frmReportDashboard').submit();
			            }
			        }); 
			        
			        $("#dtToSpecialPrice").on('changeDate', function(ev){
			            var frmDate = $("#dtFromSpecialPrice").val();
			            var toDate = this.value;	
			            if(frmDate.length>0){
			                $('#frmReportDashboard').submit();
			            }
			        }); 
			});
		</script>  
		<?php endif; ?> 
		<?php if(Request::path() == 'admin/new-coupon' || Request::segment(2) == 'edit-coupon'): ?>
		<script>
			$(document).ready(function(){
			    $(document).on('change','#strCouponOn',function(){
			        var intType = $(this).val();
			        if(intType=="product"){
			 			        $('.secCouponCategory').hide();
			 			        $('.secCouponProduct').show();
			                     $(".isCouponCategory").prop("checked", false);
			        } else if(intType=="category"){
			 			        $('.secCouponCategory').show();
			 			        $('.secCouponProduct').hide();
			                     $(".isCouponProduct").prop("checked", false);
			        } else if(intType=="cart"){
			 			        $('.secCouponCategory').hide();
			 			        $('.secCouponProduct').hide();
			                     $(".isCouponCategory").prop("checked", false);
			                     $(".isCouponProduct").prop("checked", false);
			        }
			        return false;
			    });
			});
		</script>  
		<?php endif; ?> 
		<?php if(Request::segment(2) == 'view-order'): ?>
		<script>
			$(document).ready(function(){		
			    $('#frmOrderStatus').on('change',function(){
			        var intOrderStatus = $(this).val(); 
			        if(intOrderStatus==4){
			            $('.fldShipped').show();
			            $(".fldShipped .frm-ddp-ctrl").prop('disabled', false);
			            $("#isDeliveryPartnerExist").val('1');
			        } else {
			            $('.fldShipped').hide();
			            $(".fldShipped .frm-ddp-ctrl").prop('disabled', true);
			            $("#isDeliveryPartnerExist").val('0');
			        }
			    });
			    
			    $(document).on('click','.btn-customer-edit',function(){
			        $('.customer-edit-sec').show();
			        return false;
			    });
			    
			    $(document).on('click','.btn-customer-close',function(){
			        $('.customer-edit-sec').hide();
			        return false;
			    });
			});
		</script>
		<?php endif; ?>
		<?php if(Request::path()=='new-blog-category-form' || Request::segment(1) == 'edit-blog-category-form'): ?>
		<script type="text/javascript">
			CKEDITOR.replace('txtShortDescription');
			CKEDITOR.add;   
		</script>
		<script>
			$(document).ready(function(){				
				<?php if(Request::path()=='/new-blog-category-form'): ?>
						$('#prevCatDsktp').hide();
				<?php endif; ?>	
				
				function readURL(input, id) {	
					console.log(input);
					var vid = id || '#prevCatDsktp';
					if (input.files && input.files[0]) {
						var reader = new FileReader();
						reader.onload = function (e) {
							$(vid).attr('src', e.target.result);
						}            
						reader.readAsDataURL(input.files[0]);
						$(vid).show();
					}
				};
				
				$(document).on('change', '#fileCatDsktp', function(){
					var name = document.getElementById("fileCatDsktp").files[0].name;
					//alert(name);
					readURL(this, '#prevCatDsktp');
					var form_data = new FormData();
					var ext = name.split('.').pop().toLowerCase();
					if(jQuery.inArray(ext, ['gif','png','jpg','jpeg','pdf','webp']) == -1){
						alert("Invalid Image File");
					}
					var oFReader = new FileReader();
					oFReader.readAsDataURL(document.getElementById("fileCatDsktp").files[0]);
					var f = document.getElementById("fileCatDsktp").files[0];
					var fsize = f.size||f.fileSize;
					if(fsize > 5000000){
						alert("Image File Size is very big");
					} else {
						form_data.append("file", document.getElementById('fileCatDsktp').files[0]);
						$.ajax({
							url:"<?php echo URL::to('/'); ?>/add-blog-category-banner",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							method:"POST",
							data: form_data,
							contentType: false,
							cache: false,
							processData: false,
							beforeSend:function(){
								$('#bnrCatDsktploading').html("<label class='text-success'>Image Uploading...</label>");
							},    
							success:function(data)
							{
								$('#txtCatDsktp').val('/public/admin/assets/images/blog/category/'+data);
								$('#bnrCatDsktploading').html("");
								$('#fileCatDsktp').val("");
							}							
						});					
					}
				});
			
			});
		</script>
		<?php endif; ?>	
		
		<script type="text/javascript">
			$(document).ready(function(){	});
			  function printableDiv(printableAreaDivId) {
			       var printContents = document.getElementById(printableAreaDivId).innerHTML;
			       var originalContents = document.body.innerHTML;
			  
			       document.body.innerHTML = printContents;
			  
			       window.print();
			  
			       document.body.innerHTML = originalContents;
			       return false;
			  };
		</script>
		
		
		<!--Blog Auhtor-->
		<?php if(Request::path()=='add-new-author' || Request::segment(1) == 'edit-blog-author-form'): ?>
		<script type="text/javascript">
			CKEDITOR.replace('txtShortDescription');
			CKEDITOR.add;   
		</script>
		<script>
			$(document).ready(function(){				
				<?php if(Request::path()=='add-new-author'): ?>
						$('#prevCatDsktp').hide();
				<?php endif; ?>	
				
				function readURL(input, id) {	
					console.log(input);
					var vid = id || '#prevCatDsktp';
					if (input.files && input.files[0]) {
						var reader = new FileReader();
						reader.onload = function (e) {
							$(vid).attr('src', e.target.result);
						}            
						reader.readAsDataURL(input.files[0]);
						$(vid).show();
					}
				};
				
				$(document).on('change', '#fileCatDsktp', function(){
					var name = document.getElementById("fileCatDsktp").files[0].name;
					//alert(name);
					readURL(this, '#prevCatDsktp');
					var form_data = new FormData();
					var ext = name.split('.').pop().toLowerCase();
					if(jQuery.inArray(ext, ['gif','png','jpg','jpeg','pdf','webp']) == -1){
						alert("Invalid Image File");
					}
					var oFReader = new FileReader();
					oFReader.readAsDataURL(document.getElementById("fileCatDsktp").files[0]);
					var f = document.getElementById("fileCatDsktp").files[0];
					var fsize = f.size||f.fileSize;
					if(fsize > 5000000){
						alert("Image File Size is very big");
					} else {
						form_data.append("file", document.getElementById('fileCatDsktp').files[0]);
						$.ajax({
							url:"<?php echo URL::to('/'); ?>/add-blog-author-banner",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							method:"POST",
							data: form_data,
							contentType: false,
							cache: false,
							processData: false,
							beforeSend:function(){
								$('#bnrCatDsktploading').html("<label class='text-success'>Image Uploading...</label>");
							},    
							success:function(data)
							{
								$('#txtCatDsktp').val('/public/admin/assets/images/blog/author/'+data);
								$('#bnrCatDsktploading').html("");
								$('#fileCatDsktp').val("");
							}							
						});					
					}
				});
			
			});
		</script>
		<?php endif; ?>	
		
		
        <?php if(Request::path()=='new-blog-form' || Request::segment(1) == 'edit-blog-form'): ?>
        
        <script type="text/javascript">
			CKEDITOR.replace('txtExcerpt');
			CKEDITOR.add   ;
			CKEDITOR.config.allowedContent = true;
			CKEDITOR.replace('txtShortDescription', {
				filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
				filebrowserUploadMethod: 'form'
			});
		</script>
		<script type="text/javascript">
			CKEDITOR.replace('txtFAQ');
			CKEDITOR.add   ;
			CKEDITOR.config.allowedContent = true;
			CKEDITOR.replace('txtFAQ', {
				filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
				filebrowserUploadMethod: 'form'
			});
		</script>
		<script>
			$(document).ready(function(){	
				<?php if(Request::path()=='new-blog-form'): ?>
						$('#prevBnrDsktp').hide();
						$('#prevBnrTab').hide();
						$('#prevBnrMob').hide();
				<?php endif; ?>		
				function readURL(input, id) {	
					console.log(input);
					var vid = id || '#preview_img';
					if (input.files && input.files[0]) {
						var reader = new FileReader();
						reader.onload = function (e) {
							$(vid).attr('src', e.target.result);
						}            
						reader.readAsDataURL(input.files[0]);
						$(vid).show();
					}
				};
				
				$(document).on('change', '.fileBlogImg', function(){
					var fileID =  $(this).attr('id');
					var txtBxID =  $(this).attr('txtBxID');
					var prvID =  $(this).attr('prvID');
					var ldngID =  $(this).attr('ldngID');
					var scrtype =  $(this).attr('scrtype');
			
					var name = document.getElementById(fileID).files[0].name;
					readURL(this, '#'+prvID);
					
					var form_data = new FormData();
					var ext = name.split('.').pop().toLowerCase();
					if(jQuery.inArray(ext, ['gif','png','jpg','jpeg','pdf','webp']) == -1){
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
						form_data.append("scrType", scrtype);
						$.ajax({
							url:"<?php echo URL::to('/'); ?>/add-blog-banner",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							method:"POST",
							data: form_data,
							contentType: false,
							cache: false,
							processData: false,
							beforeSend:function(){
								$('#'+ldngID).html("<label class='text-success'>Image Uploading...</label>");
							},    
							success:function(data)
							{
								$('#'+txtBxID).val('/public/admin/assets/images/blog/banner/'+scrtype+'/'+data);
								$('#'+ldngID).html("");
								$('#'+fileID).val("");
							}							
						});					
					}
				});				
			});
		</script>
		
			<script>
			$(document).ready(function(){	
				<?php if(Request::path()=='new-blog-form'): ?>
						$('#prevBnrDsktp').hide();
				<?php endif; ?>		
				function readURL(input, id) {	
					console.log(input);
					var vid = id || '#preview_img';
					if (input.files && input.files[0]) {
						var reader = new FileReader();
						reader.onload = function (e) {
							$(vid).attr('src', e.target.result);
						}            
						reader.readAsDataURL(input.files[0]);
						$(vid).show();
					}
				};
				
				$(document).on('change', '.fileBlogImg', function(){
					var fileID =  $(this).attr('id');
					var txtBxID =  $(this).attr('txtBxID');
					var prvID =  $(this).attr('prvID');
					var ldngID =  $(this).attr('ldngID');
			
					var name = document.getElementById(fileID).files[0].name;
					readURL(this, '#'+prvID);
					
					var form_data = new FormData();
					var ext = name.split('.').pop().toLowerCase();
					if(jQuery.inArray(ext, ['gif','png','jpg','jpeg','pdf','webp']) == -1){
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
							url:"<?php echo URL::to('/'); ?>/add-featured-images",
							headers: {
								'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
							},
							method:"POST",
							data: form_data,
							contentType: false,
							cache: false,
							processData: false,
							beforeSend:function(){
								$('#'+ldngID).html("<label class='text-success'>Image Uploading...</label>");
							},    
							success:function(data)
							{
								$('#'+txtBxID).val('/public/admin/assets/images/featured/'+data);
								$('#'+ldngID).html("");
								$('#'+fileID).val("");
							}							
						});					
					}
				});				
			});
		</script>
		
		<script>
               $('.frm-select-input').on('click', function (e) {
                  e.stopPropagation();
                  //$(this).addClass('frm-select-input-focus');
                  $('.frm-select-checklist').slideToggle(function () {
                     $('.frm-select-input').toggleClass('frm-select-input-focus', $(this).is(':visible'));
                  });
               });
           
           var arrCat = [];
           var arrNameCat = [];
           $('.frm-select-search').on('input', function () {
               var inp = $(this);
               
               $('.frm-select-checklist li').each(function (el) {
                   if (!inp.val()) {
                       $(this).show();
                   } else if ($(this).text().toLowerCase().includes(inp.val().toLowerCase())) {
                       $(this).show();
                   } else {
                       $(this).hide();
                       $(this).find('[type="checkbox"]').attr('checked', false);
                   }
               });
           });
           
            $('.chkCat').each(function () {
                if ($(this).is(":checked")) {
                    arrCat.push($(this).val());
                    arrNameCat.push($(this).attr('catName'));
                    $(this).parent().find('.chkMark').show();
                } else if ($(this).is(":not(:checked)")) {
                    if ($.inArray($(this).val(), arrCat) !== -1) {
                        arrCat.splice($.inArray($(this).val(), arrCat), 1);
                        arrNameCat.splice($.inArray($(this).attr('catName'), arrNameCat), 1);
                    }
                    $(this).parent().find('.chkMark').hide();
                }
                $('.frm-select-input').html('');
                $.each(arrNameCat, function (index, value) {
                    $('.frm-select-input').append("<span>" + value + "</span>, ");
                });
            });
            
            $('.chkCat').on('click', function () {
                if ($(this).is(":checked")) {
                    arrCat.push($(this).val());
                    arrNameCat.push($(this).attr('catName'));
                    $(this).parent().find('.chkMark').show();
                } else if ($(this).is(":not(:checked)")) {
                    if ($.inArray($(this).val(), arrCat) !== -1) {
                        arrCat.splice($.inArray($(this).val(), arrCat), 1);
                        arrNameCat.splice($.inArray($(this).attr('catName'), arrNameCat), 1);
                    }
                    $(this).parent().find('.chkMark').hide();
                }
                $('.frm-select-input').html('');
                $.each(arrNameCat, function (index, value) {
                    $('.frm-select-input').append("<span>" + value + "</span>, ");
                });
            });
               
               $('#myInput').on('input',function(){
                   
               });
         </script>
        
		<?php endif; ?>	
	</body>
</html>