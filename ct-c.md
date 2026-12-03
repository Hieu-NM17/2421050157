# Công Thức Chung Làm Bài Kiểm Tra Code Web (HTML / CSS / JS / PHP & MySQL)

> Tài liệu này được xây dựng **bám sát kiến thức trong [on-tap-web-co-ban.md]** và hệ thống bài tập `bai1` → `bai13-php`, trình bày theo **quy trình từng bước từ lúc nhận đề đến khi test xong**.

---

## Tổng Quan Quy Trình 5 Bước Khi Nhận Đề

```text
Bước 1: Phân tích đề, tạo thư mục & Database (5–10 phút)
   ↓
Bước 2: Dựng khung HTML & CSS Layout (15–20 phút)
   ↓
Bước 3: Xử lý tương tác JavaScript / DOM & Validate Form (10–15 phút)
   ↓
Bước 4: Kết nối PHP & MySQL (CRUD, Upload ảnh, Đăng nhập/Session) (30–40 phút)
   ↓
Bước 5: Chạy thử, kiểm tra lỗi & nghiệm thu trước khi nộp (10 phút)
```

---

## Bước 1: Phân Tích Đề, Dựng Thư Mục & Database

### 1.1. Bảng ánh xạ nhanh: Đề bài yêu cầu gì → Làm gì?
| Từ khóa trong đề bài | Thành phần cần tạo |
|---|---|
| "Tạo CSDL / Bảng / Khóa ngoại" | Viết file `db.sql` hoặc tạo trực tiếp trong **phpMyAdmin** (`CREATE DATABASE`, `CREATE TABLE`, `PRIMARY KEY`, `FOREIGN KEY`). |
| "Giao diện trang chủ / Menu / Card / Bảng" | `index.html` (hoặc `index.php`) + `style.css` (Flexbox / Grid / Table). |
| "Kiểm tra dữ liệu nhập / Bắt lỗi / Đổi nội dung khi click" | `script.js` (DOM `getElementById`, `querySelector`, sự kiện `onclick` / `onsubmit`). |
| "Hiển thị danh sách từ CSDL" | `connect.php` + trang danh sách dùng `SELECT` + `while ($row = mysqli_fetch_array($result))`. |
| "Thêm mới dữ liệu" | Form `method="POST"` + `INSERT INTO ... VALUES (...)`. |
| "Sửa / Cập nhật dữ liệu" | Truyền `?id=...` qua URL (`$_GET['id']`), `SELECT` dữ liệu cũ đổ vào `value="..."`, submit thì `UPDATE ... SET ... WHERE id = $id`. |
| "Xóa dữ liệu" | Truyền `?id=...` qua URL (`$_GET['id']`), `onclick="return confirm('...')"`, chạy `DELETE FROM ... WHERE id = $id`. |
| "Upload ảnh / Poster / Avatar" | Form có `enctype="multipart/form-data"`, tạo thư mục `upload/`, dùng `move_uploaded_file()`. |
| "Đăng nhập / Phân quyền / Bảo vệ trang" | `session_start()` ở dòng đầu tiên, kiểm tra `$_SESSION['dangnhap']`, đăng xuất dùng `session_destroy()`. |

### 1.2. Cấu trúc thư mục chuẩn (đặt trong `htdocs/` nếu dùng XAMPP)
```text
ten_du_an/
├── index.php          (hoặc index.html nếu chỉ làm Frontend)
├── style.css
├── script.js
├── connect.php        (nếu có PHP/MySQL)
├── upload/            (tạo sẵn nếu đề có upload ảnh)
├── img/               (chứa ảnh tĩnh nếu đề cho)
└── db.sql             (lưu lại câu lệnh SQL tạo bảng)
```

### 1.3. Công thức tạo Database (`db.sql`)
1. Xác định **các thực thể** trong đề (mỗi thực thể = 1 bảng).
2. Xác định **quan hệ 1-nhiều**: Bảng "nhiều" giữ khóa ngoại `ten_bang_cha_id INT`.
3. Áp dụng khung SQL:
```sql
CREATE DATABASE IF NOT EXISTS ten_csdl;
USE ten_csdl;

-- Bảng cha (tạo trước)
CREATE TABLE bang_cha (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(100) NOT NULL
);

-- Bảng con (tạo sau nếu có FOREIGN KEY)
CREATE TABLE bang_con (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tieu_de VARCHAR(255) NOT NULL,
    ngay_tao DATE,
    anh VARCHAR(255),
    bang_cha_id INT,
    FOREIGN KEY (bang_cha_id) REFERENCES bang_cha(id)
);
```

---

## Bước 2: Dựng Khung HTML & CSS Layout

### 2.1. Khung HTML chuẩn
```html
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tên bài kiểm tra</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <!-- Logo & Menu -->
        </nav>
    </header>

    <main class="container">
        <!-- Nội dung chính -->
    </main>

    <footer>
        <!-- Chân trang -->
    </footer>

    <script src="script.js"></script>
</body>
</html>
```

