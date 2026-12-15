<section class="lc-board" data-content="changes" hidden>
  <div class="lc-bar"><h2>{{ $admin ? 'Yêu cầu của giảng viên' : 'Lịch sử yêu cầu' }}</h2><span>{{ $pending }} yêu cầu chờ duyệt trong học kỳ</span></div>
  @forelse ($changes as $change)
    <div class="lc-row">
      <div>
        <strong>{{ $sections[$change->section_id]->section_code }} · {{ ['pause'=>'Báo nghỉ','add'=>'Thêm buổi','move'=>'Đổi lịch'][$change->request_type] }}</strong>
        <small>{{ $change->fullname }} · {{ date('d/m/Y', strtotime($change->requested_at)) }}</small>
      </div>
      <div class="lc-desc">
        @if ($change->session_no !== null)<strong>{{ $change->session_no ? 'Buổi '.$change->session_no : 'Thi cuối kỳ' }} @if ($change->starts_at)· {{ date('d/m/Y H:i',strtotime($change->starts_at)) }} · {{ $change->room }}@endif</strong>@endif
        @if ($change->proposed_start)<div>Đề xuất {{ date('d/m/Y H:i',strtotime($change->proposed_start)) }} – {{ substr($change->proposed_end,11,5) }} · {{ $change->proposed_room }}</div>@endif
        <small>{{ $change->reason }}</small>
      </div>
      @if ($admin && $change->status==='pending')
        <form method="post" action="{{ route('admin.lichhoc.review',$change->id) }}" class="lc-actions">
          @csrf
          <button class="lc-btn danger" name="accept" value="0">Từ chối</button>
          <button class="lc-btn primary" name="accept" value="1">Duyệt</button>
        </form>
      @else
        <span class="lc-pill {{ $change->status }}">{{ ['pending'=>'Chờ duyệt','approved'=>'Đã duyệt','rejected'=>'Từ chối'][$change->status] }}</span>
      @endif
    </div>
  @empty
    <div class="lc-empty">Chưa có yêu cầu điều chỉnh trong học kỳ này.</div>
  @endforelse
</section>
<dialog class="lc-modal" id="lc-edit" aria-labelledby="lc-edit-title">
  <form method="post">
    @csrf
    <header><h2 id="lc-edit-title">{{ $admin ? 'Điều chỉnh lịch' : 'Gửi yêu cầu tới Phòng Đào tạo' }}</h2><button type="button" data-close aria-label="Đóng">×</button></header>
    <p class="lc-context" data-title></p>
    <div class="lc-fields">
      @if ($admin)
        @method('PATCH')
        <label>Trạng thái
          <select name="status">
            <option value="scheduled">Có lịch</option><option value="paused">Tạm ngưng</option><option value="cancelled">Hủy buổi</option>
          </select>
        </label>
        <label>Xác nhận
          <select name="is_provisional"><option value="1">Dự kiến</option><option value="0">Chính thức</option></select>
        </label>
      @else
        <input type="hidden" name="session_id">
        <label class="wide">Loại yêu cầu
          <select name="request_type">
            <option value="pause">Báo nghỉ buổi này</option><option value="move">Đổi lịch hoặc học bù</option><option value="add">Thêm buổi cho lớp</option>
          </select>
        </label>
      @endif
      @include('lich-hoc.truong',['planning'=>false])
      <label class="wide">Lý do {{ $admin ? 'khi đổi lịch' : 'đề xuất' }}<textarea name="reason" maxlength="500" rows="2" @required(!$admin)></textarea></label>
      @if ($admin)<p class="lc-hint wide">Để xếp học bù, chọn “Có lịch” và đổi ngày của chính buổi nghỉ. Nếu chưa đủ buổi, lịch thi sẽ tạm ngưng.</p>@endif
    </div>
    <footer><button class="lc-btn" type="button" data-close>Đóng</button><button class="lc-btn primary">{{ $admin ? 'Lưu thay đổi' : 'Gửi yêu cầu' }}</button></footer>
  </form>
</dialog>
@if ($admin)
  <dialog class="lc-modal" id="lc-holiday" aria-labelledby="lc-holiday-title">
    <form method="post" action="{{ route('admin.lichhoc.holiday') }}">
      @csrf
      <header><h2 id="lc-holiday-title">Ngày nghỉ toàn trường</h2><button type="button" data-close aria-label="Đóng">×</button></header>
      <div class="lc-fields">
        <label class="wide">Ngày nghỉ<input type="date" name="date" required></label>
        <label class="wide">Lý do<input name="reason" maxlength="255" required placeholder="Ví dụ, nghỉ lễ"></label>
        <p class="lc-hint wide">Tất cả buổi học và buổi thi trong ngày này sẽ tạm ngưng, kể cả các lớp ngoài bộ lọc.</p>
        <label class="wide lc-check"><input type="checkbox" required> Xác nhận áp dụng cho toàn trường</label>
      </div>
      <footer><button class="lc-btn" type="button" data-close>Đóng</button><button class="lc-btn primary">Xác nhận ngày nghỉ</button></footer>
    </form>
  </dialog>
  @foreach (['plan'=>$unscheduled,'add'=>$scheduled] as $action=>$choices)
    @continue($choices->isEmpty())
    @php $planning = $action==='plan'; @endphp
    <dialog class="lc-modal" id="lc-{{ $action }}" aria-labelledby="lc-{{ $action }}-title">
      <form method="post" action="{{ route($planning ? 'admin.lichhoc.generate' : 'admin.lichhoc.store') }}">
        @csrf
        <header><h2 id="lc-{{ $action }}-title">{{ $planning ? 'Xếp lịch học kỳ' : 'Thêm buổi học' }}</h2><button type="button" data-close aria-label="Đóng">×</button></header>
        <div class="lc-fields">
          <label class="wide">Lớp học phần
            <select name="section_id" required>
              @foreach ($choices as $choice)
                @php $slot = $choice->schedules->first(); @endphp
                <option value="{{ $choice->id }}" @selected($selected?->is($choice))
                  data-lecturer="{{ $choice->lecturer_id }}" data-count="{{ $choice->session_count }}"
                  data-room="{{ $slot?->room }}" data-start="{{ $slot?->start_time }}" data-end="{{ $slot?->end_time }}"
                  data-first="{{ $slot ? $first->addDays(($slot->day_of_week - 1 - $first->dayOfWeekIso + 7) % 7)->toDateString() : $first->toDateString() }}">
                  {{ $choice->section_code }} · {{ $choice->course->course_name }}
                </option>
              @endforeach
            </select>
          </label>
          @include('lich-hoc.truong',['planning'=>$planning])
          @unless ($planning)
            <label class="wide">Lý do thêm buổi<input name="reason" maxlength="500" required></label>
            <p class="lc-hint wide">Tăng số buổi của lớp thêm một. Nếu cần học bù, hãy đổi ngày của buổi đã nghỉ.</p>
          @endunless
        </div>
        <footer><button class="lc-btn" type="button" data-close>Đóng</button><button class="lc-btn primary">{{ $planning ? 'Tạo lịch dự kiến' : 'Thêm buổi' }}</button></footer>
      </form>
    </dialog>
  @endforeach
@endif
