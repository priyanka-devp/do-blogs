<?php

namespace App\Http\Controllers\Backend\Lead;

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

class LeadController extends Controller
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
     *  Lead List Function.
     *
     */
    public function lead_list()
    {
		$data['lead_list'] = DB::table('tblContactData')->select('*')->orderBy('intID', 'DESC')->get();
		//dd($data);
        return view('backend.lead.lead-list', $data);
    }
    
	/**
     *  View Lead Function.
     *
     */
    public function view_lead($id)
    {
		$data['view_lead'] = DB::table('tblContactData')->select('*')->where('intID', $id)->first();
        return view('backend.lead.view-lead', $data);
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
     *  Export Lead Data Function.
     *
     */
	
	public function export_lead_data()
	{
	    $data['lead_list'] = DB::table('tblContactData')->select('*')->where(['intStatus' => 1])->orderBy('intID', 'ASC')->get();
	    //dd($data['lead_list']);
        $columnHeader = '';  
        $columnHeader = "Sr NO" . "\t"  . "Name" .  "\t"  . "Email" .  "\t"  . "Phone" .  "\t"  . "Query Type" . "\t"  . "Comments" .  "\t"  . "UTM Source" .  "\t"  . "UTM Medium" .  "\t"  . "UTM Campaign" .  "\t"  . "UTM Term" .  "\t"  . "UTM Content" . "\t";  
        $setData = '';  
        $i = 1;
        
        foreach($data['lead_list'] as $keyld => $vald){ 
            	$srno = $i . "\t";
            	$strName = $vald->strName. "\t";
            	$strEmail = $vald->strEmail. "\t";
            	$strPhone = $vald->strPhone. "\t";
            	$strQueryType = $vald->strQueryType. "\t";
            	$strComments = $vald->strComments. "\t";
            	$utm_source = $vald->utm_source. "\t";
            	$utm_medium = $vald->utm_medium. "\t";
            	$utm_campaign = $vald->utm_campaign. "\t";
            	$utm_term = $vald->utm_term. "\t";
            	$utm_content = $vald->utm_content. "\t";
    
            	$setData .= trim($srno.$strName.$strEmail.$strPhone.$strQueryType.$strComments.$utm_source.$utm_medium.$utm_campaign.$utm_term.$utm_term) . "\n";  
                $i++;
        }
        header("Content-type: application/octet-stream");  
        header("Content-Disposition: attachment; filename=Matrix_Clothing_Lead_data".strtotime("now").".xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  
          
        return ucwords($columnHeader) . "\n" . $setData . "\n";
	}
    
	/**
     *  Customer Delete Function.
     *
     */
    public function delete_lead($id)
    {
		$delete_contactData = DB::table('tblContactData')->where(['intID' => $id])->delete();
		
		if(!empty($delete_contactData)){
			Session::flash('msg', "Lead Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}   
    }
    // public function current_opening()
    // { 
    //     return view('backend.current-opening.current-opening');
    // }
    // public function add_opening(Request $request)
    // { 
	//     $data = $request->input();
		
	// 	$current_opening = DB::table('tblCurrentOpening')->insert(['currentdate' => $data['currentdate'],'currentlocation' => $data['currentlocation'], 'currentparagraph' => $data['currentparagraph']]);
		
		
	// 	if($current_opening){
	// 		Session::flash('msg', "Added Successfully.");
	// 		Session::flash('msgcolor', "green");
	// 		return redirect('/backend/current-opening');
	// 	} else {
	// 		Session::flash('msg', "Something Went Wrong.");
	// 		Session::flash('msgcolor', "red");
	// 		return redirect('/backend/current-opening');
	// 	}
    // }
    public function update_blog_category(Request $request)
    {
	    $data = $request->input();
		$url = "";
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		$update_blog_category = DB::table('tblBlogCategory')->where('intID', $request->bgID)->update(['txtName' => $data['txtName'], 'txtURL' => $url, 'txtCatDsktp' =>$data['txtCatDsktp'], 'intParentCategoryID' => $data['intParentCategoryID'], 
		'txtShortDescription' => $data['txtShortDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		$update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->bgID, 'intPageType' => 4])->update(['txtPageName' => $data['txtName'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($update_blog_category){
			Session::flash('msg', "Blog Category Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/edit-blog-category-form/'.$request->bgID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/edit-blog-category-form/'.$request->bgID);
		}
    }

    // public function opening_list()
    // {
	// 	$data['opening_list'] = DB::table('tblCurrentOpening')->select('*')->get();
    //     return view('backend.current-opening.current-opening', $data);
    // }
} 
