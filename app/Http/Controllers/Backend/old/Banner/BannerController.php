<?php

namespace App\Http\Controllers\Backend\Banner;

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

class BannerController extends Controller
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
     * New Banner Form Function.
     *
     */
    public function new_banner_form()
    {
        return view('backend.banner.new-banner-form');
    }

    /**
     * Add Page Banner Function.
     *
     */
    public function add_page_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/home-banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add Banner Function.
     *
     */
    public function add_banner(Request $request)
    {
		 //dd($request->txtName); 
	    $data = $request->input();

		$add_banner = DB::table('tblPageBanner')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' =>$data['txtBnrDsktp'], 'txtBnrMob' => $data['txtBnrMob'], 'txtBnrTab' => $data['txtBnrTab'], 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 1, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_banner){
			Session::flash('msg', "Banner Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-banner-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-banner-form');
		}
    }
	
	/**
     *  Banner List Function.
     *
     */
    public function banner_list()
    {
		$data['banner_list'] = DB::table('tblPageBanner')->select('*')->where(['intPageID' => 1, 'intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.banner.list-banner', $data);
    }
	
	/**
     *  Banner Edit Form Function.
     *
     */
    public function edit_banner_form($id)
    {
		$data['banner_data'] = DB::table('tblPageBanner')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first();        
		//dd($data['services_data']);        
        return view('backend.banner.modify-banner-form', $data);
    }
	
	/**
     *  Banner Delete Function.
     *
     */
    public function delete_banner($id)
    {
		$delete_banner = DB::table('tblPageBanner')->where('intID', $id)->delete();
		
		if(!empty($delete_banner)){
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
     * Update Banner Function.
     *
     */
    public function update_banner(Request $request)
    {
		$data = $request->input();	


		$update_banner = DB::table('tblPageBanner')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' =>$data['txtBnrDsktp'], 'txtBnrMob' => $data['txtBnrMob'], 'txtBnrTab' => $data['txtBnrTab'], 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 1, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_banner){
			Session::flash('msg', "Banner Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-banner-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-banner-form/'.$request->bnrID);
		}
    }
    
    /**
     * New Featured Section Form Function.
     *
     */
    public function new_featured_section_form()
    {
        return view('backend.featured.new-featured-section-form');
    }

    /**
     * Add Page Featured Section Function.
     *
     */
    public function add_page_featured_section(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/home-featured-section/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add Featured Section Function.
     *
     */
    public function add_featured_section(Request $request)
    {
		 //dd($request->txtName); 
	    $data = $request->input();

		$add_banner = DB::table('tblFeaturedImage')->insert(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' =>$data['txtBnrDsktp'], 'txtBnrMob' => $data['txtBnrMob'], 'txtBnrTab' => $data['txtBnrTab'], 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 1, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus']]);
		
		if($add_banner){
			Session::flash('msg', "Featured Image Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/new-featured-section-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/new-featured-section-form');
		}
    }
	
	/**
     *  Featured Section List Function.
     *
     */
    public function featured_section_list()
    {
		$data['banner_list'] = DB::table('tblFeaturedImage')->select('*')->where(['intPageType' => 1, 'intStatus' => 1])->orderBy('intOrder', 'ASC')->get();
        return view('backend.featured.list-featured-section', $data);
    }
	
	/**
     *  Edit Featured Section Form Function.
     *
     */
    public function edit_featured_section_form($id)
    {
		$data['banner_data'] = DB::table('tblFeaturedImage')->select('*')->where(['intID' => $id, 'intPageType' => 1, 'intStatus' => 1])->first();        
		//dd($data['services_data']);        
        return view('backend.featured.modify-featured-section-form', $data);
    }
	
	/**
     *  Delete Featured Section Function.
     *
     */
    public function delete_featured_section($id)
    {
		$delete_banner = DB::table('tblFeaturedImage')->where('intID', $id)->delete();
		
		if(!empty($delete_banner)){
			Session::flash('msg', "Featured Image Deleted Successfully!");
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
     * Update Banner Function.
     *
     */
    public function update_featured_section(Request $request)
    {
		$data = $request->input();				
		$update_banner = DB::table('tblFeaturedImage')->where('intID', $request->bnrID)->update(['txtBtnName' => $data['txtBtnName'], 'txtBtnURL' => $data['txtBtnURL'], 'txtBnrDsktp' =>$data['txtBnrDsktp'], 'txtBnrMob' => $data['txtBnrMob'], 'txtBnrTab' => $data['txtBnrTab'], 'txtBnrMainHeading' => $data['txtBnrMainHeading'], 'txtBnrSubHeading' => $data['txtBnrSubHeading'], 'intOrder' => $data['intOrder'], 'intAlign' =>$data['intAlign'], 'intPageID' => 1, 'intPageType' => 1, 'intBlackOverlay' =>$data['intBlackOverlay'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_banner){
			Session::flash('msg', "Featured Image Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-featured-section-form/'.$request->bnrID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-featured-section-form/'.$request->bnrID);
		}
    }    
}
