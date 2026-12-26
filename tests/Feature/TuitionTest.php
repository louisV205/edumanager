<?php

namespace Tests\Feature;

use App\Models\Semester;
use App\Models\User;
use App\Services\HocPhiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PDOException;
use Tests\TestCase;

class TuitionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private int $term;

    private int $sid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->student = User::where('username', '22A10001')->firstOrFail();
        $this->sid = $this->student->student->id;
        $this->term = Semester::where('is_active', true)->firstOrFail()->id;
    }

    private function prepareFees(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('Bảng và view học phí dùng MySQL 8.');
        }
        DB::table('registration_periods')->update(['status' => 'Đã đóng']);
        $this->actingAs($this->admin)->post('/admin/hoc-phi/don-gia', [
            'academic_year' => '2026-2027', 'price_per_credit' => 550000,
        ])->assertSessionHasNoErrors();
    }

    private function preview(): array
    {
        $lines = $this->actingAs($this->admin)->get('/admin/hoc-phi?student_id='.$this->sid)
            ->assertOk()->viewData('lines');

        return ['student_id' => $this->sid, 'semester_id' => $this->term, 'due_date' => now()->addMonth()->toDateString(),
            'discount_amount' => 50000, 'preview' => HocPhiService::preview($lines)];
    }

    private function invoice(): int
    {
        $this->prepareFees();
        $this->post('/admin/hoc-phi/chot', $this->preview())->assertSessionHasNoErrors();

        return DB::table('tuition_invoices')->sole()->id;
    }

    public function test_permissions_and_empty_states(): void
    {
        $this->get('/admin/hoc-phi')->assertRedirect('/login');
        $this->actingAs($this->student)->get('/admin/hoc-phi')->assertForbidden();
        $this->post('/admin/hoc-phi/don-gia')->assertForbidden();
        $this->post('/admin/hoc-phi/chot')->assertForbidden();
        $this->patch('/admin/hoc-phi/giao-dich/1')->assertForbidden();
        $this->get('/sinhvien/hoc-phi')->assertOk()->assertDontSee('Báo đã chuyển khoản');
        $this->actingAs($this->admin)->get('/admin/hoc-phi')->assertOk();
        $this->post('/sinhvien/hoc-phi/1/chuyen-khoan')->assertForbidden();
        $this->actingAs(User::where('role', 'giang_vien')->firstOrFail())->get('/sinhvien/hoc-phi')->assertForbidden();
        $this->get('/admin/hoc-phi')->assertForbidden();
    }

    public function test_estimate_validation_and_freezing_prices_and_enrollments(): void
    {
        $this->prepareFees();
        $this->actingAs($this->student)->get('/sinhvien/hoc-phi')->assertSee('6.050.000 đ')->assertDontSee('Báo đã chuyển khoản');
        $payload = $this->preview();
        $this->post('/admin/hoc-phi/don-gia', ['academic_year' => '2026-2028', 'price_per_credit' => 7])->assertSessionHasErrors('academic_year');
        DB::table('registration_periods')->update(['status' => 'Đang mở', 'end_date' => now()->addMonth()]);
        $this->post('/admin/hoc-phi/chot', $payload)->assertSessionHasErrors('semester_id');
        DB::table('registration_periods')->update(['status' => 'Đã đóng']);
        $this->post('/admin/hoc-phi/chot', ['discount_amount' => 6050001] + $payload)->assertSessionHasErrors('discount_amount');
        $this->post('/admin/hoc-phi/don-gia', ['academic_year' => '2026-2027', 'price_per_credit' => 500000])->assertSessionHasNoErrors();
        $this->post('/admin/hoc-phi/chot', $payload)->assertSessionHasErrors('invoice');
        $this->assertDatabaseCount('tuition_invoices', 0);
        $payload = $this->preview();
        $this->post('/admin/hoc-phi/chot', $payload)->assertSessionHasNoErrors();
        $this->post('/admin/hoc-phi/chot', $payload)->assertSessionHasErrors('invoice');
        $this->post('/admin/hoc-phi/don-gia', ['academic_year' => '2026-2027', 'price_per_credit' => 620000])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('tuition_details', 4);
        $this->actingAs($this->student)->get('/sinhvien/hoc-phi')->assertSee('5.450.000 đ')->assertSee('500.000 đ')->assertDontSee('620.000 đ');
        DB::table('registration_periods')->update(['status' => 'Đang mở', 'start_date' => now()->subDay(), 'end_date' => now()->addMonth()]);
        $this->delete('/sinhvien/dang-ky/'.DB::table('enrollments')->where('student_id', $this->sid)->value('section_id'))
            ->assertSessionHasErrors('hoc_phan');
    }

    public function test_year_price_boundaries_and_invalid_inputs_preserve_the_rate(): void
    {
        $this->prepareFees();
        $url = '/admin/hoc-phi/don-gia';
        $input = ['academic_year' => '2026-2027', 'price_per_credit' => 1];
        foreach (['2026/2027', '2026-2029'] as $year) {
            $this->post($url, ['academic_year' => $year] + $input)->assertSessionHasErrors('academic_year');
        }
        foreach ([0, 1000000000, 1.5] as $price) {
            $this->post($url, ['price_per_credit' => $price] + $input)->assertSessionHasErrors('price_per_credit');
        }
        $this->assertDatabaseHas('tuition_rates', ['price_per_credit' => 550000]);
        foreach ([1, 999999999] as $price) {
            $this->post($url, ['price_per_credit' => $price] + $input)->assertSessionHasNoErrors();
            $this->assertDatabaseHas('tuition_rates', ['price_per_credit' => $price] + $input);
        }
    }

    public function test_invalid_transfer_fields_and_ledger_filters(): void
    {
        $id = $this->invoice();
        $path = "/sinhvien/hoc-phi/{$id}/chuyen-khoan";
        $this->actingAs($this->student);
        foreach (['AB', '-AB', 'A B', str_repeat('A', 101)] as $reference) {
            $this->post($path, ['amount' => 10000, 'bank_reference' => $reference])->assertSessionHasErrors('bank_reference');
        }
        foreach ([0, -1, 1.5, 6000001] as $amount) {
            $this->post($path, ['amount' => $amount, 'bank_reference' => 'QA001'])->assertSessionHasErrors('amount');
        }
        $this->assertDatabaseCount('payments', 0);
        $this->post($path, ['amount' => 1, 'bank_reference' => 'A/1'])->assertSessionHasNoErrors();
        $this->post($path, ['amount' => 200000, 'bank_reference' => 'QA002'])->assertSessionHasErrors('transfer');
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('v_tuition_balances', ['balance' => 6000000]);
        $invoiceCode = DB::table('tuition_invoices')->where('id', $id)->value('invoice_code');
        $this->actingAs($this->admin);
        foreach (['22A10001', $invoiceCode] as $keyword) {
            $this->get('/admin/hoc-phi?status=pending&q='.rawurlencode($keyword))->assertOk()->assertSee('22A10001')->assertDontSee('22A10002');
        }
        $this->get('/admin/hoc-phi?q=QAMISSING')->assertOk()->assertDontSee('22A10001');
        $this->get('/admin/hoc-phi')->assertOk()->assertSee('22A10001');
    }

    public function test_full_amount_and_one_hundred_character_reference_are_accepted(): void
    {
        $id = $this->invoice();
        $data = ['bank_reference' => str_repeat('A', 100), 'amount' => 6000000];
        $this->actingAs($this->student)->post("/sinhvien/hoc-phi/{$id}/chuyen-khoan", $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', $data + ['status' => 'pending']);
        $this->assertDatabaseHas('v_tuition_balances', ['balance' => 6000000]);
    }

    public function test_ownership_amount_and_duplicate_submission(): void
    {
        $id = $this->invoice();
        $path = "/sinhvien/hoc-phi/{$id}/chuyen-khoan";
        $data = ['amount' => 1000000, 'bank_reference' => 'abc-123', 'status' => 'success', 'student_id' => $this->sid];
        $other = User::where('username', '22A10002')->firstOrFail();
        $this->actingAs($other)->post($path, $data)->assertNotFound();
        $this->actingAs($this->student)->post($path, ['amount' => 6000001] + $data)->assertSessionHasErrors('amount');
        $this->post($path, ['amount' => 0] + $data)->assertSessionHasErrors('amount');
        $this->post($path, $data)->assertSessionHasNoErrors();
        $this->post($path, $data)->assertSessionHasErrors('transfer');
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('payments', ['status' => 'pending', 'paid_at' => null, 'bank_reference' => 'ABC-123']);
        $this->actingAs($other)->get('/sinhvien/hoc-phi?student_id='.$this->sid)->assertDontSee('ABC-123');
        $this->actingAs($this->admin)->get('/admin/hoc-phi?status=pending&q=22A10001')
            ->assertOk()->assertSee('Đối soát')->assertSee('6.000.000 đ');
    }

    public function test_reject_resubmit_partial_then_full_payment_and_replay_protection(): void
    {
        $id = $this->invoice();
        $path = "/sinhvien/hoc-phi/{$id}/chuyen-khoan";
        $data = ['amount' => 1000000, 'bank_reference' => 'abc-123'];
        $accept = ['decision' => 'accept', 'verified' => '1', 'invoice_id' => $id];
        $reject = ['decision' => 'reject', 'invoice_id' => $id];
        $review = fn () => '/admin/hoc-phi/giao-dich/'.DB::table('payments')->max('id');
        $this->actingAs($this->student)->post($path, $data)->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->patch($review(), $reject)->assertSessionHasErrors('review_note');
        $this->patch($review(), ['verified' => 0] + $accept)->assertSessionHasErrors('verified');
        $this->patch($review(), $reject + ['review_note' => 'Sai số tiền'])->assertSessionHasNoErrors();
        $this->patch($review(), $accept)->assertSessionHasErrors('review');
        $this->actingAs($this->student)->get('/sinhvien/hoc-phi')->assertSee('Sai số tiền')->assertSee('6.000.000 đ');
        $this->post($path, $data)->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->patch($review(), $accept)->assertSessionHasNoErrors();
        $this->patch($review(), $accept)->assertSessionHasErrors('review');
        $this->assertDatabaseHas('payments', ['status' => 'success', 'gateway_transaction_id' => 'ABC-123', 'reviewed_by' => $this->admin->id]);
        $this->actingAs($this->student)->get('/sinhvien/dashboard')->assertSee('5.000.000 đ')->assertSee('Đóng một phần');
        $this->post($path, $data)->assertSessionHasErrors('bank_reference');
        $this->post($path, ['amount' => 5000000, 'bank_reference' => 'BANK-987'])->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->patch($review(), $accept)->assertSessionHasNoErrors();
        $this->actingAs($this->student)->get('/sinhvien/hoc-phi')->assertSee('Đã hoàn tất')->assertDontSee('Báo đã chuyển khoản');
        $this->post($path, ['bank_reference' => 'BANK-321'] + $data)->assertSessionHasErrors('amount');
        $this->assertDatabaseHas('v_tuition_balances', ['balance' => 0, 'paid_amount' => 6000000, 'payment_status' => 'paid']);
    }

    public function test_failed_payment_review_preserves_balance_and_can_be_retried_once(): void
    {
        $id = $this->invoice();
        app(HocPhiService::class)->reportTransfer($id, $this->sid, 1000000, 'QA-123');
        $url = '/admin/hoc-phi/giao-dich/'.DB::table('payments')->sole()->id;
        $input = ['decision' => 'accept', 'verified' => '1', 'invoice_id' => $id];
        $fail = true;
        DB::connection()->beforeExecuting(static function (string $sql) use (&$fail): void {
            if ($fail && str_starts_with($sql, 'update') && str_contains($sql, 'payments')) {
                $fail = false;
                throw new PDOException('Simulated payment failure');
            }
        });
        $this->actingAs($this->admin)->patch($url, $input)->assertSessionHasErrors('review')->assertSessionMissing('success');
        $this->assertDatabaseHas('payments', ['status' => 'pending', 'reviewed_by' => null]);
        $this->assertDatabaseHas('v_tuition_balances', ['balance' => 6000000]);
        $this->patch($url, $input)->assertSessionHasNoErrors();
        $this->patch($url, $input)->assertSessionHasErrors('review');
        $this->assertDatabaseHas('v_tuition_balances', ['balance' => 5000000]);
    }
}
