<?php

use App\Http\Controllers\AdminTicketController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileControllerSimple;
use App\Http\Controllers\SupportTicket;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;

// Route::get('/', function () {
//     return 'Welcome to Laravel';
// });

Route::controller(FrontendController::class)->group(function () {
    // Home Route
    Route::get('/', 'home')->name('home');

    // Product By Routes
    Route::get('/products-by-category/{id}', 'products_by_category')->name('products.by.category');
    Route::get('/product-view/{id}', 'product_view')->name('product.view');

    // Products And Super Deals
    Route::get('/super-deals', 'super_deals')->name('super.deals');
    Route::get('/products-all', 'products_all')->name('products.all');

    // Cart
    Route::post('/cart/add', 'cart_add');
    Route::get('/cart', 'cart_view')->name('cart.view');
    Route::post('/cart/update', 'cart_update');
    Route::delete('/cart/delete/{id}', 'cart_delete');
    Route::delete('/cart/empty-cart/', 'empty_cart');

    // Favorite
    Route::post('/favorite/add', 'favorite_add');
    Route::delete('/favorite/delete/{id}', 'favorite_delete');
    Route::get('/wishlist', 'wishlist_view')->name('wishlist.view');

    // Search Product
    Route::post('/search-products', "search_products");

    // User Authentication Routes
    Route::any('/user/login', 'user_login');
    Route::any('/new-account', 'new_Account');
    Route::get('/user/forgot-password', 'user_forgot_password')->name('user.forgot.password');
    Route::any('/user/reset-password', 'user_reset_password');
    Route::get('/user/update-password/{id}', 'user_update_password')->name('user.update.password');
    Route::any('/user/updated-password', 'user_updated_password');

    // Error Pages
    Route::get('/error-403', 'error_403')->name('error.403');
    Route::get('/error-404', 'error_404')->name('error.404');

    // User Logout
    Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
        Route::get('/user-logout', 'user_logout')->name('user.logout');
    });
});

Route::controller(CheckoutController::class)->group(function () {
    Route::get('/checkout', 'checkout')->name('frontend.checkout');
    Route::post('/checkout/validate-field', 'validateField')->name('checkout.validate');
    Route::post('/checkout/place-order', 'placeOrder')->name('checkout.order');
});

Route::controller(ContactController::class)->group(function () {
    Route::get('/contact', 'index')->name('contact');
    Route::post('/contact/validate-field', 'validateField')->name('contact.validate-field');
    Route::post('/contact/submit', 'submit')->name('contact.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/support/tickets', [TicketController::class, 'index'])->name('tickets.index');

    // إنشاء تذكرة جديدة
    Route::post('/support/tickets', [TicketController::class, 'store'])->name('tickets.store');

    // عرض تفاصيل تذكرة محددة
    Route::get('/support/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');

    // إضافة رد على التذكرة
    Route::post('/support/tickets/{id}/reply', [TicketController::class, 'reply'])->name('tickets.reply');

    // إغلاق التذكرة
    Route::post('/support/tickets/{id}/close', [TicketController::class, 'close'])->name('tickets.close');
});

Route::controller(BackendController::class)->group(function () {
    Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', 'dashboard')->name('dashboard');

        // Add, View, Edit, Delete Categories
        Route::get('/add-category', 'add_category')->name('add.category');
        Route::any('/add-category/store', 'add_category_store');
        Route::get('/category', 'category')->name('category');
        Route::get('/category/{id}/edit', 'category_edit')->name('category.edit');
        Route::put('/category/{id}', 'category_update');
        Route::delete('/category/{id}', 'category_delete');

        // Add, View, Edit, Delete Products
        Route::get('/products/add', 'products_add')->name('products.add');
        Route::post('/products/store', 'products_store');
        Route::get('/products-view', 'products')->name('products');
        Route::get('/products/{id}/edit', 'products_edit')->name('products.edit');
        Route::put('/products/{id}', 'products_update');
        Route::delete('/products/{id}', 'products_delete');

        // Add, View, Edit, Delete Featured Products
        Route::get('/featured-products/add', 'featured_products_add')->name('featured.products.add');
        Route::get('/featured-products', 'featured_products')->name('featured.products');
        Route::get('/featured-products/{id}/edit', 'featured_products_edit')->name('featured.products.edit');

        // Admin Profile
        Route::get('/admin-profile', 'admin_profile')->name('admin.profile.edit');
        Route::post('/admin-profile/update/{id}', 'admin_profile_update');

        // Admin Settings - Genearl settings
        Route::get('/general-settings', 'general_settings')->name('general.settings');
        Route::get('/general-settings/{id}/edit', 'general_settings_edit')->name('general.settings.edit');
        Route::put('/general-settings/{id}', 'general_settings_update');

        // Admin Settings - Contact
        Route::get('/contact-view', 'contact_view')->name('view.contact');
        Route::delete('admin/contact/{id}', 'contact_delete');

        // Admin Settings - Social Media
        Route::get('/social-media', 'social_media')->name('social.media');

        Route::get('/admin-logout', 'admin_logout')->name('admin.logout');
    });
});

Route::controller(OrderController::class)->group(function () {
    Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
        Route::get('/orders/new', 'new_orders')->name('orders.new');
        Route::get('/orders/old', 'old_orders')->name('orders.old');
        Route::delete('/orders/{id}', 'order_delete');
        Route::delete('/orders-delete-all', 'orders_delete_all');

    });
});

Route::controller(UserController::class)->group(function () {
    Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
        Route::get('/admin/users', 'users')->name('admin.users');
        Route::delete('/admin/users/{id}', 'admin_user_delete');
    });
});


// Admin Routes (يجب أن يكون الأدمن مسجل دخول)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // عرض كل التذاكر
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');

    // عرض تفاصيل تذكرة
    Route::get('/tickets/{id}', [AdminTicketController::class, 'show'])->name('tickets.show');

    // الرد على التذكرة
    Route::post('/tickets/{id}/reply', [AdminTicketController::class, 'reply'])->name('tickets.reply');

    // Reopen Ticket
    Route::post('/tickets/{id}/reopen', [AdminTicketController::class, 'reopen'])->name('tickets.reopen');

    // تغيير حالة التذكرة
    Route::post('/tickets/{id}/status', [AdminTicketController::class, 'updateStatus'])->name('tickets.updateStatus');

    // حذف التذكرة
    Route::delete('/tickets/{id}', [AdminTicketController::class, 'destroy'])->name('tickets.destroy');

});


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileControllerSimple::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileControllerSimple::class, 'update'])->name('profile.update');
});

require __DIR__ . '/auth.php';

