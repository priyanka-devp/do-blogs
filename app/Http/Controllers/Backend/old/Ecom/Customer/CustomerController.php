<?php

namespace App\Http\Controllers\Backend\Customer;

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
        //$this->middleware('auth');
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
     * Newsletter List Function.
     *
     */
    public function add_customer(Request $request)
    {
	    $data = $request->input();
	    //dd($data);
		$validateData = $request->validate([
                        'strFirstName' => 'required|regex:/^[a-z A-Z]+$/u',
                        'strLastName' => 'required|regex:/^[a-z A-Z]+$/u',
                        'strEmail' => 'required|email',
                        'strPassword' => 'required|min:6|max:12'
                        ],[
                            'required' => 'The :attribute field is required.',
                            'same' => 'Confirm Password and Password must match'
                        ]);

        $DBUserResult = DB::table('tblDBUser')->where('strLogin',$request->input('strEmail'))->get();   
        $res = json_decode($DBUserResult,true);
        //dd(sizeof($res));

		$displayName = "";
		
		if(is_null($data['strDisplayName'])){
			$displayName = $data['strFirstName'].' '.$data['strLastName'];
		} else {			
			$displayName = $data['strDisplayName'];
		}
		
        if(sizeof($res)==0){
            $add_user = DB::table('tblDBUser')->insert(['strLogin' => $data['strLogin'],  'strPassword' => crypt::encrypt($data['strPassword']), 'strDisplayName' => $displayName,  'intDBRoleID' => 3]);
    		
    		$new_user_id = DB::getPDO()->lastInsertId();
    		
    		$add_user_details = DB::table('tblDBUserDetails')->insert(['intDBUserID' => $new_user_id, 'strFirstName' => $data['strFirstName'], 'strLastName' => $data['strLastName'], 'strEmail' => $data['strEmail'], 'strMobile' => $data['strMobile'], 'strPhone' => $data['strPhone'],
    		'strAddress1' => $data['strAddress1'], 'strAddress2' => $data['strAddress2'], 'strCity' => $data['strCity'], 'strZip' => $data['strZip'], 'intStateID' => $data['intStateID'], 'intCountryID' => $data['intCountryID']]);
	
            Session::put('userEmail', $data['strEmail']);
            Session::put('userID', $new_user_id);
			Session::flash('msg', "Customer Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/new-customer');
			
        } else {
			Session::flash('msg', "Email Already Exist. Please Sign-in with your Email and Password.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/new-customer');
		}	
    }
	
	/**
     *  Customer List Function.
     *
     */
    public function customer_list()
    {
		$data['customer_list'] = DB::table('tblDBUser')->select('*')->where(['intDBRoleID' => 3])->orderBy('intDBUserID', 'DESC')->get();
		//dd($data);
        return view('backend.customer.list-customer', $data);
    }
    
	/**
     *  Export Customer Data Function.
     *
     */
	
	public function export_customer_data()
	{
	    $data['customer_list'] = DB::table('tblDBUser')->select('*')->where(['intDBRoleID' => 3])->orderBy('intDBUserID', 'DESC')->get();
    	//dd($data);					 
        $columnHeader = '';  
        $columnHeader = "Sr NO" . "\t"  . "Name" .  "\t"  . "Email" .  "\t"  . "Mobile" .  "\t"  . "Phone" .  "\t"  . "Website" .  "\t"  . "Address" .  "\t"  . "City" .  "\t"  . "State" .  "\t"  . "Country" .  "\t"  . "DOJ" . "\t"  . "Status" . "\t";  
        $setData = '';  
        $i = 1;
        foreach($data['customer_list'] as $val){ 

        	$srno = $i . "\t";
        	$strName = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strFirstName')->first() ." ". DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strLastName')->first(). "\t";
        	$strEmail = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strEmail')->first(). "\t";
        	$strMobile = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strMobile')->first(). "\t";
        	$strPhone = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strPhone')->first(). "\t";
        	$strWebsite = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strWebsite')->first() . "\t";
        	$strAddress = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strAddress1')->first() ." ". DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('strAddress2')->first(). "\t";
        	$strCity = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('dtCreated')->first(). "\t";
        	$strState = DB::table('tblState')->where('intStateID', DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('intStateID')->first())->pluck('txtName')->first(). "\t";
        	$strCountry = DB::table('tblCountry')->where('intCountryID', DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('intCountryID')->first())->pluck('txtName')->first(). "\t";
	       	$dtDoj = DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('dtCreated')->first(). "\t";
    	    $intStatusID =  DB::table('tblDBUserDetails')->where('intDBUserID', $val->intDBUserID)->pluck('intStatus')->first();
            if($intStatusID ==1){
        	    $intStatus = "Enable \t";
            } else if($intStatusID ==2){
        	    $intStatus = "Disable \t";
            }

        	$setData .= trim($srno.$strName.$strEmail.$strMobile.$strPhone.$strWebsite.$strAddress.$strCity.$strState.$strCountry.$dtDoj.$intStatus) . "\n";  
        $i++;
        }  
        header("Content-type: application/octet-stream");  
        header("Content-Disposition: attachment; filename=KaiIndia_Customer_list_data".strtotime("now").".xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  
          
        return ucwords($columnHeader) . "\n" . $setData . "\n";
	}

	/**
     *  Customer Delete Function.
     *
     */
    public function delete_customer($id)
    {
		$delete_customer = DB::table('tblDBUser')->where(['intDBUserID' => $id])->delete();
		$delete_customerDetails = DB::table('tblDBUserDetails')->where(['intDBUserID' => $id])->delete();
		
		if(!empty($delete_customerDetails)){
			Session::flash('msg', "Customer Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }
}
