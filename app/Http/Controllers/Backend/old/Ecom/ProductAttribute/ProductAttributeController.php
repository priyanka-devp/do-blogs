<?php

namespace App\Http\Controllers\Backend\ProductAttribute;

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

class ProductAttributeController extends Controller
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
     *  Attribute List Function.
     *
     */
    public function product_attribute()
    {
		$data['attribute_list'] = DB::table('tblProductAttributesOption')->select('*')->orderBy('intID', 'ASC')->get();
        return view('backend.product-attribute.attribute-list', $data);
    }
    
    /**
     * New Attribute Form Function.
     *
     */
    public function product_attribute_create()
    {
		$data['unit_list'] = DB::table('tblUnits')->select('*')->orderBy('intID', 'ASC')->get();
		return view('backend.product-attribute.new-attribute', $data);
    }
    
    /**
     * Add Attribute Function.
     *
     */
    public function product_attribute_save(Request $request)
    {		 
	    $data = $request->input();
	    
		$add_attribute = DB::table('tblProductAttributesOption')->insert(['strName' => $data['strName'], 'intUnitID' => $data['intUnitID'], 'intStatus' =>1]);
		
		if($add_attribute){
			Session::flash('msg', "Attribute Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/product/attribute/create');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/product/attribute/create');
		}
    }
    
	/**
     *  Attribute Edit Form Function.
     *
     */
    public function product_attribute_edit($id)
    {
		$data['attribute_data'] = DB::table('tblProductAttributesOption')->select('*')->where('intID', $id)->first();
		$data['unit_list'] = DB::table('tblUnits')->select('*')->orderBy('intID', 'ASC')->get();
        return view('backend.product-attribute.modify-attribute', $data);
    }
    
    /**
     * Update Attribute Function.
     *
     */
    public function product_attribute_update(Request $request)
    {		 
        //dd($request);
	    $data = $request->input();
	    
		$add_attribute = DB::table('tblProductAttributesOption')->where('intID', $request->attrbuteID)->update(['strName' => $data['strName'], 'intUnitID' => $data['intUnitID'], 'intStatus' =>1, 'dtModify'=> date("Y-m-d h:i:s")]);
		
		if($add_attribute){
			Session::flash('msg', "Attribute Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/product/attribute/edit/'.$request->attrbuteID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/product/attribute/edit/'.$request->attrbuteID);
		}
    }

    /**
     * New Option Value Form Function.
     *
     */
    public function product_option_create($unitid, $optionid)
    {
		$data['unit_id'] = $unitid;
		$data['option_id'] = $optionid;
		$data['option_name'] = DB::table('tblProductAttributesOption')->where('intID', $optionid)->pluck('strName')->first();
		$data['option_value_list'] = DB::table('tblProductAttributesOptionValue')->select('*')->where('intPAOptionID', $optionid)->orderBy('intID', 'ASC')->get();

		return view('backend.product-attribute.new-option-value', $data);
    }
    
    /**
     * Add Option Value Function.
     *
     */
    public function product_option_save(Request $request)
    {		 
	    $data = $request->input();
	    
        $add_attribute_value = DB::table('tblProductAttributesOptionValue')->insert(['strValue' => $data['strValue'], 'intPAOptionID' => $data['optionID'], 'strOptionCode' => $data['strOptionCode'], 'intStatus' =>1]);
	    
		if($add_attribute_value){
			Session::flash('msg', "Option Value Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/product/attribute/'.$data['unitID'].'/option/'.$data['optionID'].'/value/create');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/product/attribute/'.$data['unitID'].'/option/'.$data['optionID'].'/value/create');
		}
    }
    
	/**
     *  Option Value Edit Form Function.
     *
     */
    public function product_option_edit($unitid, $optionid, $id)
    {
		$data['unit_id'] = $unitid;
		$data['option_id'] = $optionid;
		$data['option_name'] = DB::table('tblProductAttributesOption')->where('intID', $optionid)->pluck('strName')->first();
		$data['option_value_list'] = DB::table('tblProductAttributesOptionValue')->select('*')->where('intPAOptionID', $optionid)->orderBy('intID', 'ASC')->get();
		$data['option_value_single'] = DB::table('tblProductAttributesOptionValue')->select('*')->where('intID', $id)->first();
        return view('backend.product-attribute.modify-option-value', $data);
    }
    
    /**
     * Update Option Value Function.
     *
     */
    public function product_option_update(Request $request)
    {		 
        //dd($request);
	    $data = $request->input();

        $update_attribute_value = DB::table('tblProductAttributesOptionValue')->where('intID', $request->optionValueID)->update(['strValue' => $data['strValue'], 'intPAOptionID' => $data['optionID'], 'strOptionCode' => $data['strOptionCode'], 'intStatus' =>1, 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_attribute_value){
			Session::flash('msg', "Option Value Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/product/attribute/'.$data['unitID'].'/option/'.$data['optionID'].'/value/edit/'.$data['optionValueID']);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/product/attribute/'.$data['unitID'].'/option/'.$data['optionID'].'/value/edit/'.$data['optionValueID']);
		}
    }
    
	/**
     *  Option Value Delete Form Function.
     *
     */
    public function product_option_delete($unitid, $optionid, $id)
    {

		$delete_product_option_delete = DB::table('tblProductAttributesOptionValue')->where('intID', $id)->delete();

		if(!empty($delete_product_option_delete)){
			Session::flash('msg', "Option Value Deleted Successfully!");
			Session::flash('msgcolor', "green");
			//return redirect()->back();	
			return redirect('/admin/product/attribute/'.$unitid.'/option/'.$optionid.'/value/create');
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect('/admin/product/attribute/'.$unitid.'/option/'.$optionid.'/value/create');
		}
    }
}
