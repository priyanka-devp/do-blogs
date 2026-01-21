<?php

namespace App\Http\Controllers\Backend\OurPeople;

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

class OurPeopleController extends Controller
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
     * New Our People Banner Form Function.
     *
     */
    public function new_our_people_banner_form()
    {
        return view('backend.our-people.new-our-people-banner-form');
    }

    /**
     * Add Our People Page Banner Function.
     *
     */
    public function add_our_people_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/our-people/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }


    /**
     * Add Our People Section Images Function.
     *
     */
    public function add_our_people_section_img(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/our-people/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    
    /**
     * Add Our People Banner Function.
     *
     */
    public function add_our_people_banner(Request $request)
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
		
		$add_our_people_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 4, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		//$update_csr_section = DB::table('tblPageSection')->where(array('intID' => $request->csrID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
		
		if($add_our_people_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-our-people-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-our-people-banner-form');
		}
    }
	
	/**
     * Our People Banner List Function.
     *
     */
    public function our_people_banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 4, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.our-people.list-our-people-banner', $data);
    }
	
	/**
     *  Our People Banner Edit Form Function.
     *
     */
    public function edit_our_people_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first();        
		//dd($data['services_data']);        
        return view('backend.our-people.modify-our-people-banner-form', $data);
    }
	
	/**
     *  Our People Banner Delete Function.
     *
     */
    public function delete_our_people_banner($id)
    {
		$delete_our_people_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_our_people_banner)){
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
     * Update Our People Banner Function.
     *
     */
    public function update_our_people_banner(Request $request)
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

		$update_our_people_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 4, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_our_people_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-our-people-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-our-people-banner-form/'.$request->bnrID);
		}
    }
    
    /**
     * Manage Our People Content Section Function.
     *
     */
    public function our_people_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','7')->first(); 
        return view('backend.our-people.modify-our-people-content', $data);
    }
    
    /**
     * Update Our People Content Section Function.
     *
     */
    public function update_our_people_content(Request $request)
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

        $update_our_people_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_our_people_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/our-people-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/our-people-content');
		}
    }
    
    /**
     * Manage Apparel Skill Section Function.
     *
     */
    public function apparel_skill_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','8')->first(); 
        return view('backend.our-people.modify-apparel-skill-section', $data);
    }
    
    /**
     * Update Apparel Skill Section Function.
     *
     */
    public function update_apparel_skill_section(Request $request)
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

        $update_our_people_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_our_people_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/apparel-skill-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/apparel-skill-section');
		}
    }
    
    
    /**
     * Manage Matrix Family Content Section Function.
     *
     */
    public function matrix_family_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','9')->first(); 
        return view('backend.matrix-family.modify-matrix-family-content', $data);
    }
    
    /**
     * Update Matrix Family Content Section Function.
     *
     */
    public function update_matrix_family_content(Request $request)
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

        $update_our_people_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_our_people_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/matrix-family-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/matrix-family-content');
		}
    }
    
    /**
     * New Awards Form Function.
     *
     */
    public function new_award()
    {		
        return view('backend.award.new-award');
    }

    /**
     * Add Awards Banner Function.
     *
     */
    public function add_award_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/our-people/award/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Awards List Function.
     *
     */
    public function award_list()
    {
		$data['award_list'] = DB::table('tblAwards')->select('*')->where(['intPageID' => 4, 'intPageType' => 1])->get();
        return view('backend.award.award-list', $data);
    }

    /**
     * Add Awards Function.
     *
     */
    public function add_award(Request $request)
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
		
		$add_award = DB::table('tblAwards')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intPageID' => 4, 'intPageType' => 1, 'intStatus' =>$data['intStatus']]);

		if($add_award){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-award');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-award');
		}
    }
	
	/**
     *  Awards Edit Form Function.
     *
     */
    public function edit_award($id)
    {
		$data['award_data'] = DB::table('tblAwards')->select('*')->where(['intID'=>$id])->first();
        return view('backend.award.modify-award', $data);
    }
	
	/**
     *  Awards Delete Function.
     *
     */
    public function delete_award($id)
    {
		$delete_award = DB::table('tblAwards')->where('intID', $id)->delete();
		
		if(!empty($delete_award)){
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
     * Update Awards Function.
     *
     */
    public function update_award(Request $request)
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
		
		$update_award = DB::table('tblAwards')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intPageID' => 4, 'intPageType' => 1, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_award){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-award/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-award/'.$request->annID);
		}
    }
    
    /**
     * New Matrix Family Gallery Form Function.
     *
     */
    public function new_matrix_family_gallery()
    {		
        return view('backend.matrix-family.new-matrix-family-gallery');
    }

    /**
     * Add Matrix Family Gallery Banner Function.
     *
     */
    public function add_matrix_family_gallery_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/our-people/gallery/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Matrix Family Gallery List Function.
     *
     */
    public function matrix_family_gallery_list()
    {
		$data['gallery_list'] = DB::table('tblMatrixFamilyGallery')->select('*')->get();
        return view('backend.matrix-family.matrix-family-gallery-list', $data);
    }

    /**
     * Add Matrix Family Gallery Function.
     *
     */
    public function add_matrix_family_gallery(Request $request)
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
		
		$add_matrix_family_gallery = DB::table('tblMatrixFamilyGallery')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_matrix_family_gallery){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-matrix-family-gallery');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-matrix-family-gallery');
		}
    }
	
	/**
     *  Matrix Family Gallery Edit Form Function.
     *
     */
    public function edit_matrix_family_gallery($id)
    {
		$data['gallery_data'] = DB::table('tblMatrixFamilyGallery')->select('*')->where(['intID'=>$id])->first();
        return view('backend.matrix-family.modify-matrix-family-gallery', $data);
    }
	
	/**
     *  Matrix Family Gallery Delete Function.
     *
     */
    public function delete_matrix_family_gallery($id)
    {
		$delete_matrix_family_gallery = DB::table('tblMatrixFamilyGallery')->where('intID', $id)->delete();
		
		if(!empty($delete_matrix_family_gallery)){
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
     * Update Matrix Family Gallery Function.
     *
     */
    public function update_matrix_family_gallery(Request $request)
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
		
		$update_matrix_family_gallery = DB::table('tblMatrixFamilyGallery')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_matrix_family_gallery){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-matrix-family-gallery/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-matrix-family-gallery/'.$request->annID);
		}
    }
	
}