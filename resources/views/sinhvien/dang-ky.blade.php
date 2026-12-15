
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduManager — Đăng ký học phần</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; background: #f4f7fa; color: #1f2937; font-family: "Be Vietnam Pro", Arial, sans-serif; font-size: 14px; line-height: 1.55; }
    button, input, select { font: inherit; }
    button { cursor: pointer; }
    .app { min-height: 100vh; }
    .topbar { height: 72px; background: #ffffff; border-bottom: 1px solid #d9e1e8; display: flex; align-items: center; justify-content: space-between; padding: 0 32px; }
    .brand { display:flex; align-items:center; gap:12px; color:#17324d; font-weight:700; font-size:20px; letter-spacing:-.3px; text-decoration:none; }
    .brand-mark { width:36px; height:36px; border-radius:11px; background:#245b8f; display:flex; align-items:center; justify-content:center; color:#fff; font-size:17px; font-weight:700; }
    .top-actions { display:flex; align-items:center; gap:18px; }
    .term-select { border:1px solid #d9e1e8; border-radius:8px; background:#fff; color:#17324d; padding:9px 12px; font-size:13px; font-weight:500; }
    .icon-button { width:38px; height:38px; border:1px solid #d9e1e8; border-radius:10px; color:#5b6673; background:#fff; display:flex; align-items:center; justify-content:center; font-size:17px; }
    .profile { display:flex; align-items:center; gap:10px; padding-left:4px; }
    .avatar { width:36px; height:36px; border-radius:50%; background:#d5e7f2; color:#245b8f; font-weight:700; display:flex; align-items:center; justify-content:center; font-size:13px; }
    .profile-name { font-size:13px; font-weight:600; color:#17324d; }
    .profile-id { display:block; color:#5b6673; font-size:11px; font-weight:400; }
    .layout { display:flex; min-height:calc(100vh - 72px); }
    .sidebar { width:248px; flex:0 0 248px; background:#ffffff; border-right:1px solid #d9e1e8; padding:26px 16px; }
    .side-label { padding:0 12px; color:#83909c; font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; margin:10px 0 12px; }
    .nav { display:flex; flex-direction:column; gap:5px; }
    .nav a { display:flex; align-items:center; gap:12px; min-height:44px; padding:0 12px; color:#526170; text-decoration:none; border-radius:9px; font-size:13px; font-weight:500; }
    .nav a .nav-icon { width:20px; text-align:center; color:#71808e; font-size:16px; }
    .nav a.active { background:#e8f1f8; color:#245b8f; font-weight:600; }
    .nav a.active .nav-icon { color:#245b8f; }
    .sidebar-note { margin:30px 4px 0; padding:15px; border:1px solid #d8e9e8; background:#f5fbfa; border-radius:12px; }
    .sidebar-note strong { color:#17324d; font-size:12px; }
    .sidebar-note p { color:#5b6673; font-size:11px; line-height:1.6; margin:6px 0 0; }
    main { min-width:0; flex:1; padding:32px 36px 48px; width:1192px; margin:0 auto; }
    .breadcrumb { color:#7a8794; font-size:12px; margin-bottom:15px; }
    .breadcrumb b { color:#245b8f; font-weight:500; }
    .page-heading { display:flex; align-items:flex-start; justify-content:space-between; gap:18px; margin-bottom:22px; }
    h1 { color:#17324d; font-size:30px; line-height:1.25; letter-spacing:-.6px; margin:0; font-weight:700; }
    .subtitle { margin:7px 0 0; color:#5b6673; font-size:14px; }
    .outline-button { display:flex; align-items:center; gap:8px; border:1px solid #d9e1e8; color:#245b8f; background:#fff; border-radius:8px; padding:10px 14px; font-size:13px; font-weight:600; white-space:nowrap; text-decoration:none; }
    .period-banner { display:flex; align-items:center; justify-content:space-between; gap:18px; border:1px solid #cfe3e1; background:#e8f6f4; border-radius:12px; padding:15px 18px; margin-bottom:22px; }
    .period-main { display:flex; align-items:center; gap:13px; }
    .period-icon { width:38px; height:38px; flex:0 0 38px; display:flex; align-items:center; justify-content:center; border-radius:10px; color:#168c8c; background:#fff; font-size:18px; }
    .period-title { color:#17324d; font-size:14px; font-weight:600; }
    .period-copy { color:#5b6673; font-size:12px; margin-top:2px; }
    .period-state { border-radius:20px; padding:6px 11px; background:#d7f0eb; color:#16736f; font-size:11px; font-weight:600; white-space:nowrap; }
    .content-grid { display:flex; align-items:flex-start; gap:20px; }
    .left-column, .right-column { min-width:0; display:flex; flex-direction:column; gap:18px; }
    .left-column { flex:1 1 auto; width:0; }
    .right-column { width:310px; flex:0 0 310px; }
    .card { background:#ffffff; border:1px solid #d9e1e8; border-radius:12px; box-shadow:0 8px 24px rgba(23, 50, 77, .06); }
    .card-head { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:18px 20px 14px; }
    .card-title { margin:0; color:#17324d; font-size:16px; line-height:1.4; font-weight:600; }
    .card-subtitle { color:#5b6673; font-size:12px; margin-top:3px; }
    .count-pill { background:#e8f1f8; color:#245b8f; border-radius:20px; padding:5px 10px; font-size:11px; font-weight:600; white-space:nowrap; }
    .filters { display:flex; flex-wrap:wrap; gap:10px; padding:0 20px 16px; }
    .filters .search-wrap { flex:1 1 44%; }
    .filters > select { flex:1 1 25%; }
    .search-wrap { position:relative; }
    .search-wrap span { position:absolute; left:12px; top:9px; color:#8593a1; font-size:15px; }
    .filter-control { height:38px; width:100%; border:1px solid #d9e1e8; border-radius:8px; background:#fff; color:#596675; padding:0 11px; outline:none; font-size:12px; }
    .search-wrap input { padding-left:34px; }
    .table-wrap { overflow:auto; border-top:1px solid #edf1f4; }
    table { border-collapse:collapse; width:100%; min-width:750px; text-align:left; }
    th { background:#f8fafc; color:#6c7885; text-transform:uppercase; letter-spacing:.045em; font-size:10px; font-weight:600; padding:11px 12px; white-space:nowrap; }
    td { border-top:1px solid #edf1f4; padding:13px 12px; vertical-align:middle; font-size:12px; }
    th:first-child, td:first-child { padding-left:20px; }
    th:last-child, td:last-child { padding-right:20px; }
    .course-code { color:#245b8f; font-weight:600; font-size:11px; white-space:nowrap; }
    .course-name { color:#17324d; font-weight:600; font-size:12px; line-height:1.4; min-width:155px; }
    .subcell { display:block; color:#5b6673; font-size:10px; font-weight:400; margin-top:3px; line-height:1.4; }
    .schedule { color:#435261; white-space:nowrap; font-size:11px; }
    .seat-text { color:#435261; font-size:11px; white-space:nowrap; }
    .seatbar { height:4px; width:68px; background:#e8edf1; border-radius:4px; margin-top:5px; overflow:hidden; }
    .seatbar i { display:block; height:100%; background:#168c8c; border-radius:4px; }
    .seatbar i.warn { background:#e39a42; }
    .btn-add { border:0; border-radius:7px; padding:7px 10px; background:#154678; color:#fff; font-size:11px; font-weight:600; white-space:nowrap; }
    .btn-add:hover:not(:disabled) { background:#0d3156; }
    .table-foot { display:flex; justify-content:space-between; color:#73808d; padding:12px 20px; font-size:11px; border-top:1px solid #edf1f4; }
    .summary-card { overflow:hidden; }
    .summary-top { background:#17324d; color:#fff; padding:18px 18px 16px; }
    .summary-top .eyebrow { color:#c4d5e2; font-size:10px; font-weight:500; letter-spacing:.06em; text-transform:uppercase; }
    .summary-top h2 { font-size:16px; margin:4px 0 0; font-weight:600; }
    .credit-total { display:flex; align-items:baseline; gap:6px; margin-top:17px; }
    .credit-total strong { font-size:30px; line-height:1; }
    .credit-total span { color:#d1dee8; font-size:12px; }
    .progress { height:6px; border-radius:6px; background:#456079; margin-top:12px; overflow:hidden; }
    .progress i { display:block; height:100%; width:50%; border-radius:6px; background:#55c2b5; }
    .summary-body { padding:15px 18px 18px; }
    .summary-line { display:flex; justify-content:space-between; gap:10px; padding:8px 0; border-bottom:1px solid #edf1f4; font-size:11px; }
    .summary-line span { color:#5b6673; }
    .summary-line b { color:#17324d; font-weight:600; text-align:right; }
    .selected-title { font-size:13px; font-weight:600; color:#17324d; margin:16px 0 10px; }
    .selected-item { display:flex; justify-content:space-between; gap:9px; padding:9px 0; border-top:1px solid #edf1f4; }
    .selected-item strong { display:block; color:#17324d; font-size:11px; font-weight:600; }
    .selected-item small { color:#5b6673; display:block; font-size:10px; margin-top:2px; }
    .selected-item b { color:#245b8f; font-size:10px; white-space:nowrap; }
    .empty-note { color:#7b8794; font-size:11px; margin:10px 0; }
    .confirm-button { width:100%; border:0; border-radius:8px; background:#168c8c; color:#fff; padding:11px 12px; margin-top:15px; font-size:12px; font-weight:600; }
    .confirm-button:hover { background:#117575; }
    .rules-card { padding:16px 18px; }
    .rules-card h3 { margin:0 0 10px; font-size:13px; color:#17324d; font-weight:600; }
    .rule { display:flex; gap:9px; color:#596675; font-size:11px; line-height:1.5; margin:8px 0; }
    .check { flex:0 0 17px; color:#168c8c; font-weight:700; }
    .alert { background:#fff5e8; color:#85501d; border:1px solid #f0ddc2; padding:10px 11px; border-radius:8px; font-size:10px; line-height:1.55; margin-top:13px; }
    .data-note { color:#8995a0; font-size:10px; text-align:right; margin:13px 2px 0; }
    .message { padding:10px 14px; margin:0 0 14px; border-radius:8px; }
    .message.success { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px 14px; background:#e8f6ee; color:#176347; }
    .message.error, .period-state.closed { background:#fff2ee; color:#9a3d27; }
    .btn-add:disabled { cursor:default; background:#475569; color:#fff; opacity:1; }
    .btn-add.is-registered:disabled { background:#0f6b5b; color:#fff; }
    .btn-add.is-taken:disabled { background:#334155; color:#fff; }
    .btn-cancel { border:1px solid #e3c6c0; border-radius:7px; background:#fff; color:#9a3d27; padding:5px 9px; }
    .pagination-links { display:flex; gap:12px; }
  </style>
  <link rel="stylesheet" href="{{ asset('css/student-ui.css') }}">
  <script src="{{ asset('js/student-ui.js') }}" defer></script>
<link rel="stylesheet" href="{{ asset('css/portal.css') }}"></head>
<body class="student-portal student-dang-ky">
  <div class="app">
    <header class="topbar">
      <a href="{{ route('sinhvien.dashboard') }}" class="brand"><span class="brand-mark">E</span> EduManager</a>
      <div class="top-actions">
        <form method="GET" action="{{ route('sinhvien.dangky') }}">
          <select class="term-select" name="semester_id" aria-label="Học kỳ" onchange="this.form.submit()">
            @forelse ($semesters as $term)
              <option value="{{ $term->id }}" @selected($semester?->is($term))>{{ $term->displayName() }}</option>
            @empty
              <option>Chưa có học kỳ</option>
            @endforelse
          </select>
        </form>

        <a href="{{ route('sinhvien.thongbao') }}" class="icon-button notification-button" aria-label="Thông báo" style="text-decoration:none; cursor:pointer;">◉</a>
        <a href="{{ route('sinhvien.hoso') }}" class="profile" style="text-decoration:none; cursor:pointer;"><div class="avatar">{{ mb_substr($student->fullname, 0, 1) }}</div>
          <div class="profile-name">{{ $student->fullname }}<span class="profile-id">Sinh viên · {{ $student->student_code }}</span></div></a>
        <form method="POST" action="{{ route('logout') }}" data-student-confirm="logout">
          @csrf
          <button type="submit" class="student-action">Đăng xuất</button>
        </form>
      </div>
    </header>
    <div class="layout">
      <aside class="sidebar">
        <div class="side-label">Không gian sinh viên</div>
        <nav class="nav" aria-label="Điều hướng chính">
          <a href="{{ route('sinhvien.dashboard') }}"><span class="nav-icon">⌂</span>Dashboard</a>
          <a class="active" href="{{ route('sinhvien.dangky') }}" aria-current="page"><span class="nav-icon">▤</span>Đăng ký học phần</a>
          <a href="{{ route('sinhvien.thoikhoabieu') }}"><span class="nav-icon">▦</span>Thời khóa biểu</a>
          <a href="{{ route('sinhvien.ketqua') }}"><span class="nav-icon">◷</span>Kết quả học tập</a>
          <a href="{{ route('sinhvien.thongbao') }}"><span class="nav-icon">◉</span>Thông báo</a>
          <a href="{{ route('sinhvien.hocphi') }}"><span class="nav-icon">₫</span>Học phí &amp; thanh toán</a>
        </nav>
        <div class="sidebar-note"><strong>Hỗ trợ đăng ký</strong><p>Kiểm tra thời gian mở đăng ký và lịch học trước khi chọn lớp.</p></div>
      </aside>
      <main>
        <div class="breadcrumb">Sinh viên&nbsp; / &nbsp;<b>Đăng ký học phần</b></div>
        <section class="page-heading">
          <div><h1>Đăng ký học phần</h1><p class="subtitle">Tìm lớp học phần phù hợp và theo dõi các môn đã chọn.</p></div>
          <a href="{{ route('sinhvien.thoikhoabieu', ['semester_id' => $semester?->id]) }}" class="outline-button">▣&nbsp; Xem thời khóa biểu</a>
        </section>

        @if (session('success'))
          <div class="message success">
            <span role="status">{{ session('success') }}</span>
            @if (session('registered_schedule_url'))
              <a class="student-action" href="{{ session('registered_schedule_url') }}">Xem lịch của lớp vừa đăng ký</a>
            @endif
          </div>
        @endif
        @if (session('error') || $errors->any())
          <p class="message error" role="alert">{{ session('error') ?? $errors->first() }}</p>
        @endif

        <section class="period-banner">
          <div class="period-main">
            <div class="period-icon" aria-hidden="true">◷</div>
            <div>
              @unless ($student->canEnroll())<p role="alert">Hồ sơ {{ $student->status }} chỉ được xem thông tin đăng ký.</p>@endunless
              <div class="period-title">{{ $period?->period_name ?? 'Chưa có đợt đăng ký đang mở' }}</div>
              @if ($period)
                <div class="period-copy">Thời gian đăng ký: {{ $period->start_date->format('H:i d/m/Y') }} – {{ $period->end_date->format('H:i d/m/Y') }}</div>
              @endif
            </div>
          </div>
          <span @class(['period-state', 'closed' => !$period])>{{ $period ? 'ĐANG MỞ' : 'ĐÃ ĐÓNG' }}</span>
        </section>

        @if ($options->isNotEmpty())
          <section class="card" style="margin-bottom:18px;padding:16px 20px">
            <h2 class="card-title">Nguyện vọng học lại và cải thiện</h2>
            <p class="card-subtitle">Đơn giá gấp 2 lần tín chỉ thường. Gửi nguyện vọng chưa phải đăng ký học phần.</p>
            @foreach ($options as $option)
              @php $wish = $wishes->get($option->course_id); @endphp
              <div class="selected-item">
                <div><strong>{{ $option->course_code }} · {{ $option->course_name }}</strong>
                  <small>{{ $option->study_type === 'retake' ? 'Học lại' : 'Học cải thiện' }}</small></div>
                @if ($registered->contains('course_id', $option->course_id))
                  <span class="count-pill">Đã đăng ký</span>
                @elseif ($wish?->status === 'opened' && $wish->class_status === 'Đang mở')
                  <a class="outline-button" href="{{ route('sinhvien.dangky', ['semester_id'=>$semester->id,'q'=>$wish->section_code]) }}">Xem lớp {{ $wish->section_code }} →</a>
                @elseif ($wish)
                  <span class="count-pill">{{ ['pending'=>'Đang chờ duyệt','rejected'=>'Đã từ chối','withdrawn'=>'Đã rút','opened'=>'Lớp đã đóng'][$wish->status] }}</span>
                @else
                  <form method="POST" action="{{ route('sinhvien.nguyenvong') }}">
                    @csrf
                    <input type="hidden" name="semester_id" value="{{ $semester->id }}">
                    <input type="hidden" name="course_id" value="{{ $option->course_id }}">
                    <button class="outline-button" type="submit" @disabled(!$student->canEnroll())>Gửi nguyện vọng</button>
                  </form>
                @endif
              </div>
            @endforeach
          </section>
        @endif

        @if ($billed)<p class="card" style="padding:14px">Học phí đã chốt. Liên hệ Phòng Đào tạo để điều chỉnh đăng ký.</p>@endif
        <div class="content-grid">
          <div class="left-column">
            <section class="card">
              <div class="card-head">
                <div><h2 class="card-title">Danh sách lớp học phần</h2><div class="card-subtitle">Các lớp mở trong học kỳ đã chọn</div></div>
                <span class="count-pill">{{ $sections->total() }} lớp</span>
              </div>
              <form class="filters" method="GET" action="{{ route('sinhvien.dangky') }}">
                <input type="hidden" name="semester_id" value="{{ $semester?->id }}">
                <label class="search-wrap"><span aria-hidden="true">⌕</span><input class="filter-control" type="search" name="q" value="{{ $keyword }}" placeholder="Tìm theo mã hoặc tên học phần" aria-label="Tìm lớp học phần"></label>
                <select class="filter-control" name="department" aria-label="Khoa">
                  <option value="">Tất cả khoa</option>
                  @foreach ($departments as $option)
                    <option @selected($department === $option)>{{ $option }}</option>
                  @endforeach
                </select>
                <select class="filter-control" name="credits" aria-label="Số tín chỉ">
                  <option value="">Tất cả số tín chỉ</option>
                  @foreach ($creditOptions as $option)
                    <option value="{{ $option }}" @selected($credits === (int) $option)>{{ $option }} tín chỉ</option>
                  @endforeach
                </select>
                <button class="outline-button" type="submit">Lọc</button>
              </form>
              <div class="table-wrap">
                <table>
                  <thead><tr><th>Mã lớp</th><th>Học phần</th><th>Giảng viên</th><th>Lịch học</th><th>Sĩ số</th><th>TC</th><th>Thao tác</th></tr></thead>
                  <tbody>
                    @forelse ($sections as $section)
                      @php
                        $alreadyRegistered = in_array($section->id, $registeredIds, true);
                        $sameCourse = !$alreadyRegistered && $registered->contains('course_id', $section->course_id);
                        $requested = $section->section_type === 'requested';
                        $eligible = !$requested || $options->has($section->course_id);
                        $full = $section->occupied_count >= $section->capacity;
                      @endphp
                      <tr>
                        <td><span class="course-code">{{ $section->section_code }}</span></td>
                        <td><div class="course-name">{{ $section->course?->course_name }}<span class="subcell">{{ $section->course?->course_code }} · {{ $requested ? 'Nguyện vọng · ×2' : $section->course?->course_type }}</span></div></td>
                        <td>{{ $section->lecturer?->fullname ?? 'Chưa phân công' }}</td>
                        <td class="schedule">
                          @forelse ($section->schedules as $slot)
                            <span class="subcell">{{ $slot->day_of_week_text }} · {{ $slot->start_time }}–{{ $slot->end_time }} · {{ $slot->room }}</span>
                          @empty
                            Chưa xếp lịch
                          @endforelse
                        </td>
                        <td>
                          <span class="seat-text">{{ $section->occupied_count }} / {{ $section->capacity }}</span>
                          <span class="subcell">Còn {{ max(0, $section->capacity - $section->occupied_count) }} chỗ</span>
                          <div class="seatbar" aria-hidden="true"><i @class(['warn' => $full]) style="width:{{ min(100, $section->occupied_count * 100 / max(1, $section->capacity)) }}%"></i></div>
                        </td>
                        <td>{{ $section->course?->credits ?? 0 }}</td>
                        <td>
                          <form method="POST" action="{{ route('sinhvien.dangky.store', $section) }}" data-student-confirm="register"
                                data-course="{{ $section->course?->course_name }}"
                                data-code="{{ $section->section_code }}"
                                data-credits="{{ $section->course?->credits ?? 0 }} tín chỉ{{ $requested ? ' · Đơn giá gấp đôi' : '' }}"
                                data-schedule="{{ $section->schedules->map(fn ($slot) => $slot->day_of_week_text.' · '.substr($slot->start_time, 0, 5).'–'.substr($slot->end_time, 0, 5).' · '.$slot->room)->implode("
") ?: 'Chưa xếp lịch' }}">
                            @csrf
                            <button @class(['btn-add', 'is-registered' => $alreadyRegistered, 'is-taken' => $sameCourse]) type="submit" @disabled(!$student->canEnroll() || !$period || $billed || $sameCourse || !$eligible || $full || $alreadyRegistered || $section->rosterClosed() || in_array($section->id, $gradedIds))>
                              {{ $alreadyRegistered ? 'Đã đăng ký' : ($sameCourse ? 'Đã có lớp' : (!$eligible ? 'Không đủ điều kiện' : ($full ? 'Đã đủ sĩ số' : '＋ Đăng ký'))) }}
                            </button>
                          </form>
                        </td>
                      </tr>
                    @empty
                      <tr><td colspan="7">Không có lớp học phần phù hợp.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
              <div class="table-foot">
                <span>Hiển thị {{ $sections->firstItem() ?? 0 }}–{{ $sections->lastItem() ?? 0 }} trong {{ $sections->total() }} lớp học phần</span>
                @if ($sections->hasPages())
                  @include('portal.pager',['paginator'=>$sections])
                @endif
              </div>
            </section>
          </div>
          <aside class="right-column">
            <section class="card summary-card">
              <div class="summary-top">
                <div class="eyebrow">Tóm tắt đăng ký</div>
                <h2>{{ $semester?->displayName() ?? 'Chưa có học kỳ' }}</h2>
                <div class="credit-total"><strong>{{ $creditTotal }}</strong><span>tín chỉ đã đăng ký</span></div>
                @if ($period?->min_credits > 0)
                  <div class="student-credit-limit">Mục tiêu tối thiểu: {{ $period->min_credits }} tín chỉ</div>
                @endif
                @if ($period?->max_credits > 0)
                  <div class="student-credit-limit">Giới hạn đợt: {{ $period->max_credits }} tín chỉ</div>
                  <progress aria-label="Tín chỉ đã đăng ký so với giới hạn đợt" value="{{ $creditTotal }}" max="{{ $period->max_credits }}"></progress>
                @endif
              </div>
              <div class="summary-body">
                <div class="selected-title">Lớp đã đăng ký <span class="count-pill">{{ $registered->count() }}</span></div>
                @forelse ($registered as $section)
                  <div class="selected-item">
                    <div><strong>{{ $section->section_code }} · {{ $section->course?->course_name }}</strong><small>{{ $section->course?->credits ?? 0 }} tín chỉ</small></div>
                    @if (!$billed && $period && $student->canEnroll() && !$section->rosterClosed() && !in_array($section->id, $gradedIds))
                      <form method="POST" action="{{ route('sinhvien.dangky.destroy', $section) }}" data-student-confirm="cancel"
                            data-course="{{ $section->course?->course_name }}" data-code="{{ $section->section_code }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn-cancel" type="submit" aria-label="Hủy đăng ký lớp {{ $section->section_code }}">Hủy</button>
                      </form>
                    @endif
                  </div>
                @empty
                  <p>Chưa có lớp học phần đã đăng ký.</p>
                @endforelse
                @if (!$period && $registered->isNotEmpty())<p>Chỉ được hủy lớp trong đợt đăng ký đang mở.</p>@endif
              </div>
            </section>
            <section class="card rules-card">
              <h3>Điều kiện đăng ký</h3>
              <div class="rule"><span class="check">✓</span><span>Thời gian đăng ký đang trong đợt mở.</span></div>
              <div class="rule"><span class="check">✓</span><span>Lớp còn chỗ và bạn chưa đăng ký lớp đó.</span></div>
              <div class="rule"><span class="check">✓</span><span>Lịch học không trùng với các lớp đã đăng ký.</span></div>
            </section>
          </aside>
        </div>
      </main>
    </div>
  </div>
  @include('sinhvien.dialogs')
</body>
</html>
