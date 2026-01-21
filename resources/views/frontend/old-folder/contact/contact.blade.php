@extends('frontend.layouts.app')

@section('content')
<style>
    
/* contact page css */
.contact-page-banner {
    position: relative;
    background-image: url(<?php echo URL::to('/'); ?>/public/images/contact-us-banner.jpg);
    padding-top: 108px;
    padding-bottom: 110px;
    background-size: cover;
}

.contact-page-banner .brudcrum-section .breadcrumb .breadcrumb-item a{
    color: #fff;
}

.contact-page-banner .brudcrum-section .breadcrumb .breadcrumb-item::after{
    border: 1px #ffffff solid;
    border-left: 0px;
    border-bottom: 0px;
}

.contact-page-banner .brudcrum-section .breadcrumb .breadcrumb-item{
    color: #fff;
}

.contact-page-banner .detail-page-banner-heading {
    color: #ffffff;
    font-weight: bold;
}

.contact-info-section{
    padding-top: 50px;
    padding-bottom: 50px;
}

.address-block-inner {
    background-color: #f7f7f7;
    padding-top: 0px !important;
    border: 1px solid #d8d8d8;
    border-top: 4px solid  #0971ce;
    margin-top: 60px;
    padding: 28px;
    min-height: 240px;
}

.contact-location-icon {
    text-align: center;
    margin-top: -20px;
}

.contact-location-icon span {
    background-color: #0971ce;
    color: #fff;
    font-size: 26px;
    width: 40px;
    height: 40px;
    display: inline-block;
    border-radius: 50%;
}

.office-address-heading {
    color: #0971ce;
    font-family: 'Aileron';
    text-align: center;
    font-size: 28px;
    margin-top: 20px;
    margin-bottom: 10px;
    font-weight: 700;
}

.address-block-inner p {
    font-family: 'Aileron';
    color: #343435;
    font-size: 18px;
    text-align: center;
    font-weight: 300;
    margin-top: 14px;
}


.contact-form-section{
    padding-top: 50px;
    padding-bottom: 50px;
}

.form-filed {
    width: 100%;
    height: 44px;
    margin-top: 20px;
    padding-left: 16px;
    font-family: 'Aileron';
    font-weight: 300;
    font-size: 18px;
    color: #7e7e7f;
    border: 1px solid #c2c2c2;
}

.submit-btn-contact{
    text-align: center;
    margin-top: 20px;
}

.submit-btn-contact .submit-btn {
    background-color: #303030;
    color: #fff;
    font-family: 'Aileron';
    padding: 10px 68px;
    display: inline-block;
    width: 292px;
    font-size: 20px;
    border: 1px solid #303030;
}

.submit-btn-contact .submit-btn:hover{
    background-color: #fff;
    color: #303030;
}

.form-filed:focus{
    outline: none;
}

.textarea-f{
    height: 130px; 
}




/* end contact page css */

</style>
<div class="home-banner">
	<div class="contact-page-banner">
		<div class="custom-container">
			<h1 class="detail-page-banner-heading">CONTACT US</h1>

			<div class="brudcrum-section">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
					  <li class="breadcrumb-item"><a href="#">HOME</a></li>
					  <li class="breadcrumb-item active" aria-current="page">Kitchen knives</li>
					</ol>
				  </nav>
			</div>
		</div>
	</div>
</div>
<!--contact info  -->

<div class="contact-info-section">
    <div class="custom-container">
        <div class="hearding-sec">
		  <h2><span>CONTACT US/ENQUIRY</span></h2>
		</div>
		
		<div class="address-blocks">
		    <div class="row">
		        <div class="col-lg-6 col-md-6 col-xs-12">
		            <div class="address-block-inner">
		                <div class="contact-location-icon">
		                    <span><i class="fa fa-map-marker" aria-hidden="true"></i></span>
		                </div>
		                
		                <h2 class="office-address-heading">CORPORATE OFFICE</h2>
		                <p>15th Floor, Vatika Tower-B, Golf Course Road, Sector-54, <br>
                            Gurugram-122002, Haryana.</p>
                        <p>Tel. No. - 0124-4230500</p>    
		            </div>
		        </div>
		        <div class="col-lg-6 col-md-6 col-xs-12">
		             <div class="address-block-inner">
		                 <div class="contact-location-icon">
		                    <span><i class="fa fa-map-marker" aria-hidden="true"></i></span>
		                </div>
		                
		                 <h2 class="office-address-heading">MANUFACTURING PLANT</h2>
		                <p><strong>Kai Manufacturing India Pvt. Ltd.</strong> <br>
                        Plot No SP-87, RIICO, New Industrial Complex, (Majrakath) <br>
                        Neemrana, Alwar, Rajasthan, 301705, India.</p>   
		             </div>
		        </div>
		    </div>
		</div>
		
		<div class="contact-form-section">
			<form action="<?php echo URL::to('/'); ?>/sendcontactmail" method="POST" enctype="multipart/form-data">
			<input type="hidden" name="_token" value="{{ csrf_token() }}">
		    <div class="col-lg-12">
		        <select class="form-filed" id="con_enquiry" name="con_enquiry">
		            <option value="0">Select Type</option>
		            <option value="1">Sale Enquiry</option>
		            <option value="2">General Enquiry</option>
		        </select>
		    </div>
		    
		    <div class="col-lg-12">
		        <input class="form-filed" type="text" id="con_name" name="con_name" placeholder="Your Name">
		    </div>
		    
		     <div class="col-lg-12">
		        <input class="form-filed" type="text" id="con_phone" name="con_phone" placeholder="Phone Number">
		    </div>
		    
		     <div class="col-lg-12">
		        <input class="form-filed" type="email" id="con_email" name="con_email" placeholder="Your Email">
		    </div>
		    
		     <div class="col-lg-12">
		        <textarea class="form-filed textarea-f" id="con_message" name="con_message" rows="4" cols="50" placeholder="Message"></textarea>
		    </div>
		    
		    <div class="col-lg-12">
		        <div class="submit-btn-contact">
		           <input class="submit-btn" type="submit" value="SUBMIT">
		        </div>
		    </div>
		    
		    </form>
		</div>
		
    </div>
</div>

@endsection
