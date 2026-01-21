<?php

namespace App\Http\Controllers\Backend\Category;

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

class CategoryController extends Controller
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
     * New Category Function.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function new_category()
    {
		$data['category_list'] = DB::table('tblCategory')->select('*')->get();
        return view('backend.category.new-category', $data);
    }

    /**
     * Add Category Banner Function.
     *
     */
    public function add_category_image(Request $request)
    {
        request()->validate([
            'fileCatThumb' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'filePopThumb' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
         ]);
       
	     $file = $request->file;
         $image_name = time(). '.' . $file->getClientOriginalExtension();
         $destinationPath = public_path('/admin/assets/images/catalog/category/'.$request->filetype.'/');
         $resize_image = Image::make($file->getRealPath());
         //dd($request->file);
         
    	 $resize_image->resize(500, 500, function($constraint){
          $constraint->aspectRatio();
         })->resizeCanvas(500, 500, 'center', false, '#ffffff')->save($destinationPath . '/' . $image_name);
    
         $destinationPath = public_path('/admin/assets/images/catalog/category/'.$request->filetype.'/original/');
    
         $file->move($destinationPath, $image_name);
 
		 echo $image_name;        
    }

    /**
     * Add Promotion Banner Function.
     *
     */
    public function add_promotion_banner(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/catalog/category/'.$request->filetype.'/'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;        
    }

    /**
     * Add Category Function.
     *
     */
    public function add_category(Request $request)
    {
		//dd($request); 
		 
	    $data = $request->input();
		$url = "";
		if(is_null($data['strCatURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strCatURL'];
		}
		
		$add_category = DB::table('tblCategory')->insert(['strName' => $data['strName'],  'intParentCategoryID' =>$data['intParentCategoryID'], 'strDescription' =>$data['strDescription'], 'strCatThumbnail' =>$data['strCatThumbnail'], 'strCatImage' => $data['strCatImage'], 'strCatURL' => $url, 'isMenu' => $data['isMenu'], 'isNew' => $data['isNew'], 'isSale' =>$data['isSale'], 
		'isPopular' => $data['isPopular'], 'isFeatured' => $data['isFeatured'], 'intFeatureOrder' => $data['intFeatureOrder'], 'strPromoBanner' =>$data['strPromoBanner'], 'intOrder' => $data['intOrder'], 'intStatus' =>$data['intStatus']]);
		
		$new_category_id = DB::getPDO()->lastInsertId();
		
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_category_id, 'intPageType' => 7, 'txtPageName' => $data['strName'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($add_category){
			Session::flash('msg', "Category Added Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/new-category');
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/new-category');
		}
    }
	
	/**
     *  Category List Function.
     *
     */
    public function category_list()
    {
		$data['category_list'] = DB::table('tblCategory')->select('*')->where('intID','<>','1')->get();
        return view('backend.category.category-list', $data);
    }
	
	/**
     *  Category Edit Form Function.
     *
     */
    public function edit_category($id)
    {
		$data['category_data'] = DB::table('tblCategory as cat')->join('tblPageSeoDetails as seo','cat.intID', '=', 'seo.intPageID')->select(DB::raw("cat.*, seo.*, cat.intStatus as catStatus"))->where(['cat.intID' => $id, 'seo.intPageType' => 7])->first();

		$data['category_list'] = DB::table('tblCategory')->select('*')->get();
		$intParentCat = DB::table('tblCategory')->select('*')->where('intID', $id)->pluck('intParentCategoryID')->first();
		
		$catID = $id;
		if($intParentCat>1){
		    $catID = $intParentCat;
		}
		
		$data['get_product_category'] = DB::table('tblProductCategory')->select('*')->where('intCategoryID', $catID)->get();
		
		//dd($data['get_product_category']);        
        return view('backend.category.modify-category', $data);
    }
	
	/**
     *  Category Delete Function.
     *
     */
    public function delete_category($id)
    {
		$delete_pageseodetails = DB::table('tblPageSeoDetails')->where(['intPageID' => $id, 'intPageType' => 7])->delete();
		$delete_category = DB::table('tblCategory')->where('intID', $id)->delete();
		
		if(!empty($delete_category)){
			Session::flash('msg', "Category Deleted Successfully!");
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
     * Update Service Function.
     *
     */
    public function update_category(Request $request)
    {
		$data = $request->input();	
		//dd($data);
		$url = "";
		if(is_null($data['strCatURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strCatURL'];
		}
		
		$update_category = DB::table('tblCategory')->where('intID', $request->catID)->update(['strName' => $data['strName'],  'intParentCategoryID' =>$data['intParentCategoryID'], 'strDescription' =>$data['strDescription'], 'strCatThumbnail' =>$data['strCatThumbnail'], 'strCatImage' => $data['strCatImage'], 'strCatURL' => $url, 'isMenu' => $data['isMenu'], 'isNew' => $data['isNew'], 'isSale' =>$data['isSale'], 
		'isPopular' => $data['isPopular'], 'isFeatured' => $data['isFeatured'], 'intFeatureOrder' => $data['intFeatureOrder'], 'strPromoBanner' =>$data['strPromoBanner'], 'intOrder' => $data['intOrder'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		$update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageID' => $request->catID, 'intPageType' => 7])->update(['txtPageName' => $data['strName'], 'txtPageURL' => $url, 'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		
		if(!is_null($request->intRelatedPrd)){
            $delete_related_product  = DB::table('tblProductRelated')->where(['intCategoryID' =>  $request->catID])->delete();
		    $prdID = $request->intRelatedPrd;
    		for($i=0; $i<count($prdID); $i++){
    		    $add_related_product = DB::table('tblProductRelated')->insert(['intPrdVariantID' => $prdID[$i], 'intCategoryID' => $request->catID, 'intStatus' => 1]);
    		}
		}
		
		if(!is_null($request->intBestSellerPrd)){
            $delete_bestseller_product  = DB::table('tblProductBestSeller')->where(['intCategoryID' =>  $request->catID])->delete();
		    $prdID = $request->intBestSellerPrd;
    		for($i=0; $i<count($prdID); $i++){
    		    $add_related_product = DB::table('tblProductBestSeller')->insert(['intPrdVariantID' => $prdID[$i], 'intCategoryID' => $request->catID, 'intStatus' => 1]);
    		}
		}
		
		if($update_category){
			Session::flash('msg', "Category Updated Successfully.");
			Session::flash('msgcolor', "green");
			return redirect('/admin/edit-category/'.$request->catID);
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/edit-category/'.$request->catID);
		}
    }
}
