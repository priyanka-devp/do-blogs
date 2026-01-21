<?php

namespace App\Http\Controllers\Frontend\Home;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;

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
use DOMDocument;
use DOMXPath;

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
     * Homepage Function.
     *
     */
    public function index(Request $request)
    {
        return view('frontend.home');
    }
    
    /**
     * Blog Testing.
     *
     */
    public function blog_testing()
  {
        
        return view('frontend.layouts.testing');
    }
    
    /**
     * Blog Fetch.
     *
     */
    public function getBlog()
    {
        $data['allBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('intID','desc')->get();
        $data['featureBlog'] = DB::table('tblBlog')->select('*')->where(array('intFeatureCat'=>1))->take(4)->get();
        $data['seoCategory'] = DB::table('tblBlog')->select('*')->where(array('intCategory'=>2))->take(2)->get();
        $data['latestCategory'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated','desc')->take(2)->get();
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
 
        // dd($data);
        return view('frontend.blog', $data)->with('breadcrumb_type', 'blog');
        /*
        	$allBlogData = Cache::remember('allBlogData', 22*60, function() {
                return DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('intID','desc')->get();
            });
        	$featureBlog = Cache::remember('featureBlog', 22*60, function() {
                return DB::table('tblBlog')->select('*')->where(array('intFeatureCat'=>1))->take(4)->get();
            });
        	$seoCategory = Cache::remember('seoCategory', 22*60, function() {
                return DB::table('tblBlog')->select('*')->where(array('intCategory'=>2))->take(2)->get();
            });
        	$latestCategory = Cache::remember('latestCategory', 22*60, function() {
                return DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated','desc')->take(2)->get();
            });
        	$recentBlogData = Cache::remember('recentBlogData', 22*60, function() {
                return DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->get();
            });
        	$categoryData = Cache::remember('categoryData', 22*60, function() {
                return DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
            });
            //dd($allBlogData);
            return view('frontend.blog',compact('allBlogData','featureBlog','seoCategory','latestCategory','recentBlogData','categoryData'));
        */
    }
    
    
    public function getSingleBlog($url, Request $request)
    {
        // Fetch blog
        $blogData = DB::table('tblBlog')
            ->select('*')
            ->where(['txtURL' => $url, 'intStatus' => 1])
            ->first();
    
        if (is_null($blogData)) {
            abort(404);
        }
    
        if (empty($blogData)) {
            return Redirect::to('https://www.docommunication.io/404.php', 301);
        }
    
        // Store basic data
        $data['blogData'] = $blogData;
        $data['recentBlogData'] = DB::table('tblBlog')
            ->where(['intStatus' => 1])
            ->orderBy('dtCreated', 'desc')
            ->take(5)->get();
    
        $data['categoryData'] = DB::table('tblBlogCategory')
            ->where(['intStatus' => 1])
            ->get();
    
        $data['relatedBlog'] = DB::table('tblBlog')
            ->whereIn('intCategory', [$blogData->intCategory])
            ->orderBy('dtCreated', 'desc')
            ->take(8)->get();
    
        $data['popularBlogData'] = DB::table('tblBlog')
            ->where(['intStatus' => 1])
            ->orderBy('intPopularBlog', 'desc')
            ->take(5)->get();
    
        $data['post_slug']  = $url ?: 'https://www.docommunication.io';
        $data['post_title'] = !empty($blogData->txtName) ? $blogData->txtName : $data['post_slug'];
        
       $faqHtml = $blogData->txtFAQ;

// --- Convert HTML to plain text ---
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML('<meta charset="utf-8">'.$faqHtml);
$xpath = new DOMXPath($dom);

// Get only FAQ container text (all text inside HTML)
$allText = trim($dom->textContent);

// Normalize line breaks
$allText = preg_replace("/\r\n|\r/", "\n", $allText);

// Split into lines
$lines = array_filter(array_map('trim', explode("\n", $allText)));

$faqs = [];
$currentQ = "";
$currentA = "";

foreach ($lines as $line) {

    // Detect Question (10+ formats)
    if (preg_match('/^(Q\.?|Q[0-9]+\.)/i', $line)) {
        if ($currentQ && $currentA) {
            $faqs[] = ['question' => $currentQ, 'answer' => $currentA];
        }
        $currentQ = preg_replace('/^(Q\.?|Q[0-9]+\.)\s*/i', '', $line);
        $currentA = "";
        continue;
    }

    // Detect Answer (Ans:, Ans., A., etc.)
    if (preg_match('/^(Ans\.?|A\.?)\s*/i', $line)) {
        $currentA = preg_replace('/^(Ans\.?|A\.?)\s*/i', '', $line);
        continue;
    }

    // Auto answer detection (line continues after <br>)
    if ($currentQ && !$currentA) {
        $currentA = $line;
        continue;
    }
}

if ($currentQ && $currentA) {
    $faqs[] = ['question' => $currentQ, 'answer' => $currentA];
}

$data['faqSchema'] = $faqs;


        
        $data['blogData'] = $blogData;
    
        return view('frontend.blog-detail', $data)->with('breadcrumb_type', 'detail');
    }

    
     /**
     * Cat Fetch.
     *
     */
    public function getBlogByCat($url,Request $request)
    {

        $catID = DB::table('tblBlogCategory')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->pluck('intID')->first();
                
        if(empty($catID)){
            return Redirect::to('https://www.docommunication.io/404.php', 301);
        }
       
        $data['catID'] = $catID; 
        $data['allBlogData'] = DB::table('tblBlog')->whereRaw("FIND_IN_SET($catID, intCategory)")->where(array('intStatus'=>1))->get();
        
		$data['featureBlog'] = DB::table('tblBlog')->select('*')->where(array('intFeatureCat'=>1))->take(4)->get();
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        
        return view('frontend.category',$data); 
         /*
		$catID = Cache::remember('catID', 22*60, function() use ($url) {
            return DB::table('tblBlogCategory')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->pluck('intID')->first();
        });
        
		$allBlogData = Cache::remember('allBlogData', 22*60, function() use ($catID) {
            return DB::table('tblBlog')->whereRaw("FIND_IN_SET($catID, intCategory)")->where(array('intStatus'=>1))->get();
        });
        
		$featureBlog = Cache::remember('featureBlog', 22*60, function() {
            return DB::table('tblBlog')->select('*')->where(array('intFeatureCat'=>1))->take(4)->get();
        });
        
		$recentBlogData = Cache::remember('recentBlogData', 22*60, function() {
            return DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        });
        
		$categoryData = Cache::remember('categoryData', 22*60, function() {
            return DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        });
        return view('frontend.category',compact('catID', 'allBlogData','featureBlog','recentBlogData','categoryData'));*/
    }
    
     /**
     * Author Fetch.
     *
     */
     
    public function getBlogByAuthor($url,Request $request)
    {

        $authorID = DB::table('tblAuthor')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->pluck('intID')->first();
              
        if(empty($authorID)){
            return Redirect::to('https://www.docommunication.io/404.php', 301);
        }
        
        $data['authorID'] = $authorID; 
        $data['allBlogData'] = DB::table('tblBlog')->whereRaw("FIND_IN_SET($authorID, intAuthor)")->where(array('intStatus'=>1))->get();
        
		$data['featureBlog'] = DB::table('tblBlog')->select('*')->where(array('intFeatureCat'=>1))->take(4)->get();
		$data['recentBlogData'] = DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        $data['categoryData'] = DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        
        return view('frontend.author',$data); 
        /*
		$authorID = Cache::remember('authorID', 22*60, function() use ($url) {
            return DB::table('tblAuthor')->select('*')->where(array('txtURL'=> $url, 'intStatus'=>1))->pluck('intID')->first();
        });
        
		$allBlogData = Cache::remember('allBlogData', 22*60, function()  use ($authorID) {
            return DB::table('tblBlog')->whereRaw("FIND_IN_SET($authorID, intAuthor)")->where(array('intStatus'=>1))->get();
        });
        
		$featureBlog = Cache::remember('featureBlog', 22*60, function() {
            return DB::table('tblBlog')->select('*')->where(array('intFeatureCat'=>1))->take(4)->get();
        });
        
		$recentBlogData = Cache::remember('recentBlogData', 22*60, function() {
            return DB::table('tblBlog')->select('*')->where(array('intStatus'=>1))->orderBy('dtCreated', 'desc')->take(5)->get();
        });
        
		$categoryData = Cache::remember('categoryData', 22*60, function() {
            return DB::table('tblBlogCategory')->select('*')->where(array('intStatus'=>1))->get();
        });
        return view('frontend.category',compact('authorID', 'allBlogData', 'featureBlog','recentBlogData','categoryData'));*/
    }
}
