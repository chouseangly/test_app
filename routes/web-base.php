<?php

use App\Events\WebRoutesLoadedEvent;
use App\Http\Controllers\Dashboard\CrudController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\UpdateController;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CheckApplicationHealthMiddleware;
use App\Http\Middleware\CheckMigrationStatus;
use App\Http\Middleware\ClearRequestCacheMiddleware;
use App\Http\Middleware\HandleCommonRoutesMiddleware;
use App\Http\Middleware\InstalledStateMiddleware;
use App\Http\Middleware\NotInstalledStateMiddleware;
use App\Livewire\Auth\ForgotPage;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Auth\ResetPasswordPage;
use App\Livewire\CancelPage;
use App\Livewire\CartPage;
use App\Livewire\CategoriesPage;
use App\Livewire\CheckoutComfirmation;
use App\Livewire\CheckoutConfirmation;
use App\Livewire\CheckoutDelivery;
use App\Livewire\CheckoutPage;
use App\Livewire\CheckoutPayment;
use App\Livewire\CheckoutReview;
use App\Livewire\HomePage;
use App\Livewire\MyOrderHistory;
use App\Livewire\MyOrdersPage;
use App\Livewire\OrderDetailPage;
use App\Livewire\OrderOverView;
use App\Livewire\ProductDetailPage;
use App\Livewire\ProductPage;
use App\Livewire\SuccessPage;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Route;

Route::middleware( [ 'web' ] )->group( function () {
    Route::get('/', HomePage::class)->name('home');
    Route::get('/products', ProductPage::class)->name('products');
    Route::get('/products/{product}', ProductDetailPage::class)->name('products.show');
    Route::get('/categories', CategoriesPage::class)->name('categories');
    Route::get('/cart', CartPage::class)->name('cart');
    Route::get('/checkout', CheckoutPage::class)->name('checkout');
    Route::get('/checkout-delivery',CheckoutDelivery::class)->name('checkout-delivery');
    Route::get('/checkout-payment',CheckoutPayment::class)->name('checkout-payment');
    Route::get('/checkout-review',CheckoutReview::class)->name('checkout-review');
    Route::get('/checkout-confirmation',CheckoutConfirmation::class)->name('checkout-confirmation');
    Route::get('/my-order-history',MyOrderHistory::class)->name('my-order-history');
    Route::get('/order-over-view',OrderOverView::class)->name("order-over-view");
    Route::get('/my-orders', MyOrdersPage::class)->name('my-orders');
    Route::get('/my-orders/{order}', OrderDetailPage::class)->name('my-orders.show');
    Route::get('/cancel', CancelPage::class)->name('cancel');
    Route::get('/success', SuccessPage::class)->name('success');

    Route::get('/login', LoginPage::class)->name('login');
    Route::get('/register', RegisterPage::class)->name('register');
    Route::get('/forgot', ForgotPage::class)->name('forgot');
    Route::get('/reset', ResetPasswordPage::class)->name('reset');
} );

require dirname( __FILE__ ) . '/intermediate.php';

Route::middleware( [
    InstalledStateMiddleware::class,
    CheckMigrationStatus::class,
    SubstituteBindings::class,
] )->group( function () {
    /**
     * We would like to isolate certain routes as it's registered
     * for authentication and are likely to be applicable to sub stores
     */
    require dirname( __FILE__ ) . '/authenticate.php';

    Route::get( '/database-update', [ UpdateController::class, 'updateDatabase' ] )
        ->withoutMiddleware( [ CheckMigrationStatus::class ] )
        ->name( 'ns.database-update' );

    Route::middleware( [
        Authenticate::class,
        CheckApplicationHealthMiddleware::class,
        ClearRequestCacheMiddleware::class,
    ] )->group( function () {
        Route::prefix( 'dashboard' )->group( function () {
            event( new WebRoutesLoadedEvent( 'dashboard' ) );

            Route::middleware( [
                HandleCommonRoutesMiddleware::class,
            ] )->group( function () {
                require dirname( __FILE__ ) . '/nexopos.php';
            } );

            include dirname( __FILE__ ) . '/web/modules.php';
            include dirname( __FILE__ ) . '/web/users.php';

            Route::get( '/crud/download/{hash}', [ CrudController::class, 'downloadSavedFile' ] )->name( 'ns.dashboard.crud-download' );
        } );
    } );
} );

Route::middleware( [
    NotInstalledStateMiddleware::class,
    ClearRequestCacheMiddleware::class,
] )->group( function () {
    Route::prefix( '/do-setup/' )->group( function () {
        Route::get( '', [ SetupController::class, 'welcome' ] )->name( 'ns.do-setup' );
    } );
} );
