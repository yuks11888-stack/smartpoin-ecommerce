
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ShoppingCartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogDetailsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\AdminFaqController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RiwayatOrderController;

Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/product', [ProductsController::class, 'index'])->name('Product');
Route::get('/product-details/{id}', [ProductDetailController::class, 'index'])->name('Productdetail');
Route::get('/shopping-cart', [ShoppingCartController::class, 'index'])->name('ShoppingCart');
Route::get('/shopping-cart/tambah/{id}', [ShoppingCartController::class, 'tambah'])->name('KeranjangTambah');
Route::post('/shopping-cart/update', [ShoppingCartController::class, 'update'])->name('KeranjangUpdate');
Route::get('/shopping-cart/hapus/{id}', [ShoppingCartController::class, 'hapus'])->name('KeranjangHapus');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('Checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('CheckoutStore');
    Route::post('/payment/generate', [PaymentController::class, 'generate'])->name('PaymentGenerate');
    Route::get('/payment/{order}', [PaymentController::class, 'show'])->name('PaymentPage');
    Route::post('/payment/check-status', [PaymentController::class, 'checkStatus'])->name('PaymentCheckStatus');
    Route::get('/riwayat-order', [RiwayatOrderController::class, 'index'])->name('RiwayatOrder');
    Route::get('/detail-order/{id}', [RiwayatOrderController::class, 'show'])->name('DetailOrder');
    Route::get('/profil', [ProfilController::class, 'index'])->name('Profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('ProfilUpdate');
});

Route::post('/payment/notifikasi', [PaymentController::class, 'notifikasiPembayaran'])->name('PaymentNotifikasi');

Route::get('/blog', [BlogController::class, 'index'])->name('Blog');
Route::get('/blog-details/{id}', [BlogDetailsController::class, 'index'])->name('BlogDetails');
Route::get('/contact', [ContactController::class, 'index'])->name('Contact');
Route::post('/contact', [ContactController::class, 'store'])->name('ContactStore');
Route::get('/faq', [FaqController::class, 'index'])->name('FAQ');

Route::get('/login', [LoginController::class, 'index'])->name('Login');
Route::get('/register', [RegisterController::class, 'index'])->name('Register');
Route::post('/login', [LoginController::class, 'store'])->name('LoginStore');
Route::post('/register', [RegisterController::class, 'store'])->name('RegisterStore');
Route::post('/logout', [LoginController::class, 'logout'])->name('Logout');

Route::middleware('admin')->group(function () {
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin-products', [AdminProductController::class, 'index'])->name('AdminProducts');
    Route::get('/admin-products/create', [AdminProductController::class, 'create'])->name('AdminProductsCreate');
    Route::post('/admin-products', [AdminProductController::class, 'store'])->name('AdminProductsStore');
    Route::get('/admin-products/{id}/edit', [AdminProductController::class, 'edit'])->name('AdminProductsEdit');
    Route::post('/admin-products/{id}', [AdminProductController::class, 'update'])->name('AdminProductsUpdate');
    Route::get('/admin-products/{id}/delete', [AdminProductController::class, 'destroy'])->name('AdminProductsDelete');
    Route::get('/admin-products/{id}', [AdminProductController::class, 'show'])->name('AdminProductsShow');
    Route::get('/admin-orders', [AdminOrderController::class, 'index'])->name('AdminOrders');
    Route::get('/admin-orders/create', [AdminOrderController::class, 'create'])->name('AdminOrdersCreate');
    Route::post('/admin-orders', [AdminOrderController::class, 'store'])->name('AdminOrdersStore');
    Route::get('/admin-orders/{id}/edit', [AdminOrderController::class, 'edit'])->name('AdminOrdersEdit');
    Route::put('/admin-orders/{id}', [AdminOrderController::class, 'update'])->name('AdminOrdersUpdate');
    Route::delete('/admin-orders/{id}', [AdminOrderController::class, 'destroy'])->name('AdminOrdersDelete');
    Route::get('/admin-orders/{id}', [AdminOrderController::class, 'show'])->name('AdminOrdersShow');
    Route::get('/admin-customers', [AdminCustomerController::class, 'index'])->name('AdminCustomers');
    Route::get('/admin-customers/{id}', [AdminCustomerController::class, 'show'])->name('AdminCustomersShow');
    Route::get('/admin-customers/{id}/delete', [AdminCustomerController::class, 'destroy'])->name('AdminCustomersDelete');
    Route::get('/admin-blogs', [AdminBlogController::class, 'index'])->name('AdminBlogs');
    Route::get('/admin-blogs/create', [AdminBlogController::class, 'create'])->name('AdminBlogsCreate');
    Route::get('/admin-blogs/{id}', [AdminBlogController::class, 'show'])->name('AdminBlogsShow');
    Route::post('/admin-blogs', [AdminBlogController::class, 'store'])->name('AdminBlogsStore');
    Route::get('/admin-blogs/{id}/edit', [AdminBlogController::class, 'edit'])->name('AdminBlogsEdit');
    Route::post('/admin-blogs/{id}', [AdminBlogController::class, 'update'])->name('AdminBlogsUpdate');
    Route::get('/admin-blogs/{id}/delete', [AdminBlogController::class, 'destroy'])->name('AdminBlogsDelete');
    Route::get('/admin-contacts', [AdminContactController::class, 'index'])->name('AdminContacts');
    Route::get('/admin-contacts/{id}', [AdminContactController::class, 'show'])->name('AdminContactsShow');
    Route::get('/admin-contacts/{id}/delete', [AdminContactController::class, 'destroy'])->name('AdminContactsDelete');
    Route::get('/admin-faqs', [AdminFaqController::class, 'index'])->name('AdminFaqs');
    Route::get('/admin-profile', [AdminProfileController::class, 'index'])->name('AdminProfile');
});