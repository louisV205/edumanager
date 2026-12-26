document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-open], [data-close]');
    if (!trigger || trigger.closest('.edu-cal')) return;

    if (trigger.hasAttribute('data-close')) {
        trigger.closest('dialog').close();
    } else {
        document.getElementById(trigger.dataset.open).showModal();
    }
});

const pageErrors = JSON.parse(document.currentScript.dataset.errors || '{}');
let errorId = 0;

function clearFieldError(control) {
    if (!control.dataset.errorId) return;
    document.getElementById(control.dataset.errorId)?.remove();
    const descriptions = (control.getAttribute('aria-describedby') || '').split(' ')
        .filter(id => id !== control.dataset.errorId);
    if (descriptions.length) control.setAttribute('aria-describedby', descriptions.join(' '));
    else control.removeAttribute('aria-describedby');
    control.removeAttribute('aria-invalid');
    delete control.dataset.errorId;
}

function markField(control, message) {
    clearFieldError(control);
    const hint = document.createElement('small');
    hint.id = 'admin-error-' + (++errorId);
    hint.className = 'admin-field-error';
    hint.textContent = message;
    control.dataset.errorId = hint.id;
    control.setAttribute('aria-invalid', 'true');
    control.setAttribute('aria-describedby', [control.getAttribute('aria-describedby'), hint.id].filter(Boolean).join(' '));
    (control.type === 'checkbox' ? control.closest('label') || control : control).after(hint);
}

function showFieldErrors(root, errors) {
    const names = {
        course_code: 'code', course_name: 'name', course_type: 'unit', username: 'code',
        is_active: 'status', period_name: 'name', semester_id: 'term',
        start_date: 'start', end_date: 'end', min_credits: 'minCredits', max_credits: 'maxCredits',
        schedule: 'schedule_text',
    };
    const controls = [...root.querySelectorAll('input,select,textarea')].filter(control =>
        control.type !== 'hidden' && !control.disabled && control.getClientRects().length && control.form?.method !== 'dialog');
    for (const [key, messages] of Object.entries(errors)) {
        let field = names[key];
        if (key === 'schedule' && messages[0].startsWith('Phòng')) field = 'room';
        if (['schedule', 'lich_hoc'].includes(key) && messages[0].startsWith('Giảng viên')) field = 'lecturer_id';
        const control = controls.find(c => c.name === key) || controls.find(c => c.name === field)
            || (key === 'published_at' && root.querySelector('#scheduleDateTimeInput'));
        if (control) markField(control, messages[0]);
    }
    const first = controls.find(c => c.dataset.errorId);
    first?.focus();
    return first;
}

document.addEventListener('input', event => {
    const field = event.target;
    if (!field.dataset.errorId) return;
    clearFieldError(field);
    const form = field.form;
    if (form && !form.querySelector('[data-error-id]')) {
        form.querySelector('[data-validation-summary]')?.remove();
        const error = form.querySelector('[data-form-error]');
        if (error) error.hidden = true;
    }
});
document.addEventListener('formdata', event => {
    if (!event.target.matches('.admin-modal-overlay form[method="post"], .notice-light-overlay form[method="post"]')) return;
    const query = new URLSearchParams(location.search);
    for (const key of ['q', 'semester_id', 'status', 'scope', 'page']) {
        if (query.get(key)) event.formData.set('_filters[' + key + ']', query.get(key));
    }
});
document.addEventListener('close', event => {
    if (event.target.matches('dialog')) event.target.querySelectorAll('[data-error-id]').forEach(clearFieldError);
}, true);
document.addEventListener('invalid', event => {
    const field = event.target;
    const v = field.validity;
    if (!v || !field.closest('form, .notice-light-overlay')) return;
    const label = field.labels?.[0]?.firstChild?.textContent.trim().replace(/\s*\*$/, '') || 'Trường này';
    let message = 'Hãy kiểm tra lại ' + label.toLowerCase() + '.';
    if (v.valueMissing) message = (field.tagName === 'SELECT' ? 'Hãy chọn ' : 'Hãy nhập ') + label.toLowerCase() + '.';
    else if (field.type === 'email') message = 'Nhập email hợp lệ, ví dụ ten@truong.edu.vn.';
    else if (v.tooShort) message = label + ' cần ít nhất ' + field.minLength + ' ký tự.';
    else if (field.type === 'number') message = label + ' phải là số nguyên' +
        (field.min && field.max ? ' từ ' + field.min + ' đến ' + field.max : field.min ? ' từ ' + field.min + ' trở lên' : '') + '.';
    else if (v.rangeUnderflow) message = label + ' phải từ ' + field.min.replace('T', ' ') + ' trở đi.';
    else if (field.name === 'academic_year') message = 'Nhập năm học theo mẫu 2026-2027.';
    markField(field, message);
}, true);

