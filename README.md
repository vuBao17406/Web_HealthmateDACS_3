# 🩺 HealthMate - Hướng Dẫn Cài Đặt & Khởi Chạy Từ GitHub

Dự án **HealthMate** được phát triển trên nền tảng **Laravel 8**. Khi đẩy code lên GitHub, toàn bộ thư mục thư viện nặng như `vendor` và `node_modules` đã được tự động loại bỏ (qua file `.gitignore`) để tối ưu dung lượng repository.

Dưới đây là hướng dẫn chi tiết các bước để thiết lập và chạy dự án này trên máy tính của bạn sử dụng **XAMPP**.

---

## 📋 Yêu Cầu Hệ Thống (Prerequisites)

Trước khi cài đặt, hãy chắc chắn máy của bạn đã sẵn sàng:
* **XAMPP**: Hỗ trợ phiên bản **PHP 7.3** hoặc **PHP 8.0+** (đã khởi động Apache và MySQL).
* **Composer**: Bộ quản lý thư viện PHP ([Tải xuống tại đây](https://getcomposer.org/)).
* **Node.js & npm**: Công cụ biên dịch giao diện ([Tải xuống tại đây](https://nodejs.org/)).

---

## 🚀 Các Bước Cài Đặt Chi Tiết (Setup Steps)

### Bước 1: Tải mã nguồn về máy
Mở Terminal (Command Prompt, PowerShell hoặc Git Bash) tại thư mục `htdocs` của XAMPP (ví dụ: `C:\xampp\htdocs\` hoặc `E:\xampp\htdocs\`) và chạy lệnh clone hoặc giải nén thư mục dự án vào đây:
```bash
git clone <link_github_cua_ban>
cd healthmate
```

### Bước 2: Khôi phục thư mục `vendor` (Thư viện PHP)
Vì thư mục `vendor` không được đẩy lên GitHub, bạn cần chạy lệnh sau để Composer tự động tải lại toàn bộ các thư viện cần thiết:
```bash
composer install
```

### Bước 3: Cấu hình file môi trường `.env`
1. Tạo file cấu hình `.env` từ file mẫu `.env.example`:
   * **Trên Windows CMD:** `copy .env.example .env`
   * **Trên PowerShell/Git Bash:** `cp .env.example .env`
2. Mở file `.env` vừa tạo và chỉnh sửa cấu hình Database của XAMPP:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=healthmate  # Tên Database bạn sẽ tạo ở Bước 4
   DB_USERNAME=root        # Mặc định của XAMPP
   DB_PASSWORD=            # Mặc định của XAMPP để trống
   ```

### Bước 4: Tạo Database trên phpMyAdmin
1. Mở **XAMPP Control Panel** -> nhấn **Start** cả Apache và MySQL.
2. Truy cập [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/).
3. Nhấp vào **New** (Mới) -> Nhập tên cơ sở dữ liệu là `healthmate` (khớp với file `.env` ở Bước 3) -> Chọn **Create** (Tạo).

### Bước 5: Khởi tạo Application Key
Chạy lệnh sau để sinh mã khóa bảo mật cho dự án:
```bash
php artisan key:generate
```

### Bước 6: Chạy Migrations tạo các bảng dữ liệu
Tạo cấu trúc bảng tự động vào database vừa tạo bằng lệnh:
```bash
php artisan migrate
```
*(Nếu dự án có sẵn dữ liệu mẫu, bạn có thể chạy: `php artisan migrate --seed`)*

### Bước 7: Khôi phục thư mục `node_modules` & Biên dịch giao diện (Tùy chọn)
Chạy các lệnh dưới đây nếu giao diện hiển thị bị lỗi hoặc thiếu CSS/JS:
```bash
npm install
npm run dev
```

---

## 💻 Cách Khởi Chạy Website (Run Website)

Bạn có thể chạy dự án bằng một trong hai cách dưới đây:

### Cách 1: Sử dụng Laravel Development Server (Nhanh & Khuyên dùng)
1. Tại thư mục dự án, chạy lệnh:
   ```bash
   php artisan serve
   ```
2. Mở trình duyệt và truy cập:
   👉 **[http://localhost:8000](http://localhost:8000)** (hệ thống sẽ tự động chuyển hướng sang trang quản trị `/admin`).

---

### Cách 2: Chạy trực tiếp qua Apache của XAMPP
1. Đảm bảo thư mục dự án nằm trong thư mục `htdocs` của XAMPP (ví dụ: `C:\xampp\htdocs\healthmate`).
2. Mở trình duyệt và truy cập theo đường dẫn:
   👉 **[http://localhost/healthmate/public](http://localhost/healthmate/public)**

---

## ⚙️ Các Lệnh Xử Lý Lỗi Cache Thường Gặp
Nếu gặp lỗi không cập nhật cấu hình hoặc giao diện, hãy chạy các lệnh sau để xóa bộ nhớ đệm:
* **Xóa cache cấu hình:** `php artisan config:clear`
* **Xóa cache routes:** `php artisan route:clear`
* **Xóa cache views:** `php artisan view:clear`
