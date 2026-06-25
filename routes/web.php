<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MyAccountController;
 use App\Http\Controllers\ShippingAddressController;

Route::get('/', [FrontEndController::class, 'index'])->name('index');
Route::get('/about', [FrontEndController::class, 'about'])->name('about');

Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::get('/contactus', [ContactController::class, 'contactus'])->name('contactus');
Route::post('/insertcontact', [ContactController::class, 'insertcontact'])->name('insertcontact');
Route::get('/clients', [FrontEndController::class, 'clients'])->name('clients');
Route::get('/home', [FrontEndController::class, 'home'])->name('home');

Route::get('/products', [FrontEndController::class, 'products'])->name('products');
Route::get('/product/{id}', [ProductController::class, 'productDetails'])
    ->name('product.details');

Route::get('/aboutus', [WebsiteController::class, 'aboutus'])->name('aboutus');
Route::get('/website/index', [WebsiteController::class, 'index'])->name('website.index');

Route::get('/website/index', [WebsiteController::class, 'index'])
    ->name('website.index');

Route::get('website/products', [WebsiteController::class, 'productPage'])
    ->name('website.product');


Route::get('/product-details/{id}', [WebsiteController::class, 'productDetails'])
    ->name('website.product.details');

Route::get('/privacypolicy', [WebsiteController::class, 'privacypolicy'])->name('website.privacypolicy');
Route::get('/terms', [WebsiteController::class, 'terms'])->name('website.terms');
Route::get('/refundpolicy', [WebsiteController::class, 'refundpolicy'])->name('website.refundpolicy');


Route::get('admin/index', [AdminController::class, 'index'])->name('admin.index');


Route::get('/admin/slider', [SliderController::class, 'index'])->name('slider.index');
Route::get('/admin/slider/create', [SliderController::class, 'create'])->name('slider.create');
Route::post('/admin/slider/store', [SliderController::class, 'store'])->name('slider.store');
Route::get('/admin/slider/edit/{id}', [SliderController::class, 'edit'])->name('slider.edit');
Route::post('/admin/slider/update/{id}', [SliderController::class, 'update'])->name('slider.update');
Route::get('/admin/slider/delete/{id}', [SliderController::class, 'destroy'])->name('slider.delete');

//clients



// List Clients
Route::get('admin/client', [ClientController::class, 'index'])->name('client.index');

// Add Client Form
Route::get('admin/client/create', [ClientController::class, 'create'])->name('client.create');

// Save Client
Route::post('admin/client/store', [ClientController::class, 'store'])->name('client.store');

// Edit Client Form
Route::get('admin/client/edit/{id}', [ClientController::class, 'edit'])->name('client.edit');

// Update Client
Route::put('admin/client/update/{id}', [ClientController::class, 'update'])->name('client.update');

// Delete Client
Route::delete('admin/client/delete/{id}', [ClientController::class, 'destroy'])->name('client.delete');


//category
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::get('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');

//product
Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/admin/product/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('/product/delete/{id}', [ProductController::class, 'destroy'])->name('product.delete');


//Front Category Wise Products
Route::get('/category-products/{id}', [ProductController::class, 'categoryProducts'])
    ->name('category.products');



Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');

Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');




Route::get('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');




Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

Route::get('/checkout',  [OrderController::class, 'checkout'])->name('checkout');
Route::post('/place-order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order-success', [OrderController::class, 'success'])->name('order.success');
Route::get('/admin/orders', [OrderController::class, 'adminOrders'])->name('admin.orders');
Route::get('/admin/order/details/{id}', [OrderController::class, 'orderDetails'])->name('admin.order.details');
Route::post('/admin/order/status/{id}', [OrderController::class, 'changeStatus'])->name('admin.order.status');

Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->name('my.orders');

Route::get('/my-order/{id}', [OrderController::class, 'myOrderDetails'])
    ->name('my.order.details');
Route::get('/invoice/{id}',  [OrderController::class, 'invoice'])->name('invoice');
Route::get( '/invoice-pdf/{id}', [OrderController::class,'downloadInvoice'])->name('invoice.pdf');

Route::get('/my-account', [MyAccountController::class,'dashboard'])
    ->name('account.dashboard');

Route::get('/my-account/orders', [MyAccountController::class,'orders'])
    ->name('account.orders');

Route::get('/my-account/profile', [MyAccountController::class,'profile'])
    ->name('account.profile');

Route::get('/my-account/address', [MyAccountController::class,'address'])
    ->name('account.address');

// Route::get('/my-account/shipping', [MyAccountController::class,'shipping'])
//     ->name('account.shipping');

Route::get('/my-account/password', [MyAccountController::class,'password'])
    ->name('account.password');
   

   

Route::get('/shipping-address',[ShippingAddressController::class,'index']) ->name('shipping.index');
    
   

Route::get('/shipping-address/create',  [ShippingAddressController::class,'create'])->name('shipping.create');
Route::post('/shipping-address/store', [ShippingAddressController::class,'store']) ->name('shipping.store');
Route::get('/shipping-address/delete/{id}',[ShippingAddressController::class,'delete']) ->name('shipping.delete');
Route::get('/shipping-address/edit/{id}', [ShippingAddressController::class,'edit']) ->name('shipping.edit');
Route::post('/shipping-address/update/{id}', [ShippingAddressController::class,'update']) ->name('shipping.update');
   

   
  
    

   
   

    
   

