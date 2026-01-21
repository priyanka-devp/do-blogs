<?php

namespace App\Http\Controllers\Backend\CMED;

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

class CMEDController extends Controller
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
     * Add Banner Function.
     *
     */
    public function cmed_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/cmed/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename; 
    }

	/**
     *  Region 2 Comsys Info Section Edit Form Function.
     *
     */
    public function region_2_comsys_info()
    {
		$data['cmed_data'] = DB::table('tblPageSection')->select('*')->where(['intID'=> 1])->first();
        return view('backend.cmed.region-2-comsys-info', $data);
    }


    /**
     * Region 2 Comsys Info Section Update Function.
     *
     */
    public function update_region_2_comsys(Request $request)
    {
	    $data = $request->input();

		$bannerUrl = "";

		if(array_key_exists('txtSectionImage', $data)){
    		if(is_null($data['txtSectionImage'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['txtSectionImage'];
    		}
		}
		
	    //dd($bannerUrl);
				
		$update_team = DB::table('tblPageSection')->where('intID', $request->annID)->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'],  'txtSectionDesc' => $data['txtSectionDesc'], 'txtSectionImage' => $bannerUrl, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
       	
		if($update_team){
			Session::flash('msg', "CMED Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/region-2-comsys-info');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/region-2-comsys-info');
		}
    }
    
    /**
     * New CMED Form Function.
     *
     */
    public function new_cmed()
    {	
        return view('backend.cmed.new-cmed');
    }

    /**
     * Add CMED Banner Function.
     *
     */
    public function add_cmed_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/cmed/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  CMED List Function.
     *
     */
    public function cmed_list()
    {
		$data['cmed_list'] = DB::table('tblCMEDPages')->select('*')->get();
        return view('backend.cmed.cmed-list', $data);
    }

    /**
     * Add CMED Function.
     *
     */
    public function add_cmed(Request $request)
    { 
	    $data = $request->input();
//dd($data);

		$url = "";
		$bannerUrl = "";
		$featuredUrl = "";
		$content1Url = "";
		$content2Url = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strBannerImgURL', $data)){
    		if(is_null($data['strBannerImgURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strBannerImgURL'];
    		}
		}
		
		if(array_key_exists('strFeaturedImgURL', $data)){
    		if(is_null($data['strFeaturedImgURL'])){
    			$featuredUrl = "";
    		} else {			
    			$featuredUrl = $data['strFeaturedImgURL'];
    		}
		}
		
		if(array_key_exists('strContent1ImgURL', $data)){
    		if(is_null($data['strContent1ImgURL'])){
    			$content1Url = "";
    		} else {			
    			$content1Url = $data['strContent1ImgURL'];
    		}
		}
		
		if(array_key_exists('strContent2ImgURL', $data)){
    		if(is_null($data['strContent2ImgURL'])){
    			$content2Url = "";
    		} else {			
    			$content2Url = $data['strContent2ImgURL'];
    		}
		}
		
		$add_cmed = DB::table('tblCMEDPages')->insert(['strTitle' => $data['strTitle'], 'strSubTitle' => $data['strSubTitle'], 'txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 
		                                            'strUrl' => $url, 'strBannerImgURL' => $bannerUrl, 'strFeaturedImgURL' => $featuredUrl, 'strContent1ImgURL' => $content1Url, 'strContent2ImgURL' => $content2Url,
		                                             'strExcerpt' => $data['strExcerpt'], 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);
		$new_cmed_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_cmed_id, 'intPageType' => 8, 'txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		
		if($add_cmed && $add_seo_details){
			Session::flash('msg', "CMED  Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-cmed');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-cmed');
		}
    }
	
	/**
     *  CMED Edit Form Function.
     *
     */
    public function edit_cmed($id)
    {
		$data['cmed_data'] = DB::table('tblCMEDPages')->select('*')->where(['intID'=>$id])->first();
		$data['cmed_seo_data'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageType'=>8,'intPageID'=>$id])->first();
        return view('backend.cmed.modify-cmed', $data);
    }
	
	/**
     *  CMED Delete Function.
     *
     */
    public function delete_cmed($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 8])->delete();
		$delete_cmed = DB::table('tblCMEDPages')->where('intID', $id)->delete();
		
		if(!empty($delete_cmed)){
			Session::flash('msg', "CMED Deleted Successfully!");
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
     * Update CMED Function.
     *
     */
    public function update_cmed(Request $request)
    {
	    $data = $request->input();

		$url = "";
		$bannerUrl = "";
		$featuredUrl = "";
		$content1Url = "";
		$content2Url = "";
		
		if(array_key_exists('strUrl', $data)){
    		if(is_null($data['strUrl'])){
    			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['strTitle'])));
    		} else {			
    			$url = $data['strUrl'];
    		}
		}
		
		if(array_key_exists('strBannerImgURL', $data)){
    		if(is_null($data['strBannerImgURL'])){
    			$bannerUrl = "";
    		} else {			
    			$bannerUrl = $data['strBannerImgURL'];
    		}
		}
		
		if(array_key_exists('strFeaturedImgURL', $data)){
    		if(is_null($data['strFeaturedImgURL'])){
    			$featuredUrl = "";
    		} else {			
    			$featuredUrl = $data['strFeaturedImgURL'];
    		}
		}
		
		if(array_key_exists('strContent1ImgURL', $data)){
    		if(is_null($data['strContent1ImgURL'])){
    			$content1Url = "";
    		} else {			
    			$content1Url = $data['strContent1ImgURL'];
    		}
		}
		
		if(array_key_exists('strContent2ImgURL', $data)){
    		if(is_null($data['strContent2ImgURL'])){
    			$content2Url = "";
    		} else {			
    			$content2Url = $data['strContent2ImgURL'];
    		}
		}
		
		$update_cmed = DB::table('tblCMEDPages')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strSubTitle' => $data['strSubTitle'], 'txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 
		                                            'strUrl' => $url, 'strBannerImgURL' => $bannerUrl, 'strFeaturedImgURL' => $featuredUrl, 'strContent1ImgURL' => $content1Url, 'strContent2ImgURL' => $content2Url,
		                                             'strExcerpt' => $data['strExcerpt'], 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

        $update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->annID, 'intPageType' => 8])->update(['txtPageName' => $data['strTitle'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
			
		if($update_cmed){
			Session::flash('msg', "CMED Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-cmed/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-cmed/'.$request->annID);
		}
    }
}