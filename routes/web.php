<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminSolutionController;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [PageController::class, 'home'])->name('home');

// Language switch
Route::get('/lang/{locale}', function ($locale) {
    abort_unless(in_array($locale, ['en', 'km']), 404);
    session(['locale' => $locale]);
    return back();
})->name('lang.switch');

// About
Route::view('/about-us', 'pages.about')->name('about');

// Contact
Route::get('/contact-us', [ContactController::class, 'show'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'submit'])->name('contact.submit');

// Services
Route::get('/our-services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/our-services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Solutions
Route::get('/business-solution', [SolutionController::class, 'index'])->name('solutions.index');
Route::get('/business-solution/{slug}', [SolutionController::class, 'show'])->name('solutions.show');

// Case Studies
Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('casestudies.index');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->name('casestudies.show');

// Blog
Route::get('/blogs', [PostController::class, 'index'])->name('posts.index');
Route::get('/blogs/{slug}', [PostController::class, 'show'])->name('posts.show');


/*
|--------------------------------------------------------------------------
| Dashboard (Breeze)
|--------------------------------------------------------------------------
*/

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profile (Breeze)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::resource('solutions', AdminSolutionController::class)->except(['show']);
    });


/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';