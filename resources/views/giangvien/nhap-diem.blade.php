@extends('layouts.giangvien')

@section('title', 'EduManager — Nhập điểm học phần')

@section('content')
  <!-- Breadcrumb điều hướng -->
  <div class="breadcrumb">
    <a href="{{ route('giangvien.dashboard') }}" style="color: inherit; text-decoration: none;">Giảng viên</a>
    &nbsp; / &nbsp;<b>Nhập điểm</b>
  </div>

  <!-- Page Heading -->
  <section class="page-heading">
    <div>
      <h1>Nhập điểm</h1>
      <p class="subtitle">Nhập và lưu điểm thành phần cho sinh viên trong lớp học phần.</p>
    </div>
    <span class="term-badge">{{ $semesterBadge }}</span>
  </section>

  <!-- Flash Message nếu có thông báo lưu thành công -->
  @if(session('success'))
    <div class="alert-toast success">
      <span>✓&nbsp; {{ session('success') }}</span>
      <button type="button" onclick="this.parentElement.style.display='none'" style="background: none; border: none; font-size: 14px; cursor: pointer; color: inherit;">✕</button>
    </div>
  @endif

  @if($errors->any())
    <p role="alert" class="alert-toast">{{ $errors->first() }}</p>
  @endif
  <section class="class-banner">
    <div>
      <div class="class-banner-label">Lớp đang chọn</div>
      <div class="class-banner-title">{{ $currentClass['name'] ?? $currentClass['code'] }}</div>
      <div class="class-banner-meta">
        <span>{{ $totalStudents }} sinh viên</span>
        <span>•</span>
        <span>{{ $currentClass['room'] ?? 'Chưa có phòng' }}</span>
        <span>•</span>
        <span>{{ $semesterBadge }}</span>
      </div>
    </div>
    <div>
      <select class="class-banner-select" aria-label="Chuyển lớp học phần" onchange="location.href='{{ route('giangvien.nhapdiem') }}?section=' + encodeURIComponent(this.value)">
        @foreach($classList as $c)
          <option value="{{ $c['code'] }}" {{ $selectedCode == $c['code'] ? 'selected' : '' }}>
            {{ $c['name'] }}
          </option>
        @endforeach
      </select>
    </div>
  </section>

  <!-- 4 Metric Cards (Summary Row) -->
  <section class="summary-row" style="grid-template-columns: repeat(4, 1fr);">
    <div class="summary-card">
      <div class="summary-value">{{ $totalStudents }}</div>
      <div class="summary-label">Sinh viên trong lớp</div>
    </div>
    <div class="summary-card">
      <div class="summary-value" style="color: #245b8f;">{{ $gradedStudents }}</div>
      <div class="summary-label">Đã có điểm thành phần</div>
    </div>
    <div class="summary-card">
      <div class="summary-value" style="color: #c9584d;">{{ $missingStudents }}</div>
      <div class="summary-label">Còn thiếu điểm</div>
    </div>
    <div class="summary-card">
      <div class="summary-value">{{ $gradeScale }}</div>
      <div class="summary-label">Thang điểm nhập</div>
    </div>
  </section>

  <!-- Form nhập & lưu điểm -->
  <details style="margin:16px 0;background:white;border:1px solid #d9e1e8;padding:16px;border-radius:12px" @if(request()->hasAny(['history','drafts'])) open @endif>
    <summary style="cursor:pointer;color:#245b8f;font-weight:600">Lịch sử lưu · {{ $selectedCode }}</summary>
    <p style="margin:16px 0"><a href="{{ route('giangvien.nhapdiem',['section'=>$selectedCode,'drafts'=>0]) }}">Tất cả phiên bản</a> · <a href="{{ route('giangvien.nhapdiem',['section'=>$selectedCode,'drafts'=>1]) }}">Bản nháp</a></p>
    @forelse($versions as $version)
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;border-top:1px solid #edf1f6;padding:10px 0">
        <span>{{ ['draft'=>'Bản nháp','finish'=>'Hoàn tất','publish'=>'Công bố'][$version->action] }} #{{ $version->id }} · {{ \Carbon\Carbon::parse($version->created_at)->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}</span>
        @if(!$currentClass['is_locked'] && $version->action==='draft')
          <form method="post" action="{{ route('giangvien.restore',$version->id) }}" data-confirm="Thay điểm hiện tại của cả lớp bằng bản nháp #{{ $version->id }}? Các lần lưu trước vẫn được giữ lại." data-submit="Khôi phục">
            @csrf
            <button class="btn-draft">Khôi phục</button>
          </form>
        @endif
      </div>
    @empty
      <p>Chưa có phiên bản lưu.</p>
    @endforelse
    @include('portal.pager',['paginator'=>$versions])
  </details>
  <form method="POST" action="{{ route('giangvien.nhapdiem.store') }}" id="gradeForm">
    @csrf
    <input type="hidden" name="section_code" value="{{ $selectedCode }}" />

    <!-- Grade Table Card -->
    <div class="grade-table-card">
      <!-- Toolbar: Title & Search Filter -->
      <div class="grade-table-toolbar">
        <div>
          <div class="grade-table-title">Bảng điểm thành phần</div>
          <div class="grade-table-subtitle">Điểm được nhập theo các cột đã cấu hình cho lớp</div>
        </div>
        <div class="grade-table-actions">
          <label class="search-box">
            <span>⌕</span>
            <input type="search" name="keyword" value="{{ $keyword }}" placeholder="Tìm mã SV hoặc họ tên" />
          </label>
          <select class="filter-select" aria-label="Lọc trạng thái điểm">
            <option value="Tất cả sinh viên" {{ $statusFilter === 'Tất cả sinh viên' ? 'selected' : '' }}>Tất cả sinh viên</option>
            <option value="Còn thiếu điểm" {{ $statusFilter === 'Còn thiếu điểm' ? 'selected' : '' }}>Còn thiếu điểm</option>
            <option value="Đã có điểm thành phần" {{ $statusFilter === 'Đã có điểm thành phần' ? 'selected' : '' }}>Đã có điểm thành phần</option>
          </select>
        </div>
      </div>

      <!-- Data Table -->
      <section class="table-wrap" style="border: none; border-radius: 0; margin-bottom: 0;">
        <table>
          <thead>
            <tr>
              <th style="width: 55px; text-align: center;">STT</th>
              <th style="min-width: 200px;">MÃ SINH VIÊN / HỌ TÊN</th>
              <th class="col-score-head" style="width: 110px;">
                CHUYÊN CẦN
                <span class="col-score-sub">0–10</span>
              </th>
              <th class="col-score-head" style="width: 110px;">
                GIỮA KỲ
                <span class="col-score-sub">0–10</span>
              </th>
              <th class="col-score-head" style="width: 110px;">
                CUỐI KỲ
                <span class="col-score-sub">0–10</span>
              </th>
              <th class="col-score-head" style="width: 100px;">
                TỔNG KẾT
                <span class="col-score-sub">Hệ 10 / Chữ</span>
              </th>
              <th style="min-width: 140px;">CẬP NHẬT</th>
            </tr>
          </thead>
          <tbody>
            @forelse($students as $sv)
              <tr>
                <td style="text-align: center; color: #687583; font-weight: 500;">
                  {{ $sv['stt'] }}
                </td>
                <td>
                  <div class="class-code">{{ $sv['student_code'] }}</div>
                  <div class="class-name" style="font-size: 13px;">{{ $sv['student_name'] }}</div>
                </td>
                @foreach(['attendance' => 'Chuyên cần', 'midterm' => 'Giữa kỳ', 'final_exam' => 'Cuối kỳ'] as $field => $label)
                  <td style="text-align:center">
                    <input class="score-input" type="number" min="0" max="10" step="0.01" placeholder="—"
                           aria-label="{{ $label }} · {{ $sv['student_code'] }}"
                           name="grades[{{ $sv['id'] }}][{{ $field }}]"
                           value="{{ old('grades.'.$sv['id'].'.'.$field, $sv[$field]) }}"
                           @disabled($sv['is_locked'] || $currentClass['is_locked'])>
                    @error('grades.'.$sv['id'].'.'.$field)<small role="alert">{{ $message }}</small>@enderror
                  </td>
                @endforeach
                <td style="text-align: center; font-weight: 700; color: #17324d;">
                  {{ $sv['final_score'] ?? '—' }}
                  @if(($sv['letter_grade'] ?? '—') !== '—')
                    <span style="display:inline-block; margin-left:4px; padding:2px 6px; border-radius:5px; background:#e8f1f8; color:#245b8f; font-size:11px;">{{ $sv['letter_grade'] }}</span>
                  @endif
                </td>
                <td>
                  @if($sv['status'] === 'saved')
                    <span class="status-tag saved">{{ $sv['status_text'] }}</span>
                    @if(!empty($sv['status_time']))
                      <span class="status-time">{{ $sv['status_time'] }}</span>
                    @endif
                  @elseif($sv['status'] === 'missing')
                    <span class="status-tag missing">{{ $sv['status_text'] }}</span>
                  @else
                    <span class="status-tag pending">{{ $sv['status_text'] }}</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" style="text-align: center; padding: 30px; color: #7b8794;">
                  Không tìm thấy sinh viên nào theo điều kiện tìm kiếm.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        <div class="table-footer">
          <span>Hiển thị {{ $students->firstItem() ?? 0 }} – {{ $students->lastItem() ?? 0 }} trong {{ $students->total() }} sinh viên</span>
          @if($students->hasPages())
            @include('portal.pager',['paginator'=>$students])
          @endif
        </div>
      </section>
      <div class="bottom-action-bar">
        <div>
          <strong id="gradeState">{{ $currentClass['status'] }}</strong>
          <div class="status-time">Lần lưu cuối {{ $lastSavedText }}</div>
        </div>
        @if(!$currentClass['is_locked'] && $totalStudents > 0)
          <div class="action-buttons">
            <button type="submit" name="action" value="draft" class="btn-draft">Lưu nháp</button>
            <button type="submit" name="action" value="finish" data-confirm="Hoàn tất bảng điểm lớp {{ $selectedCode }} để kiểm tra trước khi công bố?" class="btn-save-grade">Hoàn tất bảng điểm</button>
            @if($currentClass['status'] === 'Đã hoàn tất')
              <button type="submit" form="publishGrades" class="btn-save-grade">Công bố và khóa điểm</button>
            @endif
          </div>
        @endif
      </div>
    </div>
  </form>
  <form id="publishGrades" data-confirm="Công bố và khóa điểm lớp {{ $selectedCode }}? Bạn sẽ không thể sửa tiếp." data-submit="Công bố" action="{{ route('giangvien.nhapdiem.store') }}" method="POST">
    @csrf
    <input type="hidden" name="section_code" value="{{ $selectedCode }}">
    <input type="hidden" name="action" value="publish">
  </form>
  <p class="scope-note">Chuyên cần 10%, giữa kỳ 30%, cuối kỳ 60%. Điểm thi và tổng kết đều phải từ 4 để đạt. Lưu nháp từng trang trước khi chuyển trang. Chỉ điểm đã công bố mới hiển thị cho sinh viên.</p>
  <script>
    const gradeForm = document.getElementById('gradeForm');
    let changed = false;
    gradeForm.addEventListener('input', event => {
      if (event.target.matches('.score-input')) {
        changed = true;
        document.getElementById('gradeState').textContent = 'Có thay đổi chưa lưu';
      }
    });
    window.addEventListener('beforeunload', event => {
      if (changed) {
        event.preventDefault();
        event.returnValue = true;
      }
    });
    document.addEventListener('submit', event => {
      if (event.target === gradeForm) queueMicrotask(() => { if (!event.defaultPrevented) changed = false; });
    });
    document.getElementById('publishGrades').addEventListener('submit', event => {
      if (changed) {
        event.preventDefault();
        document.getElementById('gradeState').textContent = 'Hãy lưu các thay đổi trước khi công bố.';
      }
    });
    function filterGrades() {
      const url = new URL(location.href);
      url.searchParams.set('keyword', gradeForm.elements.keyword.value);
      url.searchParams.set('status_filter', gradeForm.querySelector('.filter-select').value);
      url.searchParams.delete('page');
      location.assign(url);
    }
    gradeForm.elements.keyword.addEventListener('keydown', event => {
      if (event.key === 'Enter') {
        event.preventDefault();
        filterGrades();
      }
    });
    gradeForm.querySelector('.filter-select').addEventListener('change', filterGrades);
  </script>
@endsection
