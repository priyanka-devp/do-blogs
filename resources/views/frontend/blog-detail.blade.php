@extends('frontend.layout.app')
@section('content')

@php
$authorName = DB::table('tblAuthor')
    ->where('intID', $blogData->intAuthor)
    ->pluck('txtAuthorName')
    ->first();
@endphp

<script type="application/ld+json">
@php
$imageUrl = !empty($blogData->banner)
    ? url($blogData->banner)
    : (!empty($blogData->txtFeature)
        ? url($blogData->txtFeature)
        : "https://www.docommunication.io/blog/public/assets/images/do-logo.png");

$schema = [
    "@context" => "https://schema.org",
    "@type" => "BlogPosting",
    "mainEntityOfPage" => [
        "@type" => "WebPage",
        "@id" => request()->url()
    ],
    "headline" => $blogData->txtName ?? '',
    "description" => strip_tags($blogData->txtExcerpt ?? ''),
    "image" => $imageUrl,
    "author" => [
        "@type" => "Person",
        "name" => $authorName
    ],
    "publisher" => [
        "@type" => "Organization",
        "name" => "Do Communication",
        "logo" => [
            "@type" => "ImageObject",
            "url" => "https://www.docommunication.io/blog/public/assets/images/do-logo.png"
        ]
    ],
    "datePublished" => \Carbon\Carbon::parse($blogData->dtCreated ?? now())->toIso8601String(),
    "dateModified" => \Carbon\Carbon::parse($blogData->dtModify ?? now())->toIso8601String()
];

echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
</script>




<main>
<style>
html,body{
    overflow-x:hidden;
    font-family: 'Poppins', sans-serif;
}
.layoutName {
    position: relative;
    clear: both;
    width: 100%;
    color: rgb(36, 36, 36);
}
.detail-blog-content table td{
    padding: 25px;
    color: #313131 ;
}
.detail-blog-content table {
     border: 1px solid #f0f0f0; 
}
#fifth{
    margin-top: 49px;
}



.detail-blog-content ol li a{
        font-size: 18px;
}

ul,li{
    color: #313131 ;
    font-size: 20px !important;
}
ol,li{
    font-size: 20px !important;
    font-family: 'Poppins', sans-serif!important;
    color: #313131 !important;
}
a{
    color:#313131 !important;
}
h2{
    font-size: 40px !important;
    font-family: 'Poppins', sans-serif!important;
}
h3{
    font-size: 24px !important;
    color: #000!important;
    font-family: 'Poppins', sans-serif!important;
}
p{
    color: #313131 ;
    font-family: 'Poppins', sans-serif;
    font-weight: normal;
}

.recent-items-content h2{
        line-height: 1;
}

table {
    border-collapse:separate;
    border:solid #f0f0f0 1px;
    border-radius:10px;
}

td, th {
    border-left:solid #f0f0f0 1px;
    border-top:solid #f0f0f0 1px;
    border-radius:10px;
}

th {
    background-color: blue;
    border-top: none;
    border-radius:10px;
}

td:first-child, th:first-child {
     border-left: none;
     border-radius:10px;
}
.detail-blog-content ul li b {
        font-size: 20px !important;
}
.detail-blog-content p b {
        font-size: 20px !important;
}
strong{
    color: #313131 ;
    font-family: 'Poppins', sans-serif!important;
    font-weight: 600!important;
    font-size: 20px !important;
}
.table-content-td a{
    line-height:2!important;
}
.detail-blog-content p{
    color: #313131 ;
    font-family: 'Poppins', sans-serif;
    line-height: normal!important;
    margin-bottom:0px;
    font-size: 20px !important;
    margin-bottom: 15px;
    margin-top: 0px;
}
.detail-blog-content h2 {
    font-size: calc((100vw - 5em) / 69);
    color: #313131 ;
    margin-top: 28px;
    margin-bottom: 10px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
}
.detail-blog-content h3{
    color: #313131;
    font-family: 'Poppins', sans-serif;
    margin-top: 28px;
    margin-bottom: 10px;
}
.detail-blog-content ul li{
    color: #313131;
    font-family: 'Poppins', sans-serif;
}
.container h2{
    color:#313131 ;
    font-family: 'Poppins', sans-serif;
}
#BlogName {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    font-weight: normal;
    line-height: 24px;
    color: rgb(36, 36, 36);
    padding: 0;
    margin-bottom: 20px;
}
.load-mores img{
    display: block;
    margin-left: auto;
    margin-right: auto;
}
.detail-blog-content a {
  color: #313131 ;
}

 .blogImage{
        float: left;
        margin: 0 30px 15px 0;
}
.blogImageRight {
    float: right;
    margin: 0 0 12px 30px;
}
.recent-item-content h3 {
     font-family: 'Poppins', sans-serif;
      color: rgb(36, 36, 36);
      font-size: calc((100vw - 5em) / 100);
      font-weight: 500;
    }
