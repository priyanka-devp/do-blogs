<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Crypt;

use App\Service;
use App\Http\Requests;
use App\Http\Requests\ApplyStoreRequest;
use App\TermsSettings;

use View;
use Input as Input;
use Auth;
use DB;
use Session;
use Mail;
use URL;
use Redirect;
use Image;

class MainController extends Controller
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
     * Login Function.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        
    //   print(crypt::encrypt('$2y$10$cx.bEoz02i77NQZWkIEyt.OJXZaXY7bZyR1POCpO/mf8O7pnrb5Ki'));
      //die();
	    $data = $request->input();

		$validateData = $request->validate([
                        'strEmail' => 'required|email',
                        'strPassword' => 'required'
                        ]);
                        
        $DBUserResult = DB::table('tblDBUser')->where(['strLogin'=>$request->input('strEmail'),'intDBRoleID'=>1])->get();
        $res = json_decode($DBUserResult,true);

        if(sizeof($res)==0){
			Session::flash('msg', "Email Id does not exist. Please register yourself first.");
			Session::flash('msgcolor', "red");
			return redirect('/dashboard');
        } else {
            $encrypted_password = $DBUserResult[0]->strPassword;
            $decrypted_password = crypt::decrypt($encrypted_password);
           // dd($decrypted_password);
            
            if($decrypted_password == $request->input('strPassword')){
                Session::put('userEmail', $DBUserResult[0]->strLogin);
                Session::put('userID', $DBUserResult[0]->intDBUserID);
                Session::put('curUserSession', Session::getId());
                $update_session = DB::table('tblDBUser')->where('intDBUserID', $DBUserResult[0]->intDBUserID)->update(['strSessionID' => Session::getId()]);
			    return redirect('/dashboard');
            } else{
    			Session::flash('msg', "Password Incorrect !!!");
    			Session::flash('msgcolor', "red");
			    return redirect('/dashboard');
            }
		}
    }
    
    /**
     * logout Function.
     *
     */
    public function admin_logout()
    {
		Session::flush();
		return redirect('/dashboard');
    }

    /**
     * New Head Tags Function.
     *
     */
    public function head_tags_form()
    {		
        $data['headGoogleMetaVerification'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 1, 'intConfigCategoryID' => 1001))->first();
        $data['headGoogleAnalytics'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 2, 'intConfigCategoryID' => 1001))->first();
        $data['headFacebookPixel'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 3, 'intConfigCategoryID' => 1001))->first();
        $data['headJSONSchemaCode'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 4, 'intConfigCategoryID' => 1001))->first();
        //$data['pwd'] = crypt::encrypt('Kaiindia$2023#super1');
        return view('backend.setting.new-head-tag', $data);
    }

    /**
     * Update Head Tags Function.
     *
     */
    public function add_head_tags(Request $request)
    {
		$data = $request->input();

        $update_headGoogleMetaVerification = DB::table('tblConfigSetting')->where(array('intType' => 1, 'intConfigCategoryID' => 1001))->update(['strFieldValue' => $data['txtGoogleVerification'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_headGoogleAnalytics = DB::table('tblConfigSetting')->where(array('intType' => 2, 'intConfigCategoryID' => 1001))->update(['strFieldValue' => $data['txtGoogleAnalytics'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_headFacebookPixel = DB::table('tblConfigSetting')->where(array('intType' => 3, 'intConfigCategoryID' => 1001))->update(['strFieldValue' => $data['txtFacebookPixel'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_headJSONSchemaCode = DB::table('tblConfigSetting')->where(array('intType' => 4, 'intConfigCategoryID' => 1001))->update(['strFieldValue' => $data['txtJSONSchema'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_headGoogleMetaVerification && $update_headGoogleAnalytics && $update_headFacebookPixel && $update_headJSONSchemaCode){
			Session::flash('msg', "Head Tags Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/head-tags');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/head-tags');
		}
    }
    
    /**
     * New Footer Script Tags Function.
     *
     */
    public function footer_tags_form()
    {		
        $data['footerScriptTagField1'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 1, 'intConfigCategoryID' => 1002))->first();
        $data['footerScriptTagField2'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 2, 'intConfigCategoryID' => 1002))->first();
        return view('backend.setting.new-footer-tag', $data);
    }

    /**
     * Update Footer Script Tags Function.
     *
     */
    public function add_footer_tags(Request $request)
    {
		$data = $request->input();

        $update_footerScriptTagField1 = DB::table('tblConfigSetting')->where(array('intType' => 1, 'intConfigCategoryID' => 1002))->update(['strFieldValue' => $data['txtScriptTag1'], 'dtModify'=> date("Y-m-d h:i:s")]);
        $update_footerScriptTagField2 = DB::table('tblConfigSetting')->where(array('intType' => 2, 'intConfigCategoryID' => 1002))->update(['strFieldValue' => $data['txtScriptTag2'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_footerScriptTagField1 && $update_footerScriptTagField2){
			Session::flash('msg', "Footer Tags Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/footer-tags');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/footer-tags');
		}
    }
    
    /**
     * Modify Footer Information Function.
     *
     */
    public function modify_footer_info()
    {		
        $data['footerContactInformation'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 1, 'intConfigCategoryID' => 1005))->first();
        $data['footerAbout'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 2, 'intConfigCategoryID' => 1005))->first();
        return view('backend.setting.footer-information', $data);
    }

    /**
     * Update Footer ABout Info Function.
     *
     */
    public function update_footer_about_info(Request $request)
    {
		$data = $request->input();
        $update_footerAbout = DB::table('tblConfigSetting')->where(array('intType' => 2, 'intConfigCategoryID' => 1005))->update(['strFieldValue' => $data['strDescription'], 'strFieldValue2' => $data['txtSectionImage'], 'dtModify'=> date("Y-m-d h:i:s")]);
         
		if($update_footerAbout){
			Session::flash('msg', "Footer Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/modify-footer-info');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/modify-footer-info');
		}
    }

    /**
     * Update Footer Contact Info Function.
     *
     */
    public function update_footer_contact_info(Request $request)
    {
		$data = $request->input();
        $update_footerContactInformation = DB::table('tblConfigSetting')->where(array('intType' => 1, 'intConfigCategoryID' => 1005))->update(['strFieldValue' => $data['strContactDetails'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($update_footerContactInformation){
			Session::flash('msg', "Footer Info Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/modify-footer-info');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/modify-footer-info');
		}
    }
    
    /**
     * Add About Footer Logo Function.
     *
     */
    public function footer_about_logo(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/footerlogo/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    
    /**
     * New Top Header Tags Function.
     *
     */
    public function top_header_form()
    {		
        $data['topHeader'] = DB::table('tblConfigSetting')->select('*')->where(array('intType' => 1, 'intConfigCategoryID' => 1004))->first();
        return view('backend.setting.new-top-header-tag', $data);
    }

    /**
     * Update Top Header Function.
     *
     */
    public function add_top_header(Request $request)
    {
		$data = $request->input();

        $topHeader = DB::table('tblConfigSetting')->where(array('intType' => 1, 'intConfigCategoryID' => 1004))->update(['strFieldValue' => $data['txtScriptTag1'], 'dtModify'=> date("Y-m-d h:i:s")]);
        
		if($topHeader){
			Session::flash('msg', "Top Header Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/top-header');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/top-header');
		}
    }
    
    /**
     * Modify Social Links Function.
     *
     */
    public function modify_social_links()
    {		
        $data['socialLinks'] = DB::table('tblConfigSetting')->select('*')->where(array('intConfigCategoryID' => 1006))->get();
        return view('backend.setting.social-links', $data);
    }

    /**
     * Update Social Links Function.
     *
     */
    public function update_social_links(Request $request)
    {
		$data = $request->input();
        if (array_key_exists('socialLink', $data) && array_key_exists('intType', $data)) {
            
            foreach($data['socialLink'] as $key => $val){
                $updateSocial = DB::table('tblConfigSetting')->where(array('intType' => $data['intType'][$key], 'intConfigCategoryID' => 1006))->update(['strFieldValue' => $val, 'intStatus' => $data['isShowHide'][$key],  'dtModify'=> date("Y-m-d h:i:s")]);
            }
        }
		if($updateSocial){
			Session::flash('msg', "Social Link Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/modify-social-links');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/modify-social-links');
		}
    }
    
    /**
     * Career List Function.
     *
     */
    public function career_list()
    {		
        $data['career_list'] = DB::table('tblJobApplication')->select('*')->get();
        return view('backend.career.list-career', $data);
    }
    
    /**
     * View Job Application Function.
     *
     */
    public function view_job_application($id)
    {		
        $data['jobData'] = DB::table('tblJobApplication')->select('*')->where(array('intID' => $id))->first();
        return view('backend.career.view-job-application', $data);
    }

    /**
     * Update Job Application Status Function.
     *
     */
    public function update_job_application_status(Request $request)
    {
		$data = $request->input();
		//dd($data);

        $updateJobStatus = DB::table('tblJobApplication')->where(array('intID' => $data['frmJobID']))->update(['strComments' => $data['strComments'], 'intStatus' => $data['intStatus'],  'dtModify'=> date("Y-m-d h:i:s")]);

		if($updateJobStatus){
			Session::flash('msg', "Job Status Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect()->back();
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect()->back();
		}
    }
	
	/**
     *  Job Application Delete Function.
     *
     */
    public function delete_job_application($id)
    {
		$delete_job_application = DB::table('tblJobApplication')->where(['intID' => $id])->delete();
		
		if(!empty($delete_job_application)){
			Session::flash('msg', "Job Deleted Successfully!");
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
