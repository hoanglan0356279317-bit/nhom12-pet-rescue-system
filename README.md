# Hệ thống quản lý cứu hộ và kết nối mái ấm mới cho thú cưng

Đồ án môn **Phát triển ứng dụng Web với PHP & Laravel** · Nhóm 12

Ứng dụng web số hóa quy trình cứu hộ thú cưng: tiếp nhận tin báo, theo dõi hồ sơ và sổ sức khỏe từng cá thể, điều phối mái ấm tạm và tình nguyện viên, xét duyệt nhận nuôi, nhận quyên góp theo chiến dịch. Xây dựng theo mô hình MVC trên Laravel 12.

## Các phân hệ

| Mã | Phân hệ | Chức năng chính | Phụ trách |
| :-: | :--- | :--- | :--- |
| P0 | Nền tảng và quyên góp | Tài khoản, phân quyền theo vai trò; quyên góp theo chiến dịch qua VNPay | Hoàng Nguyên Lân |
| P1 | Tiếp nhận và điều phối ca cứu hộ | Phiếu báo tin, xác minh, phân mức khẩn cấp, phân công, nhật ký xử lý | Trần Như Yến Ngọc |
| P2 | Hồ sơ thú cưng và sổ sức khỏe | Hồ sơ cá thể, khám, tiêm phòng, điều trị, dòng thời gian, công bố sẵn sàng nhận nuôi | Tạ Thúy Hằng |
| P3 | Mái ấm tạm, tình nguyện viên và thông báo | Hồ sơ và sức chứa mái ấm, bàn giao; nhiệm vụ tình nguyện viên; thông báo dùng chung | Đinh Thị Minh Châu |
| P5 | Nhận nuôi | Khảo sát điều kiện nuôi, duyệt sơ bộ, chọn khung giờ phỏng vấn, chốt nhận nuôi, theo dõi sau nhận nuôi | Nguyễn Thị Thu |

Danh mục yêu cầu (FR/NFR) và bảng trạng thái dùng chung nằm trong thư mục `docs/`. Mọi mã trạng thái trong migration phải khớp bảng đó.

## Một số điểm kỹ thuật

**Mã nghiệp vụ dễ đọc.** Mỗi bảng chính có cột `code` duy nhất (ví dụ `CH0001`, `TC0001`, `DN0001`), tự sinh từ `id` sau khi lưu nên không trùng. Khóa chính vẫn là `id` tự tăng.

**Chống nhận nuôi trùng.** Khi nhận đơn và khi chốt nhận nuôi, hệ thống khóa dòng thú cưng (`lockForUpdate`) và kiểm tra lại trạng thái trong `DB::transaction`.

**Quyên góp qua VNPay.** Mỗi chiến dịch có tiến độ riêng. Tiến độ chỉ được cộng sau khi xác thực chữ ký `HMAC-SHA512`, đúng số tiền, và giao dịch còn ở trạng thái `dang_cho`.

**Khảo sát điều kiện nuôi.** Câu trả lời lưu trong một cột JSON của đơn nhận nuôi.

**Quy trình nhận nuôi:**

1. Người đăng ký gửi đơn kèm khảo sát.
2. Nhân viên duyệt sơ bộ hoặc từ chối (bắt buộc ghi lý do).
3. Hệ thống gửi email kèm đường dẫn để người đăng ký chọn khung giờ phỏng vấn.
4. Phỏng vấn đạt: thú cưng chuyển sang `da_nhan_nuoi`, các đơn khác của cùng thú cưng tự chuyển `tu_choi`, tất cả trong một transaction.

**Mở rộng (làm nếu còn thời gian).** Phân tích ảnh người báo tin bằng AI để gợi ý giống loài và tình trạng sơ bộ.

## Công nghệ

| Thành phần | Công nghệ |
| :--- | :--- |
| Backend | PHP 8.2+, Laravel 12, Eloquent ORM |
| Frontend | Blade, Tailwind CSS v4, Alpine.js, Vite |
| Cơ sở dữ liệu | MySQL |
| Phân quyền và bảo mật | `spatie/laravel-permission` (RBAC), Bcrypt, Rate Limiting, CSRF |
| Tích hợp | VNPay Sandbox, Laravel Mail (SMTP) |

## Cài đặt môi trường local

```bash
composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate

# Tạo database 'pet_rescue_nhom12' trong MySQL, khai báo trong .env
php artisan migrate --seed

php artisan serve
```

## Quy ước làm việc nhóm

- Nhánh: `main` (ổn định), `develop` (tích hợp), `feature/p0-...`, `feature/p1-...`.
- Không commit trực tiếp lên `main`. Gộp bằng Pull Request, Lân duyệt.
- Commit theo dạng `feat:`, `fix:`, `docs:`.
- Mỗi thành viên tự code, tự viết đặc tả ca sử dụng, bảng dữ liệu và kiểm thử cho phân hệ của mình.

## Thành viên Nhóm 12

| STT | Họ và tên | Phân hệ |
| :-: | :--- | :--- |
| 1 | Hoàng Nguyên Lân | P0, trưởng nhóm kỹ thuật, quản lý GitHub, duyệt Pull Request |
| 2 | Trần Như Yến Ngọc | P1 |
| 3 | Tạ Thúy Hằng | P2 |
| 4 | Đinh Thị Minh Châu | P3 |
| 5 | Nguyễn Thị Thu | P5 |
