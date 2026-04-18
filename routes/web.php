<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AdminController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/
Route::get('/',[WebsiteController::class,'home'])->name('home');
Route::get('/blog',[WebsiteController::class,'blog'])->name('blog');
Route::get('/about',[WebsiteController::class,'about'])->name('aboutus');
Route::get('/contact',[WebsiteController::class,'contact'])->name('contact');
Route::get('blogdetail/{id}',[WebsiteController::class,'blogdetail'])->name('blogdetail');
Route::post('storecontact',[WebsiteController::class,'storecontact'])->name('storecontact');



/*Route::middleware(['auth'])->group(function () {
  

});*/

Route::prefix('admin')->group(function () {
      // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/logo', [AdminController::class, 'showlogo'])->name('logo');
    Route::post('updatelogo',[AdminController::class,'updatelogo'])->name('updatelogo');

    // Admin Banner
    Route::get('/banner', [AdminController::class, 'banner'])->name('banner');
    // Admin Login Page
    Route::get('/login', [AdminController::class, 'home'])->name('login');
    Route::get('/boatservices',[AdminController::class,'boats'])->name('boats');
    Route::get('addboat',[AdminController::class,'addboat'])->name('addboat');
    Route::post('storeboat',[AdminController::class,'storeboat'])->name('storeboat');
    Route::get('deleteboat/{id}',[AdminController::class,'deleteboat'])->name('deleteboat');
    Route::get('editboat/{id}',[AdminController::class,'editboat'])->name('editboat');
    Route::post('updateboat',[AdminController::class,'updateboat'])->name('updateboat');
    Route::get('boatdetail/{id}',[AdminController::class,'boatdetail'])->name('boatdetail');
    Route::get('deleteimage/{id}',[AdminController::class,'deleteimage'])->name('deleteimage');
    Route::get('deletefeature/{id}',[AdminController::class,'deletefeature'])->name('deletefeature');
    // Admin Login Post
    Route::post('/login', [AdminController::class, 'login'])->name('adminlogin');
    Route::post('/updatebanner',[AdminController::class, 'updatebanner'])->name('updatebanner');
    Route::get('/about',[AdminController::class,'about'])->name('about');
    Route::post('updateabout',[AdminController::class,'updateabout'])->name('updateabout');

    Route::get('/blogs',[AdminController::class,'blogs'])->name('blogs');
    Route::get('addblog',[AdminController::class,'addblog'])->name('addblog');
    Route::post('storeblog',[AdminController::class,'storeblog'])->name('storeblog');
    Route::get('deleteblog/{id}',[AdminController::class,'deleteblog'])->name('deleteblog');
    Route::get('editblog/{id}',[AdminController::class,'editblog'])->name('editblog');
    Route::post('updateblog',[AdminController::class,'updateblog'])->name('updateblog');



    Route::get('/testimonials',[AdminController::class,'testimonials'])->name('testimonials');
    Route::get('addtestimonial',[AdminController::class,'addtestimonial'])->name('addtestimonial');
    Route::post('storetestimonial',[AdminController::class,'storetestimonial'])->name('storetestimonial');
    Route::get('deletetestimonial/{id}',[AdminController::class,'deletetestimonial'])->name('deletetestimonial');
    Route::get('edittestimonial/{id}',[AdminController::class,'edittestimonial'])->name('edittestimonial');
    Route::post('updatetestimonial',[AdminController::class,'updatetestimonial'])->name('updatetestimonial');
    Route::get('/contactus',[AdminController::class,'contact'])->name('contactus');
    Route::get('/delcontact/{id}',[AdminController::class,'delcontact'])->name('delcontact');
    //Route::get('/logout',[AdminController::class,'logout'])->name('logout');
});




