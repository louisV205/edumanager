<label>{{ $planning ? 'Ngày học đầu tiên' : 'Ngày' }}
  <input type="date" name="date" required min="{{ $semester?->start_date->toDateString() }}" max="{{ $semester?->end_date->toDateString() }}"
    value="{{ $planning && $semester ? $semester->start_date->toDateString() : '' }}">
</label>
<label>Phòng học<input type="text" name="room" required maxlength="50" placeholder="Nhập tên phòng"></label>
<label>Bắt đầu<input type="time" name="start_time" required value="07:00"></label>
<label>Kết thúc<input type="time" name="end_time" required value="09:30"></label>
@if ($planning)
  <label>Giảng viên
    <select name="lecturer_id" required>
      <option value="">Chọn giảng viên</option>
      @foreach ($lecturers as $lecturer)
        <option value="{{ $lecturer->id }}">{{ $lecturer->fullname }} · {{ $lecturer->lecturer_code }}</option>
      @endforeach
    </select>
  </label>
  <label>Số buổi học<input type="number" name="session_count" value="15" min="1" max="365" required></label>
  <p class="lc-hint wide">Lịch lặp hằng tuần, bỏ qua ngày nghỉ toàn trường. Thi cùng ca sau buổi cuối một tuần.</p>
@endif
