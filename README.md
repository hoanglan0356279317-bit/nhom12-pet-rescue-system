# Hệ thống quản lý cứu hộ và kết nối mái ấm mới cho thú cưng

Đồ án môn **Phát triển ứng dụng Web với PHP & Laravel** · Nhóm 12

Ứng dụng web số hóa quy trình cứu hộ động vật: từ tiếp nhận tin báo, theo dõi hồ sơ y tế từng cá thể, quản lý mạng lưới mái ấm cho đến điều phối nhận nuôi. Hệ thống xây dựng theo mô hình MVC/OOP trên Laravel 12, có tích hợp thanh toán VNPay và nhận diện tình trạng thú cưng qua ảnh bằng Groq Vision.

## Tổng quan các phân hệ

| # | Phân hệ | Chức năng chính |
| :-: | :--- | :--- |
| 1 | Tiếp nhận & điều phối ca cứu hộ | Nhận tin báo khẩn cấp kèm vị trí, mô tả, ảnh thực tế; AI phân tích ảnh; tự ghi nhận chi phí cứu hộ vào hồ sơ cá thể |
| 2 | Hồ sơ thú cưng & hộ chiếu sức khỏe | Hồ sơ chi tiết, lịch sử tiêm chủng và điều trị, tự cập nhật trạng thái sẵn sàng nhận nuôi |
| 3 | Mạng lưới mái ấm | Danh sách trạm cứu hộ liên kết, sức chứa, tình trạng tiếp nhận tại từng cơ sở |
| 4 | Tình nguyện viên & nguồn lực | Điều phối tình nguyện viên cho ca cứu hộ và chăm sóc tại trạm; gây quỹ theo chiến dịch qua VNPay |
| 5 | Nhận nuôi | Khảo sát điều kiện nuôi, đặt lịch gặp thú cưng qua email, bàn giao |

## Một số điểm kỹ thuật

**Phân tích ảnh bằng AI.** Ảnh người báo tải lên được gửi tới Groq Vision API để gợi ý giống loài, đặc điểm và đánh giá sơ bộ sức khỏe, giúp người điều phối có thông tin ban đầu.

**Mã định danh UUID.** Hồ sơ thú cưng dùng UUID thay cho ID tăng dần để không lộ quy mô dữ liệu.

**Gây quỹ qua VNPay.** Mỗi chiến dịch cứu hộ có tiến độ ủng hộ riêng. Tiến độ chỉ được cập nhật sau khi hệ thống xác thực chữ ký `HMAC-SHA512` từ VNPay.

**Khảo sát động.** Bộ câu hỏi đánh giá điều kiện nuôi dưỡng lưu theo cấu trúc dữ liệu linh hoạt, không cố định cột.

**Quy trình nhận nuôi:**

1. Người đăng ký trả lời khảo sát.
2. Quản trị viên duyệt sơ bộ.
3. Hệ thống gửi email kèm đường dẫn để người nhận nuôi chọn khung giờ (`Interview Slots`) đến gặp thú cưng.
4. Khi bàn giao thành công, `DB::transaction` cập nhật trạng thái thú cưng và đóng các đơn đăng ký trùng lặp trong cùng một giao dịch, tránh dữ liệu lệch.

## Công nghệ

| Thành phần | Công nghệ |
| :--- | :--- |
| Backend | PHP 8.2+, Laravel 12, Eloquent ORM |
| Frontend | Blade, Tailwind CSS v4, Alpine.js, Vite |
| Cơ sở dữ liệu | MySQL |
| Phân quyền & bảo mật | `spatie/laravel-permission` (RBAC), Bcrypt, Rate Limiting, CSRF |
| Tích hợp | VNPay Sandbox API, Groq AI Vision API, Laravel Mail (SMTP) |

## Cài đặt môi trường local

```bash
# 1. Cài thư viện PHP và frontend
composer install
npm install
npm run build

# 2. Tạo file môi trường và khóa ứng dụng
cp .env.example .env
php artisan key:generate

# 3. Tạo database 'pet_rescue_nhom12' trong MySQL (phpMyAdmin),
#    khai báo kết nối trong .env, rồi chạy migration
php artisan migrate --seed

# 4. Chạy server phát triển
php artisan serve
```

## Thành viên Nhóm 12

| STT | Họ và tên | Vai trò |
| :-: | :--- | :--- |
| 1 | Hoàng Nguyên Lân | Trưởng nhóm kỹ thuật, dựng khung MVC, quản lý GitHub, review code |
| 2 | Ngọc | Phân tích nghiệp vụ, phát triển phân hệ chức năng |
| 3 | Thu | Phân tích nghiệp vụ, phát triển phân hệ chức năng |
| 4 | Châu | Đặc tả yêu cầu (SRS), quy trình nghiệp vụ, kiểm thử |
| 5 | Hằng | Đặc tả yêu cầu (SRS), thiết kế giao diện, kiểm thử |