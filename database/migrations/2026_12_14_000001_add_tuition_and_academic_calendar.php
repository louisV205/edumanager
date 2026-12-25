<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lịch theo ngày, kiểm tra trùng ca và chốt học phí dùng MySQL 8.
     * Giữ DDL độc lập với bản sao lưu để không nhập dữ liệu mẫu khi migrate.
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

        $ddl = $this->calendarAndTuitionDdl();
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
        DB::unprepared('ALTER TABLE course_sections DROP CONSTRAINT chk_session_count, DROP INDEX idx_section_term_course,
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

    private function calendarAndTuitionDdl(): string
    {
        return <<<'CALENDAR_DDL'
        ALTER TABLE course_sections
            ADD section_type ENUM('regular','requested') NOT NULL DEFAULT 'regular' COMMENT 'Thường hoặc nguyện vọng',
            ADD session_count SMALLINT UNSIGNED NOT NULL DEFAULT 15 COMMENT 'Số buổi học, không gồm thi',
            ADD CONSTRAINT chk_session_count CHECK (session_count > 0),
            ADD INDEX idx_section_term_course (semester_id, course_id, section_type)$$

        ALTER TABLE enrollments
            ADD study_type ENUM('regular','retake','improvement') NOT NULL DEFAULT 'regular',
            ADD previous_grade_id BIGINT UNSIGNED NULL,
            ADD CONSTRAINT fk_enrollment_prior_grade FOREIGN KEY (previous_grade_id) REFERENCES grades(id),
            ADD INDEX idx_enrollment_section_status (section_id, status, student_id)$$

        CREATE TABLE tuition_rates (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            academic_year VARCHAR(20) NOT NULL UNIQUE COMMENT 'Năm học dạng 2026-2027',
            price_per_credit BIGINT UNSIGNED NOT NULL,
            updated_by BIGINT UNSIGNED NOT NULL,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            CHECK (price_per_credit > 0),
            FOREIGN KEY (updated_by) REFERENCES users(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE tuition_invoices (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            student_id BIGINT UNSIGNED NOT NULL,
            semester_id BIGINT UNSIGNED NOT NULL,
            invoice_code VARCHAR(64) NOT NULL UNIQUE,
            due_date DATE NOT NULL,
            discount_amount BIGINT UNSIGNED NOT NULL DEFAULT 0,
            finalized_by BIGINT UNSIGNED NOT NULL,
            finalized_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE (student_id, semester_id),
            FOREIGN KEY (student_id) REFERENCES students(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id),
            FOREIGN KEY (finalized_by) REFERENCES users(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE tuition_details (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            invoice_id BIGINT UNSIGNED NOT NULL,
            enrollment_id BIGINT UNSIGNED NOT NULL UNIQUE,
            course_name VARCHAR(255) NOT NULL,
            section_code VARCHAR(255) NOT NULL,
            credits SMALLINT UNSIGNED NOT NULL,
            study_type ENUM('regular','retake','improvement') NOT NULL,
            price_per_credit BIGINT UNSIGNED NOT NULL,
            multiplier TINYINT GENERATED ALWAYS AS (IF(study_type = 'regular',1,2)) STORED,
            amount BIGINT UNSIGNED GENERATED ALWAYS AS (credits * price_per_credit * multiplier) STORED,
            CHECK (credits > 0 AND price_per_credit > 0),
            FOREIGN KEY (invoice_id) REFERENCES tuition_invoices(id),
            FOREIGN KEY (enrollment_id) REFERENCES enrollments(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE payments (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            invoice_id BIGINT UNSIGNED NOT NULL,
            transaction_code VARCHAR(64) NOT NULL UNIQUE,
            payment_method VARCHAR(32) NOT NULL,
            gateway_transaction_id VARCHAR(100) NULL,
            amount BIGINT UNSIGNED NOT NULL,
            status ENUM('pending','success','failed','expired','refunded') NOT NULL DEFAULT 'pending',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            paid_at DATETIME NULL,
            UNIQUE (payment_method, gateway_transaction_id),
            INDEX idx_payments_invoice (invoice_id, status),
            CHECK (amount > 0),
            CHECK (status NOT IN ('success','refunded') OR paid_at IS NOT NULL),
            FOREIGN KEY (invoice_id) REFERENCES tuition_invoices(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE study_requests (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            student_id BIGINT UNSIGNED NOT NULL,
            course_id BIGINT UNSIGNED NOT NULL,
            semester_id BIGINT UNSIGNED NOT NULL,
            study_type ENUM('retake','improvement') NOT NULL,
            previous_grade_id BIGINT UNSIGNED NOT NULL,
            status ENUM('pending','opened','rejected','withdrawn') NOT NULL DEFAULT 'pending',
            section_id BIGINT UNSIGNED NULL,
            reviewed_by BIGINT UNSIGNED NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE (semester_id, course_id, student_id),
            CHECK (status <> 'opened' OR (section_id IS NOT NULL AND reviewed_by IS NOT NULL)),
            FOREIGN KEY (student_id) REFERENCES students(id),
            FOREIGN KEY (course_id) REFERENCES courses(id),
            FOREIGN KEY (semester_id) REFERENCES semesters(id),
            FOREIGN KEY (previous_grade_id) REFERENCES grades(id),
            FOREIGN KEY (section_id) REFERENCES course_sections(id),
            FOREIGN KEY (reviewed_by) REFERENCES users(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE campus_holidays (
            closed_on DATE PRIMARY KEY,
            reason VARCHAR(255) NOT NULL,
            created_by BIGINT UNSIGNED NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE schedule_change_requests (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            section_id BIGINT UNSIGNED NOT NULL,
            lecturer_id BIGINT UNSIGNED NOT NULL,
            session_no SMALLINT UNSIGNED NULL COMMENT '0 là thi, NULL là đề xuất thêm buổi',
            request_type ENUM('pause','move','add') NOT NULL,
            reason VARCHAR(500) NOT NULL,
            proposed_start DATETIME NULL,
            proposed_end DATETIME NULL,
            proposed_room VARCHAR(50) NULL,
            status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
            requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            reviewed_by BIGINT UNSIGNED NULL,
            reviewed_at DATETIME NULL,
            INDEX idx_req_status (status, section_id),
            CHECK (request_type = 'add' OR session_no IS NOT NULL),
            CHECK (request_type = 'pause' OR (proposed_start IS NOT NULL AND proposed_end IS NOT NULL AND proposed_start < proposed_end)),
            CHECK (status = 'pending' OR (reviewed_by IS NOT NULL AND reviewed_at IS NOT NULL)),
            CHECK (CHAR_LENGTH(TRIM(reason)) > 0),
            FOREIGN KEY (section_id) REFERENCES course_sections(id),
            FOREIGN KEY (lecturer_id) REFERENCES lecturers(id),
            FOREIGN KEY (reviewed_by) REFERENCES users(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE section_sessions (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            section_id BIGINT UNSIGNED NOT NULL,
            session_no SMALLINT UNSIGNED NOT NULL COMMENT '1..N là buổi học, 0 là thi cuối kỳ',
            kind ENUM('lesson','exam') GENERATED ALWAYS AS (IF(session_no=0,'exam','lesson')) STORED,
            starts_at DATETIME NOT NULL,
            ends_at DATETIME NOT NULL,
            room VARCHAR(50) NOT NULL,
            is_provisional BOOLEAN NOT NULL DEFAULT TRUE COMMENT 'Lịch dự kiến chờ Phòng Đào tạo xác nhận',
            status ENUM('scheduled','paused','cancelled') NOT NULL DEFAULT 'scheduled',
            reason VARCHAR(500) NULL,
            request_id BIGINT UNSIGNED NULL,
            updated_by BIGINT UNSIGNED NOT NULL,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE (section_id, session_no),
            INDEX idx_calendar_time (starts_at, ends_at, status),
            INDEX idx_calendar_room (room, starts_at),
            CHECK (starts_at < ends_at AND DATE(starts_at)=DATE(ends_at)),
            CHECK (CHAR_LENGTH(TRIM(room)) > 0),
            CHECK (status = 'scheduled' OR (reason IS NOT NULL AND CHAR_LENGTH(TRIM(reason)) > 0)),
            FOREIGN KEY (section_id) REFERENCES course_sections(id),
            FOREIGN KEY (request_id) REFERENCES schedule_change_requests(id),
            FOREIGN KEY (updated_by) REFERENCES users(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        CREATE TABLE session_changes (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            session_id BIGINT UNSIGNED NOT NULL,
            old_start DATETIME NOT NULL,
            old_end DATETIME NOT NULL,
            old_room VARCHAR(50) NOT NULL,
            old_status VARCHAR(20) NOT NULL,
            new_start DATETIME NOT NULL,
            new_end DATETIME NOT NULL,
            new_room VARCHAR(50) NOT NULL,
            new_status VARCHAR(20) NOT NULL,
            reason VARCHAR(500) NULL,
            request_id BIGINT UNSIGNED NULL,
            changed_by BIGINT UNSIGNED NOT NULL,
            changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (session_id) REFERENCES section_sessions(id),
            FOREIGN KEY (changed_by) REFERENCES users(id),
            FOREIGN KEY (request_id) REFERENCES schedule_change_requests(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci$$

        -- Điểm lần gần nhất đã công bố, cùng quy tắc đạt từ 4/10 của EduManager.
        CREATE SQL SECURITY INVOKER VIEW v_study_options AS
        SELECT student_id, course_id, semester_id, grade_id,
               IF(final_score < 4, 'retake', 'improvement') AS study_type
        FROM (
            SELECT g.student_id, cs.course_id, target.id semester_id, g.id grade_id, g.final_score,
                   ROW_NUMBER() OVER (PARTITION BY g.student_id,cs.course_id,target.id
                                      ORDER BY old_term.end_date DESC,g.id DESC) AS priority_no
            FROM grades g
            JOIN enrollments e ON e.section_id=g.section_id AND e.student_id=g.student_id AND e.status='Đã đăng ký'
            JOIN course_sections cs ON cs.id=g.section_id AND cs.grade_status='Đã công bố' AND cs.status<>'Đã hủy'
            JOIN semesters old_term ON old_term.id=cs.semester_id
            JOIN semesters target ON target.start_date>old_term.end_date
            WHERE g.final_score IS NOT NULL AND g.attendance_score IS NOT NULL
              AND g.midterm_score IS NOT NULL AND g.final_exam_score IS NOT NULL
        ) ranked WHERE priority_no=1$$

        CREATE SQL SECURITY INVOKER VIEW v_tuition_estimates AS
        SELECT e.id enrollment_id,e.student_id,cs.semester_id,cs.section_code,c.course_name,
               c.credits,e.study_type,r.price_per_credit,IF(e.study_type='regular',1,2) multiplier,
               c.credits*r.price_per_credit*IF(e.study_type='regular',1,2) amount
        FROM enrollments e
        JOIN course_sections cs ON cs.id=e.section_id
        JOIN semesters s ON s.id=cs.semester_id
        JOIN courses c ON c.id=cs.course_id
        LEFT JOIN tuition_rates r ON r.academic_year=REPLACE(REPLACE(REPLACE(s.academic_year,'–','-'),'—','-'),' ','')
        WHERE e.status='Đã đăng ký' AND cs.status<>'Đã hủy'$$

        CREATE SQL SECURITY INVOKER VIEW v_tuition_balances AS
        SELECT i.id invoice_id,i.invoice_code,i.student_id,i.semester_id,i.due_date,d.gross_amount,
               i.discount_amount,d.gross_amount-i.discount_amount total_amount,COALESCE(p.paid,0) paid_amount,
               CAST(d.gross_amount AS SIGNED)-CAST(i.discount_amount AS SIGNED)-COALESCE(p.paid,0) balance,
               CASE WHEN COALESCE(p.paid,0)>=d.gross_amount-i.discount_amount THEN 'paid'
                    WHEN i.due_date<DATE(UTC_TIMESTAMP()+INTERVAL 7 HOUR) THEN 'overdue'
                    WHEN p.paid>0 THEN 'partial' ELSE 'unpaid' END payment_status
        FROM tuition_invoices i
        JOIN (SELECT invoice_id,SUM(amount) gross_amount FROM tuition_details GROUP BY invoice_id) d ON i.id=d.invoice_id
        LEFT JOIN (SELECT invoice_id,SUM(amount) paid FROM payments WHERE status='success' GROUP BY invoice_id) p ON p.invoice_id=i.id$$

        -- Một nguồn lịch, không sao chép buổi học sang từng tài khoản.
        CREATE SQL SECURITY INVOKER VIEW v_section_calendar AS
        SELECT z.id session_id,z.section_id,cs.semester_id,t.semester_code,t.is_active,cs.lecturer_id,
               cs.section_code,cs.section_type,c.course_name,z.session_no,cs.session_count,z.kind,
               z.starts_at,z.ends_at,z.room,z.is_provisional,
               IF(z.session_no=0 AND z.status='scheduled' AND
                   (SELECT COUNT(*) FROM section_sessions l WHERE l.section_id=z.section_id AND l.session_no>0 AND l.status='scheduled')<cs.session_count,
                   'paused',z.status) status,IF(z.status='scheduled',NULL,IF(z.request_id IS NULL,z.reason,'Điều chỉnh theo thông báo của Phòng Đào tạo')) note
        FROM section_sessions z
        JOIN course_sections cs ON cs.id=z.section_id
        JOIN semesters t ON t.id=cs.semester_id
        JOIN courses c ON c.id=cs.course_id
        WHERE cs.status<>'Đã hủy'$$

        CREATE SQL SECURITY INVOKER VIEW v_student_calendar AS
        SELECT e.student_id,v.* FROM v_section_calendar v
        JOIN enrollments e ON e.section_id=v.section_id AND e.status='Đã đăng ký'
        WHERE v.starts_at>=DATE(UTC_TIMESTAMP()+INTERVAL 7 HOUR)-INTERVAL 12 MONTH$$

        CREATE SQL SECURITY INVOKER VIEW v_lecturer_calendar AS
        SELECT * FROM v_section_calendar
        WHERE lecturer_id IS NOT NULL AND starts_at>=DATE(UTC_TIMESTAMP()+INTERVAL 7 HOUR)-INTERVAL 12 MONTH$$

        -- Truyền ID tài khoản đã đăng nhập. Kỳ NULL chỉ lấy kỳ hiện tại.
        CREATE PROCEDURE edu_calendar(IN p_user BIGINT UNSIGNED, IN p_term BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            IF EXISTS(SELECT 1 FROM users WHERE id=p_user AND role='giang_vien' AND is_active=1) THEN
                SELECT v.* FROM v_lecturer_calendar v JOIN lecturers l ON l.id=v.lecturer_id
                WHERE l.user_id=p_user AND IF(p_term IS NULL,v.is_active=1,v.semester_id=p_term)
                ORDER BY v.starts_at;
            ELSE
                SELECT v.* FROM v_student_calendar v JOIN students s ON s.id=v.student_id
                JOIN users u ON u.id=s.user_id AND u.role='sinh_vien' AND u.is_active=1
                WHERE s.user_id=p_user AND IF(p_term IS NULL,v.is_active=1,v.semester_id=p_term)
                ORDER BY v.starts_at;
            END IF;
        END$$

        CREATE PROCEDURE edu_require_admin(IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            IF NOT EXISTS(SELECT 1 FROM users WHERE id=p_admin AND role='admin' AND is_active=1) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Cần tài khoản quản trị đang hoạt động';
            END IF;
        END$$

        CREATE PROCEDURE edu_set_rate(IN p_year VARCHAR(20), IN p_amount BIGINT UNSIGNED, IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            CALL edu_require_admin(p_admin);
            SET p_year=REPLACE(REPLACE(REPLACE(p_year,'–','-'),'—','-'),' ','');
            IF p_year NOT REGEXP '^[0-9]{4}-[0-9]{4}$' OR CAST(RIGHT(p_year,4) AS UNSIGNED)<>CAST(LEFT(p_year,4) AS UNSIGNED)+1 OR p_amount<1 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Năm học hoặc đơn giá không hợp lệ';
            END IF;
            INSERT INTO tuition_rates(academic_year,price_per_credit,updated_by) VALUES (p_year,p_amount,p_admin)
            ON DUPLICATE KEY UPDATE price_per_credit=p_amount,updated_by=p_admin;
        END$$

        CREATE PROCEDURE edu_finalize_tuition(IN p_student BIGINT UNSIGNED, IN p_term BIGINT UNSIGNED,
                                             IN p_due DATE, IN p_discount BIGINT UNSIGNED, IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            DECLARE v_id BIGINT UNSIGNED;
            DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
            START TRANSACTION;
            CALL edu_require_admin(p_admin);
            SELECT id INTO v_id FROM students WHERE id=p_student FOR UPDATE;
            IF EXISTS (SELECT 1 FROM registration_periods WHERE semester_id=p_term AND status<>'Đã đóng'
                       AND end_date>=UTC_TIMESTAMP()+INTERVAL 7 HOUR) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Chưa hết các đợt đăng ký của học kỳ';
            END IF;
            IF NOT EXISTS (SELECT 1 FROM v_tuition_estimates WHERE student_id=p_student AND semester_id=p_term AND amount IS NOT NULL) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Chưa có đơn giá hoặc học phần hợp lệ';
            END IF;
            INSERT INTO tuition_invoices(student_id,semester_id,invoice_code,due_date,discount_amount,finalized_by)
            VALUES(p_student,p_term,CONCAT('HP-',p_term,'-',p_student),p_due,p_discount,p_admin);
            SET v_id=LAST_INSERT_ID();
            INSERT INTO tuition_details(invoice_id,enrollment_id,course_name,section_code,credits,study_type,price_per_credit)
            SELECT v_id,enrollment_id,course_name,section_code,credits,study_type,price_per_credit
            FROM v_tuition_estimates WHERE student_id=p_student AND semester_id=p_term;
            IF (SELECT SUM(amount) FROM tuition_details WHERE invoice_id=v_id)<p_discount THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Miễn giảm vượt học phí';
            END IF;
            COMMIT;
        END$$

        CREATE PROCEDURE edu_check_wish(IN p_student BIGINT UNSIGNED,IN p_course BIGINT UNSIGNED,IN p_term BIGINT UNSIGNED,
                                        IN p_grade BIGINT UNSIGNED,IN p_type VARCHAR(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                                        IN p_section BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            IF NOT EXISTS(SELECT 1 FROM v_study_options WHERE student_id=p_student AND course_id=p_course
                AND semester_id=p_term AND grade_id=p_grade AND study_type=p_type) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Nguyện vọng không khớp kết quả đã công bố';
            END IF;
            IF p_section IS NOT NULL AND NOT EXISTS(SELECT 1 FROM course_sections WHERE id=p_section AND course_id=p_course
                AND semester_id=p_term AND section_type='requested' AND status<>'Đã hủy') THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lớp nguyện vọng không đúng môn hoặc học kỳ';
            END IF;
        END$$

        CREATE TRIGGER study_request_insert BEFORE INSERT ON study_requests FOR EACH ROW
        BEGIN
            CALL edu_check_wish(NEW.student_id,NEW.course_id,NEW.semester_id,NEW.previous_grade_id,NEW.study_type,NEW.section_id);
            IF NEW.status IN ('opened','rejected') THEN CALL edu_require_admin(NEW.reviewed_by); END IF;
        END$$

        CREATE TRIGGER study_request_update BEFORE UPDATE ON study_requests FOR EACH ROW
        BEGIN
            CALL edu_check_wish(NEW.student_id,NEW.course_id,NEW.semester_id,NEW.previous_grade_id,NEW.study_type,NEW.section_id);
            IF NEW.status IN ('opened','rejected') THEN CALL edu_require_admin(NEW.reviewed_by); END IF;
        END$$

        -- Lớp nguyện vọng dùng chung cho người học lại và cải thiện. Xác định loại theo từng người.
        CREATE PROCEDURE edu_check_enrollment(IN p_student BIGINT UNSIGNED,IN p_section BIGINT UNSIGNED,
                                              OUT p_type VARCHAR(16),OUT p_grade BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            DECLARE v_term,v_course,v_lock BIGINT UNSIGNED;
            DECLARE v_mode VARCHAR(16);
            SELECT id INTO v_lock FROM students WHERE id=p_student FOR UPDATE;
            SELECT semester_id,course_id,section_type INTO v_term,v_course,v_mode FROM course_sections WHERE id=p_section FOR UPDATE;
            SET p_type='regular',p_grade=NULL;
            IF EXISTS(SELECT 1 FROM enrollments e JOIN course_sections cs ON cs.id=e.section_id
                      WHERE e.student_id=p_student AND e.section_id<>p_section AND e.status='Đã đăng ký'
                        AND cs.status<>'Đã hủy' AND cs.semester_id=v_term AND cs.course_id=v_course) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Đã đăng ký môn này trong kỳ';
            END IF;
            IF v_mode='requested' THEN
                SELECT MAX(grade_id),MAX(study_type) INTO p_grade,p_type FROM v_study_options
                WHERE student_id=p_student AND course_id=v_course AND semester_id=v_term;
                IF p_grade IS NULL THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Chưa có điểm đã công bố để học lại hoặc cải thiện';
                END IF;
                IF NOT EXISTS(SELECT 1 FROM section_sessions WHERE section_id=p_section AND status='scheduled' AND session_no>0) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Cần xếp lịch lớp nguyện vọng trước khi nhận đăng ký';
                END IF;
            ELSEIF EXISTS(SELECT 1 FROM v_study_options WHERE student_id=p_student AND course_id=v_course AND semester_id=v_term) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Môn đã có điểm, hãy chọn lớp nguyện vọng';
            END IF;
            IF EXISTS(SELECT 1 FROM section_sessions a JOIN section_sessions b
                      ON a.starts_at<b.ends_at AND b.starts_at<a.ends_at AND a.section_id<>b.section_id
                      JOIN enrollments e ON e.section_id=b.section_id AND e.student_id=p_student AND e.status='Đã đăng ký'
                      JOIN course_sections cs ON cs.id=b.section_id AND cs.status<>'Đã hủy'
                      WHERE a.section_id=p_section AND a.status='scheduled' AND b.status='scheduled') THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Trùng lịch học hoặc thi của sinh viên';
            END IF;
        END$$

        CREATE TRIGGER study_enrollment_insert BEFORE INSERT ON enrollments FOR EACH ROW
        BEGIN
            DECLARE v_type VARCHAR(16);
            DECLARE v_grade BIGINT UNSIGNED;
            IF NEW.status='Đã đăng ký' THEN
                CALL edu_check_enrollment(NEW.student_id,NEW.section_id,v_type,v_grade);
                SET NEW.study_type=v_type,NEW.previous_grade_id=v_grade;
            END IF;
        END$$

        CREATE TRIGGER study_enrollment_update BEFORE UPDATE ON enrollments FOR EACH ROW
        BEGIN
            DECLARE v_type VARCHAR(16);
            DECLARE v_grade BIGINT UNSIGNED;
            IF NEW.status='Đã đăng ký' AND (OLD.status<>NEW.status OR NEW.student_id<>OLD.student_id OR NEW.section_id<>OLD.section_id) THEN
                CALL edu_check_enrollment(NEW.student_id,NEW.section_id,v_type,v_grade);
                SET NEW.study_type=v_type,NEW.previous_grade_id=v_grade;
            ELSE
                SET NEW.study_type=OLD.study_type,NEW.previous_grade_id=OLD.previous_grade_id;
            END IF;
        END$$

        CREATE TRIGGER schedule_request_insert BEFORE INSERT ON schedule_change_requests FOR EACH ROW
        BEGIN
            IF NOT EXISTS (SELECT 1 FROM course_sections WHERE id=NEW.section_id AND lecturer_id=NEW.lecturer_id AND status<>'Đã hủy') THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Giảng viên chưa được phân công lớp này';
            END IF;
            IF NEW.request_type<>'add' AND NOT EXISTS (SELECT 1 FROM section_sessions WHERE section_id=NEW.section_id AND session_no=NEW.session_no) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Buổi đề nghị thay đổi chưa có lịch';
            END IF;
            IF NEW.status<>'pending' THEN CALL edu_require_admin(NEW.reviewed_by); END IF;
        END$$

        CREATE TRIGGER schedule_request_update BEFORE UPDATE ON schedule_change_requests FOR EACH ROW
        BEGIN
            IF NEW.section_id<>OLD.section_id OR NEW.lecturer_id<>OLD.lecturer_id OR NOT(NEW.session_no<=>OLD.session_no) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không thể đổi giảng viên hoặc buổi trên yêu cầu';
            END IF;
            IF NEW.status<>'pending' THEN
                CALL edu_require_admin(NEW.reviewed_by);
                SET NEW.reviewed_at=COALESCE(NEW.reviewed_at,CURRENT_TIMESTAMP);
            END IF;
        END$$

        CREATE PROCEDURE edu_validate_session(IN p_id BIGINT UNSIGNED,IN p_section BIGINT UNSIGNED,IN p_no INT,
                                            IN p_start DATETIME,IN p_end DATETIME,
                                            IN p_room VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
                                            IN p_state VARCHAR(16),IN p_request BIGINT UNSIGNED,IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        main: BEGIN
            DECLARE v_lecturer BIGINT UNSIGNED;
            DECLARE v_count INT;
            DECLARE v_first,v_last DATE;
            DECLARE v_status VARCHAR(255);
            CALL edu_require_admin(p_admin);
            SELECT c.lecturer_id,c.session_count,s.start_date,s.end_date,c.status INTO v_lecturer,v_count,v_first,v_last,v_status
            FROM course_sections c JOIN semesters s ON s.id=c.semester_id WHERE c.id=p_section FOR UPDATE;
            IF p_no>v_count OR DATE(p_start)<v_first OR DATE(p_end)>v_last THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Vượt số buổi hoặc ngoài học kỳ';
            END IF;
            IF p_request IS NOT NULL AND NOT EXISTS(
                SELECT 1 FROM schedule_change_requests WHERE id=p_request AND section_id=p_section AND lecturer_id=v_lecturer
                AND (session_no=p_no OR request_type='add') AND status='approved'
            ) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Yêu cầu thay đổi lịch chưa được duyệt hoặc sai buổi';
            END IF;
            IF p_state<>'scheduled' THEN LEAVE main; END IF;
            IF v_status='Đã hủy' OR EXISTS(SELECT 1 FROM campus_holidays WHERE closed_on=DATE(p_start)) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lớp đã hủy hoặc ngày nghỉ toàn trường';
            END IF;
            IF p_no=0 THEN
                IF (SELECT COUNT(*) FROM section_sessions WHERE section_id=p_section AND session_no>0
                        AND status='scheduled' AND ends_at<=p_start)<>v_count THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Thi phải sau khi xếp đủ số buổi học';
                END IF;
            ELSEIF EXISTS(SELECT 1 FROM section_sessions WHERE section_id=p_section AND session_no=0
                        AND status='scheduled' AND starts_at<p_end) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Buổi học phải kết thúc trước buổi thi';
            END IF;
            IF EXISTS(
                SELECT 1 FROM section_sessions x JOIN course_sections c ON c.id=x.section_id AND c.status<>'Đã hủy'
                WHERE x.id<>p_id AND x.status='scheduled' AND x.starts_at<p_end AND p_start<x.ends_at
                  AND (x.section_id=p_section OR c.lecturer_id=v_lecturer OR x.room=p_room OR EXISTS(
                    SELECT 1 FROM enrollments a JOIN enrollments b ON b.student_id=a.student_id
                    WHERE a.section_id=p_section AND b.section_id=x.section_id AND a.status='Đã đăng ký' AND b.status='Đã đăng ký'
                  ))
            ) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Trùng lịch lớp, giảng viên, sinh viên hoặc phòng';
            END IF;
        END$$

        CREATE TRIGGER calendar_insert BEFORE INSERT ON section_sessions FOR EACH ROW
        BEGIN
            CALL edu_validate_session(0,NEW.section_id,NEW.session_no,NEW.starts_at,NEW.ends_at,NEW.room,NEW.status,NEW.request_id,NEW.updated_by);
        END$$

        CREATE TRIGGER calendar_update BEFORE UPDATE ON section_sessions FOR EACH ROW
        BEGIN
            IF NEW.section_id<>OLD.section_id OR NEW.session_no<>OLD.session_no THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không thể đổi lớp hoặc số thứ tự của buổi';
            END IF;
            CALL edu_validate_session(OLD.id,NEW.section_id,NEW.session_no,NEW.starts_at,NEW.ends_at,NEW.room,NEW.status,NEW.request_id,NEW.updated_by);
        END$$

        CREATE TRIGGER calendar_history AFTER UPDATE ON section_sessions FOR EACH ROW
        BEGIN
            IF OLD.starts_at<>NEW.starts_at OR OLD.ends_at<>NEW.ends_at OR OLD.room<>NEW.room OR OLD.status<>NEW.status THEN
                INSERT INTO session_changes(session_id,old_start,old_end,old_room,old_status,new_start,new_end,new_room,new_status,reason,request_id,changed_by)
                VALUES(OLD.id,OLD.starts_at,OLD.ends_at,OLD.room,OLD.status,NEW.starts_at,NEW.ends_at,NEW.room,NEW.status,NEW.reason,NEW.request_id,NEW.updated_by);
            END IF;
        END$$

        CREATE TRIGGER calendar_section_update BEFORE UPDATE ON course_sections FOR EACH ROW
        BEGIN
            IF NEW.session_count<OLD.session_count AND EXISTS(SELECT 1 FROM section_sessions WHERE section_id=OLD.id AND session_no>NEW.session_count) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Số buổi thấp hơn lịch đã xếp';
            END IF;
            IF (NEW.semester_id<>OLD.semester_id OR NEW.course_id<>OLD.course_id OR NEW.section_type<>OLD.section_type)
               AND (EXISTS(SELECT 1 FROM section_sessions WHERE section_id=OLD.id)
                 OR EXISTS(SELECT 1 FROM enrollments WHERE section_id=OLD.id AND status='Đã đăng ký')) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không đổi kỳ, môn hoặc loại lớp khi đã có lịch hoặc đăng ký';
            END IF;
            IF NOT(NEW.lecturer_id<=>OLD.lecturer_id) AND NEW.lecturer_id IS NOT NULL AND EXISTS(
                SELECT 1 FROM section_sessions a JOIN section_sessions b ON a.section_id<>b.section_id
                    AND a.starts_at<b.ends_at AND b.starts_at<a.ends_at
                JOIN course_sections c ON c.id=b.section_id AND c.status<>'Đã hủy'
                WHERE a.section_id=OLD.id AND c.lecturer_id=NEW.lecturer_id AND a.status='scheduled' AND b.status='scheduled'
            ) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Giảng viên đã có lịch trong ca này';
            END IF;
        END$$

        -- Lặp các ca hằng tuần theo section_schedules, dừng sau đúng N buổi, bỏ qua ngày nghỉ.
        -- p_first NULL = ngày đầu kỳ. Buổi thi mặc định cùng ca sau buổi cuối một tuần.
        CREATE PROCEDURE edu_build_calendar(IN p_section BIGINT UNSIGNED,IN p_first DATE,IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            DECLARE v_date,v_last DATE;
            DECLARE v_target,v_done INT DEFAULT 0;
            DECLARE v_start,v_end DATETIME;
            DECLARE v_room VARCHAR(50);
            DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
            START TRANSACTION;
            CALL edu_require_admin(p_admin);
            SELECT COALESCE(p_first,s.start_date),s.end_date,c.session_count INTO v_date,v_last,v_target
            FROM course_sections c JOIN semesters s ON s.id=c.semester_id WHERE c.id=p_section AND c.status<>'Đã hủy' FOR UPDATE;
            IF v_date IS NULL OR NOT EXISTS(SELECT 1 FROM section_schedules WHERE section_id=p_section)
               OR EXISTS(SELECT 1 FROM section_sessions WHERE section_id=p_section) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Lớp không hợp lệ, thiếu ca tuần hoặc đã có lịch';
            END IF;
            WHILE v_done<v_target AND v_date<=v_last DO
                IF NOT EXISTS(SELECT 1 FROM campus_holidays WHERE closed_on=v_date) THEN
                    BEGIN
                        DECLARE v_finished BOOLEAN DEFAULT FALSE;
                        DECLARE v_t1,v_t2 TIME;
                        DECLARE slots CURSOR FOR SELECT start_time,end_time,room FROM section_schedules
                            WHERE section_id=p_section AND day_of_week=WEEKDAY(v_date)+2 ORDER BY start_time,id;
                        DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_finished=TRUE;
                        OPEN slots;
                        slot_loop: WHILE v_done<v_target DO
                            FETCH slots INTO v_t1,v_t2,v_room;
                            IF v_finished THEN LEAVE slot_loop; END IF;
                            SET v_start=TIMESTAMP(v_date,v_t1),v_end=TIMESTAMP(v_date,v_t2),v_done=v_done+1;
                            INSERT INTO section_sessions(section_id,session_no,starts_at,ends_at,room,updated_by)
                            VALUES(p_section,v_done,v_start,v_end,v_room,p_admin);
                        END WHILE;
                        CLOSE slots;
                    END;
                END IF;
                SET v_date=v_date+INTERVAL 1 DAY;
            END WHILE;
            IF v_done<>v_target THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không đủ tuần trong kỳ để xếp đủ buổi';
            END IF;
            SET v_start=v_start+INTERVAL 7 DAY,v_end=v_end+INTERVAL 7 DAY;
            WHILE EXISTS(SELECT 1 FROM campus_holidays WHERE closed_on=DATE(v_start)) DO
                SET v_start=v_start+INTERVAL 7 DAY,v_end=v_end+INTERVAL 7 DAY;
            END WHILE;
            INSERT INTO section_sessions(section_id,session_no,starts_at,ends_at,room,updated_by)
            VALUES(p_section,0,v_start,v_end,v_room,p_admin);
            COMMIT;
        END$$

        -- Nghỉ theo ngày toàn trường. Muốn nghỉ một lớp, cập nhật buổi tương ứng trong section_sessions.
        CREATE PROCEDURE edu_close_day(IN p_date DATE,IN p_reason VARCHAR(255),IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
            START TRANSACTION;
            CALL edu_require_admin(p_admin);
            INSERT INTO campus_holidays(closed_on,reason,created_by) VALUES (p_date,p_reason,p_admin);
            UPDATE section_sessions SET status='paused',reason=p_reason,updated_by=p_admin,request_id=NULL
            WHERE starts_at>=p_date AND starts_at<p_date+INTERVAL 1 DAY AND status='scheduled';
            COMMIT;
        END$$

        -- Khi thêm buổi vượt định mức, tăng số buổi trong cùng giao dịch.
        CREATE PROCEDURE edu_review_schedule(IN p_request BIGINT UNSIGNED,IN p_accept BOOLEAN,IN p_admin BIGINT UNSIGNED)
        SQL SECURITY INVOKER
        BEGIN
            DECLARE v_section BIGINT UNSIGNED;
            DECLARE v_no INT;
            DECLARE v_type VARCHAR(16);
            DECLARE v_reason VARCHAR(500);
            DECLARE v_room VARCHAR(50);
            DECLARE v_start,v_end DATETIME;
            DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
            START TRANSACTION;
            CALL edu_require_admin(p_admin);
            SELECT section_id,session_no,request_type,reason,proposed_start,proposed_end,proposed_room
            INTO v_section,v_no,v_type,v_reason,v_start,v_end,v_room
            FROM schedule_change_requests WHERE id=p_request AND status='pending' FOR UPDATE;
            IF v_section IS NULL THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không có yêu cầu chờ duyệt'; END IF;
            UPDATE schedule_change_requests SET status=IF(p_accept,'approved','rejected'),reviewed_by=p_admin,
                reviewed_at=CURRENT_TIMESTAMP WHERE id=p_request;
            IF p_accept THEN
                IF v_type='add' THEN
                    UPDATE course_sections SET session_count=session_count+1 WHERE id=v_section;
                    SELECT session_count INTO v_no FROM course_sections WHERE id=v_section;
                    INSERT INTO section_sessions(section_id,session_no,starts_at,ends_at,room,reason,request_id,updated_by)
                    VALUES (v_section,v_no,v_start,v_end,v_room,v_reason,p_request,p_admin);
                ELSE
                    UPDATE section_sessions SET status=IF(v_type='pause','paused','scheduled'),
                        starts_at=IF(v_type='move',v_start,starts_at),ends_at=IF(v_type='move',v_end,ends_at),
                        room=IF(v_type='move',COALESCE(v_room,room),room),reason=v_reason,request_id=p_request,updated_by=p_admin
                    WHERE section_id=v_section AND session_no=v_no;
                    IF ROW_COUNT()<>1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Không tìm thấy buổi để cập nhật'; END IF;
                END IF;
            END IF;
            COMMIT;
        END$$
        CALENDAR_DDL;
    }
};
