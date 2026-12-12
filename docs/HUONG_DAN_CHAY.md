# Hướng dẫn cài đặt, chạy và cập nhật dự án

Áp dụng cho Windows + Laragon tại `D:\lap-trinh-ma-nguon-mo\src`. Lệnh PowerShell chạy trong **Laragon Terminal** hoặc PowerShell đã có PHP, Composer, Node.js và npm trong `PATH`. Nếu thư mục đặt ở vị trí khác, thay đường dẫn ở lệnh `cd`.

## 1. Kiểm tra công cụ và dịch vụ

```powershell
cd D:\lap-trinh-ma-nguon-mo\src
php -v
php -m | Select-String 'pdo_mysql|mbstring|openssl|fileinfo'
composer --version
node --version
npm --version
git --version
```

Cần PHP **8.3+**, Composer 2, Node.js **20.17+** (khuyến nghị 22 LTS), npm và MySQL/MariaDB đang chạy. Mở Laragon, bật **Start All**, xác nhận MySQL nghe tại `127.0.0.1:3306`. Nếu Laragon dùng bản PHP khác với `php -v`, chọn đúng PHP trong Laragon hoặc chỉnh `PATH`.

## 2. Cài mới trên database rỗng

```powershell
git clone https://github.com/danhhuit/vietnamese-nutrition-journal.git D:\lap-trinh-ma-nguon-mo\src
cd D:\lap-trinh-ma-nguon-mo\src
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
```

Nếu đã có thư mục mã nguồn, bỏ qua `git clone` và **không ghi đè** `.env`. Mở `.env`, sửa các giá trị:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nhat_ky_dinh_duong
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log
```

`DB_PASSWORD=` rỗng chỉ đúng nếu MySQL trên máy thật sự dùng mật khẩu rỗng. Nếu root đã có mật khẩu, nhập đúng mật khẩu vào `.env`; không đưa mật khẩu vào Git. Chạy:

```powershell
php artisan config:clear
php artisan nutrition:install
npm run build
```

`nutrition:install` tạo database `nhat_ky_dinh_duong` nếu chưa có, chạy migrations và seed dữ liệu demo. **Chỉ chạy trên database rỗng**: Seeder hiện tạo bản ghi mới và sẽ xung đột khóa duy nhất nếu chạy lại. `php artisan nutrition:install --fresh` hoặc `php artisan migrate:fresh --seed` xóa dữ liệu cũ; chỉ dùng cho bản demo có thể bỏ.

Sau khi cài mới, tài khoản demo: `user@dinhduong.test` ở `/login` và `admin@dinhduong.test` ở `/login/admin`, đều dùng mật khẩu ban đầu `NhatKyDemo@2026!`. Sau khi đổi mật khẩu, seeder trình diễn không ghi đè mật khẩu mới. Hãy đổi mật khẩu demo trước khi cho người khác truy cập.

Để có biểu đồ và danh sách phong phú khi demo, bản cài mới nạp thêm 16 tài khoản tên Việt hư cấu với email dạng `ten.ho@example.test`, nhật ký tối đa 28 ngày, yêu thích và truy vấn mô phỏng. Danh sách từng email và mật khẩu nằm trong `README.md`. Trên database cục bộ đã có dữ liệu danh mục, chạy riêng `php artisan db:seed --class=DemoEngagementSeeder` sau `php artisan migrate`; lệnh này đổi các tài khoản cũ `demo-XX@example.test` tại chỗ, không xóa lịch sử và không chạy ở môi trường `production`. Tài khoản `user@dinhduong.test` có nhật ký lịch sử để xem báo cáo. Các truy vấn/sự kiện mô phỏng được đánh dấu `[DEMO]`/`demo`.

## 3. Cập nhật mã khi đã có database

Sao lưu database trước khi cập nhật. Trong ứng dụng, Admin có thể vào **Hệ thống → Bảo trì và sao lưu** để tải bản sao JSON; cũng có thể dùng công cụ sao lưu MySQL của Laragon. Kiểm tra `git status` để giữ các thay đổi cục bộ:

```powershell
cd D:\lap-trinh-ma-nguon-mo\src
git status
git pull --ff-only origin main
composer install
npm ci
php artisan config:clear
php artisan migrate
npm run build
```

`git pull --ff-only` dừng nếu nhánh cục bộ phân kỳ; hãy xử lý commit cục bộ trước khi kéo tiếp. Không chạy `key:generate` hoặc sao chép lại `.env.example` trên máy đã dùng vì thay `APP_KEY` có thể khiến dữ liệu phiên/mã hóa cũ không đọc được. Không chạy `nutrition:install` hoặc `DatabaseSeeder` trên database đang có dữ liệu; chỉ `DemoEngagementSeeder` được thiết kế để nạp bổ sung và chạy lại tại môi trường demo.

## 4. Chạy ứng dụng và tác vụ nền

Terminal 1, khởi chạy web:

```powershell
cd D:\lap-trinh-ma-nguon-mo\src
php artisan serve --host=127.0.0.1 --port=8000
```

Mở [http://127.0.0.1:8000](http://127.0.0.1:8000). Nếu dùng virtual host Laragon, document root phải là `D:\lap-trinh-ma-nguon-mo\src\public`; sửa `APP_URL` theo tên miền `.test` thực tế.

Terminal 2, chạy worker **cả khi `MAIL_MAILER=log`**, vì email xác minh và khôi phục mật khẩu được xếp hàng:

```powershell
cd D:\lap-trinh-ma-nguon-mo\src
php artisan queue:work --tries=3
```

Với `MAIL_MAILER=log`, worker ghi nội dung thư vào `storage/logs/laravel.log`. Nếu muốn gửi thư thật, xem mục "Gửi email khôi phục mật khẩu" bên dưới. Terminal 3 là tùy chọn khi chỉnh CSS/JS/Blade:

```powershell
npm run dev
```

Dừng các terminal bằng `Ctrl+C`. Khi triển khai bản đã build, không cần giữ `npm run dev` chạy.

## 5. Tìm quán gần vị trí

Tùy chọn đặt `GEOAPIFY_API_KEY` trong `.env`; `GOOGLE_PLACES_API_KEY` là dự phòng. Key chỉ được dùng ở PHP phía server. Sau khi sửa key:

```powershell
php artisan config:clear
```

Trình duyệt cần được cấp quyền vị trí; Geolocation hoạt động trên `localhost` hoặc HTTPS. Không có key, trang sẽ hướng dẫn cấu hình. API lỗi/hết quota thì ứng dụng trả quán tham khảo từ database với thông báo; kết quả không khẳng định quán đang bán món cụ thể.

## 6. Kiểm tra sau cài đặt

```powershell
php artisan migrate:status
php artisan route:list
php artisan test --compact
vendor\bin\pint --test
vendor\bin\phpstan analyse --no-progress --memory-limit=1G
npm run build
composer audit
npm audit
```

Bộ test dùng SQLite trong bộ nhớ, độc lập với MySQL Laragon. Kiểm tra giao diện ở `/`, `/foods`, `/dishes`, `/restaurants`, `/login` và `/login/admin`. Đăng nhập tài khoản demo để thử nhật ký, báo cáo và màn hình quản trị.

## 7. Gửi email khôi phục mật khẩu qua Gmail

Ứng dụng hiện gửi **liên kết đặt lại mật khẩu**, không gửi mã OTP. `MAIL_MAILER=log` chỉ ghi thư vào `storage/logs/laravel.log`. Để thư đến hộp thư thật, bật xác minh 2 bước cho tài khoản Gmail gửi, tạo **App Password** trong Google Account, rồi đặt các dòng sau trong `.env` cục bộ:

```dotenv
APP_URL=http://127.0.0.1:8000
QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=APP_PASSWORD_CUA_BAN
MAIL_FROM_ADDRESS=your@gmail.com
MAIL_FROM_NAME="Dinh dưỡng Việt"
```

Thay `your@gmail.com` bằng địa chỉ Gmail gửi và `APP_PASSWORD_CUA_BAN` bằng App Password do Google cấp, không dùng mật khẩu đăng nhập Gmail. `.env` đã bị Git bỏ qua; không gửi App Password qua chat hoặc commit. Sau khi sửa `.env`, chạy `php artisan config:clear`, khởi động lại `php artisan queue:work --tries=3`, rồi thử quên mật khẩu với **một tài khoản đã đăng ký bằng email thật mà bạn nhận thư được**. Các email `@example.test` và `@dinhduong.test` chỉ dùng cho demo, không nhận thư. Nếu thử trên máy khác, đặt `APP_URL` thành địa chỉ ứng dụng mà thiết bị mở được.

Kiểm tra `php artisan queue:failed` và `storage/logs/laravel.log` nếu chưa có thư. Nếu email đã đến nhưng liên kết báo `DNS_PROBE_FINISHED_NXDOMAIN`, hãy kiểm tra `APP_URL`: với `php artisan serve --host=127.0.0.1 --port=8000`, dùng `APP_URL=http://127.0.0.1:8000`; chỉ dùng tên miền Laragon `.test` khi máy đã phân giải được tên miền đó. Chạy `php artisan config:clear`, khởi động lại queue worker, rồi yêu cầu **liên kết mới**. Xem thêm [hướng dẫn App Password của Google](https://support.google.com/accounts/answer/185833) và [hướng dẫn đặt lại mật khẩu Laravel](https://laravel.com/docs/13.x/passwords).

