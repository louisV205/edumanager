<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>EduManager — Tạo mật khẩu mới</title>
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

    /* --- CỘT PHẢI: FORM NHẬP MẬT KHẨU MỚI (768 / 1440 = 53.33%) --- */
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
      margin-bottom: 8px;
    }
    .form-subtitle {
      font-size: 13.5px;
      line-height: 1.6;
      color: #5b6673;
    }

    /* Alerts */
    .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #dc2626;
      padding: 11px 14px;
      border-radius: 8px;
      font-size: 12.5px;
      margin-bottom: 16px;
    }

    /* Form Fields */
    .form-group {
      margin-bottom: 16px;
    }
    .form-label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #17324d;
      margin-bottom: 7px;
    }
    .input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }
    .form-input {
      width: 100%;
      height: 46px;
      padding: 0 56px 0 14px;
      font-size: 14px;
      color: #17324d;
      border: 1px solid #d9e1e8;
      border-radius: 8px;
      background: #ffffff;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
      font-family: inherit;
    }
    .form-input::placeholder {
      color: #9aa5b1;
    }
    .form-input:focus {
      border-color: #245b8f;
      box-shadow: 0 0 0 3px rgba(36, 91, 143, 0.12);
    }
    .password-toggle-btn {
      position: absolute;
      right: 14px;
      background: none;
      border: none;
      color: #245b8f;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      padding: 4px;
      font-family: inherit;
    }
    .password-toggle-btn:hover {
      text-decoration: underline;
    }

    /* Password Rules */
    .password-rules {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 6px;
      margin: 14px 0 20px;
    }
    .password-rules li {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 12.5px;
      color: #5b6673;
      transition: color 0.15s;
    }
    .rule-check {
      color: #245b8f;
      font-weight: 700;
      font-size: 13px;
    }
    .password-rules li.passed {
      color: #15803d;
    }
    .password-rules li.passed .rule-check {
      color: #16a34a;
    }

    /* Submit Button */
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

    /* Link Quay lại đăng nhập */
    .back-login-row {
      margin-top: 20px;
    }
    .back-login-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: #245b8f;
      text-decoration: none;
    }
    .back-login-link:hover {
      text-decoration: underline;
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
          <li>
            <span class="brand-step-num">2</span>
            <span>Xác minh mã gửi qua email</span>
          </li>
          <li class="active">
            <span class="brand-step-num">3</span>
            <span>Tạo mật khẩu mới</span>
          </li>
        </ul>
      </div>

      <div class="brand-footer">
        EduManager · Cổng thông tin đào tạo
      </div>
    </aside>

    <!-- CỘT PHẢI: FORM TẠO MẬT KHẨU MỚI -->
    <main class="auth-form-pane">
      <div class="form-wrapper">

        <!-- Stepper tiến trình khôi phục -->
        <div class="recovery-stepper" aria-label="Tiến trình khôi phục">
          <div class="step-item completed">
            <span class="step-circle">✓</span>
            <span class="step-label">Email</span>
          </div>
          <div class="step-line"></div>
          <div class="step-item completed">
            <span class="step-circle">✓</span>
            <span class="step-label">Xác minh</span>
          </div>
          <div class="step-line"></div>
          <div class="step-item active">
            <span class="step-circle">3</span>
            <span class="step-label">Mật khẩu mới</span>
          </div>
        </div>

        <div class="form-heading-group">
          <div class="section-tag">BƯỚC 3 TRÊN 3</div>
          <h2 class="form-title">Tạo mật khẩu mới</h2>
          <p class="form-subtitle">
            Chọn mật khẩu mới mà bạn chưa sử dụng cho tài khoản này.
          </p>
        </div>

        @if($errors->any())
          <div class="alert-error">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('password.reset.post') }}" method="POST">
          @csrf

          <div class="form-group">
            <label class="form-label" for="newPassword">Mật khẩu mới</label>
            <div class="input-wrapper">
              <input
                type="password"
                id="newPassword"
                name="password"
                class="form-input"
                placeholder="Nhập mật khẩu mới"
                required
                autofocus
              />
              <button type="button" class="password-toggle-btn" onclick="toggleField('newPassword', this)">
                Hiện
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="confirmPassword">Nhập lại mật khẩu mới</label>
            <div class="input-wrapper">
              <input
                type="password"
                id="confirmPassword"
                name="password_confirmation"
                class="form-input"
                placeholder="Nhập lại mật khẩu mới"
                required
              />
              <button type="button" class="password-toggle-btn" onclick="toggleField('confirmPassword', this)">
                Hiện
              </button>
            </div>
          </div>

          <ul class="password-rules">
            <li id="ruleLength">
              <span class="rule-check">✓</span>
              <span>Tối thiểu 8 ký tự</span>
            </li>
            <li id="ruleAlnum">
              <span class="rule-check">✓</span>
              <span>Kết hợp chữ và số để tăng độ mạnh</span>
            </li>
          </ul>

          <button type="submit" class="btn-submit">
            Đổi mật khẩu
          </button>
        </form>

        <div class="back-login-row">
          <a href="{{ route('login') }}" class="back-login-link">
            <span>←</span>
            <span>Quay lại đăng nhập</span>
          </a>
        </div>

      </div>
    </main>
  </div>

  <script>
    function toggleField(inputId, btn) {
      const input = document.getElementById(inputId);
      if (input.type === 'password') {
        input.type = 'text';
        btn.innerText = 'Ẩn';
      } else {
        input.type = 'password';
        btn.innerText = 'Hiện';
      }
    }

    const pwdInput = document.getElementById('newPassword');
    const ruleLength = document.getElementById('ruleLength');
    const ruleAlnum = document.getElementById('ruleAlnum');

    pwdInput.addEventListener('input', () => {
      const val = pwdInput.value;
      ruleLength.classList.toggle('passed', val.length >= 8);
      ruleAlnum.classList.toggle('passed', /[A-Za-z]/.test(val) && /\d/.test(val));
    });
  </script>
</body>
</html>
