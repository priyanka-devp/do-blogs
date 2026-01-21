<?php

namespace App\Http\Controllers\Backend\Sustainability;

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

class SustainabilityController extends Controller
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
     * New Sustainability Banner Form Function.
     *
     */
    public function new_sustainability_banner_form()
    {
        return view('backend.sustainability.new-sustainability-banner-form');
    }

    /**
     * Add Sustainability Page Banner Function.
     *
     */
    public function add_sustainability_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/sustainability/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }


    /**
     * Add Sustainability Section Images Function.
     *
     */
    public function add_sustainability_section_img(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/sustainability/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    
    /**
     * Add Sustainability Banner Function.
     *
     */
    public function add_sustainability_banner(Request $request)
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
		
		$add_sustainability_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 5, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_sustainability_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-sustainability-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-sustainability-banner-form');
		}
    }
	
	/**
     * Sustainability Banner List Function.
     *
     */
    public function sustainability_banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 5, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.sustainability.list-sustainability-banner', $data);
    }
	
	/**
     *  Sustainability Banner Edit Form Function.
     *
     */
    public function edit_sustainability_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first();        
		//dd($data['services_data']);        
        return view('backend.sustainability.modify-sustainability-banner-form', $data);
    }
	
	/**
     *  Sustainability Banner Delete Function.
     *
     */
    public function delete_sustainability_banner($id)
    {
		$delete_sustainability_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_sustainability_banner)){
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
     * Update Sustainability Banner Function.
     *
     */
    public function update_sustainability_banner(Request $request)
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

		$update_sustainability_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' => $deskBannerUrl, 'txtBnrMob' => $mobBannerUrl, 'txtBnrTab' => $tabBannerUrl, 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 5, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_sustainability_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-sustainability-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-sustainability-banner-form/'.$request->bnrID);
		}
    }
    
    /**
     * Manage Sustainability Mission Content Section Function.
     *
     */
    public function sustainability_mission_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','10')->first(); 
        return view('backend.sustainability.modify-sustainability-mission-content', $data);
    }
    
    /**
     * Update Sustainability Mission Content Section Function.
     *
     */
    public function update_sustainability_mission_content(Request $request)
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

        $update_sustainability_mission_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_sustainability_mission_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/sustainability-mission-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/sustainability-mission-content');
		}
    }
    
    /**
     * Manage Solar Section Function.
     *
     */
    public function solar_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','11')->first(); 
        return view('backend.sustainability.modify-solar-section', $data);
    }
    
    /**
     * Update Solar Section Function.
     *
     */
    public function update_solar_section(Request $request)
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

        $update_solar_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_solar_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/solar-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/solar-section');
		}
    }
    
    /**
     * Manage Water Harvesting Section Function.
     *
     */
    public function water_harvesting_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','12')->first(); 
        return view('backend.sustainability.modify-water-harvesting-section', $data);
    }
    
    /**
     * Update Water Harvesting Section Function.
     *
     */
    public function update_water_harvesting_section(Request $request)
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

        $update_water_harvesting_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_water_harvesting_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/water-harvesting-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/water-harvesting-section');
		}
    } 
    
    /**
     * Manage Wind Energy Section Function.
     *
     */
    public function wind_energy_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','13')->first(); 
        return view('backend.sustainability.modify-wind-energy-section', $data);
    }
    
    /**
     * Update Wind Energy Section Function.
     *
     */
    public function update_wind_energy_section(Request $request)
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

        $update_wind_energy_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_wind_energy_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/wind-energy-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/wind-energy-section');
		}
    }
    
    /**
     * Manage Recycled Yarn Section Function.
     *
     */
    public function recycled_yarn_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','14')->first(); 
        return view('backend.sustainability.modify-recycled-yarn-section', $data);
    }
    
    /**
     * Update Recycled Yarn Section Function.
     *
     */
    public function update_recycled_yarn_section(Request $request)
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

        $update_recycled_yarn_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_recycled_yarn_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/recycled-yarn-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/recycled-yarn-section');
		}
    }
    
    
    /**
     * Manage Initiative Section Function.
     *
     */
    public function initiative_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','15')->first(); 
        return view('backend.sustainability.modify-initiative-section', $data);
    }
    
    /**
     * Update Initiative Section Function.
     *
     */
    public function update_initiative_section(Request $request)
    {
		$data = $request->input();
		
		$imgUrl = ""; $imgUrl2 = "";

		if(array_key_exists('txtSectionImage', $data)){
    		if(is_null($data['txtSectionImage'])){
    			$imgUrl = "";
    		} else {			
    			$imgUrl = $data['txtSectionImage'];
    		}
		}

		if(array_key_exists('txtSectionImage2', $data)){
    		if(is_null($data['txtSectionImage2'])){
    			$imgUrl2 = "";
    		} else {			
    			$imgUrl2 = $data['txtSectionImage2'];
    		}
		}

        $update_initiative_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtSectionImage' => $imgUrl, 'txtSectionImage2' => $imgUrl2, 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_initiative_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/initiative-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/initiative-section');
		}
    }
}