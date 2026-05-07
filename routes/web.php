<?php

use App\Http\Controllers\Stripe\StripeCheckoutController;
use App\Http\Controllers\Stripe\StripeCustomerController;
use App\Http\Controllers\Stripe\StripeEventController;
use App\Http\Controllers\Stripe\StripeInvoiceController;
use App\Http\Controllers\Stripe\StripePaymentLinkController;
use App\Http\Controllers\Stripe\StripePriceController;
use App\Http\Controllers\Stripe\StripeProductController;
use App\Http\Controllers\Stripe\Webhook\WebhookEndpointController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'routes' => collect(Route::getRoutes())->map(function ($route) {
            return [
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'methods' => $route->methods(),
            ];
        })->filter(fn($route) => str_starts_with($route['uri'], 'stripe'))
            ->values(),
        'canRegister' => Features::enabled(Features::registration()),
    ]);

});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});
Route::prefix('stripe')
    ->group(function () {
        Route::prefix('/customers')
            ->controller(StripeCustomerController::class)
            ->group(function () {
                Route::get('/', 'listCustomers')->name('list-customers');
                Route::get('/create', 'createCustomer')->name('create-customer');
                Route::get('{id}', 'retrieveCustomer')->name('retrieve-customer');
                Route::get('/update', 'updateCustomer')->name('update-customer');
                Route::get('/search', 'search')->name('search');
            });
        Route::prefix('products')
            ->controller(StripeProductController::class)
            ->group(function () {
                Route::get('/', 'list')->name('list-products');
                Route::get('/create', 'create')->name('create-product');
                Route::get('/update/{id}', 'update')->name('update-product');
                Route::get('/{id}', 'retrieve')->name('show-product');
                Route::get('/search', 'search')->name('search-products');
                Route::get('/delete/{id}', 'delete')->name('delete-product');
            });
        Route::prefix('prices')
            ->controller(StripePriceController::class)
            ->group(function () {
                Route::get('/', 'list')->name('list-prices');
                Route::get('/create', 'create')->name('create-price');
                Route::get('/update/{id}', 'update')->name('update-price');
                Route::get('/{id}', 'retrieve')->name('show-price');
                Route::get('/search', 'search')->name('search-prices');
            });
        Route::prefix('events')
            ->controller(StripeEventController::class)
            ->group(function () {
                Route::get('/', 'list')->name('list-events');
                Route::get('/{id}', 'retrieve')->name('show-event');
            });
        Route::prefix('payment-links')
            ->controller(StripePaymentLinkController::class)
            ->group(function () {
                Route::get('/', 'list')->name('list-payment-links');
                Route::get('/create', 'create')->name('create-payment-link');
                Route::get('/update', 'update')->name('update-payment-link');
                Route::get('/retrieve/{id}', 'retrieve')->name('show-payment-link');
                Route::get('retrieve-line-items/{id}', 'retrieveLineItems')->name('show-payment-link-line-items');
            });
        Route::prefix('payment-intents')
            ->controller(StripeCheckoutController::class)
            ->group(function () {
                Route::get('/', 'list')->name('list-checkouts');
                Route::get('/create', 'create')->name('create-checkout');
                Route::get('/update', 'update')->name('update-checkout');
                Route::get('/retrieve/{id}', 'retrieve')->name('show-checkout');
                Route::get('retrieve-line-items/{id}', 'retrieveLineItems')->name('show-checkout-line-items');
                Route::get('expire/{id}', 'expire')->name('expire-checkout');
            });
        Route::prefix('invoices')
            ->controller(StripeInvoiceController::class)
            ->group(function () {
                Route::get('/', 'list')->name('list-invoices');
                Route::get('/create', 'create')->name('create-invoice');
                Route::get('/update/{id}', 'update')->name('update-invoice');
                Route::get('/{id}', 'retrieve')->name('show-invoice');
                Route::get('/search', 'search')->name('search-invoices');
                Route::get('/delete/{id}', 'delete')->name('delete-invoice');
                Route::get('/attach-payment/{id}', 'attachPayment')->name('attach-payment');
                Route::get('/finalize/{id}', 'finalize')->name('finalize-invoice');
                Route::get('/mark-uncollectible/{id}', 'markUncollectible')->name('mark-uncollectible');
                Route::get('/pay/{id}', 'pay')->name('pay-invoice');
                Route::get('/send-manual/{id}', 'sendForManualPayment')->name('send-manual');
                Route::get('/void/{id}', 'voidInvoice')->name('void-invoice');
                Route::get('/send-preview/{id}', 'createInvoicePreview')->name('send-preview');
            });
    });
Route::post('stripe/webhook', WebhookEndpointController::class)->name('webhook');

require __DIR__ . '/settings.php';
