const confirmation = document.querySelector('#student-confirmation');
const details = document.querySelector('#student-class-details');
const messages = {
    register: {
        title: 'Xác nhận đăng ký học phần',
        message: 'Vui lòng kiểm tra lớp học phần trước khi xác nhận.',
        back: 'Quay lại',
        action: 'Xác nhận đăng ký',
    },
    cancel: {
        title: 'Xác nhận hủy môn',
        message: 'Lớp sẽ được bỏ khỏi danh sách đăng ký và thời khóa biểu của bạn.',
        back: 'Quay lại',
        action: 'Xác nhận hủy môn',
    },
    logout: {
        title: 'Đăng xuất khỏi tài khoản?',
        message: 'Bạn có chắc muốn đăng xuất khỏi EduManager?',
        back: 'Ở lại',
        action: 'Xác nhận',
    },
};
let pendingForm = null;

function showFields(panel, data, keys) {
    keys.forEach((key) => {
        const field = panel.querySelector(`[data-${key}]`);
        field.textContent = data[key] || '';
        field.hidden = !data[key];
    });
}

if (confirmation) {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        const kind = form.dataset.studentConfirm;
        const message = messages[kind];
        if (!message || form === pendingForm) {
            return;
        }

        event.preventDefault();
        pendingForm = form;
        confirmation.querySelector('#student-confirm-title').textContent = message.title;
        confirmation.querySelector('#student-confirm-message').textContent = message.message;
        confirmation.querySelector('[data-back]').textContent = message.back;
        confirmation.querySelector('[data-confirm]').textContent = message.action;
        confirmation.querySelector('#student-confirm-course').hidden = kind === 'logout';
        showFields(confirmation, form.dataset, ['course', 'code', 'schedule', 'credits']);
        confirmation.showModal();
    });

    confirmation.querySelector('[data-confirm]').addEventListener('click', () => {
        const form = pendingForm;
        if (form) {
            form.requestSubmit();
            confirmation.close();
        }
    });
    confirmation.addEventListener('close', () => {
        pendingForm = null;
    });
}

document.querySelectorAll('[data-student-details]').forEach((button) => {
    button.addEventListener('click', () => {
        if (details) {
            showFields(details, button.dataset, ['course', 'code', 'lecturer', 'room', 'schedule', 'credits']);
            details.showModal();
        }
    });
});

document.querySelectorAll('[data-student-close]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog').close());
});
document.querySelectorAll('.student-dialog').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        const { left, right, top, bottom } = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < left || event.clientX > right
            || event.clientY < top || event.clientY > bottom)) {
            dialog.close();
        }
    });
});
document.querySelectorAll('[data-student-print]').forEach((button) => {
    button.addEventListener('click', () => window.print());
});
