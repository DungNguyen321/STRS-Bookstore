# STRS Bookstore PHP

Website bán sách xây dựng bằng PHP, MySQL, HTML, CSS và JavaScript.

## 1. Chức năng

### Quản trị viên
- Quản lý thể loại, tác giả, nhà xuất bản.
- Quản lý sách, nhà cung cấp và slider.
- Quản lý đơn hàng, in hóa đơn.
- Quản lý tài khoản, khóa/mở khóa và phân quyền.

### Người dùng
- Tìm kiếm sách theo từ khóa và thể loại.
- Xem thông tin chi tiết sách.
- Thêm/cập nhật/xóa sản phẩm trong giỏ hàng.
- Tạo đơn hàng.

## 2. Yêu cầu môi trường

- PHP 8.x (project gốc được viết cho PHP 8.0; PHP 8.4 đã qua kiểm tra cú pháp).
- MySQL hoặc MariaDB.
- PHP extension `mysqli`.
- Web server Apache/XAMPP/Laragon, hoặc PHP built-in server cho môi trường phát triển.

## 3. Cài đặt bằng XAMPP trên Windows

1. Cài XAMPP và bật **Apache** + **MySQL**.
2. Copy project vào:
   `C:\xampp\htdocs\STRS-Bookstore`
3. Mở `http://localhost/phpmyadmin`.
4. Tạo database tên `strs_bookstore` với charset `utf8mb4`.
5. Import file:
   `mysql/strs_bookstore.sql`
6. Kiểm tra `config/database.php`.
   Mặc định project dùng:
   - Host: `localhost`
   - User: `root`
   - Password: rỗng
   - Database: `strs_bookstore`
7. Mở:
   `http://localhost/STRS-Bookstore/`

## 4. Chạy bằng PHP built-in server

Sau khi MySQL/MariaDB đã chạy và database đã import:

```bash
php -S localhost:8080
```

Sau đó truy cập:

`http://localhost:8080/`

> Lưu ý: PHP built-in server chỉ cung cấp web server. Project vẫn bắt buộc phải có MySQL/MariaDB và extension `mysqli`.

## 5. Cấu hình database bằng biến môi trường

Có thể dùng các biến trong `.env.example`:

```text
STRS_DB_HOST=localhost
STRS_DB_USER=root
STRS_DB_PASSWORD=
STRS_DB_NAME=strs_bookstore
```

Không commit file `.env` thật lên Git.

## 6. Tài khoản mẫu

Thông tin tài khoản có thể được kiểm tra trực tiếp trong bảng `users` sau khi import `mysql/strs_bookstore.sql`.

## 7. Đưa project lên GitHub

Trong thư mục project:

```bash
git init
git branch -M main
git add .
git commit -m "Initial commit - STRS Bookstore PHP"
git remote add origin https://github.com/<USERNAME>/<REPOSITORY>.git
git push -u origin main
```

Nếu repository GitHub đã có README/commit trước đó, dùng:

```bash
git pull origin main --allow-unrelated-histories
git push -u origin main
```

## 8. Kiểm tra trước khi push

```bash
php -v
php -m | findstr mysqli
php -S localhost:8080
```

Linux/macOS dùng:

```bash
php -m | grep mysqli
```

Sau đó mở `http://localhost:8080/`.

## 9. Hình ảnh giao diện

Các ảnh demo nằm trong `assets/github/`:

- `login.png` - Đăng nhập
- `home.png` - Trang chủ
- `admin.png` - Quản trị viên
