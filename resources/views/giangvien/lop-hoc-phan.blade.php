@extends('layouts.giangvien')

@section('title', 'EduManager — Lớp học phần của tôi')

@section('content')
  @isset($group)
    <a class="btn-subtle" href="{{ route('giangvien.lophocphan',['semester_id'=>$group->semester_id]) }}">‹ Lớp học phần của tôi</a>
    <section class="page-heading">
      <div>
        <h1>{{ $group->section_code }} · {{ $group->course->course_name }}</h1>
        <p>{{ $group->semester->displayName() }} · {{ $members->count() }} / {{ $group->capacity }} sinh viên · {{ $group->grade_status }}</p>
        @foreach ($group->schedules as $slot)
          <p>{{ $slot->day_of_week == 8 ? 'Chủ nhật' : 'Thứ '.$slot->day_of_week }} · {{ substr($slot->start_time,0,5) }} – {{ substr($slot->end_time,0,5) }} · {{ $slot->room }}</p>
        @endforeach
      </div>
    </section>
    <div class="roster-actions" role="group" aria-label="Thao tác lớp học phần">
      <a class="btn-save-grade" href="{{ route('giangvien.nhapdiem',['section'=>$group->section_code,'semester_id'=>$group->semester_id]) }}">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4z"/></svg>
        Nhập điểm lớp
      </a>
      <a class="btn-draft" href="{{ route('giangvien.thoikhoabieu',['section'=>$group->section_code,'semester_id'=>$group->semester_id]) }}">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3v4m8-4v4M3 10h18M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"/></svg>
        Lịch giảng dạy
      </a>
      <a class="btn-draft" href="{{ route('giangvien.nhapdiem',['section'=>$group->section_code,'semester_id'=>$group->semester_id,'drafts'=>0]) }}">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 2.6-6.4L3 8m0-5v5h5m4-1v5l3 2"/></svg>
        Lịch sử lưu
      </a>
      <a class="btn-draft" href="{{ route('giangvien.roster',['section'=>$group,'export'=>'csv']) }}">
        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m-5-5 5 5 5-5M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"/></svg>
        Tải danh sách CSV
      </a>
    </div>
    <section style="overflow:auto;background:white;border-radius:14px;padding:18px">
      <h2>Danh sách sinh viên</h2>
      <table style="width:100%;text-align:left">
        <thead><tr><th>STT</th><th>Mã sinh viên</th><th>Họ tên</th><th>Lớp</th></tr></thead>
        <tbody>
          @forelse($members as $member)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $member->student_code }}</td><td>{{ $member->fullname }}</td><td>{{ $member->classname }}</td></tr>
          @empty
            <tr><td colspan="4">Chưa có sinh viên đăng ký.</td></tr>
          @endforelse
        </tbody>
      </table>
    </section>
  @else
  <!-- Breadcrumb với liên kết quay lại Dashboard -->
  <div class="breadcrumb">
    <a href="{{ route('giangvien.dashboard') }}" style="color: inherit; text-decoration: none;">Giảng viên</a>
    &nbsp; / &nbsp;<b>Lớp học phần của tôi</b>
  </div>

  @error('section')
    <div role="alert" class="alert-toast" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;">
      <span>⚠&nbsp; {{ $message }}</span>
      <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;font-size:14px;cursor:pointer;color:inherit;">✕</button>
    </div>
  @enderror

  <!-- Page Heading -->
  <section class="page-heading">
    <div>
      <h1>Lớp học phần của tôi</h1>
      <p class="subtitle">Theo dõi lớp được phân công, lịch học, sĩ số và tiến độ nhập điểm.</p>
    </div>
    <span class="heading-badge">{{ $tongSoLop }} lớp được phân công</span>
  </section>

  <!-- 3 Summary Cards -->
  <section class="summary-row">
    <div class="summary-card">
      <div class="summary-label">Học kỳ đang xem</div>
      <div class="summary-value">{{ $semesterName }}</div>
    </div>
    <div class="summary-card">
      <div class="summary-label">Năm học</div>
      <div class="summary-value">{{ $academicYear }}</div>
    </div>
    <div class="summary-card">
      <div class="summary-label">Lớp cần cập nhật điểm</div>
      <div class="summary-value">{{ $lopCanCapNhatDiem }} lớp</div>
    </div>
  </section>

  <!-- Filter Bar -->
  <form method="GET" action="{{ route('giangvien.lophocphan') }}">
    <section class="filters">
      <div>
        <div class="filter-title">Danh sách lớp được phân công</div>
        <div class="filter-subtitle">Tìm theo mã lớp hoặc tên môn học</div>
      </div>
      <div class="filter-actions">
        <label class="search-box">
          <span>⌕</span>
          <input type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm mã lớp hoặc tên môn" />
        </label>

        <select class="select-filter" name="status" onchange="this.form.submit()" aria-label="Lọc tình trạng nhập điểm">
          @foreach(['Tất cả tình trạng', 'Chưa nhập', 'Đang nhập', 'Đã hoàn tất', 'Chờ duyệt', 'Trả lại', 'Đã duyệt', 'Đã công bố', 'Đã khóa'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
          @endforeach
        </select>
      </div>
    </section>
  </form>

  <!-- Data Table -->
  <section class="table-wrap">
    <table>
      <thead>
        <tr>
          <th class="col-class">MÃ LỚP / MÔN HỌC</th>
          <th class="col-term">HỌC KỲ</th>
          <th class="col-schedule">LỊCH HỌC / PHÒNG</th>
          <th class="col-enrollment">SĨ SỐ</th>
          <th class="col-grade">TÌNH TRẠNG NHẬP ĐIỂM</th>
          <th class="col-action"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($danhSachLop as $lop)
          <tr>
            <td>
              <a class="class-code" href="{{ route('giangvien.roster',$lop['id']) }}">{{ $lop['class_code'] }}</a>
              <div class="class-name">{{ $lop['course_name'] }}</div>
              <div class="class-teacher">{{ $lop['course_meta'] }}</div>
            </td>
            <td>
              <div class="term-name">{{ $lop['term'] }}</div>
              <div class="schedule-room">{{ $lop['year'] }}</div>
            </td>
            <td>
              <a href="{{ route('giangvien.thoikhoabieu', ['section' => $lop['class_code']]) }}"
                 title="Xem lớp {{ $lop['class_code'] }} trên Thời khóa biểu tuần"
                 style="text-decoration: none; color: inherit; display: block;">
                <div class="schedule-day" style="color: #245b8f; font-weight: 500;">{{ $lop['schedule_day'] }} ↗</div>
                <div class="schedule-room">{{ $lop['room'] }}</div>
              </a>
            </td>
            <td class="col-enrollment">
              <button type="button"
                      onclick='openStudentsModal(@json($lop))'
                      title="Xem danh sách sinh viên lớp {{ $lop['class_code'] }}"
                      style="background: none; border: none; padding: 0; text-align: left; cursor: pointer; color: inherit;">
                <div class="enrollment-number" style="color: #245b8f;">{{ $lop['current_enrollment'] }} / {{ $lop['capacity'] }}</div>
                <div class="enrollment-label" style="text-decoration: underline;">Xem danh sách</div>
              </button>
            </td>
            <td>
              <a href="{{ route('giangvien.nhapdiem', ['section' => $lop['class_code']]) }}"
                 style="text-decoration: none; color: inherit; display: block;"
                 title="Bấm để mở sổ nhập điểm lớp {{ $lop['class_code'] }}">
                <div class="grade-top">
                  <span class="grade-status {{ $lop['status_class'] }}">{{ $lop['grade_status'] }}</span>
                  <span class="grade-count">{{ $lop['grade_text'] }}</span>
                </div>
                <div class="progress-track">
                  <div class="progress-value {{ $lop['status_class'] }}" style="width: {{ $lop['progress_percent'] }}%"></div>
                </div>
              </a>
            </td>
            <td class="col-action" style="white-space: nowrap;">
              <div style="display: inline-flex; align-items: center; gap: 6px;">
                <button type="button"
                        onclick='openStudentsModal(@json($lop))'
                        style="height: 30px; padding: 0 10px; border: 1px solid #d9e1e8; border-radius: 7px; background: #fff; color: #17324d; font-size: 12px; font-weight: 500; cursor: pointer;"
                        title="Xem danh sách sinh viên lớp {{ $lop['class_code'] }}">
                  DS SV
                </button>
                <a href="{{ route('giangvien.nhapdiem', ['section' => $lop['class_code']]) }}"
                   style="height: 30px; padding: 0 10px; border-radius: 7px; background: #e8f1f8; color: #245b8f; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; text-decoration: none;"
                   title="Mở sổ nhập điểm cho lớp {{ $lop['class_code'] }}">
                  Nhập điểm
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 30px; color: #7b8794;">
              Không tìm thấy lớp học phần nào phù hợp.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div class="table-footer">
      <span>Hiển thị {{ $sections->firstItem() ?? 0 }}–{{ $sections->lastItem() ?? 0 }} trong {{ $sections->total() }} lớp</span>
      @if($sections->hasPages())
        @include('portal.pager',['paginator'=>$sections])
      @endif
    </div>
  </section>

  <!-- Scope Note -->
  <div class="scope-note">
    <span class="scope-icon">i</span>
    <span><strong>Phạm vi dữ liệu:</strong> Danh sách này chỉ hiển thị các lớp học phần được phân công cho tài khoản giảng viên hiện tại.</span>
  </div>

  <!-- Modal Xem nhanh Danh sách sinh viên của lớp học phần -->
  <div id="classStudentsModal" class="modal-overlay" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; align-items: center; justify-content: center; padding: 16px;">
    <div class="modal-card" style="width: 100%; max-width: 780px; background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 20px 40px rgba(15,23,42,0.18); overflow: hidden; display: flex; flex-direction: column; max-height: 88vh;">
      <div style="padding: 18px 22px; border-bottom: 1px solid #e5ecf2; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
        <div>
          <h3 id="rosterModalTitle" style="margin: 0; font-size: 17px; color: #17324d;">Danh sách sinh viên</h3>
          <div id="rosterModalMeta" style="margin-top: 4px; font-size: 12.5px; color: #5b6673;"></div>
        </div>
        <button type="button" onclick="closeStudentsModal()" style="background: none; border: none; font-size: 22px; line-height: 1; color: #7b8794; cursor: pointer;">&times;</button>
      </div>

      <div style="padding: 12px 22px; background: #f8fafc; border-bottom: 1px solid #e5ecf2; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
        <input type="search" id="rosterSearchInput" placeholder="Tìm nhanh theo mã SV, họ tên hoặc lớp..."
               oninput="renderRosterRows()"
               style="flex: 1; min-width: 220px; height: 36px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" />
        <span id="rosterCountLabel" style="font-size: 12.5px; font-weight: 600; color: #17324d;"></span>
      </div>

      <div style="overflow-y: auto; flex: 1;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
          <thead>
            <tr style="background: #f4f7fa; text-align: left; color: #5b6673; font-size: 11.5px; text-transform: uppercase;">
              <th style="padding: 10px 16px; width: 52px;">STT</th>
              <th style="padding: 10px 12px;">Mã SV</th>
              <th style="padding: 10px 12px;">Họ và tên</th>
              <th style="padding: 10px 12px;">Lớp / Ngành</th>
              <th style="padding: 10px 12px;">Email</th>
              <th style="padding: 10px 16px; text-align: right;">Điểm tổng kết</th>
            </tr>
          </thead>
          <tbody id="rosterTableBody"></tbody>
        </table>
      </div>

      <div style="padding: 14px 22px; border-top: 1px solid #e5ecf2; background: #f8fafc; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
        <a id="rosterExportCsvBtn" href="#" style="height: 36px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #17324d; font-size: 12.5px; font-weight: 600; display: inline-flex; align-items: center; text-decoration: none;">
          ↓ Xuất bảng điểm (CSV)
        </a>
        <div style="display: flex; gap: 8px;">
          <button type="button" onclick="closeStudentsModal()" style="height: 36px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; font-size: 12.5px; font-weight: 600; cursor: pointer;">
            Đóng
          </button>
          <a id="rosterOpenGradeBtn" href="#" style="height: 36px; padding: 0 16px; border-radius: 8px; background: #245b8f; color: #fff; font-size: 12.5px; font-weight: 600; display: inline-flex; align-items: center; text-decoration: none;">
            Mở sổ nhập điểm →
          </a>
        </div>
      </div>
    </div>
  </div>
  @endisset
@endsection

@push('scripts')
<script>
  let activeRosterClass = null;

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str ?? '';
    return div.innerHTML;
  }

  function openStudentsModal(lop) {
    activeRosterClass = lop;
    document.getElementById('rosterModalTitle').textContent = 'Danh sách sinh viên · ' + lop.class_code + ' (' + lop.course_name + ')';
    document.getElementById('rosterModalMeta').textContent =
      lop.current_enrollment + ' / ' + lop.capacity + ' sinh viên · ' + lop.schedule_day + ' · ' + lop.room;
    document.getElementById('rosterSearchInput').value = '';
    const gradeUrl = "{{ route('giangvien.nhapdiem') }}?section=" + encodeURIComponent(lop.class_code);
    document.getElementById('rosterOpenGradeBtn').href = gradeUrl;
    document.getElementById('rosterExportCsvBtn').href = gradeUrl + '&export=csv';
    renderRosterRows();
    document.getElementById('classStudentsModal').style.display = 'flex';
  }

  function closeStudentsModal() {
    document.getElementById('classStudentsModal').style.display = 'none';
  }

  function renderRosterRows() {
    if (!activeRosterClass) return;
    const kw = document.getElementById('rosterSearchInput').value.trim().toLowerCase();
    const list = (activeRosterClass.students_list || []).filter(sv => {
      if (!kw) return true;
      return (sv.student_code || '').toLowerCase().includes(kw)
        || (sv.fullname || '').toLowerCase().includes(kw)
        || (sv.class_major || '').toLowerCase().includes(kw);
    });

    document.getElementById('rosterCountLabel').textContent = 'Hiển thị ' + list.length + ' / ' + (activeRosterClass.students_list || []).length + ' sinh viên';
    const tbody = document.getElementById('rosterTableBody');

    if (!list.length) {
      tbody.innerHTML = '<tr><td colspan="6" style="padding: 28px; text-align: center; color: #7b8794;">Chưa có sinh viên nào phù hợp.</td></tr>';
      return;
    }

    tbody.innerHTML = list.map(sv => `
      <tr style="border-top: 1px solid #eef2f6;">
        <td style="padding: 10px 16px; color: #687583;">${escapeHtml(sv.stt)}</td>
        <td style="padding: 10px 12px; font-weight: 600; color: #17324d;">${escapeHtml(sv.student_code)}</td>
        <td style="padding: 10px 12px; font-weight: 500; color: #17324d;">${escapeHtml(sv.fullname)}</td>
        <td style="padding: 10px 12px; color: #5b6673;">${escapeHtml(sv.class_major)}</td>
        <td style="padding: 10px 12px; color: #5b6673;">${escapeHtml(sv.email)}</td>
        <td style="padding: 10px 16px; text-align: right; font-weight: 600; color: ${sv.has_full_score ? '#15803d' : '#94a3b8'};">${escapeHtml(sv.score_summary)}</td>
      </tr>
    `).join('');
  }

  window.addEventListener('click', function (e) {
    const modal = document.getElementById('classStudentsModal');
    if (e.target === modal) {
      closeStudentsModal();
    }
  });
</script>
@endpush
