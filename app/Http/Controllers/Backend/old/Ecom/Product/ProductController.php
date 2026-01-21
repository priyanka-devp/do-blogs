<?php

namespace App\Http\Controllers\Backend\Product;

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

class ProductController extends Controller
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
     * Check Sku Form Function.
     *
     */
    public function check_sku(Request $request)
    {
	    $data = $request->input();
	    
		$sku = DB::table('tblProductVariant')->select('*')->where('strSKU', $data['sku'])->get();
        if($sku->count()){
          return 'true';
        } else {
          return 'false';
        }
    }

    /**
     * New Product Function.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function new_product()
    {
		$data['category_list'] = DB::table('tblCategory')->select('*')->orderBy('intID', 'ASC')->get();
        return view('backend.product.new-product', $data);   
    }
    
    /**
     * New Product Function.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function new_product_test()
    {
		$data['attribute_list'] = DB::table('tblProductAttributesOption')->select('*')->orderBy('intID', 'ASC')->get();
		$data['category_list'] = DB::table('tblCategory')->select('*')->orderBy('intID', 'ASC')->get();
        return view('backend.product.new-product-test', $data);   
    }
    
    /**
     * Get Product Attribute Value Function.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function get_PA_option(Request $request)
    {
	    $data = $request->input();
		$data['attribute_value_list'] = DB::table('tblProductAttributesOptionValue')->select('*')->where('intPAOptionID', $data['intPAOptionID'])->orderBy('intID', 'ASC')->get();
        return $data['attribute_value_list'];   
    }
    
    /**
     * Add Product Function.
     *
     */
    public function add_product(Request $request)
    {
	    $data = $request->input();
		
		if(is_null($request->strCategoryID)){
		    $catID = null;
		} else {
		    $catID = implode(',', $request->strCategoryID);
		}

    	$add_product = DB::table('tblProduct')->insert(['strName' => $data['strName'], 'strSearchTags' => $data['strSearchKeywords'], 'strCategoryID' => $catID, 'intStatus' =>$data['intStatus']]);
		$new_product_id = DB::getPDO()->lastInsertId();
		
		foreach($data['prdDescFldName'] as $key => $val){
		    $add_product_description = DB::table('tblProductDescription')->insert(['intProductID' => $new_product_id, 'txtFieldName' => $data['prdDescFldName'][$key], 'txtFieldValue' => $data['str'.$data['prdDescFldName'][$key]]]);   
		}
		
		if(!is_null($request->strCategoryID)){
		    $catID = $request->strCategoryID;
    		for($i=0; $i<count($catID); $i++){
    		    $add_product_category = DB::table('tblProductCategory')->insert(['intProductID' => $new_product_id, 'intCategoryID' => $catID[$i], 'intStatus' => $data['intStatus']]);
    		}
		}
		
		if($add_product_description){
		    if (isset($data['isVariantSubmit'])) {
    			return redirect('/admin/new-product-variant/'.$new_product_id);
		    } else {
    			Session::flash('msg', "Product Added Successfully.");
    			Session::flash('msgcolor', "green");
    			return redirect('/admin/new-product');
		    }
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/new-product');
		}
    }
    
    
	/**
     *  Product List Function.
     *
     */
    public function product_list()
    {
		$data['product_list'] = DB::table('tblProduct')->select('*')->get();
        return view('backend.product.product-list', $data);
    }
    
	/**
     *  Product Edit Form Function.
     *
     */
    public function edit_product($id)
    {
		$data['category_list'] = DB::table('tblCategory')->select('*')->orderBy('intID', 'ASC')->get();
		$data['get_product'] = DB::table('tblProduct')->select('*')->where('intID', $id)->first(); 	
		$data['get_product_category'] = DB::table('tblProductCategory')->select('*')->where('intProductID', $id)->get(); 
		$data['get_product_description'] = DB::table('tblProductDescription')->select('*')->where('intProductID', $id)->get(); 
		$data['get_product_variant'] = DB::table('tblProductVariant')->select('*')->where('intProductID', $id)->get(); 
		
        return view('backend.product.modify-product', $data);
    } 
    
    /**
     * Update Product Function.
     *
     */
    public function update_product(Request $request){
	    $data = $request->input();
	    //dd($data['prdDescFldName']);
		
		if(is_null($request->strCategoryID)){
		    $catID = null;
		} else {
		    $catID = implode(',', $request->strCategoryID);
		}

    	$update_product = DB::table('tblProduct')->where('intID', $request->prdID)->update(['strName' => $data['strName'], 'strSearchTags' => $data['strSearchKeywords'], 'strCategoryID' => $catID, 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);

		$delete_product_description = DB::table('tblProductDescription')->where(['intProductID' =>  $request->prdID])->delete();
		$delete_product_category  = DB::table('tblProductCategory')->where(['intProductID' =>  $request->prdID])->delete();
		
		foreach($data['prdDescFldName'] as $key => $val){
		    $add_product_description = DB::table('tblProductDescription')->insert(['intProductID' => $request->prdID, 'txtFieldName' => $data['prdDescFldName'][$key], 'txtFieldValue' => $data['str'.$data['prdDescFldName'][$key]]]);   
		}
		
		if(!is_null($request->strCategoryID)){
		    $catID = $request->strCategoryID;
    		for($i=0; $i<count($catID); $i++){
    		    $add_product_category = DB::table('tblProductCategory')->insert(['intProductID' => $request->prdID, 'intCategoryID' => $catID[$i], 'intStatus' => $data['intStatus']]);
    		}
		}
		
		if($update_product){
		    if (isset($data['isVariantSubmit'])) {
                	return redirect('/admin/new-product-variant/'.$request->prdID);
            }else {
    			Session::flash('msg', "Product Updated Successfully.");
    			Session::flash('msgcolor', "green");
			    return redirect('/admin/edit-product/'.$request->prdID);
		    }
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('/admin/edit-product/'.$request->prdID);
		}
    } 

    /**
     * Add Product Variant Image Function.
     *
     */
    public function add_product_variant_image(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = $file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/product'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;  
    }

    /**
     * Add Product Video Preview Image Function.
     *
     */
    public function add_video_preview_image(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/product/video-preview'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;  
    }   
    

    /**
     * Add Product Video Function.
     *
     */
    public function add_video(Request $request)
    {
		if($request->file){
			$file = $request->file;
			$filename = time().'-'.$file->getClientOriginalName();
			$destinationPath = public_path('/admin/assets/images/product/video'); // upload path
			$file->move($destinationPath, $filename);
        }
		echo $filename;  
    }   
    /**
     * New Product Variant Function.
     *
     */
    public function new_product_variant($id)
    {
		$data['attribute_list'] = DB::table('tblProductAttributesOption')->select('*')->orderBy('intID', 'ASC')->get();
		$data['prdID'] = $id;
        return view('backend.product-variant.new-product-variant', $data);   
    }
	
    /**
     * Add Product Variant Function.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function add_product_variant(Request $request)
    {
	    $data = $request->input();
	    //dd($data);
		$url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
		$canonicalUrl = "";
		if(is_null($data['txtPageCanonicalURL'])){
			$canonicalUrl = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$canonicalUrl = $data['txtPageCanonicalURL'];
		}
						
		if($data['isQtyStock']>0){
		    $qtyPrd = 0;
		} else {
		    $qtyPrd = $data['intQuantity'];
		}
		
    	$add_product_variant_attr = DB::table('tblProductAttributesVariant')->insert(['intProductID' => $data['prdID'], 'intPAOptionID' => $data['intPAOption'], 'intStatus' =>$data['intStatus']]);
    	$new_product_variant_attr_id = DB::getPDO()->lastInsertId();
    	
    	$add_product_variant_value = DB::table('tblProductAttributesVariantValue')->insert(['intPAVariantID' => $new_product_variant_attr_id, 'intPAOptionValueID' => $data['intPAOptionValue'], 'intStatus' =>$data['intStatus']]);
    	
    	$add_product_variant = DB::table('tblProductVariant')->insert(['intProductID' => $data['prdID'], 'intPAVariantID' => $new_product_variant_attr_id, 'intPAOptionValueID' => $data['intPAOptionValue'], 'intProductType' => $data['intPrdType'], 'strName' => $data['strName'], 'strSKU' => $data['strSKU'], 
    	                        'strMRP' => $data['strMRP'], 'strDiscountedPrice' => $data['strDiscountedPrice'], 'strURL' => $url, 'intQuantity' => $qtyPrd, 'intTrackQuantity' => $data['intTrackQuantity'], 'isFeatured' => $data['isFeatured'], 'intFeatureOrder' => $data['intFeatureOrder'],
    	                        'isNewArrival' => $data['isNewArrival'], 'intNewArrivalOrder' => $data['intNewArrivalOrder'], 'dtFromSpecialPrice' => date('Y-m-d h:i:s', strtotime($data['dtFromSpecialPrice'])), 
    	                        'dtToSpecialPrice' => date('Y-m-d h:i:s', strtotime($data['dtToSpecialPrice'])), 'strAmazonBuyLink' => $data['strAmzaonBuy'], 'intStatus' =>$data['intStatus']]);
    	$new_product_variant_id = DB::getPDO()->lastInsertId();
    	
		if(isset($data['strImageURL'])){
    		if(count($data['strImageURL'])>0){
                foreach($data['strImageURL'] as $key => $val){
                        if($key==0 && $val['intBaseImage']==2){
                            $intBaseImage = 1;
                        } else {
                            $intBaseImage = $val['intBaseImage'];
                        }
                        $add_product_variant = DB::table('tblProductImages')->insert(['intPrdVariantID' => $new_product_variant_id, 'isImageVideo' => 1, 'strImageURL' => $val['imgPath'], 'strImgAltTag' => $val['strAltTag'], 'intBaseImage' => $intBaseImage, 'intOrder' => ($key+1), 'intStatus' =>$val['intVdoStatus']]);
                }
    		}
		}
		
		if(isset($data['uplVdoArr'])){
    		if(count($data['uplVdoArr'])>0){
    	        foreach($data['uplVdoArr'] as $keyVdo => $valVdo){
                        if($keyVdo==0 && $valVdo['intBaseImage']==2){
                            $intBaseImage = 1;
                        } else {
                            $intBaseImage = $valVdo['intBaseImage'];
                        }
                        if($valVdo['intVdoType']==1){
                            $add_product_variant = DB::table('tblProductImages')->insert(['intPrdVariantID' => $new_product_variant_id, 'isImageVideo' => 2,'strVdoPreviewURL'=> $valVdo['txtVdoPreview'], 'strImageURL' => $valVdo['str3rdPartyUrl'], 'intBaseImage' => $intBaseImage, 'intOrder' => ($keyVdo+1), 'intStatus' =>$valVdo['intVdoStatus']]);
                        } else if($valVdo['intVdoType']==2){
                            $add_product_variant = DB::table('tblProductImages')->insert(['intPrdVariantID' => $new_product_variant_id, 'isImageVideo' => 2,'strVdoPreviewURL'=> $valVdo['txtVdoPreview'], 'strImageURL' => $valVdo['txtVdo'], 'intBaseImage' => $intBaseImage, 'intOrder' => ($keyVdo+1), 'intStatus' =>$valVdo['intVdoStatus']]);
                        }
                        
                }
    		}
		}
		
		if(isset($data['prdSpec'])){
            foreach($data['prdSpec'] as $key => $val){
                foreach($val['intFieldName'] as $key1  => $val1){
                    $add_product_variant = DB::table('tblProductSpecification')->insert(['intPrdVariantID' => $new_product_variant_id, 'txtFieldName' => $val1, 'txtFieldValue' => $val['intFieldValue'][$key1]]);
                }
            }	
		}
        
		$add_seo_details = DB::table('tblPageSeoDetails')->insert(['intPageID' => $new_product_variant_id, 'intPageType' => 8, 'txtPageName' => $data['strName'], 'txtPageURL' => $url, 'txtPageCanonicalURL' => $canonicalUrl, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($add_product_variant){
			Session::flash('msg', "Product Variant Added Successfully.");
			Session::flash('msgcolor', "green");
		    if (isset($data['isVariantSubmit'])) {
    			return redirect('/admin/new-product-variant/'.$request->prdID);
		    } else {
    			return redirect('admin/edit-product/'.$request->prdID);
		    }
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('admin/edit-product/'.$request->prdID);
		}
    }
    
	/**
     *  Product Variant Edit Form Function.
     *
     */
    public function edit_product_variant($prdid, $id)
    {
		$data['attribute_list'] = DB::table('tblProductAttributesOption')->select('*')->orderBy('intID', 'ASC')->get(); 
		$data['get_product_variant'] = DB::table('tblProductVariant')->select('*')->where('intID', $id)->first(); 
		$data['get_product_specification'] = DB::table('tblProductSpecification')->select('*')->where('intPrdVariantID', $id)->get();
		$data['get_product_images'] = DB::table('tblProductImages')->select('*')->where(['isImageVideo'=>1, 'intPrdVariantID'=>$id])->get();
		$data['get_product_video'] = DB::table('tblProductImages')->select('*')->where(['isImageVideo'=>2, 'intPrdVariantID'=>$id])->get();
		$data['get_product_metatags'] = DB::table('tblPageSeoDetails')->select('*')->where(['intPageID' => $id, 'intPageType' => 8])->first(); 
		$data['prdID'] = $prdid;
		//dd($data);
        return view('backend.product-variant.modify-product-variant', $data); 
    } 
    
    
    
    /**
     * Update Product VariantFunction.
     *
     */
    public function update_product_variant(Request $request){
	    $data = $request->input();
	    //dd($data);
	    
		$url = "";

		if(is_null($data['strURL'])){
			$url = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$url = $data['strURL'];
		}
		
		$canonicalUrl = "";
		if(is_null($data['txtPageCanonicalURL'])){
			$canonicalUrl = str_replace(' ', '-', str_replace(',', '', str_replace('/', '', strtolower($data['strName']))));
		} else {			
			$canonicalUrl = $data['txtPageCanonicalURL'];
		}
						
		if($data['isQtyStock']>0){
		    $qtyPrd = 0;
		} else {
		    $qtyPrd = $data['intQuantity'];
		}
		
    	$update_product_variant_attr = DB::table('tblProductAttributesVariant')->where('intID', $request->prdVrntID)->update(['intPAOptionID' => $data['intPAOption'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
    	
    	$update_product_variant_value = DB::table('tblProductAttributesVariantValue')->where('intPAVariantID', $request->prdVrntID)->update(['intPAOptionValueID' => $data['intPAOptionValue'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
    	
    	$update_product_variant = DB::table('tblProductVariant')->where(['intPAVariantID'=> $request->prdVrntID, 'intProductID' => $request->prdID])->update(['intPAOptionValueID' => $data['intPAOptionValue'], 'intProductType' => $data['intPrdType'], 'strName' => $data['strName'], 'strSKU' => $data['strSKU'], 
    	                        'strMRP' => $data['strMRP'], 'strDiscountedPrice' => $data['strDiscountedPrice'], 'strURL' => $url, 'intQuantity' => $qtyPrd, 'intTrackQuantity' => $data['intTrackQuantity'], 'isFeatured' => $data['isFeatured'], 'intFeatureOrder' => $data['intFeatureOrder'],
    	                        'isNewArrival' => $data['isNewArrival'], 'intNewArrivalOrder' => $data['intNewArrivalOrder'], 'dtFromSpecialPrice' => date('Y-m-d h:i:s', strtotime($data['dtFromSpecialPrice'])), 
    	                        'dtToSpecialPrice' => date('Y-m-d h:i:s', strtotime($data['dtToSpecialPrice'])), 'strAmazonBuyLink' => $data['strAmzaonBuy'], 'intStatus' =>$data['intStatus'], 'dtModify'=> date("Y-m-d h:i:s")]);
		
		if(isset($data['strImageURL'])){
    		if(count($data['strImageURL'])>0){
    		    $delete_product_imgs = DB::table('tblProductImages')->where(['intPrdVariantID' =>  $request->prdVrntID, 'isImageVideo' => 1])->delete();
                foreach($data['strImageURL'] as $key => $val){
                        if($key==0 && $val['intBaseImage']==2){
                            $intBaseImage = 1;
                        } else {
                            $intBaseImage = $val['intBaseImage'];
                        }
                        $add_product_variant = DB::table('tblProductImages')->insert(['intPrdVariantID' => $request->prdVrntID, 'isImageVideo' => 1, 'strImageURL' => $val['imgPath'], 'strImgAltTag' => $val['strAltTag'], 'intBaseImage' => $intBaseImage, 'intOrder' => ($key+1), 'intStatus' =>$val['intVdoStatus']]);
                }
    		}
		}
		
		if(isset($data['uplVdoArr'])){
    		if(count($data['uplVdoArr'])>0){
    		    $delete_product_video = DB::table('tblProductImages')->where(['intPrdVariantID' =>  $request->prdVrntID, 'isImageVideo' => 2])->delete();
    	        foreach($data['uplVdoArr'] as $keyVdo => $valVdo){
                        if($keyVdo==0 && $valVdo['intBaseImage']==2){
                            $intBaseImage = 1;
                        } else {
                            $intBaseImage = $valVdo['intBaseImage'];
                        }
                        if($valVdo['intVdoType']==1){
                            $add_product_variant = DB::table('tblProductImages')->insert(['intPrdVariantID' => $request->prdVrntID, 'isImageVideo' => 2,'strVdoPreviewURL'=> $valVdo['txtVdoPreview'], 'strImageURL' => $valVdo['str3rdPartyUrl'], 'intBaseImage' => $intBaseImage, 'intOrder' => ($keyVdo+1), 'intStatus' =>$valVdo['intVdoStatus']]);
                        } else if($valVdo['intVdoType']==2){
                            $add_product_variant = DB::table('tblProductImages')->insert(['intPrdVariantID' => $request->prdVrntID, 'isImageVideo' => 2,'strVdoPreviewURL'=> $valVdo['txtVdoPreview'], 'strImageURL' => $valVdo['txtVdo'], 'intBaseImage' => $intBaseImage, 'intOrder' => ($keyVdo+1), 'intStatus' =>$valVdo['intVdoStatus']]);
                        }
                        
                }
    		}
		}
		
		if(isset($data['prdSpec'])){
    		if(count($data['prdSpec'])>0){
    		    $delete_product_spec  = DB::table('tblProductSpecification')->where(['intPrdVariantID' =>  $request->prdVrntID])->delete();
                foreach($data['prdSpec'] as $key => $val){
                    foreach($val['intFieldName'] as $key1  => $val1){
                        $add_product_variant = DB::table('tblProductSpecification')->insert(['intPrdVariantID' => $request->prdVrntID, 'txtFieldName' => $val1, 'txtFieldValue' => $val['intFieldValue'][$key1]]);
                    }
                }
    		}	
		}
        
		$update_seo_details = DB::table('tblPageSeoDetails')->where(['intPageType'=> 8, 'intPageID' => $request->prdVrntID])->update(['txtPageName' => $data['strName'], 'txtPageURL' => $url, 'txtPageCanonicalURL' => $canonicalUrl, 
		'txtPageMetaTitle' => $data['txtPageMetaTitle'], 'txtPageMetaDescription' => $data['txtPageMetaDescription'], 'txtPageMetaKeywords' => $data['txtPageMetaKeywords']]);
		
		if($update_product_variant){
			Session::flash('msg', "Product Variant Updated Successfully.");
			Session::flash('msgcolor', "green");
		    if (isset($data['isVariantSubmit'])) {
    			return redirect('/admin/new-product-variant/'.$request->prdID);
		    } else {
    			return redirect('admin/edit-product/'.$request->prdID);
		    }
		} else {
			Session::flash('msg', "Something Went Wrong.");
			Session::flash('msgcolor', "red");
			return redirect('admin/edit-product/'.$request->prdID);
		}
    } 

    /**
     * Update Primary Product Function.
     *
     */
    public function update_primary_variant(Request $request){
	    $data = $request->input();
	    
		$allprdvrnt = DB::table('tblProductVariant')->where('intProductID', $data['prdid'])->update(['intPrimary' => 0]);
		$prdvrnt = DB::table('tblProductVariant')->where('intID', $data['vrntid'])->update(['intPrimary' => 1, 'dtModify'=> date("Y-m-d h:i:s")]);
        if($prdvrnt){
          return true;
        } else {
          return false;
        }
    }
    
	/**
     *  Export Product Data Function.
     *
     */
	
	public function export_product_data()
	{
	    $data['prd_list'] = DB::table('tblProduct')->select('*')->where(['intStatus' => 1])->orderBy('intID', 'ASC')->get();
	    
        $columnHeader = '';  
        $columnHeader = "Sr NO" . "\t"  . "Name" .  "\t"  . "SKU" .  "\t"  . "Price" .  "\t"  . "Discounted Price" .  "\t"  . "is Tax Inclusive?" .  "\t"  . "URL" .  "\t"  . "Quantity" .  "\t"  . "Track Quantity" .  "\t"  . "Amazon Buy Link" .  "\t"  . "Varaint Type" . "\t"  . "Varaint Color" . "\t"  . "Status" . "\t";  
        $setData = '';  
        $i = 1;
        
        foreach($data['prd_list'] as $val){ 
	        $data['prd_vrnt_list'] = DB::table('tblProductVariant')->select('*')->where(['intProductID' => $val->intID,'intStatus' => 1])->orderBy('intID', 'ASC')->get();
            foreach($data['prd_vrnt_list'] as $keyprdvrnt => $valprdvrnt){ 
            	$srno = $i . "\t";
            	$strName = $valprdvrnt->strName. "\t";
            	$strSKU = $valprdvrnt->strSKU. "\t";
            	$strMRP = $valprdvrnt->strMRP. "\t";
            	$strDiscountedPrice = $valprdvrnt->strDiscountedPrice. "\t";
            	$isTaxInclusive = $valprdvrnt->isTaxInclusive. "\t";
                if($isTaxInclusive == 1){
            	    $isTaxInclude = "Yes \t";
                } else if($intStatusID == 0){
            	    $isTaxInclude = "No \t";
                }
            	$strURL = $valprdvrnt->strURL. "\t";
            	$intQuantity = $valprdvrnt->intQuantity. "\t";
            	$intTrackQuantity = $valprdvrnt->intTrackQuantity. "\t";
            	$strAmazonBuyLink = $valprdvrnt->strAmazonBuyLink. "\t";
    	       	$intPAVariantID = DB::table('tblProductAttributesOption')->where('intID', DB::table('tblProductAttributesVariant')->where('intID', $valprdvrnt->intPAVariantID)->pluck('intPAOptionID')->first())->pluck('strName')->first(). "\t";
    	       	$intPAOptionValueID = DB::table('tblProductAttributesOptionValue')->where('intID', $valprdvrnt->intPAOptionValueID)->pluck('strValue')->first(). "\t";
        	    $intStatusID =  $valprdvrnt->intStatus. "\t";
                if($intStatusID ==1){
            	    $intStatus = "Enable \t";
                } else if($intStatusID ==2){
            	    $intStatus = "Disable \t";
                }
    
            	$setData .= trim($srno.$strName.$strSKU.$strMRP.$strDiscountedPrice.$isTaxInclude.$strURL.$intQuantity.$intTrackQuantity.$strAmazonBuyLink.$intPAVariantID.$intPAOptionValueID.$intStatus) . "\n";  
                $i++;
            }
        }
        header("Content-type: application/octet-stream");  
        header("Content-Disposition: attachment; filename=KaiIndia_Product_list_data".strtotime("now").".xls");  
        header("Pragma: no-cache");  
        header("Expires: 0");  
          
        return ucwords($columnHeader) . "\n" . $setData . "\n";
	}
    
}
