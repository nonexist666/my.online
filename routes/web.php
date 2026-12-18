<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\CatalogController as AdminCatalogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InvitationController as AdminInvitationController;
use App\Http\Controllers\Admin\QuotaController as AdminQuotaController;
use App\Http\Controllers\Admin\QuotaRequestController as AdminQuotaRequestController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\InvitationController as CustomerInvitationController;
use App\Http\Controllers\Customer\QuotaController as CustomerQuotaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\GuestManageController;
use App\Http\Controllers\InvitationContentController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\InteractionController as PublicInteractionController;
use App\Http\Controllers\Public\InvitationController as PublicInvitationController;
use App\Http\Controllers\RecapController;
use App\Http\Controllers\WishModerationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle:10,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:5,1')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('customer.dashboard');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [PasswordController::class, 'update'])->name('profile.password');

    Route::get('quota', [CustomerQuotaController::class, 'index'])->name('customer.quota.index');
    Route::post('quota/requests', [CustomerQuotaController::class, 'store'])->name('customer.quota-requests.store');

    Route::get('invitations', [CustomerInvitationController::class, 'index'])->name('customer.invitations.index');
    Route::get('invitations/create', [CustomerInvitationController::class, 'create'])->name('customer.invitations.create');
    Route::post('invitations', [CustomerInvitationController::class, 'store'])->name('customer.invitations.store');
    Route::get('invitations/{invitation}', [CustomerInvitationController::class, 'show'])->name('customer.invitations.show');
    Route::post('invitations/{invitation}/publish', [CustomerInvitationController::class, 'publish'])->name('customer.invitations.publish');

    Route::get('invitations/{invitation}/edit', [InvitationContentController::class, 'edit'])->name('invitations.edit');
    Route::put('invitations/{invitation}', [InvitationContentController::class, 'update'])->name('invitations.update');
    Route::put('invitations/{invitation}/events', [InvitationContentController::class, 'updateEvents'])->name('invitations.events.update');
    Route::put('invitations/{invitation}/stories', [InvitationContentController::class, 'updateStories'])->name('invitations.stories.update');
    Route::put('invitations/{invitation}/wallets', [InvitationContentController::class, 'updateWallets'])->name('invitations.wallets.update');
    Route::post('invitations/{invitation}/gallery', [InvitationContentController::class, 'storeGallery'])->name('invitations.gallery.store');
    Route::delete('invitations/{invitation}/gallery/{gallery}', [InvitationContentController::class, 'destroyGallery'])->name('invitations.gallery.destroy');

    Route::get('invitations/{invitation}/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::post('invitations/{invitation}/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::get('invitations/{invitation}/guests/sample-csv', [GuestController::class, 'sampleCsv'])->name('guests.sample-csv');
    Route::post('invitations/{invitation}/guests/import', [GuestController::class, 'import'])->name('guests.import');
    Route::get('invitations/{invitation}/guests/{guest}/whatsapp', [GuestController::class, 'whatsapp'])->name('guests.whatsapp');
    Route::put('invitations/{invitation}/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('invitations/{invitation}/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');

    Route::get('invitations/{invitation}/recap', [RecapController::class, 'index'])->name('invitations.recap');
    Route::get('invitations/{invitation}/recap/export/xlsx', [RecapController::class, 'exportXlsx'])->name('invitations.recap.xlsx');
    Route::get('invitations/{invitation}/recap/export/pdf', [RecapController::class, 'exportPdf'])->name('invitations.recap.pdf');

    Route::get('invitations/{invitation}/wishes', [WishModerationController::class, 'index'])->name('invitations.wishes.index');
    Route::patch('invitations/{invitation}/wishes/{wish}/approve', [WishModerationController::class, 'approve'])->name('invitations.wishes.approve');
    Route::patch('invitations/{invitation}/wishes/{wish}/hide', [WishModerationController::class, 'hide'])->name('invitations.wishes.hide');
});

Route::middleware('throttle:30,1')->group(function () {
    Route::get('manage/{token}', [GuestManageController::class, 'show'])->name('guests.manage');
    Route::post('manage/{token}/guests', [GuestManageController::class, 'store'])->name('guests.manage.store');
    Route::get('manage/{token}/guests/{guest}/whatsapp', [GuestManageController::class, 'whatsapp'])->name('guests.manage.whatsapp');
    Route::put('manage/{token}/guests/{guest}', [GuestManageController::class, 'update'])->name('guests.manage.update');
    Route::delete('manage/{token}/guests/{guest}', [GuestManageController::class, 'destroy'])->name('guests.manage.destroy');
});

Route::get('u/{slug}', [PublicInvitationController::class, 'show'])
    ->middleware('throttle:60,1')
    ->name('invitations.public');
Route::post('u/{slug}/rsvp', [PublicInteractionController::class, 'storeRsvp'])
    ->middleware('throttle:15,1')
    ->name('invitations.rsvp.store');
Route::post('u/{slug}/wishes', [PublicInteractionController::class, 'storeWish'])
    ->middleware('throttle:15,1')
    ->name('invitations.wishes.store');
Route::get('preview/{invitation}', [PublicInvitationController::class, 'preview'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('invitations.preview');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

    Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::get('quotas', [AdminQuotaController::class, 'index'])->name('quotas.index');
    Route::get('quotas/{user}', [AdminQuotaController::class, 'show'])->name('quotas.show');
    Route::post('quotas/{user}/topup', [AdminQuotaController::class, 'topUp'])->name('quotas.topup');
    Route::post('quotas/{user}/adjust', [AdminQuotaController::class, 'adjust'])->name('quotas.adjust');

    Route::get('quota-requests', [AdminQuotaRequestController::class, 'index'])->name('quota-requests.index');
    Route::post('quota-requests/{quotaRequest}/approve', [AdminQuotaRequestController::class, 'approve'])->name('quota-requests.approve');
    Route::post('quota-requests/{quotaRequest}/reject', [AdminQuotaRequestController::class, 'reject'])->name('quota-requests.reject');

    Route::resource('catalogs', AdminCatalogController::class)->except(['show']);
    Route::resource('templates', AdminTemplateController::class)->except(['show']);

    Route::get('invitations', [AdminInvitationController::class, 'index'])->name('invitations.index');
    Route::get('invitations/create', [AdminInvitationController::class, 'create'])->name('invitations.create');
    Route::post('invitations', [AdminInvitationController::class, 'store'])->name('invitations.store');
    Route::get('invitations/{invitation}', [AdminInvitationController::class, 'show'])->name('invitations.show');
    Route::post('invitations/{invitation}/extend', [AdminInvitationController::class, 'extend'])->name('invitations.extend');
    Route::delete('invitations/{invitation}', [AdminInvitationController::class, 'destroy'])->name('invitations.destroy');
});
