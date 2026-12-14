<?php

$roles = ['Sinh viên', 'Giảng viên', 'Quản trị viên'];
$accountStates = ['Đang hoạt động', 'Đã khóa'];
$profileStates = [
    'sinh-vien' => ['Đang học', 'Bảo lưu', 'Đã tốt nghiệp'],
    'giang-vien' => ['Đang công tác', 'Nghỉ phép', 'Ngừng công tác'],
];
$courseStates = ['Đang sử dụng', 'Ngừng sử dụng'];
$periodStates = \App\Models\RegistrationPeriod::STATUSES;

$people = [
    ['SV22A10001', 'Nguyễn An', 'Sinh viên', 'Lớp 22A · Công nghệ thông tin', '22a10001@student.example.edu', '0901 234 567', true],
    ['SV22A10002', 'Lê Minh Tú', 'Sinh viên', 'Lớp 22A · Công nghệ thông tin', '22a10002@student.example.edu', '0902 345 678', true],
    ['SV22A10003', 'Phạm Ngọc Thảo', 'Sinh viên', 'Lớp 22A · Công nghệ thông tin', '22a10003@student.example.edu', '', false],
    ['SV22B10018', 'Đỗ Minh Hải', 'Sinh viên', 'Lớp 22B · Kỹ thuật xây dựng', '22b10018@student.example.edu', '0905 678 901', true],
    ['SV23A10027', 'Vũ Thu Hương', 'Sinh viên', 'Lớp 23A · Công nghệ thông tin', '23a10027@student.example.edu', '0907 890 123', true],
    ['GV00128', 'Nguyễn Minh Anh', 'Giảng viên', 'Khoa Công nghệ thông tin', 'minhanh@example.edu', '0901 234 568', true],
    ['GV00131', 'Nguyễn Hoàng Long', 'Giảng viên', 'Khoa Công nghệ thông tin', 'hoanglong@example.edu', '0903 456 789', true],
    ['GV00142', 'Trần Quốc Nam', 'Giảng viên', 'Khoa Xây dựng', 'quocnam@example.edu', '0904 567 890', false],
    ['ADM0001', 'Trần Thu Hà', 'Quản trị viên', 'Phòng Đào tạo', 'thuha@example.edu', '', true],
    ['ADM0002', 'Phạm Đức Lâm', 'Quản trị viên', 'Phòng Đào tạo', 'duclam@example.edu', '', true],
];
$accounts = [];
foreach ($people as [$code, $name, $role, $unit, $email, $phone, $active]) {
    $accounts[] = compact('code', 'name', 'role', 'unit', 'email') + [
        'status' => $accountStates[$active ? 0 : 1],
    ];
}

return [
    'nguoi-dung' => [
        'title' => 'Người dùng', 'create' => 'Thêm tài khoản mới', 'single' => 'tài khoản',
        'description' => 'Quản lý tài khoản, vai trò và trạng thái truy cập hệ thống.',
        'hint' => 'Tìm theo mã, họ tên hoặc email',
        'columns' => ['code' => 'Mã tài khoản', 'name' => 'Họ và tên', 'email' => 'Tên đăng nhập / Email', 'role' => 'Vai trò', 'status' => 'Trạng thái'],
        'fields' => [
            'name' => ['Họ và tên'], 'code' => ['Tên đăng nhập'], 'email' => ['Email', 'email'],
            'role' => ['Vai trò', $roles], 'unit' => ['Đơn vị / Lớp', 'text', false],
            'status' => ['Trạng thái', $accountStates], 'password' => ['Mật khẩu ban đầu', 'password'],
        ],
        'filters' => ['role' => $roles, 'status' => $accountStates], 'rows' => $accounts,
    ],
    'ho-so' => [
        'title' => 'Hồ sơ', 'create' => 'Tạo hồ sơ', 'single' => 'hồ sơ',
        'description' => 'Quản lý hồ sơ sinh viên và giảng viên trong hệ thống.',
        'hint' => 'Tìm theo mã hồ sơ, họ tên hoặc liên hệ',
        'columns' => ['code' => 'Mã hồ sơ', 'name' => 'Họ và tên', 'role' => 'Loại hồ sơ', 'unit' => 'Lớp / Ngành / Đơn vị', 'email' => 'Email', 'phone' => 'Số điện thoại', 'status' => 'Trạng thái'],
        'fields' => [
            'code' => ['Mã hồ sơ'], 'name' => ['Họ và tên'], 'role' => ['Loại hồ sơ', array_slice($roles, 0, 2)],
            'class_name' => ['Lớp'], 'major' => ['Ngành'], 'cohort' => ['Khóa'],
            'department' => ['Khoa / Đơn vị'], 'division' => ['Bộ môn'], 'position' => ['Chức danh'],
            'email' => ['Email', 'email'], 'phone' => ['Số điện thoại', 'tel', false],
            'status' => ['Trạng thái', [...$profileStates['sinh-vien'], ...$profileStates['giang-vien']]],
        ],
        'filters' => ['role' => array_slice($roles, 0, 2), 'status' => [...$profileStates['sinh-vien'], ...$profileStates['giang-vien']]],
        'profileStatuses' => $profileStates, 'rows' => [],
    ],
    'mon-hoc' => [
        'title' => 'Môn học', 'create' => 'Thêm môn học', 'single' => 'môn học',
        'description' => 'Quản lý danh mục môn học được sử dụng trong các học kỳ.',
        'hint' => 'Tìm theo mã môn hoặc tên môn học',
        'columns' => ['code' => 'Mã môn', 'name' => 'Tên môn học', 'credits' => 'Số tín chỉ', 'status' => 'Trạng thái'],
        'fields' => [
            'code' => ['Mã môn học'], 'name' => ['Tên môn học'], 'credits' => ['Số tín chỉ', 'number'],
            'status' => ['Trạng thái', $courseStates], 'unit' => ['Nhóm học phần', 'text', false],
            'department' => ['Khoa phụ trách', 'text', false],
            'prerequisites' => ['Mã môn tiên quyết (cách nhau bằng dấu phẩy)', 'text', false],
        ],
        'filters' => ['status' => $courseStates],
        'rows' => [],
    ],
    'dot-dang-ky' => [
        'title' => 'Đợt đăng ký', 'create' => 'Tạo đợt mới', 'single' => 'đợt',
        'description' => 'Quản lý thời gian đăng ký học phần theo từng học kỳ.',
        'hint' => 'Tìm theo mã hoặc tên đợt đăng ký',
        'columns' => ['code' => 'Mã đợt', 'name' => 'Tên đợt đăng ký', 'start' => 'Thời gian mở', 'end' => 'Thời gian đóng', 'status' => 'Trạng thái'],
        'fields' => [
            'name' => ['Tên đợt đăng ký'], 'term' => ['Học kỳ', []],
            'start' => ['Thời gian mở', 'datetime-local'], 'end' => ['Thời gian đóng', 'datetime-local'],
            'status' => ['Trạng thái cấu hình', $periodStates],
            'minCredits' => ['Mục tiêu tín chỉ tối thiểu', 'number'],
            'maxCredits' => ['Tín chỉ tối đa (0 = không giới hạn)', 'number'],
        ],
        'filters' => ['term' => [], 'status' => $periodStates],
        'rows' => [],
    ],
];
