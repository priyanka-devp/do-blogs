<?php

namespace App\Http\Controllers\Backend\Testimonial;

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

class TestimonialController extends Controller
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
     * New Testimonial Form Function.
     *
     */
    public function new_testimonial()
    {	
        return view('backend.testimonial.new-testimonial');
    }

    /**
     * Add Testimonial Image Function.
     *
     */
    public function add_testimonial_img(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/testimonial/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Testimonial List Function.
     *
     */
    public function testimonial_list()
    {
		$data['testimonial_list'] = DB::table('tblTestimonial')->select('*')->get();
        return view('backend.testimonial.testimonial-list', $data);
    }

    /**
     * Add Testimonial Function.
     *
     */
    public function add_testimonial(Request $request)
    { 
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('txtUserImg', $data)){
    		if(is_null($data['txtUserImg'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['txtUserImg'];
    		}
		}
		
		$add_testimonial = DB::table('tblTestimonial')->insert(['txtName' => $data['txtName'], 'txtUserImg' => $bannerUrl, 'txtComment' => $data['txtComment'], 'intOrder' => $data['intOrder'], 'intStatus' =>$data['intStatus']]);
		
		
		if($add_testimonial){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-testimonial');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-testimonial');
		}
    }
	
	/**
     *  Testimonial Edit Form Function.
     *
     */
    public function edit_testimonial($id)
    {
		$data['testimonial_data'] = DB::table('tblTestimonial')->select('*')->where(['intID'=>$id])->first();
        return view('backend.testimonial.modify-testimonial', $data);
    }
	
	/**
     *  Testimonial Delete Function.
     *
     */
    public function delete_testimonial($id)
    {
		$delete_testimonial = DB::table('tblTestimonial')->where(['intID'=>$id])->delete();
		
		if(!empty($delete_testimonial)){
			Session::flash('msg', "Info  Deleted Successfully!");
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
     * Update Testimonial Function.
     *
     */
    public function update_testimonial(Request $request)
    {
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('txtUserImg', $data)){
    		if(is_null($data['txtUserImg'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['txtUserImg'];
    		}
		}
		
		$update_testimonial = DB::table('tblTestimonial')->where('intID', $request->intID)->update(['txtName' => $data['txtName'], 'txtUserImg' => $bannerUrl, 'txtComment' => $data['txtComment'], 'intOrder' => $data['intOrder'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
       	
		if($update_testimonial){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-testimonial/'.$request->intID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-testimonial/'.$request->intID);
		}
    }
}