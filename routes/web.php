<?php

use App\Http\Controllers\ConferencePageController;
use App\Http\Controllers\OnePayController;
use App\Support\ConferenceMenu;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $locale = config('conference.default_locale', 'en');

    return redirect("/{$locale}");
});

Route::prefix('{locale}')
    ->whereIn('locale', ['en', 'vi'])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', [ConferencePageController::class, 'home'])->name('conference.home');

        Route::get('/{page}', [ConferencePageController::class, 'show'])
            ->whereIn('page', ConferenceMenu::pageKeys())
            ->name('conference.page');
    });

Route::prefix('payment/onepay')->name('payment.onepay.')->group(function () {
    Route::get('/mock/{txnRef}', [OnePayController::class, 'mock'])->name('mock');
    Route::post('/mock/pay', [OnePayController::class, 'mockPay'])->name('mock.pay');
    Route::match(['get', 'post'], '/return', [OnePayController::class, 'return'])->name('return');
    Route::match(['get', 'post'], '/callback', [OnePayController::class, 'callback'])->name('callback');
});
