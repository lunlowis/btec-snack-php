# Đối chiếu yêu cầu thực hành với mã nguồn BTEC Snack

Tài liệu này ghi nhận trạng thái mã nguồn hiện tại trong thư mục dự án. Đây là website bán snack dùng PHP và MySQLi; một số yêu cầu trong đề lại nói về website sách tĩnh hoặc hệ thống khóa học dùng PDO. Vì vậy, các phần đó được đánh dấu **chưa đáp ứng** thay vì coi chức năng sản phẩm/đơn hàng hiện có là chức năng khóa học.

> Chỉ README này được thêm để hướng dẫn đối chiếu. Các ví dụ trong mục “Còn thiếu” là hướng bổ sung riêng; chúng không tự chạy cho tới khi được chép vào các tệp được chỉ dẫn và chuẩn bị đúng cơ sở dữ liệu. Số thứ tự sinh viên và công thức cá nhân hóa không có trong đề được gửi nên không thể điền giá trị cụ thể.

## Bảng tổng quan

| Mục | Kết quả | Tóm tắt |
|---|---|---|
| 1. Trang chủ ba cột PHP thuần | Một phần | Có header, footer, sidebar và danh sách sản phẩm; trang hiện dùng MySQL và bố cục chỉ có sidebar + vùng sản phẩm, không phải bản sách tĩnh ba cột. |
| 2. Điều hướng, khóa học PDO, cá nhân hóa | Chưa đáp ứng | Không tìm thấy bảng/trang khóa học, PDO, router `page`, thư mục số thứ tự ba chữ số hoặc công thức cá nhân hóa theo mã số; vùng sản phẩm chưa có cuộn độc lập. |
| 3. Menu phân cấp | Một phần | Menu website đọc từ MySQL và có quản trị thêm/sửa/xóa, nhưng bảng menu phẳng, không có mục cha và không dựng cây. Danh mục sản phẩm cũng phẳng. |
| 4. Quản lý tài khoản | Một phần | Có danh sách vai trò, tạo tài khoản với mật khẩu băm và chặn tự đổi vai trò/trạng thái; chưa có đổi mật khẩu tài khoản khác trong màn quản trị. SQL seed còn mật khẩu dạng chữ thường. |
| 5. Đăng nhập và trang cá nhân | Đã đáp ứng phần chính | Có kiểm tra hash, session, trang cá nhân yêu cầu đăng nhập và logout hủy session. |
| 6. Phân quyền | Một phần | Thống kê cửa hàng được bảo vệ theo quyền; chưa có tìm kiếm/thống kê **khóa học** và quyền tương ứng. |
| 7. Thêm/sửa/xóa | Một phần | Đủ CRUD sản phẩm, danh mục và menu; quản lý đơn hàng đổi trạng thái nhưng không xóa; người dùng chưa có xóa/đổi mật khẩu từ trang admin. |

---

## 1. Bố cục trang chủ bán sách bằng PHP thuần

### Đã có

- `index.php` tải dữ liệu mặt hàng và sản phẩm, sau đó lắp các phần giao diện:

```php
<?php require_once __DIR__ . "/components/header.php"; ?>

<div class="content">
    <?php require __DIR__ . "/components/left.php"; ?>
    <?php require __DIR__ . "/components/right.php"; ?>
</div>

<?php require_once __DIR__ . "/components/footer.php"; ?>
```

- `components/header.php`, `components/left.php`, `components/right.php`, `components/footer.php` lần lượt chứa đầu trang, bộ lọc/danh mục, thẻ sản phẩm và chân trang.
- `css/style.css` có quy tắc `.content`, `.left`, `.right`, `.item-datalist` và các breakpoint responsive. Thẻ sản phẩm đang hiển thị bằng vòng lặp trên `$dsSanPham`.
- Vị trí để mở nhanh: `index.php` dòng 3, 31–42, 72–79; component lắp ghép tại dòng 72–79. Các kiểu bố cục cuối cùng nằm quanh `css/style.css` dòng 1330–1498 và 1602–1645; `.right` đang dùng flex-wrap, không phải một lưới ba cột có vùng thông tin riêng.

