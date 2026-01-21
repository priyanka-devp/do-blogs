<?php

namespace App\Http\Controllers\Backend\Order;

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

class OrderController extends Controller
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
     * create new order Function.
     *
     */
    public function create_new_order()
    {
        return view('backend.order.create-new-order');
    }

	
	/**
     *  Product List Function.
     *
     */
    public function order_list()
    {
		$data['order_list'] = DB::table('tblOrder')->select('*')->orderBy('intID', 'DESC')->get();
        return view('backend.order.order-list', $data);
    }

	/**
     *  Pending Order List Function.
     *
     */
    public function pending_order_list()
    {
		$data['pending_order_list'] = DB::table('tblOrder')->select('*')->where(['intStatus' => 1])->orderBy('intID', 'DESC')->get();
        return view('backend.order.pending-order-list', $data);
    }
	
	/**
     *  Canceled Order List Function.
     *
     */
    public function canceled_order_list()
    {
		$data['canceled_order_list'] = DB::table('tblOrder')->select('*')->where(['intStatus' => 5])->orderBy('intID', 'DESC')->get();
        return view('backend.order.canceled-order-list', $data);
    }

	/**
     *  Shipped Order List Function.
     *
     */
    public function shipped_order_list()
    {
		$data['shipped_order_list'] = DB::table('tblOrder')->select('*')->where(['intStatus' => 4])->orderBy('intID', 'DESC')->get();
        return view('backend.order.shipped-order-list', $data);
    }
	
	/**
     *  Packaging Order List Function.
     *
     */
    public function packaging_order_list()
    {
		$data['packaging_order_list'] = DB::table('tblOrder')->select('*')->where(['intStatus' => 7])->orderBy('intID', 'DESC')->get();
        return view('backend.order.packaging-order-list', $data);
    }

    
	/**
     *  View Order Function.
     *
     */
    public function view_order($id)
    {
		$data['order_list'] = DB::table('tblOrder')->select('*')->where(['intID' => $id])->first();
		$data['order_details_list'] = DB::table('tblOrderDetails')->select('*')->where(['intOrderID' => $id])->get();
		$data['country'] = DB::table('tblCountry')->select('*')->get();
		$data['state'] = DB::table('tblState')->select('*')->where(array('intCountryID'=> 1))->get();
        $data['taxRules'] = DB::table('tblTaxRules')->first();
		//dd($data['order_details_list']);
        return view('backend.order.view-order', $data);
    }

    /**
     * Update Order Status Function.
     *
     */
    public function update_order_status(Request $request)
    {
		$data = $request->input();

		if($data['isDeliveryPartnerExist']>0){
			$update_brand = DB::table('tblOrder')->where('intID', $request->frmOrderID)->update(['intStatus' => $data['frmOrderStatus'], 'intDeliveryPartner' => $data['frmDeliveryPartner'], 'strTrackingID' => $data['frmTrackingID'], 'dtModify'=> date("Y-m-d h:i:s")]);
		} else {
			$update_brand = DB::table('tblOrder')->where('intID', $request->frmOrderID)->update(['intStatus' => $data['frmOrderStatus'], 'intDeliveryPartner' => null, 'strTrackingID' => null, 'dtModify'=> date("Y-m-d h:i:s")]);
		}
		
	    if($data['frmOrderStatus']==4){
	        
    	    $orderData = DB::table('tblOrder')->select('*')->where(array('intID'=> $request->frmOrderID))->first();
    		$orderDataDetails = DB::table('tblOrderDetails')->select('*')->where(array('intOrderID'=> $request->frmOrderID, 'intStatus'=>1))->get();
    
            $CustomerMaildata = array('cartDataDetails'=>$orderDataDetails, 'orderData'=>$orderData);
        
            /*   
            $mailInfo  = [
                'fromEmail' => 'anil@digitalobsession.in', 
                'subject'   => 'Identerprises: New Order # '.$orderData->strOrderID,
                'toEmail'   => $orderData->strEmail,
                'ccEmail'   => ['pradeep.k@digitalobsession.in']
            ];
            
            Mail::send('backend.mail-template.shipping-confirmation', $CustomerMaildata, function($message) use ($mailInfo){
             $message->to($mailInfo['toEmail'], 'Customer')->subject($mailInfo['subject']);
             //$message->cc($mailInfo['ccEmail'], 'Kai Manufacturing India Pvt. Ltd.');
             $message->from($mailInfo['fromEmail'], 'Kai Manufacturing India Pvt. Ltd.');
            });
            */
        
	    }
		if($update_brand){
			Session::flash('msg', "Order Status Updated Successfully.");
			Session::flash('msgcolor', "green");
				return redirect()->back();
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
				return redirect()->back();
		}
		
    }
    
    /**
     * Update Customer Info Function.
     *
     */
    public function update_customer_order(Request $request)
    {
		$data = $request->input();
		
		$update_order = DB::table('tblOrder')->where('intID', $request->orderID)->update(['strFirstName' => $data['strFirstName'], 'strLastName' => $data['strLastName'], 'strEmail' => $data['strEmail'], 'strPhone' => $data['strPhone'], 'strAddress1' => $data['strAddress1'], 'strAddress2' => $data['strAddress2'], 'strCity' => $data['strCity'], 'intState' => $data['intState'], 'strZip' => $data['strZip'], 'dtModify'=> date("Y-m-d h:i:s")]);
	
		if($update_order){
			Session::flash('msg', "Customer Info Updated Successfully.");
			Session::flash('msgcolor', "green");
				return redirect()->back();
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
				return redirect()->back();
		}
    }
    
	/**
     *  Order Delete Function.
     *
     */
    public function delete_order($id)
    {
        $delete_orderDetails = DB::table('tblOrderDetails')->where('intOrderID', $id)->delete();	
		$delete_order = DB::table('tblOrder')->where('intID', $id)->delete();		
		
		if(!empty($delete_order)){
			Session::flash('msg', "Order Deleted Successfully!");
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
