Nhóm 12 - Danh mục FR/NFR và Bảng trạng thái dùng chung
Đề tài: Website quản lý cứu hộ và kết nối mái ấm mới cho thú cưng (Laravel + MySQL)
Tài liệu này là "nguồn sự thật" chung cho 5 phân hệ. Mọi đặc tả, bảng dữ liệu, code và kiểm thử đều gắn vào mã FR/NFR bên dưới. Không tự đổi tên trạng thái hoặc mã yêu cầu; cần đổi thì báo trưởng nhóm để sửa tại đây.
I. Phân hệ và người phụ trách
Mã	Phân hệ	Phụ trách
P0	Nền tảng: tài khoản, phân quyền; quyên góp qua cổng thanh toán	Lân
P1	Tiếp nhận và điều phối ca cứu hộ	Yến Ngọc
P2	Hồ sơ thú cưng và sổ sức khỏe	Thúy Hằng
P3	Mái ấm tạm, tình nguyện viên và thông báo dùng chung	Minh Châu
P5	Kết nối mái ấm mới và nhận nuôi	Thu
II. Vai trò người dùng
Vai trò	Quyền chính
Khách	Xem thú cưng sẵn sàng nhận nuôi, báo tin cứu hộ, ủng hộ
Người dùng (user)	Như khách + đăng ký nhận nuôi, đăng ký tình nguyện viên, xem lịch sử của mình
Tình nguyện viên	Nhận và cập nhật nhiệm vụ được giao
Nhân viên (staff)	Xác minh ca cứu hộ, cập nhật hồ sơ thú cưng và sức khỏe, xét duyệt đơn nhận nuôi
Quản trị viên (admin)	Toàn quyền, quản lý tài khoản, phân quyền, chiến dịch, báo cáo
III. Yêu cầu chức năng (FR)
P0 – Nền tảng
Mã	Yêu cầu	Ưu tiên
FR-P0-01	Đăng ký, đăng nhập, đăng xuất, quên và đặt lại mật khẩu	Cao
FR-P0-02	Phân quyền theo vai trò bằng Middleware/Policy; chặn truy cập trái quyền (403)	Cao
FR-P0-03	Admin tạo, khóa/mở khóa tài khoản và gán vai trò	Cao
FR-P0-04	Thông báo trong hệ thống khi có sự kiện (ca khẩn mới, được giao nhiệm vụ, đơn nhận nuôi đổi trạng thái). Do P3 xây dựng, các phân hệ khác gọi dùng.	Trung bình
FR-P0-05	Ủng hộ qua cổng thanh toán (VNPay Sandbox), có chế độ ẩn danh	Cao
FR-P0-06	Xử lý kết quả thanh toán (IPN), kiểm tra chữ ký và số tiền, chống cộng tiền hai lần	Cao
FR-P0-07	Admin quản lý chiến dịch gây quỹ (tạo, sửa, đóng) và xem, lọc giao dịch	Trung bình
P1 – Cứu hộ
Mã	Yêu cầu	Ưu tiên
FR-P1-01	Người báo tin gửi phiếu báo tin: vị trí, mô tả, ảnh, liên hệ	Cao
FR-P1-02	Nhân viên xác minh phiếu, phân mức độ khẩn cấp theo tiêu chí chung	Cao
FR-P1-03	Phân công đội cứu hộ hoặc tình nguyện viên cho ca	Cao
FR-P1-04	Người được giao cập nhật diễn biến và kết quả ca	Cao
FR-P1-05	Ca cứu hộ thành công tạo hồ sơ thú cưng liên kết (gọi sang P2)	Cao
FR-P1-06	Nhật ký xử lý: ai làm gì, lúc nào, trên từng ca	Trung bình
FR-P1-07	Danh sách ca có lọc theo trạng thái, mức khẩn cấp, thời gian; tìm kiếm	Trung bình
FR-P1-08	(Mở rộng) Gợi ý giống loài và tình trạng sơ bộ từ ảnh người báo tin bằng AI	Thấp
P2 – Hồ sơ thú cưng và sổ sức khỏe
Mã	Yêu cầu	Ưu tiên
FR-P2-01	Thêm, sửa, xem, tìm kiếm, lọc hồ sơ thú cưng; upload ảnh (kiểm loại, dung lượng)	Cao
FR-P2-02	Ghi nhận khám bệnh, tiêm phòng, điều trị theo thời gian (sổ sức khỏe)	Cao
FR-P2-03	Nhắc lịch tiêm nhắc lại và tái khám	Trung bình
FR-P2-04	Dòng thời gian tổng hợp: cứu hộ, y tế, mái ấm, nhận nuôi	Trung bình
FR-P2-05	Công bố "sẵn sàng nhận nuôi" chỉ khi đủ điều kiện sức khỏe	Cao
FR-P2-06	Chặn sửa/xóa hồ sơ đang có đơn xử lý hoặc đã nhận nuôi	Cao
P3 – Mái ấm tạm và tình nguyện viên
Mã	Yêu cầu	Ưu tiên
FR-P3-01	Đăng ký và duyệt hồ sơ mái ấm tạm (khu vực, loài nhận, điều kiện)	Cao
FR-P3-02	Khai báo và cập nhật sức chứa; tự trừ/cộng khi nhận hoặc trả thú cưng	Cao
FR-P3-03	Tìm mái ấm phù hợp theo loài, khu vực, chỗ trống	Trung bình
FR-P3-04	Đề nghị và xác nhận bàn giao giữa trung tâm và mái ấm	Cao
FR-P3-05	Đăng ký tình nguyện viên: kỹ năng, phương tiện, khu vực, thời gian rảnh	Cao
FR-P3-06	Tạo nhiệm vụ, tình nguyện viên nhận nhiệm vụ, xác nhận hoàn thành	Cao
FR-P3-07	Lưu lịch sử đóng góp của từng tình nguyện viên	Thấp
P5 – Nhận nuôi
Mã	Yêu cầu	Ưu tiên
FR-P5-01	Xem danh sách và chi tiết thú cưng sẵn sàng nhận nuôi; lọc loài, giới tính, tuổi	Cao
FR-P5-02	Gửi đơn nhận nuôi kèm khảo sát điều kiện nuôi (cần đăng nhập)	Cao
FR-P5-03	Chặn đơn trùng và chặn nhận khi thú cưng không còn sẵn sàng (khóa dòng, kiểm tra trạng thái trước khi lưu)	Cao
FR-P5-04	Xem trạng thái đơn của mình; hủy đơn khi chưa duyệt	Cao
FR-P5-05	Nhân viên duyệt sơ bộ hoặc từ chối (bắt buộc ghi lý do)	Cao
FR-P5-06	Nhân viên tạo khung giờ phỏng vấn; người dùng tự chọn khung còn chỗ	Cao
FR-P5-07	Ghi kết quả phỏng vấn; đạt thì chốt nhận nuôi và tự hủy các đơn khác của cùng thú cưng	Cao
FR-P5-08	Gửi email theo từng mốc trạng thái	Trung bình
FR-P5-09	Theo dõi sau nhận nuôi: lịch nhắc và phiếu cập nhật	Trung bình
IV. Yêu cầu phi chức năng (NFR)
Mã	Nhóm	Yêu cầu
NFR-01	Bảo mật	Mật khẩu hash mặc định của Laravel; CSRF (@csrf); escape {{ }} trong Blade; mass assignment qua $fillable
NFR-02	Bảo mật	Phân quyền bằng Middleware/Policy/Gate, không kiểm tra rải rác trong view
NFR-03	Bảo mật	Dùng Eloquent/Query Builder; SQL thô chỉ khi bắt buộc và phải có binding
NFR-04	Quyền riêng tư	Thông tin cá nhân người báo tin và người nhận nuôi chỉ hiện đúng vai trò được cấp
NFR-05	Dữ liệu	Validate bằng Form Request, thông báo lỗi tiếng Việt (thư mục lang)
NFR-06	Dữ liệu	Khóa ngoại và onDelete rõ ràng; ID không tồn tại trả 404 (findOrFail)
NFR-07	Dữ liệu	Thao tác nhiều bước ghi dữ liệu dùng DB::transaction
NFR-08	Upload	Kiểm loại và dung lượng ảnh, lưu bằng Storage; không chọn ảnh khi cập nhật thì giữ ảnh cũ
NFR-09	Giao diện	Responsive, dùng tốt trên điện thoại (người báo tin ở hiện trường)
NFR-10	Trải nghiệm	Sau POST thành công thì redirect kèm flash message; có phân trang; tìm kiếm rỗng có thông báo
NFR-11	Hiệu năng	Trang danh sách phản hồi dưới 3 giây với dữ liệu demo; tránh N+1 (eager loading)
NFR-12	Bảo trì	Theo mô hình MVC; tên bảng số nhiều, tên model số ít; bám đúng tên đã chốt trong repo
NFR-13	Demo	Mỗi phân hệ có Seeder/Factory dữ liệu mẫu và tài khoản demo
V. Bảng trạng thái dùng chung
Mã trạng thái (cột "Mã") dùng làm giá trị lưu trong CSDL, chữ thường, không dấu, gạch dưới. Khi bắt đầu code, đối chiếu một lần với migration trong repo; nếu lệch thì sửa tài liệu này hoặc migration trước khi ai đó dùng tiếp.
1. Ca cứu hộ (rescue_cases) – P1
Mã	Tên hiển thị	Ý nghĩa	Ai chuyển
moi_bao	Mới báo tin	Phiếu vừa được gửi, chưa xác minh	Hệ thống
da_xac_minh	Đã xác minh	Tin xác thực, đã gán mức khẩn cấp	Nhân viên
da_phan_cong	Đã phân công	Có người phụ trách ra hiện trường	Nhân viên
dang_xu_ly	Đang xử lý	Đang cứu hộ hoặc vận chuyển	Người được giao
hoan_thanh	Hoàn thành	Đã đưa thú cưng về nơi an toàn, đã tạo hồ sơ	Người được giao, nhân viên xác nhận
khong_xac_minh	Không xác minh được	Tin sai hoặc không tìm thấy	Nhân viên
da_huy	Đã hủy	Hủy theo yêu cầu hoặc trùng ca	Nhân viên
Luồng: moi_bao → da_xac_minh → da_phan_cong → dang_xu_ly → hoan_thanh. Từ moi_bao hoặc da_xac_minh có thể sang khong_xac_minh hoặc da_huy.
2. Thú cưng (pets) – P2
Mã	Tên hiển thị	Ý nghĩa	Ai chuyển
dang_dieu_tri	Đang điều trị	Đang khám chữa, chưa đủ điều kiện	Nhân viên
dang_cham_soc	Đang chăm sóc	Ổn định, đang phục hồi hoặc chờ tiêm	Nhân viên
san_sang	Sẵn sàng nhận nuôi	Đủ điều kiện sức khỏe, hiện trên trang nhận nuôi	Nhân viên
cho_phong_van	Đang chờ phỏng vấn	Đã có đơn vào giai đoạn phỏng vấn, tạm khóa	Hệ thống (từ P5)
da_nhan_nuoi	Đã nhận nuôi	Đã bàn giao cho chủ mới	Hệ thống (từ P5)
da_mat	Đã mất	Không qua khỏi	Nhân viên
Quy tắc: chỉ san_sang mới được nhận đơn mới. Phỏng vấn không thành thì cho_phong_van quay lại san_sang. Từ da_nhan_nuoi không sửa hoặc xóa hồ sơ, trừ admin.
3. Mái ấm tạm (shelters) – P3
Mã	Tên hiển thị	Ý nghĩa
cho_duyet	Chờ duyệt	Vừa đăng ký
hoat_dong	Đang hoạt động	Được duyệt, nhận thú cưng
tam_dung	Tạm dừng	Mái ấm tự báo hoặc đang đầy
bi_tu_choi	Bị từ chối	Không đạt điều kiện
4. Bàn giao mái ấm (shelter_transfers) – P3
Mã	Tên hiển thị	Ý nghĩa
de_nghi	Đã đề nghị	Trung tâm gửi đề nghị
da_xac_nhan	Đã xác nhận	Mái ấm đồng ý, đã hẹn bàn giao
da_ban_giao	Đã bàn giao	Thú cưng đã tới mái ấm, trừ sức chứa
tu_choi	Từ chối	Mái ấm không nhận
da_tra_ve	Đã trả về	Thú cưng được đưa lại trung tâm, cộng sức chứa
5. Nhiệm vụ tình nguyện viên (volunteer_tasks) – P3
Mã	Tên hiển thị	Ý nghĩa
dang_mo	Đang mở	Chưa ai nhận
da_nhan	Đã nhận	Có tình nguyện viên nhận
cho_xac_nhan	Chờ xác nhận	Tình nguyện viên báo xong, chờ nhân viên xác nhận
hoan_thanh	Hoàn thành	Được xác nhận, ghi vào lịch sử đóng góp
da_huy	Đã hủy	Nhiệm vụ không còn cần
6. Đơn nhận nuôi (adoption_applications) – P5
Mã	Tên hiển thị	Ý nghĩa	Ai chuyển
cho_duyet	Chờ duyệt	Vừa gửi đơn	Hệ thống
duyet_so_bo	Đã duyệt sơ bộ	Qua vòng hồ sơ, chờ chọn lịch phỏng vấn	Nhân viên
cho_phong_van	Chờ phỏng vấn	Đã chọn khung giờ	Người dùng
da_duyet	Đã duyệt	Phỏng vấn đạt, chốt nhận nuôi	Nhân viên
tu_choi	Từ chối	Bị từ chối, có lý do	Nhân viên hoặc hệ thống (khi thú cưng đã có chủ)
da_huy	Đã hủy	Người dùng hủy hoặc quá hạn xác nhận lịch	Người dùng hoặc hệ thống
Luồng: cho_duyet → duyet_so_bo → cho_phong_van → da_duyet. Người dùng chỉ hủy được ở cho_duyet và duyet_so_bo.
7. Khung giờ phỏng vấn (interview_slots) – P5
Mã	Tên hiển thị	Ý nghĩa
mo	Còn chỗ	Số đăng ký hiện tại nhỏ hơn tối đa
day	Đã đầy	Đủ số lượng, không cho chọn
huy	Đã hủy	Admin hủy; thông báo cho người đã đặt
8. Giao dịch ủng hộ (donations) – P0
Mã	Tên hiển thị	Ý nghĩa
dang_cho	Đang chờ	Đã tạo, chờ kết quả cổng thanh toán
thanh_cong	Thành công	Chữ ký và số tiền khớp, đã cộng vào chiến dịch
that_bai	Thất bại	Người dùng hủy hoặc cổng báo lỗi
het_han	Hết hạn	Quá thời gian thanh toán
loi_doi_soat	Lỗi đối soát	Số tiền hoặc chữ ký không khớp, admin kiểm tra
Quy tắc: chỉ xử lý khi đang ở dang_cho (chống cộng tiền hai lần). Giao dịch đã thành công không được sửa hoặc xóa.
9. Chiến dịch gây quỹ (donation_campaigns) – P0
Mã	Tên hiển thị	Ý nghĩa
dang_chay	Đang chạy	Nhận ủng hộ
da_dong	Đã đóng	Hết hạn hoặc admin đóng; vẫn hiện kết quả, không nhận thêm. Không xóa chiến dịch
VI. Quy tắc liên phân hệ
Sự kiện	Từ	Sang	Tác động
Ca cứu hộ hoàn thành	P1	P2	Tạo hồ sơ thú cưng liên kết với ca, trạng thái dang_dieu_tri hoặc dang_cham_soc
Công bố sẵn sàng	P2	P5	Thú cưng hiện trên trang nhận nuôi
Người dùng chọn lịch phỏng vấn	P5	P2	Thú cưng chuyển cho_phong_van
Phỏng vấn đạt	P5	P2	Thú cưng chuyển da_nhan_nuoi; các đơn khác tự chuyển tu_choi và gửi email
Bàn giao mái ấm	P3	P2	Ghi vào dòng thời gian của thú cưng
Mọi sự kiện đổi trạng thái chính	P1, P3, P5	P0	Gửi thông báo cho người liên quan
VII. Checklist trường hợp biên (mỗi phân hệ tự kiểm)
Tình huống	Cách xử lý chuẩn
Dữ liệu rỗng, chuỗi toàn khoảng trắng, trùng giá trị unique	Form Request báo lỗi tiếng Việt
ID không tồn tại	findOrFail, trả 404
Xóa bản ghi đang được bảng khác tham chiếu	Chặn kèm thông báo, hoặc onDelete đã chốt
Chưa đăng nhập hoặc không đủ quyền	Middleware chuyển đăng nhập hoặc trả 403
Thú cưng đã nhận nuôi mà vẫn bị sửa/xóa	Kiểm tra trạng thái trước khi lưu
Hai người cùng nhận nuôi một con	Khóa dòng (lockForUpdate) trong transaction, kiểm tra trạng thái lại
Tìm kiếm không có kết quả, trang vượt giới hạn phân trang	Hiện thông báo rỗng, đưa về trang hợp lệ
Upload sai định dạng hoặc không chọn ảnh khi cập nhật	Báo lỗi; giữ ảnh cũ
VIII. Cách dùng tài liệu
1.	Mỗi người viết đặc tả ca sử dụng, bảng dữ liệu và kiểm thử của phân hệ mình, trích mã FR/NFR ở trên.
2.	Mọi cột trạng thái trong migration dùng đúng mã ở mục V.
3.	Cần thêm trạng thái hoặc yêu cầu mới: nhắn trưởng nhóm, cập nhật tại đây rồi mới code.
4.	Đối chiếu bảng trạng thái với migration đang có trong repo ngay khi nối được GitHub; chỗ nào lệch thì ghi lại để chốt một lần.
IX. Quy ước CSDL
Khóa chính là id tự tăng. Mỗi bảng chính có thêm cột code duy nhất, tự sinh từ id.
Tiền tố mã: CH (ca cứu hộ), TC (thú cưng), MA (mái ấm), BG (bàn giao), TV (tình nguyện viên), NV (nhiệm vụ), DN (đơn nhận nuôi), PV (khung giờ phỏng vấn), CD (chiến dịch), UH (ủng hộ).
Tên bảng và cột bằng tiếng Anh, snake_case. Tên bảng số nhiều, tên model số ít. Giá trị trạng thái giữ đúng mục V.
Từ điển dữ liệu trong báo cáo có các cột: Tên trường, Kiểu, Ràng buộc, Giá trị mẫu, Ghi chú.