### Còn thiếu / hướng bổ sung

- Đề yêu cầu PHP thuần **không dùng CSDL**, còn `index.php` bắt buộc nạp `config/connect.php`, truy vấn MySQL và dữ liệu sản phẩm. Bố cục hiện tại có hai vùng nội dung chính (trái và sản phẩm bên phải), không có cột thông tin thứ ba.
- Nếu cần một bản minh họa tĩnh riêng, không thay thế trang bán hàng hiện tại:
  1. Tạo `index_tinh.php` ở thư mục gốc.
  2. Dùng mảng sản phẩm cố định trong tệp, không nạp `config/connect.php` hoặc các component hiện tại vì `header.php` cần kết nối/session.
  3. Dùng cấu trúc độc lập sau:

```php
<?php
$sanPhams = [
    ["ten" => "Snack mẫu", "gia" => "15.000 VND"],
    ["ten" => "Bánh mẫu", "gia" => "20.000 VND"],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cửa hàng sách mẫu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="book-header"><h1>Cửa hàng sách mẫu</h1></header>
<main class="book-layout">
    <aside class="book-sidebar">Danh mục sách</aside>
    <section class="book-products">
        <?php foreach ($sanPhams as $sp) { ?>
            <article class="book-card">
                <h2><?php echo htmlspecialchars($sp["ten"], ENT_QUOTES, "UTF-8"); ?></h2>
                <p><?php echo htmlspecialchars($sp["gia"], ENT_QUOTES, "UTF-8"); ?></p>
            </article>
        <?php } ?>
    </section>
    <aside class="book-info">Thông tin / quảng bá</aside>
</main>
<footer class="book-footer">Chân trang</footer>
</body>
</html>
```

Thêm vào cuối `css/style.css`:

```css
.book-layout {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) minmax(0, 3fr) minmax(180px, 1fr);
    gap: 20px;
    max-width: 1440px;
    margin: 24px auto;
    padding: 0 16px;
}
.book-products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
}
.book-card, .book-sidebar, .book-info { padding: 16px; background: #fff; border-radius: 12px; }
@media (max-width: 760px) {
    .book-layout { grid-template-columns: 1fr; }
}
```

Các tên component trên là ví dụ dành cho bản tĩnh; chúng không tồn tại trong dự án hiện tại.

---

## 2. Điều hướng, dữ liệu khóa học, cá nhân hóa

### Đã có

- `index.php` dùng query string cho tìm kiếm sản phẩm, lọc danh mục, khoảng giá và thứ tự sắp xếp (`timkiem`, `danhmuc`, `mucgia`, `sapxep`).
- Dữ liệu sản phẩm đọc từ CSDL bằng MySQLi prepared statement và escape khi in HTML, ví dụ `components/right.php` dùng `e($sp["tensp"])`.
- Có responsive CSS trong `css/style.css`; `admin/_nav.php` và `css/style.css` cung cấp giao diện quản trị riêng ở mức bố cục.

### Còn thiếu / hướng bổ sung

- Không có file PHP dùng `PDO`, bảng khóa học, route `?page=...`, thư mục dự án số thứ tự ba chữ số, hai vùng cuộn độc lập cho menu và nội dung khóa học, hoặc công thức kích thước/màu theo số thứ tự.
- Sidebar hiện có cuộn riêng (`css/style.css` khoảng dòng 1609–1624), còn `.right` để `overflow: visible`; vì vậy chưa có hai vùng cuộn độc lập theo yêu cầu. `admin/_nav.php` nạp chung `css/style.css`, chưa có stylesheet admin riêng.
- Không thể gắn ví dụ dưới đây trực tiếp vào dữ liệu shop. Đây là khung **mô-đun khóa học độc lập**. Thay `123` bằng số thứ tự thực tế (ba chữ số), và đồng bộ tên bảng/cột nếu đề bài cung cấp lược đồ khác.

Tạo `123/database/khoahoc.sql`:

