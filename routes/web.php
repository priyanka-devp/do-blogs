<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\HomeController;
use App\Http\Controllers\Backend\LeadController;
use App\Http\Controllers\Backend\Current_opening\currentOpening;
use Illuminate\Support\Facades\Artisan;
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
// Route::get('/', function () {
//     return view('frontend.multimediaBlog.blog');
// });


// Public routes inside IP restriction
Route::middleware(['restrict.ip'])->group(function () {

    // Login page
    Route::get('/admin', function () {
        return view('backend.auth.login');
    });

    // Login process
    Route::post('/signin', [App\Http\Controllers\Backend\MainController::class, 'index'])
        ->name('signin');

    // Logout
    Route::get('/signout', [App\Http\Controllers\Backend\MainController::class, 'admin_logout'])
        ->name('signout');

    // Protected Admin Routes
    Route::middleware(['admin.auth'])->group(function () {

        Route::get('/dashboard', function () {
            return view('backend.home');
        });

        // All your admin routes here
        Route::get('/new-banner-form', [BannerController::class, 'new_banner_form']);
        Route::post('/add-page-banner', [BannerController::class, 'add_page_banner']);
        Route::post('/add-banner', [BannerController::class, 'add_banner']);
        Route::get('/edit-banner-form/{id}', [BannerController::class, 'edit_banner_form']);
        Route::post('/update-banner', [BannerController::class, 'update_banner']);
        Route::get('/delete-banner/{id}', [BannerController::class, 'delete_banner']);
        Route::get('/banner-list', [BannerController::class, 'banner_list']);

        // Blog Routes
        
        Route::post('/ckeditor/upload', [App\Http\Controllers\Backend\Ckeditor\CkeditorController::class, 'upload'])->name('ckeditor.upload');
        Route::get('/new-blog-category-form', [BlogController::class, 'new_blog_category_form']);
        Route::post('/add-blog-category', [BlogController::class, 'add_blog_category']);
        Route::get('/blog-category-list', [BlogController::class, 'blog_category_list']);
       
        Route::get('/new-blog-category-form', [App\Http\Controllers\Backend\Blog\BlogController::class, 'new_blog_category_form']);
        Route::post('/add-blog-category-banner', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_category_banner']);
        Route::post('/add-blog-category', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_category']);
        Route::get('/edit-blog-category-form/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'edit_blog_category_form']);
        Route::post('/update-blog-category', [App\Http\Controllers\Backend\Blog\BlogController::class, 'update_blog_category']);
        Route::get('/delete-blog-category/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'delete_blog_category']);
        Route::get('/blog-category-list', [App\Http\Controllers\Backend\Blog\BlogController::class, 'blog_category_list']);
        Route::get('/banner-image', [App\Http\Controllers\Backend\Blog\BlogController::class, 'banner-image']);
            
        Route::get('new-blog-form', [App\Http\Controllers\Backend\Blog\BlogController::class, 'new_blog_form']);
        Route::post('/add-blog-banner', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_banner']);
        Route::post('/add-featured-images', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_featured_blog']);
        Route::post('/add-blog', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog']);
        Route::get('/edit-blog-form/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'edit_blog_form']);
        Route::post('/update-blog', [App\Http\Controllers\Backend\Blog\BlogController::class, 'update_blog']);
        Route::get('/delete-blog/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'delete_blog']);
        Route::get('/blog-list', [App\Http\Controllers\Backend\Blog\BlogController::class, 'blog_list']);
        Route::get('/uncategorized-list', [App\Http\Controllers\Backend\Blog\BlogController::class, 'uncategorized']);
        Route::get('/add-new-author', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_new_author_name']);
        Route::get('/get-author-list', [App\Http\Controllers\Backend\Blog\BlogController::class, 'get_author_list']);
        Route::post('/add-blog-author-banner', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_author_banner']);
        Route::post('/add-blog-author', [App\Http\Controllers\Backend\Blog\BlogController::class, 'add_blog_author']);
        Route::post('/update-blog-author', [App\Http\Controllers\Backend\Blog\BlogController::class, 'update_author_name']);
        Route::get('/edit-blog-author-form/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'edit_blog_author_form']);
        Route::get('/delete-author/{id}', [App\Http\Controllers\Backend\Blog\BlogController::class, 'delete_author']);

    });

});

//Testing
Route::get('/testing', [App\Http\Controllers\Frontend\Home\HomeController::class, 'blog_testing']);

Route::get('/', [App\Http\Controllers\Frontend\Home\HomeController::class, 'getBlog']);
Route::get('/blogcopy', [App\Http\Controllers\Frontend\Home\HomeController::class, 'getBlogcopy']);
Route::get('/blogcopy/{url}', [App\Http\Controllers\Frontend\Home\HomeController::class, 'getSingleBlogCopy']);
Route::get('/{url}', [App\Http\Controllers\Frontend\Home\HomeController::class, 'getSingleBlog']);
Route::get('/category/{url}', [App\Http\Controllers\Frontend\Home\HomeController::class, 'getBlogByCat']);
Route::get('/author/{url}', [App\Http\Controllers\Frontend\Home\HomeController::class, 'getBlogByAuthor']);



