<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CurrierController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\BrandsController;
use App\Http\Controllers\AttributeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\TrackingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// routes/web.php


Route::get('/', [PageController::class, 'home']);
Route::get('/products', [PageController::class, 'allProducts'])->name('products.all');
Route::get('/product-details', [PageController::class, 'productDetails']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/cart', [PageController::class, 'cart'])->name('cart.index');
Route::get('/wishlist', [PageController::class, 'wishlist']);
Route::get('/checkoutNow', [PageController::class, 'checkoutBuyNow'])->name('checkout.buy');
Route::post('/buy/now/checkout/submit', [CheckoutController::class, 'submitBuyNow'])->name('checkout.buyNow');
Route::get('/greet', [CheckoutController::class, 'greet'])->name('greet');;

Route::post('/subscribe/notification', [PushController::class, 'subscribe']);
Route::post('/notify-all', [PushController::class, 'notifyAll'])->name('push.notifyAll');   
Route::get('/push-notifications', [PushController::class, 'index'])->name('push.notifications');
     
     

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

Route::post('/tracking/session', [TrackingController::class, 'generateSession']);
Route::post('/tracking/page-view', [TrackingController::class, 'logPageView']);
Route::post('/tracking/event', [TrackingController::class, 'trackEvent']);

Route::get('/track-order', [OrderController::class, 'showTrackForm'])->name('track.form');
Route::post('/track-order', [OrderController::class, 'trackOrder'])->name('track.order');

// Mobile Category page
 Route::get('/categories/{id}/subcategories', [CategoryController::class, 'getSubcategories']);

Route::get('/product-attributes/{id}', [PageController::class, 'showAttr']);

Route::get('/product/{id}', [PageController::class, 'details'])->name('product.show');

Route::post('/subscribe', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::post('/wishlist', [PageController::class, 'storeWish'])->name('wishlist.store');
Route::get('/wishlist', [PageController::class, 'wishList'])->name('wishlist.index');

Route::get('/search-products', [ProductController::class, 'search']);

Route::post('/request-stock', [ProductController::class, 'requestStock'])->name('request.stock');

Route::post('/product-request', [ProductController::class, 'storeRequest'])->name('product.request');

Route::get('/product', [ProductController::class, 'searchProduct'])->name('product.search');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'storeMessage'])->name('contact.submit');

Route::get('/login', [UserController::class, 'showLoginForm'])->middleware('redirectIfLoggedIn');
Route::post('/login', [UserController::class, 'login']);
Route::get('/register', [UserController::class, 'showRegisterForm'])
    ->middleware('redirectIfLoggedIn')
    ->name('register');
Route::post('/register', [UserController::class, 'register']);
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/verify-otp', [UserController::class, 'showOtpForm'])->middleware('redirectIfLoggedIn');
Route::post('/verify-otp', [UserController::class, 'verifyOtp']);
Route::get('/set-password', [UserController::class, 'showSetPasswordForm'])->middleware('redirectIfLoggedIn');
Route::post('/set-password', [UserController::class, 'setPassword']);
Route::get('/forgot-password', [PasswordController::class, 'showForgotPasswordForm'])->name('forgot-password');
Route::post('/forgot-password', [PasswordController::class, 'sendOtp'])->name('send-otp');
Route::get('/forgot-password/verify-otp', [PasswordController::class, 'showOtpForm'])->name('verify-otp');
Route::post('/forgot-password/verify-otp', [PasswordController::class, 'verifyOtp'])->name('verify-otp.submit');
Route::get('/forgot-password//set-new-password', [PasswordController::class, 'showSetNewPasswordForm'])->name('set-new-password');
Route::post('/forgot-password//set-new-password', [PasswordController::class, 'setNewPassword'])->name('set-new-password.submit');