```sql
CREATE TABLE KhoaHoc (
    MaKhoaHoc INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    TenKhoaHoc VARCHAR(200) NOT NULL,
    MoTa TEXT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Tạo `123/config/pdo.php`:

```php
<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=cuahang_snack;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);
```

Tạo `123/index.php` để kiểm tra route trước khi xuất giao diện, báo 404 với trang không hợp lệ và đọc dữ liệu thật:

```php
<?php
require __DIR__ . "/config/pdo.php";

$routes = [
    "khoahoc" => __DIR__ . "/pages/khoahoc.php",
];
$page = $_GET["page"] ?? "khoahoc";

if (!is_string($page) || !isset($routes[$page])) {
    http_response_code(404);
    $pageFile = __DIR__ . "/pages/404.php";
} else {
    $pageFile = $routes[$page];
}

require $pageFile;
```

Tạo `123/pages/khoahoc.php`:

```php
<?php
$stmt = $pdo->query(
    "SELECT MaKhoaHoc, TenKhoaHoc, MoTa FROM KhoaHoc ORDER BY MaKhoaHoc DESC"
);
$khoaHocs = $stmt->fetchAll();
?>
<main class="course-main">
    <h1>Danh sách khóa học</h1>
    <?php foreach ($khoaHocs as $khoaHoc) { ?>
        <article class="course-card">
            <h2><?php echo htmlspecialchars($khoaHoc["TenKhoaHoc"], ENT_QUOTES, "UTF-8"); ?></h2>
            <p><?php echo htmlspecialchars($khoaHoc["MoTa"] ?? "", ENT_QUOTES, "UTF-8"); ?></p>
        </article>
    <?php } ?>
