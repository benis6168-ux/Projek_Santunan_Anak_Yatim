<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\{
    AuthController,
    TabelAdminController,
    TabelRelawanController,
    TabelUserController,
    DataAnakController,
    DokumentasiController,
    KomentarArtikelController,
    LaporanDonasiController,
    NotifikasiController,
    PengajuanAnakController,
    RekapPenyalurController,
    TbDonasiController,
    UploadArtikelController,
    DashboardAdminController,
    DashboardRelawanController,
    DashboardUserController,
    ProfilController
};


Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
Route::middleware(['jwt.verify'])->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::middleware('role:admin')->group(function () {
        Route::get('admin/dashboard', [DashboardAdminController::class, 'index']);
        Route::apiResource('admin', TabelAdminController::class);
        Route::get('admin/{id}', [TabelAdminController::class, 'show']);
        Route::put('admin/{id}', [TabelAdminController::class, 'update']);
        Route::apiResource('laporan-donasi', LaporanDonasiController::class);
        Route::apiResource('rekap-penyalur', RekapPenyalurController::class)->only(['index','show']);
    });
    Route::middleware('role:relawan')->group(function () {
        Route::get('relawan/dashboard', [DashboardRelawanController::class, 'index']);
        Route::apiResource('relawan', TabelRelawanController::class);
        Route::apiResource('pengajuan-anak', PengajuanAnakController::class);
    });
    Route::middleware('role:user')->group(function () {
        Route::apiResource('user', TabelUserController::class);
        Route::apiResource('user/dashboard', DashboardUserController::class);
        
    });
    Route::middleware('role:admin,relawan,user')->group(function () {
        Route::apiResource('profil', ProfilController::class);
        Route::apiResource('donasi', TbDonasiController::class);
        Route::apiResource('data-anak', DataAnakController::class);
        Route::apiResource('notifikasi', NotifikasiController::class);
        Route::apiResource('dokumentasi', DokumentasiController::class);
        Route::get('dokumentasi/{id}', [DokumentasiController::class, 'show']);
        Route::put('upload-artikel/{id}', [UploadArtikelController::class, 'update']);
        Route::delete('upload-artikel/{id}', [UploadArtikelController::class, 'destroy']);
        Route::apiResource('upload-artikel', UploadArtikelController::class)->only(['index','show','store']);
        Route::apiResource('komentar-artikel', KomentarArtikelController::class)->only(['index','show','store']);
        Route::get('upload-artikel/{id}/detail', [UploadArtikelController::class, 'showWithComments']);
    });
});
