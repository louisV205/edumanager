@php
    $account = auth()->user();
    $adminAccount = $account->isAdmin();
    $person = $adminAccount ? null : ($account->isLecturer() ? $account->lecturer : $account->student);
    $displayName = $person?->fullname ?? $account->name;
    $code = $person?->lecturer_code ?? $person?->student_code ?? $account->username;
    $portal = $account->isLecturer() ? 'giang-vien' : 'sinhvien';
    $hasUnread = !$adminAccount && (isset($unreadCount) ? $unreadCount > 0
        : $account->notifications()->published()->wherePivotNull('archived_at')->wherePivot('is_read', false)->exists());
@endphp
<a class="edu-notices" href="{{ $adminAccount ? route('admin.thongbao') : url($portal.'/thong-bao') }}"
   aria-label="{{ $adminAccount ? 'Quản lý thông báo' : 'Thông báo' }}" title="{{ $hasUnread ? 'Có thông báo chưa đọc' : 'Thông báo' }}">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
        <circle cx="8" cy="8" r="6.4" stroke="currentColor"/><circle cx="8" cy="8" r="4.4" fill="currentColor"/>
    </svg>
    @if ($hasUnread)<span class="edu-unread" aria-hidden="true"></span>@endif
</a>
@if ($adminAccount)
    <div class="edu-account">
@else
    <a class="edu-account" href="{{ url($portal.'/ho-so') }}" aria-label="Mở hồ sơ cá nhân">
@endif
    <span class="edu-initial">{{ mb_strtoupper(mb_substr($displayName, 0, 1)) }}</span>
    <span class="edu-name">{{ $displayName }}
        <small>{{ $adminAccount ? 'Phòng Đào tạo · Quản trị viên' : ($account->isLecturer() ? 'Giảng viên' : 'Sinh viên').' · '.$code }}</small>
    </span>
@if ($adminAccount)
    </div>
@else
    </a>
@endif
<form class="edu-logout" method="post" action="{{ route('logout') }}" data-confirm="Bạn có chắc muốn đăng xuất khỏi EduManager?"
      data-heading="Đăng xuất khỏi tài khoản?" data-cancel="Ở lại" data-submit="Xác nhận" data-symbol="logout">
    @csrf
    <button type="submit">Đăng xuất</button>
</form>