</main>
```

Tạo `123/pages/404.php` với thông báo 404; trong template chung, đặt sidebar và nội dung trong hai vùng cuộn và thêm breakpoint vào `123/css/style.css`:

```css
.course-shell { display: grid; grid-template-columns: 260px minmax(0, 1fr); gap: 20px; }
.course-menu, .course-main { height: calc(100vh - 180px); overflow-y: auto; }
.course-card { padding: 16px; margin-bottom: 12px; background: #fff; border-radius: 12px; }
@media (max-width: 760px) {
    .course-shell { grid-template-columns: 1fr; }
    .course-menu, .course-main { height: auto; max-height: 60vh; }
}
```

Đặt template quản trị khóa học ở `123/admin/` và stylesheet riêng tại `123/admin/admin.css`; liên kết CSS này trong `<head>` của các trang admin. Công thức cá nhân hóa không thể điền chính xác nếu chưa có số thứ tự và công thức/giới hạn cụ thể của bài.

---

## 3. Danh mục và cây menu nhiều cấp

### Đã có

- `admin/danhmuc.php` có biểu mẫu và xử lý thêm/sửa/xóa danh mục sản phẩm trong bảng `mathang`; có kiểm tra tên và ngăn xóa danh mục đang có sản phẩm.
- `admin/_menu.php` có CRUD mục menu website trong `MenuWebsite`; kiểm tra đường dẫn PHP nội bộ, trạng thái hiển thị và CSRF.
- `components/header.php` lấy menu hiển thị từ CSDL, sắp xếp theo `ThuTu` và sinh liên kết. Vì vậy tên các mục menu không bị viết cứng trong template.
- Vị trí: schema phẳng trong `database/cuahang_snack_mysql.sql` dòng 136–143; truy vấn/render menu ở `components/header.php` dòng 6 và 64–73; thao xử lý lưu trong `admin/_menu.php` dòng 18–58, form khoảng dòng 96–125.

### Còn thiếu / hướng bổ sung

- `MenuWebsite` không có khóa cha. Menu trong `components/header.php` chỉ lặp một danh sách phẳng. Form quản trị không có chọn cấp cha. Danh mục `mathang` cũng chỉ có `ID_mathang` và `tenhang`.
- Để biến menu website hiện có thành cây:

**A. Cập nhật schema một lần** trong phpMyAdmin trên CSDL `cuahang_snack` (hoặc thêm vào phần tạo bảng `MenuWebsite` của `database/cap_nhat_database.sql` nếu đang dựng CSDL mới):

```sql
ALTER TABLE MenuWebsite
    ADD COLUMN ParentID INT NULL AFTER ID_Menu,
    ADD INDEX idx_menu_parent (ParentID),
    ADD CONSTRAINT fk_menu_parent
        FOREIGN KEY (ParentID) REFERENCES MenuWebsite(ID_Menu)
        ON DELETE SET NULL;
```

**B. Trong `admin/_menu.php`:** sau khi nạp mục menu để hiển thị, lấy thêm danh sách mục cha cho form; thêm trường `ParentID` vào form sau “Tên mục” (form bắt đầu khoảng dòng 96). Khi POST, kiểm tra parent có tồn tại, không bằng ID đang sửa và không phải hậu duệ của chính mục đang sửa; sau đó thêm `ParentID` vào câu `INSERT`/`UPDATE` (đang ở khoảng dòng 29 và 41). Ví dụ trường chọn:

```php
<label for="menu-parent">Mục cha</label>
<select id="menu-parent" class="ui-select" name="ParentID">
    <option value="">-- Mục gốc --</option>
    <?php foreach ($parentItems as $parent) {
        if ((int)$parent["ID_Menu"] === (int)($editing["ID_Menu"] ?? 0)) continue;
    ?>
        <option value="<?php echo (int)$parent["ID_Menu"]; ?>"
            <?php echo (int)($editing["ParentID"] ?? 0) === (int)$parent["ID_Menu"] ? "selected" : ""; ?>>
            <?php echo e($parent["TieuDe"]); ?>
        </option>
    <?php } ?>
</select>
```

Trong cùng tệp, cho phép đường dẫn rỗng để hiển thị tiêu đề dạng chữ; nếu có đường dẫn thì tiếp tục chỉ nhận file PHP nội bộ hiện hữu. Thay điều kiện kiểm tra URL trong `if` hiện tại bằng:

```php
$urlKhongHopLe = $url !== "" && (
    !preg_match('/^[A-Za-z0-9_-]+\.php$/', $url) ||
    !is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . $url)
);
```

Sau đó dùng `$urlKhongHopLe` trong điều kiện lỗi thay cho cặp kiểm tra URL cũ. Phần lưu phải dùng prepared statement; `ParentID` rỗng lưu thành `NULL`, không nối trực tiếp dữ liệu POST vào SQL.

**C. Trong `components/header.php`:** truy vấn cả `ID_Menu, ParentID, TieuDe, DuongDan`, rồi thay vòng `foreach ($menuItems as $menuItem)` hiện tại bằng hàm dựng cây. Truy vấn phải nạp cả mục cha đang ẩn nếu cần xác định nhánh; chỉ render mục có `HienThi = 1`.

```php
<?php
function renderMenuTree($items, $parentId = null, $ancestors = [])
{
    $children = [];
    foreach ($items as $item) {
        $itemParent = $item["ParentID"] === null ? null : (int)$item["ParentID"];
        if ($itemParent === $parentId && (int)$item["HienThi"] === 1) {
            $children[] = $item;
        }
    }

    if (!$children) return;
    echo "<ul>";
    foreach ($children as $item) {
        $id = (int)$item["ID_Menu"];
        if (in_array($id, $ancestors, true)) continue;

        echo "<li>";
        $url = trim((string)$item["DuongDan"]);
        if ($url !== "") {
            echo '<a href="' . e(appUrl($url)) . '">' . e($item["TieuDe"]) . "</a>";
        } else {
            echo e($item["TieuDe"]);
        }
        renderMenuTree($items, $id, array_merge($ancestors, [$id]));
        echo "</li>";
    }
    echo "</ul>";
}
?>
```

Sau đó gọi `renderMenuTree($menuItems);` bên trong vùng `.menu` ở `components/header.php`, thay cho `<ul>`/vòng lặp hiện tại (khoảng dòng 64–73). Hàm có chặn lặp vô hạn nếu dữ liệu lỗi; vẫn phải ngăn tạo chu trình trong xử lý lưu. Nếu yêu cầu là cây **danh mục sản phẩm**, cần áp dụng cột cha và truy vấn tương tự cho bảng `mathang`, không nhầm với `MenuWebsite`.

---

## 4. Quản lý tài khoản trong khu quản trị

### Đã có

- `admin/nguoidung.php` tải vai trò từ `PhanQuyen`, hiển thị tên vai trò cạnh tài khoản và xử lý tạo tài khoản. Mật khẩu mới được băm bằng `password_hash(..., PASSWORD_DEFAULT)`.
- Danh sách không in chuỗi mật khẩu hoặc hash ra HTML; chỉ hiển thị trạng thái “Đã băm/Chưa băm”. Handler cập nhật có điều kiện chặn sửa vai trò/trạng thái tài khoản đang đăng nhập.
- `dangky.php` cũng băm mật khẩu khi khách tự đăng ký.
- `themthongtin.php` cho phép người dùng đang đăng nhập đổi mật khẩu của chính họ.
- Vị trí: tạo tài khoản tại `admin/nguoidung.php` dòng 30–79, cập nhật vai trò/trạng thái dòng 82–119, danh sách và form theo từng dòng từ dòng 127 trở đi; schema tài khoản ở `database/cuahang_snack_mysql.sql` dòng 86–94.

### Còn thiếu / hướng bổ sung

- Trong `admin/nguoidung.php`, form cập nhật từng tài khoản chỉ gửi `MaQuyen` và `TrangThai`; chưa có cập nhật mật khẩu của tài khoản được chọn hoặc giữ nguyên khi bỏ trống.
- Có thể thêm hai ô mật khẩu rỗng trong từng form cập nhật của bảng người dùng, rồi thêm điều kiện vào nhánh POST cập nhật. Trong `admin/nguoidung.php`, bên trong `<form method="post" class="inline-form-row">` của mỗi dòng:

```php
<input class="ui-input" type="password" name="MatKhauMoi"
       minlength="8" autocomplete="new-password" placeholder="Mật khẩu mới (để trống để giữ nguyên)">
