<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GiangVien\DashboardController as GiangVienDashboardController;
use App\Http\Controllers\GiangVien\LopHocPhanController as GiangVienLopHocPhanController;
use App\Http\Controllers\GiangVien\ThoiKhoaBieuController as GiangVienThoiKhoaBieuController;
use App\Http\Controllers\GiangVien\DiemController as GiangVienDiemController;
use App\Http\Controllers\GiangVien\ThongBaoController as GiangVienThongBaoController;
use App\Http\Controllers\GiangVien\HoSoController as GiangVienHoSoController;
use App\Http\Controllers\Admin\HocKyController as AdminHocKyController;
use App\Http\Controllers\Admin\LopHocPhanController as AdminLopHocPhanController;
use App\Http\Controllers\Admin\ThongBaoController as AdminThongBaoController;
use App\Http\Controllers\Auth\AuthController;

// --- AUTHENTICATION ROUTES ---
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/quen-mat-khau', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/quen-mat-khau', [AuthController::class, 'sendResetCode'])->name('password.email');
Route::get('/xac-minh-ma', [AuthController::class, 'showVerifyCodeForm'])->name('password.verify');
Route::post('/xac-minh-ma', [AuthController::class, 'verifyCode'])->name('password.verify.post');
Route::post('/xac-minh-ma/gui-lai', [AuthController::class, 'resendResetCode'])->name('password.resend');
Route::get('/tao-mat-khau-moi', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/tao-mat-khau-moi', [AuthController::class, 'resetPassword'])->name('password.reset.post');
Route::post('/doi-mat-khau', [AuthController::class, 'changePassword'])->name('password.change');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// --- LUỒNG GIẢNG VIÊN ---
Route::prefix('giang-vien')->name('giangvien.')->group(function () {
    Route::get('/dashboard', [GiangVienDashboardController::class, 'index'])->name('dashboard');
    Route::get('/lop-hoc-phan', [GiangVienLopHocPhanController::class, 'index'])->name('lophocphan');
    Route::get('/thoi-khoa-bieu', [GiangVienThoiKhoaBieuController::class, 'index'])->name('thoikhoabieu');
    Route::get('/nhap-diem', [GiangVienDiemController::class, 'index'])->name('nhapdiem');
    Route::post('/nhap-diem', [GiangVienDiemController::class, 'store'])->name('nhapdiem.store');
    Route::get('/thong-bao', [GiangVienThongBaoController::class, 'index'])->name('thongbao');
    Route::post('/thong-bao/doc/{id}', [GiangVienThongBaoController::class, 'markRead'])->name('thongbao.read');
    Route::post('/thong-bao/doc-tat-ca', [GiangVienThongBaoController::class, 'markAllRead'])->name('thongbao.readall');
    Route::get('/ho-so', [GiangVienHoSoController::class, 'index'])->name('hoso');
    Route::post('/ho-so/cap-nhat-lien-he', [GiangVienHoSoController::class, 'updateContact'])->name('hoso.update');
});

// --- LUỒNG QUẢN TRỊ VIÊN (ADMIN) ---
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/hoc-ky', [AdminHocKyController::class, 'index'])->name('hocky');
    Route::post('/hoc-ky', [AdminHocKyController::class, 'store'])->name('hocky.store');
    Route::put('/hoc-ky/{id}', [AdminHocKyController::class, 'update'])->name('hocky.update');
    Route::delete('/hoc-ky/{id}', [AdminHocKyController::class, 'destroy'])->name('hocky.destroy');

    Route::get('/lop-hoc-phan', [AdminLopHocPhanController::class, 'index'])->name('lophocphan');
    Route::post('/lop-hoc-phan', [AdminLopHocPhanController::class, 'store'])->name('lophocphan.store');
    Route::put('/lop-hoc-phan/{id}', [AdminLopHocPhanController::class, 'update'])->name('lophocphan.update');
    Route::post('/lop-hoc-phan/{id}/phan-cong', [AdminLopHocPhanController::class, 'assign'])->name('lophocphan.assign');
    Route::delete('/lop-hoc-phan/{id}', [AdminLopHocPhanController::class, 'destroy'])->name('lophocphan.destroy');

    Route::get('/thong-bao', [AdminThongBaoController::class, 'index'])->name('thongbao');
    Route::post('/thong-bao', [AdminThongBaoController::class, 'store'])->name('thongbao.store');
    Route::put('/thong-bao/{id}', [AdminThongBaoController::class, 'update'])->name('thongbao.update');
    Route::post('/thong-bao/{id}/phat-hanh', [AdminThongBaoController::class, 'publish'])->name('thongbao.publish');
    Route::post('/thong-bao/{id}/len-lich', [AdminThongBaoController::class, 'schedule'])->name('thongbao.schedule');
    Route::delete('/thong-bao/{id}', [AdminThongBaoController::class, 'destroy'])->name('thongbao.destroy');

    Route::get('/ho-so', function () {
        return view('admin.ho-so');
    })->name('hoso');
});

// Sinh viên demo route
Route::get('/sinhvien/dashboard', function () {
    return view('sinhvien-dashboard');
});

Route::get('/sinhvien/dang-ky', function () {
    return view('sinhvien-dangky');
});

Route::get('/sinhvien/thoi-khoa-bieu', function () {
    return view('sinhvien-thoikhoabieu');
});

Route::get('/sinhvien/thong-bao', function () {
    return view('sinhvien-thongbao');
});

Route::get('/sinhvien/ho-so', function () {
    return view('sinhvien-hoso');
});

Route::get('/sinhvien/ket-qua', function () {
    return view('sinhvien-ketqua');
});
