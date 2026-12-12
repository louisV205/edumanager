document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-open], [data-close]');
    if (!trigger) return;

    if (trigger.hasAttribute('data-close')) {
        trigger.closest('dialog').close();
    } else {
        document.getElementById(trigger.dataset.open).showModal();
    }
});

const termSelectors = document.querySelectorAll('[data-term]');
for (const selector of termSelectors) {
    selector.addEventListener('change', () => {
        for (const other of termSelectors) other.value = selector.value;
        const title = document.querySelector('[data-term-title]');
        if (title) title.textContent = selector.value;
    });
}

const preview = window.eduAdminPreview;
if (preview) {
    const { screen, catalog, usersApi, profilesApi, coursesApi, periodsApi, periodDefaults } = preview;
    const catalogApi = usersApi || profilesApi || coursesApi || periodsApi;
    const find = (selector) => document.querySelector(selector);
    const filters = [...document.querySelectorAll('[data-filter]')];
    const roleTabs = [...document.querySelectorAll('[data-role]')];
    let rows = catalog.rows;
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

    const normalize = (text) => text.toLocaleLowerCase('vi')
        .normalize('NFD').replace(/\p{M}/gu, '').replace(/đ/g, 'd');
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
            throw new Error(validation || messages[response.status] || result.message || 'Không thể xử lý yêu cầu.');
        }
        return result;
    }

    async function refreshPage(focusPage = false) {
        if (!catalogApi) {
            render();
            if (focusPage) find('[data-pages] [aria-current="page"]')?.focus();
            return;
        }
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
        const keyword = normalize(find('[data-search]').value.trim());
        const matching = rows.filter((row) => filters.every((control) => !control.value || row[control.dataset.filter] === control.value)
            && ['code', 'name', 'email', 'unit', 'phone'].some((key) => normalize(row[key] || '').includes(keyword)));
        const pageCount = catalogApi ? serverPage.last_page : Math.max(1, Math.ceil(matching.length / pageSize));
        page = Math.min(page, pageCount);
        const start = (page - 1) * pageSize;
        const currentRows = catalogApi ? rows : matching.slice(start, start + pageSize);
        const total = catalogApi ? serverPage.total : matching.length;

        find('[data-total]').textContent = 'Tổng: ' + (catalogApi ? serverPage.system_total : rows.length) + ' ' + catalog.single;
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
        for (const [number, label] of [[page - 1, '‹'], ...Array.from({length: pageCount}, (_, i) => [i + 1, String(i + 1)]), [page + 1, '›']]) {
            const numeric = label === String(number);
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
            const current = [...semester.options].find((option) => option.text === termSelectors[0].value);
            semester.value = row?.semesterId ?? find('[data-filter="term"]').value;
            if (!row && !semester.value && current) semester.value = current.value;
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
        if (!catalogApi) {
            refilter();
            return;
        }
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
        if (catalogApi) {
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
                if (roleFilter) roleFilter.value = profilesApi ? response.data.role : form.get('role');
                find('[data-filter="status"]').value = '';
                find('[data-search]').value = '';
                editor.reset();
                feedback(response.message);
                await refilter();
                find('#record-dialog').close();
            } catch (error) {
                errorLabel.textContent = error.message;
                errorLabel.hidden = false;
            } finally {
                button.disabled = false;
            }
            return;
        }
        const changes = Object.fromEntries([...new FormData(editor)].filter(([key]) => key !== 'password')
            .map(([key, value]) => [key, value.trim()]));
        let error;
        if (rows.some((row) => row !== selected && normalize(row.code) === normalize(changes.code))) {
            error = 'Mã đã tồn tại. Vui lòng nhập giá trị khác.';
        } else if (changes.start && changes.end <= changes.start) {
            error = 'Thời gian đóng phải sau thời gian mở.';

        }
        if (error) {
            const errorLabel = find('[data-form-error]');
            errorLabel.textContent = error;
            errorLabel.hidden = false;
            return;
        }

        if (selected) Object.assign(selected, changes);
        else rows.unshift(changes);
        editor.reset();
        find('#record-dialog').close();
        feedback(isEditing ? 'Đã cập nhật bản ghi mẫu.' : 'Đã thêm bản ghi mẫu.');
        refilter();
    });

    find('[data-edit]').addEventListener('click', () => showEditor(selected, selected.role));
    find('[data-remove]').addEventListener('click', () => ask('Xóa ' + catalog.single + '?', selected.name, async () => {
        if (catalogApi) {
            const response = await requestCatalog('DELETE', recordPath(selected));
            feedback(response.message);
            return;
        }
        rows.splice(rows.indexOf(selected), 1);
        feedback('Đã xóa bản ghi mẫu.');
    }));
    find('[data-toggle]')?.addEventListener('click', () => {
        const opening = selected.status === 'Đã khóa';
        ask(opening ? 'Mở khóa tài khoản?' : 'Khóa tài khoản?', selected.name, async () => {
            const response = await requestCatalog('PATCH', '/' + selected.id + '/trang-thai', { is_active: opening });
            feedback(response.message);
        });
    });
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
