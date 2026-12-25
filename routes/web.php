<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DuyetDiemController;
use App\Http\Controllers\Admin\HocKyController as AdminHocKyController;
use App\Http\Controllers\Admin\HocPhiController as AdminFees;
use App\Http\Controllers\Admin\LichHocController;
use App\Http\Controllers\Admin\LopHocPhanController as AdminLopHocPhanController;
use App\Http\Controllers\Admin\NguyenVongController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RegistrationPeriodController;
use App\Http\Controllers\Admin\ThongBaoController as AdminThongBaoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\GiangVien\DashboardController as GiangVienDashboardController;
use App\Http\Controllers\GiangVien\DiemController as GiangVienDiemController;
use App\Http\Controllers\GiangVien\HoSoController as GiangVienHoSoController;
use App\Http\Controllers\GiangVien\LopHocPhanController as GiangVienLopHocPhanController;
use App\Http\Controllers\GiangVien\RosterController;
use App\Http\Controllers\GiangVien\ThoiKhoaBieuController as GiangVienThoiKhoaBieuController;
use App\Http\Controllers\GiangVien\ThongBaoController as GiangVienThongBaoController;
use App\Http\Controllers\SinhVien\DashboardController as StudentDashboardController;
use App\Http\Controllers\SinhVien\HocPhanController;
use App\Http\Controllers\SinhVien\HocPhiController as StudentFees;
use App\Http\Controllers\SinhVien\HoSoController as StudentProfileController;
use App\Http\Controllers\SinhVien\KetQuaHocTapController;
use App\Http\Controllers\SinhVien\ThongBaoController as StudentNotificationController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureLecturer;
use App\Http\Middleware\EnsureStudent;
use App\Models\Semester;
use Illuminate\Support\Facades\Route;

