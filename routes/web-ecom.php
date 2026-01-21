<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/adminlogin', function () {
    return view('backend.auth.login');
});
Route::get('/admin/dashboard', function () {
    return view('backend.home');
});


Route::post('/signin', [App\Http\Controllers\Backend\MainController::class, 'index'])->name('signin');
Route::get('/signout', [App\Http\Controllers\Backend\MainController::class, 'admin_logout'])->name('signout');

Route::get('/admin/new-customer', function () {
    return view('backend.customer.new-customer');
});


Route::post('ckeditor/upload', [App\Http\Controllers\Backend\Ckeditor\CkeditorController::class, 'upload'])->name('ckeditor.upload');

Route::get('/admin/order-list', [App\Http\Controllers\Backend\Order\OrderController::class, 'order_list']);
Route::get('/admin/view-order/{id}', [App\Http\Controllers\Backend\Order\OrderController::class, 'view_order']);
Route::post('/admin/update-order-status', [App\Http\Controllers\Backend\Order\OrderController::class, 'update_order_status']);
Route::get('/admin/pending-order-list', [App\Http\Controllers\Backend\Order\OrderController::class, 'pending_order_list']);
Route::get('/admin/returned-order-list', [App\Http\Controllers\Backend\Order\OrderController::class, 'pending_order_list']);
Route::get('/admin/canceled-order-list', [App\Http\Controllers\Backend\Order\OrderController::class, 'canceled_order_list']);
Route::get('/admin/packaging-order-list', [App\Http\Controllers\Backend\Order\OrderController::class, 'packaging_order_list']);
Route::get('/admin/shipped-order-list', [App\Http\Controllers\Backend\Order\OrderController::class, 'shipped_order_list']);
Route::get('/admin/delete-order/{id}',  [App\Http\Controllers\Backend\Order\OrderController::class, 'delete_order']);
Route::get('/admin/create-new-order', [App\Http\Controllers\Backend\Order\OrderController::class, 'create_new_order']);
Route::post('/admin/update-customer-order', [App\Http\Controllers\Backend\Order\OrderController::class, 'update_customer_order']);
    
Route::post('/admin/add-customer', [App\Http\Controllers\Backend\Customer\CustomerController::class, 'add_customer']);
Route::get('/admin/list-customer', [App\Http\Controllers\Backend\Customer\CustomerController::class, 'customer_list']);
Route::get('/admin/export-customer-data', [App\Http\Controllers\Backend\Customer\CustomerController::class, 'export_customer_data']);
Route::get('/admin/delete-customer/{id}', [App\Http\Controllers\Backend\Customer\CustomerController::class, 'delete_customer']);

Route::get('/admin/category-list', [App\Http\Controllers\Backend\Category\CategoryController::class, 'category_list']);
Route::post('/admin/add-category-image', [App\Http\Controllers\Backend\Category\CategoryController::class, 'add_category_image']);
Route::post('/admin/add-promotion-image', [App\Http\Controllers\Backend\Category\CategoryController::class, 'add_promotion_banner']);
Route::get('/admin/new-category', [App\Http\Controllers\Backend\Category\CategoryController::class, 'new_category']);
Route::post('/admin/add-category', [App\Http\Controllers\Backend\Category\CategoryController::class, 'add_category']);
Route::get('/admin/edit-category/{id}', [App\Http\Controllers\Backend\Category\CategoryController::class, 'edit_category']);
Route::post('/admin/update-category', [App\Http\Controllers\Backend\Category\CategoryController::class, 'update_category']);
Route::get('/admin/delete-category/{id}', [App\Http\Controllers\Backend\Category\CategoryController::class, 'delete_category']);

