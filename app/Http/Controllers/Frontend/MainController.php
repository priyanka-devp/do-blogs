<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Crypt;

use App\Service;
use App\Http\Requests;
use App\Http\Requests\ApplyStoreRequest;
use App\TermsSettings;

use View;
use Input as Input;
use Auth;
use DB;
use Session;
use Mail;
use URL;
use Redirect;
use Image;

class MainController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Homepage Function.
     *
     */
    public function index(Request $request)
    {
        return view('frontend.home');
    }

    /**
     * About Company Page Function.
     *
     */
    public function about_company(Request $request)
    {
        return view('frontend.about-company');
    }

    /**
     * Our Team Page Function.
     *
     */
    public function our_team(Request $request)
    {
        return view('frontend.our-team');
    }

    /**
     * Employee Support Page Function.
     *
     */
    public function employee_support(Request $request)
    {
        return view('frontend.employee-support');
    }

    /**
     * CSR Page Function.
     *
     */
    public function csr(Request $request)
    {
        return view('frontend.csr');
    }

    /**
     * Capabilities Page Function.
     *
     */
    public function capabilities(Request $request)
    {
        return view('frontend.capabilities');
    }

    /**
     * Career Page Function.
     *
     */
    public function career(Request $request)
    {
        return view('frontend.career');
    }

    /**
     * Sustainability Page Function.
     */
    public function sustainability(Request $request)
    {
        return view('frontend.sustainability');
    }

    /**
     * Contact Us Page Function.
     *
     */
    public function contact_us(Request $request)
    {
        return view('frontend.contact-us');
    }
    
    /**
     * Get All Blog Function.
     *
     */
    public function getBlogList(Request $request)
    {
		$data['allBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('intID','desc')->get();
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        $data['breadcrumb_type'] = 'blog';
        return view('frontend.multimediaBlog.blog', $data)->with('breadcrumb_type', 'blog');
    }
    
    /**
     * Get Sngle Blog Function.
     *
     */
    public function getSingleBlog($url,Request $request)
    {
        $blogData = DB::table('tblBlog')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->first();
        //https://www.digitalobsession.in/404.php
		$data['blogData'] = $blogData; 
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        return view('frontend.multimediaBlog.singleblog', $data);
    }

    /**
     * Get Sngle Blog Function.
     *
     */
    public function getCatList($url,Request $request)
    {
        $data['blogData'] = DB::table('tblBlog')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->first();
		
		$data['allBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->get();
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        return view('frontend.multimediaBlog.category',$data);
    }

    /**
     * Get Blog By Category Function.
     *
     */
    public function getBlogByCat($url,Request $request)
    {
        $catID = DB::table('tblBlogCategory')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->pluck('intID')->first();
   
        $data['allBlogData'] = DB::table('tblBlog')->select('*')->where(array('intCategory'=> $catID, 'intStatus'=>1))->get();
		
		//$data['allBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->get();
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        return view('frontend.multimediaBlog.category',$data);
    }
    /**
     * thankyou Page Call Function.
     *
     */
    public function thankyou()
    {		
        return view('frontend.thankyou');
    }

    /**
     * cancellation policy Page Function.
     *
     */
    public function cancellation_policy()
    {		
        $data['policy'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 1, 'intConfigCategoryID' => 1003))->first();
        return view('frontend.policy.cancellation-policy', $data);
    }

    /**
     * terms conditions Page Function.
     *
     */
    public function terms_conditions()
    {		
        $data['policy'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 2, 'intConfigCategoryID' => 1003))->first();
        return view('frontend.policy.terms-conditions', $data);
    }

    /**
     * privacy policy Page Function.
     *
     */
    public function privacy_policy()
    {		
        $data['policy'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 3, 'intConfigCategoryID' => 1003))->first();
        return view('frontend.policy.privacy-policy', $data);
    }

    /**
     * shipping payment Page Function.
     *
     */
    public function shipping_payment()
    {		
        $data['policy'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 4, 'intConfigCategoryID' => 1003))->first();
        return view('frontend.policy.shipping-payment', $data);
    }

    /**
     * return policy Page Function.
     *
     */
    public function return_policy()
    {		
        $data['policy'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 5, 'intConfigCategoryID' => 1003))->first();
        return view('frontend.policy.return-policy', $data);
    }
		
    /**
     * Get Search Data Function.
     *
     */
    public function get_search_data(Request $request)
    {	
        $data = $request->input();
		$priceOrder = $request->get('price','asc');
		
		if(isset($data['textSearch']) && !is_null($data['textSearch'])){			
		    $data['product_list'] = DB::table('tblProductVariant as prdvrnt')->join('tblProduct as prd','prdvrnt.intProductID', '=', 'prd.intID')->select(DB::raw("prdvrnt.*, prd.*, prdvrnt.intStatus as prdvrntStatus"))->where('strSearchTags', 'LIKE', "%".$data['textSearch']."%")->where(array('prdvrnt.intStatus'=>1))->orderByRaw("CAST(prdvrnt.strMRP as UNSIGNED) $priceOrder")->get();
		} else { 
			$data['product_list'] = DB::table('tblProductVariant as prdvrnt')->join('tblProduct as prd','prdvrnt.intProductID', '=', 'prd.intID')->select(DB::raw("prdvrnt.*, prd.*, prdvrnt.intStatus as prdvrntStatus"))->where(array('prdvrnt.intStatus'=>1))->orderByRaw("CAST(prdvrnt.strMRP as UNSIGNED) $priceOrder")->get();
		}
		
        return view('frontend.search', $data);
    }
	
    /**
     * Send Contact Mai Function.
     *
     */
    public function submit_contact_query(Request $request)
    {
        $data = $request->input();
        //dd($data);
        // Google reCAPTCHA API keys settings 
       // $secretKey  = '6Lf1dc0iAAAAAM9BE-m9phGxx-uLt32v-l9F2ZbG'; 
        
       // if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){ 
            
             // Verify the reCAPTCHA API response 
            //$verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secretKey.'&response='.$_POST['g-recaptcha-response']); 
             
            // Decode JSON data of API response 
           // $responseData = json_decode($verifyResponse); 
             
            // If the reCAPTCHA API response is valid 
            //if($responseData->success){ 
                $QueryType = "General Enquiry";

                $add_query = DB::table('tblContactData')->insert(['strName' => $data['fldFirstName'].' '.$data['fldLastName'],  'strEmail' => $data['fldEmail'], 'strPhone' => $data['fldPhone'], 'strQueryType' => $QueryType, 'strComments' => $data['fldComments']]);
        
                /*$mailInfo  = [
                    'fromEmail'   => 'info@matrixclothing.in', 
                    'subject' => 'Website - Contact Query',
                    'toEmail'    => 'anil@digitalobsession.in',
                    'ccEmail'   => ['pradeep.k@digitalobsession.in']
                ];
                
                Mail::send('frontend.mail-template.contact-mail', $data, function($message) use ($mailInfo){
                 $message->to($mailInfo['toEmail'], 'Customer')->subject($mailInfo['subject']);
                 $message->cc($mailInfo['ccEmail'], 'Kai Manufacturing India Pvt. Ltd.');
                 $message->from($mailInfo['fromEmail'], 'Kai Manufacturing India Pvt. Ltd.');
                });
                  */     
                if($add_query){
        			Session::flash('msg', "Query Send Successfully.");
        			Session::flash('msgcolor', "green");
        			return redirect('/thankyou');
        		} else {
        			Session::flash('msg', "Something Went Wrong.");
        			Session::flash('msgcolor', "red");
			        return redirect()->back();	
        		}
                
            /*} else{ 
    			Session::flash('msg', "Robot verification failed, please try again.");
    			Session::flash('msgcolor', "red");
			    return redirect()->back();	
            } 
        } else{ 
			Session::flash('msg', "Please check the reCAPTCHA checkbox.");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
        } */

    }
	
    /**
     * Newsletter Function.
     *
     */
    public function add_newsletter(Request $request){
        $data = $request->input();
        
        $add_email = DB::table('tblNewsletterSubscriber')->insert(['strEmail' => $data['strEmail']]);   
        if($add_email){
			Session::flash('msg', "Newsletter Subscribed Successfully.");
			Session::flash('msgcolor', "green");
	        return redirect()->back();	
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
	        return redirect()->back();	
		}
    }

    /**
     * Upload Resume Function.
     *
     */
    public function upload_resume(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/resume/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Submit Job Application Function.
     *
     */
    public function submit_job_application(Request $request)
    {
        $data = $request->input();
        //dd($data);      
          
        $add_job_application = DB::table('tblJobApplication')->insert(['strFirstName' => $data['fldFirstName'],  'strMiddleName' => $data['fldMiddleName'], 'strLastName' => $data['fldLastName'], 'strPhone' =>  $data['fldPhone'], 
        'strEmail' => $data['fldEmail'], 'strFirstName' => $data['fldFirstName'], 'strAddress1' => $data['fldAddress1'], 'strAddress2' => $data['fldAddress2'], 'strCity' =>  $data['fldCity'], 'strZip' => $data['fldZip'],
        'strPositionApplied' => $data['fldPositionApplied'], 'strHearFrom' =>  $data['fldHear'], 'strResumeURL' => $data['txtResume']]);
        
        if($add_job_application){
			Session::flash('msg', "Job Application Submitted Successfully.");
			Session::flash('msgcolor', "green");
	        return redirect()->back();	
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
	        return redirect()->back();	
		}
    }

    public function current_opening()
    {		
        return view('frontend.current-opening.current-opening');
    }
    
    public function blog()
    {		
        return view('frontend.multimediaBlog.blog');
    }
}
