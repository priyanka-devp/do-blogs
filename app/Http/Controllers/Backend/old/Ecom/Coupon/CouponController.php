<?php

namespace App\Http\Controllers\Backend\Coupon;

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

class CouponController extends Controller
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
     * New Coupon Form Function.
     *
     */
    public function new_coupon()
    {
		$data['category_list'] = DB::table('tblCategory')->select('*')->where('intParentCategoryID', '<>', 999)->get();
		$data['prdvrnt_list'] = DB::table('tblProductVariant')->select('*')->where('intStatus', 1)->get();
        return view('backend.coupon.new-coupon', $data);
    }

    /**
     * Add Coupon Function.
     *
     */
    public function add_coupon(Request $request)
    {
		//dd($request); 		 
	    $data = $request->input();

		$add_coupon = DB::table('tblCoupons')->insert(['strCouponCode' => $data['strCouponCode'],  'strDescription' => $data['strDescription'], 'strCouponType' => $data['strCouponType'], 'strCouponOn' => $data['strCouponOn'], 'strCouponValue' =>$data['strCouponValue'], 'intLimitPerCoupon' => $data['intLimitPerCoupon'],
		                'intLimitPerUser' => $data['intLimitPerUser'], 'dtCouponExpiry' => date("Y-m-d", strtotime($data['dtCouponExpiry'])), 'intMinimumCartAmt' => $data['intMinimumCartAmt'], 'intMaximumCartAmt' => $data['intMaximumCartAmt'], 'isIndividualOnly' => $data['isIndividualOnly'], 'isSaleOnly' => $data['isSaleOnly'], 'isShippingFree' => $data['isShippingFree'],
                                                      'intStatus' => 1]);
 		$new_coupon_id = DB::getPDO()->lastInsertId();    
 		
  		if(!is_null($request->isCouponCategory)){
		    $catID = $request->isCouponCategory;
    		for($i=0; $i<count($catID); $i++){
    		    $add_coupon_cat = DB::table('tblCouponsPrdCat')->insert(['intCouponID' => $new_coupon_id, 'intCategoryID' => $catID[$i], 'intPrdVariantID' => 0,  'intStatus' => 1]);
    		}
		}
		
		if(!is_null($request->isCouponProduct)){
		    $prdID = $request->isCouponProduct;
    		for($i=0; $i<count($prdID); $i++){
    		    $add_coupon_prd = DB::table('tblCouponsPrdCat')->insert(['intCouponID' => $new_coupon_id, 'intCategoryID' => 0, 'intPrdVariantID' => $prdID[$i],  'intStatus' => 1]);
    		}
		}
		if($add_coupon){
			Session::flash('msg', "Coupon Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/new-coupon');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/new-coupon');
		}
    }
	
	/**
     *  Coupon List Function.
     *
     */
    public function coupon_list()
    {
		$data['coupon_list'] = DB::table('tblCoupons')->select('*')->get();
        return view('backend.coupon.coupon-list', $data);
    }
	
	/**
     *  Coupon Edit Form Function.
     *
     */
    public function edit_coupon($id)
    {
		$data['get_coupon'] = DB::table('tblCoupons')->select('*')->where(['intCouponID' => $id, 'intStatus' => 1])->first();
		$data['category_list'] = DB::table('tblCategory')->select('*')->where('intParentCategoryID', '<>', 999)->get();
		$data['prdvrnt_list'] = DB::table('tblProductVariant')->select('*')->where('intStatus', 1)->get();
        return view('backend.coupon.modify-coupon', $data);
    }
	
	/**
     *  Coupon Delete Function.
     *
     */
    public function delete_coupon($id)
    {
		$delete_coupon = DB::table('tblCoupons')->where('intCouponID', $id)->delete();	
		
		if(!empty($delete_coupon)){
			Session::flash('msg', "Coupon Deleted Successfully!");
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
     * Update Coupon Function.
     *
     */
    public function update_coupon(Request $request)
    {       
		//dd($request->isCouponProduct); 	 
	    $data = $request->input();		
		$update_coupon = DB::table('tblCoupons')->where('intCouponID', $request->couponID)->update(['strCouponCode' => $data['strCouponCode'],  'strDescription' => $data['strDescription'], 'strCouponType' => $data['strCouponType'], 'strCouponOn' => $data['strCouponOn'], 'strCouponValue' =>$data['strCouponValue'], 'intLimitPerCoupon' => $data['intLimitPerCoupon'],
		                'intLimitPerUser' => $data['intLimitPerUser'], 'dtCouponExpiry' => date("Y-m-d", strtotime($data['dtCouponExpiry'])), 'intMinimumCartAmt' => $data['intMinimumCartAmt'], 'intMaximumCartAmt' => $data['intMaximumCartAmt'], 'isIndividualOnly' => $data['isIndividualOnly'], 'isSaleOnly' => $data['isSaleOnly'], 'isShippingFree' => $data['isShippingFree'],
                                                      'intStatus' => 1, 'dtModify'=> date("Y-m-d h:i:s")]);
		
        $delete_coupon_cat  = DB::table('tblCouponsPrdCat')->where(['intCouponID' => $request->couponID])->delete();
        
		if(!is_null($request->isCouponCategory)){
		    $catID = $request->isCouponCategory;
    		for($i=0; $i<count($catID); $i++){
    		    $add_coupon_cat = DB::table('tblCouponsPrdCat')->insert(['intCouponID' => $request->couponID, 'intCategoryID' => $catID[$i], 'intPrdVariantID' => 0,  'intStatus' => 1]);
    		}
		}
		
		if(!is_null($request->isCouponProduct)){
		    $prdID = $request->isCouponProduct;
    		for($i=0; $i<count($prdID); $i++){
    		    $add_coupon_prd = DB::table('tblCouponsPrdCat')->insert(['intCouponID' => $request->couponID, 'intCategoryID' => 0, 'intPrdVariantID' => $prdID[$i],  'intStatus' => 1]);
    		}
		}
        
		if($update_coupon){
			Session::flash('msg', "Coupon Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/edit-coupon/'.$request->couponID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/edit-coupon/'.$request->couponID);
		}
		
    }
}
