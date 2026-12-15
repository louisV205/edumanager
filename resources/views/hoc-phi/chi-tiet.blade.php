@use('App\Services\HocPhiService', 'Fees')
@php
    $final = (bool) $bill->invoice_id;
    $types = ['regular'=>'Học thường', 'retake'=>'Học lại', 'improvement'=>'Cải thiện'];
    $states = ['pending'=>'Chờ xác nhận','success'=>'Thành công','failed'=>'Từ chối','expired'=>'Hết hạn','refunded'=>'Đã hoàn tiền'];
    $bank = config('services.tuition');
    $today = now('Asia/Ho_Chi_Minh');
@endphp
<section class="hp-summary">
    <div>
        <div class="hp-cap">{{ $final ? 'Còn phải đóng' : 'Học phí dự kiến' }} <span class="hp-tag {{ $bill->state }}">{{ Fees::STATES[$bill->state] }}</span></div>
        <strong class="hp-figure">{{ Fees::money($final ? $bill->balance : $bill->total_amount) }}</strong>
        @if ($final)
            <div>{{ $bill->invoice_code }} · Hạn nộp {{ \Carbon\Carbon::parse($bill->due_date)->format('d/m/Y') }}</div>
        @else
            <div>{{ $lines->count() }} học phần · {{ $lines->sum('credits') }} tín chỉ</div>
        @endif
    </div>
    <dl>
        <div><dt>Học phí gốc</dt><dd>{{ Fees::money($bill->state === 'unpriced' ? null : $lines->sum('amount')) }}</dd></div>
        <div><dt>Miễn giảm</dt><dd>{{ Fees::money($bill->discount_amount) }}</dd></div>
        <div><dt>Đã thanh toán</dt><dd>{{ Fees::money($bill->paid_amount) }}</dd></div>
    </dl>
</section>
@if (!$final)
    @if ($bill->state === 'unpriced')
        <p class="hp-note">Chưa có đơn giá tín chỉ cho năm học này. {{ $admin ? 'Hãy đặt đơn giá trong danh sách học phí.' : 'Bạn chưa cần thanh toán.' }}</p>
    @elseif (!$admin)
        <p class="hp-note">Học phí đang tạm tính theo các môn đã đăng ký. Bạn chỉ cần thanh toán khi nhà trường chốt phiếu.</p>
    @elseif ($deadline)
        <p class="hp-note">Đợt đăng ký cuối kết thúc lúc {{ $deadline->format('H:i d/m/Y') }}. Bạn có thể chốt học phí khi các đợt đã đóng.</p>
    @endif
@elseif ($bill->pending_amount)
    <p class="hp-note">Đang chờ xác nhận <b>{{ Fees::money($bill->pending_amount) }}</b>. {{ $admin ? 'Kiểm tra giao dịch bên dưới với sao kê của trường.' : 'Vui lòng chờ kết quả trước khi gửi giao dịch tiếp theo.' }}</p>
@elseif (!$admin && $bill->balance > 0)
    <section class="panel hp-transfer">
        <div>
            <h2>Chuyển khoản ngân hàng</h2>
            <details style="margin:12px 0">
                <summary style="cursor:pointer;color:#245b8f">Xem hướng dẫn thanh toán</summary>
                <p>Kiểm tra mã phiếu và số tiền còn thiếu. Chuyển đến tài khoản trường đã xác nhận, ghi đúng nội dung bên dưới rồi nhập mã giao dịch trên biên lai. Công nợ sẽ giảm sau khi Phòng Tài chính đối soát.</p>
            </details>
            @if ($bank['bank'] && $bank['account'] && $bank['beneficiary'])
                <dl>
                    <div><dt>Ngân hàng</dt><dd>{{ $bank['bank'] }}</dd></div>
                    <div><dt>Số tài khoản</dt><dd>{{ $bank['account'] }}</dd></div>
                    <div><dt>Người nhận</dt><dd>{{ $bank['beneficiary'] }}</dd></div>
                </dl>
            @else
                <p>Trường chưa công bố tài khoản thu trên hệ thống. Vui lòng liên hệ Phòng Tài chính để lấy thông tin chính thức trước khi chuyển tiền.</p>
            @endif
            <p>Nội dung chuyển khoản<br><b>{{ $bill->invoice_code }} {{ $bill->student_code }}</b></p>
        </div>
        <form method="post" action="{{ route('sinhvien.hocphi.transfer', $bill->invoice_id) }}" class="hp-form">
            @csrf
            <h2>Báo đã chuyển khoản</h2>
            <p>Chỉ gửi sau khi đã chuyển tiền tại ngân hàng. Có thể đóng từng phần.</p>
            <label>Số tiền đã chuyển (đồng)<input type="number" name="amount" inputmode="numeric" min="1" max="{{ $bill->balance }}" value="{{ old('amount', $bill->balance) }}" required></label>
            <label>Mã giao dịch trên biên lai ngân hàng<input name="bank_reference" autocomplete="off" minlength="3" maxlength="100" placeholder="Nhập mã giao dịch" value="{{ old('bank_reference') }}" required></label>
            <button class="primary-button">Gửi thông tin chuyển khoản</button>
        </form>
    </section>
