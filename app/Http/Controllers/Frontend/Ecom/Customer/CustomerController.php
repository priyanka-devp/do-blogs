<?php

namespace App\Http\Controllers\Frontend\Customer;

use App\Http\Controllers\Controller;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Crypt;

use App\Http\Requests;
use App\Http\Requests\ApplyStoreRequest;
use App\Service;
use App\TermsSettings;

use Auth;
use DB;
use Image;
use Mail;
use URL;
use Session;
use View;
use Input as Input;
use Redirect;

class CustomerController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
    }
    /**
     * Customer Login Function.
     *
     */
    public function customer_login(Request $request)
    {

        return view('frontend.customer.login');
    }

    /**
     * Add Customer Function.
     *
     */
    public function add_customer(Request $request)
    {
		//dd($request);
	    $data = $request->input();
		
		$validateData = $request->validate([
                        'strFirstName' => 'required|regex:/^[a-z A-Z]+$/u',
                        'strLastName' => 'required|regex:/^[a-z A-Z]+$/u',
                        'strEmail' => 'required|email',
                        'strPassword' => 'required|min:6|max:12',
                        'strConfirmPassword' => 'required|same:strPassword'
                        ],[
                            'required' => 'The :attribute field is required.',
                            'same' => 'Confirm Password and Password must match'
                        ]);
                        
                        
        $DBUserResult = DB::table('tblDBUser')->where('strLogin',$request->input('strEmail'))->get();
        
        $res = json_decode($DBUserResult,true);
        //dd(sizeof($res));
	    
        if(sizeof($res)==0){
            $add_user = DB::table('tblDBUser')->insert(['strLogin' => $data['strEmail'],  'strPassword' => crypt::encrypt($data['strPassword']), 'strDisplayName' => $data['strFirstName'].' '.$data['strLastName'],  'intDBRoleID' => 3]);
    		
    		$new_user_id = DB::getPDO()->lastInsertId();
    		
    		$add_user_details = DB::table('tblDBUserDetails')->insert(['intDBUserID' => $new_user_id, 'strFirstName' => $data['strFirstName'], 'strLastName' => $data['strLastName'], 'strEmail' => $data['strEmail'], 'strMobile' => $data['strMobile'], 'isNewsletterSubscribed' => $data['isNewsletterSubscribed']]);
	
            if(!is_null(session()->get('new_cart_id'))){
                $cartid = session()->get('new_cart_id');
            	$update_user_to_cart = DB::table('tblCart')->where('intID', $cartid)->update(['intDBUserID' => $new_user_id, 'dtModify'=> date("Y-m-d h:i:s")]);
            } 
        
            Session::put('userEmailFront', $data['strEmail']);
            Session::put('userIDFront', $new_user_id);
			Session::flash('msg', "Customer Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/customer-dashboard');
			
        } else {
			Session::flash('msg', "Email Already Exist. Please Sign-in with your Email and Password.");
			Session::flash('msgcolor', "red");
			return redirect('/create-account');
		}
    }	
	
	
    /**
     * Customer Signup Function.
     *
     */
    public function create_account(Request $request)
    {
        return view('frontend.customer.create-account');
    }	
	
    /**
     * Get Login Function.
     *
     */
    public function getLogin(Request $request)
    {

	    $data = $request->input();
		$validateData = $request->validate([
                        'strEmail' => 'required|email',
                        'strPassword' => 'required'
                        ]);
                        
        $DBUserResult = DB::table('tblDBUser')->where(['intDBRoleID'=>3, 'strLogin' => $request->input('strEmail')])->get();
        $res = json_decode($DBUserResult,true);
 
        if(sizeof($res)==0){
			Session::flash('msg', "Email Id does not exist. Please register yourself first.");
			Session::flash('msgcolor', "red");
			return redirect('/customer-login');
        } else {
            $encrypted_password = $DBUserResult[0]->strPassword;
            $decrypted_password = crypt::decrypt($encrypted_password);
            //dd($request->input('strPassword'));
            
            if($decrypted_password == $request->input('strPassword')){
                if(!is_null(session()->get('new_cart_id'))){
                    $cartid = session()->get('new_cart_id');
                	$update_user_to_cart = DB::table('tblCart')->where('intID', $cartid)->update(['intDBUserID' => $DBUserResult[0]->intDBUserID, 'dtModify'=> date("Y-m-d h:i:s")]);
                		
                } 
                Session::put('userEmailFront', $DBUserResult[0]->strLogin);
                Session::put('userIDFront', $DBUserResult[0]->intDBUserID);
                Session::put('curUserSession', Session::getId());
                $update_session = DB::table('tblDBUser')->where('intDBUserID', $DBUserResult[0]->intDBUserID)->update(['strSessionID' => Session::getId()]);
			    return redirect('/customer-dashboard');
            } else{
    			Session::flash('msg', "Password Incorrect !!!");
    			Session::flash('msgcolor', "red");
    			return redirect('/customer-login');
            }
		}
    }

    /**
     * Get Customer Function.
     *
     */
    public function customer_dashboard(Request $request)
    {
        if(Session::get("userEmailFront") == false && empty(Session::get('userEmailFront'))) {
    			return redirect('/customer-login');
        } 
		$id = Session::get("userIDFront");
		$data['userData'] = DB::table('tblDBUser')->select('*')->where('intDBUserID',$id)->first();
		$data['userDeatilsData'] = DB::table('tblDBUserDetails')->select('*')->where('intDBUserID',$id)->first();
		//dd($data['services_data']);        
        return view('frontend.customer.user-dashboard', $data);
    }	

    /**
     * Customer Order Function.
     *
     */
    public function customer_order()
    {	
        if(Session::get("userEmailFront") == false && empty(Session::get('userEmailFront'))) {
    			return redirect('/customer-login');
        } 
		//dd($id);
		$userID = Session::get("userIDFront");
        $data['orderData'] = DB::table('tblOrder')->where(['intDBUserID' => $userID])->where('intStatus','<>',2)->get();
        return view('frontend.customer.my-order', $data);
    }

    /**
     * Customer Wishlist Function.
     *
     */
    public function customer_wishlist()
    {	
        if(Session::get("userEmailFront") == false && empty(Session::get('userEmailFront'))) {
    			return redirect('/customer-login');
        } 
		//dd($id);
		$userID = Session::get("userIDFront");
        $data['wishlistData'] = DB::table('tblWishlist')->where(['intDBUserID' => $userID])->get();
        return view('frontend.customer.my-wishlist', $data);
    }

    /**
     * Customer Order Details Function.
     *
     */
    public function customer_order_details($id)
    {	
        if(Session::get("userEmailFront") == false && empty(Session::get('userEmailFront'))) {
    			return redirect('/customer-login');
        } 
		//dd($id);
        $data['order_list'] = DB::table('tblOrder')->where(['intID' => $id])->first();
        $data['order_details_list'] = DB::table('tblOrderDetails')->where(['intOrderID' => $id])->get();
        return view('frontend.customer.order-details', $data);
    }
    /**
     * Edit Profile Function.
     *
     */
    public function edit_profile()
    {
        if(Session::get("userEmailFront") == false && empty(Session::get('userEmailFront'))) {
    			return redirect('/customer-login');
        }
		//dd($id);
		$id = Session::get("userIDFront");
	   	$data['userData'] = DB::table('tblDBUser')->select('*')->where('intDBUserID',$id)->first();
		$data['userDeatilsData'] = DB::table('tblDBUserDetails')->select('*')->where('intDBUserID',$id)->first();
        return view('frontend.customer.user-profile', $data);
    }	

    /**
     * Edit Address Function.
     *
     */
    public function edit_address()
    {
        if(Session::get("userEmailFront") == false && empty(Session::get('userEmailFront'))) {
    			return redirect('/customer-login');
        }
		$id = Session::get("userIDFront");
	   	$data['userData'] = DB::table('tblDBUser')->select('*')->where('intDBUserID',$id)->first();
		$data['userDeatilsData'] = DB::table('tblDBUserDetails')->select('*')->where('intDBUserID',$id)->first();
		$data['country'] = DB::table('tblCountry')->select('*')->get();
		$data['state'] = DB::table('tblState')->select('*')->where(array('intCountryID'=> 1))->get();
		
        return view('frontend.customer.user-address', $data);
    }

    /**
     * Update Profile Function.
     *
     */
    public function update_profile(Request $request)
    {
		$data = $request->input();
		//dd($data);
	
	    $update_profile = DB::table('tblDBUser')->where('intDBUserID', $request->custID)->update(['strDisplayName' => $data['strFirstName'].' '.$data['strLastName'], 'datEnd'=> date("Y-m-d h:i:s")]);
	    $update_profile_details = DB::table('tblDBUserDetails')->where('intDBUserID', $request->custID)->update(['strFirstName' => $data['strFirstName'], 'strLastName' => $data['strLastName'],'strMobile' => $data['strMobile'], 'strPhone' => $data['strPhone'], 'isNewsletterSubscribed' => $data['isNewsletterSubscribed'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		if($update_profile_details){
			Session::flash('msg', "Profile Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/customer/edit-profile/');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/customer/edit-profile/');
		}
    }

    /**
     * Update Address Function.
     *
     */
    public function update_address(Request $request)
    {
		$data = $request->input();
	
	    $update_address_details = DB::table('tblDBUserDetails')->where('intDBUserID', $request->custID)->update(['strAddress1' => $data['chkCustAddress1'], 'strAddress2' => $data['chkCustAddress2'], 'intCountryID' => $data['chkCustCountry'], 'intStateID' => $data['chkCustState'], 'strCity' => $data['chkCustCity'], 'strZip' => $data['chkCustZip'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		if($update_address_details){
			Session::flash('msg', "Address Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/customer/edit-address/');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/customer/edit-address/');
		}
    }

    /**
     * logout Function.
     *
     */
    public function customer_logout()
    {
		Session::flush();
		return redirect('/customer-login');
    }

    /**
     * Forget Password Function.
     *
     */
    public function forget_password()
    {
        return view('frontend.customer.forget-password');
    }

    /**
     * Reset Password Function.
     *
     */
    public function reset_password(Request $request)
    {
	    $data = $request->input();
		$validateData = $request->validate([
                        'strEmail' => 'required|email'
                        ]);
                        
        $DBUserResult = DB::table('tblDBUser')->where('strLogin',$request->input('strEmail'))->get();
        $res = json_decode($DBUserResult,true);
        
		//dd($res);
        if(sizeof($res)==0){
			Session::flash('msg', "Email Id does not exist. Please register yourself first.");
			Session::flash('msgcolor', "red");
			return redirect('/customer/forget-password');
        } else {
        
            $update_reset_password_token = DB::table('tblDBUser')->where('intDBUserID', $DBUserResult[0]->intDBUserID)->update(['strResetPasswordToken' => Session::getId(),'dtModify'=>date("Y-m-d h:i:s")]);
    		
    	    $data['resetlink'] = URL::to('/').'/getnewpassword/'.$DBUserResult[0]->intDBUserID.'/'.Session::getId();    
    
            $resetPasswordData = array('link'=>$data['resetlink']);
                    
            $mailInfo  = [
                'fromEmail'   => 'info@identerprises.co.in', 
                'subject' => 'Reset Password Link!',
                'toEmail'    => $DBUserResult[0]->strLogin,
                'ccEmail'   => ['info@identerprises.co.in', 'accounts@identerprises.co.in', 'naveen@identerprises.co.in','identerprises@ymail.com']
            ];
            
            Mail::send('frontend.mail-template.forget-password', $resetPasswordData, function($message) use ($mailInfo){
             $message->to($mailInfo['toEmail'], 'Customer')->subject($mailInfo['subject']);
             $message->cc($mailInfo['ccEmail'], 'ID ENTERPRISES');
             $message->from($mailInfo['fromEmail'], 'ID ENTERPRISES');
            });
        
    		if($update_reset_password_token){
    			Session::flash('msg', "Password Reset Request Sent Successfully. Please check your registered email.");
    			Session::flash('msgcolor', "green");
    			return redirect('/customer/forget-password');
    		} else {
    			Session::flash('msg', "Something Went Wrong.");
    			Session::flash('msgcolor', "red");
    			return redirect('/customer/forget-password');
    		}
		}
       // return view('frontend.customer.forget-password');
    }
    
    /**
     * Get New Password Form Function.
     *
     */
    public function getnewpasswordform($id)
    {
        
		$data['userIDFront'] =  $id;
        return view('frontend.customer.getnewpassword',$data);
    }

    /**
     * Get New Password Function.
     *
     */
    public function getnewpassword($id, $token)
    {

        $DBUserResult = DB::table('tblDBUser')->where(array('intDBUserID'=> $id,'strResetPasswordToken' => $token))->get();
        $res = json_decode($DBUserResult,true);
 
        if(sizeof($res)==0){
    			Session::flash('msg', "Email verification failed.");
    			Session::flash('msgcolor', "red");
    			return redirect('/getnewpasswordform/'.$id);
        } else {
    			Session::flash('msg', "Email verification successfully. Please proceed ahead to get new password.");
    			Session::flash('msgcolor', "red");
    			return redirect('/getnewpasswordform/'.$id);
		}

    }

    /**
     * Save New Password Function.
     *
     */
    public function savenewpassword(Request $request)
    {

		$data = $request->input();
		
		$validateData = $request->validate([
                        'strPassword' => 'required|min:6|max:12',
                        'strConfirmPassword' => 'required|same:strPassword'
                        ],[
                            'required' => 'The :attribute field is required.',
                            'same' => 'Confirm Password and Password must match'
                        ]);
        		
	    $update_password = DB::table('tblDBUser')->where(array('intDBUserID'=> $request->userID))->update(['strPassword' => crypt::encrypt($data['strPassword'])]);
		
		if($update_password){
		 	Session::flash('msg', "Password Updated Successfully.");
			Session::flash('msgcolor', "green");
    			return redirect('/getnewpasswordform/'.$request->userID);
		} else {
		 	Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
    			return redirect('/getnewpasswordform/'.$request->userID);
		}
		
    }
}
