<?php

use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ExtensionController;
use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\LibrarianController;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationApproved;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

Route::middleware(['auth'])->group(function () {
    Route::get('/wishlists', [WishlistController::class, 'index'])->name('wishlists.index');
    Route::post('/wishlists/{book}', [WishlistController::class, 'toggle'])->name('wishlists.toggle');
});

Route::view('/wishlist-guest', 'wishlists.wishlist-guest')->name('wishlist.guest');

Auth::routes();

Route::get('/register/success', function () {
    return view('auth.register-success');
})->name('register.success');
Route::post('/chatbot', [ChatbotController::class, 'chat'])->name('chatbot.chat')->middleware('auth');
Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
Route::get('/books/suggest', [App\Http\Controllers\BookController::class, 'suggest'])->name('books.suggest');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::post('/extensions', [ExtensionController::class, 'store'])->name('extensions.store')->middleware('auth');
Route::get('/notifications', [NotificationController::class, 'get'])->name('notifications.get')->middleware('auth');
Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead')->middleware('auth');
Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead')->middleware('auth');
Route::get('/kategori', [BookController::class, 'categories'])->name('books.categories')->middleware('auth');
Route::get('/kategori/{category}', [BookController::class, 'categoryBooks'])->name('books.category')->middleware('auth');
Route::get('/riwayat-peminjaman', [UserDashboardController::class, 'borrowHistory'])->name('user.borrow-history')->middleware('auth');
Route::get('/history', [UserDashboardController::class, 'history'])->name('user.history')->middleware('auth');
Route::post('/books/{book}/queue', [\App\Http\Controllers\BookController::class, 'queue'])->name('books.queue')->middleware('auth');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/api/books/{book}', [BookController::class, 'apiShow']);
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
Route::post('/books/{book}/book', [BookController::class, 'book'])->name('books.book')->middleware('auth');
Route::post('/books/{book}/pre-order', [BookController::class, 'preOrder'])->name('books.preOrder')->middleware('auth');
Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('auth');
Route::post('/books/{borrowing}/cancel', [BookController::class, 'cancelBooking'])->name('books.cancelBooking')->middleware('auth');
Route::post('/books/{borrowing}/extension', [BookController::class, 'requestExtension'])->name('books.requestExtension')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{book}', [CartController::class, 'store'])->name('cart.add');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.remove');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/admin/extensions/{extension}/approve', [AdminController::class, 'approveExtension'])->name('admin.approveExtension');
    Route::post('/admin/extensions/{extension}/reject', [AdminController::class, 'rejectExtension'])->name('admin.rejectExtension');
});

