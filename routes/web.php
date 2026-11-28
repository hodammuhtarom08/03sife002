<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home', [
        'nama' => 'Hodam Muhtarom',
    ]);
})->name('home');

Route::get('/profile', [MahasiswaController::class, 'index'])->name('profile');

Route::get('/project', [ProjectController::class, 'index'])->name('project');

Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/contact', function () {
    return view('page.contact');
})->name('contact');

Route::post('/contact', function () {
    return redirect()->route('contact')->with('success', 'Pesan berhasil dikirim!');
})->name('contact.submit');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/', function () {
        return view('admin.home');
    })->name('admin.dashboard');

    Route::get('/project/pdf', [AdminProjectController::class, 'cetakPdf'])->name('project.pdf');
    Route::get('/project/pdf/{id}', [AdminProjectController::class, 'cetakByid'])->name('project.pdf.byid');
    Route::resource('project', AdminProjectController::class)->except(['show']);
    Route::get('/project/{id}/delete', [AdminProjectController::class, 'destroy'])->name('project.delete');
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
});