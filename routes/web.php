<?php

use App\Http\Controllers\Admin\AdminCampaignController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDonationController;
use App\Http\Controllers\Admin\AdminRequestController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CampaignRequestController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Publik (Dapat Diakses Tanpa Login)
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Daftar campaign dan detail campaign
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');

/*
|--------------------------------------------------------------------------
| Route Auth Manual
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Route User (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Dashboard user
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');

    // Form donasi
    Route::get('/campaigns/{campaign}/donate', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/campaigns/{campaign}/donate', [DonationController::class, 'store'])->name('donations.store');

    // Pengajuan campaign oleh user
    Route::get('/request-campaign', [CampaignRequestController::class, 'create'])->name('campaign-requests.create');
    Route::post('/request-campaign', [CampaignRequestController::class, 'store'])->name('campaign-requests.store');
});

/*
|--------------------------------------------------------------------------
| Route Admin (Harus Login + Role Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard admin
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD Campaign
    Route::resource('campaigns', AdminCampaignController::class);

    // Kelola donasi dan verifikasi
    Route::get('donations', [AdminDonationController::class, 'index'])->name('donations.index');
    Route::get('donations/{donation}', [AdminDonationController::class, 'show'])->name('donations.show');
    Route::post('donations/{donation}/verify', [AdminDonationController::class, 'verify'])->name('donations.verify');

    // Kelola request campaign
    Route::get('requests', [AdminRequestController::class, 'index'])->name('requests.index');
    Route::get('requests/{campaignRequest}', [AdminRequestController::class, 'show'])->name('requests.show');
    Route::post('requests/{campaignRequest}/process', [AdminRequestController::class, 'process'])->name('requests.process');

    // Laporan dan export PDF
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/donations/export', [ReportController::class, 'exportDonations'])->name('reports.donations');
    Route::get('reports/campaigns/export', [ReportController::class, 'exportCampaigns'])->name('reports.campaigns');
    Route::get('reports/requests/export', [ReportController::class, 'exportRequests'])->name('reports.requests');
});