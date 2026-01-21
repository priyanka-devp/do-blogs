<?php

namespace App\Http\Controllers\Backend\NewsLetter;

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

class NewsLetterController extends Controller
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
        
    }
	
	/**
     *  Customer List Function.
     *
     */
    public function newsletter_list ()
    {
		$data['newsletter_list'] = DB::table('tblNewsletterSubscriber')->select('*')->get();
		//dd($data);
        return view('backend.newsletter.list-newsletter', $data);
    }
    
	/**
     *  Export Customer Data Function.
     *
     */
	
	public function export_newsletter_data()
	{
	    $data['newsletter_list'] = DB::table('tblNewsletterSubscriber')->select('*')->get();
    	//dd($data);					 
        $columnHeader = '';  
        $columnHeader = "Sr NO" . "\t"  . "Name". "\t"  . "Email" . "\t";  
        $setData = '';  
        $i = 1;
        foreach($data['newsletter_list'] as $val){ 

        	$srno = $i . "\t";
        	$strName = $val->strFirstName. "\t";
        	$strEmail = $val->strEmail. "\t";

        	$setData .= trim($srno.$strName.$strEmail) . "\n";  
        $i++;
        }  
        header("Content-type: application/octet-stream");  
        header("Content-Disposition: attachment; filename=CMEMS_Newsetter_list_data".strtotime("now").".xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  
          
        return ucwords($columnHeader) . "\n" . $setData . "\n";
	}

	/**
     *  Customer Delete Function.
     *
     */
    public function delete_newsletter($id)
    {
		$delete_newsletter = DB::table('tblNewsletterSubscriber')->where(['intID' => $id])->delete();
		
		if(!empty($delete_newsletter)){
			Session::flash('msg', "Newsletter Deleted Successfully!");
			Session::flash('msgcolor', "green");
			return redirect()->back();	
		}
		else{
			Session::flash('msg', "Somthing went wrong!");
			Session::flash('msgcolor', "red");
			return redirect()->back();	
		}
    }
}