.blog-inner-page-heading h1 {
      color: #fff;
      font-size: calc((100vw - 5em) / 62);
      font-weight: 500;
}
.blogdetail-banner{
    border: 1px solid black;
    background: black;
    color: white;
}
.blogdetail-banner h1{
    color:white;
}
.banner-content{
    margin-top: 9%;
    /*margin-left: 77px;*/
    color: #ffffffdb;
}
.banner-content h1{
    font-size: 38px;
    color: #ffffffe0;
}

.recent-post-section .nav-tabs .nav-link{
    font-size: 24px;
}

.recent-post-section .nav-tabs .nav-link.active {
    color: #fff!important;
}
.recent-post-items {
  display: none;
}
.popular-post-items{
    display: none;
}
.detail-page-published{
    font-size: 20px;
    margin-bottom: 23px;
    font-family: 'Poppins', sans-serif;
    text-align:left;
}
.detail-page-published span{
    font-family: 'Poppins', sans-serif;
}
.detail-page-updated{
    font-size: 16px;
    font-family: 'Poppins', sans-serif;
    float:right;
    margin-right: 60px;
    display:flex;
}
.published_data{
    margin-right: 45px;
}
.blog-detail-banner{
    width:100%;
}
.broadcum{
    background: #373535;
    /*padding: 33px;*/
    /*padding-left: 129px;*/
    margin-top: 32px;
}

/*blog*/
.detail-blog-content {
   box-shadow: none;
    margin-bottom: 0;
    padding: 20px 20px 20px 20px
    color: #313131 ;
}
.accordian-section {
    padding: 0;
    box-shadow: none;
    margin-top: 0;
    border-radius: 30px;
    position: relative;
    z-index: 100;
    background-color: #fff;
    margin-bottom: 40px;
}
.accordionTitle {
    position: relative;
   cursor: pointer;
    -moz-user-select: none;
    -webkit-user-select: none;
    -ms-user-select: none;
    user-select: none;
    font-family: sohne, "Helvetica Neue", Helvetica, Arial, sans-serif;
    font-size: calc((100vw - 5em) / 70);
    color: #313131 ;
    margin-top: 15px;
    margin-bottom: 10px;
    font-weight: 600;
}
.accordionContent ul li{
    font-size: calc((100vw - 5em) / 72);
    /*margin-top: 30px;*/
    letter-spacing: -0.003em;
    line-height: 39px;
    margin-bottom: 6px;
    word-break: break-word;
    color: #313131 ;
   font-family: 'Poppins', sans-serif;
    
}
.accordionContent p{
    font-size: calc((100vw - 5em) / 77);
    /* margin-top: 30px; */
    letter-spacing: -0.003em;
    line-height: normal;
    margin-bottom: 6px;
    word-break: break-word;
    color: #313131 ;
    font-family: 'Poppins', sans-serif;
}
.recent-post-item .recent-item-thumb {
    width: 85px;
    height: 75px;
}
#blog-sections{
    width:92vw!important;
}
.recent-post-section .nav-item {
     margin-bottom: 0px; 
    width: 50%;
}
.recent-post-section{
    background: #8080801f;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
    margin-left: 64px;
}
.tab-content{
    padding: 0px 32px;
}
.recent-item-content {
    /*padding-top: 10px;*/
    margin-bottom: 38px;
}
#sideBar{
    background: #f0f0f0;
    padding: 17px;
}

.blog-post{
        width: 60vw;
}
ul li{
    line-height:2;
}
.table-content{
    background: #f0f0f0;
    border: 1px solid #c9c3c3;
    border-radius:10px;
}
.our-serviceses{
    margin-left:64px;
}
.our-services{
    margin-left:64px;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
}
.text-light{
    color: #313131 !important;
}