const overlays = '.admin-modal-overlay, .notice-light-overlay';
for (const modal of document.querySelectorAll(overlays)) {
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-label', modal.querySelector('h2,h3')?.textContent.trim() || 'Thao tác');
    let previousFocus;
    const focusable = () => [...modal.querySelectorAll('input, select, textarea, button, a[href]')]
        .filter(c => !c.disabled && c.getClientRects().length);
    const onToggle = () => {
        if (modal.classList.contains('open')) {
            previousFocus = document.activeElement;
            const fields = focusable();
            (fields.find(c => c.matches('input, select, textarea') && !c.readOnly) || fields[0])?.focus();
        } else {
            modal.querySelectorAll('[data-error-id]').forEach(clearFieldError);
            modal.querySelectorAll('[data-validation-summary]').forEach(el => el.remove());
            if (!document.querySelector('.admin-modal-overlay.open, .notice-light-overlay.open')) previousFocus?.focus();
        }
    };
    if (modal.classList.contains('open')) onToggle();
    new MutationObserver(onToggle).observe(modal, {attributes: true, attributeFilter: ['class']});
    modal.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            event.preventDefault();
            modal.querySelector('button')?.click();
        }
        if (event.key !== 'Tab') return;
        const fields = focusable();
        if (event.target === (event.shiftKey ? fields[0] : fields.at(-1))) {
            event.preventDefault();
            (event.shiftKey ? fields.at(-1) : fields[0])?.focus();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    if (!Object.keys(pageErrors).length) return;
    const rate = document.querySelector('#hp-rate');
    if (rate && (pageErrors.academic_year || pageErrors.price_per_credit)) rate.showModal();
    const active = document.querySelector('dialog[open], .admin-modal-overlay.open, .notice-light-overlay.open');
    const root = active || document.querySelector('main');
    if (root && showFieldErrors(root, pageErrors)) {
        const summary = root.querySelector('[data-validation-summary]');
        if (summary) summary.textContent = 'Chưa lưu được. Hãy sửa các ô được đánh dấu bên dưới.';
    }
});

