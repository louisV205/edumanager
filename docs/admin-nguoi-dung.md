# Admin · Quản lý người dùng

Màn đã duyệt ở /admin/nguoi-dung dùng API JSON và phiên đăng nhập Laravel. Tài khoản quản trị cần đang hoạt động. Các màn Học kỳ, Danh sách lớp học phần và Thông báo nằm ngoài thay đổi này.

## Request đi qua đâu?

1. Trình duyệt gửi phương thức HTTP, dữ liệu JSON, cookie phiên và mã CSRF ở header **X-CSRF-TOKEN** cho thao tác ghi. Middleware web của Laravel đọc phiên và kiểm tra yêu cầu ghi theo nguồn trình duyệt hoặc mã CSRF.
2. Middleware **auth** lấy người dùng từ phiên. **EnsureAdmin** kiểm tra vai trò admin và trạng thái hoạt động trước khi controller xử lý tài khoản.
3. **SaveUserRequest** kiểm tra tên đăng nhập, email, vai trò, trạng thái và yêu cầu mật khẩu. **UserController** kiểm tra điều kiện nghiệp vụ và lưu qua Eloquent trong transaction. Sau khi ghi thành công, log ghi tên route, mã quản trị viên và mã tài khoản.
4. API trả mã HTTP và thông báo. Giao diện đóng hộp thoại, báo thành công và tải lại bảng sau khi API xác nhận. Với lỗi kiểm tra dữ liệu, hộp thoại hiển thị lỗi để người dùng sửa.

## API

Tiền tố là **/api/admin/nguoi-dung**. Khi gọi API, gửi **Accept: application/json**.

| Phương thức | Đường dẫn sau tiền tố | Dữ liệu gửi | Kết quả |
| --- | --- | --- | --- |
| GET | / | Tùy chọn q, role, is_active, page | 200, danh sách và thông tin phân trang, 10 bản ghi mỗi trang |
| GET | /{id} | ID tài khoản | 200, chi tiết tài khoản |
| POST | / | username, name, email, role, is_active, password, unit tùy chọn | 201, tài khoản vừa tạo |
| PATCH | /{id} | username, name, email, role, is_active, unit hoặc password tùy chọn | 200, tài khoản sau cập nhật |
| PATCH | /{id}/trang-thai | is_active | 200, trạng thái mới |
| PATCH | /{id}/mat-khau | password | 200, thông báo đã đặt lại |
| DELETE | /{id} | ID tài khoản | 200, thông báo đã xóa |

Giá trị role là **admin**, **giang_vien**, hoặc **sinh_vien**. Trường is_active là boolean trong JSON và **1 / 0** trong bộ lọc URL. Tên đăng nhập chỉ nhận chữ cái không dấu, số, gạch ngang hoặc gạch dưới. Mật khẩu có tối thiểu 8 ký tự với cả chữ và số, được băm trước khi lưu. Phản hồi API không có mật khẩu, mã băm hay mã ghi nhớ phiên.

## Kết quả mong muốn

- **401** khi chưa đăng nhập, **403** khi phiên không thuộc Admin đang hoạt động, **419** khi yêu cầu ghi không được xác minh cùng nguồn và thiếu mã CSRF hợp lệ.
- **404** khi tài khoản không tồn tại. **422** khi dữ liệu sai định dạng, trùng, hoặc thao tác vi phạm điều kiện nghiệp vụ.
- Admin không thể tự khóa, tự đổi vai trò hay tự xóa. Tài khoản đã liên kết hồ sơ không được đổi vai trò hoặc xóa. Tài khoản có dữ liệu thông báo liên quan có thể khóa để giữ lịch sử.
- Đổi vai trò, khóa hoặc đổi mật khẩu sẽ hủy mã ghi nhớ phiên và các phiên khác của tài khoản khi dùng trình lưu phiên database.

## Tệp đầu mối

- Middleware phân quyền trong **app/Http/Middleware/EnsureAdmin.php**.
- Kiểm tra dữ liệu tạo và sửa trong **app/Http/Requests/Admin/SaveUserRequest.php**.
- API, transaction và ghi log trong **app/Http/Controllers/Admin/UserController.php**.
- Route trong **routes/web.php**. Giao diện tiếp tục dùng **resources/views/admin/catalog-preview.blade.php** và **public/js/admin-preview.js**.
