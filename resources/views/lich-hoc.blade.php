@php
  $title = $admin ? 'Quản lý lịch học' : 'Thời khóa biểu';
  $role = $admin ? 'Phòng Đào tạo' : ($teacher ? 'Giảng viên' : 'Sinh viên');
  $params = ['semester_id'=>$semester?->id, 'section_id'=>$selected?->id];
  $weekParams = $params + ['week'=>$week->toDateString()];
  $pending = $changes->where('status','pending')->count();
  $unscheduled = $sections->reject(fn ($item) => $item->has_calendar);
  $scheduled = $sections->filter(fn ($item) => $item->has_calendar);
  $labels = ['Thứ Hai','Thứ Ba','Thứ Tư','Thứ Năm','Thứ Sáu','Thứ Bảy','Chủ nhật'];
  $active = $events->where('status','scheduled');
  $next = $active->first(fn ($event) => $event->starts_at > now('Asia/Ho_Chi_Minh')->toDateTimeString());
  $exams = $active->where('kind','exam')->count();
  $dates = collect();
  for ($date = $whole ? $from : $week; $date->lte($whole ? $to : $week->addDays(6)); $date = $date->addDay()) {
      if (!$whole || $days->has($date->toDateString()) || $holidays->has($date->toDateString())) {
          $dates->push($date);
      }
  }
