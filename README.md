# EduManager

Cổng quản lý đào tạo đại học theo tín chỉ dành cho **Phòng Đào tạo, giảng viên và sinh viên**.

| Bạn muốn | Bắt đầu từ |
|---|---|
| Cài trên Windows lần đầu | [Cài đặt bằng XAMPP](#8-hướng-dẫn-cài-đặt-bằng-xampp) |
| Nạp dữ liệu mẫu | [Import database](#10-hướng-dẫn-import-database) |
| Đăng nhập và trình diễn | [Tài khoản dùng thử](#12-tài-khoản-dùng-thử) |
| Kiểm tra sau khi sửa mã | [Chạy kiểm thử](#13-hướng-dẫn-chạy-kiểm-thử) |

## 1. Giới thiệu dự án EduManager

EduManager kết nối các bước mở lớp, đăng ký học phần, xếp lịch, nhập điểm và theo dõi học phí. Mỗi lớp học phần gắn với một môn học và một học kỳ. Khi sinh viên đăng ký thành công, giảng viên có thể thấy sinh viên trong danh sách lớp và sinh viên có thể xem lịch học cá nhân.

Hướng dẫn này dành cho môi trường phát triển trên Windows. XAMPP cung cấp dịch vụ cơ sở dữ liệu, còn Laravel Artisan phục vụ website tại [http://127.0.0.1:8000](http://127.0.0.1:8000).

## 3. Các chức năng chính

| Vai trò | Chức năng |
|---|---|
| Phòng Đào tạo | Quản lý tài khoản, hồ sơ, môn học, học kỳ và lớp học phần. Phân công giảng viên, mở đợt đăng ký, xếp lịch, xử lý nguyện vọng, đối soát học phí và phát hành thông báo. |
| Giảng viên | Xem lớp phụ trách, danh sách sinh viên và lịch dạy. Đề nghị đổi lịch, nhập điểm thành phần, lưu nháp, hoàn tất và công bố điểm. |
| Sinh viên | Đăng ký hoặc hủy học phần, gửi nguyện vọng học lại hoặc cải thiện, xem thời khóa biểu, kết quả và học phí, báo đã chuyển khoản. |
| Dùng chung | Đăng nhập bằng tên tài khoản hoặc email, đổi mật khẩu và khôi phục mật khẩu bằng mã OTP. |

Quyền thao tác còn phụ thuộc vào trạng thái tài khoản, hồ sơ liên kết và quyền được cấp. Khoản chuyển tiền do sinh viên khai báo cần được Phòng Đào tạo xác nhận.

## 4. Công nghệ sử dụng

| Thành phần | Công nghệ |
|---|---|
| Ứng dụng | PHP 8.3, Laravel 13, Eloquent ORM |
| Giao diện | Blade, CSS, JavaScript, Vite và Tailwind CSS |
| Cơ sở dữ liệu | MySQL 8.0 hoặc MariaDB 10.4.32 trên XAMPP đã thử nghiệm |
| Quản lý thư viện | Composer 2, npm cho quy trình build frontend |
| Kiểm thử | PHPUnit 12, SQLite trong bộ nhớ và cơ sở dữ liệu MySQL/MariaDB riêng |

Phiên bản thư viện PHP được cố định trong [composer.lock](composer.lock). Các gói frontend được khai báo trong [package.json](package.json).

## 5. Kiến trúc hệ thống

Ứng dụng dùng mô hình MVC. Middleware kiểm tra phiên đăng nhập và quyền truy cập. Controller tiếp nhận yêu cầu, gọi dịch vụ nghiệp vụ và trả về trang Blade, JSON hoặc tệp tải xuống.

```mermaid
flowchart LR
    A[Trình duyệt] --> B[Route và Middleware]
    B --> C[Controller]
    C --> D[Service]
    D --> E[Eloquent / SQL]
    C --> E
    E <--> F[(MySQL / MariaDB)]
    C --> G[Blade / JSON / CSV]
    G --> A
```

Ví dụ, khi sinh viên chọn lớp, [HocPhanController](app/Http/Controllers/SinhVien/HocPhanController.php) lấy hồ sơ từ tài khoản đăng nhập. [DangKyHocPhanService](app/Services/DangKyHocPhanService.php) kiểm tra đợt đăng ký, môn tiên quyết, lịch học, tín chỉ và sức chứa. Việc ghi đăng ký và cập nhật sĩ số nằm trong cùng một giao dịch.

## 6. Cấu trúc thư mục

| Đường dẫn | Nội dung |
|---|---|
| [app/Http](app/Http) | Controller, middleware và quy tắc kiểm tra biểu mẫu |
| [app/Models](app/Models) | Mô hình dữ liệu và quan hệ Eloquent |
| [app/Services](app/Services) | Đăng ký, xếp lịch, điểm, kết quả học tập, học phí và phân quyền |
| [config](config) | Cấu hình ứng dụng, cơ sở dữ liệu, thư, phiên và hàng đợi |
| [database](database) | Bản SQL chính thức, migration, seeder và factory |
| [public](public) | Điểm vào của website, CSS và JavaScript |
| [resources/views](resources/views) | Giao diện Blade theo từng vai trò |
| [routes/web.php](routes/web.php) | Đường dẫn web và các API sử dụng phiên đăng nhập |
| [tests](tests) | Kiểm thử chức năng và kiểm thử đơn vị |

## 7. Yêu cầu môi trường

- Windows, PowerShell, XAMPP và Composer 2.
- PHP CLI 8.3 với `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `dom` và `xml`. Cần thêm `pdo_sqlite` cho bộ kiểm thử mặc định.
- Tài khoản cơ sở dữ liệu có quyền tạo bảng, view, trigger và stored procedure trên database thử nghiệm.
- Node.js và npm chỉ cần khi chạy Vite hoặc build lại tài nguyên frontend. Các trang Blade hiện sử dụng trực tiếp CSS và JavaScript trong `public/`.

Kiểm tra PHP mà terminal đang sử dụng. Phiên bản này có thể khác PHP đi kèm XAMPP.

```powershell
Get-Command php
php -v
php --ini
php -m
composer --version
```

## 8. Hướng dẫn cài đặt bằng XAMPP

### 8.1. Chuẩn bị mã nguồn

1. Mở XAMPP Control Panel và bật **MySQL**. Khi dùng Artisan, bạn chỉ cần bật thêm Apache nếu muốn truy cập phpMyAdmin.
2. Giải nén bộ mã nguồn vào `D:\xampp\htdocs\edumanager` hoặc dùng thư mục dự án hiện có.
3. Mở PowerShell tại thư mục chứa `artisan` và `composer.lock`. Điều chỉnh đường dẫn nếu XAMPP nằm ở ổ khác.

```powershell
Set-Location D:\xampp\htdocs\edumanager
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
composer check-platform-reqs
```

### 8.2. Cấu hình Laravel

Mở `.env` và đối chiếu các giá trị sau với máy của bạn. Ví dụ này dùng XAMPP cục bộ với tài khoản `root` chưa đặt mật khẩu. Nếu máy đã có mật khẩu, nhập giá trị thật trong `.env` trên máy đó.

```dotenv
APP_NAME=EduManager
APP_ENV=local
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Ho_Chi_Minh

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edumanager_db_final
DB_USERNAME=root
DB_PASSWORD=
DB_TIMEZONE=+07:00

SESSION_DRIVER=database
SESSION_COOKIE=edumanager_dev_session
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

Chỉ chạy lệnh sau nếu `APP_KEY` đang trống. Giữ nguyên khóa của bản cài đang sử dụng.

```powershell
php artisan key:generate --no-interaction
```

Không đưa `.env`, mật khẩu, OTP hoặc nhật ký ứng dụng lên Git. Các biến `DOCKER_*` có thể để trống khi chạy bằng Artisan.

### 8.3. Khởi động website

**Hoàn thành [mục 10](#10-hướng-dẫn-import-database) trước khi mở website lần đầu.** Nếu database đã được nhập trước đó, bỏ qua bước nhập và chạy trực tiếp các lệnh sau.

```powershell
php artisan config:clear --no-interaction
php artisan config:show database.connections.mysql.database --no-interaction
php artisan migrate:status --no-interaction
php artisan serve --host=127.0.0.1 --port=8000 --no-interaction
```

Kiểm tra tên database là `edumanager_db_final`, sau đó mở [trang đăng nhập](http://127.0.0.1:8000/login). Giữ terminal mở trong lúc dùng website. Nhấn `Ctrl+C` để dừng máy chủ.

Nếu cần xử lý tác vụ nền, mở terminal thứ hai tại thư mục dự án và chạy `php artisan queue:work --no-interaction`. Luồng gửi OTP hiện tại chạy trực tiếp.

## 10. Hướng dẫn import database

Dùng [database/edumanager_db_Final.sql](database/edumanager_db_Final.sql) để khởi tạo dữ liệu demo. Bản SQL có cả cấu trúc, dữ liệu, lịch sử migration, view, trigger và stored procedure.

> **Chỉ nhập vào database mới.** File SQL có lệnh xóa và tạo lại bảng. Nếu database đã tồn tại, dừng lại và kiểm tra dữ liệu trước khi tiếp tục. Không chạy thêm `migrate:fresh`, `db:seed` hoặc `migrate --seed` trên bản vừa nhập.

Tại thư mục dự án, nhập bằng trình khách MySQL của XAMPP để xử lý các khối `DELIMITER`. Nếu tài khoản có mật khẩu, đặt `$dbArgs = @('-uroot', '-p')` để nhập mật khẩu khi được hỏi.

```powershell
$mysql = 'D:\xampp\mysql\bin\mysql.exe'
$dbArgs = @('-uroot')
if (-not (Test-Path 'database/edumanager_db_Final.sql')) { throw 'Thiếu file SQL chính thức.' }

& $mysql @dbArgs -e 'CREATE DATABASE edumanager_db_final CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
if ($LASTEXITCODE -eq 0) {
    & $mysql @dbArgs --default-character-set=utf8mb4 edumanager_db_final -e 'source database/edumanager_db_Final.sql'
    if ($LASTEXITCODE -ne 0) { throw 'Nhập SQL thất bại. Kiểm tra lỗi trước khi tiếp tục.' }
} else {
    throw 'Không tạo được database mới. Đã dừng để tránh nhập đè.'
}
```

Kiểm tra sau khi nhập trong cùng cửa sổ PowerShell.

```powershell
& $mysql @dbArgs edumanager_db_final -e 'SELECT table_type, COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() GROUP BY table_type; SELECT role, COUNT(*) FROM users GROUP BY role;'
```

Bản mẫu ban đầu có **38 bảng, 6 view và 30 tài khoản** gồm 2 quản trị viên, 8 giảng viên và 20 sinh viên. Quay lại [mục 8.3](#83-khởi-động-website) để chạy ứng dụng.

## 12. Tài khoản dùng thử

Các tên đăng nhập dưới đây thuộc bản SQL chính thức. Dữ liệu tạo bằng seeder có thể sử dụng tên đăng nhập và mật khẩu khác.

| Vai trò | Tên đăng nhập | Trang sau khi đăng nhập |
|---|---|---|
| Phòng Đào tạo | `admin` | [/admin](http://127.0.0.1:8000/admin) |
| Giảng viên | `gv01` | [/giang-vien/dashboard](http://127.0.0.1:8000/giang-vien/dashboard) |
| Sinh viên | `sv01` | [/sinhvien/dashboard](http://127.0.0.1:8000/sinhvien/dashboard) |

Bản SQL dùng dữ liệu mẫu và mật khẩu ngẫu nhiên không lưu lại. Sau lần import đầu tiên, chọn **Quên mật khẩu** để đặt mật khẩu riêng trên máy của bạn. Không import đè lên database đang sử dụng.

1. Nhập email mẫu tương ứng với vai trò, gồm `admin@example.test`, `gv01@example.test` hoặc `sv01@example.test`.
2. Với `MAIL_MAILER=log`, gửi yêu cầu rồi xem mã OTP trong `storage/logs/laravel.log`. Với Docker Compose, xem OTP trong [Mailpit](http://127.0.0.1:8025). Các địa chỉ mẫu không nhận thư qua SMTP bên ngoài.
3. Nhập mã 6 chữ số trong vòng 10 phút. Đặt mật khẩu mới có ít nhất 8 ký tự, gồm chữ và số.
4. Đăng nhập lại và kiểm tra đúng vai trò. Không chia sẻ nhật ký chứa mã xác minh.

## 13. Hướng dẫn chạy kiểm thử

[phpunit.xml](phpunit.xml) mặc định sử dụng SQLite trong bộ nhớ. Để tránh biến môi trường từ phiên làm việc khác trỏ tới database demo, mở một terminal PowerShell riêng và chạy tại thư mục dự án.

```powershell
php artisan config:clear --no-interaction
$env:APP_ENV = 'testing'
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = ':memory:'
$env:DB_URL = ''
php vendor/bin/phpunit --do-not-cache-result
```

Chạy riêng nhóm xác thực bằng `php vendor/bin/phpunit --filter AuthenticationTest`. Đóng terminal kiểm thử khi hoàn tất để các biến trên không ảnh hưởng đến lần chạy Artisan sau.

Sáu ca thuộc `AcademicCalendarTest` và `TuitionTest` cần tính năng riêng của MySQL. Để chạy đủ bộ, tạo database **trống, chỉ dùng cho kiểm thử** và dùng tài khoản chỉ có quyền trên database đó. Trong terminal kiểm thử, giữ `APP_ENV=testing`, đặt `DB_CONNECTION=mysql`, `DB_DATABASE=edumanager_test`, cấu hình thông tin kết nối riêng và chạy lại PHPUnit.

> Bộ kiểm thử có thể tạo lại toàn bộ bảng. Tuyệt đối không trỏ PHPUnit vào `edumanager_db_final` hoặc database chứa dữ liệu cần giữ.

## 14. Hướng dẫn sử dụng cơ bản

Để trình diễn luồng liên thông, chọn một học kỳ và ghi lại cùng một mã lớp học phần cho cả ba vai trò. Đăng xuất trước khi đổi tài khoản hoặc dùng các hồ sơ trình duyệt riêng.

| Bước | Người thao tác | Thao tác và kết quả cần kiểm tra |
|---|---|---|
| 1 | Phòng Đào tạo | Chọn học kỳ, mở lớp, phân công giảng viên và xếp lịch. Kiểm tra cổng đăng ký và thời gian hiệu lực của đợt theo giờ Việt Nam. |
| 2 | Sinh viên | Chọn lớp đủ điều kiện và đăng ký. Kiểm tra lớp xuất hiện trong thời khóa biểu. Thử đăng ký lại để kiểm tra hệ thống từ chối lượt trùng. |
| 3 | Giảng viên | Mở lớp phụ trách và kiểm tra danh sách. Nhập điểm chuyên cần, giữa kỳ và cuối kỳ. Lưu nháp trước khi hoàn tất. |
| 4 | Giảng viên | Khi cả lớp đã đủ điểm, kiểm tra lại rồi chọn **Công bố và khóa điểm**. Chỉ thực hiện trên lớp thử vì sau đó bảng điểm bị khóa. |
| 5 | Sinh viên | Mở **Kết quả học tập**, chọn đúng học kỳ và đối chiếu điểm đã công bố. |
| 6 | Phòng Đào tạo và sinh viên | Sau khi kết thúc đợt đăng ký, chốt phiếu học phí. Sinh viên báo chuyển khoản giả lập, Phòng Đào tạo xác nhận và sinh viên kiểm tra số dư. |

Nếu không tìm thấy lớp khi demo, hãy kiểm tra học kỳ, ngày mở đợt, trạng thái lớp, sĩ số và điều kiện tiên quyết. Các mốc thời gian trong dữ liệu mẫu có thể đã qua.