.sideImage{
    margin-left: 37%;
}
/*our service*/
.our-service-li{
    list-style-type: none;
    background: #313131;
    color: white;
    font-size: 20px;
    padding: 20px;
    border-radius:10px;
}
.our-service-li p{
    color: #ffffffdb;
    font-size: 20px;
}
.our-service-li a{
    color: #fff;
}
.nav-links:hover{
    /*transform: scale(1.1);*/
    /*padding-left: 15px;*/
    /*background: #80808045;*/
}
.recent-items-content a {
    font-family: 'Poppins', sans-serif;
    color: #313131 ;
    font-size: 25px !important;
    margin-bottom: 3px;
    font-weight: 600;
}
.recent-items-content {
    font-family: sohne, "Helvetica Neue", Helvetica, Arial, sans-serif;
    color: #313131 ;
    font-size: calc((100vw - 5em) / 100);
    margin-bottom: 3px;
    font-weight: 500;
    margin-top: 22px;
}
.blog-slide-read-btn{
      margin-bottom: 27px;
    /* border-bottom: 1px solid gray; */
    width: 95%;
    height: auto;
    text-align: right;
}
.recent-items-content p{
    margin-top: 22px;
}
.brodcum-heading{
    padding: 29px 71px;
    font-size: 17px;
    /*width: 90vw;*/
}
.modifyed-data{
    padding: 29px;
    font-size: 21px;
}
.update-data{
    margin-left: 38px;
}
.detail-page-updated{
    font-size:16px;
}
/*related blog slider*/
  .blog-silder-section .owl-carousel .owl-stage{
      padding-bottom: 50px;
      padding-top: 22px;
   }
   
   .blog-silder-section .blog-listitem {
    margin-top: 30px;
    box-shadow: 0 10px 14px rgba(0,0,0,0.1);
    border-radius: 10px;
}

.blog-silder-section .owl-nav.disabled{
    display: block;
}

.blog-silder-section .owl-prev {
    position: absolute;
    left: -20px;
    top: 46%;
}

.blog-silder-section .owl-next {
    position: absolute;
    right: -20px;
    top: 46%;
}
.owl-prev{
    margin-left: -22px;
}
.owl-next{
    margin-right: -22px;
}
.serviceList li{
    color:white!important;
}

