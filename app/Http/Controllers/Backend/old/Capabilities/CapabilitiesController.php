<?php

namespace App\Http\Controllers\Backend\Capabilities;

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

class CapabilitiesController extends Controller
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
     * New Capabilities Banner Form Function.
     *
     */
    public function new_capabilities_banner_form()
    {
        return view('backend.capabilities.new-capabilities-banner-form');
    }

    /**
     * Add Capabilities Page Banner Function.
     *
     */
    public function add_capabilities_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/capabilities/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }


    /**
     * Add Capabilities Section Images Function.
     *
     */
    public function add_capabilities_section_img(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/capabilities/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    
    /**
     * Add Capabilities Banner Function.
     *
     */
    public function add_capabilities_banner(Request $request)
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
		
		$add_capabilities_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 6, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_capabilities_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-capabilities-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-capabilities-banner-form');
		}
    }
	
	/**
     * Capabilities Banner List Function.
     *
     */
    public function capabilities_banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 6, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.capabilities.list-capabilities-banner', $data);
    }
	
	/**
     *  Capabilities Banner Edit Form Function.
     *
     */
    public function edit_capabilities_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first();        
		//dd($data['services_data']);        
        return view('backend.capabilities.modify-capabilities-banner-form', $data);
    }
	
	/**
     *  Capabilities Banner Delete Function.
     *
     */
    public function delete_capabilities_banner($id)
    {
		$delete_capabilities_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_capabilities_banner)){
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
     * Update Capabilities Banner Function.
     *
     */
    public function update_capabilities_banner(Request $request)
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

		$update_capabilities_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 6, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_capabilities_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-capabilities-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-capabilities-banner-form/'.$request->bnrID);
		}
    }
    
    /**
     * Manage Capabilities Content Section Function.
     *
     */
    public function capabilities_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','16')->first(); 
        return view('backend.capabilities.modify-capabilities-content', $data);
    }
    
    /**
     * Update Capabilities Content Section Function.
     *
     */
    public function update_capabilities_content(Request $request)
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

        $update_capabilities_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_capabilities_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/capabilities-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/capabilities-content');
		}
    }
    
    /**
     * Manage Manufacturing Excellence Section Function.
     *
     */
    public function manufacturing_excellence_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','17')->first(); 
        return view('backend.capabilities.modify-manufacturing-excellence-section', $data);
    }
    
    /**
     * Update Manufacturing Excellence Section Function.
     *
     */
    public function update_manufacturing_excellence_section(Request $request)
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

        $update_manufacturing_excellence_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_manufacturing_excellence_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/manufacturing-excellence-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/manufacturing-excellence-section');
		}
    }
    
    /**
     * New Capabilities Awards Form Function.
     *
     */
    public function new_capabilities_award()
    {		
        return view('backend.capabilities.award.new-award');
    }

    /**
     * Add Capabilities Awards Banner Function.
     *
     */
    public function add_capabilities_award_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/capabilities/award/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Capabilities Awards List Function.
     *
     */
    public function capabilities_award_list()
    {
		$data['award_list'] = DB::table('tblAwards')->select('*')->where(['intPageID' => 6, 'intPageType' => 1])->get();
        return view('backend.capabilities.award.award-list', $data);
    }

    /**
     * Add Capabilities Awards Function.
     *
     */
    public function add_capabilities_award(Request $request)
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
		
		$add_capabilities_award = DB::table('tblAwards')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intPageID' => 6, 'intPageType' => 1, 'intStatus' =>$data['intStatus']]);

		if($add_capabilities_award){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-capabilities-award');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-capabilities-award');
		}
    }
	
	/**
     *  Capabilities Awards Edit Form Function.
     *
     */
    public function edit_capabilities_award($id)
    {
		$data['award_data'] = DB::table('tblAwards')->select('*')->where(['intID'=>$id])->first();
        return view('backend.capabilities.award.modify-award', $data);
    }
	
	/**
     *  Capabilities Awards Delete Function.
     *
     */
    public function delete_capabilities_award($id)
    {
		$delete_capabilities_award = DB::table('tblAwards')->where('intID', $id)->delete();
		
		if(!empty($delete_capabilities_award)){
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
     * Update Capabilities Awards Function.
     *
     */
    public function update_capabilities_award(Request $request)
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
		
		$update_capabilities_award = DB::table('tblAwards')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intPageID' => 6, 'intPageType' => 1, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_capabilities_award){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-capabilities-award/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-capabilities-award/'.$request->annID);
		}
    }
    
    /**
     * Manage Garmenting Content Section Function.
     *
     */
    public function garmenting_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','20')->first(); 
        return view('backend.capabilities.modify-garmenting-content', $data);
    }
    
    /**
     * Update Garmenting Content Section Function.
     *
     */
    public function update_garmenting_content(Request $request)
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

        $update_capabilities_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_capabilities_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/garmenting-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/garmenting-content');
		}
    }
    
    /**
     * Manage Design Content Section Function.
     *
     */
    public function design_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','21')->first(); 
        return view('backend.capabilities.modify-design-content', $data);
    }
    
    /**
     * Update Design Content Section Function.
     *
     */
    public function update_design_content(Request $request)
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

        $update_capabilities_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_capabilities_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/design-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/design-content');
		}
    }
    
    /**
     * New Garmenting Gallery Form Function.
     *
     */
    public function new_garmenting_gallery()
    {		
        return view('backend.capabilities.new-garmenting-gallery');
    }

    /**
     * Add Garmenting Gallery Banner Function.
     *
     */
    public function add_garmenting_gallery_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/capabilities/gallery/garmenting/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Garmenting Gallery List Function.
     *
     */
    public function garmenting_gallery_list()
    {
		$data['gallery_list'] = DB::table('tblGarmentingGallery')->select('*')->get();
        return view('backend.capabilities.garmenting-gallery-list', $data);
    }

    /**
     * Add Garmenting Gallery Function.
     *
     */
    public function add_garmenting_gallery(Request $request)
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
		
		$add_garmenting_gallery = DB::table('tblGarmentingGallery')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_garmenting_gallery){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-garmenting-gallery');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-garmenting-gallery');
		}
    }
	
	/**
     *  Garmenting Gallery Edit Form Function.
     *
     */
    public function edit_garmenting_gallery($id)
    {
		$data['gallery_data'] = DB::table('tblGarmentingGallery')->select('*')->where(['intID'=>$id])->first();
        return view('backend.capabilities.modify-garmenting-gallery', $data);
    }
	
	/**
     *  Garmenting Gallery Delete Function.
     *
     */
    public function delete_garmenting_gallery($id)
    {
		$delete_garmenting_gallery = DB::table('tblGarmentingGallery')->where('intID', $id)->delete();
		
		if(!empty($delete_garmenting_gallery)){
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
     * Update Garmenting Gallery Function.
     *
     */
    public function update_garmenting_gallery(Request $request)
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
		
		$update_garmenting_gallery = DB::table('tblGarmentingGallery')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_garmenting_gallery){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-garmenting-gallery/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-garmenting-gallery/'.$request->annID);
		}
    }
    
    /**
     * New Design Gallery Form Function.
     *
     */
    public function new_design_gallery()
    {		
        return view('backend.capabilities.new-design-gallery');
    }

    /**
     * Add Design Gallery Banner Function.
     *
     */
    public function add_design_gallery_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/capabilities/gallery/design/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Design Gallery List Function.
     *
     */
    public function design_gallery_list()
    {
		$data['gallery_list'] = DB::table('tblDesignGallery')->select('*')->get();
        return view('backend.capabilities.design-gallery-list', $data);
    }

    /**
     * Add Design Gallery Function.
     *
     */
    public function add_design_gallery(Request $request)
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
		
		$add_design_gallery = DB::table('tblDesignGallery')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_design_gallery){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-design-gallery');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-design-gallery');
		}
    }
	
	/**
     *  Design Gallery Edit Form Function.
     *
     */
    public function edit_design_gallery($id)
    {
		$data['gallery_data'] = DB::table('tblDesignGallery')->select('*')->where(['intID'=>$id])->first();
        return view('backend.capabilities.modify-design-gallery', $data);
    }
	
	/**
     *  Design Gallery Delete Function.
     *
     */
    public function delete_design_gallery($id)
    {
		$delete_design_gallery = DB::table('tblDesignGallery')->where('intID', $id)->delete();
		
		if(!empty($delete_garmenting_gallery)){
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
     * Update Design Gallery Function.
     *
     */
    public function update_design_gallery(Request $request)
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
		
		$update_design_gallery = DB::table('tblDesignGallery')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_design_gallery){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-design-gallery/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-design-gallery/'.$request->annID);
		}
    }
    
    /**
     * New Product Category Form Function.
     *
     */
    public function new_product_category()
    {		
        return view('backend.capabilities.new-product-category');
    }

    /**
     * Add Product Category Banner Function.
     *
     */
    public function add_product_category_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/capabilities/gallery/product-category/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Product Category List Function.
     *
     */
    public function product_category_list()
    {
		$data['category_list'] = DB::table('tblProductCategory')->select('*')->get();
        return view('backend.capabilities.product-category-list', $data);
    }

    /**
     * Add Product Category Function.
     *
     */
    public function add_product_category(Request $request)
    { 
	    $data = $request->input();

		$url = "";

		if(array_key_exists('strURL', $data)){
    		if(is_null($data['strURL'])){
    			$url = str_replace('--', '-', str_replace(' ', '-', str_replace(',', '', str_replace('/', '', str_replace('+', '', str_replace('&', '', strtolower($data['strTitle'])))))));
    		} else {			
    			$url = $data['strURL'];
    		}
		}
		
		$add_product_category = DB::table('tblProductCategory')->insert(['strTitle' => $data['strTitle'], 'strURL' => $url, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_product_category){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-product-category');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-product-category');
		}
    }
	
	/**
     *  Product Category Edit Form Function.
     *
     */
    public function edit_product_category($id)
    {
		$data['category_data'] = DB::table('tblProductCategory')->select('*')->where(['intID'=>$id])->first();
        return view('backend.capabilities.modify-product-category', $data);
    }
	
	/**
     *  Product Category Delete Function.
     *
     */
    public function delete_product_category($id)
    {
		$delete_product_category = DB::table('tblProductCategory')->where('intID', $id)->delete();
		
		if(!empty($delete_product_category)){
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
     * Update Product Category Function.
     *
     */
    public function update_product_category(Request $request)
    {
	    $data = $request->input();
	  
		$url = "";

		if(array_key_exists('strURL', $data)){
    		if(is_null($data['strURL'])){
    			$url = str_replace('--', '-', str_replace(' ', '-', str_replace(',', '', str_replace('/', '', str_replace('+', '', str_replace('&', '', strtolower($data['strTitle'])))))));
    		} else {			
    			$url = $data['strURL'];
    		}
		}
		
		$update_product_category = DB::table('tblProductCategory')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strURL' => $url, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_product_category){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-product-category/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-product-category/'.$request->annID);
		}
    }
	
	
    
}