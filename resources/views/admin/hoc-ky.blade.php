@extends('layouts.admin-preview')

@section('title', 'Quản lý Học kỳ')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/edumanager.css') }}" />
<style>.sidebar { display: block; }</style>
@endpush

@section('content')
  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <span>Phòng Đào tạo</span> &nbsp;/&nbsp; <b>Học kỳ</b>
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
      <h1>Học kỳ</h1>
      <p class="subtitle">Quản lý thời gian và trạng thái các học kỳ của năm học.</p>
    </div>
    <button type="button" class="btn-admin-primary" onclick="openCreateModal()">
      <span>+</span>
      <span>Tạo học kỳ</span>
    </button>
  </div>

  <!-- Table Card -->
  <section class="semester-card">
    <!-- Toolbar: Tìm kiếm & Lọc trạng thái -->
    <form action="{{ route('admin.hocky') }}" method="GET" class="semester-toolbar" id="filterForm">
      <div class="semester-toolbar-left">
        <div class="semester-search">
          <span>⌕</span>
          <input
            type="text"
            name="q"
            value="{{ $keyword }}"
            placeholder="Tìm theo mã hoặc tên học kỳ"
            aria-label="Tìm theo mã hoặc tên học kỳ"
          />
          @if($keyword !== '')
            <a href="{{ route('admin.hocky', $statusFilter ? ['status' => $statusFilter] : []) }}" style="text-decoration:none; color:#9aa5b1; font-size:14px;" title="Xóa từ khóa">&times;</a>
          @endif
        </div>

        <select name="status" class="semester-select" aria-label="Lọc theo trạng thái" onchange="document.getElementById('filterForm').submit()">
          <option value="">Tất cả trạng thái</option>
          <option value="Đang diễn ra" {{ $statusFilter === 'Đang diễn ra' ? 'selected' : '' }}>Đang diễn ra</option>
          <option value="Sắp diễn ra" {{ $statusFilter === 'Sắp diễn ra' ? 'selected' : '' }}>Sắp diễn ra</option>
          <option value="Đã kết thúc" {{ $statusFilter === 'Đã kết thúc' ? 'selected' : '' }}>Đã kết thúc</option>
        </select>

        <button type="submit" class="btn-admin-outline" style="height: 38px; padding: 0 14px; font-size: 12.5px;">Tìm kiếm</button>
      </div>

      <div class="semester-total">
        Tổng: <strong>{{ $totalCount }} học kỳ</strong>
      </div>
    </form>

    <!-- Data Table -->
    <table class="semester-table">
      <thead>
        <tr>
          <th style="width: 18%;">Mã học kỳ</th>
          <th style="width: 26%;">Tên học kỳ</th>
          <th style="width: 16%;">Ngày bắt đầu</th>
          <th style="width: 16%;">Ngày kết thúc</th>
          <th style="width: 16%;">Trạng thái</th>
          <th style="width: 8%; text-align: center;">Thao tác</th>
        </tr>
      </thead>
      <tbody>
        @forelse($semesters as $sem)
          @php
            $badgeClass = match ($sem['status']) {
                'Đang diễn ra' => 'running',
                'Sắp diễn ra' => 'upcoming',
                default => 'ended',
            };
          @endphp
          <tr>
            <td>
              <a href="javascript:void(0)"
                 class="semester-code-link"
                 onclick='openDetailModal(@json($sem))'>
                {{ $sem['semester_code'] }}
              </a>
            </td>
            <td>
              <div class="semester-name-main">{{ $sem['semester_name'] }}</div>
              <div class="semester-year-sub">Năm học {{ $sem['academic_year'] }}</div>
            </td>
            <td>{{ $sem['start_date_fmt'] }}</td>
            <td>{{ $sem['end_date_fmt'] }}</td>
            <td>
              <span class="status-pill {{ $badgeClass }}">{{ $sem['status'] }}</span>
            </td>
            <td style="text-align: center;">
              <div class="action-menu-wrap">
                <button type="button" class="action-dots-btn" onclick="toggleActionMenu(event, {{ $sem['id'] }})" aria-label="Thao tác">
                  ···
                </button>
                <div class="action-dropdown" id="actionMenu-{{ $sem['id'] }}">
                  <button type="button" class="action-dropdown-item" onclick='openDetailModal(@json($sem))'>
                    <span>👁</span> Xem chi tiết
                  </button>
                  <button type="button" class="action-dropdown-item" onclick='openEditModal(@json($sem))'>
                    <span>✎</span> Chỉnh sửa
                  </button>
                  <button type="button" class="action-dropdown-item danger" onclick='openDeleteModal(@json($sem))'>
                    <span>🗑</span> Xóa học kỳ
                  </button>
                </div>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align: center; padding: 36px 20px; color: #7b8794;">
              Không tìm thấy học kỳ nào phù hợp với điều kiện tìm kiếm.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Table Footer & Pagination -->
    <div class="table-footer">
      <div>
        Hiển thị {{ $fromItem }}–{{ $toItem }} trong tổng số {{ $totalCount }} học kỳ
      </div>
      <div class="pagination">
        @if($currentPage > 1)
          <a class="page-button" style="text-decoration:none;" href="{{ route('admin.hocky', array_merge(request()->query(), ['page' => $currentPage - 1])) }}">&lsaquo;</a>
        @else
          <span class="page-button" style="opacity:0.45; cursor:default;">&lsaquo;</span>
        @endif

        @for($p = 1; $p <= $totalPages; $p++)
          <a class="page-button {{ $p === $currentPage ? 'active' : '' }}" style="text-decoration:none;" href="{{ route('admin.hocky', array_merge(request()->query(), ['page' => $p])) }}">{{ $p }}</a>
        @endfor

        @if($currentPage < $totalPages)
          <a class="page-button" style="text-decoration:none;" href="{{ route('admin.hocky', array_merge(request()->query(), ['page' => $currentPage + 1])) }}">&rsaquo;</a>
        @else
          <span class="page-button" style="opacity:0.45; cursor:default;">&rsaquo;</span>
        @endif

        <span class="page-size-label">10 / trang</span>
      </div>
    </div>
  </section>

  <!-- 1. MODAL TẠO HỌC KỲ -->
  <div class="admin-modal-overlay" id="createModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head">
        <h3 class="admin-modal-title">Tạo học kỳ</h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('createModal')">&times;</button>
      </div>
      <form action="{{ route('admin.hocky.store') }}" method="POST">
        @csrf
        <input type="hidden" name="_modal" value="create" />
        @if($errors->any() && old('_modal') === 'create')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createCode">Mã học kỳ *</label>
          <input type="text" id="createCode" name="semester_code" class="admin-modal-input" value="{{ old('_modal') === 'create' ? old('semester_code') : '' }}" placeholder="VD: HK1-2027-2028" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createName">Tên học kỳ / Năm học *</label>
          <input type="text" id="createName" name="semester_full_name" class="admin-modal-input" value="{{ old('_modal') === 'create' ? old('semester_full_name') : '' }}" placeholder="VD: Học kỳ 1 · Năm học 2027–2028" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createStart">Ngày bắt đầu *</label>
          <input type="date" id="createStart" name="start_date" class="admin-modal-input" value="{{ old('_modal') === 'create' ? old('start_date') : '' }}" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createEnd">Ngày kết thúc *</label>
          <input type="date" id="createEnd" name="end_date" class="admin-modal-input" value="{{ old('_modal') === 'create' ? old('end_date') : '' }}" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="createStatus">Trạng thái *</label>
          <select id="createStatus" name="status" class="admin-modal-input" required>
            @foreach(['Sắp diễn ra', 'Đang diễn ra', 'Đã kết thúc'] as $stOpt)
              <option value="{{ $stOpt }}" @selected(old('_modal') === 'create' && old('status') === $stOpt)>{{ $stOpt }}</option>
            @endforeach
          </select>
        </div>
        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeModal('createModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary">Tạo học kỳ</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 2. MODAL CHI TIẾT HỌC KỲ -->
  <div class="admin-modal-overlay" id="detailModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head">
        <h3 class="admin-modal-title">Chi tiết học kỳ</h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('detailModal')">&times;</button>
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Mã học kỳ</label>
        <input type="text" id="detailCode" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Tên học kỳ / Năm học</label>
        <input type="text" id="detailName" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Ngày bắt đầu</label>
        <input type="text" id="detailStart" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Ngày kết thúc</label>
        <input type="text" id="detailEnd" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-field">
        <label class="admin-modal-label">Trạng thái</label>
        <input type="text" id="detailStatus" class="admin-modal-input" readonly />
      </div>
      <div class="admin-modal-actions">
        <button type="button" class="btn-admin-outline" onclick="closeModal('detailModal')">Đóng</button>
        <button type="button" class="btn-admin-primary" onclick="switchDetailToEdit()">Chỉnh sửa</button>
      </div>
    </div>
  </div>

  <!-- 3. MODAL CHỈNH SỬA HỌC KỲ -->
  <div class="admin-modal-overlay" id="editModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head">
        <h3 class="admin-modal-title">Chỉnh sửa học kỳ</h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('editModal')">&times;</button>
      </div>
      <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="_modal" value="edit" />
        <input type="hidden" name="_edit_id" id="editSemIdHidden" value="{{ old('_modal') === 'edit' ? old('_edit_id') : '' }}" />
        @if($errors->any() && old('_modal') === 'edit')
          <div data-validation-summary role="alert" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 12px;border-radius:8px;margin-bottom:12px;font-size:12.5px;">
            ⚠ {{ $errors->first() }}
          </div>
        @endif
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editCode">Mã học kỳ</label>
          <input type="text" id="editCode" name="semester_code" class="admin-modal-input" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editName">Tên học kỳ / Năm học</label>
          <input type="text" id="editName" name="semester_full_name" class="admin-modal-input" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editStart">Ngày bắt đầu</label>
          <input type="date" id="editStart" name="start_date" class="admin-modal-input" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editEnd">Ngày kết thúc</label>
          <input type="date" id="editEnd" name="end_date" class="admin-modal-input" required />
        </div>
        <div class="admin-modal-field">
          <label class="admin-modal-label" for="editStatus">Trạng thái</label>
          <select id="editStatus" name="status" class="admin-modal-input" required>
            <option value="Sắp diễn ra">Sắp diễn ra</option>
            <option value="Đang diễn ra">Đang diễn ra</option>
            <option value="Đã kết thúc">Đã kết thúc</option>
          </select>
        </div>
        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeModal('editModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary">Lưu thay đổi</button>
        </div>
      </form>
    </div>
  </div>

  <!-- 4. MODAL XÓA HỌC KỲ -->
  <div class="admin-modal-overlay" id="deleteModal">
    <div class="admin-modal-card">
      <div class="admin-modal-head">
        <h3 class="admin-modal-title">Xóa học kỳ?</h3>
        <button type="button" class="admin-modal-close" onclick="closeModal('deleteModal')">&times;</button>
      </div>
      <div style="font-size: 13.5px; font-weight: 600; color: #17324d; margin-bottom: 8px;" id="deleteSummary">
        HK1-2022-2023 · Học kỳ 1
      </div>
      <p style="font-size: 13px; color: #5b6673; line-height: 1.55;">
        Bản ghi sẽ được gỡ khỏi danh mục học kỳ. Thao tác này không thể hoàn tác.
      </p>
      <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')
        <div class="admin-modal-actions">
          <button type="button" class="btn-admin-outline" onclick="closeModal('deleteModal')">Hủy</button>
          <button type="submit" class="btn-admin-primary" style="background: #dc2626;">Xác nhận xóa</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  let currentDetailItem = null;

  function closeAllMenus() {
    document.querySelectorAll('.action-dropdown').forEach(el => el.classList.remove('open'));
  }

  function toggleActionMenu(event, id) {
    event.stopPropagation();
    const menu = document.getElementById('actionMenu-' + id);
    const isOpen = menu.classList.contains('open');
    closeAllMenus();
    if (!isOpen) {
      menu.classList.add('open');
    }
  }

  function openModal(id) {
    closeAllMenus();
    document.getElementById(id).classList.add('open');
  }

  function closeModal(id) {
    document.getElementById(id).classList.remove('open');
  }

  function openCreateModal() {
    openModal('createModal');
  }

  function openDetailModal(sem) {
    currentDetailItem = sem;
    document.getElementById('detailCode').value = sem.semester_code;
    document.getElementById('detailName').value = sem.full_label;
    document.getElementById('detailStart').value = sem.start_date_fmt;
    document.getElementById('detailEnd').value = sem.end_date_fmt;
    document.getElementById('detailStatus').value = sem.status;
    openModal('detailModal');
  }

  function switchDetailToEdit() {
    if (!currentDetailItem) return;
    closeModal('detailModal');
    openEditModal(currentDetailItem);
  }

  function openEditModal(sem) {
    document.getElementById('editForm').action = '/admin/hoc-ky/' + sem.id;
    document.getElementById('editSemIdHidden').value = sem.id;
    document.getElementById('editCode').value = sem.semester_code;
    document.getElementById('editName').value = sem.full_label;
    document.getElementById('editStart').value = sem.start_date;
    document.getElementById('editEnd').value = sem.end_date;
    document.getElementById('editStatus').value = sem.status;
    openModal('editModal');
  }

  function openDeleteModal(sem) {
    document.getElementById('deleteForm').action = '/admin/hoc-ky/' + sem.id;
    document.getElementById('deleteSummary').textContent = sem.semester_code + ' · ' + sem.semester_name;
    openModal('deleteModal');
  }

  window.addEventListener('click', function (e) {
    if (!e.target.closest('.action-menu-wrap')) {
      closeAllMenus();
    }
    document.querySelectorAll('.admin-modal-overlay.open').forEach(overlay => {
      if (e.target === overlay) {
        overlay.classList.remove('open');
      }
    });
  });

  @if($errors->any() && old('_modal') === 'create')
    openCreateModal();
  @elseif($errors->any() && old('_modal') === 'edit' && old('_edit_id'))
    openEditModal({
      id: @json(old('_edit_id')),
      semester_code: @json(old('semester_code', '')),
      full_label: @json(old('semester_full_name', '')),
      start_date: @json(old('start_date', '')),
      end_date: @json(old('end_date', '')),
      status: @json(old('status', 'Sắp diễn ra')),
    });
  @endif
</script>
@endpush
