@extends('frontend.layouts.app')

@section('content')
<style>
    #email-error{
        position: absolute;
        bottom: -35px;
        color: #fff;
    }
    .blog-list-container {
        position: relative;
        display: table;
        padding: 0 60px 60px 60px;
    }
    .post_image {
        position: relative;
        display: block;
        margin-bottom: 30px;
    }
    .post_image img {
        position: relative;
        display: block;
        width: 100%;
        clear: both;
    }
    .sidebar-container {
        position: relative;
        clear: both;
        width: 100%;
        display: block;
    }
    .recent_post {
        position: relative;
        clear: both;
        display: block;
        margin: 0 auto;
        width: 100%;
    }
    
    .recent_post_content_row {
        position: relative;
        clear: both;
        padding: 0;
        margin: 0;
        display: block;
        width: 100%;
    }
    
    .recent_post_image {
        position: relative;
        clear: right;
        width: 25%;
        margin: 0;
        padding: 0;
        display: inline-block;
        vertical-align: top;
    }
    .recent_post_content_col {
        position: relative;
        clear: left;
        width: 70%;
        margin: 0;
        padding: 0;
        display: inline-block;
        margin-left: 15px;
    }
    .recent_post_content_col h2{
        font-size: 15px;
        font-weight: 500;
        margin-bottom: 5px;
    }
    .recent_post_content_col p{
        font-size: 14px;
        line-height: 20px;
    }
    
    .innerpage-banner h2 {
    text-align: center;
    font-family: 'Lato', sans-serif;
    font-size: 24px;
    color: #fff;
    }
    .aboutpage-content h1 {
        font-family: 'Lato', sans-serif;
        font-size: 28px;
        font-weight: 700;
        color: #fe5002;
        margin-bottom: 15px;
    }
    
    @media (max-width: 767px) {
        .aboutpage-content h1 {
            font-size: 20px;
        }
        
        .blog-list-container{
                padding: 0 2px 60px 2px;
        }
        
        .aboutpage-content h2{
            font-size: 20px;
        }
        
        .aboutpage-content h3{
            font-size: 18px;
        }
        
        .sidebar-container .recent_post_content_col h2{
            font-size: 17px;
        }
        
        .recent_post_image{
                width: 100%;
        }
        
        .recent_post_content_col{
            width: 100%;
            margin: 16px 0px;
            margin-left: 0px;
        }
    }
    
    @media only screen and (min-width: 768px) and (max-width: 1000px) {
        .aboutpage-content h2{
                font-size: 20px;
        }
        
        .recent_post_image{
            width: 70%;
        }
        
        .recent_post_content_col{
                width: 90%;
                margin-left: 0px;        
        }
        
        .recent_post_content_col h2 {
                font-size: 15px;
                font-weight: 500;
                margin-bottom: 5px;
                margin-top: 10px;
            }
            
        .aboutpage-content h3{
                font-size: 20px;
        }    
    }
</style>
<div class="home-banner">
	<div class="category-page-banner">
		<div class="custom-container">
			<h1 class="detail-page-banner-heading">Blog</h1>
			<div class="brudcrum-section">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#">HOME</a></li>
						<li class="breadcrumb-item active" aria-current="page">Blog</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>
</div>
<div class="category-main-section">
    <div class="custom-container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-xs-12">
			<?php //print_r($allBlogData); ?>
			<!-- =======   about page content ======= -->
			<div class="aboutpage-content">
				<div class="content-inner-section">
					<div class="row">
            			<div class="col-lg-8 col-md-8 col-xs-12">		
    						<?php if(isset($blogData)): ?> 
                			    <div class="blog-list-container">
                			        <div class="post_title">
                			            <a href="{{ config('app.url', 'Laravel') }}/blog/<?php echo $blogData->txtURL; ?>"><h1><?php echo $blogData->txtName; ?></h1></a>
                			            <p>Posted on: <?php echo date("d M, Y", strtotime($blogData->dtCreated)); ?></p>
                			        </div>
                			        <div class="post_image" >
                			            <a href="{{ config('app.url', 'Laravel') }}/blog/<?php echo $blogData->txtURL; ?>"><img src="<?php echo rtrim(config('app.url', 'Laravel'),"/").$blogData->txtBnrMob; ?>" alt="" style="width:100%;"/></a>
                			        </div>
                			        <div class="post_content">
                			            <?php echo $blogData->txtShortDescription; ?>
                			        </div>
                			    </div>
    						<?php endif; ?>
        				</div>
            			<div class="col-lg-4 col-md-4 col-xs-12">
            			    <div class="sidebar-container">
            			        <div class="recent_post">
            			            <div class="recent_post_title"><h2>Recent Post</h2></div>
            						<?php foreach($recentBlogData as $rblogDataKey => $rblogDataVal): ?> 
                			            <div class="recent_post_content_row">
                			                <div class="recent_post_image">
                			                    <a href="{{ config('app.url', 'Laravel') }}/blog/<?php echo $rblogDataVal->txtURL; ?>"><img src="<?php echo rtrim(config('app.url', 'Laravel'),"/").$rblogDataVal->txtBnrMob; ?>" alt="" style="width:100%;"/></a>
                			                </div>
                			                <div class="recent_post_content_col">
                			                    <a href="{{ config('app.url', 'Laravel') }}/blog/<?php echo $rblogDataVal->txtURL; ?>"><h2><?php echo $rblogDataVal->txtName; ?></h2></a>
                			                    <?php echo substr($rblogDataVal->txtExcerpt, 0, 150).'...'; ?>
                			                </div>
                			            </div>
            						<?php endforeach; ?>
            			        </div>
            			    </div>
        				</div>
        			</div>

				</div>
			</div>
			<!-- =======   about page content ======= -->
			
			</div>
		</div>
	</div>
</div>
@endsection
