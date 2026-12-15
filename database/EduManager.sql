-- EduManager | Schema MySQL 8.0.16+
-- Nguồn cấu trúc: database/migrations.
-- Chọn một CSDL mới, trống, dùng utf8mb4 / utf8mb4_unicode_ci rồi chạy toàn bộ script.
-- Ví dụ trên MySQL Workbench: tạo schema EduManager và chọn làm schema mặc định.
-- File chỉ khởi tạo cấu trúc, lịch sử migration và trạng thái cổng đăng ký mặc định.
-- Cách khác cho CSDL mới: cấu hình .env dùng MySQL rồi chạy php artisan migrate.
-- Sau một trong hai cách, chỉ trên CSDL demo trống, chạy php artisan db:seed để nạp dữ liệu mẫu.
-- Để giữ dữ liệu sẵn có, sao lưu và đối chiếu schema trước khi nâng cấp; không import file này đè lên CSDL cũ.

SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `course_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credits` int NOT NULL DEFAULT '3',
  `course_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Học phần chuyên ngành',
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Khoa Công nghệ thông tin',
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang sử dụng',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_course_code_unique` (`course_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `registration_gate` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `is_open` boolean NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `semesters` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `semester_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang diễn ra',
  `is_active` boolean NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `semesters_semester_code_unique` (`semester_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `course_prerequisites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `prerequisite_course_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_prerequisites_course_id_prerequisite_course_id_unique` (`course_id`,`prerequisite_course_id`),
  KEY `course_prerequisites_prerequisite_course_id_foreign` (`prerequisite_course_id`),
  CONSTRAINT `course_prerequisites_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_prerequisites_prerequisite_course_id_foreign` FOREIGN KEY (`prerequisite_course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `registration_periods` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `semester_id` bigint unsigned NOT NULL,
  `period_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `min_credits` int NOT NULL DEFAULT '12',
  `max_credits` int NOT NULL DEFAULT '30',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang mở',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `registration_periods_semester_id_foreign` (`semester_id`),
  CONSTRAINT `registration_periods_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sinh_vien',
  `is_active` boolean NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `admin_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `admin_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `subject` varchar(520) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_activities_admin_id_foreign` (`admin_id`),
  CONSTRAINT `admin_activities_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `lecturers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `lecturer_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nam',
  `pob` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `academic_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Thạc sĩ',
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Giảng viên',
  `department` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Khoa Công nghệ thông tin',
  `specialization` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Công nghệ phần mềm',
  `office` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Nhà B · Phòng 402',
  `start_working_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang công tác',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lecturers_lecturer_code_unique` (`lecturer_code`),
  UNIQUE KEY `lecturers_user_id_unique` (`user_id`),
  CONSTRAINT `lecturers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `students` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `student_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Nam',
  `pob` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `classname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '22A',
  `major` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Công nghệ thông tin',
  `education_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đại học',
  `training_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chính quy',
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2022–2026',
  `accumulated_credits` int NOT NULL DEFAULT '0',
  `total_program_credits` int NOT NULL DEFAULT '130',
  `cpa` decimal(3,2) NOT NULL DEFAULT '0.00',
  `gpa` decimal(3,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang theo học',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_student_code_unique` (`student_code`),
  UNIQUE KEY `students_user_id_unique` (`user_id`),
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `course_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `semester_id` bigint unsigned NOT NULL,
  `lecturer_id` bigint unsigned DEFAULT NULL,
  `section_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int NOT NULL DEFAULT '40',
  `current_enrollment` int NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đang mở',
  `grade_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chưa nhập',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_sections_section_code_unique` (`section_code`),
  KEY `course_sections_course_id_foreign` (`course_id`),
  KEY `course_sections_lecturer_id_foreign` (`lecturer_id`),
  CONSTRAINT `course_sections_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_sections_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `course_sections_semester_id_foreign` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attendance_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `recorded_by_lecturer_id` bigint unsigned DEFAULT NULL,
  `session_date` date NOT NULL,
  `session_number` int NOT NULL DEFAULT '1',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Có mặt',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendance_records_student_id_foreign` (`student_id`),
  KEY `attendance_records_section_id_foreign` (`section_id`),
  KEY `attendance_records_recorded_by_lecturer_id_foreign` (`recorded_by_lecturer_id`),
  CONSTRAINT `attendance_records_recorded_by_lecturer_id_foreign` FOREIGN KEY (`recorded_by_lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendance_records_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `enrollments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `registration_period_id` bigint unsigned DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đã đăng ký',
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `canceled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollments_student_id_section_id_unique` (`student_id`,`section_id`),
  KEY `enrollments_registration_period_id_foreign` (`registration_period_id`),
  CONSTRAINT `enrollments_registration_period_id_foreign` FOREIGN KEY (`registration_period_id`) REFERENCES `registration_periods` (`id`) ON DELETE SET NULL,
  CONSTRAINT `enrollments_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `grades` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `section_id` bigint unsigned NOT NULL,
  `attendance_score` decimal(4,2) DEFAULT NULL,
  `midterm_score` decimal(4,2) DEFAULT NULL,
  `final_exam_score` decimal(4,2) DEFAULT NULL,
  `final_score` decimal(4,2) DEFAULT NULL,
  `gpa_score` decimal(3,2) DEFAULT NULL,
  `letter_grade` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Chưa công bố',
  `is_locked` boolean NOT NULL DEFAULT '0',
  `entered_by_lecturer_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grades_student_id_section_id_unique` (`student_id`,`section_id`),
  KEY `grades_section_id_foreign` (`section_id`),
  KEY `grades_entered_by_lecturer_id_foreign` (`entered_by_lecturer_id`),
  CONSTRAINT `grades_entered_by_lecturer_id_foreign` FOREIGN KEY (`entered_by_lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `grades_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_by_user_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tất cả',
  `section_id` bigint unsigned DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Đã đăng',
  `published_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_created_by_user_id_foreign` (`created_by_user_id`),
  KEY `notifications_section_id_foreign` (`section_id`),
  CONSTRAINT `notifications_created_by_user_id_foreign` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `notifications_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `section_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned NOT NULL,
  `day_of_week` int NOT NULL,
  `day_of_week_text` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Thứ Hai',
  `start_period` int NOT NULL DEFAULT '1',
  `end_period` int NOT NULL DEFAULT '3',
  `start_time` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '07:00',
  `end_time` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '09:30',
  `room` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Phòng A203',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `section_schedules_section_id_foreign` (`section_id`),
  CONSTRAINT `section_schedules_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notification_recipients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `notification_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `is_read` boolean NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notification_recipients_notification_id_foreign` (`notification_id`),
  KEY `notification_recipients_user_id_foreign` (`user_id`),
  CONSTRAINT `notification_recipients_notification_id_foreign` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notification_recipients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Học phí, học lại và lịch theo ngày. Giờ Việt Nam, số tiền tính bằng đồng.
-- Laravel chỉ đọc khối giữa hai dòng DELIMITER sau trong migration 2026_12_14_000001.
DELIMITER $$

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

DELIMITER ;

-- Đối soát chuyển khoản và lưu trữ thông báo theo người nhận.
ALTER TABLE payments
    ADD bank_reference VARCHAR(100) NULL,
    ADD reviewed_by BIGINT UNSIGNED NULL,
    ADD reviewed_at DATETIME NULL,
    ADD review_note VARCHAR(255) NULL,
    ADD CONSTRAINT payments_reviewed_by_foreign FOREIGN KEY (reviewed_by) REFERENCES users(id);

ALTER TABLE notification_recipients ADD archived_at TIMESTAMP NULL DEFAULT NULL;

-- Các phiên bản điểm của từng lớp và giảng viên.
CREATE TABLE `grade_versions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `section_id` bigint unsigned NOT NULL,
  `lecturer_id` bigint unsigned NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scores` json NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `grade_versions_lecturer_id_foreign` (`lecturer_id`),
  KEY `grade_versions_section_id_lecturer_id_id_index` (`section_id`,`lecturer_id`,`id`),
  CONSTRAINT `grade_versions_lecturer_id_foreign` FOREIGN KEY (`lecturer_id`) REFERENCES `lecturers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grade_versions_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phân quyền RBAC theo vai trò và quyền hạn chi tiết.
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_permissions` (
  `role_id` bigint unsigned NOT NULL,
  `permission_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `role_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_roles` (
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `user_roles_role_id_foreign` (`role_id`),
  CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu khởi tạo bắt buộc do migration tạo ra.
START TRANSACTION;

INSERT INTO `registration_gate` (`id`, `is_open`) VALUES (1, 0);

-- Đánh dấu các migration đã nằm trong schema này.
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
  (1, '0001_01_01_000000_create_users_table', 1),
  (2, '0001_01_01_000001_create_cache_table', 1),
  (3, '0001_01_01_000002_create_jobs_table', 1),
  (4, '2026_11_20_000001_create_students_and_lecturers_table', 1),
  (5, '2026_11_20_000002_create_courses_and_semesters_table', 1),
  (6, '2026_11_20_000003_create_sections_and_schedules_table', 1),
  (7, '2026_11_20_000004_create_enrollments_and_grades_table', 1),
  (8, '2026_11_20_000005_create_attendance_and_notifications_table', 1),
  (9, '2026_12_11_000001_add_unit_to_users_table', 1),
  (10, '2026_12_11_000002_make_profile_accounts_unique', 1),
  (11, '2026_12_12_000001_create_registration_gate_table', 1),
  (12, '2026_12_12_000002_create_admin_activities_table', 1),
  (13, '2026_12_14_000001_add_tuition_and_academic_calendar', 1),
  (14, '2026_12_14_000002_add_manual_review_to_payments', 1),
  (15, '2026_12_14_175158_add_portal_history', 1),
  (16, '2026_12_15_000001_create_rbac_permissions_tables', 1);

COMMIT;
