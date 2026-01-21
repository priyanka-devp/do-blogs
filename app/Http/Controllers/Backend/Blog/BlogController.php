<?php

namespace App\Http\Controllers\Backend\Blog;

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

class BlogController extends Controller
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
     * New Blog Category Form Function.
     *
     */
    public function new_blog_category_form()
    {		
		$data['blogCategory'] = DB::table('tblBlogCategory')->select('*')->get();
        return view('backend.blog.new-blog-category-form',$data);
    }

    /**
     * Add Blog Category Banner Function.
     *
     */
    public function add_blog_category_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/blog/category/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add Blog Category Function.
     *
     */
    public function add_blog_category(Request $request)
    { 
	    $data = $request->input();
		$url = "";
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		$add_blog_category = DB::table('tblBlogCategory')->insert(['txtName' => $data['txtName'], 'txtURL' => $url, 'txtCatDsktp' =>$data['txtCatDsktp'], 'intParentCategoryID' => $data['intParentCategoryID'], 
		'txtShortDescription' => $data['txtShortDescription'], 'intStatus' =>$data['intStatus']]);
		
		$new_blog_category_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_blog_category_id, 'intPageType' => 4, 'txtPageName' => $data['txtName'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_blog_category){
			Session::flash('msg', "Blog Category Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('new-blog-category-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('new-blog-category-form');
		}
    }
	
	/**
     *  Blog Category List Function.
     *
     */
    public function blog_category_list()
    {
		$data['blog_category_list'] = DB::table('tblBlogCategory')->select('*')->get();
        return view('backend.blog.blog-category-list', $data);
    }
	
	/**
     *  Blog Category Edit Form Function.
     *
     */
    public function edit_blog_category_form($id)
    {
		$data['blog_category_data'] = DB::table('tblBlogCategory as bc')->join('tblPageSeoDetails as seo','bc.intID', '=', 'seo.intPageID')->select(DB::raw("bc.*, seo.*, bc.intStatus as bcStatus"))->where(['bc.intID' => $id, 'seo.intPageType' => 4])->first();
		$data['blogCategory'] = DB::table('tblBlogCategory')->select('*')->get();
		      
        return view('backend.blog.modify-blog-category-form', $data);
    }
	
	/**
     *  Blog Category Delete Function.
     *
     */
    public function delete_blog_category($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 4])->delete();
		$delete_blog_category = DB::table('tblBlogCategory')->where('intID', $id)->delete();
		
		if(!empty($delete_blog_category)){
			Session::flash('msg', "Blog Category Deleted Successfully!");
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
     * Update Blog Category Function.
     *
     */
    public function update_blog_category(Request $request)
    {
	    $data = $request->input();
		$url = "";
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		$update_blog_category = DB::table('tblBlogCategory')->where('intID', $request->bgID)->update(['txtName' => $data['txtName'], 'txtURL' => $url, 'txtCatDsktp' =>$data['txtCatDsktp'], 'intParentCategoryID' => $data['intParentCategoryID'], 
		'txtShortDescription' => $data['txtShortDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		$update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->bgID, 'intPageType' => 4])->update(['txtPageName' => $data['txtName'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($update_blog_category){
			Session::flash('msg', "Blog Category Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-blog-category-form/'.$request->bgID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-blog-category-form/'.$request->bgID);
		}
    }

    /**
     * New Blog Form Function.
     *
     */
    public function new_blog_form()
    {		
		$data['blogCategory'] = DB::table('tblBlogCategory')->select('*')->get();
		$data['blogAuthorName'] = DB::table('tblAuthor')->select('*')->get();
        return view('backend.blog.new-blog-form',$data);
    }

    /**
     * Add Blog Banner Function.
     *
     */
    public function add_blog_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/blog/banner/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    /**
     * Add Featured Blog
     *
     */
    public function add_featured_blog(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/featured/'.$request->scrType.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add Blog Category Function.
     *
     */
    public function add_blog(Request $request)
    { 
	    $data = $request->input();
		$url = "";
		$cat = "";
		$intAuthor = 1;
		
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		if(array_key_exists('intCategory', $data)){
    		if(is_null($data['intCategory'])){
    			$cat = "";
    		} else {			
    			$cat = implode(',', $request->intCategory);
    		}
		}
		
		if($data['intAuthor']==0){
			$intAuthor = 1;
		} else {			
			$intAuthor = $data['intAuthor'];
		}
		 //$cat = implode(',',$request->intCategory);
		
       // dd($cat);
		
		$add_blog = DB::table('tblBlog')->insert(['intCategory' => $cat,'intAuthor' => $intAuthor, 'txtName' => $data['txtName'],'strReadTime' => $data['strReadTime'],'txtURL' => $url,'txtFeature' =>$data['txtFeature'], 'txtBnrDsktp' =>$data['txtBnrDsktp'], 'txtBnrTab' =>$data['txtBnrTab'], 'txtBnrMob' =>$data['txtBnrMob'], 'txtBnrHeading' => $data['txtBnrHeading'], 
		'txtExcerpt' => $data['txtExcerpt'], 'txtShortDescription' => $data['txtShortDescription'],'txtFAQ' => $data['txtFAQ'], 'intStatus' =>$data['intStatus'],'intFeatureCat' =>$data['intFeatureCat'],'dtCreated' =>  date('Y-m-d h:i:s', strtotime($data['dtCreated']))]);
		
		$new_blog_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_blog_id, 'intPageType' => 5, 'txtPageName' => $data['txtName'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_blog){
			Session::flash('msg', "Blog Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('new-blog-form');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('new-blog-form');
		}
    }
	
	/**
     *  Blog List Function.
     *
     */
    public function blog_list()
    {
		$data['blog_list'] = DB::table('tblBlog')->select('*')->orderBy('intID','desc')->get();
        return view('backend.blog.blog-list', $data);
    }
	
	/**
     *  Blog Edit Form Function.
     *
     */
    public function edit_blog_form($id)
    {
		$data['blog_data'] = DB::table('tblBlog as blog')->join('tblPageSeoDetails as seo','blog.intID', '=', 'seo.intPageID')->select(DB::raw("blog.*, seo.*, blog.intStatus as blogStatus"))->where(['blog.intID' => $id, 'seo.intPageType' => 5])->first();
		$data['blogCategory'] = DB::table('tblBlogCategory')->select('*')->get();
		$data['blogAuthorName'] = DB::table('tblAuthor')->select('*')->get();   
        return view('backend.blog.modify-blog-form', $data);
    }
	
	/**
     *  Blog Delete Function.
     *
     */
    public function delete_blog($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 5])->delete();
		$delete_blog = DB::table('tblBlog')->where('intID', $id)->delete();
		
		if(!empty($delete_blog)){
			Session::flash('msg', "Blog Deleted Successfully!");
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
     * Update Blog Function.
     *
     */
    public function update_blog(Request $request)
    {
	    $data = $request->input();
		$url = "";
	    $cat = "";
		$intAuthor = 1;
		
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		if(array_key_exists('intCategory', $data)){
    		if(is_null($data['intCategory'])){
    			$cat = "";
    		} else {			
    			$cat = implode(',', $request->intCategory);
    		}
		}
	
	  if($data['intAuthor']==0){
			$intAuthor = 1;
		} else {			
			$intAuthor = $data['intAuthor'];
		}
		
		$update_blog = DB::table('tblBlog')->where('intID', $request->blogID)->update(['intCategory' => $cat,'intAuthor' => $intAuthor,'strReadTime' => $data['strReadTime'],'txtName' => $data['txtName'],'txtURL' => $url,'txtFeature' =>$data['txtFeature'] ,'txtBnrDsktp' =>$data['txtBnrDsktp'], 'txtBnrTab' =>$data['txtBnrTab'], 'txtBnrMob' =>$data['txtBnrMob'], 'txtBnrHeading' => $data['txtBnrHeading'], 
		'txtExcerpt' => $data['txtExcerpt'], 'txtShortDescription' => $data['txtShortDescription'],'txtFAQ' => $data['txtFAQ'], 'intStatus' =>$data['intStatus'],'intFeatureCat' =>$data['intFeatureCat'], 'dtModify'=> date("Y-m-d h:i:s"),'dtCreated' =>  date('Y-m-d h:i:s', strtotime($data['dtCreated']))]);
		
		$update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->blogID, 'intPageType' => 5])->update(['txtPageName' => $data['txtName'],'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($update_blog){
			Session::flash('msg', "Blog Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect()->back();
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect()->back();
		}
    }
	

    /**
     * Add Blog Description Image Function.
     *
     */
    public function add_blog_description_image(Request $request)
    {
		//dd('hello');
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/blog/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    
    /**
     * Banner Image
     *
     */
    public function uncategorized()
    {		
		
        return view('backend.blog.banner-image');
    }
    
    /**
     *  Author Function.
     *
     */
    public function add_new_author_name()
    {
		$data['blogAuthor'] = DB::table('tblAuthor')->select('*')->get();
        return view('backend.blog.add-new-author',$data);
    }
    
     /**
     *  Author List Function.
     *
     */
    public function get_author_list()
    {
		$data['blog_Author_list'] = DB::table('tblAuthor')->select('*')->get();
        return view('backend.blog.author-list',$data);
    }
    
     /**
     * Add Blog Auhtor Banner Function.
     *
     */
    public function add_blog_author_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/blog/auhtor/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }
    
    /**
     * Add Blog Author Function.
     *
     */
    public function add_blog_author(Request $request)
    { 
	    $data = $request->input();
	    
		$url = "";
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtAuthorName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		$add_blog_author = DB::table('tblAuthor')->insert(['txtAuthorName' => $data['txtAuthorName'], 'txtURL' => $url, 'txtCatDsktp' =>$data['txtCatDsktp'],'txtShortDescription' => $data['txtShortDescription'], 'intStatus' =>$data['intStatus']]);
		
		$new_blog_category_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_blog_category_id, 'intPageType' => 6, 'txtPageName' => $data['txtAuthorName'], 'txtPageURL' => $url, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);	
		
		if($add_blog_author){
			Session::flash('msg', "Author Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect()->back();
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect()->back();
		}
    }
    
    /**
     *  Blog Author Edit Form Function.
     *
     */
    public function edit_blog_author_form($id)
    {
        $data['blogAuthor'] = DB::table('tblAuthor')->select('*')->first();
       
        return view('backend.blog.modify-blog-author-form', $data);
    }
    
    /**
     * Update Author Function.
     *
     */
    public function update_author_name(Request $request)
    {
	   $data = $request->input();
		$url = "";
		if(is_null($data['txtURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', strtolower($data['txtAuthorName'])));
		} else {			
			$url = $data['txtURL'];
		}
		
		$update_author_name = DB::table('tblAuthor')->where('intID', $request->bgID)->update(['txtAuthorName' => $data['txtAuthorName'], 'txtURL' => $url, 'txtCatDsktp' =>$data['txtCatDsktp'], 
		'txtShortDescription' => $data['txtShortDescription'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		$update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->bgID, 'intPageType' => 6])->update(['txtPageName' => $data['txtAuthorName'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($update_author_name){
			Session::flash('msg', "Blog Category Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/edit-blog-author-form/'.$request->bgID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/edit-blog-author-form/'.$request->bgID);
		}
    }
    
    /**
     *  Blog Author Delete Function.
     *
     */
    public function delete_author($id)
    {
		
		$delete_author = DB::table('tblAuthor')->where('intID', $id)->delete();
		
		if(!empty($delete_author)){
			Session::flash('msg', "Blog Author Deleted Successfully!");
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