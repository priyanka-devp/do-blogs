<?php

namespace App\Http\Controllers\Backend\Opening;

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

class CurrentOpening extends Controller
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
    public function current_opening()
    { 
        return view('backend.current-opening.current-opening');
    }
    public function add_opening(Request $request)
    { 
	    $data = $request->input();
		
		$current_opening = DB::table('tblCurrentOpening')->insert(['currentdate' => $data['currentdate'],'currentlocation' => $data['currentlocation'], 'currentparagraph' => $data['currentparagraph'],'intStatus' => $data['intStatus'], 'created_by' => date("Y-m-d h:i:s")]);
		
		
		if($current_opening){
			Session::flash('msg', "Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/backend/current-opening');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/backend/current-opening');
		}
    }
    public function update_opening(Request $request)
    {
	    $data = $request->input();
		
		$update_opening = DB::table('tblCurrentOpeningSettings')->where('status', $request->bgID)->update(['status' => $data['status']]);
		
		if($update_blog_category){
			Session::flash('msg', "Blog Category Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/edit-blog-category-form/'.$request->bgID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/edit-blog-category-form/'.$request->bgID);
		}
    }

    // public function opening_list()
    // {
	// 	$data['opening_list'] = DB::table('tblCurrentOpening')->select('*')->get();
    //     return view('backend.current-opening.current-opening', $data);
    // }
} 
