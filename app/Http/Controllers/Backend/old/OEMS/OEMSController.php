<?php

namespace App\Http\Controllers\Backend\OEMS;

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

class OEMSController extends Controller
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
     * Index Function.
     *
     */
    public function index()
    {
        //return view('home');
    }

    /**
     * New Oems Form Function.
     *
     */
    public function new_oems()
    {		
        return view('backend.oems.new-oems');
    }

    /**
     * Add Oems Banner Function.
     *
     */
    public function add_oems_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/oems/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Oems List Function.
     *
     */
    public function oems_list()
    {
		$data['oems_list'] = DB::table('tblOEMSPages')->select('*')->where(['intOEMType'=>1])->get();
        return view('backend.oems.oems-list', $data);
    }

    /**
     * Add Oems Function.
     *
     */
    public function add_oems(Request $request)
    { 
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
		$add_oems = DB::table('tblOEMSPages')->insert(['intOEMType'=>1, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus']]);
		
		$new_oems_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_oems_id, 'intPageType' => 7, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_oems){
			Session::flash('msg', "Oems Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-oems');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-oems');
		}
    }
	
	/**
     *  Oems Edit Form Function.
     *
     */
    public function edit_oems($id)
    {
		$data['oems_data'] = DB::table('tblOEMSPages')->select('*')->where(['intID'=>$id])->first();
		$data['oems_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>7,'intPageID'=>$id])->first();
        return view('backend.oems.modify-oems', $data);
    }
	
	/**
     *  Oems Delete Function.
     *
     */
    public function delete_oems($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 7])->delete();
		$delete_oems = DB::table('tblOEMSPages')->where('intID', $id)->delete();
		
		if(!empty($delete_oems)){
			Session::flash('msg', "Oems Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }

    /**
     * Update Oems Function.
     *
     */
    public function update_oems(Request $request)
    {
	    $data = $request->input();
	    
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
	    //dd($bannerUrl);
				
		$update_oems = DB::table('tblOEMSPages')->where('intID', $request->annID)->update(['intOEMType'=>1,'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 7])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_oems){
			Session::flash('msg', "Oems Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-oems/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-oems/'.$request->annID);
		}
    }
	
    /**
     * New mandated reporting Form Function.
     *
     */
    public function new_mandated_reporting()
    {		
        return view('backend.oems.new-mandated-reporting');
    }


	/**
     *  mandated reporting List Function.
     *
     */
    public function mandated_reporting_list()
    {
		$data['mandated_reporting_list'] = DB::table('tblOEMSPages')->select('*')->where(['intOEMType'=>2])->get();
        return view('backend.oems.mandated-reporting-list', $data);
    }

    /**
     * Add mandated reporting Function.
     *
     */
    public function add_mandated_reporting(Request $request)
    { 
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
		$add_oems = DB::table('tblOEMSPages')->insert(['intOEMType'=>2, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus']]);
		
		$new_oems_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_oems_id, 'intPageType' => 7, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_oems){
			Session::flash('msg', "Mandated Reporting Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-mandated-reporting');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-mandated-reporting');
		}
    }
	
	/**
     *  mandated reporting Edit Form Function.
     *
     */
    public function edit_mandated_reporting($id)
    {
		$data['mandated_reporting_data'] = DB::table('tblOEMSPages')->select('*')->where(['intID'=>$id])->first();
		$data['mandated_reporting_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>7,'intPageID'=>$id])->first();
        return view('backend.oems.modify-mandated-reporting', $data);
    }
	
	/**
     *  mandated reporting Delete Function.
     *
     */
    public function delete_mandated_reporting($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 7])->delete();
		$delete_oems = DB::table('tblOEMSPages')->where('intID', $id)->delete();
		
		if(!empty($delete_oems)){
			Session::flash('msg', "Mandated Reporting Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }

    /**
     * Update mandated reporting Function.
     *
     */
    public function update_mandated_reporting(Request $request)
    {
	    $data = $request->input();
	    
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
	    //dd($bannerUrl);
				
		$update_oems = DB::table('tblOEMSPages')->where('intID', $request->annID)->update(['intOEMType'=>2,'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 7])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_oems){
			Session::flash('msg', "Mandated Reporting Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-mandated-reporting/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-mandated-reporting/'.$request->annID);
		}
    }
    
    /**
     * New Quality Assurance Form Function.
     *
     */
    public function new_quality_assurance()
    {		
        return view('backend.oems.new-quality-assurance');
    }


	/**
     *  Quality Assurance List Function.
     *
     */
    public function quality_assurance_list()
    {
		$data['quality_assurance_list'] = DB::table('tblOEMSPages')->select('*')->where(['intOEMType'=>3])->get();
        return view('backend.oems.quality-assurance-list', $data);
    }

    /**
     * Add Quality Assurance Function.
     *
     */
    public function add_quality_assurance(Request $request)
    { 
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
		$add_oems = DB::table('tblOEMSPages')->insert(['intOEMType'=>3, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus']]);
		
		$new_oems_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_oems_id, 'intPageType' => 7, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_oems){
			Session::flash('msg', "Quality Assurance Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-quality-assurance');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-quality-assurance');
		}
    }
	
	/**
     *  Quality Assurance Edit Form Function.
     *
     */
    public function edit_quality_assurance($id)
    {
		$data['quality_assurance_data'] = DB::table('tblOEMSPages')->select('*')->where(['intID'=>$id])->first();
		$data['quality_assurance_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>7,'intPageID'=>$id])->first();
        return view('backend.oems.modify-quality-assurance', $data);
    }
	
	/**
     *  Quality Assurance Delete Function.
     *
     */
    public function delete_quality_assurance($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 7])->delete();
		$delete_oems = DB::table('tblOEMSPages')->where('intID', $id)->delete();
		
		if(!empty($delete_oems)){
			Session::flash('msg', "Quality Assurance Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }

    /**
     * Update Quality Assurance Function.
     *
     */
    public function update_quality_assurance(Request $request)
    {
	    $data = $request->input();
	    
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
	    //dd($bannerUrl);
				
		$update_oems = DB::table('tblOEMSPages')->where('intID', $request->annID)->update(['intOEMType'=>3,'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 7])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_oems){
			Session::flash('msg', "Quality Assurance Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-quality-assurance/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-quality-assurance/'.$request->annID);
		}
    }
    
    
    /**
     * New State EMS Protocols Form Function.
     *
     */
    public function new_ems_protocols()
    {		
        return view('backend.oems.new-ems-protocols');
    }


	/**
     *  State EMS Protocols List Function.
     *
     */
    public function ems_protocols_list()
    {
		$data['ems_protocols_list'] = DB::table('tblOEMSPages')->select('*')->where(['intOEMType'=>4])->get();
        return view('backend.oems.ems-protocols-list', $data);
    }

    /**
     * Add State EMS Protocols Function.
     *
     */
    public function add_ems_protocols(Request $request)
    { 
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
		$add_oems = DB::table('tblOEMSPages')->insert(['intOEMType'=>4, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus']]);
		
		$new_oems_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_oems_id, 'intPageType' => 7, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_oems){
			Session::flash('msg', "State EMS Protocols Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-ems-protocols');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-ems-protocols');
		}
    }
	
	/**
     *  State EMS Protocols Edit Form Function.
     *
     */
    public function edit_ems_protocols($id)
    {
		$data['ems_protocols_data'] = DB::table('tblOEMSPages')->select('*')->where(['intID'=>$id])->first();
		$data['ems_protocols_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>7,'intPageID'=>$id])->first();
        return view('backend.oems.modify-ems-protocols', $data);
    }
	
	/**
     *  State EMS Protocols Delete Function.
     *
     */
    public function delete_ems_protocols($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 7])->delete();
		$delete_oems = DB::table('tblOEMSPages')->where('intID', $id)->delete();
		
		if(!empty($delete_oems)){
			Session::flash('msg', "State EMS Protocols Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }

    /**
     * Update State EMS Protocols Function.
     *
     */
    public function update_ems_protocols(Request $request)
    {
	    $data = $request->input();
	    
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
				
		$update_oems = DB::table('tblOEMSPages')->where('intID', $request->annID)->update(['intOEMType'=>4,'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 7])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_oems){
			Session::flash('msg', "State EMS Protocols Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-ems-protocols/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-ems-protocols/'.$request->annID);
		}
    }
    
    /**
     * New National Info Form Function.
     *
     */
    public function new_national_info()
    {		
        return view('backend.oems.new-national-info');
    }


	/**
     *  National Info List Function.
     *
     */
    public function national_info_list()
    {
		$data['national_info_list'] = DB::table('tblOEMSPages')->select('*')->where(['intOEMType'=>5])->get();
        return view('backend.oems.national-info-list', $data);
    }

    /**
     * Add National Info Function.
     *
     */
    public function add_national_info(Request $request)
    { 
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
		$add_oems = DB::table('tblOEMSPages')->insert(['intOEMType'=>5, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus']]);
		
		$new_oems_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_oems_id, 'intPageType' => 7, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_oems){
			Session::flash('msg', "National Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-national-info');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-national-info');
		}
    }
	
	/**
     *  National Info Edit Form Function.
     *
     */
    public function edit_national_info($id)
    {
		$data['national_info_data'] = DB::table('tblOEMSPages')->select('*')->where(['intID'=>$id])->first();
		$data['national_info_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>7,'intPageID'=>$id])->first();
        return view('backend.oems.modify-national-info', $data);
    }
	
	/**
     *  National Info Delete Function.
     *
     */
    public function delete_national_info($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 7])->delete();
		$delete_oems = DB::table('tblOEMSPages')->where('intID', $id)->delete();
		
		if(!empty($delete_oems)){
			Session::flash('msg', "National Info Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }

    /**
     * Update National Info Function.
     *
     */
    public function update_national_info(Request $request)
    {
	    $data = $request->input();
	    
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
				
		$update_oems = DB::table('tblOEMSPages')->where('intID', $request->annID)->update(['intOEMType'=>5,'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strUrl' => $url, 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 7])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_oems){
			Session::flash('msg', "National Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-national-info/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-national-info/'.$request->annID);
		}
    }
}