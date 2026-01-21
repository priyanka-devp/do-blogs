<?php

namespace App\Http\Controllers\Backend\Anouncements;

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

class AnouncementsController extends Controller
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
     * New Announcements Form Function.
     *
     */
    public function new_announcements()
    {		
        return view('backend.announcements.new-announcements');
    }

    /**
     * Add Announcements Banner Function.
     *
     */
    public function add_announcements_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/announcements/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Announcements List Function.
     *
     */
    public function announcements_list()
    {
		$data['announcements_list'] = DB::table('tblAnnouncements')->select('*')->get();
        return view('backend.announcements.announcements-list', $data);
    }

    /**
     * Add Announcements Function.
     *
     */
    public function add_announcements(Request $request)
    { 
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strBannerURL', $data)){
    		if(is_null($data['strBannerURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strBannerURL'];
    		}
		}
				

		$add_announcements = DB::table('tblAnnouncements')->insert(['strTitle' => $data['strTitle'], 'strBannerURL' => $bannerUrl, 'strUrl' => $url, 'strExcerpt' =>$data['strExcerpt'], 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus']]);
		
		$new_announcements_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_announcements_id, 'intPageType' => 6, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_announcements){
			Session::flash('msg', "Announcements Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-announcements');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-announcements');
		}
    }
	
	/**
     *  Announcements Edit Form Function.
     *
     */
    public function edit_announcements($id)
    {
		$data['announcement_data'] = DB::table('tblAnnouncements')->select('*')->where(['intID'=>$id])->first();
		$data['announcement_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>6,'intPageID'=>$id])->first();
        return view('backend.announcements.modify-announcements', $data);
    }
	
	/**
     *  Announcements Delete Function.
     *
     */
    public function delete_announcements($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 6])->delete();
		$delete_announcements = DB::table('tblAnnouncements')->where('intID', $id)->delete();
		
		if(!empty($delete_announcements)){
			Session::flash('msg', "Announcements Deleted Successfully!");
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
     * Update Announcements Function.
     *
     */
    public function update_announcements (Request $request)
    {
	    $data = $request->input();
	    //dd($data);
		$url = "";
		$bannerUrl = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strBannerURL', $data)){
    		if(is_null($data['strBannerURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strBannerURL'];
    		}
		}
				
		$update_announcements = DB::table('tblAnnouncements')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strBannerURL' => $bannerUrl, 'strUrl' => $url, 'strExcerpt' =>$data['strExcerpt'], 'strDescription' => $data['strDescription'], 
		'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 6])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_announcements){
			Session::flash('msg', "Announcements Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-announcements/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-announcements/'.$request->annID);
		}
    }
	
}