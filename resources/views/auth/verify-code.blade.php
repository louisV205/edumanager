<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduManager — Xác minh mã</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: "Be Vietnam Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background: #ffffff;
      color: #17324d;
      min-height: 100vh;
      display: flex;
    }

    .auth-container {
      display: flex;
      width: 100vw;
      min-height: 100vh;
    }

    /* --- CỘT TRÁI: GIỚI THIỆU EDUMANAGER (672 / 1440 = 46.67%) --- */
    .auth-brand-pane {
      width: 46.67%;
      background: linear-gradient(180deg, #edf3f9 0%, #f1f6fb 100%);
      padding: 56px 56px 48px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
      border-right: 1px solid #e6edf4;
    }

    .concentric-circles {
      position: absolute;
      bottom: -155px;
      right: -135px;
      width: 480px;
      height: 480px;
      pointer-events: none;
    }
    .circle-ring {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      border-radius: 50%;
      border: 1px solid rgba(36, 91, 143, 0.11);
    }
    .ring-1 { width: 450px; height: 450px; }
    .ring-2 { width: 320px; height: 320px; border-color: rgba(36, 91, 143, 0.14); }

    .brand-top {
      display: flex;
      align-items: center;
      gap: 12px;
      z-index: 2;
      text-decoration: none;
    }
    .brand-logo-badge {
      width: 40px;
      height: 40px;
      border-radius: 11px;
      background: #245b8f;
      color: #ffffff;
      font-size: 19px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .brand-text-name {
      font-size: 20px;
      font-weight: 700;
      letter-spacing: -0.3px;
      color: #17324d;
    }

    .brand-center {
      margin: auto 0;
      max-width: 440px;
      z-index: 2;
    }
    .brand-eyebrow {
      font-size: 11.5px;
      font-weight: 700;
      color: #1e6091;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .brand-eyebrow::before {
      content: "";
      display: inline-block;
      width: 24px;
      height: 2px;
      background: #168c8c;
      border-radius: 2px;
    }
    .brand-heading {
      font-size: 38px;
      font-weight: 700;
      line-height: 1.22;
      letter-spacing: -0.8px;
      color: #17324d;
      margin-bottom: 18px;
    }
    .brand-description {
      font-size: 14.5px;
      line-height: 1.65;
      color: #5b6673;
      margin-bottom: 26px;
      max-width: 410px;
    }

    .brand-steps {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 13px;
    }
    .brand-steps li {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 13.5px;
      color: #4b5a69;
      font-weight: 500;
    }
    .brand-step-num {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      background: #ffffff;
      border: 1px solid #d5e2ee;
      color: #245b8f;
      font-size: 11.5px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .brand-steps li.active {
      color: #17324d;
      font-weight: 600;
    }
    .brand-steps li.active .brand-step-num {
      background: #245b8f;
      border-color: #245b8f;
      color: #ffffff;
    }

    .brand-footer {
      font-size: 12.5px;
      color: #7c8b99;
      z-index: 2;
    }

    /* --- CỘT PHẢI: FORM XÁC MINH MÃ (768 / 1440 = 53.33%) --- */
    .auth-form-pane {
      width: 53.33%;
      background: #ffffff;
      padding: 56px 64px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .form-wrapper {
      width: 100%;
      max-width: 440px;
    }

    /* Stepper */
    .recovery-stepper {
      display: flex;
      align-items: center;
      width: 100%;
      margin-bottom: 34px;
    }
    .step-item {
      display: flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
    }
    .step-circle {
      width: 26px;
      height: 26px;
      border-radius: 50%;
      border: 1px solid #d8e1ea;
      background: #ffffff;
      color: #8c99a6;
      font-size: 12px;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .step-label {
      font-size: 12.5px;
      font-weight: 500;
      color: #8c99a6;
    }
    .step-item.completed .step-circle {
      background: #e8f6f4;
      border-color: #b7e3dd;
      color: #168c8c;
      font-size: 13px;
      font-weight: 700;
    }
    .step-item.active .step-circle {
      background: #245b8f;
      border-color: #245b8f;
      color: #ffffff;
    }
    .step-item.active .step-label {
      color: #245b8f;
      font-weight: 600;
    }
    .step-line {
      flex: 1;
      height: 1px;
      background: #e2e8f0;
      margin: 0 12px;
      min-width: 24px;
    }

    /* Heading Form */
    .form-heading-group {
      margin-bottom: 22px;
    }
    .section-tag {
      font-size: 11px;
      font-weight: 700;
      color: #168c8c;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 8px;
    }
    .form-title {
      font-size: 28px;
      font-weight: 700;
      color: #17324d;
      letter-spacing: -0.5px;
      margin-bottom: 10px;
    }
    .form-subtitle {
      font-size: 13.5px;
      line-height: 1.6;
      color: #5b6673;
    }
    .form-subtitle strong {
      color: #17324d;
      font-weight: 600;
    }

    /* Alerts */
    .alert-status {
      background: #ecfdf5;
      border: 1px solid #a7f3d0;
      color: #065f46;
      padding: 11px 14px;
      border-radius: 8px;
      font-size: 12.5px;
      line-height: 1.5;
      margin-bottom: 16px;
    }
    .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #dc2626;
      padding: 11px 14px;
      border-radius: 8px;
      font-size: 12.5px;
      margin-bottom: 16px;
    }

    /* OTP Fields */
    .form-group {
      margin-bottom: 18px;
    }
    .form-label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #17324d;
      margin-bottom: 10px;
    }
    .otp-inputs-row {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 10px;
    }
    .otp-digit {
      width: 100%;
      height: 54px;
      text-align: center;
      font-size: 20px;
      font-weight: 600;
      color: #17324d;
      border: 1px solid #d8e1ea;
      border-radius: 9px;
      background: #ffffff;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      font-family: inherit;
    }
    .otp-digit:focus {
      border-color: #245b8f;
      box-shadow: 0 0 0 3px rgba(36, 91, 143, 0.12);
    }
    .otp-hint {
      margin-top: 10px;
      font-size: 12px;
      color: #7c8b99;
    }

    /* Buttons */
    .btn-submit {
      width: 100%;
      height: 46px;
      background: #245b8f;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 14.5px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s, transform 0.1s;
      font-family: inherit;
    }
    .btn-submit:hover {
      background: #1c4973;
    }
    .btn-submit:active {
      transform: translateY(1px);
    }

    /* Resend Row */
    .resend-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 14px;
      margin-bottom: 16px;
      font-size: 12.5px;
    }
    .resend-timer {
      color: #7c8b99;
    }
    .resend-btn {
      background: none;
      border: none;
      color: #245b8f;
      font-size: 12.5px;
      font-weight: 600;
      cursor: pointer;
      font-family: inherit;
      padding: 0;
    }
    .resend-btn:hover {
      text-decoration: underline;
    }
    .resend-btn:disabled {
      color: #9aa5b1;
      cursor: not-allowed;
      text-decoration: none;
    }

    /* Outline Button: Thay đổi email */
    .btn-change-email {
      width: 100%;
      height: 44px;
      background: #ffffff;
      color: #17324d;
      border: 1px solid #d8e1ea;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: background 0.15s, border-color 0.15s;
    }
    .btn-change-email:hover {
      background: #f8fafc;
      border-color: #c2cfd9;
    }

    @media (max-width: 992px) {
      .auth-container { flex-direction: column; }
      .auth-brand-pane, .auth-form-pane { width: 100%; padding: 40px 24px; }
      .brand-center { margin: 36px 0; }
    }
  </style>
</head>
<body>

  <div class="auth-container">
    <!-- CỘT TRÁI: GIỚI THIỆU EDUMANAGER -->
    <aside class="auth-brand-pane">
      <div class="concentric-circles" aria-hidden="true">
        <div class="circle-ring ring-1"></div>
        <div class="circle-ring ring-2"></div>
      </div>

      <a href="{{ route('login') }}" class="brand-top">
        <div class="brand-logo-badge">E</div>
        <div class="brand-text-name">EduManager</div>
      </a>

      <div class="brand-center">
        <div class="brand-eyebrow">KHÔI PHỤC TÀI KHOẢN</div>
        <h1 class="brand-heading">
          Lấy lại quyền truy<br />cập<br />một cách an toàn
        </h1>
        <p class="brand-description">
          Làm theo các bước xác minh để tạo mật khẩu mới cho tài khoản EduManager của bạn.
        </p>

        <ul class="brand-steps">
          <li>
            <span class="brand-step-num">1</span>
            <span>Nhập email đã đăng ký</span>
          </li>
          <li class="active">
            <span class="brand-step-num">2</span>
            <span>Xác minh mã gửi qua email</span>
          </li>
          <li>
            <span class="brand-step-num">3</span>
            <span>Tạo mật khẩu mới</span>
          </li>
        </ul>
      </div>

      <div class="brand-footer">
        EduManager · Cổng thông tin đào tạo
      </div>
    </aside>

    <!-- CỘT PHẢI: FORM XÁC MINH MÃ -->
    <main class="auth-form-pane">
      <div class="form-wrapper">

        <!-- Stepper tiến trình khôi phục -->
        <div class="recovery-stepper" aria-label="Tiến trình khôi phục">
          <div class="step-item completed">
            <span class="step-circle">✓</span>
            <span class="step-label">Email</span>
          </div>
          <div class="step-line"></div>
          <div class="step-item active">
            <span class="step-circle">2</span>
            <span class="step-label">Xác minh</span>
          </div>
          <div class="step-line"></div>
          <div class="step-item">
            <span class="step-circle">3</span>
            <span class="step-label">Mật khẩu mới</span>
          </div>
        </div>

        <div class="form-heading-group">
          <div class="section-tag">BƯỚC 2 TRÊN 3</div>
          <h2 class="form-title">Kiểm tra email</h2>
          <p class="form-subtitle">
            Nếu email này khớp với tài khoản, mã xác minh sẽ được gửi đến <strong>{{ $maskedEmail }}.</strong> Nhập mã 6 chữ số để tiếp tục.
          </p>
        </div>

        @if(session('status'))
          <div class="alert-status">
            {{ session('status') }}
          </div>
        @endif

        @if($errors->has('otp'))
          <div class="alert-error">
            {{ $errors->first('otp') }}
          </div>
        @endif

        <form action="{{ route('password.verify.post') }}" method="POST" id="otpForm">
          @csrf
          <input type="hidden" name="otp" id="otpCombined" value="" />

          <div class="form-group">
            <label class="form-label" for="otp1">Mã xác minh</label>
            <div class="otp-inputs-row">
              <input type="text" id="otp1" class="otp-digit" inputmode="numeric" maxlength="1" autocomplete="one-time-code" aria-label="Chữ số 1" autofocus />
              <input type="text" id="otp2" class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Chữ số 2" />
              <input type="text" id="otp3" class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Chữ số 3" />
              <input type="text" id="otp4" class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Chữ số 4" />
              <input type="text" id="otp5" class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Chữ số 5" />
              <input type="text" id="otp6" class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Chữ số 6" />
            </div>
            <div class="otp-hint">Mã có hiệu lực trong 10 phút và chỉ sử dụng được một lần.</div>
          </div>

          <button type="submit" class="btn-submit">
            Xác minh mã
          </button>
        </form>

        <div class="resend-row">
          <span class="resend-timer" id="resendTimerText">
            @if($remaining)
              Bạn có thể gửi lại mã sau <span id="countdown">00:{{ sprintf('%02d', $remaining) }}</span>
            @else
              Bạn chưa nhận được mã?
            @endif
          </span>
          <form action="{{ route('password.resend') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="resend-btn" id="resendBtn" @if($remaining) disabled style="opacity:0.45;cursor:not-allowed;" @endif>Gửi lại mã</button>
          </form>
        </div>

        <a href="{{ route('password.request') }}" class="btn-change-email">
          Thay đổi email
        </a>

      </div>
    </main>
  </div>

  <script>
    (function () {
      const digits = Array.from(document.querySelectorAll('.otp-digit'));
      const hiddenInput = document.getElementById('otpCombined');
      const form = document.getElementById('otpForm');

      function syncOtp() {
        hiddenInput.value = digits.map(el => el.value.trim()).join('');
      }

      digits.forEach((input, idx) => {
        input.addEventListener('input', (e) => {
          const val = e.target.value.replace(/\D/g, '');
          e.target.value = val ? val[val.length - 1] : '';
          syncOtp();
          if (e.target.value && idx < digits.length - 1) {
            digits[idx + 1].focus();
          }
        });

        input.addEventListener('keydown', (e) => {
          if (e.key === 'Backspace' && !e.target.value && idx > 0) {
            digits[idx - 1].focus();
          }
        });

        input.addEventListener('paste', (e) => {
          e.preventDefault();
          const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
          pasted.split('').forEach((ch, i) => {
            if (digits[i]) digits[i].value = ch;
          });
          syncOtp();
          const nextIdx = Math.min(pasted.length, digits.length - 1);
          if (digits[nextIdx]) digits[nextIdx].focus();
        });
      });

      form.addEventListener('submit', () => {
        syncOtp();
      });

      // Countdown 00:45 khi vừa gửi mã mới
      let remaining = {{ $remaining }};
      const countdownEl = document.getElementById('countdown');
      const timerTextEl = document.getElementById('resendTimerText');
      const resendBtn = document.getElementById('resendBtn');
      if (remaining > 0) {
        const interval = setInterval(() => {
          remaining--;
          if (remaining <= 0) {
            clearInterval(interval);
            timerTextEl.textContent = 'Bạn chưa nhận được mã?';
            if (resendBtn) {
              resendBtn.disabled = false;
              resendBtn.style.opacity = '1';
              resendBtn.style.cursor = 'pointer';
            }
          } else if (countdownEl) {
            const sec = remaining < 10 ? '0' + remaining : remaining;
            countdownEl.textContent = '00:' + sec;
          }
        }, 1000);
      }
    })();
  </script>
</body>
</html>
