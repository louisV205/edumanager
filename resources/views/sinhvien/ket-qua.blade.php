<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduManager — Kết quả học tập</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #f4f7fa; color: #1f2937; font: 14px/1.5 "Be Vietnam Pro", Arial, sans-serif; }
  button, input, select { font: inherit; }
  button { cursor: pointer; }
  .app { min-height: 100vh; }
  .topbar { height: 72px; padding: 0 32px; display: flex; align-items: center; justify-content: space-between; background: #fff; border-bottom: 1px solid #d9e1e8; }
  .brand, .top-actions, .profile { display: flex; align-items: center; }
  .brand { gap: 12px; color: #17324d; font-size: 20px; font-weight: 700; text-decoration: none; }
  .brand-mark { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: #245b8f; color: #fff; font-size: 17px; }
  .top-actions { gap: 16px; }
  .term-select, .icon-button, .select-filter, .export-button { border: 1px solid #d9e1e8; background: #fff; border-radius: 8px; }
  .term-select { padding: 9px 12px; color: #17324d; font-size: 12px; }
  .icon-button { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; color: #5b6673; text-decoration: none; }
  .notification-button { position: relative; }
  .notification-dot { position: absolute; top: 7px; right: 7px; width: 7px; height: 7px; border: 1px solid #fff; border-radius: 50%; background: #e26a5c; }
  .profile { gap: 9px; text-decoration: none; }
  .avatar { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #d5e7f2; color: #245b8f; font-size: 13px; font-weight: 700; }
  .profile-name { color: #17324d; font-size: 12px; font-weight: 600; }
  .profile-id { display: block; color: #5b6673; font-size: 10px; font-weight: 400; }
  .layout { display: flex; min-height: calc(100vh - 72px); }
  .sidebar { width: 248px; flex: 0 0 248px; padding: 26px 16px; background: #fff; border-right: 1px solid #d9e1e8; }
  .side-label { margin: 10px 0 12px; padding: 0 12px; color: #83909c; font-size: 11px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }
  .nav { display: flex; flex-direction: column; gap: 5px; }
  .nav a { min-height: 44px; padding: 0 12px; display: flex; align-items: center; gap: 12px; border-radius: 9px; color: #526170; text-decoration: none; font-size: 13px; }
  .nav-icon { width: 20px; color: #71808e; text-align: center; }
  .nav a.active { background: #e8f1f8; color: #245b8f; font-weight: 600; }
  .nav a.active .nav-icon { color: #245b8f; }
  .sidebar-note { margin: 30px 4px 0; padding: 15px; border: 1px solid #d8e9e8; border-radius: 12px; background: #f5fbfa; }
  .sidebar-note strong { color: #17324d; font-size: 12px; }
  .sidebar-note p { margin: 6px 0 0; color: #5b6673; font-size: 11px; line-height: 1.6; }
  main { width: 1192px; min-width: 0; flex: 1; margin: 0 auto; padding: 30px 36px 42px; }
  .breadcrumb { margin-bottom: 13px; color: #7a8794; font-size: 12px; }
  .breadcrumb b { color: #245b8f; font-weight: 500; }
  .page-heading, .filter-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
  .page-heading { align-items: flex-start; margin-bottom: 21px; }
  h1 { margin: 0; color: #17324d; font-size: 30px; line-height: 1.25; }
  .subtitle { margin: 7px 0 0; color: #5b6673; font-size: 14px; }
  .semester-badge { padding: 7px 12px; border-radius: 20px; background: #e8f1f8; color: #245b8f; font-size: 11px; font-weight: 600; white-space: nowrap; }
  .overview { display: flex; gap: 14px; margin-bottom: 18px; }
  .overview-card { flex: 1; min-width: 0; padding: 15px 17px; display: flex; align-items: center; gap: 13px; border: 1px solid #d9e1e8; border-radius: 12px; background: #fff; }
  .overview-icon { width: 38px; height: 38px; flex: 0 0 38px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: #e8f1f8; color: #245b8f; }
  .overview-icon.teal { background: #e8f6f4; color: #168c8c; }
  .overview-icon.gold { background: #fff5e8; color: #b8782f; }
  .overview-value { color: #17324d; font-size: 20px; font-weight: 700; }
  .overview-label { margin-top: 3px; color: #687583; font-size: 11px; }
  .filter-bar { padding: 14px 16px; border: 1px solid #d9e1e8; border-radius: 12px 12px 0 0; background: #fff; }
  .filter-title { color: #17324d; font-size: 14px; font-weight: 600; }
  .filter-caption { margin-top: 2px; color: #7b8794; font-size: 10px; }
  .filter-actions { display: flex; align-items: center; gap: 9px; }
  .search-box { width: 220px; height: 36px; padding: 0 10px; display: flex; align-items: center; gap: 8px; border: 1px solid #d9e1e8; border-radius: 8px; color: #83909c; }
  .search-box input { width: 100%; min-width: 0; border: 0; outline: 0; background: transparent; font-size: 11px; }
  .select-filter { height: 36px; min-width: 166px; padding: 0 10px; color: #526170; font-size: 11px; }
  .export-button { height: 36px; padding: 0 12px; color: #245b8f; font-size: 11px; font-weight: 600; white-space: nowrap; }
  .table-wrap { overflow: hidden; border: 1px solid #d9e1e8; border-top: 0; border-radius: 0 0 12px 12px; background: #fff; }
  table { width: 100%; border-collapse: collapse; table-layout: fixed; }
  thead { background: #f8fafc; }
  th { height: 48px; padding: 0 10px; border-bottom: 1px solid #e6edf2; color: #687583; font-size: 10px; font-weight: 600; text-align: left; }
  td { height: 74px; padding: 10px; border-bottom: 1px solid #edf1f4; color: #526170; font-size: 11px; vertical-align: middle; }
  tbody tr:last-child td { border-bottom: 0; }
  th:first-child, td:first-child { padding-left: 18px; }
  .col-course { width: 24%; }
  .col-credit { width: 7%; text-align: center; }
  .col-score { width: 8%; text-align: center; }
  .col-total, .col-scale { width: 9%; text-align: center; }
  .col-letter { width: 8%; text-align: center; }
  .col-result { width: 11%; }
  .col-credit, .col-score, .col-total, .col-scale, .col-letter { text-align: center; }
  .course-name { color: #17324d; font-size: 12px; font-weight: 600; }
  .course-meta { margin-top: 4px; color: #7b8794; font-size: 9px; }
  .score { color: #17324d; font-size: 12px; font-weight: 600; }
  .score-muted { color: #8895a0; font-size: 10px; }
  .grade-letter { padding: 4px 7px; border-radius: 6px; background: #e8f1f8; color: #245b8f; font-size: 10px; font-weight: 700; }
  .result-pass { padding: 5px 10px; border-radius: 20px; background: #e9f7f0; color: #16805f; font-size: 10px; font-weight: 600; white-space: nowrap; }
  .result-pending { background: #fff5e8; color: #a56a23; }
  .table-footer { padding: 12px 17px; border-top: 1px solid #edf1f4; color: #7b8794; font-size: 10px; }
  .summary-section { margin-top: 18px; overflow: hidden; border: 1px solid #d9e1e8; border-radius: 12px; background: #fff; }
  .summary-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
  .summary-heading { padding: 15px 18px; background: #f8fafc; border-bottom: 1px solid #e6edf2; }
  .summary-title { margin: 0; color: #17324d; font-size: 14px; font-weight: 600; }
  .summary-caption { margin-top: 4px; color: #617386; font-size: 11px; line-height: 1.5; }
  .summary-table { table-layout: auto; }
  .summary-table :is(th, td) { height: 40px; padding: 9px 18px; border-bottom: 1px solid #edf1f4; font-size: 12px; }
  .summary-table th { color: #526170; font-weight: 400; }
  .summary-table td { color: #17324d; text-align: right; font-variant-numeric: tabular-nums; font-weight: 600; white-space: nowrap; }
  .summary-table tr:last-child :is(th, td) { border-bottom: 0; }
  .summary-table tr:last-child td { color: #087571; }
  @media (max-width: 980px) {
    .summary-grid { grid-template-columns: minmax(0, 1fr); gap: 0; }
  }
  .notice { margin-top: 16px; padding: 12px 14px; display: flex; align-items: flex-start; gap: 10px; border: 1px solid #d8e9e8; border-radius: 10px; background: #f5fbfa; color: #526170; font-size: 10px; }
  .notice-icon { width: 18px; height: 18px; flex: 0 0 18px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #168c8c; color: #fff; font-weight: 700; }
  .notice strong { color: #17324d; }
  .data-note { margin: 11px 2px 0; color: #8995a0; font-size: 10px; text-align: right; }
    .result-fail { color: #8f2828; background: #faecea; }
</style>
  <link rel="stylesheet" href="{{ asset('css/student-ui.css') }}">
  <script src="{{ asset('js/student-ui.js') }}" defer></script>
</head>
<body class="student-portal student-ket-qua">
  <div class="app">
    <header class="topbar">
      <a href="{{ route('sinhvien.dashboard') }}" class="brand"><span class="brand-mark">E</span> EduManager</a>
      <div class="top-actions">
        <form method="GET" action="{{ route('sinhvien.ketqua') }}">
          <select class="term-select" name="semester_id" aria-label="Học kỳ" onchange="this.form.submit()">
            @forelse ($semesters as $option)
              <option value="{{ $option->id }}" @selected($semester?->is($option))>{{ $option->displayName() }}</option>
            @empty
              <option>Chưa có học kỳ</option>
            @endforelse
          </select>
        </form>

        <a href="{{ route('sinhvien.thongbao') }}" class="icon-button notification-button" aria-label="Thông báo">◉@if (auth()->user()->hasUnreadNotifications())<span class="notification-dot"></span>@endif</a>
        <a href="{{ route('sinhvien.hoso') }}" class="profile"><div class="avatar">{{ mb_substr($student->fullname, 0, 1) }}</div><div class="profile-name">{{ $student->fullname }}<span class="profile-id">Sinh viên · {{ $student->student_code }}</span></div></a>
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
          <a href="{{ route('sinhvien.dangky') }}"><span class="nav-icon">▤</span>Đăng ký học phần</a>
          <a href="{{ route('sinhvien.thoikhoabieu') }}"><span class="nav-icon">▦</span>Thời khóa biểu</a>
          <a class="active" href="{{ route('sinhvien.ketqua') }}" aria-current="page"><span class="nav-icon">◷</span>Kết quả học tập</a>
          <a href="{{ route('sinhvien.thongbao') }}"><span class="nav-icon">◉</span>Thông báo</a>
          <a href="{{ route('sinhvien.hocphi') }}"><span class="nav-icon">₫</span>Học phí &amp; thanh toán</a>
        </nav>
        <div class="sidebar-note"><strong>Tra cứu điểm</strong><p>Kết quả được cập nhật theo học kỳ sau khi Phòng Đào tạo công bố điểm.</p></div>
      </aside>
      <main>
        @php
          $termLabel = $semester?->displayName() ?? 'Chưa có học kỳ';
          $formatScore = fn ($score) => $score === null ? '—' : number_format($score, 2, ',', '');
        @endphp
        <div class="breadcrumb">Sinh viên&nbsp; / &nbsp;<b>Kết quả học tập</b></div>
        <section class="page-heading">
          <div><h1>Kết quả học tập</h1><p class="subtitle">Theo dõi điểm các học phần trong học kỳ đã chọn.</p></div>
          <span class="semester-badge">{{ $termLabel }}</span>
        </section>
        <section class="overview">
          <div class="overview-card"><span class="overview-icon">▤</span><div><div class="overview-value">{{ $registered->count() }}</div><div class="overview-label">Học phần trong học kỳ</div></div></div>
          <div class="overview-card"><span class="overview-icon teal">◫</span><div><div class="overview-value">{{ $term['registered'] }}</div><div class="overview-label">Tín chỉ đăng ký học kỳ này</div></div></div>
          <div class="overview-card"><span class="overview-icon gold">◷</span><div><div class="overview-value">{{ $grades->count() }} / {{ $registered->count() }}</div><div class="overview-label">Học phần đã công bố điểm</div></div></div>
        </section>
        <section class="filter-bar">
          <div><div class="filter-title">Bảng điểm học kỳ</div><div class="filter-caption">Chỉ hiện điểm đã được Phòng Đào tạo công bố.</div></div>
          <form method="GET" action="{{ route('sinhvien.ketqua') }}" class="filter-actions">
            <input type="hidden" name="semester_id" value="{{ $semester?->id }}">
            <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="q" value="{{ $query }}" aria-label="Tìm mã hoặc tên học phần" placeholder="Tìm mã hoặc tên học phần"></label>
            <button class="export-button" type="submit">Tìm kiếm</button>
            @if ($publishedSections->isNotEmpty())
              <a class="student-action" href="{{ route('sinhvien.ketqua', ['semester_id' => $semester?->id, 'q' => $query, 'export' => 'csv']) }}">Tải bảng điểm CSV</a>
            @else
              <button type="button" class="student-action" disabled>Tải bảng điểm CSV</button>
            @endif
          </form>
        </section>
        <section class="table-wrap">
          <table>
            <thead>
              <tr>
                <th class="col-course" scope="col">MÔN HỌC / LỚP HỌC PHẦN</th>
                <th class="col-credit" scope="col">TÍN CHỈ</th>
                <th class="col-score" scope="col">CHUYÊN CẦN</th>
                <th class="col-score" scope="col">GIỮA KỲ</th>
                <th class="col-score" scope="col">CUỐI KỲ</th>
                <th class="col-total" scope="col">TỔNG KẾT</th>
                <th class="col-scale" scope="col">THANG ĐIỂM 4</th>
                <th class="col-letter" scope="col">ĐIỂM CHỮ</th>
                <th class="col-result" scope="col">KẾT QUẢ</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($sections as $section)
                @php $grade = $grades->get($section->id); @endphp
                <tr>
                  <td><div class="course-name">{{ $section->course?->course_name }}</div><div class="course-meta">{{ $section->section_code }} · {{ $section->lecturer?->fullname ?? 'Chưa phân công' }}</div></td>
                  <td class="col-credit">{{ $section->course?->credits ?? 0 }}</td>
                  @if ($grade)
                    <td class="col-score"><span class="score">{{ $formatScore($grade->attendance_score) }}</span></td>
                    <td class="col-score"><span class="score">{{ $formatScore($grade->midterm_score) }}</span></td>
                    <td class="col-score"><span class="score">{{ $formatScore($grade->final_exam_score) }}</span></td>
                    <td class="col-total"><span class="score">{{ $formatScore($grade->final_score) }}</span></td>
                    <td class="col-scale"><span class="score">{{ $formatScore($grade->gpa_score) }}</span></td>
                    <td class="col-letter"><span class="grade-letter">{{ $grade->letter_grade ?? '—' }}</span></td>
                    <td><span @class(['result-pass', 'result-fail' => !$grade->passed()])>{{ $grade->passed() ? 'Đạt' : 'Không đạt' }}</span></td>
                  @else
                    <td class="col-score"><span class="score-muted">—</span></td>
                    <td class="col-score"><span class="score-muted">—</span></td>
                    <td class="col-score"><span class="score-muted">—</span></td>
                    <td class="col-total"><span class="score-muted">—</span></td>
                    <td class="col-scale"><span class="score-muted">—</span></td>
                    <td class="col-letter"><span class="score-muted">—</span></td>
                    <td><span class="result-pass result-pending">Chưa công bố</span></td>
                  @endif
                </tr>
              @empty
                <tr><td colspan="9">Không có học phần phù hợp.</td></tr>
              @endforelse
            </tbody>
          </table>
          <div class="table-footer">Hiển thị {{ $sections->count() }} trên {{ $registered->count() }} học phần</div>
        </section>
        <div class="summary-grid">
          <section class="summary-section" aria-labelledby="term-summary">
            <div class="summary-heading">
              <h2 class="summary-title" id="term-summary">Tổng kết học kỳ</h2>
              <div class="summary-caption">{{ $term['published'] ? 'Điểm trung bình tính theo tín chỉ của các môn đã có điểm.' : 'Chưa có điểm công bố để tính trung bình và xếp loại.' }}</div>
            </div>
            <table class="summary-table" aria-labelledby="term-summary">
              <tbody>
                <tr><th scope="row">Điểm trung bình học kỳ (hệ 10)</th><td>{{ $formatScore($term['average10']) }}</td></tr>
                <tr><th scope="row">Điểm trung bình học kỳ (hệ 4) · GPA</th><td>{{ $formatScore($term['average4']) }}</td></tr>
                <tr><th scope="row">Tín chỉ đã đăng ký trong kỳ</th><td>{{ $term['registered'] }}</td></tr>
                <tr><th scope="row">Tín chỉ đã công bố điểm</th><td>{{ $term['published'] }}</td></tr>
                <tr><th scope="row">Tổng số tín chỉ đạt trong kỳ</th><td>{{ $passedCredits }}</td></tr>
                <tr><th scope="row">Xếp loại học lực học kỳ</th><td>{{ $term['classification'] ?? '—' }}</td></tr>
              </tbody>
            </table>
          </section>
          <section class="summary-section" aria-labelledby="cumulative-summary">
            <div class="summary-heading">
              <h2 class="summary-title" id="cumulative-summary">Kết quả tích lũy</h2>
              <div class="summary-caption">Tính đến kỳ đã chọn. Mỗi môn chỉ tích lũy một lần.</div>
            </div>
            <table class="summary-table" aria-labelledby="cumulative-summary">
              <tbody>
                <tr><th scope="row">Điểm trung bình tích lũy (hệ 10)</th><td>{{ $formatScore($cumulative['average10']) }}</td></tr>
                <tr><th scope="row">Điểm trung bình tích lũy (hệ 4) · CPA</th><td>{{ $formatScore($cumulative['average4']) }}</td></tr>
                <tr><th scope="row">Tổng số tín chỉ đã đăng ký</th><td>{{ $cumulative['registered'] }}</td></tr>
                <tr><th scope="row">Tổng số tín chỉ tích lũy</th><td>{{ $cumulative['passed'] }}</td></tr>
                <tr><th scope="row">Tổng số tín chỉ nợ</th><td>{{ $cumulative['debt'] }}</td></tr>
                <tr><th scope="row">Xếp loại học lực tích lũy</th><td>{{ $cumulative['classification'] ?? '—' }}</td></tr>
              </tbody>
            </table>
          </section>
        </div>
      </main>
    </div>
  </div>
  @include('sinhvien.dialogs')
</body>
</html>
