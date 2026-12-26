@extends('layouts.admin-preview')

@section('title', 'Danh sách lớp học phần')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/edumanager.css') }}" />
<style>.sidebar { display: block; }</style>
@endpush

@section('sidebar_note')
<strong>Quản lý lớp học phần</strong>
<p>Theo dõi môn, học kỳ, giảng viên, lịch/phòng, sĩ số và trạng thái lớp.</p>
@endsection

@section('content')
  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <span>Phòng Đào tạo</span> &nbsp;/&nbsp; <b>Lớp học phần</b>
  </div>

  @if(session('success'))
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 11px 16px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; display: flex; align-items: center; justify-content: space-between;">
      <span>✓ {{ session('success') }}</span>
      <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#065f46; cursor:pointer; font-size:16px;">&times;</button>
    </div>
  @endif

  @if($errors->any() && !old('_modal'))
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 11px 16px; border-radius: 8px; margin-bottom: 14px; font-size: 13px;">
      ⚠ {{ $errors->first() }}
    </div>
  @endif

  <!-- Page Heading -->
  <div class="admin-page-head">
    <div>
      <h1>Lớp học phần</h1>
      <p class="subtitle">Quản lý lớp mở theo học kỳ và phân công giảng viên.</p>
    </div>
    <button type="button" class="btn-admin-primary" onclick="openCreateSectionModal()">
      <span>+</span>
      <span>Tạo lớp học phần</span>
    </button>
  </div>

  <!-- Info Banner -->
  <div class="admin-info-banner">
    <span class="info-icon">i</span>
    <div>
      <strong>Thông tin tạo lớp:</strong> (1) Môn học và học kỳ · (2) Giảng viên và sĩ số · (3) Lịch học và phòng. Rà soát xung đột lịch/phòng/giảng viên khi dữ liệu kiểm tra đã có.
    </div>
  </div>

  <!-- Table Card -->
  <section class="semester-card">
    <!-- Toolbar: Tìm kiếm & Lọc học kỳ / trạng thái -->
    <form action="{{ route('admin.lophocphan') }}" method="GET" class="semester-toolbar" id="sectionFilterForm">
      <div class="semester-toolbar-left">
        <div class="semester-search">
          <span>⌕</span>
          <input
            type="text"
            name="q"
            value="{{ $keyword }}"
            placeholder="Tìm theo mã lớp hoặc tên môn học"
            aria-label="Tìm theo mã lớp hoặc tên môn học"
          />
          @if($keyword !== '')
            <a href="{{ route('admin.lophocphan', array_filter(['semester_id' => $semesterFilter, 'status' => $statusFilter])) }}" style="text-decoration:none; color:#9aa5b1; font-size:14px;" title="Xóa từ khóa">&times;</a>
          @endif
        </div>

        <select name="semester_id" class="semester-select" aria-label="Lọc theo học kỳ" onchange="document.getElementById('sectionFilterForm').submit()">
          <option value="">Tất cả học kỳ</option>
          @foreach($semesters as $semOpt)
            <option value="{{ $semOpt->id }}" {{ (string) $semesterFilter === (string) $semOpt->id ? 'selected' : '' }}>{{ $semOpt->displayName() }}</option>
          @endforeach
        </select>

        <select name="status" class="semester-select" aria-label="Lọc theo trạng thái" onchange="document.getElementById('sectionFilterForm').submit()">
          <option value="">Tất cả trạng thái</option>
          <option value="Đang mở" {{ $statusFilter === 'Đang mở' ? 'selected' : '' }}>Đang mở</option>
          <option value="Sắp mở" {{ $statusFilter === 'Sắp mở' ? 'selected' : '' }}>Sắp mở</option>
          <option value="Đã kết thúc" {{ $statusFilter === 'Đã kết thúc' ? 'selected' : '' }}>Đã kết thúc</option>
        </select>

        <button type="submit" class="btn-admin-outline" style="height: 38px; padding: 0 14px; font-size: 12.5px;">Tìm kiếm</button>
      </div>

      <div class="semester-total">
        Tổng: <strong>{{ $totalCount }} lớp</strong>
      </div>
    </form>

    <!-- Data Table -->
    <table class="semester-table">
      <thead>
        <tr>
          <th style="width: 11%;">Mã lớp</th>
          <th style="width: 22%;">Môn học</th>
          <th style="width: 13%;">Học kỳ</th>
          <th style="width: 15%;">Giảng viên</th>
          <th style="width: 16%;">Lịch / Phòng</th>
          <th style="width: 8%;">Sĩ số</th>
          <th style="width: 10%;">Trạng thái</th>
          <th style="width: 5%; text-align: center;">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sections as $sec)
          @php
            $badgeClass = match ($sec['status']) {
                'Đang mở' => 'running',
                'Sắp mở' => 'upcoming',
                default => 'ended',
            };
          @endphp
          <tr>
            <td>
              <a href="javascript:void(0)" class="semester-code-link" onclick='openSectionDetail(@json($sec))'>
                {{ $sec['section_code'] }}
              </a>
            </td>
            <td>
              <div class="semester-name-main">{{ $sec['course_name'] }}</div>
              <div class="semester-year-sub">{{ $sec['course_code'] }} · {{ $sec['credits'] }} tín chỉ</div>
            </td>
            <td style="font-size: 12px; color: #526170;">{{ $sec['semester_label'] }}</td>
            <td style="font-size: 12.5px; font-weight: 500;">{{ $sec['lecturer_name'] }}</td>
            <td>
              <div style="font-size: 12px; font-weight: 600; color: #17324d;">{{ $sec['schedule_text'] }}</div>
              <div class="semester-year-sub">{{ $sec['room'] }}</div>
            </td>
            <td>
              <span class="enrollment-ratio"><strong>{{ $sec['current_enrollment'] }}</strong> / {{ $sec['capacity'] }}</span>
            </td>
            <td>
              <span class="status-pill {{ $badgeClass }}">{{ $sec['status'] }}</span>
            </td>
            <td style="text-align: center;">
              <button type="button" class="action-dots-btn" onclick='openSectionActionModal(@json($sec))' aria-label="Thao tác lớp học phần">
                ···
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="text-align: center; padding: 36px 20px; color: #7b8794;">
              Không tìm thấy lớp học phần nào phù hợp.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Table Footer & Pagination -->
    <div class="table-footer">
      <div>
        Hiển thị {{ $fromItem }}–{{ $toItem }} trong tổng số {{ $totalCount }} lớp học phần
      </div>
      <div class="pagination">
        @if($currentPage > 1)
          <a class="page-button" style="text-decoration:none;" href="{{ route('admin.lophocphan', array_merge(request()->query(), ['page' => $currentPage - 1])) }}">&lsaquo;</a>
        @else
          <span class="page-button" style="opacity:0.45; cursor:default;">&lsaquo;</span>
        @endif

        @for($p = 1; $p <= $totalPages; $p++)
          <a class="page-button {{ $p === $currentPage ? 'active' : '' }}" style="text-decoration:none;" href="{{ route('admin.lophocphan', array_merge(request()->query(), ['page' => $p])) }}">{{ $p }}</a>
        @endfor

        @if($currentPage < $totalPages)
          <a class="page-button" style="text-decoration:none;" href="{{ route('admin.lophocphan', array_merge(request()->query(), ['page' => $currentPage + 1])) }}">&rsaquo;</a>
        @else
          <span class="page-button" style="opacity:0.45; cursor:default;">&rsaquo;</span>
        @endif

        <span class="page-size-label">10 / trang</span>
      </div>
    </div>
  </section>

  <!-- 1. MODAL THAO TÁC LỚP HỌC PHẦN (node 2233-278534) -->
  <div class="admin-modal-overlay" id="actionModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head" style="margin-bottom: 6px;">
        <h3 class="admin-modal-title">Thao tác lớp học phần</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="closeSecModal('actionModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #5b6673; margin-bottom: 18px;" id="actionModalSubtitle"></div>

      <button type="button" class="action-list-btn" onclick="triggerFromAction('detail')">
        <span>Xem chi tiết</span>
        <span style="color:#83909c;">&rsaquo;</span>
      </button>
      <button type="button" class="action-list-btn" onclick="triggerFromAction('edit')">
        <span>Chỉnh sửa / Phân công lịch</span>
        <span style="color:#83909c;">&rsaquo;</span>
      </button>
      <button type="button" class="action-list-btn" onclick="triggerFromAction('assign')">
        <span>Phân công giảng viên vào lớp học phần</span>
        <span style="color:#83909c;">&rsaquo;</span>
      </button>
      <button type="button" class="action-list-btn danger" onclick="triggerFromAction('delete')" style="margin-bottom: 0;">
        <span>Xóa lớp học phần</span>
        <span>&rsaquo;</span>
      </button>
    </div>
  </div>

  <!-- 2. MODAL TẠO LỚP HỌC PHẦN MỚI -->
  <div class="admin-modal-overlay" id="createSectionModal">
    <div class="admin-modal-card" style="max-width: 540px;">
      <div class="admin-modal-head" style="margin-bottom: 6px;">
        <h3 class="admin-modal-title">Tạo lớp học phần</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="closeSecModal('createSectionModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #5b6673; margin-bottom: 16px;">Nhập thông tin lớp mở, phân công giảng viên và lịch phòng học.</div>

      <form action="{{ route('admin.lophocphan.store') }}" method="POST">
        @csrf
        <input type="hidden" name="_modal" value="create" />
        @if($errors->any() && old('_modal') === 'create')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif
        <div class="modal-grid-2">
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecCode">Mã lớp *</label>
            <input type="text" id="createSecCode" name="section_code" class="admin-modal-input" value="{{ old('_modal') === 'create' ? old('section_code') : '' }}" placeholder="VD: WEB302.03" required />
          </div>
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecCourse">Môn học *</label>
            <select id="createSecCourse" name="course_id" class="admin-modal-input" required>
              @foreach($courses as $c)
                <option value="{{ $c->id }}" @selected(old('_modal') === 'create' && (int) old('course_id') === $c->id)>{{ $c->course_code }} · {{ $c->course_name }} ({{ $c->credits }} TC)</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="modal-grid-2">
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecSemester">Học kỳ *</label>
            <select id="createSecSemester" name="semester_id" class="admin-modal-input" required>
              @foreach($semesters as $s)
                <option value="{{ $s->id }}" @selected(old('_modal') === 'create' ? ((int) old('semester_id') === $s->id) : $s->is_active)>{{ $s->semester_code }} ({{ $s->shortName() }})</option>
              @endforeach
            </select>
          </div>
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecLecturer">Giảng viên</label>
            <select id="createSecLecturer" name="lecturer_id" class="admin-modal-input">
              <option value="">— Chưa phân công —</option>
              @foreach($lecturers as $lec)
                <option value="{{ $lec->id }}" @selected(old('_modal') === 'create' && (string) old('lecturer_id') === (string) $lec->id)>{{ $lec->lecturer_code }} · {{ $lec->fullname }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="modal-grid-2">
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecSchedule">Lịch học *</label>
            <select id="createSecSchedule" name="schedule_text" class="admin-modal-input" required>
              @foreach($scheduleOptions as $sch)
                <option value="{{ $sch }}" @selected(old('_modal') === 'create' && old('schedule_text') === $sch)>{{ $sch }}</option>
              @endforeach
            </select>
          </div>
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecRoom">Phòng học *</label>
            <select id="createSecRoom" name="room" class="admin-modal-input" required>
              @foreach($roomOptions as $rm)
                <option value="{{ $rm }}" @selected(old('_modal') === 'create' && old('room') === $rm)>{{ $rm }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="modal-grid-2">
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecCapacity">Sĩ số tối đa *</label>
            <input type="number" id="createSecCapacity" name="capacity" class="admin-modal-input" value="{{ old('_modal') === 'create' ? old('capacity', 40) : 40 }}" min="10" max="200" required />
          </div>
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="createSecStatus">Trạng thái *</label>
            <select id="createSecStatus" name="status" class="admin-modal-input" required>
              @foreach(['Đang mở', 'Sắp mở', 'Đã kết thúc'] as $stOpt)
                <option value="{{ $stOpt }}" @selected(old('_modal') === 'create' && old('status') === $stOpt)>{{ $stOpt }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeSecModal('createSectionModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary">Tạo lớp học phần</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 3. MODAL CHI TIẾT LỚP HỌC PHẦN (node 2233-278546 / 2233-313272) -->
  <div class="admin-modal-overlay" id="detailSectionModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head" style="margin-bottom: 6px;">
        <h3 class="admin-modal-title">Chi tiết lớp học phần</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="closeSecModal('detailSectionModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #5b6673; margin-bottom: 18px;" id="detailSecSubtitle"></div>

      <div class="admin-modal-field">
        <label class="admin-modal-label">Môn học / Học kỳ</label>
        <input type="text" id="detailSecCourseTerm" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Giảng viên</label>
        <input type="text" id="detailSecLecturer" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Lịch học / Phòng</label>
        <input type="text" id="detailSecScheduleRoom" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Sĩ số / Trạng thái</label>
        <input type="text" id="detailSecCapStatus" class="admin-modal-input" readonly />
      </div>

      <div class="admin-modal-actions">
        <button type="button" class="btn-admin-outline" onclick="triggerFromDetailDelete()">Xóa bản ghi</button>
        <button type="button" class="btn-admin-primary" onclick="triggerFromDetailEdit()">Chỉnh sửa</button>
      </div>
    </div>
  </div>

  <!-- 4. MODAL CHỈNH SỬA LỚP HỌC PHẦN (node 2233-278570) -->
  <div class="admin-modal-overlay" id="editSectionModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head" style="margin-bottom: 6px;">
        <h3 class="admin-modal-title">Chỉnh sửa lớp học phần</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="closeSecModal('editSectionModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #5b6673; margin-bottom: 18px;" id="editSecSubtitle"></div>

      <form id="editSectionForm" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="_modal" value="edit" />
        <input type="hidden" name="_edit_id" id="editSecIdHidden" />
        <input type="hidden" name="_subtitle" id="editSecSubHidden" />
        <input type="hidden" name="_course_term" id="editSecCourseTermHidden" />
        @if($errors->any() && old('_modal') === 'edit')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif
        <div class="admin-modal-field">
          <label class="admin-modal-label">Môn học / Học kỳ</label>
          <input type="text" id="editSecCourseTerm" class="admin-modal-input" readonly />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editSecLecturer">Giảng viên</label>
          <select id="editSecLecturer" name="lecturer_id" class="admin-modal-input">
            <option value="">— Chưa phân công —</option>
            @foreach($lecturers as $lec)
              <option value="{{ $lec->id }}">{{ $lec->lecturer_code }} · {{ $lec->fullname }}</option>
            @endforeach
          </select>
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editSecSchedule">Lịch học</label>
          <select id="editSecSchedule" name="schedule_text" class="admin-modal-input" required>
            @foreach($scheduleOptions as $sch)
              <option value="{{ $sch }}">{{ $sch }}</option>
            @endforeach
          </select>
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editSecRoom">Phòng học</label>
          <select id="editSecRoom" name="room" class="admin-modal-input" required>
            @foreach($roomOptions as $rm)
              <option value="{{ $rm }}">{{ $rm }}</option>
            @endforeach
          </select>
        </div>
        <div class="modal-grid-2">
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="editSecCapacity">Sĩ số tối đa</label>
            <input type="number" id="editSecCapacity" name="capacity" class="admin-modal-input" min="10" max="200" />
          </div>
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="editSecStatus">Trạng thái</label>
            <select id="editSecStatus" name="status" class="admin-modal-input">
              <option value="Đang mở">Đang mở</option>
              <option value="Sắp mở">Sắp mở</option>
              <option value="Đã kết thúc">Đã kết thúc</option>
            </select>
          </div>
        </div>

        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeSecModal('editSectionModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary">Lưu thay đổi</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 5. MODAL PHÂN CÔNG GIẢNG VIÊN VÀ LỊCH (node 2233-278519) -->
  <div class="admin-modal-overlay" id="assignSectionModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head" style="margin-bottom: 6px;">
        <h3 class="admin-modal-title">Phân công giảng viên và lịch</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="closeSecModal('assignSectionModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #5b6673; margin-bottom: 18px;" id="assignSecSubtitle"></div>

      <form id="assignSectionForm" method="POST">
        @csrf
        <input type="hidden" name="_modal" value="assign" />
        <input type="hidden" name="_edit_id" id="assignSecIdHidden" />
        <input type="hidden" name="_semester_id" id="assignSecSemesterHidden" />
        <input type="hidden" name="_subtitle" id="assignSecSubHidden" />
        @if($errors->any() && old('_modal') === 'assign')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="assignSecLecturer">Giảng viên</label>
          <select id="assignSecLecturer" name="lecturer_id" class="admin-modal-input" onchange="checkScheduleConflict()" required>
            <option value="">Chọn giảng viên</option>
            @foreach($lecturers as $lec)
              <option value="{{ $lec->id }}">{{ $lec->lecturer_code }} · {{ $lec->fullname }}</option>
            @endforeach
          </select>
        </div>
        <div class="modal-grid-2">
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="assignSecSchedule">Lịch học</label>
            <select id="assignSecSchedule" name="schedule_text" class="admin-modal-input" onchange="checkScheduleConflict()" required>
              @foreach($scheduleOptions as $sch)
                <option value="{{ $sch }}">{{ $sch }}</option>
              @endforeach
            </select>
          </div>
          <div class="admin-modal-field">
            <label class="admin-modal-label" for="assignSecRoom">Phòng học</label>
            <select id="assignSecRoom" name="room" class="admin-modal-input" onchange="checkScheduleConflict()" required>
              @foreach($roomOptions as $rm)
                <option value="{{ $rm }}">{{ $rm }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div id="conflictCheckBox" class="conflict-status-ok">
          Lịch giảng viên, phòng và sinh viên sẽ được kiểm tra khi lưu.
        </div>

        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeSecModal('assignSectionModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary">Áp dụng và lưu</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 6. MODAL XÓA LỚP HỌC PHẦN (node 2233-278590) -->
  <div class="admin-modal-overlay" id="deleteSectionModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head" style="margin-bottom: 6px;">
        <h3 class="admin-modal-title">Xóa lớp học phần?</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="closeSecModal('deleteSectionModal')">Đóng</button>
      </div>
      <div style="font-size: 13px; font-weight: 600; color: #5b6673; margin-bottom: 14px;" id="deleteSecSubtitle"></div>
      <p style="font-size: 13px; color: #5b6673; line-height: 1.55;">
        Bạn sẽ xóa vĩnh viễn lớp, lịch học, lịch thi, yêu cầu và lịch sử đổi lịch của lớp này. Lớp có dữ liệu học vụ sẽ được giữ lại.
      </p>

      <form id="deleteSectionForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeSecModal('deleteSectionModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary">Xác nhận xóa</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const allSectionsData = @json($allSections);
  const listedSections = @json($sections);
  let activeSection = null;

  function openSecModal(id) {
    document.getElementById(id).classList.add('open');
  }

  function closeSecModal(id) {
    document.getElementById(id).classList.remove('open');
  }

  @if(request()->boolean('create'))
    openCreateSectionModal();
  @elseif(request()->integer('edit') && ($selectedSection = collect($sections)->firstWhere('id',request()->integer('edit'))))
    openSectionEdit(@json($selectedSection));
  @endif

  function openCreateSectionModal() {
    openSecModal('createSectionModal');
  }

  function openSectionActionModal(sec) {
    activeSection = sec;
    document.getElementById('actionModalSubtitle').textContent = sec.section_code + ' · ' + sec.course_name;
    openSecModal('actionModal');
  }

  function triggerFromAction(type) {
    if (!activeSection) return;
    closeSecModal('actionModal');
    if (type === 'detail') openSectionDetail(activeSection);
    if (type === 'edit') openSectionEdit(activeSection);
    if (type === 'assign') openSectionAssign(activeSection);
    if (type === 'delete') openSectionDelete(activeSection);
  }

  function openSectionDetail(sec) {
    activeSection = sec;
    document.getElementById('detailSecSubtitle').textContent = sec.section_code + ' · ' + sec.course_name;
    document.getElementById('detailSecCourseTerm').value = sec.course_code + ' · ' + sec.credits + ' tín chỉ  |  ' + sec.semester_label;
    document.getElementById('detailSecLecturer').value = sec.lecturer_name;
    document.getElementById('detailSecScheduleRoom').value = sec.schedule_text + '  |  ' + sec.room;
    document.getElementById('detailSecCapStatus').value = sec.current_enrollment + ' / ' + sec.capacity + '  |  ' + sec.status;
    openSecModal('detailSectionModal');
  }

  function triggerFromDetailEdit() {
    if (!activeSection) return;
    closeSecModal('detailSectionModal');
    openSectionEdit(activeSection);
  }

  function triggerFromDetailDelete() {
    if (!activeSection) return;
    closeSecModal('detailSectionModal');
    openSectionDelete(activeSection);
  }

  function ensureOption(selectEl, value) {
    selectEl.querySelectorAll('[data-current]').forEach(option => option.remove());
    if (!Array.from(selectEl.options).some(opt => opt.value === value)) {
      const opt = document.createElement('option');
      opt.dataset.current = '1';
      opt.value = value;
      opt.textContent = value;
      selectEl.appendChild(opt);
    }
    selectEl.value = value;
  }

  function setScheduleFields(prefix, sec) {
    const saved = listedSections.find(row => row.id === Number(sec.id)) || sec;
    const schedule = document.getElementById(prefix + 'SecSchedule');
    const room = document.getElementById(prefix + 'SecRoom');
    const planned = Boolean(saved.calendar_url);
    schedule.disabled = room.disabled = planned;
    ensureOption(schedule, planned ? saved.schedule_text : sec.schedule_text);
    ensureOption(room, planned ? saved.room : sec.room);
    const form = schedule.form;
    form.querySelector('[data-calendar-link]')?.remove();
    if (planned) {
      const link = document.createElement('a');
      link.dataset.calendarLink = '1';
      link.href = saved.calendar_url;
      link.textContent = 'Lớp đã xếp lịch theo ngày. Đổi buổi và phòng tại Quản lý lịch học →';
      schedule.closest('.admin-modal-field').before(link);
    }
  }

  function openSectionEdit(sec) {
    activeSection = sec;
    const sub = sec.subtitle || (sec.section_code + ' · ' + sec.course_name);
    const courseTerm = sec.course_term || (sec.course_code + ' · ' + sec.credits + ' tín chỉ  |  ' + sec.semester_label);
    document.getElementById('editSectionForm').action = '/admin/lop-hoc-phan/' + sec.id;
    document.getElementById('editSecIdHidden').value = sec.id;
    document.getElementById('editSecSubHidden').value = sub;
    document.getElementById('editSecCourseTermHidden').value = courseTerm;
    document.getElementById('editSecSubtitle').textContent = sub;
    document.getElementById('editSecCourseTerm').value = courseTerm;
    document.getElementById('editSecLecturer').value = sec.lecturer_id ? String(sec.lecturer_id) : '';
    setScheduleFields('edit', sec);
    const requested = listedSections.find(row => row.id === Number(sec.id))?.requested;
    Object.assign(document.getElementById('editSecCapacity'), {
      min: requested ? 1 : 10, max: requested ? 10000 : 200, required: true, value: sec.capacity,
    });
    document.getElementById('editSecStatus').value = sec.status;
    openSecModal('editSectionModal');
  }

  function openSectionAssign(sec) {
    activeSection = sec;
    const sub = sec.subtitle || (sec.section_code + ' · Chọn phương án không trùng lịch');
    document.getElementById('assignSectionForm').action = '/admin/lop-hoc-phan/' + sec.id + '/phan-cong';
    document.getElementById('assignSecIdHidden').value = sec.id;
    document.getElementById('assignSecSemesterHidden').value = sec.semester_id ?? '';
    document.getElementById('assignSecSubHidden').value = sub;
    document.getElementById('assignSecSubtitle').textContent = sub;
    document.getElementById('assignSecLecturer').value = sec.lecturer_id ? String(sec.lecturer_id) : '';
    setScheduleFields('assign', sec);
    checkScheduleConflict();
    openSecModal('assignSectionModal');
  }

  function checkScheduleConflict() {
    if (!activeSection) return;
    const lecId = document.getElementById('assignSecLecturer').value;
    const sch = document.getElementById('assignSecSchedule').value;
    const rm = document.getElementById('assignSecRoom').value;
    const box = document.getElementById('conflictCheckBox');
    box.hidden = document.getElementById('assignSecSchedule').disabled;
    if (box.hidden) return;

    const conflict = allSectionsData.find(s =>
      s.id !== activeSection.id &&
      s.semester_id === activeSection.semester_id &&
      s.schedule_text.toLowerCase() === sch.toLowerCase() &&
      ((lecId && String(s.lecturer_id) === String(lecId)) || s.room.toLowerCase() === rm.toLowerCase())
    );

    if (conflict) {
      box.className = 'conflict-status-warn';
      const problem = lecId && String(conflict.lecturer_id) === String(lecId) ? 'Giảng viên trùng lịch với lớp ' : 'Phòng đang được dùng bởi lớp ';
      box.textContent = problem + conflict.section_code + '.';
    } else {
      box.className = 'conflict-status-ok';
      box.textContent = 'Lịch giảng viên, phòng và sinh viên sẽ được kiểm tra khi lưu.';
    }
  }

  function openSectionDelete(sec) {
    activeSection = sec;
    document.getElementById('deleteSectionForm').action = '/admin/lop-hoc-phan/' + sec.id;
    document.getElementById('deleteSecSubtitle').textContent = sec.section_code + ' · ' + sec.course_name;
    openSecModal('deleteSectionModal');
  }

  window.addEventListener('click', function (e) {
    document.querySelectorAll('.admin-modal-overlay.open').forEach(overlay => {
      if (e.target === overlay) {
        overlay.classList.remove('open');
      }
    });
  });

  @if($errors->any() && old('_modal') === 'create')
    openCreateSectionModal();
  @elseif($errors->any() && old('_modal') === 'edit' && old('_edit_id'))
    openSectionEdit({
      id: Number(@json(old('_edit_id'))),
      subtitle: @json(old('_subtitle', '')),
      course_term: @json(old('_course_term', '')),
      lecturer_id: @json(old('lecturer_id', '')),
      schedule_text: @json(old('schedule_text', '')),
      room: @json(old('room', '')),
      capacity: @json(old('capacity', 40)),
      status: @json(old('status', 'Đang mở')),
    });
  @elseif($errors->any() && old('_modal') === 'assign' && old('_edit_id'))
    openSectionAssign({
      id: Number(@json(old('_edit_id'))),
      semester_id: Number(@json(old('_semester_id', 0))),
      subtitle: @json(old('_subtitle', '')),
      lecturer_id: @json(old('lecturer_id', '')),
      schedule_text: @json(old('schedule_text', '')),
      room: @json(old('room', '')),
    });
  @endif
</script>
@endpush