Route::middleware(['checkLogin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
     Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout.index');
     Route::post('/apply-voucher', [PageController::class, 'applyVoucher'])->name('voucher.apply');
     Route::post('/checkout/submit', [CheckoutController::class, 'submit'])->name('checkout.submit');
     

     
Route::get('/orders', [CheckoutController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}', [CheckoutController::class, 'show'])->name('orders.show'); 
 Route::get('/orders/invoice/{id}', [CheckoutController::class, 'invoice'])->name('dashboard.orders.invoice');
Route::post('/orders/update-status', [CheckoutController::class, 'updateStatus'])->name('orders.update.status');
Route::post('/product/{id}/review', [PageController::class, 'submitReview'])->name('product.review');

    Route::prefix('profile')->group(function () {
    
Route::get('/', [ProfileController::class, 'index'])->name('profile');
Route::post('/', [ProfileController::class, 'update'])->name('profile.update');
Route::post('/delete-image', [ProfileController::class, 'deleteImage'])->name('profile.delete-image');
  Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change-password');
    Route::post('/change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    

});
});


Route::middleware(['checkLogin', 'role:admin'])->group(function () {
    
Route::get('/campaign/create', [NewsletterController::class, 'create'])->name('campaign.create');
Route::post('/campaign/send', [NewsletterController::class, 'send'])->name('campaign.send');


// Report page
Route::get('/reports/orders', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.orders');

// Generate report
Route::get('/reports/orders/generate', [App\Http\Controllers\ReportController::class, 'generate'])->name('reports.orders.generate');


Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    Route::get('/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/update/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::get('/details/{id}', [ProductController::class, 'details'])->name('products.details');
    Route::delete('/delete/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/update-stock', [ProductController::class, 'updateStock'])->name('product.updateStock');

});

    // Category Routes
    Route::prefix('categories')->group(function () {
        Route::post('/add', [CategoryController::class, 'add'])->name('category.add');
        Route::post('/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::get('/get/{id}', [CategoryController::class, 'getSingle'])->name('category.get.single');
        Route::get('/', [CategoryController::class, 'getAll'])->name('category.get.all');
        Route::delete('/delete/{id}', [CategoryController::class, 'delete'])->name('category.delete');
        Route::post('/bulk', [CategoryController::class, 'bulkStore'])->name('category.bulkStore');
        Route::get('/template', [CategoryController::class, 'downloadTemplate'])->name('category.downloadTemplate');
        Route::delete('/image/delete/{id}', [CategoryController::class, 'deleteImage']);
       

    });
    
    
Route::prefix('subcategories')->group(function () {
    Route::post('/add', [SubCategoryController::class, 'add'])->name('subcategories.add');
    Route::post('/edit/{id}', [SubCategoryController::class, 'edit'])->name('subcategories.edit');
    Route::get('/get/{id}', [SubCategoryController::class, 'getSingle'])->name('subcategories.single');
    Route::get('/', [SubCategoryController::class, 'getAll'])->name('subcategories.all');
    Route::delete('/{id}', [SubCategoryController::class, 'delete'])->name('subcategories.delete');
    Route::delete('/{id}/image', [SubCategoryController::class, 'deleteImage'])->name('subcategories.deleteImage');
    Route::get('/get-subcategories/{category_id}', [SubCategoryController::class, 'getSubCategories']);

});
    

Route::prefix('brands')->group(function () {
    Route::post('/add', [BrandsController::class, 'add'])->name('brand.add');
    Route::post('/edit/{id}', [BrandsController::class, 'edit'])->name('brand.edit');
    Route::get('/get/{id}', [BrandsController::class, 'getSingle'])->name('brand.get.single');
    Route::get('/', [BrandsController::class, 'getAll'])->name('brand.get.all');
    Route::delete('/delete/{id}', [BrandsController::class, 'delete'])->name('brand.delete');
    Route::post('/bulk', [BrandsController::class, 'bulkStore'])->name('brand.bulkStore');
    Route::get('/template', [BrandsController::class, 'downloadTemplate'])->name('brand.downloadTemplate');
    Route::delete('/image/delete/{id}', [BrandsController::class, 'deleteImage'])->name('brand.deleteImage');
});

Route::prefix('attributes')->group(function () {
    Route::post('/add', [AttributeController::class, 'add'])->name('attribute.add');
    Route::post('/edit/{id}', [AttributeController::class, 'edit'])->name('attribute.edit');
    Route::get('/get/{id}', [AttributeController::class, 'getSingle'])->name('attribute.get.single');
    Route::get('/', [AttributeController::class, 'getAll'])->name('attribute.get.all');
    Route::delete('/delete/{id}', [AttributeController::class, 'delete'])->name('attribute.delete');
    Route::post('/bulk', [AttributeController::class, 'bulkStore'])->name('attribute.bulkStore');
    Route::get('/template', [AttributeController::class, 'downloadTemplate'])->name('attribute.downloadTemplate');
    Route::delete('/image/delete/{id}', [AttributeController::class, 'deleteImage'])->name('attribute.deleteImage');
});

    


    // Customer Routes
    Route::prefix('customer')->group(function () {
        Route::post('/add', [CustomerController::class, 'add'])->name('customer.add');
        Route::post('/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
        Route::get('/get/{id}', [CustomerController::class, 'getSingle'])->name('customer.get.single');
        Route::get('/ledger/{id}', [CustomerController::class, 'showLedger'])->name('customer.get.ledger');
        Route::get('/get/phone/{phone}', [CustomerController::class, 'getByPhone'])->name('customer.get.single');
        Route::get('/all', [CustomerController::class, 'getAll'])->name('customer.get.all');
        Route::delete('/delete/{id}', [CustomerController::class, 'delete'])->name('customer.delete');
        Route::post('/bulk', [CustomerController::class, 'bulkStore'])->name('customer.bulkStore');
        Route::get('/template', [CustomerController::class, 'downloadTemplate'])->name('customer.downloadTemplate');
    });



Route::prefix('admin')->group(function () {
    Route::get('/about', [ContentController::class, 'about'])->name('admin.about');
    Route::post('/about/update', [ContentController::class, 'updateAbout'])->name('admin.about.update');

    Route::get('/website', [ContentController::class, 'website'])->name('admin.website');
    Route::post('/website/update', [ContentController::class, 'updateWebsite'])->name('admin.website.update');

    Route::get('/banner', [ContentController::class, 'banner'])->name('admin.banner');
    Route::post('/banner/update', [ContentController::class, 'updateBanner'])->name('admin.banner.update');

    Route::get('/terms', [ContentController::class, 'terms'])->name('admin.terms');
    Route::post('/terms/update', [ContentController::class, 'updateTerms'])->name('admin.terms.update');

    Route::get('/privacy', [ContentController::class, 'privacy'])->name('admin.privacy');
    Route::post('/privacy/update', [ContentController::class, 'updatePrivacy'])->name('admin.privacy.update');
    
    Route::get('/messages', [PageController::class, 'messages'])->name('admin.messages');
    
    Route::post('/messages/send-email', [PageController::class, 'sendEmail'])->name('admin.messages.sendEmail');


// Read Single Message
Route::get('/messages/{id}', [PageController::class, 'readMessage'])->name('admin.messages.read');
});


Route::prefix('admin')->group(function () {
    Route::get('/shipping', [ShippingController::class, 'shipping'])->name('admin.shipping');
    Route::get('/shipping/get/{id}', [ShippingController::class, 'getShipping']);
    Route::post('/shipping/add', [ShippingController::class, 'addShipping'])->name('admin.shipping.add');
    Route::post('/shipping/edit/{id}', [ShippingController::class, 'editShipping']);
    Route::delete('/shipping/delete/{id}', [ShippingController::class, 'deleteShipping']);
    
     Route::get('voucher', [App\Http\Controllers\VoucherController::class, 'getAll'])->name('voucher.get.all');
    Route::post('voucher/add', [App\Http\Controllers\VoucherController::class, 'add'])->name('voucher.add');
    Route::post('voucher/edit/{id}', [App\Http\Controllers\VoucherController::class, 'edit'])->name('voucher.edit');
    Route::delete('voucher/delete/{id}', [App\Http\Controllers\VoucherController::class, 'delete'])->name('voucher.delete');
    Route::get('voucher/get/{id}', [App\Http\Controllers\VoucherController::class, 'getSingle']);
});

Route::prefix('shops')->group(function () {
    Route::get('/', [ShopController::class, 'index'])->name('shops.index');
    Route::get('/get/{id}', [ShopController::class, 'get']);
    Route::post('/store', [ShopController::class, 'store'])->name('shops.store');
    Route::post('/update/{id}', [ShopController::class, 'update']);
    Route::delete('/delete/{id}', [ShopController::class, 'destroy']);
});

Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('users.index');          // list
    Route::post('/store', [UserController::class, 'store'])->name('users.add');    // save
    Route::get('/get/{id}', [UserController::class, 'get'])->name('users.edit');   // edit form
    Route::post('/edit/{id}', [UserController::class, 'update'])->name('users.update'); // update
    Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('users.delete'); // delete
});

Route::get('/queries', [QueryController::class, 'index'])->name('queries.index');
Route::post('/queries/mark-read/{id}', [QueryController::class, 'markRead'])->name('queries.markRead');
Route::delete('/queries/delete/{id}', [QueryController::class, 'destroy'])->name('queries.destroy');


 Route::get('/stock-requests', [ProductController::class, 'stockRequestGet'])->name('admin.stock.requests');
    Route::delete('/stock-requests/delete/{id}', [ProductController::class, 'stockRequestDestroy']);

});
