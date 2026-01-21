<?php

namespace App\Http\Controllers\Frontend\Product;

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
    public function index($url)
    {
		$data['category_list'] = DB::table('tblCategory')->select('*')->where(['intParentCategoryID'=>1])->get();
		$data['prdVrnt'] = DB::table('tblProductVariant')->select('*')->where(['strURL' => $url])->first(); 
        //dd($data['prdVrnt']);
		if(is_null($data['prdVrnt'])){
              return redirect('/', 301);
		}
        return view('frontend.product.product-detail', $data);
    }
}
