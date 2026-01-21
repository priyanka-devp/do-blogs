<?php

namespace App\Http\Controllers\Backend\Setting;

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

class SettingController extends Controller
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
     * Manage Tax Function.
     *
     */
    public function manage_tax()
    {
        $data['taxSetting'] = DB::table('tblTaxRules')->select('*')->where(array('intStatus' => 1))->first();
        return view('backend.setting.manage-tax', $data);
    }

    /**
     * Update Tax Rules Function.
     *
     */
    public function add_tax(Request $request)
    {	
		$data = $request->input();
        //dd($data);
        $update_tax_calculation = DB::table('tblTaxRules')->where(array('intID' => 1))->update(['intCGST' => $data['intCGST'], 'intIGST' => $data['intIGST'], 'isShpmntExcInc' => $data['isShpmntExcInc'], 'isTaxExcIncPrdPrice' => $data['isTaxExcIncPrdPrice'], 'dtModify'=> date("Y-m-d h:i:s")]);
         
		if($update_tax_calculation){
			Session::flash('msg', "Data Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/manage-tax');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/manage-tax');
		}
    }

    /**
     * Manage Shipping Function.
     *
     */
    public function manage_shipping()
    {		
        return view('backend.setting.manage-shipping');
    }

    /**
     * Update Cancellation policy Function.
     *
     */
    public function update_cancellation_policy(Request $request)
    {	
		$data = $request->input();
        
        $url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 1, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 11, 'intPageType' => 1))->first();
        
        $update_policyCancellation = DB::table('tblConfigSetting')->where(array('intType' => 1, 'intConfigCategoryID' => 1003))->update(['strFieldValue' => $data['strDescription'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_policyCancellationSEO = DB::table('tblPageSeoDetails')->where(array('intPageID' => 11, 'intPageType' => 1))->update(['txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
        
		if($update_policyCancellation){
			Session::flash('msg', "Data Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/cancellation-policy');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/cancellation-policy');
		}
    }

    /**
     * New Terms & Conditions Function.
     *
     */
    public function terms_conditions()
    {		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 2, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 12, 'intPageType' => 1))->first();
        return view('backend.cms.terms-conditions', $data);
    }

    /**
     * Update Terms & Conditions Function.
     *
     */
    public function update_terms_conditions(Request $request)
    {	
		$data = $request->input();
        
        $url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 2, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 12, 'intPageType' => 1))->first();
        
        $update_policyCancellation = DB::table('tblConfigSetting')->where(array('intType' => 2, 'intConfigCategoryID' => 1003))->update(['strFieldValue' => $data['strDescription'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_policyCancellationSEO = DB::table('tblPageSeoDetails')->where(array('intPageID' => 12, 'intPageType' => 1))->update(['txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
        
		if($update_policyCancellation){
			Session::flash('msg', "Data Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/terms-conditions');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/terms-conditions');
		}
    }


    /**
     * New Privacy policy Function.
     *
     */
    public function privacy_policy()
    {		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 3, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 13, 'intPageType' => 1))->first();
        return view('backend.cms.privacy-policy', $data);
    }

    /**
     * Update Privacy policy Function.
     *
     */
    public function update_privacy_policy(Request $request)
    {	
		$data = $request->input();
        
        $url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 3, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 13, 'intPageType' => 1))->first();
        
        $update_policyCancellation = DB::table('tblConfigSetting')->where(array('intType' => 3, 'intConfigCategoryID' => 1003))->update(['strFieldValue' => $data['strDescription'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_policyCancellationSEO = DB::table('tblPageSeoDetails')->where(array('intPageID' => 13, 'intPageType' => 1))->update(['txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
        
		if($update_policyCancellation){
			Session::flash('msg', "Data Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/privacy-policy');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/privacy-policy');
		}
    }
    

    /**
     * New Return Policy Function.
     *
     */
    public function return_policy()
    {		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 5, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 15, 'intPageType' => 1))->first();
        return view('backend.cms.return-policy', $data);
    }

    /**
     * Update Return Policy Function.
     *
     */
    public function update_return_policy(Request $request)
    {	
		$data = $request->input();
        
        $url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 5, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 15, 'intPageType' => 1))->first();
        
        $update_policyCancellation = DB::table('tblConfigSetting')->where(array('intType' => 5, 'intConfigCategoryID' => 1003))->update(['strFieldValue' => $data['strDescription'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_policyCancellationSEO = DB::table('tblPageSeoDetails')->where(array('intPageID' => 15, 'intPageType' => 1))->update(['txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
        
		if($update_policyCancellation){
			Session::flash('msg', "Data Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/return-policy');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/return-policy');
		}
    }
    

    /**
     * New Shipping & Payment Function.
     *
     */
    public function shipping_payment()
    {		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 4, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 14, 'intPageType' => 1))->first();
        return view('backend.cms.shipping-payment', $data);
    }

    /**
     * Update Shipping & Payment Function.
     *
     */
    public function update_shipping_payment(Request $request)
    {	
		$data = $request->input();
        
        $url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
        $data['policyCancellation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 4, 'intConfigCategoryID' => 1003))->first();
        $data['policyCancellationSEO'] = DB::table('tblPageSeoDetails')->select('*')->where(array('intPageID' => 14, 'intPageType' => 1))->first();
        
        $update_policyCancellation = DB::table('tblConfigSetting')->where(array('intType' => 4, 'intConfigCategoryID' => 1003))->update(['strFieldValue' => $data['strDescription'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_policyCancellationSEO = DB::table('tblPageSeoDetails')->where(array('intPageID' => 14, 'intPageType' => 1))->update(['txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
        
		if($update_policyCancellation){
			Session::flash('msg', "Data Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/shipping-payment');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/shipping-payment');
		}
    }    
    

}
