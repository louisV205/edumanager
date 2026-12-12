@if(session('password_success'))
  <div id="pwdSuccessBanner" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 8px; margin: 12px 0; font-size: 13.5px; display: flex; align-items: center; justify-content: space-between;">
    <span>✓ {{ session('password_success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#065f46; cursor:pointer; font-size:16px;">&times;</button>
  </div>
@endif

<style>
  .pwd-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(2px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1100;
    padding: 16px;
  }
  .pwd-modal-overlay.open {
    display: flex;
  }
  .pwd-modal-card {
    width: 100%;
    max-width: 460px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18);
    overflow: hidden;
  }
  .pwd-modal-head {
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .pwd-modal-title {
    font-size: 17px;
    font-weight: 700;
    color: #17324d;
  }
  .pwd-modal-close {
    background: none;
    border: none;
    font-size: 20px;
    color: #94a3b8;
    cursor: pointer;
    line-height: 1;
  }
  .pwd-modal-body {
    padding: 20px 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .pwd-field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .pwd-field-label {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
  }
  .pwd-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
  }
  .pwd-input {
    width: 100%;
    height: 42px;
    padding: 0 54px 0 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13.5px;
    color: #0f172a;
    outline: none;
    font-family: inherit;
  }
  .pwd-input:focus {
    border-color: #245b8f;
    box-shadow: 0 0 0 3px rgba(36, 91, 143, 0.12);
  }
  .pwd-toggle {
    position: absolute;
    right: 12px;
    background: none;
    border: none;
    color: #245b8f;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    padding: 4px;
  }
  .pwd-error-box {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 12.5px;
    line-height: 1.45;
  }
  .pwd-rules {
    list-style: none;
    margin: 2px 0 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
    color: #64748b;
  }
  .pwd-rules li.ok {
    color: #15803d;
    font-weight: 500;
  }
  .pwd-modal-foot {
    padding: 14px 24px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
  }
  .pwd-btn-cancel {
    height: 38px;
    padding: 0 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
  }
  .pwd-btn-save {
    height: 38px;
    padding: 0 18px;
    border: 0;
    border-radius: 8px;
    background: #245b8f;
    color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
  }
  .pwd-btn-save:hover {
    background: #1b4772;
  }
</style>

<div id="changePasswordModal" class="pwd-modal-overlay {{ (session('open_change_password_modal') || $errors->has('current_password') || $errors->has('new_password')) ? 'open' : '' }}">
  <div class="pwd-modal-card">
    <div class="pwd-modal-head">
      <div class="pwd-modal-title">Đổi mật khẩu</div>
      <button type="button" class="pwd-modal-close" onclick="closeChangePasswordModal()">&times;</button>
    </div>

    <form action="{{ route('password.change') }}" method="POST">
      @csrf
      <div class="pwd-modal-body">
        @if($errors->has('current_password') || $errors->has('new_password'))
          <div class="pwd-error-box">
            {{ $errors->first('current_password') ?: $errors->first('new_password') }}
          </div>
        @endif

        <div class="pwd-field-group">
          <label class="pwd-field-label" for="pwdCurrent">Mật khẩu hiện tại *</label>
          <div class="pwd-input-wrap">
            <input type="password" id="pwdCurrent" name="current_password" class="pwd-input" placeholder="Nhập mật khẩu hiện tại" required />
            <button type="button" class="pwd-toggle" onclick="togglePwdField('pwdCurrent', this)">Hiện</button>
          </div>
        </div>

        <div class="pwd-field-group">
          <label class="pwd-field-label" for="pwdNew">Mật khẩu mới *</label>
          <div class="pwd-input-wrap">
            <input type="password" id="pwdNew" name="new_password" class="pwd-input" placeholder="Nhập mật khẩu mới" required />
            <button type="button" class="pwd-toggle" onclick="togglePwdField('pwdNew', this)">Hiện</button>
          </div>
        </div>

        <div class="pwd-field-group">
          <label class="pwd-field-label" for="pwdConfirm">Xác nhận mật khẩu mới *</label>
          <div class="pwd-input-wrap">
            <input type="password" id="pwdConfirm" name="new_password_confirmation" class="pwd-input" placeholder="Nhập lại mật khẩu mới" required />
            <button type="button" class="pwd-toggle" onclick="togglePwdField('pwdConfirm', this)">Hiện</button>
          </div>
        </div>

        <ul class="pwd-rules">
          <li id="pwdRuleLen">✓ Tối thiểu 8 ký tự</li>
          <li id="pwdRuleAlphaNum">✓ Kết hợp chữ cái và chữ số</li>
          <li id="pwdRuleMatch">✓ Mật khẩu xác nhận trùng khớp</li>
        </ul>
      </div>

      <div class="pwd-modal-foot">
        <button type="button" class="pwd-btn-cancel" onclick="closeChangePasswordModal()">Hủy</button>
        <button type="submit" class="pwd-btn-save">Lưu mật khẩu mới</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openChangePasswordModal() {
    document.getElementById('changePasswordModal').classList.add('open');
  }

  function closeChangePasswordModal() {
    document.getElementById('changePasswordModal').classList.remove('open');
  }

  function togglePwdField(id, btn) {
    const el = document.getElementById(id);
    if (el.type === 'password') {
      el.type = 'text';
      btn.textContent = 'Ẩn';
    } else {
      el.type = 'password';
      btn.textContent = 'Hiện';
    }
  }

  (function () {
    const newEl = document.getElementById('pwdNew');
    const confEl = document.getElementById('pwdConfirm');
    const ruleLen = document.getElementById('pwdRuleLen');
    const ruleAlphaNum = document.getElementById('pwdRuleAlphaNum');
    const ruleMatch = document.getElementById('pwdRuleMatch');

    function checkRules() {
      const val = newEl.value;
      const conf = confEl.value;
      ruleLen.classList.toggle('ok', val.length >= 8);
      ruleAlphaNum.classList.toggle('ok', /[A-Za-z]/.test(val) && /\d/.test(val));
      ruleMatch.classList.toggle('ok', val.length > 0 && val === conf);
    }

    if (newEl && confEl) {
      newEl.addEventListener('input', checkRules);
      confEl.addEventListener('input', checkRules);
    }

    window.addEventListener('click', function (e) {
      const modal = document.getElementById('changePasswordModal');
      if (e.target === modal) {
        closeChangePasswordModal();
      }
    });
  })();
</script>
