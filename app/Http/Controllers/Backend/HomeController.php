<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Service;
use Input as Input;
use DB;
use Session;
use App\Http\Requests;
use Mail;
use Redirect;

use Image;


class HomeController extends Controller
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
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('backend.home');
    }

    /**
     * Newsletter List Function.
     *
     */
    public function newsletter_list()
    {
		$data['subscriber_list'] = DB::table('tblNewsletterSubscriber')->select('*')->where('intStatus','1')->get(); 
        return view('backend.newsletter-subscriber.newsletter-subscriber', $data);
    }
	
	
	/**
     *  Export Subscriber Data Function.
     *
     */
	
	public function export_subscriber_data()
	{
	    
		$data['subscriber_list'] = DB::table('tblNewsletterSubscriber')->select('*')->get();
    						 
        $columnHeader = '';  
        $columnHeader = "Sr NO" . "\t"  . "Email" .  "\t"  . "Date" .  "\t";  
        $setData = '';  
        $i = 1;
        foreach($data['subscriber_list'] as $val){ 
            
        	$srno = $i . "\t";
        	$strEmail = $val->strEmail. "\t";
        	$dtCreated = $val->dtCreated. "\t";
        	
        	$setData .= trim($srno.$strEmail.$dtCreated) . "\n";  
        $i++;
        }  
        header("Content-type: application/octet-stream");  
        header("Content-Disposition: attachment; filename=IDEnterprises_email_subscriber_list_data".strtotime("now").".xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  
          
        return ucwords($columnHeader) . "\n" . $setData . "\n";
	}
	
	/**
     *  Subscriber Delete Function.
     *
     */
    public function delete_subscriber($id)
    {
		$delete_subscriber = DB::table('tblNewsletterSubscriber')->where('intID', $id)->delete();		
		
		if(!empty($delete_subscriber)){
			Session::flash('msg', "Subscriber Deleted Successfully!");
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
     * Manage Legacy Section Function.
     *
     */
    public function manage_legacy_section()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','3')->first(); 
        return view('backend.home.manage-legacy-section', $data);
    }

    /**
     * Manage Sustainability Section Function.
     *
     */
    public function manage_sustainability()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','4')->first(); 
        return view('backend.home.manage-sustainability', $data);
    }
    
    /**
     * Update Legacy Section Function.
     *
     */
    public function update_legacy_section(Request $request)
    {
		$data = $request->input();

        $update_legacy_section = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtLinkURL' => $data['txtLinkName'], 'txtLinkURL' => $data['txtLinkURL'], 'txtSectionDesc' => $data['txtSectionDesc'], 'txtSectionDesc2' => $data['txtSectionDesc2'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_legacy_section){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/manage-legacy-section');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/manage-legacy-section');
		}
    }
    
    /**
     * Update Sustainability Function.
     *
     */
    public function update_sustainability(Request $request)
    {
		$data = $request->input();

        $update_sustainability = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSubTitle' => $data['txtSubTitle'], 'txtLinkURL' => $data['txtLinkName'], 'txtLinkURL' => $data['txtLinkURL'], 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_sustainability){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/manage-sustainability');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/manage-sustainability');
		}
    }
    
    /**
     * New Event Form Function.
     *
     */
    public function new_event()
    {		
        return view('backend.event.new-event');
    }

    /**
     * Add Event Banner Function.
     *
     */
    public function add_event_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/event/banner/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Event List Function.
     *
     */
    public function event_list()
    {
		$data['event_list'] = DB::table('tblEventsGallery')->select('*')->where(['intGalleryType'=>1])->get();
        return view('backend.event.event-list', $data);
    }

    /**
     * Add Event Function.
     *
     */
    public function add_event(Request $request)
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
		
		$add_event = DB::table('tblEventsGallery')->insert(['intGalleryType'=>1, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_event){
			Session::flash('msg', "Event Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-event');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-event');
		}
    }
	
	/**
     *  Event Edit Form Function.
     *
     */
    public function edit_event($id)
    {
		$data['event_data'] = DB::table('tblEventsGallery')->select('*')->where(['intID'=>$id])->first();
        return view('backend.event.modify-event', $data);
    }
	
	/**
     *  Event Delete Function.
     *
     */
    public function delete_event($id)
    {
		$delete_event = DB::table('tblEventsGallery')->where('intID', $id)->delete();
		
		if(!empty($delete_event)){
			Session::flash('msg', "Event Deleted Successfully!");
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
     * Update Event Function.
     *
     */
    public function update_event(Request $request)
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
		
		$update_event = DB::table('tblEventsGallery')->where('intID', $request->annID)->update(['intGalleryType'=>1, 'strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_event){
			Session::flash('msg', "Event Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-event/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-event/'.$request->annID);
		}
    }
    
    /**
     * New Matrix Equilibrium Form Function.
     *
     */
    public function new_matrix_equ()
    {		
        return view('backend.matrix-equ.new-matrix-equ');
    }

    /**
     * Add Matrix Equilibrium Banner Function.
     *
     */
    public function add_matrix_equ_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/matrix-equilibrium/banner/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
	
	/**
     *  Matrix Equilibrium List Function.
     *
     */
    public function matrix_equ_list()
    {
		$data['matrix_equ_list'] = DB::table('tblMatrixEquilibrium')->select('*')->get();
        return view('backend.matrix-equ.matrix-equ-list', $data);
    }

    /**
     * Add Matrix Equilibrium Function.
     *
     */
    public function add_matrix_equ(Request $request)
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
		
		$add_matrix_equ = DB::table('tblMatrixEquilibrium')->insert(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus']]);

		if($add_matrix_equ){
			Session::flash('msg', "Info Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/new-matrix-equ');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/new-matrix-equ');
		}
    }
	
	/**
     *  Matrix Equilibrium Edit Form Function.
     *
     */
    public function edit_matrix_equ($id)
    {
		$data['matrix_equ_data'] = DB::table('tblMatrixEquilibrium')->select('*')->where(['intID'=>$id])->first();
        return view('backend.matrix-equ.modify-matrix-equ', $data);
    }
	
	/**
     *  Matrix Equilibrium Delete Function.
     *
     */
    public function delete_matrix_equ($id)
    {
		$delete_matrix_equ = DB::table('tblMatrixEquilibrium')->where('intID', $id)->delete();
		
		if(!empty($delete_matrix_equ)){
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
     * Update Matrix Equilibrium Function.
     *
     */
    public function update_matrix_equ(Request $request)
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
		
		$update_matrix_equ = DB::table('tblMatrixEquilibrium')->where('intID', $request->annID)->update(['strTitle' => $data['strTitle'], 'strImageURL' => $bannerUrl, 'strDescription' => $data['strDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		if($update_matrix_equ){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/edit-matrix-equ/'.$request->annID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/edit-matrix-equ/'.$request->annID);
		}
    }

    /**
     * Manage Event Content Function.
     *
     */
    public function event_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','18')->first(); 
        return view('backend.event.modify-event-content', $data);
    }
    
    /**
     * Update Event Content Function.
     *
     */
    public function update_event_content(Request $request)
    {
		$data = $request->input();
		
        $update_event_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_event_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/event-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/event-content');
		}
    }

    /**
     * Manage Matrix Equilibrium Content Function.
     *
     */
    public function matrix_equilibrium_content()
    {
		$data['pagedata'] = DB::table('tblPageSection')->select('*')->where('intID','19')->first(); 
        return view('backend.matrix-equ.modify-matrix-equ-content', $data);
    }
    
    /**
     * Update Matrix Equilibrium Content Function.
     *
     */
    public function update_matrix_equilibrium_content(Request $request)
    {
		$data = $request->input();
		
        $update_matrix_equilibrium_content = DB::table('tblPageSection')->where(array('intID' => $request->intID))->update(['txtMainTitle' => $data['txtMainTitle'], 'txtSectionDesc' => $data['txtSectionDesc'],'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_matrix_equilibrium_content){
			Session::flash('msg', "Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/event-content');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/event-content');
		}
    }
	
}
