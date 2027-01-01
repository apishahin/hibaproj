<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\TokenController;
use App\Http\Controllers\Admin\CmsPageController as AdminCmsPageController;
use App\Http\Controllers\Admin\ListingReviewController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\CmsPageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Payment\PaymentController;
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
Route::get('/gifts/{listing}/request-count', [\App\Http\Controllers\GiftRequestController::class, 'count'])->name('gifts.request-count');

// v25.2 — ক্যাটাগরি টগল বাদ দেওয়া হয়েছে, তাই পুরোনো প্রেফারেন্স রুটটি আর দরকার নেই।
// পুরোনো ব্রাউজার/বুকমার্ক ভাঙবে না — চুপচাপ হোমপেজে ফেরত পাঠায়।
Route::post('/home/categories-pref', fn () => response()->json(['ok' => true, 'removed' => true]))
    ->middleware('web')->name('home.categories.pref');

// পেমেন্ট গেটওয়ের ওয়েবহুক/কলব্যাক — লগইন ছাড়াই (গেটওয়ে নিজেই কল করে)
/* v23 — UddoktaPay: বাতিল ফেরত ও IPN (ওয়েবহুক) */
Route::get('/payment/uddoktapay/cancel/{reference}', [PaymentController::class, 'uddoktapayCancel'])
    ->name('payment.uddoktapay.cancel');
Route::post('/payment/uddoktapay/ipn', [PaymentController::class, 'uddoktapayIpn'])
    ->name('payment.uddoktapay.ipn');

Route::match(['get', 'post'], '/payment/{gateway}/callback', [PaymentController::class, 'callback'])
    ->whereIn('gateway', ['bkash', 'sslcommerz', 'uddoktapay'])
    ->name('payment.callback');

Route::get('/wishes', [WishController::class, 'index'])->name('wishes.index');
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');

Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');
Route::get('/community', [\App\Http\Controllers\CommunityDirectoryController::class, 'index'])->name('community.directory');
Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
Route::get('/stories/{story}', [StoryController::class, 'show'])->whereNumber('story')->name('stories.show');
Route::get('/safe-hubs', [SafeHubController::class, 'index'])->name('hubs.index');
Route::get('/safe-hubs/{hub}', [SafeHubController::class, 'show'])->name('hubs.show');
Route::get('/safety', [SafetyController::class, 'index'])->name('safety.index');
Route::get('/pages/how-it-works', [LegalController::class, 'how'])->name('pages.how');
Route::get('/how-it-works', [LegalController::class, 'how'])->name('pages.how.short');
Route::get('/legal/{page}', [LegalController::class, 'show'])->name('legal.show');
// সংক্ষিপ্ত অ্যালিয়াস — ফুটার/পুরোনো লিংকে ব্যবহৃত
Route::get('/terms', [LegalController::class, 'show'])->defaults('page', 'terms')->name('legal.terms');
Route::get('/privacy', [LegalController::class, 'show'])->defaults('page', 'privacy')->name('legal.privacy');
Route::get('/volunteer/apply', [VolunteerController::class, 'create'])->name('volunteer.create');
Route::post('/volunteer/apply', [VolunteerController::class, 'store'])->name('volunteer.store');

