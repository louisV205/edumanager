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
use App\Http\Controllers\SinhVien\DashboardController as StudentDashboardController;
use App\Http\Controllers\SinhVien\HocPhanController;
use App\Http\Controllers\SinhVien\HoSoController as StudentProfileController;
use App\Http\Controllers\SinhVien\KetQuaHocTapController;
use App\Http\Controllers\SinhVien\ThongBaoController as StudentNotificationController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureStudent;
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

// --- LUỒNG SINH VIÊN ---
Route::middleware(['auth', EnsureStudent::class])->prefix('sinhvien')->name('sinhvien.')->group(function () {
    Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
    Route::get('/dang-ky', [HocPhanController::class, 'index'])->name('dangky');
    Route::post('/dang-ky/{section}', [HocPhanController::class, 'store'])->whereNumber('section')->name('dangky.store');
    Route::delete('/dang-ky/{section}', [HocPhanController::class, 'destroy'])->whereNumber('section')->name('dangky.destroy');
    Route::get('/thoi-khoa-bieu', [HocPhanController::class, 'schedule'])->name('thoikhoabieu');
    Route::get('/ket-qua', [KetQuaHocTapController::class, 'index'])->name('ketqua');
    Route::get('/ho-so', [StudentProfileController::class, 'index'])->name('hoso');
    Route::post('/ho-so/cap-nhat-lien-he', [StudentProfileController::class, 'updateContact'])->name('hoso.update');
    Route::get('/thong-bao', [StudentNotificationController::class, 'index'])->name('thongbao');
    Route::post('/thong-bao/doc/{id}', [StudentNotificationController::class, 'markRead'])->whereNumber('id')->name('thongbao.read');
    Route::post('/thong-bao/doc-tat-ca', [StudentNotificationController::class, 'markAllRead'])->name('thongbao.readall');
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
