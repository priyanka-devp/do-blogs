<?php

namespace App\Http\Controllers\Frontend\Category;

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
    public function index(Request $request, $url)
    {
		$priceOrder = $request->get('price','asc');
		$catID = DB::table('tblCategory')->where('strCatURL', $url)->pluck('intID')->first();
        $parentCatID = DB::table('tblCategory')->where('strCatURL', $url)->pluck('intParentCategoryID')->first();

        if($parentCatID==1){
            $parentCatID = $catID;
        }
    	$data['sub_category_list'] = DB::table('tblCategory')->select('*')->where(['intParentCategoryID'=>$parentCatID, 'isMenu'=>1])->get();
    	
    	$data['prd_list'] = DB::table('tblProductCategory as prdCat')->join('tblProduct as prd', 'prd.intID', '=', 'prdCat.intProductID')
                                ->join('tblProductVariant as prdvrnt', 'prd.intID', '=', 'prdvrnt.intProductID')
                                ->select(DB::raw("prdCat.*, prd.*, prdvrnt.*, prdvrnt.intStatus as prdvrntStatus"))
                                ->where(['prdvrnt.intPrimary' => 1, 'prdvrnt.intStatus' => 1, 'prdCat.intCategoryID' => $catID])
                                ->orderByRaw("CAST(prdvrnt.strMRP as UNSIGNED) $priceOrder")
                                ->get();
    	
        $data['catID'] = $catID;  
        return view('frontend.category.category', $data);
    }
}