### 2.2. Công thức chọn CSS Layout theo yêu cầu đề
- **Reset mặc định** (luôn viết đầu file `style.css`):
  ```css
  * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
  }
  ```
- **Menu ngang / Thanh điều hướng / Căn giữa 1 khối**: Dùng **Flexbox**
  ```css
  .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
  }
  ```
- **Danh sách sản phẩm / Phim / Thẻ (Card) nhiều cột đều nhau**: Dùng **CSS Grid** + **Responsive**
  ```css
  .grid-list {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
  }
  @media (max-width: 768px) {
      .grid-list {
          grid-template-columns: repeat(2, 1fr);
      }
  }
  ```
- **Form căn giữa màn hình** (đăng nhập / đăng ký / thêm mới):
  ```css
  .form-box {
      width: 350px;
      margin: 50px auto;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
  }
  .form-box input, .form-box select, .form-box button {
      width: 100%;
      padding: 8px;
      margin: 8px 0;
  }
  ```
- **Nhãn đè lên ảnh (badge) hoặc Menu dính trên cùng**: Dùng **Position**
  - Cha: `position: relative;` → Con: `position: absolute; top: 10px; right: 10px;`
  - Menu dính trên cùng: `position: fixed; top: 0; left: 0; width: 100%;`

---

## Bước 3: JavaScript / DOM & Validate Form

### 3.1. Công thức xử lý tương tác DOM (Click đổi nội dung / ảnh / class)
```javascript
// 1. Lấy phần tử cần tác động
const el = document.getElementById("id_phan_tu");

// 2. Thay đổi nội dung / thuộc tính / giao diện
el.textContent = "Nội dung mới";
el.src = "img/anh-moi.jpg";
el.classList.toggle("active");
```

### 3.2. Công thức Validate Form trước khi Submit
Gắn `onsubmit="return kiemTraForm()"` vào thẻ `<form>`:
```html
<form id="myForm" action="xuly.php" method="POST" onsubmit="return kiemTraForm()">
    <input type="text" id="ten" name="ten" placeholder="Nhập tên">
    <input type="password" id="matKhau" name="matKhau" placeholder="Mật khẩu">
    <p id="loi" style="color: red;"></p>
    <button type="submit" name="submit">Gửi</button>
</form>

<script>
function kiemTraForm() {
    let ten = document.getElementById("ten").value.trim();
    let pass = document.getElementById("matKhau").value;
    let loi = document.getElementById("loi");

    if (ten === "" || pass === "") {
        loi.textContent = "Vui lòng nhập đầy đủ thông tin!";
        return false; // Chặn gửi form
    }
    if (pass.length < 6) {
        loi.textContent = "Mật khẩu phải có ít nhất 6 ký tự!";
        return false;
    }
    loi.textContent = "";
    return true; // Cho phép gửi form sang PHP
}
</script>
```

---

## Bước 4: PHP & MySQL (Công Thức CRUD + Upload + Session)

