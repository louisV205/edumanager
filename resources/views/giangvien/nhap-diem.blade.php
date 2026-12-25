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

  @if($returnNote)<p class="alert-toast" role="alert">Phòng Đào tạo trả lại bảng điểm {{ $returnNote }}</p>@endif
  @if($errors->any())
    <p role="alert" class="alert-toast" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;">{{ $errors->first() }}</p>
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
      <select class="class-banner-select" id="sectionSwitchSelect" aria-label="Chuyển lớp học phần">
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
        <span>{{ ['draft'=>'Bản nháp','finish'=>'Hoàn tất','submit'=>'Gửi duyệt','approve'=>'Đã duyệt','reject'=>'Trả lại','publish'=>'Công bố'][$version->action] }} #{{ $version->id }} · {{ \Carbon\Carbon::parse($version->created_at)->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') }}</span>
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
          <button type="button" onclick="filterGrades()" style="height: 38px; padding: 0 14px; border: 1px solid #d9e1e8; border-radius: 8px; background: #fff; color: #17324d; font-size: 12.5px; font-weight: 600; cursor: pointer;">
            Tìm kiếm
          </button>
          @if($selectedCode !== '')
            <a href="{{ route('giangvien.nhapdiem', array_filter(['section' => $selectedCode, 'keyword' => $keyword, 'status_filter' => $statusFilter !== 'Tất cả sinh viên' ? $statusFilter : null, 'export' => 'csv'])) }}"
               class="export-button"
               style="height: 38px; padding: 0 14px; display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; color: #17324d; text-decoration: none;"
               title="Xuất bảng điểm lớp {{ $selectedCode }} ra file CSV (mở được bằng Excel)">
              ↓ Xuất CSV
            </a>
          @endif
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
                <td data-final-cell style="text-align: center; font-weight: 700; color: #17324d;">
                  {{ $sv['final_score'] ?? '—' }}
                  @if(($sv['letter_grade'] ?? '—') !== '—')
                    <span style="display:inline-block; margin-left:4px; padding:2px 6px; border-radius:5px; background:#e8f1f8; color:#245b8f; font-size:11px;">{{ $sv['letter_grade'] }}</span>
                  @endif
                </td>
                <td data-status-cell>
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
      @php
        $st = $currentClass['status'] ?? 'Chưa nhập';
        $isPublished = in_array($st, ['Đã công bố', 'Đã khóa'], true);
        $isFinished = $st === 'Đã hoàn tất';
      @endphp
      <div class="bottom-action-bar" style="flex-wrap: wrap; gap: 12px;">
        <div>
          <strong id="gradeState">{{ $currentClass['status'] }}</strong>
          <div class="status-time">Lần lưu cuối {{ $lastSavedText }}</div>
          <div style="margin-top: 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; font-size: 11.5px;">
            <span style="padding: 2px 8px; border-radius: 999px; font-weight: 600; background: {{ !$isFinished && !$isPublished ? '#e8f1f8' : '#f1f5f9' }}; color: {{ !$isFinished && !$isPublished ? '#245b8f' : '#64748b' }};">
              1. Nhập &amp; Lưu nháp
            </span>
            <span style="color: #94a3b8;">→</span>
            <span style="padding: 2px 8px; border-radius: 999px; font-weight: 600; background: {{ $isFinished ? '#e8f1f8' : '#f1f5f9' }}; color: {{ $isFinished ? '#245b8f' : '#64748b' }};">
              2. Hoàn tất bảng điểm
            </span>
            <span style="color: #94a3b8;">→</span>
            <span style="padding: 2px 8px; border-radius: 999px; font-weight: 600; background: {{ $isPublished ? '#dcfce7' : '#f1f5f9' }}; color: {{ $isPublished ? '#15803d' : '#64748b' }};">
              3. Gửi duyệt · Phòng Đào tạo công bố
            </span>
          </div>
        </div>
        @if(!$currentClass['is_locked'] && $totalStudents > 0)
          <div class="action-buttons" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <button type="submit" name="action" value="draft" class="btn-draft">Lưu nháp</button>
            <button type="submit" name="action" value="finish" data-confirm="Hoàn tất bảng điểm lớp {{ $selectedCode }} để kiểm tra trước khi gửi duyệt?" class="btn-save-grade">Hoàn tất bảng điểm</button>
            @if($currentClass['status'] === 'Đã hoàn tất')
              <span style="width: 1px; height: 24px; background: #d9e1e8; margin: 0 4px;"></span>
              <button type="submit" form="submitGrades" class="btn-save-grade" style="background: #0f766e; border-color: #0f766e;" title="Gửi bảng điểm cho Phòng Đào tạo">
                Gửi duyệt
              </button>
            @endif
          </div>
        @endif
      </div>
    </div>
  </form>
  <form id="submitGrades" data-confirm="Gửi duyệt bảng điểm lớp {{ $selectedCode }}? Bạn sẽ không thể sửa tiếp." data-submit="Gửi duyệt" action="{{ route('giangvien.nhapdiem.store') }}" method="POST">
    @csrf
    <input type="hidden" name="section_code" value="{{ $selectedCode }}">
    <input type="hidden" name="action" value="submit">
  </form>
  <p class="scope-note">Chuyên cần 10%, giữa kỳ 30%, cuối kỳ 60%. Điểm thi và tổng kết đều phải từ 4 để đạt. Lưu nháp từng trang trước khi chuyển trang. Chỉ điểm đã công bố mới hiển thị cho sinh viên.</p>
  <script>
    const gradeForm = document.getElementById('gradeForm');
    let changed = false;
    function computeLetter(total, exam) {
      if (total < 4 || exam < 4) return 'F';
      if (total >= 8.5) return 'A';
      if (total >= 8) return 'B+';
      if (total >= 7) return 'B';
      if (total >= 6.5) return 'C+';
      if (total >= 5.5) return 'C';
      if (total >= 5) return 'D+';
      return 'D';
    }

    function updateRowPreview(row) {
      const inputs = row.querySelectorAll('.score-input');
      const finalCell = row.querySelector('[data-final-cell]');
      const statusCell = row.querySelector('[data-status-cell]');
      if (!inputs.length || !finalCell || !statusCell) return;

      const vals = Array.from(inputs).map(el => el.value.trim());
      const filled = vals.filter(v => v !== '');

      if (filled.length === 3) {
        const nums = vals.map(Number);
        if (nums.every(n => !Number.isNaN(n) && n >= 0 && n <= 10)) {
          const [attendance, midterm, exam] = nums.map(n => Math.round(n * 100));
          const total = Math.round((attendance + 3 * midterm + 6 * exam) / 10) / 100;
          const letter = computeLetter(total, nums[2]);
          finalCell.innerHTML = total.toFixed(2) +
            ' <span style="display:inline-block; margin-left:4px; padding:2px 6px; border-radius:5px; background:#e8f1f8; color:#245b8f; font-size:11px;">' + letter + '</span>';
          statusCell.innerHTML = '<span class="status-tag pending">Chưa lưu</span>';
          return;
        }
      }

      finalCell.textContent = '—';
      statusCell.innerHTML = filled.length > 0
        ? '<span class="status-tag missing">Chưa đủ điểm</span>'
        : '<span class="status-tag pending">Còn thiếu điểm</span>';
    }

    gradeForm.addEventListener('input', event => {
      if (event.target.matches('.score-input')) {
        changed = true;
        document.getElementById('gradeState').textContent = 'Có thay đổi chưa lưu';
        updateRowPreview(event.target.closest('tr'));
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
    document.getElementById('submitGrades').addEventListener('submit', event => {
      if (changed) {
        event.preventDefault();
        document.getElementById('gradeState').textContent = 'Hãy lưu các thay đổi trước khi gửi duyệt.';
      }
    });
    function confirmLeaveIfDirty(message) {
      if (!changed) return true;
      if (confirm(message || 'Bạn đang có điểm thay đổi chưa lưu trên trang này. Nếu rời đi sẽ mất thay đổi chưa lưu. Bạn có muốn tiếp tục?')) {
        changed = false;
        return true;
      }
      return false;
    }

    const sectionSwitchEl = document.getElementById('sectionSwitchSelect');
    if (sectionSwitchEl) {
      sectionSwitchEl.addEventListener('change', function () {
        if (!confirmLeaveIfDirty('Bạn đang có điểm thay đổi chưa lưu. Chuyển sang lớp khác sẽ mất dữ liệu vừa nhập. Tiếp tục?')) {
          this.value = @json($selectedCode);
          return;
        }
        location.href = '{{ route('giangvien.nhapdiem') }}?section=' + encodeURIComponent(this.value);
      });
    }

    document.querySelectorAll('.edu-pager a').forEach(link => {
      link.addEventListener('click', event => {
        if (!confirmLeaveIfDirty('Bạn đang có điểm thay đổi chưa lưu ở trang này. Hãy bấm Lưu nháp trước khi chuyển trang, hoặc bấm OK để bỏ qua thay đổi.')) {
          event.preventDefault();
        }
      });
    });

    let lastStatusFilterValue = gradeForm.querySelector('.filter-select').value;
    function filterGrades() {
      if (!confirmLeaveIfDirty('Bạn đang có điểm thay đổi chưa lưu. Lọc danh sách sẽ tải lại trang và mất dữ liệu vừa nhập. Tiếp tục?')) {
        gradeForm.querySelector('.filter-select').value = lastStatusFilterValue;
        return;
      }
      lastStatusFilterValue = gradeForm.querySelector('.filter-select').value;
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
