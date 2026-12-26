<?php

namespace Tests\Feature;

use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Notification;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PDOException;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_student_routes_require_an_active_student_account_with_a_profile(): void
    {
        $url = route('sinhvien.dashboard');
        $this->get($url)->assertRedirect(route('login'));

        foreach (['admin', 'giang_vien'] as $role) {
            $user = User::where('role', $role)->firstOrFail();
            $this->actingAs($user)->get($url)->assertForbidden();
            $this->postJson(route('sinhvien.dangky.store', 999))->assertForbidden();
        }

        $student = $this->student();
        $student->update(['is_active' => false]);
        $this->actingAs($student)->get($url)->assertForbidden();

        $unlinked = User::factory()->create(['username' => 'student-unlinked', 'role' => 'sinh_vien', 'is_active' => true]);
        $this->actingAs($unlinked)->get($url)->assertForbidden();

        $this->actingAs($this->student('22A10002'))->get($url)->assertOk()->assertSee('Lê Minh Tú')
            ->assertDontSee($this->student()->student->fullname)->assertDontSee('Tình trạng học phí');
    }

    public function test_student_contact_boundaries_preserve_the_previous_values_on_error(): void
    {
        $student = $this->student();
        $this->actingAs($student);
        $url = route('sinhvien.hoso.update');
        $contact = ['email' => $student->email, 'phone' => '0901234567', 'address' => str_repeat('Đ', 255)];
        foreach (['123', '090AB12345'] as $phone) {
            $this->post($url, ['phone' => $phone] + $contact)->assertSessionHasErrors('phone');
        }
        $this->post($url, ['address' => str_repeat('Đ', 256)] + $contact)->assertSessionHasErrors('address');
        $this->assertSame($student->address, $student->fresh()->address);
        $this->assertSame($student->phone, $student->fresh()->phone);
        $this->post($url, $contact)->assertSessionHasNoErrors();
        $this->assertSame($contact['address'], $student->fresh()->address);
        $this->post($url, ['address' => ''] + $contact)->assertSessionHasNoErrors();
        $this->assertNull($student->fresh()->address);
    }

    public function test_student_can_update_only_own_contact_fields_with_validation(): void
    {
        $student = $this->student();
        $other = $this->student('22A10002');
        $profile = route('sinhvien.hoso');
        $update = route('sinhvien.hoso.update');

        $this->actingAs($student)->get($profile)->assertOk()->assertSee($student->email)->assertDontSee($other->email);
        $this->from($profile)->post($update, ['email' => $other->email, 'phone' => 'không hợp lệ'])
            ->assertRedirect($profile)->assertSessionHasErrors(['email', 'phone']);

        $this->post($update, [
            'user_id' => $other->id,
            'email' => 'sinhvien@example.com',
            'phone' => '0901100200',
            'address' => 'Hà Nội',
            'fullname' => 'Không đổi',
            'role' => 'admin',
        ])->assertRedirect($profile)->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $student->id, 'email' => 'sinhvien@example.com', 'role' => 'sinh_vien']);
        $this->assertDatabaseHas('users', ['id' => $other->id, 'email' => $other->email]);
        $this->get($profile)->assertOk()->assertSee('0901100200')->assertSee($student->student->fullname)->assertDontSee('Không đổi');
    }

    public function test_failed_profile_save_keeps_the_old_contact_and_shows_an_error(): void
    {
        $student = $this->student();
        $originalEmail = $student->email;
        User::updating(function (User $user) use ($student): void {
            if ($user->is($student)) {
                throw new PDOException('Simulated contact storage failure');
            }
        });

        $this->actingAs($student)->from(route('sinhvien.hoso'))
            ->post(route('sinhvien.hoso.update'), ['email' => 'changed@example.com'])
            ->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame($originalEmail, $student->fresh()->email);
    }

    public function test_only_complete_published_grades_for_the_signed_in_student_are_visible(): void
    {
        $student = $this->student();
        $other = $this->student('22A10002');
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $grade = $student->student->grades()->where('section_id', $section->id)->firstOrFail();
        $grade->update(['attendance_score' => 8.2, 'midterm_score' => 7.4, 'final_exam_score' => 9.6, 'final_score' => 8.8]);
        $url = route('sinhvien.ketqua', ['semester_id' => $section->semester_id]);

        $this->actingAs($student)->get($url)->assertOk()->assertSee('Chưa công bố')->assertDontSee('8,80');
        $section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $this->get($url)->assertOk()->assertSee('8,80');
        $this->actingAs($other)->get($url)->assertOk()->assertDontSee('8,80');

        $grade->update(['final_exam_score' => null]);
        $this->actingAs($student)->get($url)->assertOk()->assertDontSee('8,80');
    }

    public function test_unpublished_courses_are_registered_but_have_no_average_rank_or_debt(): void
    {
        $response = $this->actingAs($this->student())->get(route('sinhvien.ketqua'))->assertOk();
        $this->assertSame([
            'registered' => 11, 'published' => 0, 'passed' => 0, 'debt' => 0,
            'average10' => null, 'average4' => null, 'classification' => null,
        ], $response->viewData('term'));
        $this->assertSame($response->viewData('term'), $response->viewData('cumulative'));
        $response->assertSee('Chưa có điểm công bố')->assertSee('Xếp loại học lực tích lũy')->assertDontSee('Kém');
    }

    public function test_results_weight_published_grades_by_credits_and_ignore_search_and_cancellations(): void
    {
        $user = $this->student();
        $student = $user->student;
        $web = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $english = CourseSection::where('section_code', 'ENG301.03')->firstOrFail();
        $db = CourseSection::where('section_code', 'DBI202.02')->firstOrFail();
        $student->enrollments()->where('section_id', $db->id)->update(['status' => Enrollment::CANCELED]);
        CourseSection::query()->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        foreach ([[$web, 7, 3, 'B'], [$english, 5.5, 2, 'C']] as [$section, $score, $gpa, $letter]) {
            $student->grades()->where('section_id', $section->id)->update([
                'attendance_score' => $score, 'midterm_score' => $score, 'final_exam_score' => $score,
                'final_score' => $score, 'gpa_score' => $gpa, 'letter_grade' => $letter,
            ]);
        }

        $response = $this->actingAs($user)->get(route('sinhvien.ketqua', ['q' => 'WEB302']))->assertOk()
            ->assertDontSee('ENG301.03')
            ->assertSeeTextInOrder([
                'Điểm trung bình học kỳ (hệ 10)', '6,40', 'Điểm trung bình học kỳ (hệ 4)', '2,60',
                'Tín chỉ đã đăng ký trong kỳ', '8', 'Tín chỉ đã công bố điểm', '5',
                'Tổng số tín chỉ đạt trong kỳ', '5', 'Xếp loại học lực học kỳ', 'Khá',
                'Kết quả tích lũy', '6,40', '2,60', 'Tổng số tín chỉ đã đăng ký', '8',
                'Tổng số tín chỉ tích lũy', '5', 'Tổng số tín chỉ nợ', '0', 'Xếp loại học lực tích lũy', 'Khá',
            ]);
        $this->assertSame([
            'registered' => 8, 'published' => 5, 'passed' => 5, 'debt' => 0,
            'average10' => 6.4, 'average4' => 2.6, 'classification' => 'Khá',
        ], $response->viewData('term'));
        $this->assertSame($response->viewData('term'), $response->viewData('cumulative'));
        $this->get(route('sinhvien.dashboard'))->assertOk()->assertSee('2,60')->assertSee('5 / 130 tín chỉ');
    }

    public function test_missing_or_inconsistent_conversion_does_not_distort_published_results(): void
    {
        $user = $this->student();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $grade = $user->student->grades()->where('section_id', $section->id)->firstOrFail();
        $this->actingAs($user);
        $cases = [
            [8.5, 8.5, 4.0, 'A'],
            [8, 8, 3.5, 'B+'],
            [7, 7, 3.0, 'B'],
            [6.5, 6.5, 2.5, 'C+'],
            [5.5, 5.5, 2.0, 'C'],
            [5, 5, 1.5, 'D+'],
            [4, 4, 1.0, 'D'],
            [3.99, 3.99, 0.0, 'F'],
            [5.8, 3, 0.0, 'F'],
        ];
        foreach ($cases as [$total, $exam, $points, $letter]) {
            $grade->update([
                'attendance_score' => $exam === 3 ? 10 : $total,
                'midterm_score' => $exam === 3 ? 10 : $total,
                'final_exam_score' => $exam, 'final_score' => $total,
                'gpa_score' => $exam === 3 ? 4 : null, 'letter_grade' => $exam === 3 ? 'A' : null,
            ]);
            $this->assertSame($letter, $grade->fresh()->letter_grade);
            $view = $this->get(route('sinhvien.ketqua'))->assertOk();
            $this->assertSame($points, $view->viewData('term')['average4']);
            $this->assertSame($points, $view->viewData('cumulative')['average4']);
            $this->assertSame($letter, $view->viewData('grades')->get($section->id)->letter_grade);
        }
    }

    public function test_classification_uses_the_credit_weighted_four_point_average(): void
    {
        $user = $this->student();
        $web = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $english = CourseSection::where('section_code', 'ENG301.03')->firstOrFail();
        $web->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $english->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $this->actingAs($user);
        foreach ([
            [8.5, 4, 'A', 7, 3, 'B', '3,60', 'Xuất sắc'],
            [7, 3, 'B', 8, 3.5, 'B+', '3,20', 'Giỏi'],
            [8, 3.5, 'B+', 6.5, 2.5, 'C+', '3,10', 'Khá'],
            [6.5, 2.5, 'C+', 6.5, 2.5, 'C+', '2,50', 'Khá'],
            [5.5, 2, 'C', 7, 3, 'B', '2,40', 'Trung bình'],
            [5.5, 2, 'C', 5.5, 2, 'C', '2,00', 'Trung bình'],
            [4, 1, 'D', 4, 1, 'D', '1,00', 'Yếu'],
            [4, 1, 'D', 3, 0, 'F', '0,60', 'Kém'],
        ] as [$a, $gpaA, $letterA, $b, $gpaB, $letterB, $average, $rank]) {
            foreach ([[$web, $a, $gpaA, $letterA], [$english, $b, $gpaB, $letterB]] as [$section, $score, $gpa, $letter]) {
                $user->student->grades()->where('section_id', $section->id)->update([
                    'attendance_score' => $score, 'midterm_score' => $score, 'final_exam_score' => $score,
                    'final_score' => $score, 'gpa_score' => $gpa, 'letter_grade' => $letter,
                ]);
            }
            $this->get(route('sinhvien.ketqua'))->assertOk()->assertSeeTextInOrder([
                'Điểm trung bình học kỳ (hệ 4)', $average, 'Xếp loại học lực học kỳ', $rank,
                'Điểm trung bình tích lũy (hệ 4)', $average, 'Xếp loại học lực tích lũy', $rank,
            ]);
        }
    }

    public function test_retakes_clear_debt_without_counting_credits_twice_or_changing_past_terms(): void
    {
        $user = $this->student();
        $student = $user->student;
        $web = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $web->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $student->grades()->where('section_id', $web->id)->update([
            'attendance_score' => 10, 'midterm_score' => 10, 'final_exam_score' => 3,
            'final_score' => 5.8, 'gpa_score' => 0, 'letter_grade' => 'F',
        ]);

        $next = Semester::where('is_active', false)->firstOrFail();
        $retake = $web->replicate();
        if (DB::getDriverName() === 'mysql') {
            $retake->section_type = 'requested';
        }
        $retake->fill(['semester_id' => $next->id, 'section_code' => 'WEB302.03'])->save();
        if (DB::getDriverName() === 'mysql') {
            DB::table('section_sessions')->insert([
                'section_id' => $retake->id, 'session_no' => 1, 'room' => 'A301',
                'updated_by' => User::where('role', 'admin')->firstOrFail()->id,
                'starts_at' => '2027-02-01 08:00:00', 'ends_at' => '2027-02-01 10:00:00',
            ]);
        }
        $student->enrollments()->create(['section_id' => $retake->id, 'status' => Enrollment::REGISTERED]);

        $this->actingAs($user);
        $url = route('sinhvien.ketqua', ['semester_id' => $next->id]);
        $pending = $this->get($url)->assertOk();
        $this->assertSame(3, $pending->viewData('cumulative')['debt']);
        $this->assertNull($pending->viewData('term')['average4']);

        $student->grades()->create([
            'section_id' => $retake->id, 'attendance_score' => 8, 'midterm_score' => 8, 'final_exam_score' => 8,
            'final_score' => 8, 'gpa_score' => 3.5, 'letter_grade' => 'B+',
        ]);
        $past = $this->get(route('sinhvien.ketqua', ['semester_id' => $web->semester_id]))->assertOk();
        $this->assertSame([
            'registered' => 11, 'published' => 3, 'passed' => 0, 'debt' => 3,
            'average10' => 5.8, 'average4' => 0.0, 'classification' => 'Kém',
        ], $past->viewData('cumulative'));

        $current = $this->get($url)->assertOk();
        $this->assertSame([
            'registered' => 14, 'published' => 3, 'passed' => 3, 'debt' => 0,
            'average10' => 8.0, 'average4' => 3.5, 'classification' => 'Giỏi',
        ], $current->viewData('cumulative'));

        $student->grades()->where('section_id', $web->id)->update([
            'attendance_score' => 9, 'midterm_score' => 9, 'final_exam_score' => 9,
            'final_score' => 9, 'gpa_score' => 4, 'letter_grade' => 'A',
        ]);
        $improvement = $this->get($url)->assertOk()->assertSeeTextInOrder([
            'Xếp loại học lực học kỳ', 'Giỏi', 'Xếp loại học lực tích lũy', 'Xuất sắc',
        ]);
        $this->assertSame('Giỏi', $improvement->viewData('term')['classification']);
        $this->assertSame('Xuất sắc', $improvement->viewData('cumulative')['classification']);
        $this->assertSame(3, $improvement->viewData('cumulative')['passed']);
    }

    public function test_same_start_date_semesters_use_id_order_and_exam_failures_zero_gpa(): void
    {
        $user = $this->student();
        $student = $user->student;
        $web = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $firstTerm = Semester::findOrFail($web->semester_id);
        $web->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $student->grades()->where('section_id', $web->id)->update([
            'attendance_score' => 10, 'midterm_score' => 10, 'final_exam_score' => 3,
            'final_score' => 5.8, 'gpa_score' => 2.0, 'letter_grade' => 'C',
        ]);

        $sameDateLater = Semester::create([
            'semester_code' => 'HK-PHU-2026',
            'semester_name' => 'Học kỳ phụ',
            'academic_year' => '2026–2027',
            'start_date' => $firstTerm->start_date->toDateString(),
            'end_date' => $firstTerm->end_date->toDateString(),
            'status' => 'Sắp diễn ra',
            'is_active' => false,
        ]);
        $retake = $web->replicate();
        $retake->fill(['semester_id' => $sameDateLater->id, 'section_code' => 'WEB302.99'])->save();
        $student->enrollments()->create(['section_id' => $retake->id, 'status' => Enrollment::REGISTERED]);
        $student->grades()->create([
            'section_id' => $retake->id, 'attendance_score' => 9, 'midterm_score' => 9, 'final_exam_score' => 9,
            'final_score' => 9, 'gpa_score' => 4, 'letter_grade' => 'A',
        ]);

        $this->actingAs($user);
        $earlierView = $this->get(route('sinhvien.ketqua', ['semester_id' => $firstTerm->id]))->assertOk();
        $this->assertSame([
            'registered' => 11, 'published' => 3, 'passed' => 0, 'debt' => 3,
            'average10' => 5.8, 'average4' => 0.0, 'classification' => 'Kém',
        ], $earlierView->viewData('cumulative'));

        $laterView = $this->get(route('sinhvien.ketqua', ['semester_id' => $sameDateLater->id]))->assertOk();
        $this->assertSame([
            'registered' => 14, 'published' => 3, 'passed' => 3, 'debt' => 0,
            'average10' => 9.0, 'average4' => 4.0, 'classification' => 'Xuất sắc',
        ], $laterView->viewData('cumulative'));
    }

    public function test_student_downloads_only_own_published_grades_and_filtered_weekly_schedule(): void
    {
        $student = $this->student();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->update(['grade_status' => CourseSection::GRADES_PUBLISHED]);
        $section->course->update(['course_name' => '=Tên kiểm thử']);
        $request = ['semester_id' => $section->semester_id, 'export' => 'csv'];
        $url = route('sinhvien.ketqua', $request + ['q' => $section->section_code]);

        $grades = $this->actingAs($student)->get($url)->assertOk()->assertDownload('bang-diem.csv');
        $this->assertStringContainsString($section->section_code, $grades->streamedContent());
        $this->assertStringContainsString("'=Tên kiểm thử", $grades->streamedContent());
        $this->assertStringNotContainsString('DBI202.02', $grades->streamedContent());
        $other = $this->actingAs($this->student('22A10002'))->get($url)->assertOk();
        $this->assertStringNotContainsString($section->section_code, $other->streamedContent());

        $section->update(['grade_status' => 'Đang nhập']);
        $unpublished = $this->actingAs($student)->get($url)->assertOk();
        $this->assertStringNotContainsString($section->section_code, $unpublished->streamedContent());

        $schedule = $this->get(route('sinhvien.thoikhoabieu', $request + [
            'week' => '2026-11-16', 'section_id' => $section->id,
        ]))->assertOk()->assertDownload('thoi-khoa-bieu-2026-11-16.csv');
        $this->assertStringContainsString('WEB302.01', $schedule->streamedContent());
        $this->assertStringContainsString('Phòng A203', $schedule->streamedContent());
        $this->assertStringNotContainsString('DBI202.02', $schedule->streamedContent());
    }

    public function test_dashboard_includes_next_week_classes_and_excludes_classes_after_term_end(): void
    {
        $student = $this->student();
        $this->actingAs($student);
        $this->travelTo(Carbon::parse('2026-11-22 21:00', 'Asia/Ho_Chi_Minh'));
        $this->get(route('sinhvien.dashboard'))->assertOk()
            ->assertViewHas('events', fn ($events) => $events->isNotEmpty()
                && $events->every(fn ($event) => $event['start']->toDateString() >= '2026-11-23'));

        $this->travelTo(Carbon::parse('2027-01-16 00:00', 'Asia/Ho_Chi_Minh'));
        $this->get(route('sinhvien.dashboard'))->assertOk()->assertViewHas('events', fn ($events) => $events->isEmpty());
    }

    public function test_student_inbox_filters_recipients_and_keeps_read_state_after_login(): void
    {
        $student = $this->student();
        $other = $this->student('22A10002');
        $student->update(['password' => Hash::make('student-test-password')]);
        $notice = $student->notifications()->wherePivot('is_read', false)->firstOrFail();
        $notice->update(['published_at' => now()->subMinute()]);
        $future = Notification::findOrFail($notice->id)->replicate()->fill([
            'title' => 'Thông báo chưa đến giờ',
            'published_at' => now()->addDay(),
        ]);
        $future->save();
        $student->notifications()->attach($future);

        $inbox = route('sinhvien.thongbao');
        $read = route('sinhvien.thongbao.read', $notice->id);
        $this->actingAs($other)->get($inbox)->assertOk()->assertDontSee($notice->title);
        $this->get(route('sinhvien.thongbao', ['id' => $notice->id]))->assertNotFound();
        $this->post($read)->assertNotFound();

        $this->actingAs($student)->get($inbox)->assertOk()->assertSee($notice->title)->assertDontSee($future->title);
        $this->post($read)->assertRedirect()->assertSessionHas('success');
        $readAt = $student->notifications()->findOrFail($notice->id)->pivot->read_at;
        $this->assertNotNull($readAt);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->get($inbox)->assertRedirect(route('login'));
        $this->post(route('login.post'), ['login' => $student->username, 'password' => 'student-test-password'])
            ->assertRedirect(route('sinhvien.dashboard'));
        $this->get(route('sinhvien.thongbao', ['tab' => 'read']))->assertOk()->assertSee($notice->title);
        $this->post(route('sinhvien.thongbao.readall'))->assertRedirect()->assertSessionHas('success');
        $this->assertSame($readAt, $student->notifications()->findOrFail($notice->id)->pivot->read_at);
        $this->assertDatabaseHas('notification_recipients', [
            'notification_id' => $future->id,
            'user_id' => $student->id,
            'is_read' => false,
        ]);
    }

    private function student(string $username = '22A10001'): User
    {
        return User::where('username', $username)->firstOrFail();
    }
}