.serviceList li:hover{
    transform: scale(1.1);
    padding-left: 15px;
    background: #80808045;
    cursor:pointer;
}
.custom-container{
    width: 89vw !important;
    margin: 0px auto;
}
#releatedHeading{
    min-height:72px;
}
#layoutSummary{
    border-bottom: 1px solid #808080d6;
}
 @media (max-width: 767px) {
.blog-inner-page-heading {
  position: absolute;
  width: 100%;
  top: 26%;
  text-align: center;
  padding: 0px 20px;
}
.detail-blog-content p {
    color: #313131 ;
    font-family: 'Poppins', sans-serif;
    line-height: normal!important;
    margin-bottom: 0px;
           font-size: 15px !important;
    word-wrap: break-word;
}
h2 {
    font-size: 28px !important;
    font-family: 'Poppins', sans-serif!important;
    
}
h3 {
    font-size: 20px !important;
}
ol, li {
            font-size: 15px !important;
    font-family: 'Poppins', sans-serif!important;
    color: #313131 !important;
    line-height: 31px;
}
ul, li {
           font-size: 15px !important;
    font-family: 'Poppins', sans-serif!important;
    color: #313131 !important;
    line-height: 31px;
}
.sideImage{
    margin-left: 0%;
}
 .blog-inner-page-heading h1 {
  color: #fff;
  font-size: calc((100vw - 5em) / 25);
  font-weight: 500;
}
.blog-post {
     width: 89vw; 
}
.detail-blog-content {
    box-shadow: none;
    margin-bottom: 40px;
    padding: 10px 2px 0px 0px;
    color: #313131 ;
}
.banner-content {
    margin-top: 12%;
     margin-left: 0px; 
    color: #ffffffdb;
}
.banner-content h1 {
    font-size: 25px;
    color: #fff;
}
.recent-post-section {
    background: #8080801f;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
     margin-left: 0px; 
     border-radius:15px;
}
.our-services{
    margin-left:0px;
    margin-right:0px;
}

.recent-post-section .nav-tabs .nav-link {
    font-size: 18px;
}
.relatedBlog{
    margin-top: 33px;
}
.recent-items-content a {
    font-family: 'Poppins', sans-serif;
    color: rgb(36, 36, 36);
            font-size: 15px !important;
    margin-bottom: 3px;
    font-weight: 600;
}
.broadcum{
    background: #313131 000;
    padding: 11px;
    padding-left: 0px;
    margin-top: 36px;
    margin-top: 36px;
}
.detail-page-updated {
    font-size: 12px;
    font-family: 'Poppins', sans-serif;
    margin-bottom: 22px;
    margin-right: 0px;
    float: none;
    padding: 0px 2px;
}
.published_data {
    margin-right: 0px;
}
.brodcum-heading{
    padding: 29px 2px;
    font-size: 13px;
    width: 100vw;
}
.accordionTitle {
    font-size: calc((100vw - 5em) / 20);
}
.accordionContent p {
    font-size: calc((100vw - 5em) / 19);
    line-height:31px;
}
strong {
   color: #313131;
        font-family: 'Poppins', sans-serif !important;
        font-weight: 600 !important;
        font-size: 15px !important;
        line-height: 24px;
}
.update-data {
    margin-left: 0px;
}
.modifyed-data {
    padding: 0px;
    font-size: 21px;
}
}
@media only screen and (min-width: 768px) and (max-width: 1199px){
    .blog-inner-page-heading {
      position: absolute;
      width: 100%;
      top: 44%;
      text-align: center;
      padding: 0px 20px;
 }
 .blog-inner-page-heading h1 {
  color: #fff;
  font-size: calc((100vw - 5em) / 33);
  font-weight: 500;
  text-align:center;
}
.blog-post {
    width: 53vw;
}
.sideImage{
    margin-left: 0%;
}
.detail-blog-content .tbcontent {
    font-size: calc((100vw - 5em) / 69);
    color: #313131 ;
    margin-top: 12px;
    margin-bottom: 17px;
    font-weight: 600;
}
.detail-page-published {
    font-size: 20px;
    margin-bottom: 23px;
    font-family: 'Poppins', sans-serif;
    /*text-align: center;*/
}
.banner-content {
    margin-top: 16%;
     margin-left: 0px; 
    color: #ffffffdb;
}
.banner-content h1 {
    font-size: 24px;
    color: #ffffffe0;
}
.broadcum {
    background: #373535;
    padding: 0px;
    margin-top: 0px;
}
.recent-post-section {
    background: #8080801f;
    box-shadow: 12px 0 25px -4px rgb(185 187 190 / 80%), -12px 0 8px -4px rgb(205 208 212 / 80%);
    margin-left: 0px;
    border-radius:14px;
}

.recent-post-section .nav-tabs .nav-link {
    font-size: 18px;
}

.accordionTitle {
    font-size: calc((100vw - 5em) / 34);
}
.accordionContent p {
    font-size: calc((100vw - 5em) /40);
}
.update-data {
    margin-left: 0px;
}
.modifyed-data {
    padding: 25px;
    font-size: 21px;
}
.update-data {
    margin-left: 0px;
}
.published_data {
     margin-right: 0px; 
}
.detail-blog-content p {
    color: #313131;
    font-family: "Poppins",sans-serif;
    line-height: 34px !important;
    margin-bottom: 0px;
    font-size: 18px !important;
}

.recent-items-content a{
    font-size: 18px !important;
}

ol, li {
    font-size: 18px !important;
}

h2 {
    font-size: 28px !important;
}
strong {
   
           line-height: 30px;
}
h2 {
    
    font-family: 'Poppins', sans-serif!important;
}
h3 {
    font-size: 22px !important;
}
ol,li{
   
    line-height: 41px!important;
}
ul,li{
    
    line-height: 41px!important;
}
}
@media only screen and (min-width: 1200px) and (max-width: 1399px){
.detail-blog-content .tbcontent {
    
}

.detail-blog-content p{
    font-size: 18px !important;
}

ol, li {
    font-size: 18px !important;
}

h2 {
    font-size: 30px !important;
}

h3 {
    font-size: 20px !important;
}

ol, li {
    font-size: 18px !important;
}

.recent-post-section .nav-tabs .nav-link {
    font-size: 18px;
}

}