Route::middleware(['auth', 'librarian'])->group(function () {
    Route::get('/librarian/guest-borrowings', [LibrarianController::class, 'guestBorrowings'])->name('librarian.guest-borrowings.index');
    Route::get('/librarian/guest-borrowings/create', [LibrarianController::class, 'createGuestBorrowing'])->name('librarian.guest-borrowings.create');
    Route::post('/librarian/guest-borrowings', [LibrarianController::class, 'storeGuestBorrowing'])->name('librarian.guest-borrowings.store');
    Route::post('/librarian/guest-borrowings/{id}/return', [LibrarianController::class, 'returnGuestBorrowing'])->name('librarian.guest-borrowings.return');
    Route::get('/librarian/guest-borrowings/{id}/print', [LibrarianController::class, 'printGuestBorrowing'])
    ->name('librarian.guest-borrowings.print');
});
Route::middleware(['auth', 'role:librarian'])->prefix('librarian')->name('librarian.')->group(function () {
    Route::get('/dashboard', [LibrarianController::class, 'dashboard'])->name('dashboard');
    Route::get('/borrowings', [LibrarianController::class, 'borrowings'])->name('borrowings');
    Route::get('/returns', [LibrarianController::class, 'returns'])->name('returns');
    Route::get('/extensions', [LibrarianController::class, 'extensions'])->name('extensions');
    Route::get('/overdue', [LibrarianController::class, 'overdue'])->name('overdue');
    
    // Actions untuk konfirmasi peminjaman
    Route::post('/borrowings/{id}/confirm', [LibrarianController::class, 'confirmBorrowing'])->name('borrowings.confirm');
    Route::post('/borrowings/{id}/reject', [LibrarianController::class, 'rejectBorrowing'])->name('borrowings.reject');
    
    // Actions untuk konfirmasi pengembalian
    Route::post('/returns/{id}/confirm', [LibrarianController::class, 'confirmReturn'])->name('returns.confirm');
    
    // Actions untuk perpanjangan
    Route::post('/extensions/{id}/approve', [LibrarianController::class, 'approveExtension'])->name('extensions.approve');
    Route::post('/extensions/{id}/reject', [LibrarianController::class, 'rejectExtension'])->name('extensions.reject');
    
    // Actions untuk sanksi
    Route::post('/sanctions', [LibrarianController::class, 'storeSanction'])->name('sanctions.store');
    Route::post('/sanctions/{id}/remove', [LibrarianController::class, 'removeSanction'])->name('sanctions.remove');
    
    // Actions untuk overdue/keterlambatan
    Route::post('/overdue/{id}/force-return', [LibrarianController::class, 'forceReturn'])->name('overdue.forceReturn');
    Route::post('/overdue/{id}/send-reminder', [LibrarianController::class, 'sendReminder'])->name('overdue.sendReminder');
    
    // Additional routes jika diperlukan
    Route::get('/reports', [LibrarianController::class, 'reports'])->name('reports');
    Route::get('/statistics', [LibrarianController::class, 'statistics'])->name('statistics');
    Route::get('/users/sanctioned', [LibrarianController::class, 'sanctionedUsers'])->name('users.sanctioned');
});
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('auth');
Route::post('/admin/borrowings/{borrowing}/confirm', [AdminController::class, 'confirmBorrowing'])->name('admin.confirmBorrowing')->middleware('auth');
Route::post('/admin/borrowings/{borrowing}/return', [AdminController::class, 'returnBook'])->name('admin.returnBook')->middleware('auth');
Route::post('/admin/users/{user}/lift-sanction', [AdminController::class, 'liftSanction'])->name('admin.liftSanction')->middleware('auth');
Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
Route::post('/admin/extensions/{extension}/approve', [AdminController::class, 'approveExtension'])->name('admin.approveExtension')->middleware('auth');
Route::post('/admin/extensions/{extension}/reject', [AdminController::class, 'rejectExtension'])->name('admin.rejectExtension')->middleware('auth');
Route::get('/admin/books', [AdminBookController::class, 'index'])->name('admin.books.index')->middleware('auth');
Route::get('/admin/books/create', [AdminBookController::class, 'create'])->name('admin.books.create')->middleware('auth');
Route::post('/admin/books', [AdminBookController::class, 'store'])->name('admin.books.store')->middleware('auth');
Route::get('/admin/books/{book}/edit', [AdminBookController::class, 'edit'])->name('admin.books.edit')->middleware('auth');
Route::patch('/admin/books/{book}', [AdminBookController::class, 'update'])->name('admin.books.update')->middleware('auth');
Route::delete('/admin/books/{book}', [AdminBookController::class, 'destroy'])->name('admin.books.destroy')->middleware('auth');
Route::get('/admin/returns', [AdminController::class, 'returns'])->name('admin.returns')->middleware('auth');
Route::patch('/admin/returns/{borrowing}/approve', [AdminController::class, 'approveReturn'])->name('admin.returns.approve')->middleware('auth');
Route::get('/admin/verifications', [UserVerificationController::class, 'index'])->name('admin.users.verification')->middleware('auth');
Route::post('/admin/users/{user}/verify', [UserVerificationController::class, 'verify'])->name('admin.users.verify')->middleware('auth');
Route::post('/admin/users/{user}/reject', [UserVerificationController::class, 'reject'])->name('admin.users.reject')->middleware('auth');

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show')->middleware('auth');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

Route::get('/api/books/by-isbn/{isbn}', [BookController::class, 'getByIsbn']);
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/test-mail', function () {
    $user = \App\Models\User::first(); // Ambil user pertama untuk test
    try {
        Mail::to($user->email)->send(new RegistrationApproved($user));
        return 'Email test berhasil dikirim ke ' . $user->email;
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
})->middleware(['auth', 'admin']);