## 8. Xử lý lỗi thường gặp

| Hiện tượng | Cách xử lý |
| --- | --- |
| `SQLSTATE[HY000] [1045] Access denied for user root` | MySQL đã chạy nhưng tên hoặc mật khẩu trong `.env` sai. Đối chiếu tài khoản trong Laragon, sửa `DB_USERNAME` / `DB_PASSWORD`, rồi `php artisan config:clear`. |
| `php artisan optimize:clear` lỗi khi xóa `cache` | `CACHE_STORE=database` yêu cầu kết nối MySQL và bảng `cache`. Sửa kết nối trước; khi chưa có schema, dùng `php artisan config:clear` thay vì `optimize:clear`. |
| `Table ... doesn't exist` khi đăng nhập/queue | Chạy `php artisan migrate` và xác nhận `DB_DATABASE` trỏ đúng database. |
| Thư xác minh không xuất hiện | Kiểm tra terminal `queue:work`; với `MAIL_MAILER=log` xem `storage/logs/laravel.log`. |
| Giao diện không cập nhật | Chạy `npm ci`, `npm run build`, tải lại trang và xóa cache trình duyệt nếu cần. |
| Google Places 403 / Geoapify 401 hoặc 429 | Kiểm tra key, quyền API, Billing (Google), giới hạn IP hoặc quota trong trang quản trị nhà cung cấp. |
| `git pull --ff-only` bị từ chối | Xem `git status`, lưu các sửa đổi cục bộ bằng commit hoặc stash rồi giải quyết lịch sử nhánh. Không dùng lệnh xóa/reset nếu chưa sao lưu. |

## 9. Sơ đồ và tái tạo ảnh

Mở [bộ sơ đồ Use Case, Sequence và ERD](diagrams/README.md). Các SVG/PNG đã có sẵn, không cần Java để chạy web. Khi muốn sửa sơ đồ, dùng Java 17+ và PlantUML theo hướng dẫn trong thư mục sơ đồ.
