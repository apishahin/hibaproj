<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MediatorController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SafetyController;
use App\Http\Controllers\SavedController;
use App\Http\Controllers\SafeHubController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\WishController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| পাবলিক রুট
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [ListingController::class, 'explore'])->name('listings.explore');

Route::get('/wishes', [WishController::class, 'index'])->name('wishes.index');
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');

Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');
Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
Route::get('/safe-hubs', [SafeHubController::class, 'index'])->name('hubs.index');
Route::get('/safe-hubs/{hub}', [SafeHubController::class, 'show'])->name('hubs.show');
Route::get('/safety', [SafetyController::class, 'index'])->name('safety.index');
Route::get('/pages/how-it-works', [LegalController::class, 'how'])->name('pages.how');
Route::get('/legal/{page}', [LegalController::class, 'show'])->name('legal.show');
Route::get('/volunteer/apply', [VolunteerController::class, 'create'])->name('volunteer.create');
Route::post('/volunteer/apply', [VolunteerController::class, 'store'])->name('volunteer.store');

/*
|--------------------------------------------------------------------------
| গেস্ট / অথ
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/forgot-password', [PasswordController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| সদস্য রুট (লগইন আবশ্যক)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/welcome', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/welcome', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/gifts/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/gifts', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/gifts/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/gifts/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/gifts/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');

    Route::get('/wishes/create', [WishController::class, 'create'])->name('wishes.create');
    Route::post('/wishes', [WishController::class, 'store'])->name('wishes.store');
    Route::get('/wishes/{wish}', [WishController::class, 'show'])->name('wishes.show');
    Route::get('/matches/{listing}', [WishController::class, 'match'])->name('matches.show');
    Route::post('/matches/{listing}', [WishController::class, 'acceptMatch'])->name('matches.accept');
    Route::post('/wishes/{wish}/offer', [WishController::class, 'offer'])->name('wishes.offer');

    Route::get('/donate', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');

    Route::get('/stories/create', [StoryController::class, 'create'])->name('stories.create');
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');

    Route::get('/saved', [SavedController::class, 'index'])->name('saved.index');
    Route::post('/gifts/{listing}/save', [SavedController::class, 'toggle'])->name('saved.toggle');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('settings.profile');
    Route::put('/settings/profile', [ProfileController::class, 'update'])->name('settings.profile.update');
    Route::put('/settings/password', [ProfileController::class, 'updatePassword'])->name('settings.password.update');

    Route::get('/handovers', [HandoverController::class, 'index'])->name('handovers.index');
    Route::get('/handovers/{handover}', [HandoverController::class, 'show'])->name('handovers.show');
    Route::post('/handovers/{handover}/accept', [HandoverController::class, 'accept'])->name('handovers.accept');
    Route::post('/handovers/{handover}/schedule', [HandoverController::class, 'schedule'])->name('handovers.schedule');
    Route::post('/handovers/{handover}/messages', [HandoverController::class, 'message'])->name('handovers.message');
    Route::get('/handovers/{handover}/pin', [HandoverController::class, 'pinForm'])->name('handovers.pin');
    Route::post('/handovers/{handover}/pin', [HandoverController::class, 'verifyPin'])->name('handovers.pin.verify');

    Route::get('/chat', [HandoverController::class, 'chatIndex'])->name('chat.index');

    Route::get('/report', [SafetyController::class, 'reportForm'])->name('safety.report');
    Route::post('/report', [SafetyController::class, 'reportStore'])->name('safety.report.store');

    Route::get('/mediator/desk', [MediatorController::class, 'desk'])->name('mediator.desk')
        ->middleware('can:handovers.mediate');
});

/* পাবলিক বিস্তারিত — স্ট্যাটিক রুটগুলোর পরে নিবন্ধিত, যাতে /gifts/create কনফ্লিক্ট না করে */
Route::get('/gifts/{listing}', [ListingController::class, 'show'])->name('listings.show');

/*
|--------------------------------------------------------------------------
| প্রশাসন
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission:listings.approve'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');
    Route::post('/moderation/{listing}/approve', [AdminController::class, 'approveListing'])->name('moderation.approve');
    Route::post('/moderation/{listing}/reject', [AdminController::class, 'rejectListing'])->name('moderation.reject');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/suspend', [AdminController::class, 'suspendUser'])->name('users.suspend');
    Route::get('/volunteers', [AdminController::class, 'volunteers'])->name('volunteers');
    Route::get('/volunteer-applications', [AdminController::class, 'applications'])->name('volunteer-applications');
    Route::post('/volunteer-applications/{application}/approve', [AdminController::class, 'approveApplication'])->name('applications.approve');
    Route::post('/volunteer-applications/{application}/reject', [AdminController::class, 'rejectApplication'])->name('applications.reject');
    Route::get('/donations', [AdminController::class, 'donations'])->name('donations');
    Route::post('/donations/{donation}/verify', [AdminController::class, 'verifyDonation'])->name('donations.verify');
    Route::get('/partners', [AdminController::class, 'partners'])->name('partners');
    Route::get('/cms', [AdminController::class, 'cms'])->name('cms');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/locations', [AdminController::class, 'locations'])->name('locations');
    Route::post('/locations/settings', [AdminController::class, 'locationSettings'])->name('locations.settings');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
    Route::get('/pages-ads', [AdminController::class, 'pagesAds'])->name('pages-ads');
    Route::get('/branding', [AdminController::class, 'branding'])->name('branding');
    Route::get('/api-access', [AdminController::class, 'apiAccess'])->name('api-access');
    Route::get('/settings/login', [AdminController::class, 'settingsLogin'])->name('settings.login');
    Route::get('/settings/mail', [AdminController::class, 'settingsMail'])->name('settings.mail');
    Route::get('/settings/storage', [AdminController::class, 'settingsStorage'])->name('settings.storage');
    Route::get('/settings/system', [AdminController::class, 'settingsSystem'])->name('settings.system');
});