/*
|--------------------------------------------------------------------------
| গেস্ট / অথ
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    // v25.8 — গেস্ট পপআপ থেকে লগইন (JSON, পেজ রিলোড নয়)
    Route::post('/login/quick', [\App\Http\Controllers\Auth\QuickLoginController::class, 'store'])->name('login.quick');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/login/otp', [OtpLoginController::class, 'show'])->name('otp.form');
    Route::post('/login/otp', [OtpLoginController::class, 'send'])->name('otp.send');
    Route::get('/login/otp/verify', [OtpLoginController::class, 'verifyForm'])->name('otp.verify.form');
    Route::post('/login/otp/verify', [OtpLoginController::class, 'verify'])->name('otp.verify');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::post('/register/otp', [RegisterController::class, 'sendOtp'])->name('register.otp');
    /* v16 — Google দিয়ে লগইন */
    Route::get('/auth/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'callback'])->name('auth.google.callback');

    Route::get('/forgot-password', [PasswordController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');
});

/* v17 — Google লগইনের পরে মোবাইল যাচাই (লগইন করা অবস্থায়) */
Route::middleware('auth')->group(function () {
    Route::get('/login/otp/verify-phone', [\App\Http\Controllers\Auth\OtpLoginController::class, 'verifyPhoneForm'])->name('otp.verify.phone');
    Route::post('/login/otp/verify-phone', [\App\Http\Controllers\Auth\OtpLoginController::class, 'sendVerifyPhone'])->name('otp.verify.phone.send');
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
    Route::post('/gifts/{listing}/withdraw', [ListingController::class, 'withdraw'])->name('listings.withdraw');
    Route::post('/gifts/{listing}/publish', [ListingController::class, 'publish'])->name('listings.publish');

    Route::get('/wishes/create', [WishController::class, 'create'])->name('wishes.create');
    Route::post('/wishes', [WishController::class, 'store'])->name('wishes.store');
    Route::get('/wishes/{wish}/edit', [WishController::class, 'edit'])->name('wishes.edit');
    Route::put('/wishes/{wish}', [WishController::class, 'update'])->name('wishes.update');
    Route::get('/wishes/{wish}', [WishController::class, 'show'])->name('wishes.show');
    Route::get('/matches/{listing}', [WishController::class, 'match'])->name('matches.show');
    Route::post('/matches/{listing}', [WishController::class, 'acceptMatch'])->name('matches.accept');
    Route::post('/wishes/{wish}/offer', [WishController::class, 'offer'])->name('wishes.offer');

    Route::get('/donate', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/donations/{donation:reference}', [DonationController::class, 'show'])->name('donations.show');
    /* v23 — অনুদান ফেরতের আবেদন (সদস্য নিজে) */
    Route::post('/donations/{donation:reference}/refund', [DonationController::class, 'requestRefund'])->name('donations.refund.store');

    // পেমেন্ট (ডেমো/স্যান্ডবক্স + ভবিষ্যতের লাইভ গেটওয়ে)
    Route::get('/payment/{donation:reference}/start', [PaymentController::class, 'start'])->name('payments.start');
    Route::get('/payment/{donation:reference}/demo', [PaymentController::class, 'demo'])->name('payment.demo.show');
    Route::post('/payment/{donation:reference}/confirm', [PaymentController::class, 'confirm'])->name('payment.demo.confirm');


    Route::get('/stories/create', [StoryController::class, 'create'])->name('stories.create');
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
    Route::post('/stories/{story}/love', [StoryController::class, 'toggleLove'])->whereNumber('story')->name('stories.love');

    Route::get('/saved', [SavedController::class, 'index'])->name('saved.index');
    Route::post('/gifts/{listing}/save', [SavedController::class, 'toggle'])->name('saved.toggle');
    Route::post('/gifts/{listing}/thanks', [\App\Http\Controllers\ThankController::class, 'toggle'])->name('thanks.toggle');
    Route::post('/gifts/{listing}/request', [\App\Http\Controllers\GiftRequestController::class, 'store'])->name('gifts.request');
    Route::post('/requests/{handover}/accept', [\App\Http\Controllers\GiftRequestController::class, 'accept'])->name('gifts.request.accept');
    Route::post('/requests/{handover}/cancel', [\App\Http\Controllers\GiftRequestController::class, 'cancel'])->name('gifts.request.cancel');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('settings.profile');
    Route::put('/settings/profile', [ProfileController::class, 'update'])->name('settings.profile.update');
    Route::post('/settings/profile/photo', [ProfileController::class, 'updatePhoto'])->name('settings.profile.photo');
    Route::delete('/settings/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('settings.profile.photo.destroy');
    Route::put('/settings/password', [ProfileController::class, 'updatePassword'])->name('settings.password.update');
    Route::put('/settings/password/set', [ProfileController::class, 'setPassword'])->name('settings.password.set');

    /* v20 — নিজের অ্যাকাউন্ট মুছে ফেলা (ডাটা-সুরক্ষা) */
    Route::delete('/settings/account', [ProfileController::class, 'destroy'])->name('settings.account.destroy');

    /* v22 — বার্তা কেন্দ্র: সব চ্যাট এক জায়গায় + অপঠিত সংখ্যা */
    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread', [\App\Http\Controllers\MessageController::class, 'unread'])->name('messages.unread');
    Route::post('/handovers/{handover}/messages/read', [\App\Http\Controllers\MessageController::class, 'markRead'])->name('handovers.messages.read');

    Route::get('/handovers', [HandoverController::class, 'index'])->name('handovers.index');
    Route::get('/handovers/{handover}', [HandoverController::class, 'show'])->name('handovers.show');
    Route::post('/handovers/{handover}/accept', [HandoverController::class, 'accept'])->name('handovers.accept');
    Route::post('/handovers/{handover}/schedule', [HandoverController::class, 'schedule'])->name('handovers.schedule');
    Route::post('/handovers/{handover}/request-method', [HandoverController::class, 'selectRequestedMethod'])->name('handovers.request-method.select');
    Route::post('/handovers/{handover}/logistics/confirm', [HandoverController::class, 'confirmLogistics'])->name('handovers.logistics.confirm');
    Route::post('/handovers/{handover}/transfer/confirm', [HandoverController::class, 'confirmTransfer'])->name('handovers.transfer.confirm');
    Route::post('/handovers/{handover}/cancel', [HandoverController::class, 'cancel'])->name('handovers.cancel');
    Route::post('/handovers/{handover}/messages', [HandoverController::class, 'message'])->name('handovers.message');
    Route::post('/handovers/{handover}/typing', [HandoverController::class, 'typing'])->name('handovers.typing');
    Route::get('/handovers/{handover}/messages', [HandoverController::class, 'messages'])->name('handovers.messages.feed');
    Route::get('/handovers/{handover}/pin', [HandoverController::class, 'pinForm'])->name('handovers.pin');
    Route::post('/handovers/{handover}/pin', [HandoverController::class, 'verifyPin'])->name('handovers.pin.verify');

    Route::get('/chat', [HandoverController::class, 'chatIndex'])->name('chat.index');

    Route::get('/report', [SafetyController::class, 'reportForm'])->name('safety.report');
    Route::post('/report', [SafetyController::class, 'reportStore'])->name('safety.report.store');

    Route::get('/mediator/desk', [MediatorController::class, 'desk'])->name('mediator.desk')
        ->middleware('can:handovers.mediate');
});

/* অবস্থান — অটো-ডিটেকশন ও ক্যাসকেড (পাবলিক, auth ছাড়াই) */
Route::prefix('location')->name('location.')->controller(\App\Http\Controllers\LocationController::class)->group(function () {
    Route::get('/current', 'current')->name('current');
    Route::post('/detect', 'detect')->name('detect');
    Route::post('/set', 'set')->name('set');
    Route::get('/search', 'search')->name('search');
    Route::get('/divisions', 'divisions')->name('divisions');
    // v25.3 — বিভাগ+জেলা+উপজেলা একসাথে (একবার নামালে ড্রপডাউনে আর অপেক্ষা নেই)
    Route::get('/tree', 'tree')->name('tree');
    Route::get('/unions', 'allUnions')->name('unions.all');
    Route::get('/districts/{division}', 'districts')->name('districts');
    Route::get('/upazilas/{district}', 'upazilas')->name('upazilas');
    Route::get('/unions/{upazila}', 'unions')->name('unions');
});

/* পাবলিক বিস্তারিত — স্ট্যাটিক রুটগুলোর পরে নিবন্ধিত, যাতে /gifts/create কনফ্লিক্ট না করে */
Route::get('/gifts/{listing}', [ListingController::class, 'show'])->name('listings.show');

/* SEO — sitemap ও robots (অ্যাডমিন-নিয়ন্ত্রিত) */
/* v21 — অ্যাপ (PWA): অফলাইন পাতা ও ম্যানিফেস্ট (স্ট্যাটিক ফাইল, তাই public/) */
Route::get('/offline', fn () => view('public.offline', ['title' => 'অফলাইন — হীবা']))->name('offline');
/*
 | v21 — ছবির ফলব্যাক:
 | যদি সার্ভারে `php artisan storage:link` চালানো না থাকে, তবে /storage/... ফাইলটি
 | ওয়েব সার্ভার না পেলেও এখান থেকে সরাসরি পাঠানো হবে (শুধু storage/app/public-এর ভেতরের ফাইল)।
 */
Route::get('/storage/{path}', function (string $path) {
    $root = realpath(storage_path('app/public'));
    $file = realpath(storage_path('app/public/'.$path));

    abort_unless($root && $file && str_starts_with($file, $root) && is_file($file), 404);

    return response()->file($file, ['Cache-Control' => 'public, max-age=604800']);
})->where('path', '.*')->name('media.fallback');

Route::get('/manifest.webmanifest', function () {
    $path = public_path('manifest.webmanifest');
    abort_unless(is_file($path), 404);

    $json = json_decode(file_get_contents($path), true) ?: [];
    // অ্যাডমিনের থিম রঙ ও সাইটের নাম ম্যানিফেস্টে বসাই
    $json['name'] = setting('pwa.name') ?: 'FreeShareBD';
    $json['short_name'] = setting('pwa.short_name') ?: 'FreeShareBD';
    $json['description'] = setting('pwa.tagline') ?: 'ফ্রি শেয়ার বিডি — প্রতিবেশী সহযোগিতা';
    $logo = (string) setting('pwa.logo');
    if ($logo !== '') {
        $logoUrl = str_starts_with($logo, 'http') ? $logo : \App\Support\Media::url($logo);
        $extension = strtolower(pathinfo(parse_url($logo, PHP_URL_PATH) ?: $logo, PATHINFO_EXTENSION));
        $mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'png' => 'image/png', 'avif' => 'image/avif'][$extension] ?? 'image/png';
        $json['icons'] = [['src' => $logoUrl, 'sizes' => 'any', 'type' => $mime, 'purpose' => 'any maskable']];
    }
    $json['theme_color'] = setting('pwa.theme_color') ?: setting('theme.primary', '#005846');
    $json['background_color'] = setting('theme.surface', '#f9f9ff');

    return response()->json($json, 200, ['Content-Type' => 'application/manifest+json; charset=UTF-8']);
})->name('pwa.manifest');

/* v20 — ম্যাপে উপহার (কোনো বাইরের API key ছাড়াই) */
Route::get('/map', [\App\Http\Controllers\MapController::class, 'index'])->name('map');
Route::get('/map/data', [\App\Http\Controllers\MapController::class, 'data'])->name('map.data');

Route::get('/sitemap.xml', [\App\Http\Controllers\SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [\App\Http\Controllers\SeoController::class, 'robots'])->name('seo.robots');

/* পাবলিক দাতা প্রোফাইল — কার্ডের দাতার নামে ক্লিক করলে এখানে আসে */
Route::get('/donors/{user}', [\App\Http\Controllers\DonorController::class, 'show'])->name('donors.show');

/* অ্যাডমিন-নির্মিত পেজ */
Route::get('/p/{page}', [CmsPageController::class, 'show'])->name('cms.show');

/*
|--------------------------------------------------------------------------
| প্রশাসন
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission:listings.approve'])->prefix('admin')->name('admin.')->group(function () {
    /* ---- ব্র্যান্ডিং ও থিম ---- */
    Route::get('/branding-and-appearance', [\App\Http\Controllers\Admin\BrandingController::class, 'index'])->name('branding.editor');
    Route::post('/branding-and-appearance/preset/{preset}', [\App\Http\Controllers\Admin\BrandingController::class, 'preset'])->name('branding.preset');
    Route::post('/branding-and-appearance/logo', [\App\Http\Controllers\Admin\BrandingController::class, 'logo'])->name('branding.logo');
    Route::post('/branding-and-appearance/reset', [\App\Http\Controllers\Admin\BrandingController::class, 'reset'])->name('branding.reset');

    /* ---- হোমপেজ: ৩টি লেআউট, সেকশন ও লেখা ---- */
    Route::get('/homepage', [\App\Http\Controllers\Admin\HomepageController::class, 'edit'])->name('homepage');
    Route::post('/homepage/activate', [\App\Http\Controllers\Admin\HomepageController::class, 'activate'])->name('homepage.activate');
    Route::post('/homepage/sections/{layout}', [\App\Http\Controllers\Admin\HomepageController::class, 'saveSections'])->name('homepage.sections');
    Route::post('/homepage/texts', [\App\Http\Controllers\Admin\HomepageController::class, 'saveTexts'])->name('homepage.texts');
    Route::post('/homepage/impact-metrics', [\App\Http\Controllers\Admin\HomepageController::class, 'saveMetrics'])->name('homepage.metrics');

    /* ---- কমিউনিটি শুভাকাঙ্ক্ষী ডিরেক্টরি ---- */
    Route::get('/community-profiles', [\App\Http\Controllers\Admin\CommunityProfileController::class, 'index'])->name('community-profiles');
    Route::post('/community-profiles', [\App\Http\Controllers\Admin\CommunityProfileController::class, 'store'])->name('community-profiles.store');
    Route::put('/community-profiles/{profile}', [\App\Http\Controllers\Admin\CommunityProfileController::class, 'update'])->name('community-profiles.update');
    Route::delete('/community-profiles/{profile}', [\App\Http\Controllers\Admin\CommunityProfileController::class, 'destroy'])->name('community-profiles.destroy');
    Route::post('/community-profiles/visibility', [\App\Http\Controllers\Admin\CommunityProfileController::class, 'visibility'])->name('community-profiles.visibility');

    /* ---- সাইটের লেখা (v25.5, শুধু সুপার-অ্যাডমিন) ---- */
    Route::get('/site-texts', [\App\Http\Controllers\Admin\TextController::class, 'index'])->name('site-texts');
    Route::post('/site-texts', [\App\Http\Controllers\Admin\TextController::class, 'update'])->name('site-texts.update');
    Route::post('/site-texts/reset', [\App\Http\Controllers\Admin\TextController::class, 'reset'])->name('site-texts.reset');
    Route::post('/site-texts/purge', [\App\Http\Controllers\Admin\TextController::class, 'purge'])->name('site-texts.purge');

    /* ---- সেটিংস (অ্যাডমিন) ---- */
    Route::post('/handovers/{handover}/resolve', [HandoverController::class, 'resolve'])->name('handovers.resolve');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

    /* ---- উপহার পর্যালোচনা: যাচাই / সংশোধন / অনুমোদন (অ্যাডমিন + মোডারেটর) ---- */
    Route::get('/review', [ListingReviewController::class, 'queue'])->name('review.queue');
    Route::post('/review/bulk/approve-selected', [ListingReviewController::class, 'bulkApprove'])->name('review.bulk-approve');
    Route::post('/review/bulk', [ListingReviewController::class, 'bulkModerate'])->name('review.bulk');
    Route::get('/review/{listing}', [ListingReviewController::class, 'show'])->name('review.show');
    Route::post('/review/{listing}/approve', [ListingReviewController::class, 'approve'])->name('review.approve');
    Route::post('/review/{listing}/reject', [ListingReviewController::class, 'reject'])->name('review.reject');
    Route::post('/review/{listing}/changes', [ListingReviewController::class, 'requestChanges'])->name('review.changes');
    Route::post('/review/{listing}', [ListingReviewController::class, 'update'])->name('review.update')
        ->middleware('permission:listings.edit');
    Route::post('/review/{listing}/featured', [ListingReviewController::class, 'toggleFeatured'])->name('review.featured');
    Route::delete('/review/{listing}', [ListingReviewController::class, 'destroy'])->middleware('permission:listings.edit')->name('review.destroy');

    /* ---- পেজ (CMS) ---- */
    Route::get('/cms/pages', [AdminCmsPageController::class, 'index'])->name('cms.pages.index');
    Route::get('/cms/pages/create', [AdminCmsPageController::class, 'create'])->name('cms.pages.create');
    Route::post('/cms/pages', [AdminCmsPageController::class, 'store'])->name('cms.pages.store');
    Route::post('/cms/pages/blocks/add/{page}', [AdminCmsPageController::class, 'addBlock'])->name('cms.pages.blocks.add');
    Route::get('/cms/pages/{page}/edit', [AdminCmsPageController::class, 'edit'])->name('cms.pages.edit');
    Route::post('/cms/pages/{page}', [AdminCmsPageController::class, 'update'])->name('cms.pages.update');
    Route::post('/cms/pages/{page}/delete', [AdminCmsPageController::class, 'destroy'])->name('cms.pages.destroy');

    /* ---- ভূমিকা ও অনুমতি ---- */
    Route::get('/roles', [RoleController::class, 'index'])->name('roles')
        ->middleware('permission:roles.manage');
    Route::post('/roles/{role}', [RoleController::class, 'update'])->name('roles.update')
        ->middleware('permission:roles.manage');
    Route::post('/users/{user}/roles', [RoleController::class, 'assign'])->name('users.roles')
        ->middleware('permission:roles.manage');

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::post('/moderation/{listing}/approve', [AdminController::class, 'approveListing'])->name('moderation.approve');
    Route::post('/moderation/{listing}/reject', [AdminController::class, 'rejectListing'])->name('moderation.reject');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/suspend', [AdminController::class, 'suspendUser'])->name('users.suspend');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])
        ->middleware('permission:users.manage')->name('users.destroy');
    Route::get('/volunteers', [AdminController::class, 'volunteers'])->name('volunteers');
    Route::get('/volunteer-applications', [AdminController::class, 'applications'])->name('volunteer-applications');
    Route::post('/volunteer-applications/{application}/approve', [AdminController::class, 'approveApplication'])->name('applications.approve');
    Route::post('/volunteer-applications/{application}/reject', [AdminController::class, 'rejectApplication'])->name('applications.reject');
    Route::get('/donations', [AdminController::class, 'donations'])->name('donations');
    Route::post('/donations/{donation}/verify', [AdminController::class, 'verifyDonation'])->name('donations.verify');
    /* v23 — রিফান্ড: তৈরি / অনুমোদন / বাতিল */
    Route::post('/donations/{donation}/refund', [AdminController::class, 'storeRefund'])->name('donations.refund');
    Route::post('/refunds/{refund}/approve', [AdminController::class, 'approveRefund'])->name('refunds.approve');
    Route::post('/refunds/{refund}/reject', [AdminController::class, 'rejectRefund'])->name('refunds.reject');
    Route::get('/partners', [AdminController::class, 'partners'])->name('partners');
    Route::get('/cms', [AdminController::class, 'cms'])->name('cms');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::post('/categories/{category}/toggle', [AdminController::class, 'toggleCategory'])->name('categories.toggle');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    /* v21 — সেফ হাব ব্যবস্থাপনা (যোগ/সম্পাদনা/চালু-বন্ধ) */
    Route::get('/hubs', [\App\Http\Controllers\Admin\SafeHubAdminController::class, 'index'])->name('hubs');
    Route::get('/hubs/create', [\App\Http\Controllers\Admin\SafeHubAdminController::class, 'edit'])->name('hubs.create');
    Route::get('/hubs/{hub}/edit', [\App\Http\Controllers\Admin\SafeHubAdminController::class, 'edit'])->name('hubs.edit');
    // নোট: {hub} রুট-মডেল বাইন্ডিং slug দিয়ে হয়, তাই id-ও সমর্থন করি

    Route::post('/hubs/{hub?}', [\App\Http\Controllers\Admin\SafeHubAdminController::class, 'store'])->name('hubs.store');
    Route::post('/hubs/{hub}/toggle', [\App\Http\Controllers\Admin\SafeHubAdminController::class, 'toggle'])->name('hubs.toggle');

    Route::get('/locations', [AdminController::class, 'locations'])->name('locations');
    Route::get('/locations/manage', [LocationController::class, 'index'])->name('locations.manage');
    Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
    Route::post('/locations/{level}/{id}/toggle', [LocationController::class, 'toggle'])->name('locations.toggle');
    Route::post('/locations/{level}/{id}/delete', [LocationController::class, 'destroy'])->name('locations.destroy');
    Route::post('/locations/settings', [AdminController::class, 'locationSettings'])->name('locations.settings');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs');
    Route::get('/pages-ads', [AdminController::class, 'pagesAds'])->name('pages-ads');
    Route::get('/branding', [AdminController::class, 'branding'])->name('branding');
    Route::get('/api-access', [AdminController::class, 'apiAccess'])->name('api-access');
    Route::get('/settings/login', fn () => redirect()->to(url('/admin/settings/auth')))->name('settings.login');
    // v19 — মেইল সেটিংস এখন সেটিংসের আসল ট্যাব: /admin/settings/mail (নিচের {group} রুটে)
    // পুরোনো আলাদা রুট আর নেই — একই পথে দুই রুট থাকলে redirect লুপ হতো।

    Route::get('/settings/system', [AdminController::class, 'settingsSystem'])->name('settings.system');

    /* v16 — ব্যাকআপ / রিস্টোর / ক্যাশে পরিষ্কার */
    /* v20 — এক্সেল/CSV রপ্তানি */
    Route::get('/export', [\App\Http\Controllers\Admin\ExportController::class, 'index'])->name('export.index');
    Route::get('/export/{dataset}', [\App\Http\Controllers\Admin\ExportController::class, 'export'])
        ->where('dataset', '[a-z_]+')->name('export.download');

    Route::get('/maintenance', [\App\Http\Controllers\Admin\MaintenanceController::class, 'index'])->name('maintenance');
    Route::post('/maintenance/backup', [\App\Http\Controllers\Admin\MaintenanceController::class, 'create'])->name('maintenance.backup');
    Route::get('/maintenance/download/{name}', [\App\Http\Controllers\Admin\MaintenanceController::class, 'download'])->name('maintenance.download');
    Route::post('/maintenance/restore', [\App\Http\Controllers\Admin\MaintenanceController::class, 'restore'])->name('maintenance.restore');
    Route::get('/maintenance/storage', [\App\Http\Controllers\Admin\MaintenanceController::class, 'storage'])->name('maintenance.storage');
    /* v25 — ক্লাউড স্টোরেজ (S3 / R2) পরীক্ষা ও পুরোনো ছবি স্থানান্তর */
    Route::post('/settings/storage/test', [\App\Http\Controllers\Admin\StorageCloudController::class, 'test'])->name('settings.storage.test');
    Route::post('/settings/storage/migrate', [\App\Http\Controllers\Admin\StorageCloudController::class, 'migrate'])->name('settings.storage.migrate');
    Route::post('/maintenance/storage/recompress', [\App\Http\Controllers\Admin\MaintenanceController::class, 'recompress'])->name('maintenance.recompress');
    Route::post('/maintenance/test-mail', [\App\Http\Controllers\Admin\MaintenanceController::class, 'testMail'])->name('maintenance.test-mail');
    Route::post('/maintenance/test-sms', [\App\Http\Controllers\Admin\MaintenanceController::class, 'testSms'])->name('maintenance.test-sms');
    Route::post('/maintenance/clear-cache', [\App\Http\Controllers\Admin\MaintenanceController::class, 'clearCache'])->name('maintenance.cache');
    Route::delete('/maintenance/{name}', [\App\Http\Controllers\Admin\MaintenanceController::class, 'destroy'])->name('maintenance.destroy');

    /* গ্রুপভিত্তিক সেটিংস — নির্দিষ্ট রুটগুলোর পরে, যাতে /settings/system কনফ্লিক্ট না করে */
    Route::get('/settings/{group}', [SettingsController::class, 'index'])
        ->where('group', '[a-z_]+')->name('settings.group');
    Route::match(['post', 'put', 'patch'], '/settings/{group}', [SettingsController::class, 'update'])
        ->where('group', '[a-z_]+')->name('settings.update');
});

// উইশলিস্ট মডারেশন আলাদা permission-এ, যেন moderator-কে listing approval দিতে বাধ্য না হতে হয়।
// Reports have their own permission so moderators can work them without listing approval access.
Route::middleware(['auth', 'permission:reports.handle|listings.approve'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');
    Route::put('/reports/{report}/status', [AdminController::class, 'updateReport'])->name('moderation.reports.update');
});

Route::middleware(['auth', 'permission:wishes.moderate'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/wishes/review', [\App\Http\Controllers\Admin\WishModerationController::class, 'index'])->name('wishes.review');
    Route::post('/wishes/{wish}/approve', [\App\Http\Controllers\Admin\WishModerationController::class, 'approve'])->name('wishes.approve');
    Route::post('/wishes/bulk-approve', [\App\Http\Controllers\Admin\WishModerationController::class, 'bulkApprove'])->name('wishes.bulk-approve');
    Route::post('/wishes/bulk', [\App\Http\Controllers\Admin\WishModerationController::class, 'bulkModerate'])->name('wishes.bulk');
    Route::post('/wishes/{wish}/reject', [\App\Http\Controllers\Admin\WishModerationController::class, 'reject'])->name('wishes.reject');
    Route::put('/wishes/{wish}', [\App\Http\Controllers\Admin\WishModerationController::class, 'update'])->middleware('permission:wishes.edit')->name('wishes.update');
    Route::delete('/wishes/{wish}', [\App\Http\Controllers\Admin\WishModerationController::class, 'destroy'])->name('wishes.destroy');
});

/*
|--------------------------------------------------------------------------
| API (Sanctum টোকেন) — অ্যাডমিন সেটিংসে চালু/বন্ধ
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->prefix('api/v1')->name('api.')->group(function () {
    Route::get('/me', [ApiController::class, 'me'])->name('me');
    Route::get('/listings', [ApiController::class, 'listings'])->name('listings');
    Route::get('/listings/{id}', [ApiController::class, 'listing'])->name('listing');
    Route::post('/listings', [ApiController::class, 'storeListing'])->name('listings.store');
});

/* সদস্যের টোকেন ব্যবস্থাপনা (ওয়েব সেশন) */
Route::middleware('auth')->prefix('settings/api-tokens')->name('api.tokens.')->group(function () {
    Route::get('/', [TokenController::class, 'index'])->name('index');
    Route::post('/', [TokenController::class, 'store'])->name('store');
    Route::post('/{token}/delete', [TokenController::class, 'destroy'])->name('destroy');
});// কৃতজ্ঞতার গল্পের জন্য স্বতন্ত্র অনুমতি-নিয়ন্ত্রিত মডারেশন ডেস্ক.
Route::middleware(['auth', 'permission:stories.moderate'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/stories/review', [\App\Http\Controllers\Admin\StoryModerationController::class, 'index'])->name('stories.review');
    Route::put('/stories/{story}', [\App\Http\Controllers\Admin\StoryModerationController::class, 'update'])->name('stories.update');
    Route::post('/stories/bulk-approve', [\App\Http\Controllers\Admin\StoryModerationController::class, 'bulkApprove'])->name('stories.bulk-approve');
    Route::post('/stories/bulk', [\App\Http\Controllers\Admin\StoryModerationController::class, 'bulkModerate'])->name('stories.bulk');
    Route::post('/stories/{story}/{status}', [\App\Http\Controllers\Admin\StoryModerationController::class, 'decide'])->whereIn('status', ['approved', 'rejected'])->name('stories.decide');
    Route::delete('/stories/{story}', [\App\Http\Controllers\Admin\StoryModerationController::class, 'destroy'])->name('stories.destroy');
});

// Browser/PWA duplicate-account signals are manual-review-only; never use IP-based enforcement.
Route::middleware(['auth', 'permission:users.manage'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users/{user}/onboarding-answers', [\App\Http\Controllers\Admin\OnboardingAnswersController::class, 'edit'])->name('users.onboarding-answers.edit');
    Route::put('/users/{user}/onboarding-answers', [\App\Http\Controllers\Admin\OnboardingAnswersController::class, 'update'])->name('users.onboarding-answers.update');
    Route::get('/device-reviews', [\App\Http\Controllers\Admin\DeviceAccountReviewController::class, 'index'])->name('device-reviews.index');
    Route::post('/device-reviews/{review}/resolve', [\App\Http\Controllers\Admin\DeviceAccountReviewController::class, 'resolve'])->name('device-reviews.resolve');
});
