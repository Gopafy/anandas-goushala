<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\DonateController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────

use App\Models\GalleryItem;

Route::get('/', function() {
    $galleryItems = GalleryItem::visible()->images()->take(6)->get();
    $recentDonations = \App\Models\Donation::publiclyListed()->latest()->take(10)->get();
    $poojas = \App\Models\Pooja::active()->latest()->take(6)->get();
    return view('welcome', compact('galleryItems', 'recentDonations', 'poojas'));
})->name('home');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/gallery', [App\Http\Controllers\Public\GalleryController::class, 'index'])->name('gallery');

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/contact', fn() => view('contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/donate', [DonateController::class, 'index'])->name('donate');
Route::post('/donate', [DonateController::class, 'store'])->middleware('throttle:10,1')->name('donate.store');
Route::post('/donate/manual-submit', [DonateController::class, 'submitManualPayment'])->middleware('throttle:10,1')->name('donate.manual-submit');
Route::post('/razorpay/webhook', \App\Http\Controllers\Public\RazorpayWebhookController::class)->name('razorpay.webhook')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
Route::post('/donate/callback', [DonateController::class, 'callback'])->name('donate.callback')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
Route::get('/donate/success', [DonateController::class, 'success'])->name('donate.success');
Route::get('/donate/failed', fn() => view('donate-failed'))->name('donate.failed');

// Poojas Public Routes
Route::get('/poojas', [App\Http\Controllers\Public\PoojaController::class, 'index'])->name('poojas.index');
Route::get('/poojas/success', [App\Http\Controllers\Public\PoojaController::class, 'success'])->name('poojas.success');
Route::post('/poojas/manual-submit', [App\Http\Controllers\Public\PoojaController::class, 'submitManualPayment'])->middleware('throttle:10,1')->name('poojas.manual-submit');
Route::get('/poojas/failed', [App\Http\Controllers\Public\PoojaController::class, 'failed'])->name('poojas.failed');
Route::get('/poojas/{pooja}', [App\Http\Controllers\Public\PoojaController::class, 'show'])->name('poojas.show');
Route::post('/poojas', [App\Http\Controllers\Public\PoojaController::class, 'store'])->middleware('throttle:10,1')->name('poojas.store');
Route::post('/poojas/callback', [App\Http\Controllers\Public\PoojaController::class, 'callback'])->name('poojas.callback')->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// Media fallback: serves admin uploads even if the public/storage link is missing
Route::get('/storage/{path}', \App\Http\Controllers\Public\MediaController::class)->where('path', '.*')->name('media');

// Sitemap & Robots
Route::get('/sitemap.xml', [App\Http\Controllers\Public\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [App\Http\Controllers\Public\SeoController::class, 'robots'])->name('robots');

// ─── Admin Auth Routes ─────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->middleware('throttle:5,1')->name('forgot-password.post');
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('verify-otp');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('verify-otp.post');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('reset-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password.post');

    // ─── Admin Protected Routes ────────────────────────────────────────────────
    Route::middleware(\App\Http\Middleware\AdminAuthenticated::class)->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Poojas CRUD (restricted to Super Admin)
        Route::middleware(\App\Http\Middleware\SuperAdminAuthenticated::class)->group(function () {
            Route::resource('poojas', \App\Http\Controllers\Admin\AdminPoojaController::class)->except(['show']);
        });

        // Pooja bookings (accessible by both Admin and Super Admin)
        Route::get('/pooja-registrations', [\App\Http\Controllers\Admin\AdminPoojaController::class, 'registrations'])->name('poojas.registrations');
        Route::get('/pooja-registrations/{registration}/screenshot', [\App\Http\Controllers\Admin\AdminPoojaController::class, 'screenshot'])->name('poojas.screenshot');
        Route::post('/pooja-registrations/{registration}/approve', [\App\Http\Controllers\Admin\AdminPoojaController::class, 'approve'])->name('admin.poojas.approve');
        Route::post('/pooja-registrations/{registration}/reject', [\App\Http\Controllers\Admin\AdminPoojaController::class, 'reject'])->name('admin.poojas.reject');

        // Donations
        Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
        Route::get('/donations/{donation}', [AdminDonationController::class, 'show'])->name('donations.show');
        Route::post('/donations/{donation}/approve', [AdminDonationController::class, 'approve'])->name('donations.approve');
        Route::post('/donations/{donation}/reject', [AdminDonationController::class, 'reject'])->name('donations.reject');
        Route::get('/donations/{donation}/screenshot', [AdminDonationController::class, 'screenshot'])->name('donations.screenshot');
        Route::get('/donations/{donation}/receipt', [AdminDonationController::class, 'downloadReceipt'])->name('donations.receipt');

        // Articles
        Route::resource('articles', AdminArticleController::class)->except(['show']);

        // Categories
        Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Gallery
        Route::get('/gallery', [AdminGalleryController::class, 'index'])->name('gallery.index');
        Route::get('/gallery/create', [AdminGalleryController::class, 'create'])->name('gallery.create');
        Route::post('/gallery/image', [AdminGalleryController::class, 'storeImage'])->name('gallery.store-image');
        Route::post('/gallery/video', [AdminGalleryController::class, 'storeVideo'])->name('gallery.store-video');
        Route::post('/gallery/youtube', [AdminGalleryController::class, 'storeYoutube'])->name('gallery.store-youtube');
        Route::get('/gallery/{galleryItem}/edit', [AdminGalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('/gallery/{galleryItem}', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{galleryItem}', [AdminGalleryController::class, 'destroy'])->name('gallery.destroy');
        Route::patch('/gallery/{galleryItem}/toggle', [AdminGalleryController::class, 'toggleVisibility'])->name('gallery.toggle');

        // Contact Enquiries
        Route::get('/contact', [AdminContactController::class, 'index'])->name('contact.index');
        Route::get('/contact/{contactEnquiry}', [AdminContactController::class, 'show'])->name('contact.show');
        Route::post('/contact/{contactEnquiry}/respond', [AdminContactController::class, 'markResponded'])->name('contact.respond');
        Route::delete('/contact/{contactEnquiry}', [AdminContactController::class, 'destroy'])->name('contact.destroy');
    });
});
