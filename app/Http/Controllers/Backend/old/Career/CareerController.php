<?php

namespace App\Http\Controllers\Backend\Career;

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

class CareerController extends Controller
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
     * New Career Banner Form Function.
     *
     */
    public function new_career_banner_form()
    {
        return view('backend.career.new-career-banner-form');
    }

    /**
     * Add Career Page Banner Function.
     *
     */
    public function add_career_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/career/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add Career Banner Function.
     *
     */
    public function add_career_banner(Request $request)
    {
		 //dd($request->txtName); 
	    $data = $request->input();

		$deskBannerUrl = "";
		$mobBannerUrl = "";
		$tabBannerUrl = "";

		if(array_key_exists('txtBnrDsktp', $data)){
    		if(is_null($data['txtBnrDsktp'])){
    			$deskBannerUrl = "";
    		} else {			
    			$deskBannerUrl = $data['txtBnrDsktp'];
    		}
		}

		if(array_key_exists('txtBnrMob', $data)){
    		if(is_null($data['txtBnrMob'])){
    			$mobBannerUrl = "";
    		} else {			
    			$mobBannerUrl = $data['txtBnrMob'];
    		}
		}

		if(array_key_exists('txtBnrTab', $data)){
    		if(is_null($data['txtBnrTab'])){
    			$tabBannerUrl = "";
    		} else {			
    			$tabBannerUrl = $data['txtBnrTab'];
    		}
		}
		
		$add_career_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 7, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_career_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-career-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-career-banner-form');
		}
    }
	
	/**
     * Career Banner List Function.
     *
     */
    public function career_banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 7, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.career.list-career-banner', $data);
    }
	
	/**
     *  Career Banner Edit Form Function.
     *
     */
    public function edit_career_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first(); 
        return view('backend.career.modify-career-banner-form', $data);
    }
	
	/**
     *  Career Banner Delete Function.
     *
     */
    public function delete_career_banner($id)
    {
		$delete_career_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_career_banner)){
			Session::flash('msg', "Banner Deleted Successfully!");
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
     * Update Career Banner Function.
     *
     */
    public function update_career_banner(Request $request)
    {
		$data = $request->input();

		$deskBannerUrl = "";
		$mobBannerUrl = "";
		$tabBannerUrl = "";

		if(array_key_exists('txtBnrDsktp', $data)){
    		if(is_null($data['txtBnrDsktp'])){
    			$deskBannerUrl = "";
    		} else {			
    			$deskBannerUrl = $data['txtBnrDsktp'];
    		}
		}

		if(array_key_exists('txtBnrMob', $data)){
    		if(is_null($data['txtBnrMob'])){
    			$mobBannerUrl = "";
    		} else {			
    			$mobBannerUrl = $data['txtBnrMob'];
    		}
		}

		if(array_key_exists('txtBnrTab', $data)){
    		if(is_null($data['txtBnrTab'])){
    			$tabBannerUrl = "";
    		} else {			
    			$tabBannerUrl = $data['txtBnrTab'];
    		}
		}	

		$update_career_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 7, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_career_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-career-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-career-banner-form/'.$request->bnrID);
		}
    }

}