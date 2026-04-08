<?php

    // User Route
        use Illuminate\Support\Facades\Route;
        use App\Http\Controllers\Front\UserController;
        use App\Http\Controllers\Front\BidController;
        use App\Http\Controllers\Front\HomeController;
        use App\Http\Controllers\Front\ProductController as FrontProductController;
        use App\Http\Controllers\Front\PaymentController;
        use App\Http\Controllers\Front\UserAuctionController;
        use App\Http\Controllers\Front\CategoryController;
        use App\Http\Controllers\Front\WinnerController;
        use App\Http\Controllers\Front\CartController;
        use App\Http\Controllers\Front\CheckoutController;
         use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\ForgotPasswordController;
use App\Http\Controllers\Front\ResetPasswordController;

    // Admin Route

        use App\Http\Controllers\Admin\AdminRegister;
        use App\Http\Controllers\Admin\DashboardController;
        use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
        use App\Http\Controllers\Admin\ProductController as AdminProductController;
        use App\Http\Controllers\Admin\AuctionController;
        use App\Http\Controllers\Admin\BidController as AdminBidController;
        use App\Http\Controllers\Admin\AdminUserController;
        use App\Http\Controllers\Admin\OrderController as AdminOrderController;


Route::get('/login', function () {    return redirect()->route('user.login');})->name('login');
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
    // Frontend Home & Auctions

            Route::get('/', [HomeController::class, 'index'])->name('home');

        

    // Frontend User Auth

            Route::prefix('user')->name('user.')->group(function () {

            Route::middleware('guest:web')->group(function () {

            // Registration
            Route::get('/register', [UserController::class,'showRegister'])->name('register');
            Route::post('/register', [UserController::class, 'register'])->name('register.submit');

            // Login
            Route::get('/login', [UserController::class,'showLogin'])->name('login');
            Route::post('/login', [UserController::class, 'login'])->name('login.submit');

            
        });



    // Protected User Dashboard

            Route::middleware('auth:web')->group(function () {
      
          Route::post('/logout', [UserController::class, 'logout'])->name('logout');


    // Single product detail
            Route::get('/product/{id}', [FrontProductController::class, 'show'])->name('product.show');

            Route::get('/category/{id}',[FrontProductController::class, 'categoryProducts'])->name('category.products');


    // User auction detail page
    
            Route::get('/auctions', [UserAuctionController::class, 'index'])->name('auctions.index');

            Route::get('/auction/{id}', [UserAuctionController::class, 'show'])->name('auction.show');

            Route::post('/bids', [BidController::class, 'store'])->name('bids.store')     ->middleware('auth:web');

            Route::get('/payment/{auction}', [PaymentController::class,'create'])->name('payment.create');

            Route::post('/payment/store',  [PaymentController::class,'store'])  ->name('payments.store');
            Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');




    //User Bids page....

            Route::get('/my-bids', [BidController::class, 'myBids'])->name('my-bids');

            Route::get('/winners', [WinnerController::class, 'index'])  ->name('winners.index');

            Route::post('/cart/add',  [CartController::class,'add'])->name('cart.add');

            Route::get('/cart',  [CartController::class,'index'])->name('cart.index');
            Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
            Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

            Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

            Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');

    
            //Route::get('/payment/{id}', [OrderController::class,'payment'])->name('user.payment');

Route::get('/cashfree/callback', [OrderController::class, 'cashfreeCallback'])->name('cashfree.callback');
  
Route::get('/verify-payment/{order_id}', [PaymentController::class, 'verify']);
    });

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {



    // Admin Registration
    Route::get('/register', [AdminRegister::class,'showRegister'])->name('register');
    Route::post('/register', [AdminRegister::class, 'register'])->name('register.submit');

    // Admin Login
    Route::get('/login', [AdminRegister::class,'showLogin'])->name('login');
    Route::post('/login', [AdminRegister::class, 'login'])->name('login.submit');

    

    // Protected Admin Routes
    Route::middleware('auth:admin')->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Admin Logout
        Route::post('/logout', [AdminRegister::class, 'logout'])->name('logout');

        //Categoties

        Route::get('categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [AdminCategoryController::class, 'store'])->name('categories.store');
       

       // Edit category
            Route::get('categories/{id}', [AdminCategoryController::class, 'edit'])->name('categories.edit');

        // Update category
            Route::put('categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');

        // Delete category
            Route::delete('categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');



        // Users Management
      //  Route::get('/users', [UserController::class, 'index'])->name('users.index');
      //  Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
      //  Route::post('/users', [UserController::class, 'store'])->name('users.store');
      //  Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
      //  Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
      //  Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Auction Management
        Route::get('/auctions/create', [AuctionController::class, 'create'])->name('auctions.create');
        Route::get('/auctions/index', [AuctionController::class, 'index'])->name('auctions.index');
        Route::post('/auctions/store', [AuctionController::class, 'store'])->name('auctions.store');

        Route::get('/auctions/active', [AuctionController::class, 'active'])->name('auctions.active');
        Route::get('/auctions/completed', [AuctionController::class, 'completed'])->name('auctions.completed');

        Route::get('/auctions/edit/{id}', [AuctionController::class, 'edit'])->name('auctions.edit');
            Route::put('auctions/update/{id}', [AuctionController::class, 'update'])->name('auctions.update');

        Route::delete('/auctions/destroy/{id}', [AuctionController::class, 'destroy'])->name('auctions.destroy');

        // Bids Management
       
Route::get('/bids', [AdminBidController::class, 'index'])->name('bids.index');


Route::get('/bids/winning', [AdminBidController::class, 'winning'])->name('bids.winning');
Route::get('/bids/highest', [AdminBidController::class, 'highest'])->name('bids.highest');
Route::get('/bids/{bid}', [AdminBidController::class, 'show'])->name('bids.show');

Route::delete('/bids/{bid}', [AdminBidController::class, 'destroy'])->name('bids.destroy');


        // Product Management
        Route::get('/products', [AdminProductController::class, 'index'])->name('product.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('product.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('product.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('product.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('product.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('product.destroy');


          // Admin Users Management
Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');

Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');

Route::get('/users/active', [AdminUserController::class, 'activeUsers'])->name('users.active');
Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
  Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');

    });

});

