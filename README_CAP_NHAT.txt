BTEC SNACK - BẢN CẬP NHẬT

1. Giải nén thư mục php vào htdocs (ví dụ C:\xampp\htdocs\btec).
2. Mở XAMPP, bật Apache và MySQL.
3. Mở phpMyAdmin, import database/cuahang_snack_mysql.sql trong thư mục dự án.
4. Chạy database/cap_nhat_database.sql trong phpMyAdmin để cập nhật database. Có thể chạy lại nếu cần.
   Script sẽ gộp các liên kết menu trùng đường dẫn và ngăn tạo đường dẫn menu trùng mới.
5. Truy cập http://localhost/btec/index.php

Đăng nhập mẫu (nếu dùng đúng dữ liệu SQL mẫu):
- Admin: admin@gmail.com / 123
- Khách hàng: user@gmail.com / 123
- Có thể gán vai trò Nhân viên tại trang Quản lý người dùng sau khi đăng nhập Admin.

Các chức năng:
- Khu vực tài khoản hiển thị biểu tượng người dùng; khi đăng nhập hiển thị Xin chào + tên tài khoản.
- Đăng ký bổ sung Họ và tên, lưu vào MySQL.
- Có trang cập nhật thông tin tài khoản và địa chỉ giao hàng.
- Thay bộ lọc Khối lượng bằng lọc khoảng giá và sắp xếp.
- Sản phẩm hiển thị giá bán; đơn vị bán hiển thị gói hoặc chai/lon theo danh mục.
- Bổ sung trang giỏ hàng và quy trình tạo đơn hàng cơ bản, cập nhật tồn kho trong transaction.
- Quản lý tài khoản theo vai trò Quản trị viên, Nhân viên và Khách hàng.
- Trang Phân quyền cho phép Quản trị viên cấu hình quyền theo vai trò tại các khu vực sản phẩm, danh mục, đơn hàng và thống kê. Quản trị viên luôn có toàn quyền; quyền mặc định của Nhân viên được giữ như trước khi cập nhật.
- Quản lý danh mục, trạng thái sản phẩm, menu website và đơn hàng.
- Có trang lịch sử đơn hàng và thống kê cơ bản.

Lưu ý:
- Giá sản phẩm trên trang chủ đang lấy từ trường gia_100 (nếu trống thì Gia100g) trong cơ sở dữ liệu cũ. Với đồ uống, hãy kiểm tra và chỉnh trường giá này thành giá cho một chai/lon trong dữ liệu sản phẩm.
- Phần thanh toán hiện là đặt hàng COD cơ bản, chưa tích hợp cổng thanh toán trực tuyến.
- Tài khoản mẫu chỉ dùng thử tại máy cá nhân; hãy đổi mật khẩu trước khi triển khai thật.
