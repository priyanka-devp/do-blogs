<?php

namespace App\Http\Controllers\Frontend\Cart;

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

class CartController extends Controller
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
     * Apply Coupon Function.
     *
     */
    public function add_coupon(Request $request)
    {
        $date = date('Y-m-d');
        $couponData = DB::table('tblCoupons')->where(['strCouponCode' => $request->coupon_code])->get();
        $couponDataSingleRow = DB::table('tblCoupons')->where(['strCouponCode' => $request->coupon_code])->first();

        if($couponData->count()>0){
            
            $coupondate = date('Y-m-d', strtotime($couponData[0]->dtCouponExpiry));
            $couponMinAmount = (int)$couponData[0]->intMinimumCartAmt-1;
            
            if($couponData[0]->intStatus==0){
                Session::flash('cartmsg', "Invalid Coupon code. Please Try Again.");
            } else if($date>$coupondate){
                Session::flash('cartmsg', "Coupon Code Is Expire. Please Try Again.");
            } else if($request->txtSubTotal<$couponMinAmount){
                Session::flash('cartmsg', "Minimum Cart Amount should be " . $couponData[0]->intMinimumCartAmt . " Rupees. Then Coupon apply");
            } else {
                session()->put('couponData', $couponDataSingleRow);
                Session::flash('cartmsg', "Coupon Applied");
            }
            
			Session::flash('msgcolor', "green");
			return redirect('/cart/view');
        } else {
            Session::flash('cartmsg', "Invalid Coupon code. Please Try Again.");
			Session::flash('msgcolor', "green");
			return redirect('/cart/view');
        }
    }
    
    /**
     * View cart Function.
     *
     */
    public function view_cart()
    {
        $data['cart'] = session()->get('cart');
        $data['taxRules'] = DB::table('tblTaxRules')->first();
		//dd(session::get("totalQty"));
		return view('frontend.cart.cart', $data);
    }
    
    /**
     * Add to cart Function.
     *
     */
    public function add_item_cart(Request $request)
    {
	    $data = $request->input();
	    //$data['prdVrntID']
        
        if(!is_null(Session::get("userIDFront"))){
            $userID = Session::get("userIDFront") ;
        } else {
            $userID = 0;
        }
        
        $curSession = Session::getId();
        
        if(!is_null(session()->get('cart'))){
            $cart = session()->get('cart');
        } else {
            $cart = 0;
        }
        
        if(!is_null(Session::get("totalQty"))){
            $totalQty = Session::get("totalQty");
        } else {
            $totalQty = 0;
        }
        
        if(isset($data['prdSingleQty'])){				
        	$qty = $data['prdSingleQty'];
        } else {
        	$qty = 1;
        }
        
        if(isset($data['iswishlist'])){				
        	$iswishlist = $data['iswishlist'];
        } else {
        	$iswishlist = 0;
        }
        
    	if(!is_null(Session::get("new_cart_id"))){
            $new_cart_id = Session::get("new_cart_id");
        } else {
    		$add_to_cart = DB::table('tblCart')->insert(['intDBUserID' => $userID,  'strSessionID' => $curSession, 'strToken' => crypt::encrypt(now()),  'intStatus' => 1]);						
    		$new_cart_id = DB::getPDO()->lastInsertId();
    	    session()->put('new_cart_id', $new_cart_id);
        }
            
        $currentStock = DB::table('tblProductVariant')->where('intID', $data['prdVrntID'])->pluck('intQuantity')->first(); 
        
        if($qty>$currentStock){
            if($currentStock>0){
        	    Session::flash('msg', "Couldn't add item to the shopping basket. The most you might buy $currentStock.");
            } else {
        	    Session::flash('msg', "Sorry, This item is out of stock.");
            }
        	Session::flash('msgcolor', "green");
        	return redirect()->back();
        }
        
        // if cart is empty then this the first product
        if(!$cart) {
        	$cart = [
        			$data['prdVrntID'] => [
        				"quantity" => $qty
        			]
        	];
        	$totalQty += $qty;
        	session()->put('cart', $cart);
        	session()->put('totalQty', $totalQty);
        	
            if($userID>0){	
            	if($iswishlist){
            		$delete_item_wishlist = DB::table('tblWishlist')->where(['intDBUserID' => $userID, 'intPrdVariantID' => $data['prdVrntID']])->delete();
            		$wishlistCount = DB::table('tblWishlist')->where(['intDBUserID' => $userID])->get();
            		$wishlistItem = $wishlistCount->count();
            		session()->put('wishlistItem', $wishlistItem);
            	}							
            }
    		$add_cart_details = DB::table('tblCartProducts')->insert(['intCartID' => $new_cart_id, 'intPrdVariantID' =>$data['prdVrntID'], 'intQuantity' => $qty,  'intStatus' => 1]);	
        	Session::flash('msg', "Product Added in Cart Successfully.");
        	Session::flash('msgcolor', "green");
        	return redirect()->back();
        }
        
        // if cart not empty then check if this product exist then increment quantity
        if(isset($cart[$data['prdVrntID']])) {
        	$cart[$data['prdVrntID']]['quantity']+= $qty;
        	$totalQty += $qty;
        	session()->put('totalQty', $totalQty);
        	session()->put('cart', $cart);		
        	
            if($userID>0){	
            	if($iswishlist){
            		$delete_item_wishlist = DB::table('tblWishlist')->where(['intDBUserID' => $userID, 'intPrdVariantID' => $data['prdVrntID']])->delete();
            		$wishlistCount = DB::table('tblWishlist')->where(['intDBUserID' => $userID])->get();
            		$wishlistItem = $wishlistCount->count();
            		session()->put('wishlistItem', $wishlistItem);
            	}				
        	}
            $add_cart_details = DB::table('tblCartProducts')->where(['intCartID'=>$new_cart_id, 'intPrdVariantID'=>$data['prdVrntID']])->update(['intQuantity' => $totalQty, 'dtModify'=> date("Y-m-d h:i:s")]);	
        	
        	Session::flash('msg', "Product Added in Cart Successfully.");
        	Session::flash('msgcolor', "green");
        	return redirect()->back();
        }
        // if item not exist in cart then add to cart with quantity = 1
        $cart[$data['prdVrntID']] = [
        	"quantity" => $qty
        ];
        $totalQty += $qty;
        session()->put('totalQty', $totalQty);
        session()->put('cart', $cart);
					
        if($userID>0){	
        	if($iswishlist){
        		$delete_item_wishlist = DB::table('tblWishlist')->where(['intDBUserID' => $userID, 'intPrdVariantID' => $data['prdVrntID']])->delete();
        		$wishlistCount = DB::table('tblWishlist')->where(['intDBUserID' => $userID])->get();
        		$wishlistItem = $wishlistCount->count();
        		session()->put('wishlistItem', $wishlistItem);
        	}				
    	}
		$add_cart_details = DB::table('tblCartProducts')->insert(['intCartID' => $new_cart_id, 'intPrdVariantID' =>$data['prdVrntID'], 'intQuantity' => $qty,  'intStatus' => 1]);	
		
		if($cart){
        	Session::flash('msg', "Product Added in Cart Successfully.");
			Session::flash('msgcolor', "green");
		    return redirect()->back();
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
		    return redirect()->back();
		}
	
    }

    /**
     * Update cart Function.
     *
     */
    public function update_cart(Request $request)
    {	
		$data = $request->input();
				 
		$totalQty = 0;
		
		foreach($data['cartPrdID'] as $key => $val){
				$cart[$val] = [
				"quantity" => $data['numCartQty'][$key]
				];
				$totalQty += $data['numCartQty'][$key];
		}
		
		session()->put('totalQty', $totalQty);
        session()->put('cart', $cart);
        Session::forget('couponData');
        
		if($cart){
			Session::flash('msg', "Cart Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/cart/view');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/cart/view');
		}
    }

    /**
     * Remove cart Function.
     *
     */
    public function remove_cart($id)
    {	
        $cart = session()->get('cart');
        $count = count($cart);

        if(!is_null(Session::get("totalQty"))){
            $totalQty = Session::get("totalQty");
        } else {
            $totalQty = 0;
        }
        
		foreach ($cart as $key => $row){
			if ($key == $id)
			{
				unset($cart[$key]);
				$totalQty -= $row['quantity'];
			}			
		}
		
		//dd($totalQty);
		session()->put('totalQty', $totalQty);
		session()->put('cart', $cart);
        Session::forget('couponData');
		
		if (count(session()->get('cart')) > 0)
		{
			Session::flash('msg', "Item is removed from your cart !");
			Session::flash('msgcolor', "green");
			return redirect('/cart/view');
		}
		else
		{
			Session::flash('msg', "Your cart is now empty !");
			Session::flash('msgcolor', "green");
			return redirect('/cart/view');
		}
		
    }
}