@media only screen and (min-width: 1400px) and (max-width: 1680px){
    strong{
        font-size: 18px;
    }
    
    .detail-blog-content p{
            font-size: 18px !important;
    }
    
    ol, li {
    font-size: 18px !important;
    }
   
    
    ol, li {
    font-size: 18px !important;
    }
    
    h2 {
    font-size: 32px !important;
   }
   
   h3 {
    font-size: 22px !important;
   }
   
   .detail-blog-content p{
       font-size: 18px !important;
   }
   
   .recent-post-section .nav-tabs .nav-link {
    font-size: 20px;
   }
}


.detail-blog-content p b, .detail-blog-content p strong{
font-family: sohne, "Helvetica Neue", Helvetica, Arial, sans-serif;
font-weight:600;
    font-size:16px;
}
</style> 
<main>
<!--===========Banner============-->
<?php if(!empty($blogData)): ?>
<div class="blogdetail-banner">
    <div class="custom-container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-xs-12">
                <div class="banner-content">
                    <h1><?php echo $blogData->txtName; ?></h1>
                    <div class="detail-page-published">
                        <span>Published By: </span>
                        <span style="color:white;">
                        <?php $authorURL = DB::table('tblAuthor')->select('*')->where(array('intID'=> $blogData->intAuthor, 'intStatus'=>1))->pluck('txtURL')->first();?>
                            <?php $authorName = DB::table('tblAuthor')->where(['intID' => $blogData->intAuthor])->pluck('txtAuthorName')->first(); ?>
                             <?php echo "<a style='color:white!important;cursor: auto;'href='#'>".$authorName."</a>";?>
                       </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-xs-12">
                <div>
                    <img src="{{ env('WEBSITE_URL') }}/public/images/blog-copy/banner.jpg" class="blog-detail-banner  mt-3" alt="Search Engine Optimization">
                </div>
            </div>
        </div>
    </div>
    <div class="broadcum">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div>
                <div class="brodcum-heading">
                    <a href="https://www.docommunication.io/"><span style="color:white;">Home <span>&gt;</span>
                    <a href="https://www.docommunication.io/blog/"><span style="color:white;">Blogs</span></a><span> &gt;</span> </span></a>
                    <span><?php echo $blogData->txtName; ?></span>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="modifyed-data">
                <div class="detail-page-updated">
                    <?php /*?>
                    <div class="published_data">
                        <span>Published On:</span>
                        <span>  <?php echo date('F d, Y' , strtotime($blogData->dtCreated)); ?>
                               
                        </span>
                        <span class="update-data">Updated On:</span>
                        <span>  <?php echo date('F d, Y' , strtotime($blogData->dtModify)); ?></span>
                    </div>
                    <?php */?>
                    
                    <div class="row published_data">
                        <div class="col-lg-6 col-sm-12">
                            <span>Published On:</span>
                            <span>  <?php echo date('F d, Y' , strtotime($blogData->dtCreated)); ?>
                                   
                            </span>
                        </div>
                        
                        <div class="col-lg-6 col-sm-12">
                            <span>Updated On:</span>
                            <span>  <?php echo date('F d, Y' , strtotime($blogData->dtModify)); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    </div>
