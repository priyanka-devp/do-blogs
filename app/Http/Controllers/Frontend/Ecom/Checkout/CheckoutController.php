<?php

namespace App\Http\Controllers\Frontend\Checkout;

use App\Http\Controllers\Controller;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Crypt;
//use Illuminate\Support\Facades\Input;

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
//use Input as Input;
use Redirect;

use Razorpay\Api\Api;

class CheckoutController extends Controller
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
    public function index(Request $request)
    {        
		$data['cart'] = session()->get('cart');
	//	dd($data['cart']);
		if(Session::get("userEmailFront") != false && !empty(Session::get('userEmailFront'))) {
			$id = Session::get("userIDFront");
			$data['userData'] = DB::table('tblDBUserDetails')->select('*')->where(array('intDBUserID'=> $id))->first();				
        }
		
		$data['country'] = DB::table('tblCountry')->select('*')->get();
		$data['state'] = DB::table('tblState')->select('*')->where(array('intCountryID'=> 1))->get();
		$data['coupon'] = session()->get('couponData');
        $data['taxRules'] = DB::table('tblTaxRules')->first();
        return view('frontend.checkout.check-out', $data);
    }
	
    /**
     * View cart Function.
     *
     */
    public function payment($id,$qty,$orderID)
    {
		$data['cartData'] = DB::table('tblCheckout')->select('*')->where(array('intID'=> $id, 'intStatus'=>1))->first();
		//dd($data['cartData']);
		$data['qty'] = $qty;		
		$data['orderID'] = $orderID;
        return view('frontend.checkout.payment', $data);
	}
	
    /**
     * Save Order Function.
     *
     */
    public function order_process($id,$qty,$orderID, Request $request)
    {		
        date_default_timezone_set('Asia/Kolkata');
	    $cartData = DB::table('tblCheckout')->select('*')->where(array('intID'=> $id, 'intStatus'=>1))->first();
		$cartDataDetails = DB::table('tblCheckoutDetails')->select('*')->where(array('intCheckoutID'=> $id, 'intStatus'=>1))->get();

        //Input items of form
        $input = $request->all();
        $paymentType = $request->intPaymentType;
        //dd($input);
        //get API Configuration 
        $api = new Api(config('custom.razor_key'), config('custom.razor_secret'));

         //Fetch payment information by razorpay_payment_id
        /*
        $payment = $api->payment->fetch($input['razorpay_payment_id']);
        if(count($input)  && !empty($input['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>$payment['amount'])); 

            } catch (\Exception $e) {
                return  $e->getMessage();
                \Session::put('error',$e->getMessage());
                return redirect()->back();
            }
            
        	//Set Session Variable for OrderNo and Total Amount
            Session::put('transactionId', $payment->id);
            Session::put('totalAmt', $cartData->strGrossValue);
            Session::put('prdName', "");
            
    		$add_payment_details = DB::table('tblPaymentDetails')->insert(['intOrderID' => $orderID, 'intModeID' => 1, 'strMode' => 'Intenet Banking', 'strPaymentID' => $payment->id, 'strAmount' => $cartData->strGrossValue, 'intStatus' => 1]);
		
    		$new_payment_id = DB::getPDO()->lastInsertId();
    		
			$update_order = DB::table('tblOrder')->where('intID', $orderID)->update(['intPaymentID' => $new_payment_id, 'intStatus' => 1, 'dtModify'=> date("Y-m-d h:i:s")]);
        } else {
			$update_order = DB::table('tblOrder')->where('intID', $orderID)->update(['intStatus' => 2, 'dtModify'=> date("Y-m-d h:i:s")]);
            
        }
        */
        if($paymentType==1){
            	//Set Session Variable for OrderNo and Total Amount
                
        		$add_payment_details = DB::table('tblPaymentDetails')->insert(['intOrderID' => $orderID, 'intModeID' => 1, 'strMode' => 'COD', 'strPaymentID' => "cod", 'strAmount' => $cartData->strGrossValue, 'intStatus' => 1]);
    		
        		$new_payment_id = DB::getPDO()->lastInsertId();
        		
    			$update_order = DB::table('tblOrder')->where('intID', $orderID)->update(['intPaymentID' => $new_payment_id, 'intStatus' => 1, 'dtModify'=> date("Y-m-d h:i:s")]);
    			
                Session::put('transactionId', "cod");
                Session::put('totalAmt', $cartData->strGrossValue);
                Session::put('prdName', "");
        } elseif ($paymentType==2){
              
            if(count($input)  && !empty($input['razorpay_payment_id'])) {
                try {
                    $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>$payment['amount'])); 
    
                } catch (\Exception $e) {
                    return  $e->getMessage();
                    \Session::put('error',$e->getMessage());
                    return redirect()->back();
                }
                
            	//Set Session Variable for OrderNo and Total Amount
                Session::put('transactionId', $payment->id);
                Session::put('totalAmt', $cartData->strGrossValue);
                Session::put('prdName', "");
                
        		$add_payment_details = DB::table('tblPaymentDetails')->insert(['intOrderID' => $orderID, 'intModeID' => 2, 'strMode' => 'Intenet Banking', 'strPaymentID' => $payment->id, 'strAmount' => $cartData->strGrossValue, 'intStatus' => 1]);
    		
        		$new_payment_id = DB::getPDO()->lastInsertId();
        		
    			$update_order = DB::table('tblOrder')->where('intID', $orderID)->update(['intPaymentID' => $new_payment_id, 'intStatus' => 1, 'dtModify'=> date("Y-m-d h:i:s")]);
            }   
            
        } else {
			$update_order = DB::table('tblOrder')->where('intID', $orderID)->update(['intStatus' => 2, 'dtModify'=> date("Y-m-d h:i:s")]);
        }
        
	    $orderData = DB::table('tblOrder')->select('*')->where(array('intID'=> $orderID))->first();
        $CustomerMaildata = array('cartData'=>$cartData, 'cartDataDetails'=>$cartDataDetails, 'orderData'=>$orderData);
                
        /*$mailInfo  = [
            'fromEmail' => 'anil@digitalobsession.in', 
            'subject'   => 'Identerprises: New Order # '.$orderData->strOrderID,
            'toEmail'   => $orderData->strEmail,
            'ccEmail'   => ['pradeep.k@digitalobsession.in']
        ];
        
        Mail::send('frontend.mail-template.order-confirmation-customer', $CustomerMaildata, function($message) use ($mailInfo){
         $message->to($mailInfo['toEmail'], 'Customer')->subject($mailInfo['subject']);
         $message->cc($mailInfo['ccEmail'], 'Kai Manufacturing India Pvt. Ltd.');
         $message->from($mailInfo['fromEmail'], 'Kai Manufacturing India Pvt. Ltd.');
        });
        */
		if($update_order){
        	Session::forget('cart');
        	Session::forget('totalQty');
        	Session::forget('couponData');
				
			Session::flash('msg', "Payment successful, your order will be despatched in the next 48 hours.");
			Session::flash('msgcolor', "green");
			return redirect('/thankyou');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/thankyou');
		}
	}	

	
    /**
     * save cart Function.
     *
     */
    public function save(Request $request)
    {	
		$data = $request->input();
		date_default_timezone_set('Asia/Kolkata');
		
		//dd($data);
		
		if($data['intCouponID']>0){
		    $intCouponID = $data['intCouponID'];
		} else {
		    $intCouponID = null;
		}
		
		if($data['strCouponValue']>0){
		    $strCouponValue = $data['strCouponValue'];
		} else {
		    $strCouponValue = null;
		}
		
		if($data['strCouponCode']!="notexist"){
		    $strCouponCode = $data['strCouponCode'];
		} else {
		    $strCouponCode = null;
		}
		
		if(Session::get("userID") == false && empty(Session::get('userID'))) {
    		$userId = 0;
        } else {
			$userId = Session::get("userID");
		}
		
	    $startNo = DB::table('tblOrder')->select('*')->max('intID')+1;
	    
        if($startNo<10){
            $orderSerialNo = 'KAI/Online/00000'.$startNo;
        } else if($startNo<100){
            $orderSerialNo = 'KAI/Online/0000'.$startNo;
        } else if($startNo<1000){
            $orderSerialNo = 'KAI/Online/000'.$startNo;
        } else if($startNo<10000){
            $orderSerialNo = 'KAI/Online/00'.$startNo;
        } else if($startNo<100000){
            $orderSerialNo = 'KAI/Online/0'.$startNo;
        } else if($startNo<1000000){
            $orderSerialNo = 'KAI/Online/'.$startNo;
        } 
        
		$totalQty = 0;
		
		$grossValueBeforeTax = (floatval($data['chkSubTotal'])-floatval($strCouponValue));
		$grossValueAfterTax = $grossValueBeforeTax + (floatval($data['chkTaxCGST'])+floatval($data['chkTaxIGST']));
		
		$add_to_checkout = DB::table('tblCheckout')->insert(['strFirstName' => $data['chkCustFirstName'], 'strLastName' => $data['chkCustLastName'], 'strEmail' => $data['chkCustEmail'], 'strPhone' => $data['chkCustPhone'], 'strAddress1' => $data['chkCustAddress1'], 'strAddress2' => $data['chkCustAddress2'], 'strCity' => $data['chkCustCity'], 'intState' => $data['chkCustState'], 'strZip' => $data['chkCustZip'], 'strNetValue' => $data['chkSubTotal'], 'strTaxCGST' => $data['chkTaxCGST'], 'strTaxIGST' => $data['chkTaxIGST'], 'strGrossValue' => $grossValueAfterTax, 'intCouponID' => $intCouponID, 'strCouponValue' => $strCouponValue, 'strCouponCode' => $strCouponCode,  'intStatus' => 1]);
		$new_checkout_id = DB::getPDO()->lastInsertId();
		
        $add_to_order = DB::table('tblOrder')->insert(['strOrderID' => $orderSerialNo, 'intDBUserID' => $userId, 'intTotalQuantity' => 0, 'strFirstName' => $data['chkCustFirstName'], 'strLastName' => $data['chkCustLastName'], 'strEmail' => $data['chkCustEmail'], 'strPhone' => $data['chkCustPhone'], 'strAddress1' => $data['chkCustAddress1'], 'strAddress2' => $data['chkCustAddress2'], 'strCity' => $data['chkCustCity'], 'intState' => $data['chkCustState'], 'strZip' => $data['chkCustZip'], 'strNetValue' => $data['chkSubTotal'], 'strTaxCGST' => $data['chkTaxCGST'], 'strTaxIGST' => $data['chkTaxIGST'], 'strGrossValue' =>  $grossValueAfterTax, 'intCouponID' => $intCouponID, 'strCouponValue' => $strCouponValue, 'strCouponCode' => $strCouponCode,  'intStatus' => 2]);
		$new_order_id = DB::getPDO()->lastInsertId();
		
		$cart = session()->get('cart');
		foreach ($cart as $key => $row){
			$qty = $row['quantity'];
			
			$totalQty += $qty;
			$cartData = DB::table('tblProductVariant')->select('*')->where(array('intID'=> $key, 'intStatus'=>1))->first();
			$add_checkout_details = DB::table('tblCheckoutDetails')->insert(['intCheckoutID' => $new_checkout_id, 'intPrdVariantID' => $cartData->intID, 'intQuantity' => $qty, 'strMRP' => $cartData->strMRP, 'strCartMRP' => ((int)$cartData->strMRP*(int)$qty), 'strDiscountedPrice' => $cartData->strDiscountedPrice, 'strCartDiscountedPrice' => ((int)$cartData->strDiscountedPrice*(int)$qty),  'intStatus' => 1]);
			$add_to_order_details = DB::table('tblOrderDetails')->insert(['intOrderID' => $new_order_id , 'intPrdVariantID' => $cartData->intID, 'intQuantity' => $qty, 'strMRP' => $cartData->strMRP, 'strCartMRP' => ((int)$cartData->strMRP*(int)$qty), 'strDiscountedPrice' => $cartData->strDiscountedPrice, 'strCartDiscountedPrice' => ((int)$cartData->strDiscountedPrice*(int)$qty),  'intStatus' => 1]);
			
		    //Remaining Stock = Total stock from DB - Product Qty
		    $currentStock = DB::table('tblProductVariant')->where('intID', $cartData->intID)->pluck('intQuantity')->first(); 
		    $remainingStock = $currentStock - $qty;
		    $update_product_data = DB::table('tblProductVariant')->where('intID', $cartData->intID)->update(['intQuantity' => $remainingStock, 'dtModify'=> date("Y-m-d h:i:s")]);
		}
		
		$update_order = DB::table('tblOrder')->where('intID', $new_order_id)->update(['intTotalQuantity' => $totalQty, 'dtModify'=> date("Y-m-d h:i:s")]);
    	//Session::forget('cart');
    	//Session::forget('totalQty');
				
		if($add_checkout_details && $add_to_order){
		    
        	Session::forget('cart');
        	Session::forget('totalQty');
        	Session::forget('couponData');
        	
			Session::flash('msg', "Order Placed Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/payment/'.$new_checkout_id.'/'.$totalQty.'/'.$new_order_id);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/payment/'.$new_checkout_id.'/'.$totalQty.'/'.$new_order_id);
		}
	}
		
    /**
     * edit check-out Function.
     *
     */
    public function edit($id,$qty,$orderID)
    {	
		$data['checkoutData'] = DB::table('tblCheckout')->select('*')->where(array('intID'=> $id, 'intStatus'=>1))->first();
		$data['checkoutDetailsData'] = DB::table('tblCheckoutDetails')->select('*')->where(array('intCheckoutID'=> $id, 'intStatus'=>1))->get();

		session()->put('totalQty', $qty);
		$data['country'] = DB::table('tblCountry')->select('*')->get();
		$data['state'] = DB::table('tblState')->select('*')->where(array('intCountryID'=> 1))->get();
		$data['orderID'] = $orderID;
        $data['taxRules'] = DB::table('tblTaxRules')->first();
        return view('frontend.checkout.check-out-modify', $data);
	}
		
    /**
     * update cart Function.
     *
     */
    public function update(Request $request)
    {	
		$data = $request->input();
		$cart = session()->get('cart');
		//dd($data);
		
		if($data['intCouponID']>0){
		    $intCouponID = $data['intCouponID'];
		} else {
		    $intCouponID = null;
		}
		
		if($data['strCouponValue']>0){
		    $strCouponValue = $data['strCouponValue'];
		} else {
		    $strCouponValue = null;
		}
		
		if($data['strCouponCode']!="notexist"){
		    $strCouponCode = $data['strCouponCode'];
		} else {
		    $strCouponCode = null;
		}

		
		$totalQty = 0;
		$grossValueBeforeTax = (floatval($data['chkSubTotal'])-floatval($strCouponValue));
		$grossValueAfterTax = $grossValueBeforeTax + (floatval($data['chkTaxCGST'])+floatval($data['chkTaxIGST']));
		
		$update_checkout = DB::table('tblCheckout')->where('intID', $request->checkoutID)->update(['strFirstName' => $data['chkCustFirstName'], 'strLastName' => $data['chkCustLastName'], 'strEmail' => $data['chkCustEmail'], 'strPhone' => $data['chkCustPhone'], 'strAddress1' => $data['chkCustAddress1'], 'strAddress2' => $data['chkCustAddress2'], 'strCity' => $data['chkCustCity'], 'intState' => $data['chkCustState'], 'strZip' => $data['chkCustZip'], 'strNetValue' => $data['chkSubTotal'], 'strTaxCGST' => $data['chkTaxCGST'], 'strTaxIGST' => $data['chkTaxIGST'], 'strGrossValue' => $grossValueAfterTax, 'intCouponID' => $intCouponID, 'strCouponValue' => $strCouponValue, 'strCouponCode' => $strCouponCode,  'intStatus' => 1, 'dtModify'=> date("Y-m-d h:i:s")]);
	    $update_order = DB::table('tblOrder')->where('intID', $request->orderID)->update(['strFirstName' => $data['chkCustFirstName'], 'strLastName' => $data['chkCustLastName'], 'strEmail' => $data['chkCustEmail'], 'strPhone' => $data['chkCustPhone'], 'strAddress1' => $data['chkCustAddress1'], 'strAddress2' => $data['chkCustAddress2'], 'strCity' => $data['chkCustCity'], 'intState' => $data['chkCustState'], 'strZip' => $data['chkCustZip'], 'strNetValue' => $data['chkSubTotal'], 'strTaxCGST' => $data['chkTaxCGST'], 'strTaxIGST' => $data['chkTaxIGST'], 'strGrossValue' => $grossValueAfterTax, 'intCouponID' => $intCouponID, 'strCouponValue' => $strCouponValue, 'strCouponCode' => $strCouponCode,  'intStatus' => 2, 'dtModify'=> date("Y-m-d h:i:s")]);
	
		$delete_checkout_details = DB::table('tblCheckoutDetails')->where('intCheckoutID', $request->checkoutID)->delete();
		$delete_order_details = DB::table('tblOrderDetails')->where('intOrderID', $request->orderID)->delete();
		
		$cart = session()->get('cart');
		
		foreach ($cart as $key => $row){
			$qty = $row['quantity'];
			
			$totalQty += $qty;
			$cartData = DB::table('tblProductVariant')->select('*')->where(array('intID'=> $key, 'intStatus'=>1))->first();
			$add_checkout_details = DB::table('tblCheckoutDetails')->insert(['intCheckoutID' => $request->checkoutID, 'intPrdVariantID' => $cartData->intID, 'intQuantity' => $qty, 'strMRP' => $cartData->strMRP, 'strCartMRP' => ((int)$cartData->strMRP*(int)$qty), 'strDiscountedPrice' => $cartData->strDiscountedPrice, 'strCartDiscountedPrice' => ((int)$cartData->strDiscountedPrice*(int)$qty),  'intStatus' => 1]);
			$add_to_order_details = DB::table('tblOrderDetails')->insert(['intOrderID' => $request->orderID , 'intPrdVariantID' => $cartData->intID, 'intQuantity' => $qty, 'strMRP' => $cartData->strMRP, 'strCartMRP' => ((int)$cartData->strMRP*(int)$qty), 'strDiscountedPrice' => $cartData->strDiscountedPrice, 'strCartDiscountedPrice' => ((int)$cartData->strDiscountedPrice*(int)$qty),  'intStatus' => 1]);
			
		    //Remaining Stock = Total stock from DB - Product Qty
		    $currentStock = DB::table('tblProductVariant')->where('intID', $cartData->intID)->pluck('intQuantity')->first(); 
		    $remainingStock = $currentStock - $qty;
		    $update_product_data = DB::table('tblProductVariant')->where('intID', $cartData->intID)->update(['intQuantity' => $remainingStock, 'dtModify'=> date("Y-m-d h:i:s")]);
		}
		
    	//Session::forget('cart');
    	//Session::forget('totalQty');
				
		if($update_checkout){
			Session::flash('msg', "Order Placed Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/payment/'.$request->checkoutID.'/'.$totalQty.'/'.$request->orderID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/payment/'.$request->checkoutID.'/'.$totalQty.'/'.$request->orderID);
		}
	}
}