Route::get('/admin/product-list', [App\Http\Controllers\Backend\Product\ProductController::class, 'product_list']);
Route::post('/admin/add-product-banner', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_product_banner']);
Route::post('/admin/add-product-image', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_product_image']);
Route::get('/admin/new-product', [App\Http\Controllers\Backend\Product\ProductController::class, 'new_product']);
Route::post('/admin/add-product', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_product']);
Route::get('/admin/edit-product/{id}', [App\Http\Controllers\Backend\Product\ProductController::class, 'edit_product']);
Route::post('/admin/update-product', [App\Http\Controllers\Backend\Product\ProductController::class, 'update_product']);
Route::get('/admin/delete-product/{id}', [App\Http\Controllers\Backend\Product\ProductController::class, 'delete_product']);
Route::get('/admin/export-product-data', [App\Http\Controllers\Backend\Product\ProductController::class, 'export_product_data']);
Route::post('/admin/check-sku', [App\Http\Controllers\Backend\Product\ProductController::class, 'check_sku']);
Route::post('/admin/update-primary-variant', [App\Http\Controllers\Backend\Product\ProductController::class, 'update_primary_variant']);

Route::post('/admin/add-product-variant-image', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_product_variant_image']);
Route::get('/admin/new-product-variant/{id}', [App\Http\Controllers\Backend\Product\ProductController::class, 'new_product_variant']);
Route::get('/admin/product-variant-list', [App\Http\Controllers\Backend\Product\ProductController::class, 'product_variant_list']);
Route::post('/admin/add-product-variant', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_product_variant']);
Route::get('/admin/edit-product-variant/{prdid}/{id}', [App\Http\Controllers\Backend\Product\ProductController::class, 'edit_product_variant']);
Route::post('/admin/update-product-variant', [App\Http\Controllers\Backend\Product\ProductController::class, 'update_product_variant']);
Route::get('/admin/delete-product-variant/{id}', [App\Http\Controllers\Backend\Product\ProductController::class, 'delete_product_variant']);
Route::get('/admin/export-product-data', [App\Http\Controllers\Backend\Product\ProductController::class, 'export_product_data']);
Route::post('/admin/add-video-preview-image', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_video_preview_image']);
Route::post('/admin/add-video', [App\Http\Controllers\Backend\Product\ProductController::class, 'add_video']);

Route::get('/admin/new-product-test', [App\Http\Controllers\Backend\Product\ProductController::class, 'new_product_test']);

Route::get('/admin/product/attribute', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_attribute']);
Route::get('/admin/product/attribute/create', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_attribute_create']);
Route::post('/admin/product/attribute/save', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_attribute_save']);
Route::get('/admin/product/attribute/edit/{id}', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_attribute_edit']);
Route::post('/admin/product/attribute/update', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_attribute_update']);

Route::get('/admin/product/attribute/{unitid}/option/{optionid}/value/create', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_option_create']);
Route::post('/admin/product/attribute/option/value/save', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_option_save']);
Route::get('/admin/product/attribute/{unitid}/option/{optionid}/value/edit/{id}', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_option_edit']);
Route::post('/admin/product/attribute/option/value/update', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_option_update']);
Route::get('/admin/product/attribute/{unitid}/option/{optionid}/value/delete/{id}', [App\Http\Controllers\Backend\ProductAttribute\ProductAttributeController::class, 'product_option_delete']);

Route::post('/admin/getPAOptionValue', [App\Http\Controllers\Backend\Product\ProductController::class, 'get_PA_option']);

Route::get('/admin/head-tags', [App\Http\Controllers\Backend\MainController::class, 'head_tags_form']);
Route::post('/admin/add-head-tags', [App\Http\Controllers\Backend\MainController::class, 'add_head_tags']);
Route::get('/admin/footer-tags', [App\Http\Controllers\Backend\MainController::class, 'footer_tags_form']);
Route::post('/admin/add-footer-tags', [App\Http\Controllers\Backend\MainController::class, 'add_footer_tags']);

Route::get('/admin/coupons-list', [App\Http\Controllers\Backend\Coupon\CouponController::class, 'coupon_list']);
Route::get('/admin/new-coupon', [App\Http\Controllers\Backend\Coupon\CouponController::class, 'new_coupon']);
Route::post('/admin/add-coupon', [App\Http\Controllers\Backend\Coupon\CouponController::class, 'add_coupon']);
Route::get('/admin/edit-coupon/{id}', [App\Http\Controllers\Backend\Coupon\CouponController::class, 'edit_coupon']);
Route::post('/admin/update-coupon', [App\Http\Controllers\Backend\Coupon\CouponController::class, 'update_coupon']);
Route::get('/admin/delete-coupon/{id}', [App\Http\Controllers\Backend\Coupon\CouponController::class, 'delete_coupon']);

Route::get('/admin/reports/sales', [App\Http\Controllers\Backend\Reports\ReportsController::class, 'get_sales_report']);
Route::post('/admin/reports/get-report-dashboard', [App\Http\Controllers\Backend\Reports\ReportsController::class, 'get_report_dashboard']);

Route::get('/admin/new-banner-form', [App\Http\Controllers\Backend\Banner\BannerController::class, 'new_banner_form']);
Route::post('/admin/add-page-banner', [App\Http\Controllers\Backend\Banner\BannerController::class, 'add_page_banner']);
Route::post('/admin/add-banner', [App\Http\Controllers\Backend\Banner\BannerController::class, 'add_banner']);
Route::get('/admin/edit-banner-form/{id}', [App\Http\Controllers\Backend\Banner\BannerController::class, 'edit_banner_form']);
Route::post('/admin/update-banner', [App\Http\Controllers\Backend\Banner\BannerController::class, 'update_banner']);
Route::get('/admin/delete-banner/{id}', [App\Http\Controllers\Backend\Banner\BannerController::class, 'delete_banner']);
Route::get('/admin/banner-list', [App\Http\Controllers\Backend\Banner\BannerController::class, 'banner_list']);

Route::get('/admin/new-featured-section-form', [App\Http\Controllers\Backend\Banner\BannerController::class, 'new_featured_section_form']);
Route::post('/admin/add-page-featured-section', [App\Http\Controllers\Backend\Banner\BannerController::class, 'add_page_featured_section']);
Route::post('/admin/add-featured-section', [App\Http\Controllers\Backend\Banner\BannerController::class, 'add_featured_section']);
Route::get('/admin/edit-featured-section-form/{id}', [App\Http\Controllers\Backend\Banner\BannerController::class, 'edit_featured_section_form']);
Route::post('/admin/update-featured-section', [App\Http\Controllers\Backend\Banner\BannerController::class, 'update_featured_section']);
Route::get('/admin/delete-featured-section/{id}', [App\Http\Controllers\Backend\Banner\BannerController::class, 'delete_featured_section']);
Route::get('/admin/featured-section-list', [App\Http\Controllers\Backend\Banner\BannerController::class, 'featured_section_list']);

Route::get('/admin/top-header', [App\Http\Controllers\Backend\MainController::class, 'top_header_form']);
Route::post('/admin/add-top-header', [App\Http\Controllers\Backend\MainController::class, 'add_top_header']);

Route::get('/admin/view-lead/{id}', [App\Http\Controllers\Backend\Lead\LeadController::class, 'view_lead']);
Route::get('/admin/edit-lead/{id}', [App\Http\Controllers\Backend\Lead\LeadController::class, 'edit_lead']);
Route::post('/admin/update-lead', [App\Http\Controllers\Backend\Lead\LeadController::class, 'update_lead']);
Route::get('/admin/delete-lead/{id}', [App\Http\Controllers\Backend\Lead\LeadController::class, 'delete_lead']);
Route::get('/admin/lead-list', [App\Http\Controllers\Backend\Lead\LeadController::class, 'lead_list']);
Route::get('/admin/export-lead-data', [App\Http\Controllers\Backend\Lead\LeadController::class, 'export_lead_data']);

Route::get('/admin/new-blog-category-form', [App\Http\Controllers\Backend\Blog\BlogController::class, 'new_blog_category_form']);
Route::post('/admin/add-blog-category-banner', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_category_banner']);
Route::post('/admin/add-blog-category', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_category']);
Route::get('/admin/edit-blog-category-form/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'edit_blog_category_form']);
Route::post('/admin/update-blog-category', [App\Http\Controllers\Backend\Blog\BlogController::class, 'update_blog_category']);
Route::get('/admin/delete-blog-category/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'delete_blog_category']);
Route::get('/admin/blog-category-list', [App\Http\Controllers\Backend\Blog\BlogController::class, 'blog_category_list']);
    
Route::get('/admin/new-blog-form', [App\Http\Controllers\Backend\Blog\BlogController::class, 'new_blog_form']);
Route::post('/admin/add-blog-banner', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_banner']);
Route::post('/admin/add-blog', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog']);
Route::get('/admin/edit-blog-form/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'edit_blog_form']);
Route::post('/admin/update-blog', [App\Http\Controllers\Backend\Blog\BlogController::class, 'update_blog']);
Route::get('/admin/delete-blog/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'delete_blog']);
Route::get('/admin/blog-list', [App\Http\Controllers\Backend\Blog\BlogController::class, 'blog_list']);
     
Route::get('/admin/cancellation-policy', [App\Http\Controllers\Backend\CMS\CMSController::class, 'cancellation_policy']);
Route::post('/admin/update-cancellation-policy', [App\Http\Controllers\Backend\CMS\CMSController::class, 'update_cancellation_policy']);
Route::get('/admin/terms-conditions', [App\Http\Controllers\Backend\CMS\CMSController::class, 'terms_conditions']);
Route::post('/admin/update-terms-conditions', [App\Http\Controllers\Backend\CMS\CMSController::class, 'update_terms_conditions']);
Route::get('/admin/privacy-policy', [App\Http\Controllers\Backend\CMS\CMSController::class, 'privacy_policy']);
Route::post('/admin/update-privacy-policy', [App\Http\Controllers\Backend\CMS\CMSController::class, 'update_privacy_policy']);
Route::get('/admin/shipping-payment', [App\Http\Controllers\Backend\CMS\CMSController::class, 'shipping_payment']);
Route::post('/admin/update-shipping-payment', [App\Http\Controllers\Backend\CMS\CMSController::class, 'update_shipping_payment']);
Route::get('/admin/return-policy', [App\Http\Controllers\Backend\CMS\CMSController::class, 'return_policy']);
Route::post('/admin/update-return-policy', [App\Http\Controllers\Backend\CMS\CMSController::class, 'update_return_policy']);

Route::get('/admin/manage-tax', [App\Http\Controllers\Backend\Setting\SettingController::class, 'manage_tax']);
Route::post('/admin/add-tax', [App\Http\Controllers\Backend\Setting\SettingController::class, 'add_tax']);
Route::get('/admin/manage-shipping', [App\Http\Controllers\Backend\Setting\SettingController::class, 'manage_shipping']);

Route::get('/', [App\Http\Controllers\Frontend\MainController::class, 'index']);
Route::get('/category/{url}', [App\Http\Controllers\Frontend\Category\CategoryController::class, 'index']);
Route::get('/product/{url}', [App\Http\Controllers\Frontend\Product\ProductController::class, 'index']);

Route::get('/cart/view', [App\Http\Controllers\Frontend\Cart\CartController::class, 'view_cart']);
Route::post('/cart/add-coupon', [App\Http\Controllers\Frontend\Cart\CartController::class, 'add_coupon']);
Route::post('/cart/update-cart', [App\Http\Controllers\Frontend\Cart\CartController::class, 'update_cart']);
Route::get('/cart/remove-cart/{id}', [App\Http\Controllers\Frontend\Cart\CartController::class, 'remove_cart']);
Route::post('/add-item-cart', [App\Http\Controllers\Frontend\Cart\CartController::class, 'add_item_cart'])->name('add.cart');

//Customer Pages		
Route::get('/customer-login', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'customer_login']); // Customer login Page
Route::post('/customer/getlogin', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'getLogin']); // Customer login Page
Route::get('/create-account', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'create_account']); // Customer Sign Up Page
Route::post('/customer/add-customer', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'add_customer']);
Route::get('/customer-dashboard', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'customer_dashboard']); // Customer Dashboard Page
Route::get('/customer/edit-profile', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'edit_profile']);
Route::post('/customer/update-profile', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'update_profile']);
Route::get('/customer/edit-address', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'edit_address']);
Route::post('/customer/update-address', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'update_address']);
Route::get('/customer/my-order', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'add_customer']);
Route::get('/customer/view-order/{id}', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'add_customer']);
Route::get('/customer/my-wishlist', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'customer_wishlist']);
Route::get('/customer/logout', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'customer_logout']);
Route::get('/customer/forget-password', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'forget_password']);
Route::post('/customer/resetpassword', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'reset_password']);
Route::get('/getnewpasswordform/{id}', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'getnewpasswordform']);
Route::get('/getnewpassword/{id}/{token}', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'getnewpassword']);
Route::post('/customer/savenewpassword', [App\Http\Controllers\Frontend\Customer\CustomerController::class, 'savenewpassword']);

//Checkout Pages
Route::post('/checkout/proceed', [App\Http\Controllers\Frontend\Checkout\CheckoutController::class, 'index']);
Route::post('/checkout/save', [App\Http\Controllers\Frontend\Checkout\CheckoutController::class, 'save']);
Route::get('/checkout/edit/{id}/{qty}/{orderID}', [App\Http\Controllers\Frontend\Checkout\CheckoutController::class, 'edit']);
Route::post('/checkout/update', [App\Http\Controllers\Frontend\Checkout\CheckoutController::class, 'update']);
Route::get('/payment/{id}/{qty}/{orderID}', [App\Http\Controllers\Frontend\Checkout\CheckoutController::class, 'payment']);
Route::post('/payment/order-process/{id}/{qty}/{orderID}', [App\Http\Controllers\Frontend\Checkout\CheckoutController::class, 'order_process'])->name('order.process');

Route::get('/blog', [App\Http\Controllers\Frontend\MainController::class, 'getBlogList'])->name('blogList'); // Blog Page
Route::get('/blog/{url}', [App\Http\Controllers\Frontend\MainController::class, 'getSingleBlog']); // Single Blog Page

Route::get('/contact', [App\Http\Controllers\Frontend\MainController::class, 'contact']);
Route::post('/sendcontactmail', [App\Http\Controllers\Frontend\MainController::class, 'sendContactMail']);
Route::get('/contact', [App\Http\Controllers\Frontend\MainController::class, 'contact']);

Route::get('/thankyou', function () {
    return view('frontend.thankyou');
});

Route::post('/search', [App\Http\Controllers\Frontend\MainController::class, 'get_search_data'])->name('search'); // Search Page
Route::get('/search', [App\Http\Controllers\Frontend\MainController::class, 'get_search_data']); // Search Page

Route::get('/cancellation-policy', [App\Http\Controllers\Frontend\MainController::class, 'cancellation_policy']);
Route::get('/terms-conditions', [App\Http\Controllers\Frontend\MainController::class, 'terms_conditions']);
Route::get('/privacy-policy', [App\Http\Controllers\Frontend\MainController::class, 'privacy_policy']);
Route::get('/shipping-payment', [App\Http\Controllers\Frontend\MainController::class, 'shipping_payment']);
Route::get('/return-policy', [App\Http\Controllers\Frontend\MainController::class, 'return_policy']);

/*Route::get('/product/{url}', function () {
    return view('frontend.product.product-detail');
});*/
#Auth::routes();
#Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');