</div>
<?php endif; ?>
<!-- ======= End Banner- ======= -->  
<!--===========Blog Section============-->
<div class="blog-section">
    <div class="custom-container" id="blog-sections">		
        <div class="row">
            <div class="col-lg-8 col-md-7 col-xs-12">
                <?php if(!empty($blogData)): ?>
                    <article class="blog-post mb-40 mt-5">
                
                        <div class="detail-blog-content">
                           <div class="text-light" id="layoutSummary">
                                <?php echo $blogData->txtExcerpt; ?>
                            </div>

                            <div class="text-light">
                                <?php echo $blogData->txtShortDescription; ?>
                            </div>
                            
                            <div class="faq-schema">
                                <?php echo $blogData->txtFAQ; ?>
                            </div>
                        </div>			
                    </article> 
                <?php endif; ?>
            </div>
            <!--=========RECENT===========-->
            <div class="col-lg-4 col-md-5 col-xs-12 mt-3">
                <!--=========OUR SERVICES===========-->
                <h2 class="mt-5 our-serviceses" style="color: #313131;">Our Services</h2>
                   <div class="recent-post-section mt-3">
		                <ul class="our-service-li">
		                    <li class="nav-links">
		                        <p class="dPara">Digital Marketing:</p>
		                        <ul class="serviceList">
		                            <a  href="https://www.docommunication.io/seo-services-company.php" id="linkhover" style="color:#fff!important;"><li>Search Engine Optimisation</li></a>
		                            <a  href="https://www.docommunication.io/ppc-management-services.php" id="linkhover" style="color:#fff!important;"><li>Pay Per Click </li></a>
		                            <a  href="https://www.docommunication.io/get-in-touch.php" id="linkhover" style="color:#fff!important;"><li>Performance Marketing</li></a>
		                            <a  href="https://www.docommunication.io/website-development.php" id="linkhover" style="color:#fff!important;"><li>Web Development</li></a>
		                            <a  href="https://www.docommunication.io/get-in-touch.php" id="linkhover" style="color:#fff!important;"><li>Social Media Marketing</li></a>
		                        </ul>
		                    </li>
		                    <li class="nav-links mt-3">
		                        <p style="color:white;">Content Creation:</p>
		                        <ul class="serviceList">
		                           <a  href="https://www.docommunication.io/get-in-touch.php" id="linkhover" style="color:#fff!important;"><li>Product and Team Photography</li></a>
		                           <a  href="https://www.docommunication.io/get-in-touch.php" id="linkhover" style="color:#fff!important;"><li>Portfolio Videos</li></a>
		                           <a  href="https://www.docommunication.io/get-in-touch.php" id="linkhover" style="color:#fff!important;"><li>Animation Videos</li></a>
		                      </ul>     
		                    </li>
		                </ul>
                    </div>
                     <!--=========END OUR SERVICES===========-->
		            <div class="recent-post-section mt-5" style="border-radius:10px;">
		                <ul class="nav nav-tabs" role="tablist">
                        	<li class="nav-item">
                        		<a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab">Recent</a>
                        	</li>
                        	<li class="nav-item nav-item2">
                        		<a class="nav-link" data-toggle="tab" id="nav-popular" href="#tabs-2" role="tab">Popular</a>
                        	</li>
                        </ul>
                        <div class="tab-content">
                        	<div class="tab-pane active" id="tabs-1" role="tabpanel">
                        	    <?php if(count($recentBlogData)>0): ?>
                        	       <?php foreach($recentBlogData as $key => $values): ?>
                            	   <div class="recent-post-items">
                            	       <div class="recent-items-content">
                                	       <h2>
                                	           <a href="{{ env('WEBSITE_URL') }}/<?php echo $values->txtURL ?>">
                                	                <?php echo \Illuminate\Support\Str::limit(strip_tags($values->txtName), 50, $end='...'); ?> 
                                	           </a>
                                	       </h2>
                                	       <p><?php echo \Illuminate\Support\Str::limit(strip_tags($values->txtShortDescription), 200, $end='...'); ?> </p>
                            	       
                            	        </div>
                            	        <div class="blog-read-more blog-slide-read-btn">
                                            <a href="{{ env('WEBSITE_URL') }}/<?php echo $values->txtURL ?>" style="color:red!important;">Read More  <span>&gt;</span></a>
                                        </div>
                                    </div>
                        	      <?php endforeach; ?>
                        	   <?php endif; ?>
                        	   <?php /* ?>
                        	   <div class="load-mores">
                        	       <a href="#" id="loadMore">
                        	           <img src="{{ env('WEBSITE_URL') }}/public/images/blog-copy/load more.png">
                        	       </a>
                        	   </div>
                        	   <?php */ ?>
                        	   
                        	</div>
                        	
                        	<div class="tab-pane" id="tabs-2" role="tabpanel">
                        	    <?php if(count($popularBlogData)>0): ?>
                        	       <?php foreach($popularBlogData as $key => $popularvalues): ?>
                            	   <div class="popular-post-items">
                            	       <?php /*?>
                            	       <div class="row">
                            	           <div class="col-6" style="border-right: 1px solid gray;">
                            	                <div style="color: #313131 ;font-weight: 800;">
                                                    <span><?php echo date('d F, Y' , strtotime($popularvalues->dtDate)); ?></span>
                                                </div>
                            	           </div>
                            	           <div class="col-6">
                            	                <span style="color: #313131 ;font-weight: 800;">
                                                    <?php $authorURL = DB::table('tblAuthor')->select('*')->where(array('intID'=> $blogData->intAuthor, 'intStatus'=>1))->pluck('txtURL')->first();?>
                                                    <?php $authorName = DB::table('tblAuthor')->where(['intID' => $blogData->intAuthor])->pluck('txtAuthorName')->first(); ?>
                                                    <?php echo "<a style='color: #313131 ;' href='".env('WEBSITE_URL')."/author/".$authorURL."'>".$authorName."</a>";?>
                                                </span>
                            	           </div>
                            	       </div>
                            	       <?php */?>
                            	      <div class="recent-items-content">
                                	       <h2>
                                	           <a href="{{ env('WEBSITE_URL') }}/<?php echo $popularvalues->txtURL ?>">
                                    	           <?php echo \Illuminate\Support\Str::limit(strip_tags($popularvalues->txtName), 50, $end='...'); ?> 
                                	           </a>
                                	       </h2>
                                    	       <p><?php echo \Illuminate\Support\Str::limit(strip_tags($popularvalues->txtShortDescription), 200, $end='...'); ?> </p>
                            	       </div>
                            	        <div class="blog-read-more blog-slide-read-btn">
                                            <a href="{{ env('WEBSITE_URL') }}/<?php echo $popularvalues->txtURL ?>" style="color:red!important;">Read More  <span>&gt;</span></a>
                                        </div>
                                    </div>
                        	      <?php endforeach; ?>
                        	   <?php endif; ?>
                        	   
                        	   <?php /* ?>
                        	   <div class="load-mores">
                        	      <a href="#" id="loadMore2"><img src="{{ env('WEBSITE_URL') }}/public/images/blog-copy/load more.png"></a>
                        	   </div>
                        	   
                        	   <?php */ ?>
                        	</div>
                        	
                        </div>
                    </div>
                    
                    
                    <style>
                       .blog-detail-sidebar-form {
                            padding-left: 56px;
                            position: relative;
                            display: none;
                        }
                        
                        .blog-dettail-form-hading {
                            font-family: 'Poppins', sans-serif !important;
                            font-size: 22px !important;
                            color: #fff;
                            text-align: center;
                        }
                        
                        .blog-sidebar-form-inner {
                            background-color: #1852fe;
                            padding: 34px;
                            margin-top: 50px;
                            border-radius: 10px;
                            position: relative;
                            /*min-width: 510px;*/
                        }
                        
                        .blog-sidebar-form-inner.formfixednew{
                             /* position: fixed;
                              top: 50px;
                              z-index:10;*/
                        }
                        
                        .blog-form-btn .send-btn{
                                background-color: #fff;
                            font-family: 'Poppins', sans-serif;
                            color: #000;
                            border: 0px;
                            width: 84%;
                            height: 50px;
                            font-size: 20px;
                            border-radius: 8px;
                        }
                        
                        .blog-form-btn .send-btn:hover{
                                background-color: #000;
                                color: #fff;
                        }
                        
                       .blog-frm-textarea {
                            height: 90px;
                        }
                        
                        .blog-form-btn{
                            text-align: center;
                           margin-top: 24px;
                        }
                        
                        @media (max-width: 767px) {
                        
                        .blog-detail-sidebar-form {
                            padding-left: 0px;
                        }
                        
                        }
                        
                        @media only screen and (min-width: 768px) and (max-width: 1199px)  {
                        
                        .blog-detail-sidebar-form {
                            padding-left: 0px;
                        }
                        
                        }
                      
                        
                      </style>
                    
                    
                    <div id="mainsection1" class="blog-detail-sidebar-form">
                         <div id="blogdetailForm" class="blog-sidebar-form-inner">
                         <h2 class="blog-dettail-form-hading">Send Me My Free Website Audit</h2>
                        <form action="" method="post">
                             <div class="form-field-item">
                                 <input type="text" name="frmName" class="form-control form-field" placeholder="Name*">
                             </div>
                             
                              <div class="form-field-item">
                                 <input type="text" name="frmPhone" class="form-control form-field" placeholder="Mobile Number*">
                             </div>
                             
                              <div class="form-field-item">
                                 <input type="email" name="frmEmail" class="form-control form-field" placeholder="Email*">
                             </div>
                             <div class="form-field-item">
                                <input type="text" name="frmWebsite" class="form-control form-field" placeholder="Website url*">
                             </div>
                             
                              <div class="form-field-item">
                               <textarea name="frmMessage" id="form-msg" class="form-control blog-frm-textarea" placeholder="Message" cols="30" rows="2" style="margin-top: 15px;"></textarea>
                             </div>
                             
                             <div class="blog-form-btn">
								<input class="send-btn" name="blogfrmbtnSubmit" id="blogfrmSubmit" type="submit" value="SEND ENQUIRY">
							</div>
                        </form>
                    </div>
                    </div>
		        </div>
          </div>
    </div>
