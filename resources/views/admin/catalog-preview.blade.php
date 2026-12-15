@extends('layouts.admin-preview')

@section('title', $catalog['title'])

@section('content')
    <div class="breadcrumb">Phòng Đào tạo / <b>{{ $catalog['title'] }}</b></div>
    <section class="page-heading">
        <div><h1>{{ $catalog['title'] }}</h1><p class="subtitle">{{ $catalog['description'] }}</p></div>
        <button type="button" class="primary-button" data-create>＋ {{ $catalog['create'] }}</button>
    </section>
    @if ($screen === 'dot-dang-ky')
        <section class="gate-banner">
            <span><strong>ⓘ Quản lý độc lập với học kỳ.</strong> Mỗi đợt có thời gian mở, đóng và trạng thái riêng.</span>
            <label class="gate-switch"><strong>Trạng thái cổng</strong><input type="checkbox" role="switch" data-gate disabled><span data-gate-state>OFF</span></label>
        </section>
    @endif
    <div class="flash" role="status" data-feedback hidden></div>
    <section class="list-panel" aria-label="Danh sách {{ mb_strtolower($catalog['title']) }}">
        @if ($screen === 'nguoi-dung')
            <div class="role-tabs" role="group" aria-label="Nhóm tài khoản">
                @foreach (['Sinh viên' => 'SV', 'Giảng viên' => 'GV', 'Quản trị viên' => 'Admin'] as $role => $label)
                    <button type="button" class="secondary-button" data-role="{{ $role }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
        @endif
        <div class="list-toolbar">
            <div class="toolbar-left">
                <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" data-search aria-label="Tìm kiếm" placeholder="{{ $catalog['hint'] }}"></label>
                @foreach ($catalog['filters'] as $key => $options)
                    @php
                        [$label, $all] = match ($key) {
                            'role' => $screen === 'ho-so' ? ['Loại hồ sơ', 'Tất cả hồ sơ'] : ['Vai trò', 'Tất cả vai trò'],
                            'term' => ['Học kỳ', 'Tất cả học kỳ'],
                            default => [$screen === 'dot-dang-ky' ? 'Trạng thái cấu hình' : 'Trạng thái', 'Tất cả trạng thái'],
                        };
                    @endphp
                    <select class="filter-select" aria-label="{{ $label }}" data-filter="{{ $key }}">
                        @if ($screen !== 'nguoi-dung' || $key !== 'role')<option value="">{{ $all }}</option>@endif
                        @foreach ($options as $value => $option)<option value="{{ $key === 'term' && $screen === 'dot-dang-ky' ? $value : $option }}">{{ $option }}</option>@endforeach
                    </select>
                @endforeach
            </div>
            <span class="count-label" data-total></span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr>@foreach ($catalog['columns'] as $label)<th scope="col">{{ $label }}</th>@endforeach<th scope="col">Thao tác</th></tr></thead>
                <tbody data-rows></tbody>
            </table>
        </div>
        <div class="table-footer">
            <span class="pagination-info" data-range></span>
            <nav class="pagination" aria-label="Phân trang" data-pages></nav>
            <span class="pagination-info">10 / trang</span>
        </div>
    </section>

    <dialog id="record-dialog" class="preview-dialog" aria-labelledby="record-title">
        <form data-editor autocomplete="off">
            <h2 id="record-title"></h2>
            <p class="dialog-description">{{ $catalog['description'] }}</p>
            <div class="preview-fields">
                @if ($screen === 'ho-so')
                    <div data-account-picker>
                        <label>Tìm tài khoản liên kết
                            <input type="search" data-account-search placeholder="Nhập tên đăng nhập, họ tên hoặc email" maxlength="100">
                        </label>
                        <label>Tài khoản liên kết
                            <select name="user_id" data-account-select required><option value="">Chọn tài khoản</option></select>
                        </label>
                        <p class="panel-caption">Chọn tài khoản cùng vai trò và chưa có hồ sơ.</p>
                    </div>
                    <p class="panel-caption" data-linked-account hidden></p>
                @endif
                @foreach ($catalog['fields'] as $key => $field)
                    @php([$label, $type, $required] = array_pad($field, 3, null))
                    @php($type = $screen === 'dot-dang-ky' && $key === 'term' ? $catalog['filters']['term'] : $type)
                    <label data-field="{{ $key }}">{{ $label }}
                        @if (is_array($type))
                            <select name="{{ $key }}" @required($required !== false)>
                                <option value="">Chọn {{ mb_strtolower($label) }}</option>
                                @foreach ($type as $value => $option)<option value="{{ $key === 'term' && $screen === 'dot-dang-ky' ? $value : $option }}">{{ $option }}</option>@endforeach
                            </select>
                        @else
                            <input name="{{ $key }}" type="{{ $type ?? 'text' }}" @required($required !== false)
                                @if ($type === 'number') min="{{ $screen === 'dot-dang-ky' ? 0 : 1 }}" max="{{ $screen === 'dot-dang-ky' ? 2147483647 : 30 }}" @endif
                                @if ($type === 'password') minlength="8" autocomplete="new-password" @endif>
                        @endif
                    </label>
                @endforeach
            </div>
            <p class="form-error" role="alert" data-form-error hidden></p>
            <div class="dialog-footer">
                <button type="button" class="secondary-button" data-close>Hủy</button>
                <button class="primary-button" type="submit" data-save>Lưu thay đổi</button>
            </div>
        </form>
    </dialog>

    @if ($screen === 'ho-so')
        <dialog id="profile-details" class="preview-dialog" aria-labelledby="profile-details-title">
            <h2 id="profile-details-title"></h2>
            <p class="profile-details-subtitle" data-profile-identity></p>
            <section class="profile-details-section" aria-labelledby="profile-information-title">
                <h3 id="profile-information-title"></h3>
                <dl class="record-details" data-profile-information></dl>
            </section>
            <section class="profile-details-section" aria-labelledby="profile-contact-title">
                <h3 id="profile-contact-title">Thông tin liên hệ</h3>
                <dl class="record-details" data-profile-contact></dl>
            </section>
            <form method="dialog" class="dialog-footer"><button class="primary-button" autofocus>Đóng</button></form>
        </dialog>

        <dialog id="profile-type" class="preview-dialog" aria-labelledby="profile-type-title">
            <h2 id="profile-type-title">Tạo hồ sơ</h2><p>Chọn loại hồ sơ cần tạo.</p>
            <div class="dialog-actions">
                <button type="button" class="primary-button" data-profile-type="Sinh viên">Tạo hồ sơ sinh viên</button>
                <button type="button" class="primary-button" data-profile-type="Giảng viên">Tạo hồ sơ giảng viên</button>
            </div>
            <form method="dialog" class="dialog-footer"><button class="secondary-button">Hủy</button></form>
        </dialog>
    @endif

    <dialog id="action-dialog" class="preview-dialog" aria-labelledby="action-title">
        <h2 id="action-title"></h2>
        <dl class="record-details" data-details></dl>
        <div class="dialog-actions">
            <button type="button" class="primary-button" data-edit>Chỉnh sửa {{ $catalog['single'] }}</button>
            @if ($screen === 'nguoi-dung')
                <button type="button" class="secondary-button" data-toggle></button>
                <button type="button" class="secondary-button" data-reset>Đặt lại mật khẩu</button>
                  <button type="button" class="secondary-button" data-guide>Gửi hướng dẫn qua email</button>
            @endif
            <button type="button" class="secondary-button" data-remove>Xóa {{ $catalog['single'] }}</button>
        </div>
        <form method="dialog" class="dialog-footer"><button class="secondary-button">Đóng</button></form>
    </dialog>

    <dialog id="confirm-dialog" class="preview-dialog" aria-labelledby="confirm-title">
        <form data-confirm>
            <h2 id="confirm-title"></h2>
            <p data-confirm-description></p>
            <p class="form-error" role="alert" data-confirm-error hidden></p>
            <label data-new-password hidden>Mật khẩu mới
                <input name="new_password" type="password" minlength="8" autocomplete="new-password" disabled>
            </label>
            <div class="dialog-footer">
                <button type="button" class="secondary-button" data-close>Hủy</button>
                <button class="primary-button" type="submit">Xác nhận</button>
            </div>
        </form>
    </dialog>

    <script>window.eduAdminPreview = @js([
        'screen' => $screen,
        'catalog' => $catalog,
        'usersApi' => $screen === 'nguoi-dung' ? route('admin.users.index', absolute: false) : null,
        'profilesApi' => $screen === 'ho-so' ? route('admin.profiles.index', absolute: false) : null,
        'coursesApi' => $screen === 'mon-hoc' ? route('admin.courses.index', absolute: false) : null,
        'periodsApi' => $screen === 'dot-dang-ky' ? route('admin.periods.index', absolute: false) : null,
        'periodDefaults' => $screen === 'dot-dang-ky' ? [
            'minCredits' => \App\Models\RegistrationPeriod::DEFAULT_MIN_CREDITS,
            'maxCredits' => \App\Models\RegistrationPeriod::DEFAULT_MAX_CREDITS,
        ] : null,
    ]);</script>
@endsection
