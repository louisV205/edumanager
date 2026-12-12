<dialog id="student-confirmation" class="student-dialog" aria-labelledby="student-confirm-title">
  <div class="student-dialog-heading">
    <h2 id="student-confirm-title"></h2>
    <button type="button" class="student-action" data-student-close aria-label="Đóng hộp thoại">×</button>
  </div>
  <p id="student-confirm-message"></p>
  <div id="student-confirm-course" class="student-dialog-details" hidden>
    <strong data-course></strong>
    <span data-code></span>
    <span data-schedule></span>
    <span data-credits></span>
  </div>
  <div class="student-dialog-actions">
    <button type="button" class="student-action" data-student-close data-back autofocus>Quay lại</button>
    <button type="button" class="student-action primary" data-confirm></button>
  </div>
</dialog>

@if (request()->routeIs('sinhvien.thoikhoabieu'))
  <dialog id="student-class-details" class="student-dialog student-drawer" aria-labelledby="student-class-title">
    <div class="student-dialog-heading">
      <h2 id="student-class-title">Chi tiết lớp học</h2>
      <button type="button" class="student-action" data-student-close aria-label="Đóng chi tiết lớp">×</button>
    </div>
    <p class="course-code" data-code></p>
    <h3 data-course></h3>
    <dl>
      <dt>Giảng viên</dt><dd data-lecturer></dd>
      <dt>Phòng học</dt><dd data-room></dd>
      <dt>Lịch học</dt><dd data-schedule></dd>
      <dt>Khối lượng học tập</dt><dd data-credits></dd>
    </dl>
    <button type="button" class="student-action primary" data-student-close>Đóng</button>
  </dialog>
@endif