@endphp
<div class="edu-cal" @if($errors->any() && old('calendar_dialog')) data-retry="{{ json_encode(session()->getOldInput()) }}" @endif>
  @if ($teacher)
    @if (session('success'))<p class="lc-alert" role="status">{{ session('success') }}</p>@endif
    @if ($errors->any())<p class="lc-alert bad" role="alert">{{ $errors->first() }}</p>@endif
  @endif
  <div class="breadcrumb">{{ $role }} &nbsp;/&nbsp; <b>{{ $title }}</b></div>
  <div class="lc-heading">
    <div>
      <h1>{{ $title }}</h1>
      <p class="lc-sub">{{ $semester ? $semester->semester_name.' · '.$semester->academic_year : 'Chưa có học kỳ' }} @if ($semester) &nbsp; / &nbsp; {{ $semester->start_date->format('d/m/Y') }} – {{ $semester->end_date->format('d/m/Y') }} @endif</p>
    </div>
    <div class="lc-actions">
      @if ($admin && $dated)
        <a class="lc-btn" href="{{ route('admin.lophocphan',['create'=>1]) }}">Tạo lớp</a>
        <button type="button" class="lc-btn" data-open="lc-holiday">Ngày nghỉ</button>
        @if ($unscheduled->isNotEmpty())<button type="button" class="lc-btn" data-open="lc-plan">Xếp lịch ({{ $unscheduled->count() }})</button>@endif
        @if ($scheduled->isNotEmpty())<button type="button" class="lc-btn primary" data-open="lc-add">＋ Thêm buổi</button>@endif
      @elseif (!$admin)
        <a class="lc-btn" href="{{ route($route, $weekParams + ['export'=>'csv','view'=>$whole?'term':null]) }}">Xuất lịch CSV</a>
        <button type="button" class="lc-btn" onclick="window.print()">In lịch</button>
      @endif
    </div>
  </div>
  @if ($admin && !$dated)
    <p class="lc-alert bad">Cần nâng cấp cơ sở dữ liệu MySQL để quản lý lịch theo ngày.</p>
  @else
    @if ($admin || $teacher)
      <div class="lc-tabs" aria-label="Chế độ quản lý">
        <button type="button" data-panel="calendar" aria-pressed="true">{{ $admin ? 'Lịch toàn trường' : 'Lịch giảng dạy' }}</button>
        @if ($dated)
          <button type="button" data-panel="changes" aria-pressed="false">{{ $admin ? 'Yêu cầu đổi lịch' : 'Yêu cầu đã gửi' }} <span>{{ $pending }}</span></button>
        @endif
        @if ($admin)<a href="{{ route('admin.nguyenvong',['semester_id'=>$semester?->id]) }}">Lớp nguyện vọng ↗</a>@endif
      </div>
    @endif
    <div data-content="calendar">
      <section class="lc-board" aria-label="Lịch học và thi">
        <div class="lc-bar">
          <div class="lc-actions">
            <div class="lc-switch">
              <a href="{{ route($route,$weekParams) }}" @if (!$whole) aria-current="page" @endif>Tuần</a>
              <a href="{{ route($route,$weekParams + ['view'=>'term']) }}" @if ($whole) aria-current="page" @endif>Cả kỳ</a>
            </div>
            @if (!$whole)
              @if ($week->gt($first))<a class="lc-btn square" aria-label="Tuần trước" href="{{ route($route,$params+['week'=>$week->subWeek()->toDateString()]) }}">‹</a>@endif
              <strong>{{ $week->format('d/m') }} – {{ $week->addDays(6)->format('d/m/Y') }}</strong>
              @if ($week->addDays(6)->lt($last))<a class="lc-btn square" aria-label="Tuần sau" href="{{ route($route,$params+['week'=>$week->addWeek()->toDateString()]) }}">›</a>@endif
              <a class="lc-btn" href="{{ route($route, $today->betweenIncluded($first,$last) ? $params : []) }}">Hôm nay</a>
            @else
              <strong>{{ $dates->count() }} ngày có lịch</strong>
            @endif
          </div>
          <form class="lc-actions" method="get" action="{{ route($route) }}">
            <input type="hidden" name="semester_id" value="{{ $semester?->id }}">
            @if ($whole)
              <input type="hidden" name="view" value="term">
            @else
              @php $relativeWeek=$teacher && preg_match('/^-?\d{1,4}$/D',request()->string('week')->toString()); @endphp
              @if($relativeWeek)
                <input type="hidden" name="week" value="{{ request()->integer('week') }}">
              @endif
              <input type="date" aria-label="Đến ngày" @unless($relativeWeek) name="week" @endunless min="{{ $first->toDateString() }}" max="{{ $last->toDateString() }}" value="{{ $from->toDateString() }}" onchange="this.form.elements.week.value=this.value;this.form.submit()">
            @endif
            <select name="section_id" aria-label="Lọc lớp học phần" onchange="this.form.submit()">
              <option value="">Tất cả lớp ({{ $sections->count() }})</option>
              @foreach ($sections as $section)
                <option value="{{ $section->id }}" @selected($selected?->is($section))>{{ $section->section_code }} · {{ $section->course->course_name }}</option>
              @endforeach
            </select>
          </form>
        </div>
        <div class="lc-stats">
          <div class="lc-actions">
            <span><i></i>{{ $active->count() - $exams }} buổi học</span>
            <span><i class="exam"></i>{{ $exams }} buổi thi</span>
            <span><i class="paused"></i>{{ $events->count() - $active->count() }} buổi nghỉ / tạm ngưng</span>
          </div>
          @if ($admin && $selected)
            <a class="lc-link" href="{{ route('admin.lophocphan',['q'=>$selected->section_code,'edit'=>$selected->id]) }}">Phân công giảng viên ↗</a>
          @elseif ($admin || $teacher)
            <span>{{ $admin ? 'Chọn một buổi để chỉnh lịch' : 'Chọn một buổi để gửi yêu cầu' }}</span>
          @else
            <span>{{ $classes->count() }} lớp · {{ $classes->sum('course.credits') }} tín chỉ</span>
          @endif
        </div>
        <div @class(['lc-grid','term'=>$whole])>
          @foreach ($dates as $date)
            @php
              $key = $date->toDateString();
              $items = $days->get($key,collect());
              $holiday = $holidays->get($key);
            @endphp
            <section @class(['lc-day','today'=>$date->isSameDay($today),'outside'=>!$date->betweenIncluded($first,$last),'blank'=>$items->isEmpty() && !$holiday])>
              <div class="lc-head"><span>{{ $labels[$date->dayOfWeekIso-1] }}</span><b>{{ $date->format('d/m') }}</b></div>
              <div class="lc-stack">
                @if ($holiday)<div class="lc-closed">Nghỉ · {{ $holiday }}</div>@endif
                @foreach ($items as $event)
                  @php
                    $lesson = $event->kind === 'lesson';
                    $off = $event->status !== 'scheduled';
                    $sessionLabel = $lesson ? ($event->session_id ? 'Buổi '.$event->session_no.'/'.$event->session_count : 'Ca tuần') : 'Thi cuối kỳ';
                    $time = substr($event->starts_at,11,5).' – '.substr($event->ends_at,11,5);
                    $name = $sections[$event->section_id]->lecturer?->fullname ?? 'Chưa phân công';
                    $interactive = ($admin || $teacher) && $event->session_id;
                  @endphp
                  <article @class(['lc-event','exam'=>!$lesson,'off'=>$off])>
                    <div class="lc-time">{{ $time }}</div>
                    <div class="lc-course"><strong>{{ $event->course_name }}</strong><small>{{ $event->section_code }}{{ $event->section_type==='requested' ? ' · NV' : '' }}</small></div>
                    <div class="lc-place">{{ $event->room }}@unless ($teacher)<small>{{ $name }}</small>@endunless</div>
                    <div class="lc-state">
                      <b>{{ $sessionLabel }}</b>
                      @if ($off)<small>{{ $event->status==='cancelled' ? 'Đã hủy' : 'Tạm ngưng' }}{{ $event->note ? ' · '.$event->note : '' }}</small>
                      @elseif ($event->is_provisional)<small>Dự kiến</small>@endif
                    </div>
                    @if ($interactive)
                      <button type="button" class="lc-hit" data-open="lc-edit"
                        aria-label="{{ $admin ? 'Sửa' : 'Đề xuất thay đổi' }} {{ $event->section_code }} {{ $sessionLabel }} {{ $date->format('d/m') }}"
                        data-url="{{ $admin ? route('admin.lichhoc.update',$event->session_id) : route('giangvien.thoikhoabieu.request') }}"
                        data-id="{{ $event->session_id }}" data-title="{{ $event->course_name }} · {{ $time }} · {{ $event->room }} · {{ $event->section_code }} · {{ $sessionLabel }} · {{ $date->format('d/m/Y') }}"
                        data-date="{{ $key }}" data-start="{{ substr($event->starts_at,11,5) }}" data-end="{{ substr($event->ends_at,11,5) }}"
                        data-room="{{ $event->room }}" data-status="{{ $event->status }}" data-draft="{{ (int)$event->is_provisional }}"></button>
                    @else
                      @if($teacher)
                        <a class="lc-hit" href="{{ route('giangvien.roster',$event->section_id) }}" aria-label="Chi tiết lớp {{ $event->section_code }}"></a>
                      @else
                        <button type="button" class="lc-hit" data-student-details aria-label="Chi tiết {{ $event->section_code }} {{ $sessionLabel }}"
                          data-course="{{ $event->course_name }}" data-code="{{ $event->section_code }} · {{ $sessionLabel }}"
                          data-lecturer="{{ $name }}" data-room="{{ $event->room }}"
                          data-schedule="{{ $date->format('d/m/Y') }} · {{ $time }}{{ $off ? ' · Nghỉ học' : '' }}"
                          data-credits="{{ $sections[$event->section_id]->course->credits }} tín chỉ"></button>
                      @endif
                    @endif
                  </article>
                @endforeach
              </div>
            </section>
          @endforeach
        </div>
        @if ($events->isEmpty())
          <div class="lc-empty"><strong>Chưa có lịch {{ $whole ? 'trong học kỳ' : 'trong tuần' }} này</strong>
            @if (!$whole)<a class="lc-link" href="{{ route($route,$params+['view'=>'term']) }}">Xem cả học kỳ →</a>@endif
          </div>
        @endif
      </section>
      @if (!$admin)
        @if ($next)
          <div class="lc-next"><strong>{{ $next->kind==='exam' ? 'Buổi thi tiếp theo' : 'Buổi tiếp theo' }}</strong>
            {{ date('H:i · d/m/Y',strtotime($next->starts_at)) }} · {{ $next->course_name }} · {{ $next->room }}
          </div>
        @endif
        <p class="lc-foot">Có thể tra cứu lịch trong 12 tháng gần nhất. Lịch hiển thị theo giờ Việt Nam.</p>
      @endif
    </div>
    @if (($admin || $teacher) && $dated)
      @include('lich-dieu-chinh')
    @endif
  @endif
</div>
<script src="{{ asset('js/lich-hoc.js') }}" defer></script>
