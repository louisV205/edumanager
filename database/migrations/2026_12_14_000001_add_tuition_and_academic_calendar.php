<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lịch theo ngày, kiểm tra trùng ca và chốt học phí dùng MySQL 8.
     * Chỉ chạy phần DDL giữa hai dòng DELIMITER, không chạy phần tạo CSDL mới.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // migrate:fresh xóa bảng nhưng MySQL vẫn giữ thủ tục và có thể giữ view.
        if (! Schema::hasTable('section_sessions') && DB::table('information_schema.routines')
            ->whereRaw('routine_schema = DATABASE()')->where('routine_name', 'edu_build_calendar')->exists()) {
            $this->dropViewsAndProcedures();
        }

        $sql = file_get_contents(database_path('EduManager.sql'));
        if (! preg_match('/^DELIMITER \$\$\r?\n(.*?)^DELIMITER ;\r?$/ms', $sql, $block)) {
            throw new RuntimeException('Không tìm thấy khối DDL học phí và lịch học trong EduManager.sql.');
        }
        $ddl = $block[1];
        foreach (explode('$$', $ddl) as $statement) {
            if (trim($statement) !== '') {
                DB::unprepared($statement);
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (['calendar_section_update', 'study_enrollment_update', 'study_enrollment_insert'] as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger}");
        }
        $this->dropViewsAndProcedures();
        foreach (['session_changes', 'section_sessions', 'schedule_change_requests', 'campus_holidays',
            'study_requests', 'payments', 'tuition_details', 'tuition_invoices', 'tuition_rates'] as $table) {
            Schema::dropIfExists($table);
        }
        // InnoDB có thể đã bỏ chỉ mục đơn khi thêm chỉ mục ghép cùng cột đầu.
        if (! Schema::hasIndex('enrollments', ['section_id'])) {
            DB::unprepared('CREATE INDEX enrollments_section_id_foreign ON enrollments(section_id)');
        }
        if (! Schema::hasIndex('course_sections', ['semester_id'])) {
            DB::unprepared('CREATE INDEX course_sections_semester_id_foreign ON course_sections(semester_id)');
        }
        DB::unprepared('ALTER TABLE enrollments DROP FOREIGN KEY fk_enrollment_prior_grade,
            DROP INDEX idx_enrollment_section_status, DROP COLUMN previous_grade_id, DROP COLUMN study_type');
        DB::unprepared('ALTER TABLE course_sections DROP CHECK chk_session_count, DROP INDEX idx_section_term_course,
            DROP COLUMN section_type, DROP COLUMN session_count');
    }

    private function dropViewsAndProcedures(): void
    {
        foreach (['calendar', 'set_rate', 'finalize_tuition', 'check_wish', 'check_enrollment',
            'validate_session', 'build_calendar', 'close_day', 'review_schedule', 'require_admin'] as $procedure) {
            DB::unprepared("DROP PROCEDURE IF EXISTS edu_{$procedure}");
        }
        foreach (['student_calendar', 'lecturer_calendar', 'section_calendar', 'tuition_estimates',
            'tuition_balances', 'study_options'] as $view) {
            DB::unprepared("DROP VIEW IF EXISTS v_{$view}");
        }
    }
};
