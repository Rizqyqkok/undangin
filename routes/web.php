<?php

use App\Http\Controllers\InvitationExportController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInvitationController;
use App\Livewire;
use App\Support\ReservedSlugs;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Middleware stripped from cacheable public endpoints (no session cookie => CDN can cache).
$sessionless = [StartSession::class, ShareErrorsFromSession::class, ValidateCsrfToken::class, EncryptCookies::class, AddQueuedCookiesToResponse::class];

Route::view('/', 'home')->name('home');

// ---------------------------------------------------------------- Template catalog (public)
Route::get('/templates', Livewire\TemplateCatalog::class)->name('templates.index');
Route::get('/templates/{template}/preview', [PreviewController::class, 'template'])->name('templates.preview')->withoutMiddleware($sessionless);
Route::get('/templates/{template}/thumbnail', [PreviewController::class, 'thumbnail'])->name('templates.thumbnail')->withoutMiddleware($sessionless);

// Fresh CSRF token for forms on cached public pages
Route::get('/csrf-token', fn () => response()->json(['token' => csrf_token()])->header('Cache-Control', 'no-store, private'))
    ->name('csrf.token');

// ---------------------------------------------------------------- Client area
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', Livewire\Dashboard::class)->name('dashboard');

    Route::get('/invitations/{invitation}/edit', Livewire\InvitationEditor::class)->name('invitations.edit');
    Route::get('/invitations/{invitation}/guests', Livewire\GuestManager::class)->name('invitations.guests');
    Route::get('/invitations/{invitation}/checkout', Livewire\Checkout::class)->name('invitations.checkout');
    Route::get('/invitations/{invitation}/publish', Livewire\PublishPanel::class)->name('invitations.publish');
    Route::get('/invitations/{invitation}/stats', Livewire\InvitationStats::class)->name('invitations.stats');
    Route::get('/invitations/{invitation}/rsvps.csv', [InvitationExportController::class, 'rsvps'])->name('invitations.rsvps.export');
    Route::get('/invitations/{invitation}/qr.svg', [InvitationExportController::class, 'qr'])->name('invitations.qr');
    Route::get('/guest-import-template.csv', [InvitationExportController::class, 'guestTemplate'])->name('guests.template');

    Route::get('/orders/{order}', Livewire\OrderStatus::class)->name('orders.show');
    Route::get('/payment/simulator/{order}', [PaymentController::class, 'simulator'])->name('payment.simulator');

    // Live preview: signed + owner-only (policy) — renders the same Blade template as the public page.
    Route::get('/preview/{invitation}', [PreviewController::class, 'invitation'])->middleware('signed')->name('invitations.preview');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------------------------------------------------------------- Payment gateway webhook (CSRF-exempt, signature verified)
Route::post('/webhooks/midtrans', [PaymentController::class, 'webhook'])
    ->middleware('throttle:120,1')
    ->withoutMiddleware($sessionless)
    ->name('webhooks.midtrans');

require __DIR__.'/auth.php';

// ---------------------------------------------------------------- Public invitation (must be last)
Route::pattern('slug', ReservedSlugs::ROUTE_PATTERN);

Route::post('/{slug}/rsvp', [PublicInvitationController::class, 'rsvp'])->middleware('throttle:rsvp')->name('invitation.rsvp');
Route::post('/{slug}/wishes', [PublicInvitationController::class, 'storeWish'])->middleware('throttle:wishes')->name('invitation.wishes.store');
Route::get('/{slug}/respond', [PublicInvitationController::class, 'respond'])->name('invitation.respond');

Route::withoutMiddleware($sessionless)->group(function () {
    Route::get('/{slug}/wishes', [PublicInvitationController::class, 'wishes'])->middleware('throttle:60,1')->name('invitation.wishes.index');
    Route::post('/{slug}/view', [PublicInvitationController::class, 'view'])->middleware('throttle:30,1')->name('invitation.view');
    Route::get('/{slug}/calendar/{index}.ics', [PublicInvitationController::class, 'ics'])->whereNumber('index')->name('invitation.ics');
    Route::get('/{slug}', [PublicInvitationController::class, 'show'])->name('invitation.show');
});