const preview = window.eduAdminPreview;
if (preview) {
    const { screen, catalog, usersApi, profilesApi, coursesApi, periodsApi, periodDefaults } = preview;
    const catalogApi = usersApi || profilesApi || coursesApi || periodsApi;
    const find = (selector) => document.querySelector(selector);
    const filters = [...document.querySelectorAll('[data-filter]')];
    const roleTabs = [...document.querySelectorAll('[data-role]')];
    let rows = [];
    let serverPage;
    let pendingList;
    let searchTimer;
    let pendingAccounts;
    let pendingDetails;
    let accountTimer;
    let suggestedAccounts = [];
    const profileTypes = { 'Sinh viên': 'sinh-vien', 'Giảng viên': 'giang-vien' };
    const roles = { 'Sinh viên': 'sinh_vien', 'Giảng viên': 'giang_vien', 'Quản trị viên': 'admin' };
    const roleFilter = find('[data-filter="role"]');
    const gateSwitch = find('[data-gate]');
    let gateSaving = false;
    const editor = find('[data-editor]');
    const accountSelect = find('[data-account-select]');
    const accountSearch = find('[data-account-search]');
    const confirmation = find('[data-confirm]');
    const result = find('[data-feedback]');
    const actions = find('#action-dialog');
    let selected;
    let isEditing = false;
    let confirmAction;
    let page = 1;
    const pageSize = 10;

    const params = new URLSearchParams(window.location.search);
    if (screen === 'nguoi-dung' && params.get('trang_thai') === 'hoat-dong') {
        find('[data-filter="status"]').value = 'Đang hoạt động';
    }
    if (screen === 'ho-so' && params.get('loai') === 'sinh-vien') roleFilter.value = 'Sinh viên';
    if (periodsApi && params.has('semester_id')) find('[data-filter="term"]').value = params.get('semester_id');

    function node(tag, label, className) {
        const element = document.createElement(tag);
        element.textContent = label;
        if (className) element.className = className;
        return element;
    }


    const initials = (name) => name.trim().split(/\s+/).slice(-2)
        .map((part) => part.charAt(0)).join('').toLocaleUpperCase('vi');
    const active = ['Đang hoạt động', 'Đang học', 'Đang công tác', 'Đang sử dụng', 'Đang mở'];

    function dateLabel(value) {
        const [date, time] = value.split('T');
        return date.split('-').reverse().join('/') + ' · ' + time;
    }

    function cellValue(row, key) {
        if (key === 'credits') return row.credits + ' tín chỉ';
        if (key === 'start' || key === 'end') return dateLabel(row[key]);
        return row[key] || '—';
    }

    async function openProfileDetails(row) {
        pendingDetails?.abort();
        pendingDetails = new AbortController();
        const { signal } = pendingDetails;
        try {
            const response = await requestCatalog('GET', recordPath(row), undefined, signal);
            if (signal.aborted) return;
            row = response.data;
        } catch (error) {
            if (error.name !== 'AbortError') feedback(error.message, true);
            return;
        }

        const student = row.role === 'Sinh viên';
        const unit = row.unit || '';
        const className = row.class_name;
        const major = row.major;
        const fields = student
            ? [
                ['Mã sinh viên', row.code],
                ...(major ? [['Lớp', className], ['Ngành', major]] : [['Lớp / Ngành', unit]]),
                ['Khóa', row.cohort],
                ['Trạng thái học tập', row.status],
            ]
            : [
                ['Mã giảng viên', row.code],
                ['Khoa / Đơn vị', unit],
                ['Bộ môn', row.division],
                ['Chức danh', row.position],
                ['Trạng thái công tác', row.status],
            ];
        find('#profile-details-title').textContent = student ? 'Chi tiết hồ sơ sinh viên' : 'Chi tiết hồ sơ giảng viên';
        find('[data-profile-identity]').textContent = row.name + ' · ' + row.code;
        find('#profile-information-title').textContent = student ? 'Thông tin đào tạo' : 'Thông tin công tác';
        find('[data-profile-information]').replaceChildren(
            ...fields.flatMap(([label, value]) => [node('dt', label), node('dd', value || 'Chưa cập nhật')]),
        );
        find('[data-profile-contact]').replaceChildren(
            node('dt', student ? 'Email sinh viên' : 'Email công tác'),
            node('dd', row.email || 'Chưa cập nhật'),
            node('dt', 'Số điện thoại'),
            node('dd', row.phone || 'Chưa cập nhật'),
        );
        find('#profile-details').showModal();
    }

    function profileDetailButton(value, className, row) {
        const button = node('button', value, className + ' profile-detail-trigger');
        button.type = 'button';
        button.setAttribute('aria-label', 'Xem chi tiết hồ sơ ' + value);
        button.setAttribute('aria-haspopup', 'dialog');
        button.addEventListener('click', () => openProfileDetails(row));
        return button;
    }

    function recordPath(row) {
        return (profilesApi ? '/' + row.kind : '') + '/' + row.id;
    }

    async function requestCatalog(method = 'GET', suffix = '', payload, signal) {
        const response = await fetch(catalogApi + suffix, {
            method, signal, credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: payload === undefined ? undefined : JSON.stringify(payload),
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
            const validation = Object.values(result.errors || {}).flat().join(' ');
            const messages = {
                401: 'Phiên đăng nhập đã hết. Hãy đăng nhập lại.',
                403: 'Bạn không có quyền quản trị.',
                404: 'Không tìm thấy ' + catalog.single + '.',
                419: 'Phiên đã hết hạn. Hãy tải lại trang và đăng nhập.',
                429: 'Bạn thao tác quá nhanh. Vui lòng thử lại sau.',
                500: 'Máy chủ chưa xử lý được yêu cầu. Vui lòng thử lại.',
            };
            const error = new Error(validation || messages[response.status] || result.message || 'Không thể xử lý yêu cầu.');
            error.fields = result.errors;
            throw error;
        }
        return result;
    }

    async function refreshPage(focusPage = false) {

        pendingList?.abort();
        pendingList = new AbortController();
        const { signal } = pendingList;
        const query = new URLSearchParams({
            q: find('[data-search]').value.trim(),
            page: String(page),
        });
        const status = find('[data-filter="status"]').value;
        if (usersApi) {
            query.set('role', roles[roleFilter.value]);
            if (status) query.set('is_active', status === 'Đang hoạt động' ? '1' : '0');
        } else {
            if (profilesApi && roleFilter.value) query.set('loai', profileTypes[roleFilter.value]);
            if (periodsApi && find('[data-filter="term"]').value) query.set('semester_id', find('[data-filter="term"]').value);
            if (status) query.set('status', status);
        }

        try {
            const result = await requestCatalog('GET', '?' + query, undefined, signal);
            if (signal.aborted) return;
            if (page > result.meta.last_page) {
                page = result.meta.last_page;
                await refreshPage(focusPage);
                return;
            }
            serverPage = result.meta;
            rows = result.data;
            if (usersApi) {
                rows = rows.map((user) => ({
                    id: user.id, code: user.username, name: user.name, email: user.email,
                    role: Object.keys(roles).find((label) => roles[label] === user.role),
                    unit: user.display_unit, storedUnit: user.unit,
                    status: user.is_active ? 'Đang hoạt động' : 'Đã khóa', isSelf: user.is_self,
                }));
            } else if (coursesApi) {
                rows = rows.map((course) => ({
                    id: course.id, code: course.course_code, name: course.course_name,
                    department: course.department, prerequisites: course.prerequisites,
                    credits: course.credits, unit: course.course_type, status: course.status,
                }));
            } else if (periodsApi) {
                rows = rows.map((period) => ({
                    id: period.id, code: period.code, name: period.period_name, term: period.semester,
                    semesterId: period.semester_id, start: period.start_date, end: period.end_date,
                    status: period.status, availability: period.availability, accepting: period.accepting_registrations,
                    minCredits: period.min_credits, maxCredits: period.max_credits,
                }));
                if (!gateSaving) {
                    showGateState(result.meta.gate_open);
                    gateSwitch.disabled = false;
                }
            }
            render();
            if (focusPage) find('[data-pages] [aria-current="page"]')?.focus();
        } catch (error) {
            if (error.name !== 'AbortError') feedback(error.message, true);
        }
    }

    function render() {
        const pageCount = serverPage.last_page;
        page = Math.min(page, pageCount);
        const start = (page - 1) * pageSize;
        const currentRows = rows;
        const total = serverPage.total;

        find('[data-total]').textContent = 'Tổng: ' + serverPage.system_total + ' ' + catalog.single;
        find('[data-range]').textContent = total
            ? 'Hiển thị ' + (start + 1) + '–' + (start + currentRows.length) + ' trong ' + total + ' ' + catalog.single
            : 'Không có kết quả phù hợp';
        roleTabs.forEach((tab) => tab.setAttribute('aria-pressed', String(tab.dataset.role === roleFilter.value)));

        const body = find('[data-rows]');
        body.replaceChildren();
        for (const row of currentRows) {
            const tr = body.insertRow();
            if (screen === 'ho-so') {
                tr.classList.add('profile-row');
                tr.addEventListener('click', (event) => {
                    if (!event.target.closest('button')) openProfileDetails(row);
                });
            }
            for (const key of Object.keys(catalog.columns)) {
                const td = tr.insertCell();
                const value = cellValue(row, key);
                if (key === 'name') {
                    const person = node('div', '', 'person-cell');
                    if (row.role) person.append(node('span', initials(row.name), 'person-avatar'));
                    const labels = node('div', '');
                    labels.append(screen === 'ho-so'
                        ? profileDetailButton(value, 'person-name', row)
                        : node('strong', value, 'person-name'));
                    if (row.unit || row.term) labels.append(node('small', row.term || (screen === 'ho-so' ? 'Hồ sơ ' + row.role.toLowerCase() : row.unit), 'cell-detail'));
                    person.append(labels);
                    td.append(person);
                } else if (key === 'status') {
                    const label = periodsApi ? row.availability : value;
                    const isActive = periodsApi ? row.accepting : active.includes(value);
                    const tone = isActive ? 'active' : (label === 'Chưa mở' ? 'pending' : 'inactive');
                    td.append(node('span', label, 'status-badge ' + tone));
                } else if (key === 'code' && screen === 'ho-so') {
                    td.append(profileDetailButton(value, 'account-code', row));
                } else if (key === 'role' || key === 'code') {
                    td.append(node('span', value, key === 'role' ? 'role-badge' : 'account-code'));
                } else {
                    td.textContent = value;
                }
            }
            const button = node('button', '⋯', 'row-action');
            button.type = 'button';
            button.setAttribute('aria-label', 'Thao tác ' + row.code);
            button.addEventListener('click', () => openActions(row));
            tr.insertCell().append(button);
        }
        if (!currentRows.length) {
            const empty = body.insertRow().insertCell();
            empty.colSpan = Object.keys(catalog.columns).length + 1;
            empty.className = 'no-results';
            empty.textContent = 'Thử từ khóa hoặc bộ lọc khác.';
        }

        const pages = find('[data-pages]');
        pages.replaceChildren();
        if (pageCount <= 1) return;
        const first = Math.max(1, Math.min(page - 2, pageCount - 4));
        const numbers = [...new Set([1, ...Array.from({ length: Math.min(5, pageCount) }, (_, i) => first + i), pageCount])];
        for (const [number, label] of [[page - 1, '‹'], ...numbers.map(number => [number, String(number)]), [page + 1, '›']]) {
            const numeric = label === String(number);
            if (numeric && number > 1 && !numbers.includes(number - 1)) pages.append(node('span', '…'));
            const button = node('button', label, 'page-button');
            button.type = 'button';
            button.disabled = number < 1 || number > pageCount;
            if (numeric && number === page) button.setAttribute('aria-current', 'page');
            button.setAttribute('aria-label', numeric ? 'Trang ' + label : (label === '‹' ? 'Trang trước' : 'Trang sau'));
            button.addEventListener('click', () => {
                page = number;
                refreshPage(true);
            });
            pages.append(button);
        }
    }

    function feedback(message, error = false) {
        result.classList.toggle('flash-error', error);
        result.textContent = message;
        result.hidden = false;
    }

    async function loadProfileAccounts() {
        pendingAccounts?.abort();
        pendingAccounts = new AbortController();
        const { signal } = pendingAccounts;
        const query = new URLSearchParams({ loai: editor.dataset.kind, q: accountSearch.value.trim() });
        const selectedId = accountSelect.value;
        const selectedAccount = suggestedAccounts.find((account) => String(account.id) === selectedId);
        try {
            const { data } = await requestCatalog('GET', '/tai-khoan?' + query, undefined, signal);
            if (signal.aborted) return;
            suggestedAccounts = [...data];
            if (selectedAccount && !suggestedAccounts.some((account) => account.id === selectedAccount.id)) {
                suggestedAccounts.unshift(selectedAccount);
            }
            accountSelect.replaceChildren(new Option(
                suggestedAccounts.length ? 'Chọn tài khoản' : 'Không tìm thấy tài khoản phù hợp', '',
            ), ...suggestedAccounts.map((account) => new Option(account.username + ' · ' + account.name, account.id)));
            accountSelect.value = selectedId;
        } catch (error) {
            if (error.name === 'AbortError') return;
            find('[data-form-error]').textContent = error.message;
            find('[data-form-error]').hidden = false;
        }
    }

    function configureProfileForm(row, role) {
        editor.dataset.kind = profileTypes[role];
        const student = editor.dataset.kind === 'sinh-vien';
        const statuses = catalog.profileStatuses[editor.dataset.kind];
        const status = editor.elements.namedItem('status');
        status.replaceChildren(...statuses.map((label) => new Option(label)));
        status.value = row?.status ?? statuses[0];
        editor.elements.namedItem('role').disabled = true;

        const hiddenFields = student ? ['department', 'division', 'position'] : ['class_name', 'major', 'cohort'];
        for (const key of ['class_name', 'major', 'cohort', 'department', 'division', 'position']) {
            const hidden = hiddenFields.includes(key);
            find('[data-field="' + key + '"]').hidden = hidden;
            editor.elements.namedItem(key).disabled = hidden;
        }
        if (!row && !student) editor.elements.namedItem('position').value = 'Giảng viên';

        const linked = find('[data-linked-account]');
        linked.hidden = !row;
        linked.textContent = row ? 'Tài khoản liên kết: ' + row.username : '';
        find('[data-account-picker]').hidden = !!row;
        accountSelect.disabled = !!row;
        pendingAccounts?.abort();
        clearTimeout(accountTimer);
        suggestedAccounts = [];
        if (!row) {
            accountSelect.replaceChildren(new Option('Đang tải tài khoản…', ''));
            loadProfileAccounts();
        }
    }

    accountSearch?.addEventListener('input', () => {
        pendingAccounts?.abort();
        clearTimeout(accountTimer);
        accountTimer = setTimeout(loadProfileAccounts, 250);
    });
    accountSelect?.addEventListener('change', () => {
        const account = suggestedAccounts.find((item) => String(item.id) === accountSelect.value);
        if (!account) return;
        editor.elements.namedItem('name').value = account.name;
        editor.elements.namedItem('email').value = account.email;
        editor.elements.namedItem('phone').value = account.phone || '';
    });

    function showEditor(row = null, role = '') {
        editor.querySelectorAll('[data-error-id]').forEach(clearFieldError);
        selected = row;
        isEditing = row !== null;
        editor.reset();
        find('[data-form-error]').hidden = true;
        find('#record-title').textContent = isEditing ? 'Chỉnh sửa ' + catalog.single : catalog.create;
        find('[data-save]').textContent = isEditing ? 'Lưu thay đổi' : (screen === 'dot-dang-ky' ? 'Lưu cấu hình' : 'Tạo ' + catalog.single);
        for (const [key] of Object.entries(catalog.fields)) {
            const control = editor.elements.namedItem(key);
            if (key === 'password') {
                control.placeholder = isEditing ? 'Để trống để giữ mật khẩu hiện tại' : 'Tối thiểu 8 ký tự';
                control.required = !isEditing;
            } else {
                const value = (usersApi && key === 'unit') ? row?.storedUnit : row?.[key];
                control.value = value ?? (key === 'role' ? role : (key === 'status' ? catalog.filters.status[0] : ''));
            }
        }
        if (profilesApi) configureProfileForm(row, role);
        if (periodsApi) {
            const semester = editor.elements.namedItem('term');
            semester.value = row?.semesterId ?? find('[data-filter="term"]').value;
            if (!row && !semester.value) semester.selectedIndex = 0;
            if (!row) {
                editor.elements.namedItem('minCredits').value = periodDefaults.minCredits;
                editor.elements.namedItem('maxCredits').value = periodDefaults.maxCredits;
            }
        }
        if (actions.open) actions.close();
        find('#record-dialog').showModal();
    }

    function openActions(row) {
        pendingDetails?.abort();
        selected = row;
        find('#action-title').textContent = catalog.single.charAt(0).toUpperCase() + catalog.single.slice(1) + ' · ' + row.code;
        const details = find('[data-details]');
        details.replaceChildren();
        for (const [key, label] of Object.entries(catalog.columns)) {
            details.append(node('dt', label), node('dd', cellValue(row, key)));
        }
        if (screen === 'mon-hoc') {
            details.append(node('dt', 'Khoa phụ trách'), node('dd', row.department || '—'),
                node('dt', 'Môn tiên quyết'), node('dd', row.prerequisites || 'Không có'));
        }
        if (periodsApi) {
            details.append(node('dt', 'Học kỳ'), node('dd', row.term),
                node('dt', 'Tiếp nhận đăng ký'), node('dd', row.availability),
                node('dt', 'Mục tiêu tín chỉ tối thiểu'), node('dd', row.minCredits),
                node('dt', 'Tín chỉ tối đa'), node('dd', row.maxCredits > 0 ? row.maxCredits : 'Không giới hạn'));
        }
        if (screen === 'nguoi-dung') {
            details.append(node('dt', 'Đơn vị / Lớp'), node('dd', row.unit || '—'));
            const toggle = find('[data-toggle]');
            toggle.textContent = row.status === 'Đã khóa' ? 'Mở khóa tài khoản' : 'Khóa tài khoản';
            for (const control of [toggle, find('[data-remove]')]) control.disabled = row.isSelf;
        }
        actions.showModal();
    }

    function ask(title, description, action, password = false) {
        confirmation.reset();
        confirmAction = action;
        find('[data-confirm-error]').hidden = true;
        find('#confirm-title').textContent = title;
        find('[data-confirm-description]').textContent = description;
        const field = find('[data-new-password]');
        field.hidden = !password;
        field.querySelector('input').disabled = !password;
        field.querySelector('input').required = password;
        if (actions.open) actions.close();
        find('#confirm-dialog').showModal();
    }

    function openCreate() {
        pendingDetails?.abort();
        if (screen === 'ho-so') find('#profile-type').showModal();
        else showEditor(null, roleFilter?.value);
    }

    const refilter = () => {
        page = 1;
        return refreshPage();
    };
    find('[data-search]').addEventListener('input', () => {

        pendingList?.abort();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(refilter, 250);
    });
    filters.forEach((control) => control.addEventListener('change', refilter));
    roleTabs.forEach((tab) => tab.addEventListener('click', () => {
        roleFilter.value = tab.dataset.role;
        refilter();
    }));
    find('[data-create]').addEventListener('click', openCreate);
    document.querySelectorAll('[data-profile-type]').forEach((button) => button.addEventListener('click', () => {
        find('#profile-type').close();
        showEditor(null, button.dataset.profileType);
    }));

    editor.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (find('[data-save]').disabled) return;
        editor.querySelectorAll('[data-error-id]').forEach(clearFieldError);
        const form = new FormData(editor);
        const button = find('[data-save]');
        const errorLabel = find('[data-form-error]');
        button.disabled = true;
        errorLabel.hidden = true;
        try {
            let payload = Object.fromEntries(form);
            if (usersApi) {
                payload = {
                    username: form.get('code'), name: form.get('name'), email: form.get('email'),
                    role: roles[form.get('role')], is_active: form.get('status') === 'Đang hoạt động',
                    unit: form.get('unit'), password: form.get('password') || null,
                };
            } else if (coursesApi) {
                payload = {
                    course_code: form.get('code'), course_name: form.get('name'), credits: form.get('credits'),
                    department: form.get('department'), prerequisites: form.get('prerequisites'),
                    course_type: form.get('unit'), status: form.get('status'),
                };
            } else if (periodsApi) {
                payload = {
                    period_name: form.get('name'), semester_id: form.get('term'),
                    start_date: form.get('start'), end_date: form.get('end'), status: form.get('status'),
                    min_credits: form.get('minCredits'), max_credits: form.get('maxCredits'),
                };
            }
            const path = isEditing ? recordPath(selected) : (profilesApi ? '/' + editor.dataset.kind : '');
            const response = await requestCatalog(isEditing ? 'PATCH' : 'POST', path, payload);
            if (!isEditing) {
                if (roleFilter) roleFilter.value = profilesApi ? response.data.role : form.get('role');
                find('[data-filter="status"]').value = '';
                find('[data-search]').value = '';
                if (periodsApi) find('[data-filter="term"]').value = form.get('term');
                page = 1;
            }
            editor.reset();
            feedback(response.message);
            await refreshPage();
            find('#record-dialog').close();
        } catch (error) {
            const marked = error.fields && showFieldErrors(editor, error.fields);
            errorLabel.textContent = marked ? 'Chưa lưu được. Hãy sửa các ô được đánh dấu.' : error.message;
            errorLabel.hidden = false;
        } finally {
            button.disabled = false;
        }
    });

    find('[data-edit]').addEventListener('click', () => showEditor(selected, selected.role));
    find('[data-remove]').addEventListener('click', () => ask('Xóa ' + catalog.single + '?', selected.name, async () => {
        const response = await requestCatalog('DELETE', recordPath(selected));
        feedback(response.message);
    }));
    find('[data-toggle]')?.addEventListener('click', () => {
        const opening = selected.status === 'Đã khóa';
        ask(opening ? 'Mở khóa tài khoản?' : 'Khóa tài khoản?', selected.name, async () => {
            const response = await requestCatalog('PATCH', '/' + selected.id + '/trang-thai', { is_active: opening });
            feedback(response.message);
        });
    });
    find('[data-guide]')?.addEventListener('click', () => ask('Gửi hướng dẫn đặt lại mật khẩu?', selected.email, async () => {
        const response = await requestCatalog('POST', '/' + selected.id + '/huong-dan', {});
        feedback(response.message);
    }));
    find('[data-reset]')?.addEventListener('click', () => ask('Đặt lại mật khẩu', selected.name, async () => {
        const response = await requestCatalog('PATCH', '/' + selected.id + '/mat-khau', {
            password: confirmation.elements.namedItem('new_password').value,
        });
        feedback(response.message);
    }, true));
    confirmation.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = confirmation.querySelector('[type="submit"]');
        const errorLabel = find('[data-confirm-error]');
        button.disabled = true;
        errorLabel.hidden = true;
        try {
            await confirmAction();
            confirmation.reset();
            find('#confirm-dialog').close();
            await refreshPage();
        } catch (error) {
            errorLabel.textContent = error.message;
            errorLabel.hidden = false;
        } finally {
            button.disabled = false;
        }
    });
    function showGateState(open) {
        gateSwitch.checked = open;
        find('[data-gate-state]').textContent = open ? 'ON' : 'OFF';
    }

    gateSwitch?.addEventListener('change', async () => {
        const requestedOpen = gateSwitch.checked;
        gateSaving = true;
        gateSwitch.disabled = true;
        showGateState(!requestedOpen);
        try {
            const response = await requestCatalog('PATCH', '/cong', { is_open: requestedOpen });
            showGateState(response.data.is_open);
            feedback(response.message);
            await refreshPage();
        } catch (error) {
            feedback(error.message, true);
        } finally {
            gateSaving = false;
            gateSwitch.disabled = false;
        }
    });
    refreshPage();
    if (params.get('them') === '1') openCreate();
}
