# Quy tắc dự án Pet Rescue & Shelter Connection (Nhóm 12)
1. Stack: Laravel 12, PHP 8.2, Tailwind CSS v4, MySQL, Spatie Laravel Permission. Toàn bộ giao diện, validate và thông báo lỗi dùng tiếng Việt.
2. Nguồn sự thật duy nhất: Trước khi tạo bảng, controller hoặc trạng thái mới, BẮT BUỘC đọc `docs/FR_NFR_Nhom12.md` và tuân thủ tuyệt đối tên cột, mã yêu cầu (`FR-P0-01`...) và Bảng trạng thái dùng chung trong tệp đó.
3. Mọi thực thể chính dùng trait `App\Models\Concerns\HasCode` để tự sinh mã (`ND0001`, `CD0001`...). Không xóa hoặc sửa các migration P0 đã tạo (`users`, `donation_campaigns`, `donations`, `permission_tables`).
4. Tận dụng các View Component hiện có (`AppLayout`, `AdminLayout`, `GuestLayout`). Xóa bỏ tệp thừa `app/Notifications/NewAdoptionApplication.php`.
5. Vùng tham khảo `_ref_petjam/` (nếu có): Chỉ được tham khảo cách tổ chức Blade/Tailwind CSS và luồng kỹ thuật VNPay; TUYỆT ĐỐI KHÔNG copy tên bảng, tên cột hay giá trị trạng thái cũ của PetJam.