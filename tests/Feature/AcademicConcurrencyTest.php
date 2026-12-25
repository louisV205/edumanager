<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\LopHocPhanController;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\User;
use App\Services\DangKyHocPhanService;
use App\Services\GradebookService;
use App\Services\HocPhiService;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Concurrency;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AcademicConcurrencyTest extends TestCase
{
    use DatabaseTruncation;

    protected function beforeTruncatingDatabase(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('Cần hai kết nối MySQL độc lập.');
        }
        // Keep migration defaults and committed fixtures isolated from RefreshDatabase tests.
        RefreshDatabaseState::$migrated = false;
        $this->beforeApplicationDestroyed(static function (): void {
            RefreshDatabaseState::$migrated = false;
        });
    }

    public function test_only_one_student_gets_the_last_seat(): void
    {
        $this->seed();
        DB::table('registration_gate')->update(['is_open' => true]);
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->enrollments()->delete();
        $section->grades()->delete();
        $section->update(['capacity' => 1, 'current_enrollment' => 0]);
        $students = Student::orderBy('id')->pluck('id');
        $results = $this->race('course_sections', $section->id, $students[0], $students[1]);
        $this->assertEqualsCanonicalizing(['ok', 'Lớp học phần đã đủ sĩ số.'], $results);
        $this->assertSame(1, $section->enrollments()->registered()->count());
        $this->assertSame(1, $section->fresh()->current_enrollment);
    }

    public function test_simultaneous_requests_from_one_student_use_one_seat(): void
    {
        $this->seed();
        DB::table('registration_gate')->update(['is_open' => true]);
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->enrollments()->delete();
        $section->grades()->delete();
        $section->update(['capacity' => 10, 'current_enrollment' => 0]);
        $student = Student::firstOrFail();
        $results = $this->race('students', $section->id, $student->id, $student->id);
        $this->assertEqualsCanonicalizing(['ok', 'Bạn đã đăng ký lớp học phần này.'], $results);
        $this->assertSame(1, $section->enrollments()->registered()->count());
        $this->assertSame(1, $section->fresh()->current_enrollment);
    }

    public function test_capacity_reduction_and_registration_cannot_both_take_the_last_seat(): void
    {
        $this->seed();
        DB::table('registration_gate')->update(['is_open' => true]);
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $section->grades()->delete();
        $section->enrollments()->delete();
        $section->update(['capacity' => 11, 'current_enrollment' => 10]);
        $student = Student::firstOrFail();
        foreach (range(1, 10) as $number) {
            $user = User::factory()->create(['role' => 'sinh_vien', 'username' => 'qa'.$number]);
            $other = Student::create(['user_id' => $user->id, 'student_code' => 'QA'.$number, 'fullname' => 'QA '.$number]);
            $section->enrollments()->create(['student_id' => $other->id, 'status' => Enrollment::REGISTERED]);
        }
        $admin = User::where('role', 'admin')->firstOrFail();
        $results = $this->race('semesters', $section->id, $student->id, $admin->id);
        $section->refresh();
        $this->assertContains($results, [
            ['ok', 'Sĩ số tối đa thấp hơn số sinh viên đang học.'],
            ['Lớp học phần đã đủ sĩ số.', 'ok'],
        ]);
        $this->assertSame($section->capacity, $section->enrollments()->registered()->count());
        $this->assertSame($section->capacity, $section->current_enrollment);
    }

    public function test_two_admins_can_only_approve_the_same_version_once(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $other = User::factory()->create(['username' => 'second_admin', 'role' => 'admin', 'is_active' => true]);
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $studentId = $section->enrollments()->registered()->sole()->student_id;
        $book = app(GradebookService::class);
        $book->save($section->lecturer, $section->section_code, [$studentId => ['attendance' => 8, 'midterm' => 8, 'final_exam' => 8]], 'finish');
        $book->save($section->lecturer, $section->section_code, [], 'submit');
        $version = DB::table('grade_versions')->where('section_id', $section->id)->max('id');
        $results = $this->race('course_sections', $section->id, $admin->id, $other->id, $version);
        $this->assertEqualsCanonicalizing(['ok', 'Bảng điểm đã thay đổi. Vui lòng tải lại.'], $results);
        $this->assertSame(CourseSection::APPROVED, $section->fresh()->grade_status);
        $this->assertSame(1, DB::table('admin_activities')->where('event', 'admin.grades.approve')->count());
    }

    public function test_simultaneous_reviews_credit_the_payment_once(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $other = $admin->replicate();
        $other->forceFill(['username' => 'qa_admin', 'email' => 'qa_admin@example.test', 'phone' => null])->save();
        $section = CourseSection::where('section_code', 'WEB302.01')->firstOrFail();
        $row = $section->enrollments()->firstOrFail();
        $invoice = DB::table('tuition_invoices')->insertGetId(['student_id' => $row->student_id, 'semester_id' => $section->semester_id, 'invoice_code' => 'QA', 'due_date' => '2027-01-01', 'finalized_by' => $admin->id]);
        DB::table('tuition_details')->insert(['invoice_id' => $invoice, 'enrollment_id' => $row->id, 'course_name' => 'Web', 'section_code' => $section->section_code, 'credits' => 3, 'study_type' => 'regular', 'price_per_credit' => 2000000]);
        app(HocPhiService::class)->reportTransfer($invoice, $row->student_id, 1000000, 'QA-001');
        $results = $this->race('tuition_invoices', $invoice, $admin->id, $other->id);
        $this->assertEqualsCanonicalizing(['ok', 'Giao dịch đã được xử lý.'], $results);
        $this->assertSame(5000000, (int) DB::table('v_tuition_balances')->where('invoice_id', $invoice)->value('balance'));
    }

    /** @return array<int,string> */
    private function race(string $table, int $id, int $first, int $second, ?int $version = null): array
    {
        $database = DB::connection()->getDatabaseName();
        $barrier = sys_get_temp_dir().'/edu-'.bin2hex(random_bytes(12));
        $tasks = [];
        foreach ([$first, $second] as $index => $actor) {
            $tasks[] = static function () use ($database, $table, $id, $index, $actor, $barrier, $version): string {
                if (! app()->environment('testing') || DB::connection()->getDatabaseName() !== $database) {
                    throw new \RuntimeException('Unexpected worker database');
                }
                Carbon::setTestNow('2026-11-20 10:00:00');
                // Both transactions must reach the competing lock before either proceeds.
                DB::connection()->beforeExecuting(static function (string $sql) use ($table, $index, $barrier): void {
                    if (! str_contains($sql, "from `{$table}`") || (! str_contains($sql, 'for update') && ! str_contains($sql, 'lock in share mode'))) {
                        return;
                    }
                    touch($barrier.$index);
                    $deadline = microtime(true) + 5;
                    while (! file_exists($barrier.(1 - $index))) {
                        if (microtime(true) > $deadline) {
                            throw new \RuntimeException('Concurrency barrier timed out');
                        }
                        usleep(500);
                    }
                });
                try {
                    if ($version !== null) {
                        app(GradebookService::class)->review(User::findOrFail($actor), $id, $version, 'approve', null);
                    } elseif ($table === 'semesters' && $index === 1) {
                        $request = Request::create('/admin/lop-hoc-phan/'.$id, 'PUT', [
                            'capacity' => 10, 'status' => 'Đang mở', 'room' => 'QA',
                            'schedule_text' => 'Thứ Hai · Tiết 1–3', 'lecturer_id' => CourseSection::findOrFail($id)->lecturer_id,
                        ]);
                        $request->setUserResolver(fn (): User => User::findOrFail($actor));
                        $request->setRouteResolver(fn (): Route => app('router')->getRoutes()->match($request));
                        app(LopHocPhanController::class)->update($request, $id);
                    } elseif ($table !== 'tuition_invoices') {
                        app(DangKyHocPhanService::class)->dangKy(Student::findOrFail($actor), $id);
                    } else {
                        $payment = DB::table('payments')->where('invoice_id', $id)->sole();
                        app(HocPhiService::class)->review($payment->id, $id, $actor, true, null);
                    }

                    return 'ok';
                } catch (ValidationException $e) {
                    return $e->getMessage();
                }
            };
        }
        try {
            $results = Concurrency::driver('process')->run($tasks, 20);
            $this->assertFileExists($barrier.'0');
            $this->assertFileExists($barrier.'1');

            return $results;
        } finally {
            foreach ([0, 1] as $index) {
                if (is_file($barrier.$index)) {
                    unlink($barrier.$index);
                }
            }
        }
    }
}
