<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceStudyOptions(true);
        DB::statement("UPDATE course_sections SET current_enrollment = (
            SELECT COUNT(*) FROM enrollments
            WHERE section_id = course_sections.id AND status = 'Đã đăng ký'
        )");
    }

    public function down(): void
    {
        $this->replaceStudyOptions(false);
    }

    private function replaceStudyOptions(bool $requirePassingExam): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $failed = $requirePassingExam ? 'final_score < 4 OR final_exam_score < 4' : 'final_score < 4';
        DB::unprepared(<<<SQL
        CREATE OR REPLACE SQL SECURITY INVOKER VIEW v_study_options AS
        SELECT student_id, course_id, semester_id, grade_id,
               IF({$failed}, 'retake', 'improvement') AS study_type
        FROM (
            SELECT g.student_id, cs.course_id, target.id semester_id, g.id grade_id, g.final_score, g.final_exam_score,
                   ROW_NUMBER() OVER (PARTITION BY g.student_id,cs.course_id,target.id
                                      ORDER BY old_term.end_date DESC,g.id DESC) AS priority_no
            FROM grades g
            JOIN enrollments e ON e.section_id=g.section_id AND e.student_id=g.student_id AND e.status='Đã đăng ký'
            JOIN course_sections cs ON cs.id=g.section_id AND cs.grade_status='Đã công bố' AND cs.status<>'Đã hủy'
            JOIN semesters old_term ON old_term.id=cs.semester_id
            JOIN semesters target ON target.start_date>old_term.end_date
            WHERE g.final_score IS NOT NULL AND g.attendance_score IS NOT NULL
              AND g.midterm_score IS NOT NULL AND g.final_exam_score IS NOT NULL
        ) ranked WHERE priority_no=1
        SQL);
    }
};
