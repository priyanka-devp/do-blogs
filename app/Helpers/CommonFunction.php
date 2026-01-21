<?php

class CommonFunction
{
    public static function getDiscountPercentage($mrp, $discountPrice){
		if($discountPrice>0){
			$discount = (int)$mrp-(int)$discountPrice;
			$discountPercent = (($discount/$mrp)*100);
		} else {
			$discountPercent = 0;
		}
        return response()->json(['discountPercent' => $discountPercent]);
    }
	
	public static function getPercentageFormat($price){
        return $price.'%';
    }
	
	public static function getPercentageFormat1($price){
        echo  $price.'%';
    }
	/**
	 * URL before:
	 * https://example.com/orders/123?order=ABC009&status=shipped
	 *
	 * 1. remove_query_params(['status'])
	 * 2. remove_query_params(['status', 'order'])
	 *
	 * URL after:
	 * 1. https://example.com/orders/123?order=ABC009
	 * 2. https://example.com/orders/123
	 */
	public static function remove_query_params(array $params = [])
	{
		$url = url()->current(); // get the base URL - everything to the left of the "?"
		$query = request()->query(); // get the query parameters (what follows the "?")

		foreach($params as $param) {
			unset($query[$param]); // loop through the array of parameters we wish to remove and unset the parameter from the query array
		}

		return $query ? $url . '?' . http_build_query($query) : $url; // rebuild the URL with the remaining parameters, don't append the "?" if there aren't any query parameters left
	}
	
	/**
	 * URL before:
	 * https://example.com/orders/123?order=ABC009
	 *
	 * 1. add_query_params(['status' => 'shipped'])
	 * 2. add_query_params(['status' => 'shipped', 'coupon' => 'CCC2019'])
	 *
	 * URL after:
	 * 1. https://example.com/orders/123?order=ABC009&status=shipped
	 * 2. https://example.com/orders/123?order=ABC009&status=shipped&coupon=CCC2019
	 */
	public static function add_query_params(array $params = [])
	{
		$query = array_merge(
			request()->query(),
			$params
		); // merge the existing query parameters with the ones we want to add

		return url()->current() . '?' . http_build_query($query); // rebuild the URL with the new parameters array
	}
	
	
    public static function getTitle($url="/"){
        return DB::table('tblPageSeoDetails')->where(['txtPageURL' => $url, 'intStatus' => 1])->pluck('txtPageMetaTitle')->first();
    }
    public static function getDescription($url="/"){
        return DB::table('tblPageSeoDetails')->where(['txtPageURL' => $url, 'intStatus' => 1])->pluck('txtPageMetaDescription')->first();
    }
    public static function getKeywords($url="/"){
        return DB::table('tblPageSeoDetails')->where(['txtPageURL' => $url, 'intStatus' => 1])->pluck('txtPageMetaKeywords')->first();
    }
    public static function getCanonical($url="/"){
        return DB::table('tblPageSeoDetails')->where(['txtPageURL' => $url, 'intStatus' => 1])->pluck('txtPageCanonicalURL')->first();
    }
		
    public static function getOGImage($url="/"){
        $blogimg = "/assets/images/blog-banner.jpg";
        if($url != "/"){
            $blogid = DB::table('tblPageSeoDetails')->where(['txtPageURL' => $url, 'intStatus' => 1, 'intPageType' => 5])->pluck('intPageID')->first();
            $blogimg = DB::table('tblBlog')->where(['intID' => $blogid])->pluck('txtBnrTab')->first();
        }
        return $blogimg;
    }
}