<input class="ui-input" type="password" name="XacNhanMatKhau"
       minlength="8" autocomplete="new-password" placeholder="Nhập lại mật khẩu">
```

Trong nhánh cập nhật POST (sau kiểm tra ID/vai trò/trạng thái và chặn sửa chính mình), dùng logic:

```php
$matKhauMoi = (string)($_POST["MatKhauMoi"] ?? "");
$xacNhanMatKhau = (string)($_POST["XacNhanMatKhau"] ?? "");

if ($matKhauMoi !== "" && (strlen($matKhauMoi) < 8 || $matKhauMoi !== $xacNhanMatKhau)) {
    $thongbao = "Mật khẩu mới phải có ít nhất 8 ký tự và hai ô phải khớp.";
} else {
    if ($matKhauMoi === "") {
        $update = mysqli_prepare(
            $conn,
            "UPDATE NguoiDung SET MaQuyen = ?, TrangThai = ? WHERE MaND = ?"
        );
        mysqli_stmt_bind_param($update, "iii", $maQuyen, $trangThai, $maND);
    } else {
        $hashMoi = password_hash($matKhauMoi, PASSWORD_DEFAULT);
        $update = mysqli_prepare(
            $conn,
            "UPDATE NguoiDung SET MaQuyen = ?, TrangThai = ?, MatKhau = ? WHERE MaND = ?"
        );
        mysqli_stmt_bind_param($update, "iisi", $maQuyen, $trangThai, $hashMoi, $maND);
    }

    if (mysqli_stmt_execute($update)) {
        $thongbaoOk = true;
        $thongbao = "Đã cập nhật tài khoản.";
    } else {
        error_log("Lỗi cập nhật người dùng: " . mysqli_stmt_error($update));
        $thongbao = "Không thể cập nhật tài khoản.";
    }
    mysqli_stmt_close($update);
}
```

Giữ nguyên kiểm tra `MaND === $_SESSION["MaND"]` hiện có trước đoạn này để admin không tự đổi vai trò. Các tài khoản mẫu trong `database/cuahang_snack_mysql.sql` đang seed `MatKhau` bằng chuỗi rõ (ví dụ `123`), không phải hash. `dangnhap.php` có nhánh tương thích và băm lại sau lần đăng nhập hợp lệ, nhưng dữ liệu seed vẫn chưa được băm ngay khi import. Không dùng tài khoản mẫu này ở môi trường triển khai thật.

---

## 5. Đăng nhập, session và trang cá nhân

### Đã đáp ứng phần chính

- `config/connect.php` khởi động session nếu chưa có và cung cấp `daDangNhap()`, `batDangNhap()`, `csrfToken()`/`csrfHopLe()`.
- `dangnhap.php` truy vấn tài khoản bằng prepared statement, gọi `password_verify()`, tái tạo session ID khi đăng nhập thành công và báo thông tin sai khi thất bại. Có nhánh nâng cấp tài khoản seed cũ từ mật khẩu rõ sang hash khi đăng nhập đúng.
- `components/header.php` hiển thị lời chào, liên kết thông tin tài khoản và đăng xuất khi có session.
- `themthongtin.php`, `diachi.php`, `giohang.php`, `donhang_cuatoi.php` gọi `batDangNhap()` trước khi xử lý dữ liệu/trả giao diện.
- `dangxuat.php` xóa dữ liệu session, hết hạn cookie session, gọi `session_destroy()` rồi chuyển về trang chủ.

Không thấy thiếu chức năng cốt lõi nào theo yêu cầu này. Khi kiểm thử, đăng nhập, tải lại/chuyển trang, truy cập `themthongtin.php`, đăng xuất rồi thử mở lại trang đó để xác nhận redirect về đăng nhập.

---

## 6. Kiểm tra phân quyền phía máy chủ

### Đã có

- `config/connect.php` chứa các hàm dùng chung `coQuyen()`, `batQuyen()` và `batAdmin()`. `batQuyen()` kiểm tra đăng nhập, trả HTTP 403 nếu thiếu quyền.
- Các trang quản trị gọi kiểm tra trước khi xuất giao diện: `admin/sanpham.php` dùng `products.manage`, `admin/danhmuc.php` dùng `categories.manage`, `admin/donhang.php` dùng `orders.manage`, `admin/thongke.php` dùng `statistics.view`.
- `admin/phanquyen.php` quản lý quyền theo vai trò; `admin/_nav.php` chỉ hiển thị liên kết mà người dùng được phép truy cập. Thống kê cửa hàng vì vậy đã có kiểm tra phía máy chủ và liên kết điều hướng.

### Còn thiếu / hướng bổ sung

- Chưa có chức năng khóa học nên chưa có quyền tìm kiếm hoặc thống kê khóa học. Tìm kiếm `timkiem` hiện tại là tìm **sản phẩm công khai**, không phải trang tìm khóa học được bảo vệ.
- Nếu triển khai mô-đun khóa học ở mục 2, thêm quyền và trang bảo vệ:

```sql
INSERT INTO ChucNang (MaChucNang, TenChucNang) VALUES
    ('courses.search', 'Tìm kiếm khóa học'),
    ('courses.statistics', 'Thống kê khóa học')