// --- AUTHENTICATION ROUTES ---
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:12,1')->name('login.post');
Route::get('/quen-mat-khau', fn () => view('auth.forgot-password'))->name('password.request');
Route::post('/quen-mat-khau', [PasswordResetController::class, 'sendResetCode'])->middleware('throttle:6,1,reset-email')->name('password.email');
Route::get('/xac-minh-ma', [PasswordResetController::class, 'showVerifyCodeForm'])->name('password.verify');
Route::post('/xac-minh-ma', [PasswordResetController::class, 'verifyCode'])->middleware('throttle:6,1,reset-verify.post')->name('password.verify.post');
Route::post('/xac-minh-ma/gui-lai', [PasswordResetController::class, 'resendResetCode'])->middleware('throttle:6,1,reset-resend')->name('password.resend');
Route::get('/tao-mat-khau-moi', [PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/tao-mat-khau-moi', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:6,1,reset-reset.post')->name('password.reset.post');
Route::post('/doi-mat-khau', [AuthController::class, 'changePassword'])->middleware(['auth', 'throttle:8,1'])->name('password.change');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// --- LUỒNG GIẢNG VIÊN ---
Route::middleware(['auth', EnsureLecturer::class])->prefix('giang-vien')->name('giangvien.')->group(function () {
    Route::get('/dashboard', [GiangVienDashboardController::class, 'index'])->name('dashboard');
    Route::get('/lop-hoc-phan', [GiangVienLopHocPhanController::class, 'index'])->middleware('permission:sections.view')->name('lophocphan');
    Route::get('/thoi-khoa-bieu', [GiangVienThoiKhoaBieuController::class, 'index'])->middleware('permission:schedules.view')->name('thoikhoabieu');
    Route::get('/lop-hoc-phan/{section}', RosterController::class)->whereNumber('section')->middleware('permission:sections.view')->name('roster');
    Route::post('/nhap-diem/ban-nhap/{version}', [GiangVienDiemController::class, 'restore'])->whereNumber('version')->middleware('permission:grades.edit')->name('restore');
    Route::post('/thoi-khoa-bieu/yeu-cau', [GiangVienThoiKhoaBieuController::class, 'requestChange'])->middleware('permission:schedules.request')->name('thoikhoabieu.request');
    Route::get('/nhap-diem', [GiangVienDiemController::class, 'index'])->middleware('permission:grades.edit')->name('nhapdiem');
    Route::post('/nhap-diem', [GiangVienDiemController::class, 'store'])->middleware('permission:grades.edit')->name('nhapdiem.store');
    Route::get('/thong-bao', [GiangVienThongBaoController::class, 'index'])->middleware('permission:notifications.view')->name('thongbao');
    Route::post('/thong-bao/luu-tru/{id}', ArchiveController::class)->whereNumber('id')->middleware('permission:notifications.view')->name('thongbao.archive');
    Route::post('/thong-bao/doc/{id}', [GiangVienThongBaoController::class, 'markRead'])->middleware('permission:notifications.view')->name('thongbao.read');
    Route::post('/thong-bao/doc-tat-ca', [GiangVienThongBaoController::class, 'markAllRead'])->middleware('permission:notifications.view')->name('thongbao.readall');
    Route::get('/ho-so', [GiangVienHoSoController::class, 'index'])->middleware('permission:profile.view')->name('hoso');
    Route::post('/ho-so/cap-nhat-lien-he', [GiangVienHoSoController::class, 'updateContact'])->middleware('permission:profile.view')->name('hoso.update');
});

// --- LUỒNG QUẢN TRỊ VIÊN (ADMIN) ---
Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('permission:semesters.manage')->group(function () {
        Route::get('/hoc-ky', [AdminHocKyController::class, 'index'])->name('hocky');
        Route::post('/hoc-ky', [AdminHocKyController::class, 'store'])->name('hocky.store');
        Route::put('/hoc-ky/{id}', [AdminHocKyController::class, 'update'])->name('hocky.update');
        Route::delete('/hoc-ky/{id}', [AdminHocKyController::class, 'destroy'])->name('hocky.destroy');
    });

    Route::middleware('permission:sections.manage')->group(function () {
        Route::get('/duyet-diem', [DuyetDiemController::class, 'index'])->name('grades');
        Route::post('/duyet-diem/{section}', [DuyetDiemController::class, 'store'])->whereNumber('section')->name('grades.store');
        Route::get('/lop-hoc-phan', [AdminLopHocPhanController::class, 'index'])->name('lophocphan');
        Route::post('/lop-hoc-phan', [AdminLopHocPhanController::class, 'store'])->name('lophocphan.store');
        Route::put('/lop-hoc-phan/{id}', [AdminLopHocPhanController::class, 'update'])->name('lophocphan.update');
        Route::post('/lop-hoc-phan/{id}/phan-cong', [AdminLopHocPhanController::class, 'assign'])->name('lophocphan.assign');
        Route::delete('/lop-hoc-phan/{id}', [AdminLopHocPhanController::class, 'destroy'])->name('lophocphan.destroy');
    });

    Route::middleware('permission:notifications.manage')->group(function () {
        Route::get('/thong-bao', [AdminThongBaoController::class, 'index'])->name('thongbao');
        Route::post('/thong-bao', [AdminThongBaoController::class, 'store'])->name('thongbao.store');
        Route::put('/thong-bao/{id}', [AdminThongBaoController::class, 'update'])->name('thongbao.update');
        Route::post('/thong-bao/{id}/phat-hanh', [AdminThongBaoController::class, 'publish'])->name('thongbao.publish');
        Route::post('/thong-bao/{id}/len-lich', [AdminThongBaoController::class, 'schedule'])->name('thongbao.schedule');
        Route::delete('/thong-bao/{id}', [AdminThongBaoController::class, 'destroy'])->name('thongbao.destroy');
    });

    Route::middleware('permission:schedules.manage')->group(function () {
        Route::get('/lich-hoc', [LichHocController::class, 'index'])->name('lichhoc');
        Route::post('/lich-hoc/tao-lich', [LichHocController::class, 'generate'])->name('lichhoc.generate');
        Route::post('/lich-hoc/buoi', [LichHocController::class, 'store'])->name('lichhoc.store');
        Route::patch('/lich-hoc/buoi/{session}', [LichHocController::class, 'update'])->whereNumber('session')->name('lichhoc.update');
        Route::post('/lich-hoc/ngay-nghi', [LichHocController::class, 'holiday'])->name('lichhoc.holiday');
        Route::post('/lich-hoc/yeu-cau/{change}', [LichHocController::class, 'review'])->whereNumber('change')->name('lichhoc.review');
    });

    Route::middleware('permission:enrollments.review')->group(function () {
        Route::get('/lop-nguyen-vong', [NguyenVongController::class, 'index'])->name('nguyenvong');
        Route::post('/lop-nguyen-vong', [NguyenVongController::class, 'store'])->name('nguyenvong.store');
        Route::patch('/lop-nguyen-vong/{wish}', [NguyenVongController::class, 'review'])->whereNumber('wish')->name('nguyenvong.review');
    });

    Route::middleware('permission:tuition.manage')->group(function () {
        Route::get('/hoc-phi', [AdminFees::class, 'index'])->name('hocphi');
        Route::post('/hoc-phi/don-gia', [AdminFees::class, 'rate'])->name('hocphi.rate');
        Route::post('/hoc-phi/chot', [AdminFees::class, 'finalize'])->name('hocphi.finalize');
        Route::patch('/hoc-phi/giao-dich/{payment}', [AdminFees::class, 'review'])->whereNumber('payment')->name('hocphi.review');
    });

    Route::patch('/tai-khoan', [UserController::class, 'contact'])->middleware('permission:profile.view')->name('contact');
    Route::view('/tai-khoan', 'admin.ho-so', ['screen' => 'tai-khoan'])->middleware('permission:profile.view')->name('hoso');
});

