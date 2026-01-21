<?php

namespace App\Http\Controllers\Backend\BOD;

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

class BODController extends Controller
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
     * New BOD Form Function.
     *
     */
    public function new_bod()
    {	
        return view('backend.bod.new-bods');
    }

    /**
     * Add BOD Banner Function.
     *
     */
    public function add_bod_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/bod/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  BOD List Function.
     *
     */
    public function bod_list()
    {
		$data['bod_list'] = DB::table('tblBOD')->select('*')->get();
        return view('backend.bod.bod-list', $data);
    }

    /**
     * Add BOD Function.
     *
     */
    public function add_bod(Request $request)
    { 
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
		$add_bod = DB::table('tblBOD')->insert(['strName' => $data['strName'], 'strImageURL' => $bannerUrl, 'strDesignation' => $data['strDesignation'], 'strAffilation' => $data['strAffilation'], 'strTermsBegin' => $data['strTermsBegin'], 
		'intGender' =>$data['intGender'], 'intStatus' =>$data['intStatus']]);
		
		
		if($add_bod){
			Session::flash('msg', "BOD  Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-bod');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-bod');
		}
    }
	
	/**
     *  BOD Edit Form Function.
     *
     */
    public function edit_bod($id)
    {
		$data['bod_data'] = DB::table('tblBOD')->select('*')->where(['intID'=>$id])->first();
        return view('backend.bod.modify-bod', $data);
    }
	
	/**
     *  BOD Delete Function.
     *
     */
    public function delete_bod($id)
    {
		$delete_bod = DB::table('tblBOD')->where('intID', $id)->delete();
		
		if(!empty($delete_bod)){
			Session::flash('msg', "BOD Deleted Successfully!");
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
     * Update BOD Function.
     *
     */
    public function update_bod(Request $request)
    {
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('strImageURL', $data)){
    		if(is_null($data['strImageURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strImageURL'];
    		}
		}
		
	    //dd($bannerUrl);
				
		$update_bod = DB::table('tblBOD')->where('intID', $request->annID)->update(['strName' => $data['strName'], 'strImageURL' => $bannerUrl, 'strDesignation' => $data['strDesignation'], 'strAffilation' => $data['strAffilation'], 'strTermsBegin' => $data['strTermsBegin'], 
		'intGender' =>$data['intGender'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
       	
		if($update_bod){
			Session::flash('msg', "BOD Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-bod/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-bod/'.$request->annID);
		}
    }
	
}