<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
	<meta property="og:url" content="">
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

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
</head>
<body>
        <div id="page-container">

            <!-- Main Container -->
            <main id="main-container">
                <!-- Page Content -->
                <div class="bg-image" style="background-image: url('assets/media/photos/photo28@2x.jpg');">
                    <div class="row no-gutters bg-primary-dark-op">
                        <!-- Meta Info Section -->
                        <div class="hero-static col-lg-4 d-none d-lg-flex flex-column justify-content-center">
                            <div class="p-4 p-xl-5 flex-grow-1 d-flex align-items-center">
                                <div class="w-100">
                                    <a class="link-fx font-w600 font-size-h2 text-white" href="index.html">
                                        {{ config('app.name', 'Laravel') }} <span class="font-w400">Admin</span>
                                    </a>
                                    <p class="text-white-75 mr-xl-8 mt-2">
                                        Welcome to your Website Content Management Panel.
                                    </p>
                                </div>
                            </div>
                            <div class="p-4 p-xl-5 d-xl-flex justify-content-between align-items-center font-size-sm">
                                <p class="font-w500 text-white-50 mb-0">
                                    <strong>{{ config('app.name', 'Laravel') }}</strong> &copy; <span data-toggle="year-copy"></span>
                                </p>
                                <ul class="list list-inline mb-0 py-2">
									<?php /* ?>
										<li class="list-inline-item">
											<a class="text-white-75 font-w500" href="javascript:void(0)">Legal</a>
										</li>
										<li class="list-inline-item">
											<a class="text-white-75 font-w500" href="javascript:void(0)">Contact</a>
										</li>
										<li class="list-inline-item">
											<a class="text-white-75 font-w500" href="javascript:void(0)">Terms</a>
										</li>
									<?php */ ?>
									<li class="list-inline-item">
									 <!-- Authentication Links -->
										@guest
                                            @if (Route::has('register'))
                                                <li class="nav-item">
                                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                                </li>
                                            @endif
										@else
    										<a class="text-white-75 font-w500" href="{{ route('/signout') }}"
    										   onclick="event.preventDefault();
    														 document.getElementById('logout-form').submit();">
    											{{ __('Logout') }}
    										</a>
    
    										<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    											@csrf
    										</form>
										@endguest
									</li>
                                </ul>
                            </div>
                        </div>
                        <!-- END Meta Info Section -->

                        <!-- Main Section -->
                        <div class="hero-static col-lg-8 d-flex flex-column align-items-center bg-white">
                            <div class="p-3 w-100 d-lg-none text-center">
                                <a class="link-fx font-w600 font-size-h3 text-dark" href="index.html">
                                     {{ config('app.name', 'Laravel') }} <span class="font-w400">Admin</span>
                                </a>
                            </div>
                            <div class="p-4 w-100 flex-grow-1 d-flex align-items-center">
                                <div class="w-100">
									@yield('content')
                                </div>
                            </div>
                            <div class="px-4 py-3 w-100 d-lg-none d-flex flex-column flex-sm-row justify-content-between font-size-sm text-center text-sm-left">
                                <p class="font-w500 text-black-50 py-2 mb-0">
                                    <strong>{{ config('app.name', 'Laravel') }}</strong> &copy; <span data-toggle="year-copy"></span>
                                </p>
								<?php /* ?>
                                <ul class="list list-inline py-2 mb-0">
                                    <li class="list-inline-item">
                                        <a class="text-muted font-w500" href="javascript:void(0)">Legal</a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a class="text-muted font-w500" href="javascript:void(0)">Contact</a>
                                    </li>
                                    <li class="list-inline-item">
                                        <a class="text-muted font-w500" href="javascript:void(0)">Terms</a>
                                    </li>
                                </ul>
								<?php */ ?>
                            </div>
                        </div>
                        <!-- END Main Section -->
                    </div>
                </div>
                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
        </div>
        <!-- END Page Container -->
		<!-- Scripts -->
		<script src="<?php echo URL::to('/'); ?>/public/js/app.js" defer></script>
<?php /* ?>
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
        <script src="assets/js/oneui.core.min.js"></script>

        <!--
            OneUI JS

            Custom functionality including Blocks/Layout API as well as other vital and optional helpers
            webpack is putting everything together at assets/_js/main/app.js
        -->
        <script src="assets/js/oneui.app.min.js"></script>

        <!-- Page JS Plugins -->
        <script src="assets/js/plugins/jquery-validation/jquery.validate.min.js"></script>

        <!-- Page JS Code -->
        <script src="assets/js/pages/op_auth_signin.min.js"></script>

<?php */ ?>		
</body>
</html>