### 4.1. File kết nối dùng chung (`connect.php`)
```php
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ten_csdl";

$conn = new mysqli($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

### 4.2. Công thức READ — Hiển thị danh sách ra Table (`danhsach.php`)
```php
<?php
include 'connect.php';
$sql = "SELECT * FROM ten_bang";
$result = mysqli_query($conn, $sql);
?>
<a href="them.php">Thêm mới</a>
<table border="1" cellspacing="0" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Chức năng</th>
    </tr>
    <?php while ($row = mysqli_fetch_array($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['ten']; ?></td>
        <td>
            <a href="sua.php?id=<?php echo $row['id']; ?>">Sửa</a> |
            <a href="xoa.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
        </td>
    </tr>
    <?php } ?>
</table>
```
> **Mẹo nếu đề có khóa ngoại** (vd: hiển thị tên thể loại thay vì `the_loai_id`):
> Đổi câu SQL thành:
> `SELECT bang_con.*, bang_cha.ten AS ten_cha FROM bang_con JOIN bang_cha ON bang_con.bang_cha_id = bang_cha.id`

### 4.3. Công thức CREATE — Thêm mới + Upload ảnh (`them.php`)
> Nếu form **không có upload ảnh**, bỏ phần `$_FILES` và `enctype="multipart/form-data"`.

```php
<?php
include 'connect.php';

if (isset($_POST['submit'])) {
    $ten = $_POST['ten'];
    $bang_cha_id = $_POST['bang_cha_id'];

    // Xử lý upload ảnh (nếu đề yêu cầu)
    $target_dir = "upload/";
    $fileName = basename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . $fileName;
    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);

    $sql = "INSERT INTO bang_con (tieu_de, anh, bang_cha_id) VALUES ('$ten', '$target_file', '$bang_cha_id')";
    if (mysqli_query($conn, $sql)) {
        header("Location: danhsach.php");
        exit();
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="ten" placeholder="Nhập tiêu đề" required>
    
    <!-- Select lấy từ bảng cha -->
    <select name="bang_cha_id" required>
        <option value="">-- Chọn danh mục --</option>
        <?php
        $rs_cha = mysqli_query($conn, "SELECT * FROM bang_cha");
        while ($cha = mysqli_fetch_array($rs_cha)) {
        ?>
            <option value="<?php echo $cha['id']; ?>"><?php echo $cha['ten']; ?></option>
        <?php } ?>
    </select>

    <input type="file" name="fileToUpload" accept="image/*">
    <button type="submit" name="submit">Thêm mới</button>
</form>
```

### 4.4. Công thức UPDATE — Sửa dữ liệu (`sua.php`)
Quy trình 2 pha cố định: **Lấy dữ liệu cũ theo `$_GET['id']`** → **Đổ vào form (`value="..."`, `selected`)** → **Submit thì `UPDATE ... WHERE id = $id`**.

```php
<?php
include 'connect.php';
$id = $_GET['id'];

// Pha 1: Lấy dữ liệu cũ
$sql_old = "SELECT * FROM bang_con WHERE id = $id";
$row = mysqli_fetch_assoc(mysqli_query($conn, $sql_old));

// Pha 2: Cập nhật khi submit
if (isset($_POST['submit'])) {
    $tenMoi = $_POST['ten'];
    $chaMoi = $_POST['bang_cha_id'];

    $sql_update = "UPDATE bang_con SET tieu_de = '$tenMoi', bang_cha_id = '$chaMoi' WHERE id = $id";
    if (mysqli_query($conn, $sql_update)) {
        header("Location: danhsach.php");
        exit();
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>

<form method="POST">
    <input type="text" name="ten" value="<?php echo $row['tieu_de']; ?>" required>

    <select name="bang_cha_id" required>
        <?php
        $rs_cha = mysqli_query($conn, "SELECT * FROM bang_cha");
        while ($cha = mysqli_fetch_array($rs_cha)) {
            $selected = ($cha['id'] == $row['bang_cha_id']) ? "selected" : "";
        ?>
            <option value="<?php echo $cha['id']; ?>" <?php echo $selected; ?>>
                <?php echo $cha['ten']; ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit" name="submit">Cập nhật</button>
</form>
```

### 4.5. Công thức DELETE — Xóa dữ liệu (`xoa.php`)
```php
<?php
include 'connect.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM bang_con WHERE id = $id";
    mysqli_query($conn, $sql);
}
header("Location: danhsach.php");
exit();
?>
```

### 4.6. Công thức Đăng nhập, Bảo vệ trang & Đăng xuất
- **Đăng nhập (`dangnhap.php`)**:
```php
<?php
session_start();
include 'connect.php';

if (isset($_POST['submit'])) {
    $user = $_POST['tenDangNhap'];
    $pass = $_POST['matKhau'];

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$user' AND mat_khau = '$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['dangnhap'] = $user;
        header("Location: index.php");
        exit();
    } else {
        echo "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
<form method="POST">
    <input type="text" name="tenDangNhap" placeholder="Tên đăng nhập" required>
    <input type="password" name="matKhau" placeholder="Mật khẩu" required>
    <button type="submit" name="submit">Đăng nhập</button>
</form>
```
- **Chặn truy cập khi chưa đăng nhập** (đặt ở **dòng đầu tiên** của các trang quản trị như `index.php`, `danhsach.php`, `them.php`, `sua.php`, `xoa.php`):
```php
<?php
session_start();
if (!isset($_SESSION['dangnhap'])) {
    header("Location: dangnhap.php");
    exit();
}
?>
```
- **Đăng xuất (`dangxuat.php`)**:
```php
<?php
session_start();
session_destroy();
header("Location: dangnhap.php");
exit();
?>
```

> **Lưu ý nếu đề dùng điều hướng `index.php?page_layout=...`** (giống `bai13-php`):
> Link menu dùng `index.php?page_layout=danhsach`, nút sửa dùng `index.php?page_layout=sua&id=...`, và `action` của form trỏ về đúng URL đó.

---

## Bước 5: Kiểm Tra & Nghiệm Thu Trước Khi Nộp Bài

Chạy thử toàn bộ luồng trên trình duyệt (`http://localhost/ten_du_an/`) và rà soát 6 điểm hay mất điểm nhất:

1. **Khớp tên `name` và `$_POST`**: `$_POST['ten_bien']` phải giống hệt `name="ten_bien"` trong `<input>` / `<select>` / `<button>`.
2. **Đường dẫn file & ảnh**: Kiểm tra `action`, `href`, `src`, `include 'connect.php'`, `header("Location: ...")` không sai chính tả tên file.
3. **Upload file**: Thẻ `<form>` có đủ `method="POST" enctype="multipart/form-data"`, thư mục `upload/` đã được tạo sẵn.
4. **Session**: `session_start()` phải nằm ở **dòng đầu tiên** của file PHP (trước mọi thẻ HTML hoặc khoảng trắng).
5. **SQL an toàn logic**: `UPDATE` và `DELETE` bắt buộc phải có `WHERE id = $id`.
6. **Test đủ 4 luồng**: Đăng nhập sai/đúng → Xem danh sách → Thêm mới (có ảnh nếu đề yêu cầu) → Sửa lại bản ghi vừa thêm → Xóa bản ghi đó → Đăng xuất.