// --- LUỒNG SINH VIÊN ---
Route::middleware(['auth', EnsureStudent::class])->prefix('sinhvien')->name('sinhvien.')->group(function () {
    Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');
    Route::get('/hoc-phi', [StudentFees::class, 'index'])->middleware('permission:tuition.pay')->name('hocphi');
    Route::post('/hoc-phi/{invoice}/chuyen-khoan', [StudentFees::class, 'transfer'])->whereNumber('invoice')->middleware('permission:tuition.pay')->name('hocphi.transfer');
    Route::post('/nguyen-vong', [HocPhanController::class, 'wish'])->middleware('permission:enrollments.manage')->name('nguyenvong');
    Route::get('/dang-ky', [HocPhanController::class, 'index'])->middleware('permission:enrollments.manage')->name('dangky');
    Route::post('/dang-ky/{section}', [HocPhanController::class, 'store'])->whereNumber('section')->middleware('permission:enrollments.manage')->name('dangky.store');
    Route::delete('/dang-ky/{section}', [HocPhanController::class, 'destroy'])->whereNumber('section')->middleware('permission:enrollments.manage')->name('dangky.destroy');
    Route::get('/thoi-khoa-bieu', [HocPhanController::class, 'schedule'])->middleware('permission:schedules.view')->name('thoikhoabieu');
    Route::get('/ket-qua', [KetQuaHocTapController::class, 'index'])->middleware('permission:grades.view')->name('ketqua');
    Route::get('/ho-so', [StudentProfileController::class, 'index'])->middleware('permission:profile.view')->name('hoso');
    Route::post('/ho-so/cap-nhat-lien-he', [StudentProfileController::class, 'updateContact'])->middleware('permission:profile.view')->name('hoso.update');
    Route::get('/thong-bao', [StudentNotificationController::class, 'index'])->middleware('permission:notifications.view')->name('thongbao');
    Route::post('/thong-bao/luu-tru/{id}', ArchiveController::class)->whereNumber('id')->middleware('permission:notifications.view')->name('thongbao.archive');
    Route::post('/thong-bao/doc/{id}', [StudentNotificationController::class, 'markRead'])->whereNumber('id')->middleware('permission:notifications.view')->name('thongbao.read');
    Route::post('/thong-bao/doc-tat-ca', [StudentNotificationController::class, 'markAllRead'])->middleware('permission:notifications.view')->name('thongbao.readall');
});

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.preview.')->group(function () {
    $catalogs = require resource_path('data/admin-preview.php');

    Route::get('/', [DashboardController::class, 'show'])->name('dashboard');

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

Route::middleware(['auth', EnsureAdmin::class, 'permission:users.manage'])->prefix('api/admin/nguoi-dung')->name('admin.users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}', [UserController::class, 'show'])->whereNumber('user')->name('show');
    Route::patch('/{user}', [UserController::class, 'update'])->whereNumber('user')->name('update');
    Route::patch('/{user}/trang-thai', [UserController::class, 'status'])->whereNumber('user')->name('status');
    Route::post('/{user}/huong-dan', [UserController::class, 'guide'])->middleware('throttle:6,1')->whereNumber('user')->name('guide');
    Route::patch('/{user}/mat-khau', [UserController::class, 'password'])->whereNumber('user')->name('password');
    Route::delete('/{user}', [UserController::class, 'destroy'])->whereNumber('user')->name('destroy');
});

Route::middleware(['auth', EnsureAdmin::class, 'permission:profiles.manage'])->prefix('api/admin/ho-so')->name('admin.profiles.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::get('/tai-khoan', [ProfileController::class, 'accounts'])->name('accounts');
    Route::post('/{loai}', [ProfileController::class, 'store'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->name('store');
    Route::get('/{loai}/{id}', [ProfileController::class, 'show'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->whereNumber('id')->name('show');
    Route::patch('/{loai}/{id}', [ProfileController::class, 'update'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->whereNumber('id')->name('update');
    Route::delete('/{loai}/{id}', [ProfileController::class, 'destroy'])->whereIn('loai', ['sinh-vien', 'giang-vien'])->whereNumber('id')->name('destroy');
});

Route::middleware(['auth', EnsureAdmin::class, 'permission:courses.manage'])->prefix('api/admin/mon-hoc')->name('admin.courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::post('/', [CourseController::class, 'store'])->name('store');
    Route::get('/{course}', [CourseController::class, 'show'])->whereNumber('course')->name('show');
    Route::patch('/{course}', [CourseController::class, 'update'])->whereNumber('course')->name('update');
    Route::delete('/{course}', [CourseController::class, 'destroy'])->whereNumber('course')->name('destroy');
});

Route::middleware(['auth', EnsureAdmin::class, 'permission:enrollments.review'])->prefix('api/admin/dot-dang-ky')->name('admin.periods.')->group(function () {
    Route::get('/', [RegistrationPeriodController::class, 'index'])->name('index');
    Route::post('/', [RegistrationPeriodController::class, 'store'])->name('store');
    Route::patch('/cong', [RegistrationPeriodController::class, 'gate'])->name('gate');
    Route::get('/{period}', [RegistrationPeriodController::class, 'show'])->whereNumber('period')->name('show');
    Route::patch('/{period}', [RegistrationPeriodController::class, 'update'])->whereNumber('period')->name('update');
    Route::delete('/{period}', [RegistrationPeriodController::class, 'destroy'])->whereNumber('period')->name('destroy');
});