</div>
<!--test-->

<div class="row">
 <div class="col-lg-10 col-md-10 col-xs-12 mx-auto">
    <div class="blog-silder-section">
     <h2 style="text-align: center;">Related Articles</h2>
        <div id="related-blogs-slider" class="owl-carousel">
        <?php foreach($relatedBlog as $relatedkey => $relatedval): ?>
        <?php //dd($relatedval); ?>
            <div class="col-lg-12 col-md-12 col-xs-12" >
	                <div class="blog-listitem">
	                     <a href="{{ env('WEBSITE_URL') }}/<?php echo $relatedval->txtURL ?>"><div class="blog-list-img" alt="<?php echo $relatedval->txtName ?>" style="background-image: url('{{ env('WEBSITE_URL') }}<?php echo $relatedval->txtFeature?>');">
	                    </div></a>
	                    <div class="blog-list-content">
	                        <a. href="{{ env('WEBSITE_URL') }}/<?php echo $relatedval->txtURL ?>"><h3 id="releatedHeading"><?php echo \Illuminate\Support\Str::limit($relatedval->txtName, 50, $end='...'); ?></h3></a>
	                            <div class="blog-read-more blog-slide-read-btn">
                                   <a href="{{ env('WEBSITE_URL') }}/<?php echo $relatedval->txtURL ?>" style="color:red!important; display: inline-block;padding: 0px;">Read More  <span>&gt;</span></a>
                                </div>
	                    </div>
	                </div>
            </div>
	  <?php endforeach; ?>
        </div>
    </div>
