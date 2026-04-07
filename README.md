# BookStore - Website Bán Sách

## Mô tả dự án
BookStore là website bán sách trực tuyến được xây dựng bằng PHP thuần theo kiến trúc MVC, tích hợp Google Books API để quản lý sách và cho phép người dùng mua sắm online.

## Yêu cầu hệ thống
- **PHP**: 8.0 trở lên
- **MySQL**: 8.0 trở lên
- **Web server**: Apache (XAMPP recommended)
- **Google Books API key**: Đăng ký tại [Google Cloud Console](https://console.cloud.google.com/)

## Cài đặt và chạy dự án

### 1. Clone repository
```bash
git clone <repository-url>
cd project2
```

### 2. Cấu hình database
- Tạo database `bookstore` với charset `utf8mb4`:
  ```sql
  CREATE DATABASE bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  ```
- Import schema:
  ```bash
  mysql -u root -p bookstore < database/schema.sql
  ```
- Import dữ liệu mẫu (tùy chọn):
  ```bash
  mysql -u root -p bookstore < database/seed.sql
  ```

### 3. Cấu hình môi trường
- Copy file `.env.example` thành `.env`:
  ```bash
  cp .env.example .env
  ```
- Chỉnh sửa file `.env` với thông tin của bạn:
  ```
  DB_HOST=localhost
  DB_NAME=bookstore
  DB_USER=root
  DB_PASS=
  googlebookskey=YOUR_GOOGLE_BOOKS_API_KEY
  ```

### 4. Chạy ứng dụng
- Đặt thư mục dự án vào thư mục `htdocs` của XAMPP
- Khởi động Apache và MySQL trong XAMPP Control Panel
- Truy cập http://localhost/project2

## Tài khoản mẫu để test

### Admin
- **Email**: admin@bookstore.com
- **Password**: Admin@123

### User
- **Email**: user@bookstore.com  
- **Password**: User@123

## Tính năng chính

### Phía người dùng
- Duyệt và tìm kiếm sách theo danh mục
- Xem chi tiết sách và thêm vào giỏ hàng
- Quản lý giỏ hàng (thêm, xóa, cập nhật số lượng)
- Đặt hàng và thanh toán
- Xem lịch sử đơn hàng

### Phía quản trị viên
- Dashboard thống kê doanh thu và đơn hàng
- Quản lý sách (thêm, sửa, xóa) qua Google Books API
- Quản lý danh mục sách
- Quản lý đơn hàng (cập nhật trạng thái)
- Quản lý người dùng

## Kiến trúc MVC
- **Models**: Xử lý logic nghiệp vụ và truy vấn database
- **Views**: Giao diện người dùng (HTML, CSS, JavaScript)
- **Controllers**: Xử lý request và điều phối giữa Model và View

## Bảo mật
- Sử dụng Prepared Statements để tránh SQL Injection
- Sanitize output để tránh XSS attacks
- CSRF token cho tất cả form POST
- Phân quyền người dùng (admin/user)
- Mật khẩu được hash bằng bcrypt

## Công nghệ sử dụng
- **Backend**: PHP 8.x (MVC architecture)
- **Database**: MySQL 8.x with PDO
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **API**: Google Books API v1
- **Web server**: Apache with XAMPP