ON DUPLICATE KEY UPDATE TenChucNang = VALUES(TenChucNang);
```

Thêm quyền cho vai trò cần thiết bằng `admin/phanquyen.php` (hoặc thêm các dòng vào `PhanQuyen_ChucNang` sau khi tạo quyền), rồi đặt ở đầu `123/admin/timkiem_khoahoc.php`:

```php
<?php
require __DIR__ . "/../config/pdo.php";
require __DIR__ . "/../../config/connect.php";
batQuyen("courses.search");
```

Và ở đầu `123/admin/thongke_khoahoc.php`:

```php
<?php
require __DIR__ . "/../config/pdo.php";
require __DIR__ . "/../../config/connect.php";
batQuyen("courses.statistics");
```

Các đường dẫn trên dùng `config/connect.php` hiện có để khởi động session và gọi `batQuyen()`; bảng quyền cũng phải nằm trong cùng CSDL mà tệp kết nối đang dùng. Trong `admin/_nav.php`, thêm liên kết có điều kiện:

```php
<?php if (coQuyen("courses.search")) { ?>
    <a href="../123/admin/timkiem_khoahoc.php">Tìm khóa học</a>
<?php } ?>
<?php if (coQuyen("courses.statistics")) { ?>
    <a href="../123/admin/thongke_khoahoc.php">Thống kê khóa học</a>
<?php } ?>
```

Phải kiểm tra quyền ở đầu request trước khi include header/template, không chỉ ẩn liên kết.

---

## 7. Thêm / sửa / xóa và các thao tác quản trị

### Đã có

| Đối tượng | Thêm | Sửa | Xóa / thao tác tương ứng | Vị trí |
|---|---|---|---|---|
| Sản phẩm | Có | Có | Có; chặn xóa nếu đã xuất hiện trong chi tiết đơn hàng | `admin/sanpham_them.php`, `admin/sanpham_sua.php`, `admin/sanpham_xoa.php` |
| Danh mục mặt hàng | Có | Có | Có; chặn xóa nếu đang có sản phẩm | `admin/danhmuc.php` |
| Menu website | Có | Có | Có | `admin/_menu.php` |
| Địa chỉ cá nhân | Có | Có | Có; thao tác giới hạn theo email session | `diachi.php` |
| Đơn hàng | Tạo từ luồng mua hàng | Không sửa trực tiếp thông tin đơn | Có cập nhật trạng thái và lịch sử; không có xóa đơn | `giohang.php`, `admin/donhang.php`, `donhang_cuatoi.php` |
| Người dùng | Có tạo | Có cập nhật vai trò/trạng thái | Chưa có xóa; chưa có đổi mật khẩu tài khoản khác trong admin | `admin/nguoidung.php` |

Các form quản trị chính dùng POST/CSRF và truy vấn có tham số. Với đơn hàng, giữ lịch sử và chuyển trạng thái thay cho xóa cứng thường phù hợp hơn để bảo toàn dữ liệu giao dịch.

### Còn thiếu / phạm vi cần chốt

- Yêu cầu “Thêm sửa xóa .....” chưa chỉ rõ đối tượng và quy tắc xóa. Dự án hiện có các CRUD như bảng trên; các phần thiếu cụ thể là xóa tài khoản, cập nhật mật khẩu người khác từ admin và menu phân cấp (đã nêu ở mục 3–4).
- Không nên thêm xóa cứng người dùng/đơn hàng khi chưa chốt quy tắc lưu đơn cũ, khóa ngoại và xử lý dữ liệu cá nhân. Nếu yêu cầu chỉ là đầy đủ CRUD cho **sản phẩm**, chức năng đã có ở ba tệp nêu trên.

---

## Cách mở dự án và kiểm tra nhanh

1. Chạy Apache/MySQL trong XAMPP.
2. Import `database/cuahang_snack_mysql.sql` vào MySQL; nếu cập nhật CSDL cũ, chạy `database/cap_nhat_database.sql`.
3. Kiểm tra cấu hình kết nối trong `config/connect.php`.
4. Mở `http://localhost/<ten-thu-muc-du-an>/index.php`.
5. Đăng nhập admin bằng thông tin mẫu trong README triển khai hiện có chỉ để kiểm thử cục bộ; đổi mật khẩu và thay tài khoản trước khi triển khai.
6. Mở `admin/_menu.php`, `admin/nguoidung.php`, `admin/phanquyen.php` để kiểm tra quản trị; kiểm tra quyền bằng tài khoản có vai trò khác nhau.

Lưu ý: các tệp cấu hình, SQL và mã nguồn có thể chứa thay đổi chưa commit. README này mô tả nội dung hiện tại được đối chiếu, không phải xác nhận các tính năng khóa học đã được triển khai hoặc kiểm thử.
