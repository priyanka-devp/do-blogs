<?php

namespace App\Http\Controllers\Backend\Team;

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
// use Image;
use Mail;
use URL;
use Session;
use View;
use Input as Input;
use Redirect;

class TeamController extends Controller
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
     * New Management Team Form Function.
     *
     */
    public function new_management_team()
    {	
        return view('backend.team.management.new-team');
    }

    /**
     * Add Management Team Banner Function.
     *
     */
    public function add_management_team_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/team/management/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Management Team List Function.
     *
     */
    public function management_team_list()
    {
		$data['management_team_list'] = DB::table('tblTeam')->select('*')->where(['intType'=>1])->orderBy('intOrder','ASC')->get();
        return view('backend.team.management.team-list', $data);
    }

    /**
     * Add Management Team Function.
     *
     */
    public function add_management_team(Request $request)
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
		
		$add_management_team = DB::table('tblTeam')->insert(['strName' => $data['strName'], 'strImageURL' => $bannerUrl, 'strDesignation' => $data['strDesignation'], 'strDescription' => $data['strDescription'], 'intGender' =>$data['intGender'], 'intOrder' =>$data['intOrder'], 'intType'=>1, 'intStatus' =>$data['intStatus']]);
		
		
		if($add_management_team){
			Session::flash('msg', "Team  Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-management-team');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-management-team');
		}
    }
	
	/**
     *  Management Team Edit Form Function.
     *
     */
    public function edit_management_team($id)
    {
		$data['team_data'] = DB::table('tblTeam')->select('*')->where(['intID'=>$id, 'intType'=>1])->first();
        return view('backend.team.management.modify-team', $data);
    }
	
	/**
     *  Management Team Delete Function.
     *
     */
    public function delete_management_team($id)
    {
		$delete_management_team = DB::table('tblTeam')->where(['intID'=>$id, 'intType'=>1])->delete();
		
		if(!empty($delete_management_team)){
			Session::flash('msg', "Team Deleted Successfully!");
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
     * Update Management Team Function.
     *
     */
    public function update_management_team(Request $request)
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
		
		$update_management_team = DB::table('tblTeam')->where('intID', $request->intID)->update(['strName' => $data['strName'], 'strImageURL' => $bannerUrl, 'strDesignation' => $data['strDesignation'], 'strDescription' => $data['strDescription'], 'intGender' =>$data['intGender'], 'intOrder' =>$data['intOrder'], 'intType'=>1, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
       	
		if($update_management_team){
			Session::flash('msg', "Team Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-management-team/'.$request->intID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-management-team/'.$request->intID);
		}
    }
    
    
    
    /**
     * New Core Team Form Function.
     *
     */
    public function new_core_team()
    {	
        return view('backend.team.core.new-team');
    }

    /**
     * Add Core Team Banner Function.
     *
     */
    public function add_core_team_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/team/core/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Core Team List Function.
     *
     */
    public function core_team_list()
    {
		$data['core_team_list'] = DB::table('tblTeam')->select('*')->where(['intType'=>2])->orderBy('intOrder','ASC')->get();
        return view('backend.team.core.team-list', $data);
    }

    /**
     * Add Core Team Function.
     *
     */
    public function add_core_team(Request $request)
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
		
		$add_core_team = DB::table('tblTeam')->insert(['strName' => $data['strName'], 'strImageURL' => $bannerUrl, 'strDesignation' => $data['strDesignation'], 'strDescription' => $data['strDescription'], 'intGender' =>$data['intGender'], 'intOrder' =>$data['intOrder'], 'intType'=>2, 'intStatus' =>$data['intStatus']]);
		
		
		if($add_core_team){
			Session::flash('msg', "Team  Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-core-team');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-core-team');
		}
    }
	
	/**
     *  Core Team Edit Form Function.
     *
     */
    public function edit_core_team($id)
    {
		$data['team_data'] = DB::table('tblTeam')->select('*')->where(['intID'=>$id, 'intType'=>2])->first();
        return view('backend.team.core.modify-team', $data);
    }
	
	/**
     *  Core Team Delete Function.
     *
     */
    public function delete_core_team($id)
    {
		$delete_core_team = DB::table('tblTeam')->where(['intID'=>$id, 'intType'=>2])->delete();
		
		if(!empty($delete_core_team)){
			Session::flash('msg', "Team Deleted Successfully!");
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
     * Update Core Team Function.
     *
     */
    public function update_core_team(Request $request)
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
		
		$update_core_team = DB::table('tblTeam')->where('intID', $request->intID)->update(['strName' => $data['strName'], 'strImageURL' => $bannerUrl, 'strDesignation' => $data['strDesignation'], 'strDescription' => $data['strDescription'], 'intGender' =>$data['intGender'], 'intOrder' =>$data['intOrder'], 'intType'=>2, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
       	
		if($update_core_team){
			Session::flash('msg', "Team Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-core-team/'.$request->intID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-core-team/'.$request->intID);
		}
    }

    /**
     * New team Banner Form Function.
     *
     */
    public function new_team_banner_form()
    {
        return view('backend.team.new-team-banner-form');
    }

    /**
     * Add team Page Banner Function.
     *
     */
    public function add_team_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/team/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add team Banner Function.
     *
     */
    public function add_team_banner(Request $request)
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
		
		$add_team_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 9, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_team_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-team-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-team-banner-form');
		}
    }
	
	/**
     * team Banner List Function.
     *
     */
    public function team_banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 9, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.team.list-team-banner', $data);
    }
	
	/**
     *  team Banner Edit Form Function.
     *
     */
    public function edit_team_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first(); 
        return view('backend.team.modify-team-banner-form', $data);
    }
	
	/**
     *  team Banner Delete Function.
     *
     */
    public function delete_team_banner($id)
    {
		$delete_team_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_team_banner)){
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
     * Update team Banner Function.
     *
     */
    public function update_team_banner(Request $request) 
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

		$update_team_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 9, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_team_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-team-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-team-banner-form/'.$request->bnrID);
		}
    }
	
}