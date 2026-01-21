<?php

namespace App\Http\Controllers\Backend\Reports;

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
use Carbon\Carbon;

class ReportsController extends Controller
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
    }
    
    /**
     * Get Sales Report Function.
     *
     */
    public function get_sales_report()
    {		
        $start_date = Carbon::parse("2023-01-01")->startOfDay();
        $start_date_feb = Carbon::parse("2023-02-01")->startOfDay();
        $end_date = Carbon::parse(Carbon::now())->endOfDay();
        $last_seven_day = Carbon::now()->subDays(7);
        $last_thirty_day = Carbon::now()->subDays(30);
        
        $shift_difference = $start_date_feb->diffInDays($end_date);

        $data['totalQty'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->sum('intTotalQuantity');
        $data['totalRevenue'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->sum('strGrossValue');
        $data['totalOrder'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->count();
        
        $data['totalPendingOrder'] = DB::table('tblOrder')->whereIn('intStatus', array(1))->whereBetween('dtCreated',[$start_date,$end_date])->count();
        $data['totalOrderInShipment'] = DB::table('tblOrder')->whereIn('intStatus', array(4))->whereBetween('dtCreated',[$start_date,$end_date])->count();
        $data['totalOrderCompleted'] = DB::table('tblOrder')->whereIn('intStatus', array(3))->whereBetween('dtCreated',[$start_date,$end_date])->count();
        $data['totalAbandonCartOrder'] = DB::table('tblCart')->whereNotIn('intDBUserID', array(0))->whereBetween('dtCreated',[$start_date,$end_date])->count();
        
        $data['totalUser'] = DB::table('tblDBUser')->where('intDBRoleID', 3)->count();
        $data['totalUser30days'] = DB::table('tblDBUser')->where('intDBRoleID', 3)->where('datStart', '>=', $last_thirty_day)->count();
        $data['totalUser7days'] = DB::table('tblDBUser')->where('intDBRoleID', 3)->where('datStart', '>=', $last_seven_day)->count();
        $data['avgUser'] = round($data['totalUser']/$shift_difference);
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        return view('backend.report.sale-report', $data);
    }
    
    /**
     * Get Report Dashboard Function.
     *
     */
    public function get_report_dashboard(Request $request)
    {	
	    $data = $request->input();
	    
        $start_date = Carbon::parse("2023-01-01")->startOfDay();
        $end_date = Carbon::parse(Carbon::now())->endOfDay();
        $start_date_feb = Carbon::parse("2023-02-01")->startOfDay();
        $last_seven_day = Carbon::now()->subDays(7);
        $last_thirty_day = Carbon::now()->subDays(30);
        $shift_difference = $start_date_feb->diffInDays($end_date);
        
        if ($data['dtFromSpecialPrice'] || $data['dtToSpecialPrice']) {
            $start_date = Carbon::parse($data['dtFromSpecialPrice'])->startOfDay();
            $end_date = Carbon::parse($data['dtToSpecialPrice'])->endOfDay();
            
            $data['totalQty'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->sum('intTotalQuantity');
            $data['totalRevenue'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->sum('strGrossValue');
            $data['totalOrder'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->count();
        
            $data['totalPendingOrder'] = DB::table('tblOrder')->whereIn('intStatus', array(1))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            $data['totalOrderInShipment'] = DB::table('tblOrder')->whereIn('intStatus', array(4))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            $data['totalOrderCompleted'] = DB::table('tblOrder')->whereIn('intStatus', array(3))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            $data['totalAbandonCartOrder'] = DB::table('tblCart')->whereNotIn('intDBUserID', array(0))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            
        } else {
            
    
            $data['totalQty'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->sum('intTotalQuantity');
            $data['totalRevenue'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->sum('strGrossValue');
            $data['totalOrder'] = DB::table('tblOrder')->whereIn('intStatus', array(1, 3, 4, 6, 7))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            
            $data['totalPendingOrder'] = DB::table('tblOrder')->whereIn('intStatus', array(1))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            $data['totalOrderInShipment'] = DB::table('tblOrder')->whereIn('intStatus', array(4))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            $data['totalOrderCompleted'] = DB::table('tblOrder')->whereIn('intStatus', array(3))->whereBetween('dtCreated',[$start_date,$end_date])->count();
            $data['totalAbandonCartOrder'] = DB::table('tblCart')->whereNotIn('intDBUserID', array(0))->whereBetween('dtCreated',[$start_date,$end_date])->count();
    
        }
        
        $data['totalUser'] = DB::table('tblDBUser')->where('intDBRoleID', 3)->count();
        $data['totalUser30days'] = DB::table('tblDBUser')->where('intDBRoleID', 3)->where('datStart', '>=', $last_thirty_day)->count();
        $data['totalUser7days'] = DB::table('tblDBUser')->where('intDBRoleID', 3)->where('datStart', '>=', $last_seven_day)->count();
        $data['avgUser'] = round($data['totalUser']/$shift_difference);
        
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        //$data['product_list'] = DB::table('tblProductVariant as prdvrnt')->join('tblProduct as prd','prdvrnt.intProductID', '=', 'prd.intID')->select(DB::raw("prdvrnt.*, prd.*, prdvrnt.intStatus as prdvrntStatus"))->where('strSearchTags', 'LIKE', "%".$data['textSearch']."%")->where(array('prdvrnt.intStatus'=>1))->orderByRaw("CAST(prdvrnt.strMRP as UNSIGNED) $priceOrder")->get();
        
        return view('backend.report.sale-report', $data);
    }

}
