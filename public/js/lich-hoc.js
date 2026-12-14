(() => {
  const root = document.querySelector('.edu-cal');
  if (!root) return;

  function showPanel(name) {
    root.querySelectorAll('[data-panel]').forEach(tab => {
      tab.setAttribute('aria-pressed', String(tab.dataset.panel === name));
    });
    root.querySelectorAll('[data-content]').forEach(panel => {
      panel.hidden = panel.dataset.content !== name;
    });
  }

  function fillSlot(form, slot) {
    const fields = form.elements;
    fields.room.value = slot.room || '';
    fields.start_time.value = slot.start || '07:00';
    fields.end_time.value = slot.end || '09:30';
    if (fields.lecturer_id) {
      fields.lecturer_id.value = slot.lecturer || '';
      fields.session_count.value = slot.count || 15;
      fields.date.value = slot.first;
    }
  }

  function changeType(form) {
    const pause = form.elements.request_type?.value === 'pause';
    for (const key of ['date', 'start_time', 'end_time', 'room']) {
      const input = form.elements[key];
      input.disabled = pause;
      input.closest('label').hidden = pause;
    }
  }

  root.addEventListener('change', event => {
    const field = event.target;
    if (!field.closest('dialog')) return;
    if (field.name === 'section_id') fillSlot(field.form, field.selectedOptions[0].dataset);
    if (field.name === 'request_type') changeType(field.form);
  });

  root.querySelectorAll('dialog form').forEach(form => {
    const dialog = form.closest('dialog');
    form.addEventListener('formdata', event => {
      event.formData.set('calendar_dialog', dialog.id);
      if (dialog.dataset.session) event.formData.set('calendar_session', dialog.dataset.session);
    });
  });

  root.addEventListener('click', event => {
    const button = event.target.closest('button');
    if (!button) return;
    const data = button.dataset;
    if (data.panel) {
      showPanel(data.panel);
      history.replaceState(null, '', '#' + data.panel);
    }
    if (button.hasAttribute('data-close')) button.closest('dialog').close();
    if (!data.open) return;
    const modal = document.getElementById(data.open);
    const form = modal.querySelector('form');
    form.reset();
    const fields = form.elements;
    if (data.open === 'lc-edit') {
      modal.dataset.session = data.id;
      form.action = data.url;
      modal.querySelector('[data-title]').textContent = data.title;
      fields.date.value = data.date;
      fillSlot(form, data);
      if (fields.session_id) fields.session_id.value = data.id;
      if (fields.status) {
        fields.status.value = data.status;
        fields.is_provisional.value = data.draft;
      }
      changeType(form);
    }
    if (fields.section_id) fillSlot(form, fields.section_id.selectedOptions[0].dataset);
    if (data.course) fields.course_id.value = data.course;
    modal.showModal();
  });

  const initial = location.hash.slice(1);
  if ([...root.querySelectorAll('[data-panel]')].some(el => el.dataset.panel === initial)) showPanel(initial);

  // Khôi phục nội dung đang sửa khi máy chủ từ chối một ca trùng lịch.
  if (root.dataset.retry) {
    const previous = JSON.parse(root.dataset.retry);
    const trigger = [...root.querySelectorAll('[data-open]')].find(button =>
      button.dataset.open === previous.calendar_dialog && button.dataset.id === previous.calendar_session);
    if (!trigger) return;
    trigger.click();
    const modal = root.querySelector('dialog[open]');
    modal.querySelectorAll('input:not([type=hidden]):not([type=checkbox]), select, textarea').forEach(field => {
      if (Object.hasOwn(previous, field.name)) field.value = previous[field.name] ?? '';
    });
    const error = document.querySelector('[role=alert]');
    if (error) {
      const notice = document.createElement('p');
      notice.className = 'lc-alert bad';
      notice.textContent = error.textContent.trim();
      modal.querySelector('header').after(notice);
      modal.addEventListener('close', () => notice.remove(), { once:true });
    }
    if (modal.id === 'lc-edit') changeType(modal.querySelector('form'));
  }
})();