</div>
</div>
</main>  

@if(!empty($faqSchema))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    @foreach($faqSchema as $faq)
    {
      "@type": "Question",
      "name": "{{ $faq['question'] }}",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "{{ $faq['answer'] }}"
      }
    }@if(!$loop->last),@endif
    @endforeach
  ]
}
</script>
@endif


<!--============End secondary footer===========-->

<script>

  window.addEventListener('scroll', function () {
    const sidebar = document.querySelector('#blogdetailForm');
    const triggerSection = document.getElementById('mainsection1');

    // Check distance from section top to viewport top
    const triggerTop = triggerSection.getBoundingClientRect().top;

    if (triggerTop <= 0) {
      sidebar.classList.add('formfixednew');
    } else {
      sidebar.classList.remove('formfixednew');
    }
  });

</script>

<script>
    $(document).ready(function(){
      $(".recent-post-items").slice(0, 5).show();
      /*$("#loadMore").on("click", function(e){
        e.preventDefault();
        $(".recent-post-items:hidden").slice(0, 3).slideDown();
        if($(".recent-post-items:hidden").length == 0) {
          $("#loadMore").text("No Content").addClass("noContent");
        }
      });*/
      
    })
</script>
<script>
    $(document).ready(function(){
      $(".popular-post-items").slice(0, 5).show();
      /*$("#loadMore2").on("click", function(e){
        e.preventDefault();
        $(".popular-post-items:hidden").slice(0, 3).slideDown();
        if($(".popular-post-items:hidden").length == 0) {
          $("#loadMore2").text("No Content").addClass("noContent");
        }
      });*/
      
    })
</script>
<script>
	$(document).ready(function () {
	  $('#related-blogs-slider').owlCarousel({
		loop: true,
		thumbs: true,
		items: 3,
		center: true,
		responsiveClass: true, 
		autoplayHoverPause: false,
		autoplay: true,
		dots: true,
		autoplayTimeout: 4000,
		nav: true,
		navText : ["<span><img src='https://www.docommunication.io/assets/images/blog-prev-arrow.png'></span>","<span><img src='https://www.docommunication.io/assets/images/blog-next-arrow.png'></span>"],
		responsive: {
		  0: {
			items: 1,
			margin: 10,
			autoplayTimeout: 5000,
		  },
		  360: {
			items: 1,
			nav: true,
			margin: 0,
			autoplayTimeout: 5000,
		  },
		  768: {
			items: 2,
			nav: true,
			margin: 50,
		  },
		  1000: {
			items: 3,
			nav: true,
			margin: 20,
			loop: true
		  }
		}
	  });
	  
	  });
	
</script>
@endsection
