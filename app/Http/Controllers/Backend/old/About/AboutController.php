<?php

namespace App\Http\Controllers\Backend\About;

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

class AboutController extends Controller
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
     * New About Banner Form Function.
     *
     */
    public function new_about_banner_form()
    {
        return view('backend.about.new-about-banner-form');
    }

    /**
     * Add About Page Banner Function.
     *
     */
    public function add_about_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/about/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add About Banner Function.
     *
     */
    public function add_about_banner(Request $request)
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
		
		$add_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 2, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-about-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-about-banner-form');
		}
    }
	
	/**
     * About Banner List Function.
     *
     */
    public function about_banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 2, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.about.list-about-banner', $data);
    }
	
	/**
     *  About Banner Edit Form Function.
     *
     */
    public function edit_about_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first();        
		//dd($data['services_data']);        
        return view('backend.about.modify-about-banner-form', $data);
    }
	
	/**
     *  About Banner Delete Function.
     *
     */
    public function delete_about_banner($id)
    {
		$delete_about_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_about_banner)){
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
     * Update About Banner Function.
     *
     */
    public function update_about_banner(Request $request)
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

		$update_about_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 2, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_about_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-about-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-about-banner-form/'.$request->bnrID);
		}
    }

    /**
     * Manage Story Section Function.
     *
     */
    public function story_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','1')->first(); 
        return view('backend.about.modify-story-section', $data);
    }
    
    /**
     * Update Story Section Function.
     *
     */
    public function update_story_section(Request $request)
    {
		$data = $request->input();
		
		$imgUrl = "";

		if(array_key_exists('txtSectionImage', $data)){
    		if(is_null($data['txtSectionImage'])){
    			$imgUrl = "";
    		} else {			
    			$imgUrl = $data['txtSectionImage'];
    		}
		}

        $update_story_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_story_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/story-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/story-section');
		}
    }

    /**
     * Manage Mission Section Function.
     *
     */
    public function mission_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','2')->first(); 
        return view('backend.about.modify-mission-section', $data);
    }
    
    /**
     * Update Mission Section Function.
     *
     */
    public function update_mission_section(Request $request)
    {
		$data = $request->input();
		
		$imgUrl = "";

		if(array_key_exists('txtSectionImage', $data)){
    		if(is_null($data['txtSectionImage'])){
    			$imgUrl = "";
    		} else {			
    			$imgUrl = $data['txtSectionImage'];
    		}
		}

        $update_mission_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_mission_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/mission-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/mission-section');
		}
    }

    /**
     * Manage Vision Section Function.
     *
     */
    public function vision_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','5')->first(); 
        return view('backend.about.modify-vision-section', $data);
    }
    
    /**
     * Update Vision Section Function.
     *
     */
    public function update_vision_section(Request $request)
    {
		$data = $request->input();
		
		$imgUrl = "";

		if(array_key_exists('txtSectionImage', $data)){
    		if(is_null($data['txtSectionImage'])){
    			$imgUrl = "";
    		} else {			
    			$imgUrl = $data['txtSectionImage'];
    		}
		}

        $update_vision_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_vision_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/vision-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/vision-section');
		}
    }

    /**
     * Manage values Section Function.
     *
     */
    public function values_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','6')->first(); 
        return view('backend.about.modify-values-section', $data);
    }
    
    /**
     * Update values Section Function.
     *
     */
    public function update_values_section(Request $request)
    {
		$data = $request->input();
		
		$imgUrl = "";

		if(array_key_exists('txtSectionImage', $data)){
    		if(is_null($data['txtSectionImage'])){
    			$imgUrl = "";
    		} else {			
    			$imgUrl = $data['txtSectionImage'];
    		}
		}

        $update_values_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
         
		if($update_values_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/values-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/values-section');
		}
    }
    
    /**
     * New Timeline Form Function.
     *
     */
    public function new_timeline()
    {		
        return view('backend.timeline.new-timeline');
    }

	/**
     *  Timeline List Function.
     *
     */
    public function timeline_list()
    {
		$data['timeline_list'] = DB::table('tblTimeline')->select('*')->get();
        return view('backend.timeline.timeline-list', $data);
    }

    /**
     * Add Timeline Function.
     *
     */
    public function add_timeline(Request $request)
    { 
	    $data = $request->input();

		$add_timeline = DB::table('tblTimeline')->insert(['intYear'=>$data['intYear'], 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_timeline){
			Session::flash('msg', "Timeline Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-timeline');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-timeline');
		}
    }
	
	/**
     *  Timeline Edit Form Function.
     *
     */
    public function edit_timeline($id)
    {
		$data['timeline_data'] = DB::table('tblTimeline')->select('*')->where(['intID'=>$id])->first();
        return view('backend.timeline.modify-timeline', $data);
    }
	
	/**
     *  Timeline Delete Function.
     *
     */
    public function delete_timeline($id)
    {
		$delete_timeline = DB::table('tblTimeline')->where('intID', $id)->delete();
		
		if(!empty($delete_oems)){
			Session::flash('msg', "Timeline Deleted Successfully!");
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
     * Update Timeline Function.
     *
     */
    public function update_timeline(Request $request)
    {
	    $data = $request->input();
		
		$update_timeline = DB::table('tblTimeline')->where('intID', $request->annID)->update(['intYear'=>$data['intYear'], 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_timeline){
			Session::flash('msg', "Timeline Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-timeline/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-timeline/'.$request->annID);
		}
    }
    
    
    /**
     * New value Form Function.
     *
     */
    public function new_value()
    {		
        return view('backend.about.new-value');
    }

    /**
     * Add value Banner Function.
     *
     */
    public function add_value_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/about/value/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  value List Function.
     *
     */
    public function value_list()
    {
		$data['value_list'] = DB::table('tblOurValues')->select('*')->where(['intPageID' => 2, 'intPageType' => 1])->get();
        return view('backend.about.value-list', $data);
    }

    /**
     * Add value Function.
     *
     */
    public function add_value(Request $request)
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
		
		$add_value = DB::table('tblOurValues')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intPageID' => 2, 'intPageType' => 1, 'intStatus' =>$data['intStatus']]);

		if($add_value){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-value');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-value');
		}
    }
	
	/**
     *  value Edit Form Function.
     *
     */
    public function edit_value($id)
    {
		$data['value_data'] = DB::table('tblOurValues')->select('*')->where(['intID'=>$id])->first();
        return view('backend.about.modify-value', $data);
    }
	
	/**
     *  value Delete Function.
     *
     */
    public function delete_value($id)
    {
		$delete_value = DB::table('tblOurValues')->where('intID', $id)->delete();
		
		if(!empty($delete_value)){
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
     * Update value Function.
     *
     */
    public function update_value(Request $request)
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
		
		$update_value = DB::table('tblOurValues')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intPageID' => 2, 'intPageType' => 1, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_value){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-value/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-value/'.$request->annID);
		}
    }
        
	
}