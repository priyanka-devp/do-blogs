<?php

namespace App\Http\Controllers\Backend\Brand;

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

class BrandController extends Controller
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
     * New Brand Form Function.
     *
     */
    public function new_brand()
    {	
        return view('backend.brand.new-brand');
    }

    /**
     * Add Brand Image Function.
     *
     */
    public function add_brand_img(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/brand/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Brand List Function.
     *
     */
    public function brand_list()
    {
		$data['brand_list'] = DB::table('tblBrand')->select('*')->get();
        return view('backend.brand.brand-list', $data);
    }

    /**
     * Add Brand Function.
     *
     */
    public function add_brand(Request $request)
    { 
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('strBrandThumbnail', $data)){
    		if(is_null($data['strBrandThumbnail'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strBrandThumbnail'];
    		}
		}
		
		$add_brand = DB::table('tblBrand')->insert(['strName' => $data['strName'], 'strBrandThumbnail' => $bannerUrl, 'intOrder' => $data['intOrder'], 'intStatus' =>$data['intStatus']]);
		
		if($add_brand){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-brand');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-brand');
		}
    }
	
	/**
     *  Brand Edit Form Function.
     *
     */
    public function edit_brand($id)
    {
		$data['brand_data'] = DB::table('tblBrand')->select('*')->where(['intID'=>$id])->first();
        return view('backend.brand.modify-brand', $data);
    }
	
	/**
     *  Brand Delete Function.
     *
     */
    public function delete_brand($id)
    {
		$delete_brand = DB::table('tblBrand')->where(['intID'=>$id])->delete();
		
		if(!empty($delete_brand)){
			Session::flash('msg', "Info Deleted Successfully!");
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
     * Brand Function.
     *
     */
    public function update_brand(Request $request)
    {
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('strBrandThumbnail', $data)){
    		if(is_null($data['strBrandThumbnail'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strBrandThumbnail'];
    		}
		}
		
		$update_brand = DB::table('tblBrand')->where('intID', $request->intID)->update(['strName' => $data['strName'], 'strBrandThumbnail' => $bannerUrl, 'intOrder' => $data['intOrder'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
       	
		if($update_brand){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-brand/'.$request->intID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-brand/'.$request->intID);
		}
    }
    
}