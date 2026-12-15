@extends('layouts.admin-preview', ['screen'=>'hoc-phi'])
@section('title', 'Quản lý học phí')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hoc-phi.css') }}">
@endpush
@section('content')
@use('App\Services\HocPhiService', 'Fees')
<div class="hp">
    @if(session('success'))<p class="hp-note" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<p class="hp-note" role="alert">{{ $errors->first() }}</p>@endif
    <div class="breadcrumb">Phòng Đào tạo &nbsp; / &nbsp; <b>Học phí</b></div>
    @if (!$enabled || !$semester)
        <h1>Quản lý học phí</h1>
        <p class="hp-note">{{ !$enabled ? 'Cần cơ sở dữ liệu học phí MySQL 8 để sử dụng chức năng này.' : 'Tạo học kỳ để quản lý học phí.' }}</p>
    @elseif (isset($bill))
        <a class="hp-back" href="{{ route('admin.hocphi', request()->only(['semester_id','q','status','page'])) }}">← Danh sách học phí</a>
        <div class="page-heading">
            <div>
                <h1>{{ $bill->fullname }}</h1>
                <p class="subtitle">{{ $bill->student_code }} · {{ $bill->classname }} · {{ $semester->displayName() }}</p>
            </div>
        </div>
        @include('hoc-phi.chi-tiet', ['admin' => true])
    @else
        <div class="page-heading">
            <div>
                <h1>Quản lý học phí</h1>
                <p class="subtitle">{{ $semester->displayName() }}</p>
            </div>
            <button type="button" class="primary-button" onclick="document.getElementById('hp-rate').showModal()">Đơn giá tín chỉ</button>
        </div>

        <section class="hp-stats" aria-label="Tổng quan học kỳ">
            <div><span>Sinh viên đã chốt</span><strong>{{ $totals->finalized }} <small>/ {{ $totals->students }}</small></strong>
                <div class="hp-track"><i style="width:{{ $totals->students ? round(100*$totals->finalized/$totals->students) : 0 }}%"></i></div></div>
            <div><span>Học phí tạm tính</span><strong>{{ $totals->unpriced ? 'Chưa có giá' : Fees::money($totals->estimates ?? 0) }}</strong><small>Chưa tính vào công nợ</small></div>
            <div class="hp-collected"><span>Đã thu</span><strong>{{ Fees::money($totals->paid ?? 0) }}</strong><small>Giao dịch thành công</small></div>
            <div><span>Còn phải thu</span><strong>{{ Fees::money($totals->debt ?? 0) }}</strong><small>Chỉ tính phiếu đã chốt</small></div>
        </section>
        <div class="hp-rate">
            <div><b>{{ $rate ? Fees::money($rate).' / tín chỉ' : 'Chưa có đơn giá năm '.$year }}</b>
                <span>{{ $rate ? 'Học lại và cải thiện ×2 · '.Fees::money($rate*2).' / tín chỉ' : 'Thiết lập đơn giá trước khi chốt học phí.' }}</span>
            </div>
            @if ($deadline)<a href="{{ route('admin.preview.dot-dang-ky') }}">Hạn đăng ký {{ $deadline->format('H:i d/m/Y') }} →</a>@endif
        </div>

        <section class="panel">
            <div class="hp-toolbar">
                <h2>Danh sách sinh viên <small>{{ $rows->total() }}</small></h2>
                <form method="get">
                    <input name="semester_id" type="hidden" value="{{ $semester->id }}">
                    <input name="q" aria-label="Tìm sinh viên" type="search" value="{{ $keyword }}" placeholder="Tên, mã SV hoặc mã phiếu">
                    <select name="status" aria-label="Trạng thái" onchange="this.form.submit()">
                        <option value="">Mọi trạng thái</option>
                        <option value="pending" @selected($status==='pending')>Chờ xác nhận ({{ $totals->pending }})</option>
                        @foreach(Fees::STATES as $key => $label)
                            <option value="{{ $key }}" @selected($status===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="secondary-button">Lọc</button>
                </form>
            </div>
            <div class="table-wrap">
                <table class="hp-table hp-roster">
                    <thead><tr><th>Sinh viên</th><th class="num">Học phí</th><th class="num">Đã thu</th><th class="num">Còn nợ</th><th>Trạng thái</th><th><span class="hp-sr">Thao tác</span></th></tr></thead>
                    <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td><strong>{{ $row->fullname }}</strong><small>{{ $row->student_code }} · {{ $row->classname }}</small></td>
                            <td class="num">{{ Fees::money($row->total_amount) }}</td>
                            <td class="num">{{ Fees::money($row->paid_amount) }}</td>
                            <td class="num">{{ Fees::money($row->balance) }}</td>
                            <td><span class="hp-tag {{ $row->state }}">{{ Fees::STATES[$row->state] }}</span>
                                @if ($row->pending_amount)<small>Chờ xác nhận {{ Fees::money($row->pending_amount) }}</small>@endif
                            </td>
                            <td class="num"><a href="{{ route('admin.hocphi', ['semester_id'=>$semester->id,'student_id'=>$row->student_id] + request()->only('status','q','page')) }}">{{ $row->pending_amount ? 'Đối soát' : 'Chi tiết' }} →</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="hp-empty">Không có sinh viên phù hợp trong học kỳ này.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($rows->hasPages())
                <div class="hp-pager">@include('portal.pager', ['paginator'=>$rows])</div>
            @endif
        </section>

        <dialog id="hp-rate" aria-labelledby="hp-rate-title">
            <form method="post" action="{{ route('admin.hocphi.rate') }}" class="hp-form">
                @csrf
                <div class="hp-between"><h2 id="hp-rate-title">Đơn giá tín chỉ</h2><button type="button" class="hp-x" aria-label="Đóng" onclick="this.closest('dialog').close()">×</button></div>
                <p>Áp dụng cho các học kỳ cùng năm học. Phiếu đã chốt vẫn giữ mức giá cũ.</p>
                @foreach ($rates as $item)
                    <button class="hp-existing" type="button" onclick="this.form.academic_year.value='{{ $item->academic_year }}';this.form.price_per_credit.value={{ $item->price_per_credit }}">
                        <span>{{ $item->academic_year }}</span><b>{{ Fees::money($item->price_per_credit) }} &nbsp; ↗</b>
                    </button>
                @endforeach
                <label>Năm học<input name="academic_year" value="{{ old('academic_year', $year) }}" required pattern="[0-9]{4}-[0-9]{4}" placeholder="2026-2027"></label>
                <label>Đơn giá mỗi tín chỉ (đồng)<input type="number" inputmode="numeric" name="price_per_credit" value="{{ old('price_per_credit', $rate) }}" required min="1" max="999999999"></label>
                <p>Học lại và học cải thiện áp dụng gấp đôi mức này.</p>
                <button class="primary-button">Lưu đơn giá</button>
            </form>
        </dialog>
    @endif
</div>
@endsection
