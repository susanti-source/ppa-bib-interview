<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportPdfController;

Route::get('/', function () {
    return redirect()->route('interview.create');
});

Route::get('/interview', [InterviewController::class, 'create'])->name('interview.create');
Route::post('/interview', [InterviewController::class, 'store'])->name('interview.store');
Route::get('/interview/{interview}/success', [InterviewController::class, 'success'])->name('interview.success');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [AdminController::class, 'index'])->name('admin.reports.index');
    Route::get('/laporan/{report}', [AdminController::class, 'show'])->name('admin.reports.show');
    Route::get('/laporan/{report}/edit', [AdminController::class, 'edit'])->name('admin.reports.edit');
    Route::put('/laporan/{report}', [AdminController::class, 'update'])->name('admin.reports.update');
    Route::delete('/laporan/{report}', [AdminController::class, 'destroy'])->name('admin.reports.destroy');
    Route::get('/laporan/{report}/pdf', [ReportPdfController::class, 'preview'])->name('admin.reports.pdf');
    Route::get('/laporan/{report}/pdf/inline', [ReportPdfController::class, 'inline'])->name('admin.reports.pdf.inline');
    Route::get('/laporan/{report}/pdf/download', [ReportPdfController::class, 'download'])->name('admin.reports.pdf.download');
    Route::get('/pengaturan-akun', [AdminController::class, 'settings'])->name('admin.settings');
    Route::put('/pengaturan-akun', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
});
