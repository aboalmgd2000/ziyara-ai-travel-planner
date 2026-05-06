<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Admin\PackageController;

use App\Http\Controllers\Admin\{DashboardController, AdminDestinationController, AdminTravelerController, AdminBookingController, GuideController, HotelController, CategoryController};
use App\Http\Controllers\Auth\{RegisterController, LoginController};
use App\Http\Controllers\Frontend\{HomeController, CustomerController};
use App\Http\Controllers\{AIPlannerController, ProfileController, WishlistController, ChatbotController};
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\PartnerController;


/*
|--------------------------------------------------------------------------
| Language & Currency Switchers
|--------------------------------------------------------------------------
*/
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'it', 'fr', 'es', 'ru'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::get('/set-currency/{curr}', function ($curr) {
    if (in_array($curr, ['USD', 'EUR', 'EGP', 'SAR'])) {
        session(['currency' => $curr]);
    }
    return back();
})->name('currency.switch');

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/all-destinations', [HomeController::class, 'destinations'])->name('destinations.index');
Route::get('/destination/{id}', [HomeController::class, 'showDestination'])->name('destinations.show');
Route::get('/package/{id}', [HomeController::class, 'showPackage'])->name('package.show');/*
|--------------------------------------------------------------------------
| AI Planner Routes
|--------------------------------------------------------------------------
*/
Route::get('/trips', [AIPlannerController::class, 'showForm'])->name('trips.index');
Route::get('/plan-my-trip', [AIPlannerController::class, 'showForm'])->name('ai.planner');
Route::post('/ai-generate-main', [AIPlannerController::class, 'generatePlan'])->name('ai.generate'); 
Route::get('/ai-checkout', [AIPlannerController::class, 'checkout'])->name('ai.checkout');
Route::post('/ai-checkout/store', [AIPlannerController::class, 'processCheckout'])->name('ai.checkout.store');
Route::get('/customize-trip', [AIPlannerController::class, 'customizeTrip'])->name('trip.customize');
Route::get('/hotel-details/{id}', [AIPlannerController::class, 'viewHotel'])->name('ai.hotel.details');

Route::post('/ai/generate-api', [AIPlannerController::class, 'generate'])->name('ai.generate_api');
Route::post('/ai/save-session', [AIPlannerController::class, 'saveSession'])->name('ai.save-session');
Route::get('/ai/itinerary', [AIPlannerController::class, 'showItinerary'])->name('ai.itinerary-view');
Route::post('/ai-chat', [ChatbotController::class, 'chat'])->name('ai.chat');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/my-profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/my-profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/my-dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
    Route::get('/my-dashboard/trip/{id}', [CustomerController::class, 'show'])->name('customer.trip.details');
    Route::get('/my-dashboard/trip/{id}/ticket', [AIPlannerController::class, 'downloadTicket'])->name('customer.trip.ticket');
    
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/my-wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    
    // 1. لوحة التحكم والمسافرين
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/travelers', [DashboardController::class, 'travelers'])->name('admin.travelers.index');
    Route::delete('/travelers/{id}', [DashboardController::class, 'destroyTraveler'])->name('admin.travelers.destroy');

    // 2. إدارة الحجوزات (حل الإيرور الحالي)
    Route::post('/bookings/{id}/update-status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.updateStatus');
    Route::resource('bookings', AdminBookingController::class)->names('admin.bookings');

    // 3. إدارة الوجهات (الترتيب مهم)
    Route::get('destinations/trash', [AdminDestinationController::class, 'trash'])->name('admin.destinations.trash');
    Route::get('destinations/{id}/restore', [AdminDestinationController::class, 'restore'])->name('admin.destinations.restore');
    Route::delete('destinations/{id}/force-delete', [AdminDestinationController::class, 'forceDelete'])->name('admin.destinations.forceDelete');
    Route::resource('destinations', AdminDestinationController::class)->names('admin.destinations');

    // 4. باقي الموارد
    Route::resource('categories', CategoryController::class)->names('admin.categories');
    Route::resource('guides', GuideController::class)->names('admin.guides');
    Route::resource('hotels', HotelController::class)->names('admin.hotels');

    Route::resource('packages', PackageController::class)->names('admin.packages');
});

// روابط بوابة الدفع
Route::get('/payment/success', [AIPlannerController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('/payment/cancel', [AIPlannerController::class, 'stripeCancel'])->name('stripe.cancel');

// مسارات نجاح وفشل الدفع عبر سترايب
Route::get('/payment/success', [AIPlannerController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('/payment/cancel', [AIPlannerController::class, 'stripeCancel'])->name('stripe.cancel');

Route::get('/partner/dashboard', [PartnerController::class, 'index'])
    ->middleware(['auth'])
    ->name('partner.dashboard');


// routes/web.php
Route::get('/partner/dashboard', [PartnerController::class, 'index'])
    ->middleware(['auth'])
    ->name('partner.dashboard');




    