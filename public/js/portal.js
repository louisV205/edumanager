(() => {
    const dialog = document.getElementById('edu-confirm');
    let action;
    let confirmed = null;

    document.addEventListener('submit', event => {
        const form = event.target;
        if (confirmed === form || event.defaultPrevented) return;
        const source = event.submitter?.hasAttribute('data-confirm') ? event.submitter : form;
        const options = source.dataset;
        if (!options.confirm) return;
        event.preventDefault();
        if (dialog.open) return;

        const popover = source.closest('[popover]');
        if (popover?.matches(':popover-open')) popover.hidePopover();
        action = {form, button: event.submitter};
        dialog.returnValue = '';
        dialog.dataset.symbol = options.symbol || 'check';
        dialog.querySelector('h2').textContent = options.heading || 'Xác nhận thao tác';
        dialog.querySelector('p').textContent = options.confirm;
        dialog.querySelector('[autofocus]').textContent = options.cancel || 'Hủy';
        dialog.querySelector('[value="accept"]').textContent = options.submit || 'Xác nhận';
        dialog.showModal();
    });

    dialog.addEventListener('close', () => {
        const current = action;
        action = null;
        if (!current || dialog.returnValue !== 'accept') return;
        confirmed = current.form;
        try {
            if (current.button) current.form.requestSubmit(current.button);
            else current.form.requestSubmit();
        } finally {
            confirmed = null;
        }
    });

    // Chuyển trang ngay trong biểu mẫu để giữ các ô điểm chưa lưu.
    for (const pager of document.querySelectorAll('[data-local-pages]')) {
        const rows = [...pager.closest('section').querySelectorAll('tbody tr')];
        const size = 10;
        if (rows.length <= size) continue;
        const pages = Math.ceil(rows.length / size);
        const previous = pager.querySelector('[data-prev]');
        const next = pager.querySelector('[data-next]');
        const count = pager.parentElement.querySelector('[data-count]');
        let page = 1;
        function show(number) {
            page = Math.max(1, Math.min(pages, number));
            rows.forEach((row, i) => row.hidden = Math.floor(i / size) !== page - 1);
            count.textContent = 'Hiển thị ' + ((page - 1) * size + 1) + '–' + Math.min(page * size, rows.length)
                + ' trong ' + rows.length + ' ' + count.dataset.count;
            pager.querySelector('span').textContent = page + ' / ' + pages;
            previous.disabled = page === 1;
            next.disabled = page === pages;
        }
        previous.onclick = () => show(page - 1);
        next.onclick = () => show(page + 1);
        pager.hidden = false;
        rows.forEach((row, i) => row.addEventListener('invalid', () => {
            if (!rows.some(other => !other.hidden && other.querySelector(':invalid'))) show(Math.floor(i / size) + 1);
        }, true));
        show(1);
    }
})();
