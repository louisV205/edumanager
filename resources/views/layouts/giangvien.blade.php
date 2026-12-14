<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'EduManager — Cổng Giảng Viên')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/edumanager.css') }}" />
  @stack('styles')
<link rel="stylesheet" href="{{ asset('css/portal.css') }}"></head>
<body>
  <div class="app">
    <!-- Topbar (Header 72px) -->
    <header class="topbar">
      <a href="{{ url('/giang-vien/dashboard') }}" class="brand">
        <span class="brand-mark">E</span>
        <span>EduManager</span>
      </a>

      <div class="top-actions">
        <form method="GET" action="{{ url()->current() }}" style="margin:0;">
          @foreach(request()->only(['keyword', 'status', 'status_filter', 'tab', 'week']) as $qKey => $qVal)
            @if(is_scalar($qVal) && (string) $qVal !== '')
              <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}" />
            @endif
          @endforeach
          <select name="semester_id" class="term-select" aria-label="Học kỳ" onchange="this.form.submit()">
            @if(isset($semesters) && count($semesters) > 0)
              @foreach($semesters as $sem)
                <option value="{{ $sem->id }}" {{ isset($activeSemester) && $activeSemester->id === $sem->id ? 'selected' : '' }}>
                  {{ preg_match('/\d{4}/', (string) $sem->semester_name) ? $sem->semester_name : ($sem->semester_name . ' · ' . $sem->academic_year) }}
                </option>
              @endforeach
            @else
              <option selected>{{ $semesterBadge ?? 'Chưa có học kỳ' }}</option>
            @endif
          </select>
        </form>
        <a href="{{ url('/giang-vien/thong-bao') }}" class="icon-button notification-button" aria-label="Thông báo" title="Thông báo">
          ◉@if(($unreadNoticeCount ?? 0) > 0)<span class="notification-dot"></span>@endif
        </a>
        <a href="{{ url('/giang-vien/ho-so') }}" class="profile" style="text-decoration: none; color: inherit; cursor: pointer;">
          <div class="avatar">{{ $userInitials ?? '' }}</div>
          <div class="profile-info">
            <div class="profile-name">{{ $userName ?? auth()->user()->name }}</div>
            <span class="profile-id">Giảng viên · {{ $userCode ?? auth()->user()->username }}</span>
          </div>
        </a>
        <form method="post" style="margin: 0;" action="{{ route('logout') }}" data-heading="Đăng xuất khỏi tài khoản?" data-confirm="Bạn sẽ quay về trang đăng nhập của EduManager." data-symbol="logout" data-cancel="Ở lại">
          @csrf
          <button type="submit" aria-label="Đăng xuất" style="height: 36px; padding: 0 14px; border: 1px solid #d9e1e8; border-radius: 9px; background: #fff; color: #17324d; font-family: inherit; font-size: 12px; font-weight: 600; cursor: pointer;">
            Đăng xuất
          </button>
        </form>
      </div>
    </header>

    <div class="layout">
      <!-- Sidebar (248px) -->
      <aside class="sidebar">
        <div>
          <div class="side-label">Không gian giảng viên</div>
          <nav class="nav" aria-label="Điều hướng giảng viên">
            <a class="{{ request()->is('giang-vien/dashboard*') ? 'active' : '' }}" href="{{ url('/giang-vien/dashboard') }}">
              <span class="nav-icon">⌂</span>Tổng quan
            </a>
            <a class="{{ request()->is('giang-vien/lop-hoc-phan*') ? 'active' : '' }}" href="{{ url('/giang-vien/lop-hoc-phan') }}">
              <span class="nav-icon">▤</span>Lớp học phần của tôi
            </a>
            <a class="{{ request()->is('giang-vien/thoi-khoa-bieu*') ? 'active' : '' }}" href="{{ url('/giang-vien/thoi-khoa-bieu') }}">
              <span class="nav-icon">▦</span>Thời khóa biểu
            </a>
            <a class="{{ request()->is('giang-vien/nhap-diem*') ? 'active' : '' }}" href="{{ url('/giang-vien/nhap-diem') }}">
              <span class="nav-icon">✓</span>Nhập điểm
            </a>
            <a class="{{ request()->is('giang-vien/thong-bao*') ? 'active' : '' }}" href="{{ url('/giang-vien/thong-bao') }}">
              <span class="nav-icon">◉</span>
              <span style="flex: 1;">Thông báo</span>
              @if(($unreadNoticeCount ?? 0) > 0)
                <span class="sidebar-unread-badge" style="min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px; background: #e26a5c; color: #fff; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">{{ $unreadNoticeCount }}</span>
              @endif
            </a>
            <a class="{{ request()->is('giang-vien/ho-so*') ? 'active' : '' }}" href="{{ url('/giang-vien/ho-so') }}">
              <span class="nav-icon">●</span>Hồ sơ cá nhân
            </a>
          </nav>
        </div>

        <div class="sidebar-note">
          @section('sidebar_note')
          <strong>Hỗ trợ giảng viên</strong>
          <p>Dashboard chỉ hiển thị các lớp học phần được phân công cho bạn.</p>
          @show
        </div>
      </aside>

      <!-- Main Content Area -->
      <main>
        @yield('content')
      </main>
    </div>
  </div>

  @stack('scripts')
@include('portal.confirm')
</body>
</html>