@endif
@if ($admin)
    @foreach ($payments as $transfer)
        @if ($transfer->status === 'pending' && $transfer->payment_method === 'bank_transfer' && $transfer->bank_reference)
            <form method="post" action="{{ route('admin.hocphi.review', $transfer->id) }}" class="panel hp-form hp-review">
                @csrf @method('PATCH')
                <input type="hidden" name="invoice_id" value="{{ $bill->invoice_id }}">
                <h2>Đối soát chuyển khoản</h2>
                <p>Mã ngân hàng <b>{{ $transfer->bank_reference }}</b> · Số tiền <b>{{ Fees::money($transfer->amount) }}</b> · Nội dung dự kiến <b>{{ $bill->invoice_code }} {{ $bill->student_code }}</b></p>
                <label>Ghi chú cho sinh viên (bắt buộc nếu từ chối)<input name="review_note" value="{{ old('review_note') }}" maxlength="255"></label>
                <label class="hp-check"><input type="checkbox" name="verified" value="1"> Tôi đã đối chiếu mã, nội dung và số tiền thực nhận trên sao kê.</label>
                <div class="hp-actions">
                    <button class="primary-button" name="decision" value="accept" data-heading="Xác nhận khoản thu?" data-confirm="Ghi nhận {{ Fees::money($transfer->amount) }} và trừ vào công nợ của {{ $bill->student_code }}?">Xác nhận đã nhận tiền</button>
                    <button class="secondary-button" name="decision" value="reject">Từ chối</button>
                </div>
            </form>
        @endif
    @endforeach
@endif
<section class="panel hp-items">
    <div class="hp-toolbar"><h2>Chi tiết học phí</h2><span>{{ $lines->count() }} học phần · {{ $lines->sum('credits') }} tín chỉ</span></div>
    <div class="table-wrap">
        <table class="hp-table">
            <thead><tr><th>Học phần</th><th>Hình thức</th><th class="num">Tín chỉ</th><th class="num">Đơn giá gốc</th><th class="num">Thành tiền</th></tr></thead>
            <tbody>
            @foreach ($lines as $line)
                <tr>
                    <td><strong>{{ $line->course_name }}</strong><small>{{ $line->section_code }}</small></td>
                    <td>{{ $types[$line->study_type] }} @if($line->multiplier == 2)<span class="hp-tag partial">×2</span>@endif</td>
                    <td class="num">{{ $line->credits }}</td><td class="num">{{ Fees::money($line->price_per_credit) }}</td>
                    <td class="num">{{ Fees::money($line->amount) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr><th colspan="4">{{ $final ? 'Tổng sau miễn giảm' : 'Tổng tạm tính' }}</th><th class="num">{{ Fees::money($bill->total_amount) }}</th></tr></tfoot>
        </table>
    </div>
</section>
@if ($admin && !$final && !$deadline && $bill->state === 'estimate')
    <form method="post" class="panel hp-form hp-review" action="{{ route('admin.hocphi.finalize') }}" data-heading="Chốt phiếu học phí?" data-confirm="Sau khi chốt, đơn giá và các học phần của {{ $bill->student_code }} sẽ được giữ cố định." data-submit="Chốt phiếu">
        @csrf
        <input type="hidden" name="student_id" value="{{ $bill->student_id }}">
        <input type="hidden" name="semester_id" value="{{ $semester->id }}">
        <input type="hidden" name="preview" value="{{ Fees::preview($lines) }}">
        <h2>Chốt học phí</h2>
        <p>Chốt phiếu sẽ khóa việc đăng ký và hủy học phần của sinh viên trong học kỳ này.</p>
        <div class="hp-actions">
            <label>Hạn nộp<input type="date" required name="due_date" min="{{ $today->toDateString() }}" value="{{ old('due_date') }}"></label>
            <label>Miễn giảm (đồng)<input name="discount_amount" type="number" min="0" max="{{ $bill->total_amount }}" value="{{ old('discount_amount', 0) }}" required oninput="this.form.net.value = (this.max - this.value).toLocaleString('vi-VN') + ' đ'"></label>
            <label>Phải thu<output name="net">{{ Fees::money($bill->total_amount - (int) old('discount_amount', 0)) }}</output></label>
            <button class="primary-button">Chốt phiếu học phí</button>
        </div>
    </form>
@endif
@if ($final)
    <section class="panel">
        <div class="hp-toolbar"><h2>Lịch sử thanh toán</h2><span>{{ $payments->count() }} giao dịch</span></div>
        @forelse ($payments as $payment)
            <div class="hp-record">
                <div>
                    <strong>{{ $payment->bank_reference ?? $payment->gateway_transaction_id ?? $payment->transaction_code }}</strong>
                    <small>{{ \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y H:i') }} · {{ $payment->transaction_code }}</small>
                    @if($payment->reviewed_at)<small>Xử lý {{ \Carbon\Carbon::parse($payment->reviewed_at)->format('d/m/Y H:i') }} @if($admin) · {{ $payment->reviewer }} @endif</small>@endif
                    @if($payment->review_note)<p>{{ $payment->review_note }}</p>@endif
                </div>
                <strong>{{ Fees::money($payment->amount) }}</strong>
                <span class="hp-tag {{ $payment->status }}">{{ $states[$payment->status] }}</span>
            </div>
        @empty
            <div class="hp-empty">Chưa có giao dịch cho phiếu này.</div>
        @endforelse
    </section>
@endif
