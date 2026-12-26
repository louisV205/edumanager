<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCoursesTest extends TestCase
{
    use RefreshDatabase;

    private const API = '/api/admin/mon-hoc';

    public function test_admin_can_list_view_create_update_and_delete_courses(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $this->get('/admin/mon-hoc')->assertOk()->assertSee('Thêm môn học');

        $input = $this->course();
        $id = $this->postJson(self::API, $input)->assertCreated()
            ->assertJsonPath('data.course_code', 'TEST101')->assertJsonPath('data.credits', 1)->json('data.id');
        $url = self::API.'/'.$id;

        $this->getJson(self::API.'?q=test101')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->getJson($url)->assertOk()->assertJsonPath('data.course_type', 'Học phần tự chọn');
        $input = array_replace($input, ['course_name' => 'Tên môn đã sửa', 'credits' => 30, 'status' => 'Ngừng sử dụng']);
        $this->patchJson($url, $input)->assertOk()->assertJsonPath('data.credits', 30);
        $this->assertDatabaseHas('courses', ['id' => $id, 'course_name' => 'Tên môn đã sửa', 'credits' => 30]);
        $this->getJson(self::API.'?status='.rawurlencode('Ngừng sử dụng').'&q=test101')->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.status', 'Ngừng sử dụng');

        $this->deleteJson($url)->assertOk();
        $this->getJson($url)->assertNotFound();
        $this->assertDatabaseMissing('courses', ['id' => $id]);
    }

    public function test_rejects_duplicate_codes_and_invalid_credits_on_create_and_update(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $input = $this->course();
        $id = $this->postJson(self::API, $input)->assertCreated()->json('data.id');
        $url = self::API.'/'.$id;

        $this->postJson(self::API, array_replace($input, ['course_code' => ' Test101 ']))
            ->assertUnprocessable()->assertJsonValidationErrors('course_code');
        $other = Course::whereKeyNot($id)->firstOrFail();
        $this->patchJson($url, array_replace($input, ['course_code' => strtolower($other->course_code)]))
            ->assertUnprocessable()->assertJsonValidationErrors('course_code');

        foreach ([0, 31, 2.5, 'abc'] as $credits) {
            $invalid = array_replace($input, ['course_code' => 'TEST102', 'credits' => $credits]);
            $this->postJson(self::API, $invalid)->assertUnprocessable()->assertJsonValidationErrors('credits');
            $this->patchJson($url, $invalid)->assertUnprocessable()->assertJsonValidationErrors('credits');
        }
        $this->assertDatabaseHas('courses', ['id' => $id, 'course_code' => 'TEST101', 'credits' => 1]);
        $this->assertDatabaseMissing('courses', ['course_code' => 'TEST102']);
    }

    public function test_search_and_status_filter_paginate_without_losing_or_repeating_courses(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        foreach (range(1, 13) as $number) {
            Course::create(['course_code' => 'QAPAGE'.$number,
                'status' => $number <= 11 ? 'Đang sử dụng' : 'Ngừng sử dụng'] + $this->course());
        }
        $query = self::API.'?q=QAPAGE';
        $this->getJson($query)->assertJsonPath('meta.total', 13);
        $query .= '&status='.rawurlencode('Đang sử dụng');
        $first = $this->getJson($query)->assertJsonCount(10, 'data')->assertJsonPath('meta.total', 11);
        $next = $this->getJson($query.'&page=2')->assertJsonCount(1, 'data');
        $this->assertNotContains($next->json('data.0.id'), array_column($first->json('data'), 'id'));
        $this->getJson(self::API.'?q=QAMISSING')->assertJsonCount(0, 'data');
        $this->postJson(self::API, ['course_name' => '  '] + $this->course())->assertJsonValidationErrors('course_name');
    }

    public function test_routes_require_admin_and_deletion_preserves_related_data(): void
    {
        $this->seed();
        $this->getJson(self::API)->assertUnauthorized();
        $this->actingAs(User::where('role', 'sinh_vien')->firstOrFail());
        $this->postJson(self::API, $this->course())->assertForbidden();

        $this->actingAs(User::where('role', 'admin')->firstOrFail());
        $withSection = Course::has('sections')->firstOrFail();
        $section = $withSection->sections()->firstOrFail();
        $this->deleteJson(self::API.'/'.$withSection->id)->assertUnprocessable()->assertJsonValidationErrors('course');
        $this->assertDatabaseHas('course_sections', ['id' => $section->id, 'course_id' => $withSection->id]);

        $main = Course::create($this->course());
        $prerequisite = Course::create(array_replace($this->course(), ['course_code' => 'TEST102']));
        $main->prerequisites()->attach($prerequisite);
        foreach ([$main, $prerequisite] as $course) {
            $this->deleteJson(self::API.'/'.$course->id)->assertUnprocessable()->assertJsonValidationErrors('course');
        }
        $this->assertDatabaseHas('course_prerequisites', [
            'course_id' => $main->id, 'prerequisite_course_id' => $prerequisite->id,
        ]);
    }

    private function course(): array
    {
        return [
            'course_code' => 'TEST101', 'course_name' => 'Môn kiểm thử', 'credits' => 1,
            'course_type' => 'Học phần tự chọn', 'status' => 'Đang sử dụng',
        ];
    }
}
