<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\GiangVien\DashboardController as GiangVienDashboardController;
use App\Http\Controllers\GiangVien\LopHocPhanController as GiangVienLopHocPhanController;
use App\Http\Controllers\GiangVien\ThoiKhoaBieuController as GiangVienThoiKhoaBieuController;
use App\Http\Controllers\GiangVien\DiemController as GiangVienDiemController;
use App\Http\Controllers\GiangVien\ThongBaoController as GiangVienThongBaoController;
use App\Http\Controllers\GiangVien\HoSoController as GiangVienHoSoController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\RegistrationPeriodController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Middleware\EnsureAdmin;
use App\Models\Semester;

// --- AUTHENTICATION ROUTES ---
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:12,1')->name('login.post');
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

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.preview.')->group(function () {
    $catalogs = require resource_path('data/admin-preview.php');

    Route::get('/', [DashboardController::class, 'show'])->name('dashboard');

    $catalogs['nguoi-dung']['rows'] = [];
    Route::get('/dot-dang-ky', function () use ($catalogs) {
        $screen = 'dot-dang-ky';
        $catalog = $catalogs[$screen];
        $semesters = Semester::orderByDesc('start_date')->orderByDesc('id')->get()
            ->mapWithKeys(fn (Semester $semester) => [$semester->id => $semester->semester_name.' · '.$semester->academic_year])
            ->all();
        $catalog['filters']['term'] = $semesters;

        return view('admin.catalog-preview', compact('screen', 'catalog'));
    })->name('dot-dang-ky');

    unset($catalogs['dot-dang-ky']);
    foreach ($catalogs as $screen => $catalog) {
        Route::view($screen, 'admin.catalog-preview', compact('screen', 'catalog'))->name($screen);
    }
});

Route::get('/api/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', EnsureAdmin::class])->name('admin.dashboard.index');

Route::middleware(['auth', EnsureAdmin::class])->prefix('api/admin/nguoi-dung')->name('admin.users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}', [UserController::class, 'show'])->whereNumber('user')->name('show');
    Route::patch('/{user}', [UserController::class, 'update'])->whereNumber('user')->name('update');
    Route::patch('/{user}/trang-thai', [UserController::class, 'status'])->whereNumber('user')->name('status');
    Route::patch('/{user}/mat-khau', [UserController::class, 'password'])->whereNumber('user')->name('password');
    Route::delete('/{user}', [UserController::class, 'destroy'])->whereNumber('user')->name('destroy');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('api/admin/ho-so')->name('admin.profiles.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/tai-khoan', [ProfileController::class, 'accounts'])->name('accounts');
    Route::post('/{loai}', [ProfileController::class, 'store'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->name('store');
    Route::get('/{loai}/{id}', [ProfileController::class, 'show'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->whereNumber('id')->name('show');
    Route::patch('/{loai}/{id}', [ProfileController::class, 'update'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->whereNumber('id')->name('update');
    Route::delete('/{loai}/{id}', [ProfileController::class, 'destroy'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->whereNumber('id')->name('destroy');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('api/admin/mon-hoc')->name('admin.courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::post('/', [CourseController::class, 'store'])->name('store');
    Route::get('/{course}', [CourseController::class, 'show'])->whereNumber('course')->name('show');
    Route::patch('/{course}', [CourseController::class, 'update'])->whereNumber('course')->name('update');
    Route::delete('/{course}', [CourseController::class, 'destroy'])->whereNumber('course')->name('destroy');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('api/admin/dot-dang-ky')->name('admin.periods.')->group(function () {
    Route::get('/', [RegistrationPeriodController::class, 'index'])->name('index');
    Route::post('/', [RegistrationPeriodController::class, 'store'])->name('store');
    Route::patch('/cong', [RegistrationPeriodController::class, 'gate'])->name('gate');
    Route::get('/{period}', [RegistrationPeriodController::class, 'show'])->whereNumber('period')->name('show');
    Route::patch('/{period}', [RegistrationPeriodController::class, 'update'])->whereNumber('period')->name('update');
    Route::delete('/{period}', [RegistrationPeriodController::class, 'destroy'])->whereNumber('period')->name('destroy');
});
