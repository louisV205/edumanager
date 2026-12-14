@extends('layouts.admin-preview',['screen'=>'nguyen-vong'])
@section('title','Lớp nguyện vọng')
@push('styles')
  <link rel="stylesheet" href="{{ asset('css/lich-hoc.css') }}">
@endpush
@section('content')
  @php
    $pending = $wishes->where('status','pending');
    $open = $classes->where('status','Đang mở');
    $canOpen = $semester && $semester->end_date->toDateString() >= $today->toDateString();
  @endphp
  <div class="edu-cal" @if($errors->any() && old('calendar_dialog')) data-retry="{{ json_encode(session()->getOldInput()) }}" @endif>
    <div class="breadcrumb">Phòng Đào tạo &nbsp;/&nbsp; <b>Lớp nguyện vọng</b></div>
    <div class="lc-heading">
      <div><h1>Lớp nguyện vọng</h1><p class="lc-sub">{{ $semester ? $semester->semester_name.' · '.$semester->academic_year : 'Chưa có học kỳ' }}</p></div>
      @if ($dated && $canOpen)<button class="lc-btn primary" data-open="lc-new">＋ Mở lớp nguyện vọng</button>@endif
    </div>
    @if (!$dated)
      <p class="lc-alert bad">Cần nâng cấp cơ sở dữ liệu MySQL để quản lý nguyện vọng.</p>
    @else
      <section class="lc-overview">
        <div><small>Chờ xét duyệt</small><strong>{{ $pending->count() }}</strong><span>{{ $pending->where('study_type','retake')->count() }} học lại · {{ $pending->where('study_type','improvement')->count() }} cải thiện</span></div>
        <div><small>Lớp đang mở</small><strong>{{ $open->count() }}</strong><span>{{ $open->sum('occupied') }} / {{ $open->sum('capacity') }} chỗ đã đăng ký</span></div>
        <div><small>Học phí mỗi tín chỉ</small><strong>{{ $rate ? number_format($rate*2,0,',','.').' đ' : 'Chưa có giá' }}</strong><span>Gấp đôi đơn giá tín chỉ thường</span></div>
      </section>
      <div class="lc-tabs">
        <button type="button" data-panel="pending" aria-pressed="true">Chờ duyệt <span>{{ $pending->count() }}</span></button>
        <button type="button" data-panel="past" aria-pressed="false">Đã xử lý</button>
        <a href="{{ route('admin.lichhoc',['semester_id'=>$semester?->id]) }}">Quản lý lịch học ↗</a>
      </div>
      @foreach (['pending'=>$pending,'past'=>$wishes->where('status','!=','pending')] as $panel=>$list)
        <section class="lc-board" data-content="{{ $panel }}" @if($panel==='past') hidden @endif>
          @forelse ($list->groupBy('course_id') as $courseId=>$group)
            @php $matching = $open->where('course_id',$courseId); @endphp
            <div class="lc-bar tint">
              <div><strong>{{ $group->first()->course_code }} · {{ $group->first()->course_name }}</strong><small>{{ $group->count() }} nguyện vọng</small></div>
              @if ($canOpen && $panel==='pending')<button class="lc-btn" data-open="lc-new" data-course="{{ $courseId }}">＋ Mở lớp cho môn này</button>@endif
            </div>
            @foreach ($group as $wish)
              <div class="lc-row">
                <div><strong>{{ $wish->fullname }}</strong><small>{{ $wish->student_code }}</small></div>
                <div class="lc-desc"><b>{{ $wish->study_type==='retake' ? 'Học lại' : 'Cải thiện' }}</b><small>Điểm lần trước {{ number_format($wish->final_score,2,',','.') }}</small></div>
                @if ($panel==='pending')
                  <form method="post" action="{{ route('admin.nguyenvong.review',$wish->id) }}" class="lc-actions">
                    @csrf @method('PATCH')
                    <select name="section_id" aria-label="Chọn lớp cho {{ $wish->student_code }}" required>
                      <option value="">{{ $matching->isEmpty() ? 'Chưa có lớp' : 'Chọn lớp phù hợp' }}</option>
                      @foreach ($matching as $item)
                        <option value="{{ $item->id }}" @disabled($item->occupied >= $item->capacity)>{{ $item->section_code }} · {{ $item->occupied }}/{{ $item->capacity }} · {{ $item->schedules->first()?->day_of_week_text }} {{ $item->schedules->first()?->start_time }}</option>
                      @endforeach
                    </select>
                    <button class="lc-btn primary" name="decision" value="opened" @disabled(!$canOpen || $matching->isEmpty())>Duyệt</button>
                    <button class="lc-btn danger" formnovalidate name="decision" value="rejected">Từ chối</button>
                  </form>
                @else
                  <span class="lc-pill {{ $wish->status }}">{{ $wish->section_code ?? ($wish->status==='withdrawn' ? 'Đã rút' : 'Đã từ chối') }}</span>
                @endif
              </div>
            @endforeach
          @empty
            <div class="lc-empty"><strong>{{ $panel==='pending' ? 'Không có nguyện vọng chờ duyệt' : 'Chưa có nguyện vọng đã xử lý' }}</strong>
              @if ($panel==='pending')Yêu cầu học lại và cải thiện từ trang đăng ký học phần sẽ xuất hiện tại đây.@endif
            </div>
          @endforelse
        </section>
      @endforeach
      <section class="lc-board lc-classes">
        <div class="lc-bar"><h2>Danh sách lớp nguyện vọng</h2><span>{{ $classes->count() }} lớp</span></div>
        @forelse ($classes as $item)
          <div class="lc-row">
            <div><strong>{{ $item->course->course_name }}</strong><small>{{ $item->section_code }} · {{ $item->status }}</small></div>
            <div class="lc-desc">{{ $item->lecturer?->fullname ?? 'Chưa phân công' }}
              @foreach ($item->schedules as $slot)<small>{{ $slot->day_of_week_text }} · {{ $slot->start_time }}–{{ $slot->end_time }} · {{ $slot->room }}</small>@endforeach
            </div>
            <b>{{ $item->occupied }} / {{ $item->capacity }} SV</b>
            @if ($item->status!=='Đã hủy')<a class="lc-btn" href="{{ route('admin.lichhoc',['section_id'=>$item->id,'semester_id'=>$item->semester_id,'view'=>'term']) }}">Xem lịch</a>@endif
            <a class="lc-link" href="{{ route('admin.lophocphan',['q'=>$item->section_code,'edit'=>$item->id]) }}">Chỉnh sửa</a>
          </div>
        @empty
          <div class="lc-empty">Chưa có lớp nguyện vọng trong học kỳ này.</div>
        @endforelse
      </section>
      <p class="lc-foot">Sinh viên xem lớp đã duyệt trên trang Đăng ký học phần và tự đăng ký trong thời gian mở đợt.</p>
      @if ($canOpen)
        <dialog id="lc-new" class="lc-modal" aria-labelledby="lc-open-title">
          <form method="post" action="{{ route('admin.nguyenvong.store') }}">
            @csrf
            <header><h2 id="lc-open-title">Mở lớp nguyện vọng</h2><button type="button" data-close aria-label="Đóng">×</button></header>
            <p class="lc-context">{{ $semester->semester_name }} · {{ $semester->academic_year }} · Học phí ×2</p>
            <input type="hidden" name="semester_id" value="{{ $semester->id }}">
            <div class="lc-fields">
              <label class="wide">Môn học<select name="course_id" required><option value="">Chọn môn học</option>
                @foreach ($courses as $course)<option value="{{ $course->id }}">{{ $course->course_code }} · {{ $course->course_name }}</option>@endforeach
              </select></label>
              <label>Mã lớp<input name="section_code" required maxlength="60" placeholder="Ví dụ MAT101.NV01"></label>
              <label>Sĩ số tối đa<input type="number" name="capacity" value="35" min="1" max="10000" required></label>
              @include('lich-truong',['planning'=>true])
            </div>
            <footer><button class="lc-btn" type="button" data-close>Đóng</button><button class="lc-btn primary">Mở lớp và xếp lịch</button></footer>
          </form>
        </dialog>
      @endif
    @endif
  </div>
  <script src="{{ asset('js/lich-hoc.js') }}" defer></script>
@endsection
