@extends('layouts.admin-preview')

@section('title', 'Quản lý Thông báo')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/edumanager.css') }}" />
<style>.sidebar { display: block; }</style>
@endpush

@section('sidebar_note')
<strong>Quản lý thông báo</strong>
<p>Soạn nội dung, chọn phạm vi người nhận và theo dõi ngày đăng.</p>
@endsection

@section('content')
  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <span>Phòng Đào tạo</span> &nbsp;/&nbsp; <b>Thông báo</b>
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
      <h1>Thông báo</h1>
      <p class="subtitle">Quản lý thông báo học vụ và phạm vi người nhận.</p>
    </div>
    <button type="button" class="btn-admin-primary" onclick="openCreateNoticeModal()">
      <span>+</span>
      <span>Tạo thông báo</span>
    </button>
  </div>

  <!-- Table Card -->
  <section class="semester-card">
    <!-- Toolbar: Tìm kiếm + Nút mở Popup Lọc phạm vi & Popup Lọc trạng thái -->
    <form action="{{ route('admin.thongbao') }}" method="GET" class="semester-toolbar" id="noticeFilterForm">
      <input type="hidden" name="scope" id="hiddenScopeInput" value="{{ $scopeFilter }}" />
      <input type="hidden" name="status" id="hiddenStatusInput" value="{{ $statusFilter }}" />

      <div class="semester-toolbar-left">
        <div class="semester-search">
          <span>⌕</span>
          <input
            type="text"
            name="q"
            value="{{ $keyword }}"
            placeholder="Tìm theo tiêu đề hoặc nội dung"
            aria-label="Tìm theo tiêu đề hoặc nội dung"
          />
          @if($keyword !== '')
            <a href="{{ route('admin.thongbao', array_filter(['scope' => $scopeFilter, 'status' => $statusFilter])) }}" style="text-decoration:none; color:#9aa5b1; font-size:14px;" title="Xóa từ khóa">&times;</a>
          @endif
        </div>

        <!-- Nút mở Popup Lọc theo phạm vi -->
        <button
          type="button"
          class="filter-popup-trigger {{ $scopeFilter !== '' ? 'active-filter' : '' }}"
          onclick="openNoticePopup('scopeFilterModal')"
          aria-label="Lọc theo phạm vi"
        >
          <span>{{ $scopeFilter !== '' ? $scopeFilter : 'Tất cả phạm vi' }}</span>
          <span style="font-size: 11px; color: #7b8794;">▾</span>
        </button>

        <!-- Nút mở Popup Lọc theo trạng thái -->
        <button
          type="button"
          class="filter-popup-trigger {{ $statusFilter !== '' ? 'active-filter' : '' }}"
          onclick="openNoticePopup('statusFilterModal')"
          aria-label="Lọc theo trạng thái"
        >
          <span>{{ $statusFilter !== '' ? $statusFilter : 'Tất cả trạng thái' }}</span>
          <span style="font-size: 11px; color: #7b8794;">▾</span>
        </button>

        <button type="submit" class="btn-admin-outline" style="height: 38px; padding: 0 14px; font-size: 12.5px;">Tìm kiếm</button>
      </div>

      <div class="semester-total">
        Tổng: <strong>{{ $totalCount }} thông báo</strong>
      </div>
    </form>

    <!-- Data Table -->
    <table class="semester-table">
      <thead>
        <tr>
          <th style="width: 44%;">Tiêu đề / Nội dung</th>
          <th style="width: 16%;">Phạm vi người nhận</th>
          <th style="width: 13%;">Ngày đăng</th>
          <th style="width: 13%;">Trạng thái</th>
          <th style="width: 14%; text-align: right;">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse($notifications as $item)
          @php
            $scopeClass = match ($item['scope']) {
                'Giảng viên' => 'lecturer',
                'Sinh viên' => 'student',
                default => 'all',
            };
            $statusClass = match ($item['status']) {
                'Đã thông báo' => 'running',
                'Đã lên lịch' => 'upcoming',
                default => 'ended',
            };
          @endphp
          <tr>
            <td>
              <a href="javascript:void(0)" class="semester-name-main" style="text-decoration:none; display:block;" onclick='openNoticeDetail(@json($item))'>
                {{ $item['title'] }}
              </a>
              <div class="notice-snippet-cell">{{ $item['content'] }}</div>
            </td>
            <td>
              <span class="scope-pill {{ $scopeClass }}">{{ $item['scope'] }}</span>
            </td>
            <td>
              @if($item['date_str'] !== '—')
                <div style="font-size: 12px; font-weight: 500; color: #17324d;">{{ $item['date_str'] }}</div>
                <div class="semester-year-sub">{{ $item['time_str'] }}</div>
              @else
                <span style="color: #9aa5b1;">—</span>
              @endif
            </td>
            <td>
              <span class="status-pill {{ $statusClass }}">{{ $item['status'] }}</span>
            </td>
            <td style="text-align: right;">
              <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px;">
                @if($item['status'] === 'Bản nháp')
                  <form action="{{ route('admin.thongbao.publish', $item['id']) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-publish-inline" title="Đăng thông báo này ngay">
                      Phát hành
                    </button>
                  </form>
                @endif

                <button type="button" class="action-dots-btn" onclick='openNoticeActionsModal(@json($item))' aria-label="Thao tác thông báo">
                  ···
                </button>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align: center; padding: 36px 20px; color: #7b8794;">
              Không tìm thấy thông báo nào phù hợp với bộ lọc.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Table Footer & Pagination -->
    <div class="table-footer">
      <div>
        Hiển thị {{ $fromItem }}–{{ $toItem }} trong tổng số {{ $totalCount }} thông báo
      </div>
      <div class="pagination">
        @if($currentPage > 1)
          <a class="page-button" style="text-decoration:none;" href="{{ route('admin.thongbao', array_merge(request()->query(), ['page' => $currentPage - 1])) }}">&lsaquo;</a>
        @else
          <span class="page-button" style="opacity:0.45; cursor:default;">&lsaquo;</span>
        @endif

        @for($p = 1; $p <= $totalPages; $p++)
          <a class="page-button {{ $p === $currentPage ? 'active' : '' }}" style="text-decoration:none;" href="{{ route('admin.thongbao', array_merge(request()->query(), ['page' => $p])) }}">{{ $p }}</a>
        @endfor

        @if($currentPage < $totalPages)
          <a class="page-button" style="text-decoration:none;" href="{{ route('admin.thongbao', array_merge(request()->query(), ['page' => $currentPage + 1])) }}">&rsaquo;</a>
        @else
          <span class="page-button" style="opacity:0.45; cursor:default;">&rsaquo;</span>
        @endif

        <span class="page-size-label">10 / trang</span>
      </div>
    </div>
  </section>

  <!-- POPUP 1: LỌC THEO PHẠM VI -->
  <div class="notice-light-overlay" id="scopeFilterModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Lọc theo phạm vi</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('scopeFilterModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 18px;">Thông báo</div>

      <button type="button" class="action-list-btn {{ $scopeFilter === 'Sinh viên' ? 'active-option' : '' }}" onclick="applyScopeFilter('Sinh viên')">
        <span>Sinh viên</span>
      </button>
      <button type="button" class="action-list-btn {{ $scopeFilter === 'Giảng viên' ? 'active-option' : '' }}" onclick="applyScopeFilter('Giảng viên')">
        <span>Giảng viên</span>
      </button>
      <button type="button" class="action-list-btn {{ $scopeFilter === 'Toàn trường' ? 'active-option' : '' }}" onclick="applyScopeFilter('Toàn trường')">
        <span>Toàn trường (Sinh viên & giảng viên)</span>
      </button>
      <button type="button" class="action-list-btn" style="margin-bottom: 0;" onclick="applyScopeFilter('')">
        <span>Tất cả / Xóa bộ lọc</span>
      </button>
    </div>
  </div>

  <!-- POPUP 2: LỌC THEO TRẠNG THÁI -->
  <div class="notice-light-overlay" id="statusFilterModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Lọc theo trạng thái</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('statusFilterModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 18px;">Thông báo</div>

      <button type="button" class="action-list-btn {{ $statusFilter === 'Đã thông báo' ? 'active-option' : '' }}" onclick="applyStatusFilter('Đã thông báo')">
        <span>Đã thông báo</span>
      </button>
      <button type="button" class="action-list-btn {{ $statusFilter === 'Đã lên lịch' ? 'active-option' : '' }}" onclick="applyStatusFilter('Đã lên lịch')">
        <span>Đã lên lịch</span>
      </button>
      <button type="button" class="action-list-btn {{ $statusFilter === 'Bản nháp' ? 'active-option' : '' }}" onclick="applyStatusFilter('Bản nháp')">
        <span>Bản nháp</span>
      </button>
      <button type="button" class="action-list-btn" style="margin-bottom: 0;" onclick="applyStatusFilter('')">
        <span>Tất cả / Xóa bộ lọc</span>
      </button>
    </div>
  </div>

  <!-- POPUP 3: THAO TÁC THÔNG BÁO (KHI BẤM DẤU 3 CHẤM) -->
  <div class="notice-light-overlay" id="actionNoticeModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Thao tác thông báo</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('actionNoticeModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 18px;" id="actionNoticeSubtitle"></div>

      <button type="button" class="action-list-btn" onclick="triggerNoticeAction('detail')">
        <span>Xem chi tiết</span>
      </button>
      <button type="button" class="action-list-btn" onclick="triggerNoticeAction('edit')">
        <span>Chỉnh sửa</span>
      </button>
      <form id="quickPublishForm" data-confirm="Gửi thông báo này đến những người nhận trong phạm vi đã chọn?" data-submit="Phát hành" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="action-list-btn">
          <span id="quickPublishLabel">Phát hành / Gửi lại</span>
        </button>
      </form>
      <button type="button" class="action-list-btn" onclick="triggerNoticeAction('schedule')">
        <span>Lên lịch phát hành</span>
      </button>
      <button type="button" class="action-list-btn danger" style="margin-bottom: 0;" onclick="triggerNoticeAction('delete')">
        <span>Xóa thông báo</span>
      </button>
    </div>
  </div>

  <!-- POPUP 4: TẠO THÔNG BÁO (node 2233-306695) -->
  <div class="notice-light-overlay" id="createNoticeModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Tạo thông báo</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('createNoticeModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 18px;" id="createLiveSubtitle">Soạn thông báo học vụ mới</div>

      <form action="{{ route('admin.thongbao.store') }}" method="POST" id="createNoticeForm" data-confirm="Xác nhận phát hành thông báo đến phạm vi người nhận đã chọn?" data-submit="Phát hành">
        @csrf
        <input type="hidden" name="_modal" value="create" />
        <input type="hidden" name="status" id="createNoticeStatusHidden" value="{{ old('_modal') === 'create' ? old('status', 'Đã thông báo') : 'Đã thông báo' }}" />
        <input type="hidden" name="published_at" id="createNoticePublishedAtHidden" value="{{ old('_modal') === 'create' ? old('published_at', '') : '' }}" />
        @if($errors->any() && old('_modal') === 'create')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif

        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createNoticeTitle">Tiêu đề</label>
          <input
            type="text"
            id="createNoticeTitle"
            name="title"
            class="admin-modal-input"
            value="{{ old('_modal') === 'create' ? old('title') : '' }}"
            placeholder="VD: Thông báo lịch nghỉ lễ"
            oninput="document.getElementById('createLiveSubtitle').textContent = this.value.trim() || 'Soạn thông báo học vụ mới'"
            required
          />
        </div>

        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createNoticeScope">Phạm vi người nhận</label>
          <select id="createNoticeScope" name="scope" class="admin-modal-input" required>
            @foreach(['Toàn trường', 'Sinh viên', 'Giảng viên'] as $scOpt)
              <option value="{{ $scOpt }}" @selected(old('_modal') === 'create' && old('scope') === $scOpt)>{{ $scOpt }}</option>
            @endforeach
          </select>
        </div>

        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createNoticeContent">Nội dung</label>
          <textarea
            id="createNoticeContent"
            name="content"
            class="admin-modal-textarea"
            style="min-height: 112px;"
            placeholder="Nhập nội dung thông báo gửi đến người nhận..."
            required
          >{{ old('_modal') === 'create' ? old('content') : '' }}</textarea>
        </div>

        <div class="create-notice-footer">
          <button type="button" class="btn-admin-outline" style="height: 40px;" onclick="submitCreateNotice('Bản nháp')">
            Lưu bản nháp
          </button>
          <button type="button" class="btn-admin-outline" style="height: 40px;" onclick="openScheduleFromCreate()">
            Lên lịch
          </button>
          <button type="button" class="btn-admin-primary" style="height: 40px; justify-content: center;" onclick="submitCreateNotice('Đã thông báo')">
            Phát hành
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- POPUP 5: LÊN LỊCH PHÁT HÀNH (MỞ TỪ TẠO THÔNG BÁO HOẶC TỪ MENU 3 CHẤM) -->
  <div class="notice-light-overlay" id="scheduleNoticeModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Lên lịch phát hành</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeScheduleModal()">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 20px;" id="scheduleNoticeSubtitle">Thông báo lịch nghỉ lễ · Toàn trường</div>

      @if($errors->any() && old('_modal') === 'schedule')
        <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
          ⚠ {{ $errors->first() }}
        </div>
      @endif

      <div class="admin-modal-field">
        <label class="admin-modal-label" for="scheduleDateTimeInput">Thời điểm gửi</label>
        <input
          type="datetime-local"
          id="scheduleDateTimeInput"
          class="admin-modal-input"
          min="{{ now('Asia/Ho_Chi_Minh')->addMinute()->format('Y-m-d\TH:i') }}"
          required
        />
      </div>

      <!-- Form ẩn dùng khi lên lịch cho thông báo đã có sẵn -->
      <form id="existingScheduleForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="_modal" value="schedule" />
        <input type="hidden" name="_edit_id" id="existingScheduleIdHidden" />
        <input type="hidden" name="_subtitle" id="existingScheduleSubHidden" />
        <input type="hidden" name="published_at" id="existingSchedulePublishedAt" />
      </form>

      <div class="admin-modal-actions" style="margin-top: 32px;">
        <button type="button" class="btn-admin-primary" style="min-width: 170px; justify-content: center;" onclick="confirmSchedulePublish()">
          Xác nhận lên lịch
        </button>
      </div>
    </div>
  </div>

  <!-- POPUP 6: CHI TIẾT THÔNG BÁO (node 2233-292638) -->
  <div class="notice-light-overlay" id="detailNoticeModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Chi tiết thông báo</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('detailNoticeModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 18px;" id="detailNoticeSubtitle"></div>

      <div class="admin-modal-field">
        <label class="admin-modal-label">Phạm vi / Trạng thái</label>
        <input type="text" id="detailNoticeScopeStatus" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Ngày đăng</label>
        <input type="text" id="detailNoticeDate" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Nội dung</label>
        <textarea id="detailNoticeContent" class="admin-modal-textarea" style="min-height: 112px;" readonly></textarea>
      </div>

      <div class="admin-modal-actions" style="margin-top: 24px;">
        <button type="button" class="btn-admin-primary" style="min-width: 130px; justify-content: center;" onclick="switchNoticeDetailToEdit()">
          Chỉnh sửa
        </button>
      </div>
    </div>
  </div>

  <!-- POPUP 7: CHỈNH SỬA THÔNG BÁO (node 2233-292655) -->
  <div class="notice-light-overlay" id="editNoticeModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Chỉnh sửa thông báo</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('editNoticeModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 18px;" id="editNoticeSubtitle"></div>

      <form id="editNoticeForm" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="_modal" value="edit" />
        <input type="hidden" name="_edit_id" id="editNoticeIdHidden" />
        @if($errors->any() && old('_modal') === 'edit')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editNoticeTitle">Tiêu đề</label>
          <input type="text" id="editNoticeTitle" name="title" class="admin-modal-input" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editNoticeScope">Phạm vi người nhận</label>
          <select id="editNoticeScope" name="scope" class="admin-modal-input" required>
            <option value="Toàn trường">Toàn trường</option>
            <option value="Sinh viên">Sinh viên</option>
            <option value="Giảng viên">Giảng viên</option>
          </select>
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editNoticeContent">Nội dung cập nhật</label>
          <textarea id="editNoticeContent" name="content" class="admin-modal-textarea" style="min-height: 112px;" required></textarea>
        </div>

        <div class="admin-modal-actions" style="margin-top: 24px;">
          <button type="button" class="btn-admin-outline" style="min-width: 96px;" onclick="closeNoticePopup('editNoticeModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary" style="min-width: 140px; justify-content: center;">Lưu thay đổi</button>
        </div>
      </form>
    </div>
  </div>

  <!-- POPUP 8: XÓA THÔNG BÁO (node 2233-292674) -->
  <div class="notice-light-overlay" id="deleteNoticeModal">
    <div class="notice-popup-card">
      <div class="admin-modal-head" style="margin-bottom: 4px;">
        <h3 class="admin-modal-title">Xóa thông báo?</h3>
        <button type="button" class="btn-admin-outline" style="height:32px; padding:0 14px; font-size:12px;" onclick="closeNoticePopup('deleteNoticeModal')">Đóng</button>
      </div>
      <div style="font-size: 12.5px; color: #7b8794; margin-bottom: 16px;" id="deleteNoticeSummary"></div>
      <p style="font-size: 13px; color: #5b6673; line-height: 1.55;">
        Thông báo sẽ được gỡ khỏi danh sách quản lý. Hãy xác nhận trước khi tiếp tục.
      </p>
      <form id="deleteNoticeForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="admin-modal-actions" style="margin-top: 24px;">
          <button type="button" class="btn-admin-outline" style="min-width: 96px;" onclick="closeNoticePopup('deleteNoticeModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary" style="min-width: 140px; justify-content: center;">Xác nhận xóa</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  let activeNotice = null;
  let scheduleSourceMode = 'existing'; // 'create' | 'existing'

  function openNoticePopup(id) {
    document.getElementById(id).classList.add('open');
  }

  function closeNoticePopup(id) {
    document.getElementById(id).classList.remove('open');
  }

  // 1. Lọc theo phạm vi & trạng thái từ Popup
  function applyScopeFilter(scopeVal) {
    document.getElementById('hiddenScopeInput').value = scopeVal;
    document.getElementById('noticeFilterForm').submit();
  }

  function applyStatusFilter(statusVal) {
    document.getElementById('hiddenStatusInput').value = statusVal;
    document.getElementById('noticeFilterForm').submit();
  }

  // 2. Tạo thông báo (Lưu bản nháp / Phát hành / Lên lịch)
  function openCreateNoticeModal() {
    openNoticePopup('createNoticeModal');
  }

  function submitCreateNotice(targetStatus) {
    const form = document.getElementById('createNoticeForm');
    if (!form.reportValidity()) return;
    document.getElementById('createNoticeStatusHidden').value = targetStatus;
    document.getElementById('createNoticePublishedAtHidden').value = '';
    if (targetStatus === 'Đã thông báo') {
      form.dataset.confirm = 'Gửi “' + document.getElementById('createNoticeTitle').value.trim() + '” đến ' + document.getElementById('createNoticeScope').value + '?';
      form.dataset.submit = 'Phát hành';
      form.requestSubmit();
    } else {
      form.submit();
    }
  }

  function suggestSchedule(previous) {
    const input = document.getElementById('scheduleDateTimeInput');
    const later = "{{ now('Asia/Ho_Chi_Minh')->addMinutes(15)->format('Y-m-d\TH:i') }}";
    input.value = previous && previous >= input.min ? previous : later;
  }

  function openScheduleFromCreate() {
    const form = document.getElementById('createNoticeForm');
    if (!form.reportValidity()) return;

    scheduleSourceMode = 'create';
    const title = document.getElementById('createNoticeTitle').value.trim();
    const scope = document.getElementById('createNoticeScope').value;
    document.getElementById('scheduleNoticeSubtitle').textContent = title + ' · ' + scope;
    suggestSchedule();

    closeNoticePopup('createNoticeModal');
    openNoticePopup('scheduleNoticeModal');
  }

  function closeScheduleModal() {
    closeNoticePopup('scheduleNoticeModal');
    if (scheduleSourceMode === 'create') {
      openNoticePopup('createNoticeModal');
    }
  }

  function confirmSchedulePublish() {
    const dtVal = document.getElementById('scheduleDateTimeInput').value;
    if (!document.getElementById('scheduleDateTimeInput').reportValidity()) return;
    if (!dtVal) return;

    if (scheduleSourceMode === 'create') {
      document.getElementById('createNoticeStatusHidden').value = 'Đã lên lịch';
      document.getElementById('createNoticePublishedAtHidden').value = dtVal;
      document.getElementById('createNoticeForm').submit();
    } else if (activeNotice) {
      const form = document.getElementById('existingScheduleForm');
      form.action = '/admin/thong-bao/' + activeNotice.id + '/len-lich';
      document.getElementById('existingScheduleIdHidden').value = activeNotice.id;
      document.getElementById('existingScheduleSubHidden').value = activeNotice.title + ' · ' + (activeNotice.scope || '');
      document.getElementById('existingSchedulePublishedAt').value = dtVal;
      form.submit();
    }
  }

  // 3. Menu Thao tác thông báo (dấu 3 chấm)
  function openNoticeActionsModal(item) {
    activeNotice = item;
    document.getElementById('actionNoticeSubtitle').textContent = item.title;
    document.getElementById('quickPublishForm').action = '/admin/thong-bao/' + item.id + '/phat-hanh';
    document.getElementById('quickPublishLabel').textContent =
      item.status === 'Bản nháp' ? 'Phát hành ngay' : 'Phát hành / Gửi lại';
    openNoticePopup('actionNoticeModal');
  }

  function triggerNoticeAction(action) {
    if (!activeNotice) return;
    closeNoticePopup('actionNoticeModal');

    if (action === 'detail') openNoticeDetail(activeNotice);
    if (action === 'edit') openNoticeEdit(activeNotice);
    if (action === 'delete') openNoticeDelete(activeNotice);
    if (action === 'schedule') {
      scheduleSourceMode = 'existing';
      document.getElementById('scheduleNoticeSubtitle').textContent = activeNotice.title + ' · ' + activeNotice.scope;
      suggestSchedule(activeNotice.datetime_input);
      openNoticePopup('scheduleNoticeModal');
    }
  }

  // 4. Xem chi tiết, Chỉnh sửa, Xóa
  function openNoticeDetail(item) {
    activeNotice = item;
    document.getElementById('detailNoticeSubtitle').textContent = item.title;
    document.getElementById('detailNoticeScopeStatus').value = item.scope + '  |  ' + item.status;
    document.getElementById('detailNoticeDate').value = item.date_str !== '—'
      ? (item.date_str + ' ' + item.time_str)
      : 'Chưa đăng (Bản nháp)';
    document.getElementById('detailNoticeContent').value = item.content;
    openNoticePopup('detailNoticeModal');
  }

  function switchNoticeDetailToEdit() {
    if (!activeNotice) return;
    closeNoticePopup('detailNoticeModal');
    openNoticeEdit(activeNotice);
  }

  function openNoticeEdit(item) {
    activeNotice = item;
    document.getElementById('editNoticeForm').action = '/admin/thong-bao/' + item.id;
    document.getElementById('editNoticeIdHidden').value = item.id;
    document.getElementById('editNoticeSubtitle').textContent = item.title;
    document.getElementById('editNoticeTitle').value = item.title;
    const scope = document.getElementById('editNoticeScope');
    while (scope.options.length > 3) scope.remove(3);
    if (![...scope.options].some(option => option.value === item.scope)) {
      scope.add(new Option(item.scope, item.scope));
    }
    scope.value = item.scope;
    document.getElementById('editNoticeContent').value = item.content;
    openNoticePopup('editNoticeModal');
  }

  function openNoticeDelete(item) {
    activeNotice = item;
    document.getElementById('deleteNoticeForm').action = '/admin/thong-bao/' + item.id;
    document.getElementById('deleteNoticeSummary').textContent = item.title;
    openNoticePopup('deleteNoticeModal');
  }

  window.addEventListener('click', function (e) {
    document.querySelectorAll('.notice-light-overlay.open').forEach(overlay => {
      if (e.target === overlay) {
        overlay.classList.remove('open');
      }
    });
  });

  @if($errors->any() && old('_modal') === 'create')
    openCreateNoticeModal();
    @if($errors->has('published_at'))
      openScheduleFromCreate();
      document.getElementById('scheduleDateTimeInput').value = @json(old('published_at'));
    @endif
  @elseif($errors->any() && old('_modal') === 'edit' && old('_edit_id'))
    openNoticeEdit({
      id: @json(old('_edit_id')),
      title: @json(old('title', '')),
      scope: @json(old('scope', 'Toàn trường')),
      content: @json(old('content', '')),
    });
  @elseif($errors->any() && old('_modal') === 'schedule' && old('_edit_id'))
    activeNotice = { id: @json(old('_edit_id')), title: @json(old('_subtitle', '')), scope: '' };
    scheduleSourceMode = 'existing';
    document.getElementById('scheduleNoticeSubtitle').textContent = @json(old('_subtitle', ''));
    document.getElementById('scheduleDateTimeInput').value = @json(old('published_at', ''));
    openNoticePopup('scheduleNoticeModal');
  @endif
</script>
@endpush
