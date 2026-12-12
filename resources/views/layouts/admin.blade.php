<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'EduManager — Không gian Quản trị')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/edumanager.css') }}" />
  @stack('styles')
</head>
<body>
  <div class="app">
    <!-- Topbar (Header 72px) -->
    <header class="topbar">
      <a href="{{ route('admin.hocky') }}" class="brand">
        <span class="brand-mark">E</span>
        <span>EduManager</span>
      </a>

      <div class="top-actions">
        <select class="term-select" aria-label="Học kỳ">
          <option selected>Học kỳ 1 · 2026–2027</option>
          <option>Học kỳ 2 · 2026–2027</option>
        </select>
        <button class="icon-button" aria-label="Trợ giúp" title="Trợ giúp">?</button>
        <a href="javascript:void(0)" class="icon-button notification-button" aria-label="Thông báo" title="Thông báo">
          ♧<span class="notification-dot"></span>
        </a>
        <div class="profile">
          <div class="avatar">{{ $userInitials ?? 'TH' }}</div>
          <div class="profile-info">
            <div class="profile-name">{{ $userName ?? 'Trần Thu Hà' }}</div>
            <span class="profile-id">{{ $userRoleLabel ?? 'Phòng Đào tạo · Quản trị viên' }}</span>
          </div>
        </div>
        <a href="{{ route('logout') }}" class="icon-button" aria-label="Đăng xuất" title="Đăng xuất" style="text-decoration: none; color: #dc2626; font-size: 15px;">
          ⎋
        </a>
      </div>
    </header>

    <div class="layout">
      <!-- Sidebar (248px) -->
      <aside class="sidebar">
        <div>
          <div class="side-label">Không gian quản trị</div>
          <nav class="nav" aria-label="Điều hướng quản trị">
            <a class="{{ request()->is('admin/dashboard*') ? 'active' : '' }}" href="javascript:void(0)" title="Tổng quan">
              <span class="nav-icon">⌂</span>Tổng quan
            </a>
            <a class="{{ request()->is('admin/nguoi-dung*') ? 'active' : '' }}" href="javascript:void(0)" title="Người dùng">
              <span class="nav-icon">♙</span>Người dùng
            </a>
            <a class="{{ request()->is('admin/ho-so*') ? 'active' : '' }}" href="{{ route('admin.hoso') }}">
              <span class="nav-icon">▣</span>Hồ sơ
            </a>
            <a class="{{ request()->is('admin/mon-hoc*') ? 'active' : '' }}" href="javascript:void(0)" title="Môn học">
              <span class="nav-icon">▤</span>Môn học
            </a>
            <a class="{{ request()->is('admin/hoc-ky*') ? 'active' : '' }}" href="{{ route('admin.hocky') }}">
              <span class="nav-icon">◷</span>Học kỳ
            </a>
            <a class="{{ request()->is('admin/lop-hoc-phan*') ? 'active' : '' }}" href="{{ route('admin.lophocphan') }}">
              <span class="nav-icon">▦</span>Lớp học phần
            </a>
            <a class="{{ request()->is('admin/dot-dang-ky*') ? 'active' : '' }}" href="javascript:void(0)" title="Đợt đăng ký">
              <span class="nav-icon">◫</span>Đợt đăng ký
            </a>
            <a class="{{ request()->is('admin/thong-bao*') ? 'active' : '' }}" href="{{ route('admin.thongbao') }}">
              <span class="nav-icon">◉</span>Thông báo
            </a>
          </nav>
        </div>

        <div class="sidebar-note">
          @section('sidebar_note')
          <strong>Danh mục học kỳ</strong>
          <p>Quản lý mã, thời gian và trạng thái của từng học kỳ.</p>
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
</body>
</html>
