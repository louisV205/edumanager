<?php

namespace Tests\Feature;

use App\Models\RegistrationPeriod;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminRegistrationPeriodsTest extends TestCase
{
    use RefreshDatabase;

    private const API = '/api/admin/dot-dang-ky';

    public function test_admin_can_create_find_update_and_delete_a_period(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $this->get('/admin/dot-dang-ky')->assertOk()->assertSee('Tạo đợt mới');

        $input = $this->period();
        $result = $this->postJson(self::API, $input)->assertCreated()->assertJsonPath('data.start_date', $input['start_date']);
        $id = $result->json('data.id');
        $code = $result->json('data.code');
        $url = self::API.'/'.$id;
        $this->getJson(self::API.'?q='.$code.'&semester_id='.$input['semester_id'])->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);

        $this->patchJson($url, array_replace($input, ['period_name' => 'Đợt đã sửa', 'end_date' => '2027-02-20T16:00']))
            ->assertOk()->assertJsonPath('data.period_name', 'Đợt đã sửa');
        $this->getJson($url)->assertOk()->assertJsonPath('data.end_date', '2027-02-20T16:00');
        $this->deleteJson($url)->assertOk();
        $this->getJson($url)->assertNotFound();
        $this->assertDatabaseMissing('registration_periods', ['id' => $id]);
    }

    public function test_filter_combines_both_open_labels_and_excludes_closed_periods(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        foreach (['ĐANG MỞ', 'Đang mở', 'Đã đóng'] as $index => $status) {
            RegistrationPeriod::create(['status' => $status, 'period_name' => 'QAOPEN'.$index] + $this->period());
        }
        $url = self::API.'?q=QAOPEN&status='.rawurlencode('Đang mở');
        $this->getJson($url)->assertOk()->assertJsonPath('meta.total', 2);
        $period = RegistrationPeriod::where('period_name', 'QAOPEN1')->firstOrFail();
        $this->patchJson(self::API.'/'.$period->id, ['period_name' => 'QAOPEN1', 'status' => 'Đã đóng'] + $this->period())->assertOk();
        $this->getJson($url)->assertJsonPath('meta.total', 1);
    }

    public function test_rejects_invalid_dates_and_keeps_an_existing_period_unchanged(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $input = $this->period();
        $id = $this->postJson(self::API, $input)->assertCreated()->json('data.id');
        foreach (['2027-02-19T08:00', '2027-02-20T08:00', '2027-02-30T09:00'] as $invalidEnd) {
            $invalid = array_replace($input, ['end_date' => $invalidEnd]);
            $this->postJson(self::API, $invalid)->assertUnprocessable()->assertJsonValidationErrors('end_date');
            $this->patchJson(self::API.'/'.$id, $invalid)->assertUnprocessable()->assertJsonValidationErrors('end_date');
        }
        $this->postJson(self::API, array_replace($input, ['semester_id' => 99999]))
            ->assertUnprocessable()->assertJsonValidationErrors('semester_id');

        $this->assertSame($input['end_date'], RegistrationPeriod::findOrFail($id)->end_date->format('Y-m-d\TH:i'));
        $this->assertDatabaseCount('registration_periods', 2);
    }

    public function test_gate_is_persisted_and_open_periods_still_respect_the_vietnam_time_window(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $input = array_replace($this->period(), ['status' => 'Đang mở']);
        $this->travelTo(Carbon::parse('2027-02-20 07:59:59', 'Asia/Ho_Chi_Minh'));
        $id = $this->postJson(self::API, $input)->assertCreated()->assertJsonPath('data.accepting_registrations', false)->json('data.id');
        $url = self::API.'/'.$id;
        $this->getJson(self::API)->assertOk()->assertJsonPath('meta.gate_open', false);
        $this->patchJson(self::API.'/cong', ['is_open' => true])->assertOk()->assertJsonPath('data.is_open', true);
        $this->getJson($url)->assertOk()->assertJsonPath('data.accepting_registrations', false);
        $this->travelTo(Carbon::parse('2027-02-20 08:00:00', 'Asia/Ho_Chi_Minh'));
        $this->getJson($url)->assertOk()->assertJsonPath('data.accepting_registrations', true);
        $this->assertTrue(RegistrationPeriod::findOrFail($id)->isOpen());

        $this->patchJson(self::API.'/cong', ['is_open' => false])->assertOk();
        $this->assertDatabaseHas('registration_gate', ['id' => 1, 'is_open' => false]);
        $this->getJson($url)->assertOk()->assertJsonPath('data.accepting_registrations', false);
        $this->patchJson(self::API.'/cong', ['is_open' => true])->assertOk();
        $this->patchJson($url, array_replace($input, ['status' => 'Đã đóng']))->assertOk()
            ->assertJsonPath('data.accepting_registrations', false);
        $this->patchJson($url, $input)->assertOk()->assertJsonPath('data.accepting_registrations', true);
        $this->travelTo(Carbon::parse('2027-02-20 18:00:00', 'Asia/Ho_Chi_Minh'));
        $this->getJson($url)->assertOk()->assertJsonPath('data.accepting_registrations', false);
    }

    public function test_admin_validates_and_preserves_period_credit_limits(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $input = $this->period();
        $this->postJson(self::API, $input + ['min_credits' => 9, 'max_credits' => 8])
            ->assertUnprocessable()->assertJsonValidationErrors('max_credits');
        $this->postJson(self::API, $input + ['min_credits' => -1])
            ->assertUnprocessable()->assertJsonValidationErrors('min_credits');
        $this->postJson(self::API, $input + ['max_credits' => 2.5])
            ->assertUnprocessable()->assertJsonValidationErrors('max_credits');

        $id = $this->postJson(self::API, $input + ['min_credits' => 9, 'max_credits' => 18])
            ->assertCreated()->assertJsonPath('data.min_credits', 9)->assertJsonPath('data.max_credits', 18)->json('data.id');
        $url = self::API.'/'.$id;
        $this->patchJson($url, $input)->assertOk()->assertJsonPath('data.min_credits', 9)->assertJsonPath('data.max_credits', 18);
        $this->patchJson($url, $input + ['max_credits' => 0])->assertOk()
            ->assertJsonPath('data.min_credits', 9)->assertJsonPath('data.max_credits', 0);
    }

    public function test_admin_is_required_and_existing_enrollments_are_preserved(): void
    {
        $this->seed();
        $this->getJson(self::API)->assertUnauthorized();
        $this->actingAs(User::where('role', 'sinh_vien')->firstOrFail());
        $this->patchJson(self::API.'/cong', ['is_open' => true])->assertForbidden();

        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $period = RegistrationPeriod::has('enrollments')->firstOrFail();
        $enrollment = $period->enrollments()->firstOrFail();
        $this->deleteJson(self::API.'/'.$period->id)->assertUnprocessable()->assertJsonValidationErrors('period');
        $anotherSemester = Semester::whereKeyNot($period->semester_id)->firstOrFail();
        $this->patchJson(self::API.'/'.$period->id, array_replace($this->period(), ['semester_id' => $anotherSemester->id]))
            ->assertUnprocessable()->assertJsonValidationErrors('semester_id');
        $this->assertDatabaseHas('enrollments', ['id' => $enrollment->id, 'registration_period_id' => $period->id]);
    }

    private function period(): array
    {
        return [
            'period_name' => 'Đợt kiểm thử', 'semester_id' => Semester::firstOrFail()->id,
            'start_date' => '2027-02-20T08:00', 'end_date' => '2027-02-20T18:00', 'status' => 'Chưa mở',
        ];
    }
}
