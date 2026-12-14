@extends('layouts.admin')

@section('title', 'EduManager — Hồ sơ Quản trị viên')

@section('sidebar_note')
<strong>Hồ sơ quản trị viên</strong>
<p>Quản lý thông tin tài khoản và bảo mật đăng nhập Phòng Đào tạo.</p>
@endsection

@section('content')
  <div class="breadcrumb">
    <span>{{ auth()->user()->unit ?: 'Phòng Đào tạo' }}</span> &nbsp;/&nbsp; <b>Hồ sơ</b>
  </div>

  <div class="page-header" style="margin-top: 14px;">
    <div>
      <h1 class="page-title">Hồ sơ cá nhân</h1>
      <p class="page-subtitle">Xem thông tin định danh, liên hệ và bảo mật tài khoản quản trị.</p>
    </div>
    <div style="display: flex; align-items: center; gap: 10px;">
      <button type="button" class="btn-subtle" onclick="openChangePasswordModal()" style="display: inline-flex; align-items: center; gap: 8px; color: #17324d; border: 1px solid #cbd5e1; background: #ffffff; font-weight: 500;">
        <span>🔒</span> Đổi mật khẩu
      </button>
    </div>
  </div>

  @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
  <div class="profile-banner">
    <div class="profile-banner-left">
      <div class="profile-avatar-large">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
      <div>
        <div class="profile-banner-title">{{ auth()->user()->name }}</div>
        <div class="profile-banner-meta">
          <span>Mã tài khoản: <strong>{{ auth()->user()->username }}</strong></span>
          <span class="bullet">•</span>
          <span>Phòng Đào tạo</span>
          <span class="bullet">•</span>
          <span>Quản trị viên</span>
        </div>
      </div>
    </div>
    <div>
      <span class="profile-status-badge">Đang hoạt động</span>
    </div>
  </div>

  <div class="profile-grid">
    <div class="profile-card">
      <div class="profile-card-header">
        <div>
          <div class="profile-card-title">Thông tin tài khoản</div>
          <div class="profile-card-subtitle">Thông tin định danh hệ thống EduManager</div>
        </div>
      </div>
      <div class="profile-fields-2col">
        <div class="profile-field-item">
          <span class="profile-field-label">Họ và tên</span>
          <span class="profile-field-value">{{ auth()->user()->name }}</span>
        </div>
        <div class="profile-field-item">
          <span class="profile-field-label">Tên đăng nhập</span>
          <span class="profile-field-value">{{ auth()->user()->username }}</span>
        </div>
      </div>
      <div class="profile-divider"></div>
      <div class="profile-fields-2col">
        <div class="profile-field-item">
          <span class="profile-field-label">Đơn vị</span>
          <span class="profile-field-value">Phòng Đào tạo</span>
        </div>
        <div class="profile-field-item">
          <span class="profile-field-label">Vai trò</span>
          <span class="profile-field-value">Quản trị viên</span>
        </div>
      </div>
    </div>

    <div class="profile-card">
      <div class="profile-card-header">
        <div>
          <div class="profile-card-title">Bảo mật & Liên hệ</div>
          <div class="profile-card-subtitle">Thông tin liên hệ và đổi mật khẩu định kỳ</div>
        </div>
      </div>
      <div class="profile-contact-list">
        <details @if($errors->contact->any()) open @endif>
          <summary class="btn-subtle" style="cursor:pointer">Cập nhật thông tin liên hệ</summary>
          <form method="post" action="{{ route('admin.contact') }}" style="display:grid;gap:12px;padding:12px 0">
            @csrf @method('PATCH')
            @if($errors->contact->any())<p role="alert">{{ $errors->contact->first() }}</p>@endif
            @foreach(['email'=>'Email công tác','phone'=>'Điện thoại','address'=>'Phòng làm việc','current_password'=>'Mật khẩu hiện tại'] as $field=>$label)
              <label style="display:grid;gap:6px">{{ $label }}
                <input style="border:1px solid #d6e2ec;padding:10px;border-radius:8px" type="{{ $field==='current_password'?'password':($field==='email'?'email':'text') }}" name="{{ $field }}" value="{{ $field==='current_password'?'':old($field,auth()->user()->$field) }}" @required(in_array($field,['current_password','email']))>
              </label>
            @endforeach
            <button class="btn-subtle">Lưu liên hệ</button>
          </form>
        </details>
        <div class="profile-contact-row">Điện thoại · {{ auth()->user()->phone ?: 'Chưa cập nhật' }}</div>
        <div class="profile-contact-row">
          <div class="profile-contact-icon icon-mail">✉</div>
          <div>
            <div class="profile-field-label">Email công tác</div>
            <div class="profile-field-value">{{ auth()->user()->email }}</div>
          </div>
        </div>
        <div class="profile-divider" style="margin: 4px 0;"></div>
        <div class="profile-contact-row">
          <div class="profile-contact-icon icon-office">🏢</div>
          <div>
            <div class="profile-field-label">Phòng làm việc</div>
            <div class="profile-field-value">{{ auth()->user()->address ?: 'Chưa cập nhật' }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @include('components.change-password-modal')
@endsection
