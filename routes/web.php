<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\WishController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\DomainVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public invitation routes (path-based, no auth)
Route::get('invitation/{invitation:slug}', [InvitationController::class, 'show'])->name('invitations.show');
Route::post('invitation/{invitation:slug}/rsvp', [RsvpController::class, 'publicStore'])->name('invitations.rsvp')->middleware('throttle:public-forms');
Route::post('invitation/{invitation:slug}/wishes', [WishController::class, 'publicStore'])->name('invitations.wishes')->middleware('throttle:public-forms');
Route::get('invitation/{invitation:slug}/wishes/list', [WishController::class, 'publicList'])->name('invitations.wishes.list');

// Public check-in (QR code)
Route::get('invitation/{invitation:slug}/check-in', [CheckinController::class, 'publicForm'])->name('checkins.public');
Route::post('invitation/{invitation:slug}/check-in', [CheckinController::class, 'store'])->name('checkins.public.store')->middleware('throttle:public-forms');

// Sitemap & SEO
Route::get('sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Midtrans webhook (no auth)
Route::post('midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');

// Public marketplace (no auth required)
Route::get('templates', [TemplateController::class, 'index'])->name('templates.index');
Route::get('templates/{template}/preview', [TemplateController::class, 'preview'])->name('templates.preview');
Route::get('templates/{template}/demo', [TemplateController::class, 'demo'])->name('templates.demo');

// Protected admin routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Designer routes
    Route::middleware('designer')->prefix('designer')->name('designer.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Designer\DesignerController::class, 'dashboard'])->name('dashboard');
        Route::get('/earnings', [\App\Http\Controllers\Designer\DesignerController::class, 'earnings'])->name('earnings');
        Route::post('/earnings/request-payout', [\App\Http\Controllers\Designer\DesignerController::class, 'requestPayout'])->name('request-payout');
        
        // Template management for designers
        Route::resource('templates', \App\Http\Controllers\Designer\TemplateController::class)->except(['show']);
        Route::get('templates/{template}/builder', [\App\Http\Controllers\Designer\TemplateController::class, 'builder'])->name('templates.builder');
        Route::post('templates/{template}/sections', [\App\Http\Controllers\Designer\TemplateController::class, 'saveSections'])->name('templates.save-sections');
        Route::post('templates/{template}/theme', [\App\Http\Controllers\Designer\TemplateController::class, 'saveTheme'])->name('templates.save-theme');
        Route::post('templates/{template}/render-section', [\App\Http\Controllers\Designer\TemplateController::class, 'renderSection'])->name('templates.render-section');
    });

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users');
        Route::put('/users/{user}/toggle-admin', [\App\Http\Controllers\AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
        Route::put('/users/{user}/toggle-designer', [\App\Http\Controllers\AdminController::class, 'toggleDesigner'])->name('users.toggle-designer');
        Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/invitations', [\App\Http\Controllers\AdminController::class, 'invitations'])->name('invitations');
        Route::get('/invitations/{invitation}', [\App\Http\Controllers\AdminController::class, 'invitationShow'])->name('invitations.show');
        Route::get('/templates', [\App\Http\Controllers\AdminController::class, 'templates'])->name('templates');
        Route::put('/templates/{template}/approve', [\App\Http\Controllers\AdminController::class, 'approveTemplate'])->name('templates.approve');
        Route::put('/templates/{template}/reject', [\App\Http\Controllers\AdminController::class, 'rejectTemplate'])->name('templates.reject');
    });

    // Subscription
    Route::get('subscription/plans', [SubscriptionController::class, 'plans'])->name('subscription.plans');
    Route::post('subscription/update', [SubscriptionController::class, 'update'])->name('subscription.update');
    Route::post('subscription/checkout/{plan}', [MidtransController::class, 'checkout'])->name('subscription.checkout');

    // Become a designer (self-registration)
    Route::post('become-designer', function () {
        $user = Auth::user();
        if ($user->isDesigner() || $user->isAdmin()) {
            return back()->with('error', 'Kamu sudah menjadi designer/admin.');
        }
        $user->update(['role' => \App\Models\User::ROLE_DESIGNER]);
        return redirect()->route('designer.dashboard')->with('success', 'Selamat! Kamu sekarang menjadi designer.');
    })->name('become-designer');

    // Payments / Invoice History
    Route::get('payments', function () {
        $payments = \App\Models\Payment::where('user_id', Auth::id())->with('subscription')->latest()->get();
        return view('payments.index', compact('payments'));
    })->name('payments.index');

    // Invitations
    Route::resource('invitations', InvitationController::class)->except(['show']);
    Route::get('invitations/{invitation}/preview', [InvitationController::class, 'preview'])->name('invitations.preview');
    Route::put('invitations/{invitation}/publish', [InvitationController::class, 'publish'])->name('invitations.publish');
    Route::post('invitations/{invitation}/switch-template', [InvitationController::class, 'switchTemplate'])->name('invitations.switch-template');

    // Guests (nested under invitation)
    Route::get('invitations/{invitation}/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::get('invitations/{invitation}/guests/create', [GuestController::class, 'create'])->name('guests.create');
    Route::post('invitations/{invitation}/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::get('invitations/{invitation}/guests/import', [GuestController::class, 'import'])->name('guests.import');
    Route::post('invitations/{invitation}/guests/import', [GuestController::class, 'importStore'])->name('guests.import.store');
    Route::get('invitations/{invitation}/guests/{guest}/edit', [GuestController::class, 'edit'])->name('guests.edit');
    Route::put('invitations/{invitation}/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('invitations/{invitation}/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
    Route::post('invitations/{invitation}/guests/{guest}/send-invitation', [GuestController::class, 'sendInvitation'])->name('guests.send-invitation');

    // Checkins (nested under invitation)
    Route::get('invitations/{invitation}/checkins', [CheckinController::class, 'index'])->name('checkins.index');

    // Gallery (nested under invitation)
    Route::get('invitations/{invitation}/galleries', [GalleryController::class, 'index'])->name('galleries.index');
    Route::post('invitations/{invitation}/galleries', [GalleryController::class, 'store'])->name('galleries.store');
    Route::delete('invitations/{invitation}/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

    // RSVPs (nested under invitation)
    Route::get('invitations/{invitation}/rsvps', [RsvpController::class, 'index'])->name('rsvps.index');
    Route::put('invitations/{invitation}/rsvps/{rsvp}', [RsvpController::class, 'updateStatus'])->name('rsvps.update');

    // Wishes (nested under invitation)
    Route::get('invitations/{invitation}/wishes', [WishController::class, 'index'])->name('wishes.index');
    Route::post('invitations/{invitation}/wishes', [WishController::class, 'store'])->name('wishes.store');
    Route::put('invitations/{invitation}/wishes/{wish}/approve', [WishController::class, 'approve'])->name('wishes.approve');
    Route::delete('invitations/{invitation}/wishes/{wish}', [WishController::class, 'destroy'])->name('wishes.destroy');

    // Media uploads (nested under invitation)
    Route::post('invitations/{invitation}/media/{collection}', [InvitationController::class, 'uploadMedia'])->name('invitations.media.upload');
    Route::delete('invitations/{invitation}/media/{collection}', [InvitationController::class, 'deleteMedia'])->name('invitations.media.delete');

    // Analytics (nested under invitation)
    Route::get('invitations/{invitation}/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // Custom domain verification
    Route::post('invitations/{invitation}/domain/verify', [DomainVerificationController::class, 'initiate'])->name('invitations.domain.verify');
    Route::post('invitations/{invitation}/domain/check', [DomainVerificationController::class, 'check'])->name('invitations.domain.check');
    Route::delete('invitations/{invitation}/domain', [DomainVerificationController::class, 'remove'])->name('invitations.domain.remove');

    // Midtrans finish/unfinish/error
    Route::get('midtrans/finish', [MidtransController::class, 'finish'])->name('midtrans.finish');
    Route::get('midtrans/unfinish', [MidtransController::class, 'unfinish'])->name('midtrans.unfinish');
    Route::get('midtrans/error', [MidtransController::class, 'error'])->name('midtrans.error');
});

require __DIR__.'/auth.php';
