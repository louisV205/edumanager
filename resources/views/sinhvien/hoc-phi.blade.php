<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Học phí và thanh toán · EduManager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hoc-phi.css') }}">
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/sinhvien/dashboard"><span class="brand-mark">E</span> EduManager</a>
    <div class="top-actions">
        @include('portal.hoc-ky')
        @include('portal.actions')
      </div>
    </header>
<div class="layout">
    <aside class="sidebar">
        <div class="side-label">Không gian sinh viên</div>
        <nav class="nav" aria-label="Điều hướng sinh viên">
            <a href="/sinhvien/dashboard"><span class="nav-icon">⌂</span>Tổng quan</a>
            <a href="{{ route('sinhvien.dangky') }}"><span class="nav-icon">▤</span>Đăng ký học phần</a>
            <a href="{{ route('sinhvien.thoikhoabieu') }}"><span class="nav-icon">▦</span>Thời khóa biểu</a>
            <a href="{{ route('sinhvien.ketqua') }}"><span class="nav-icon">◷</span>Kết quả học tập</a>
            <a class="active" aria-current="page" href="{{ route('sinhvien.hocphi') }}"><span class="nav-icon">₫</span>Học phí &amp; thanh toán</a>
            <a href="{{ route('sinhvien.thongbao') }}"><span class="nav-icon">◉</span>Thông báo</a>
            <a href="/sinhvien/ho-so"><span class="nav-icon">♙</span>Hồ sơ cá nhân</a>
        </nav>
    </aside>
    <main>
        <div class="hp">
            <div class="breadcrumb">Sinh viên &nbsp; / &nbsp; <b>Học phí</b></div>
            <div class="page-heading">
                <div>
                    <h1>Học phí và thanh toán</h1>
                    @if ($semester)<p class="subtitle">{{ $semester->displayName() }}</p>@endif
                </div>
            </div>
            @if (session('success'))<p class="flash" role="status">{{ session('success') }}</p>@endif
            @if (session('notice'))<p class="hp-note" role="status">{{ session('notice') }}</p>@endif
            @if ($errors->any())<div class="flash flash-error" role="alert">{{ $errors->first() }}</div>@endif
            @if (!$enabled)
                <p class="hp-note">Chức năng học phí chưa được cấu hình trên cơ sở dữ liệu này.</p>
            @elseif (empty($bill))
                <section class="panel hp-empty"><h2>Chưa phát sinh học phí</h2><p>Học phí tạm tính sẽ xuất hiện khi bạn đăng ký học phần.</p>
                    <a href="{{ route('sinhvien.dangky') }}">Xem đăng ký học phần →</a></section>
            @else
                @include('hoc-phi.chi-tiet', ['admin' => false])
            @endif
        </div>
    </main>
</div>
  @include('portal.confirm')
</body>
</html>
