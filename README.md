# Nhật ký dinh dưỡng Việt

Ứng dụng web để tra cứu giá trị dinh dưỡng của thực phẩm và món Việt, ghi lại bữa ăn, theo dõi mục tiêu cá nhân và tìm quán ăn gần vị trí hiện tại. Người dùng quản lý nhật ký của mình; quản trị viên quản lý danh mục, tài khoản và vận hành hệ thống qua cổng riêng.

## Chức năng

| Khu vực | Khả năng chính |
| --- | --- |
| Tra cứu | Tìm thực phẩm, món Việt và quán ăn; xem năng lượng, thành phần dinh dưỡng, nguyên liệu và khẩu phần; so sánh món và lưu mục yêu thích. |
| Sức khỏe | Lập hồ sơ thể trạng, tính BMI/BMR/TDEE, đặt mục tiêu calo và macro, nhận gợi ý món theo năng lượng còn lại. |
| Nhật ký | Ghi món theo bốn bữa, lượng nước và cân nặng; theo dõi tiến độ và cảnh báo dinh dưỡng, dị ứng. |
| Báo cáo | Xem biểu đồ, thống kê theo khoảng ngày và tải báo cáo PDF. Mỗi lần xuất PDF giới hạn tối đa 90 ngày. |
| Quán quanh tôi | Tìm địa điểm sau khi cấp quyền vị trí; kết quả lấy từ Geoapify Places hoặc Google Places nếu được cấu hình. |
| Quản trị | Quản lý thực phẩm, món, quán, danh mục, người dùng, cấu hình, nhật ký thao tác, chế độ bảo trì và bản sao lưu. Các danh sách có bộ lọc theo thuộc tính phù hợp. |

Giao diện hỗ trợ tiếng Việt và tiếng Anh, chế độ sáng/tối và thông báo trong ứng dụng. Tên món và tên riêng trong dữ liệu vẫn giữ nguyên ngôn ngữ gốc.

Khi đăng ký, đặt lại hoặc đổi mật khẩu, hệ thống yêu cầu **12–128 ký tự**, có chữ hoa, chữ thường, chữ số và ký tự đặc biệt; trường xác nhận phải khớp. Sau khi đặt lại thành công, người dùng đăng nhập bằng mật khẩu mới. Tài khoản bị khóa vẫn cần Admin mở khóa trước khi đăng nhập; màn hình thông báo rõ trạng thái này.

## Công nghệ

- **Backend:** PHP 8.3+, Laravel 13, MySQL/MariaDB, Laravel Queue dùng database driver.
- **Frontend:** Blade, Tailwind CSS 4, Alpine.js, Chart.js; tài nguyên được đóng gói bằng PostCSS và esbuild.
- **Báo cáo:** DomPDF.
- **Kiểm tra mã:** PHPUnit, Laravel Pint, Larastan/PHPStan.

## Yêu cầu môi trường

- PHP 8.3+ với các extension Laravel yêu cầu, đặc biệt `pdo_mysql`, `mbstring`, `openssl` và `fileinfo`.
- Composer 2, Node.js 20.17+ và npm.
- MySQL hoặc MariaDB đang chạy. Với Laragon mặc định, địa chỉ thường là `127.0.0.1:3306`.

Xem [hướng dẫn cài đặt và xử lý lỗi trên Laragon](docs/HUONG_DAN_CHAY.md) nếu cần các bước chi tiết cho Windows.

## Cài đặt lần đầu

Các lệnh dưới đây dùng PowerShell. Sau khi clone, thực hiện trong thư mục dự án:

```powershell
git clone https://github.com/danhhuit/vietnamese-nutrition-journal.git
cd vietnamese-nutrition-journal
composer install
npm ci
Copy-Item .env.example .env
php artisan key:generate
```

Sửa `.env` cho đúng MySQL trên máy. Ví dụ khi chạy bằng `php artisan serve`:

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

`DB_PASSWORD` chỉ để rỗng nếu tài khoản MySQL thực sự không có mật khẩu. Lệnh `nutrition:install` tạo database nếu cần, chạy migration và nạp dữ liệu mẫu; **chỉ chạy trên database mới, rỗng**:

```powershell
php artisan config:clear
php artisan nutrition:install
npm run build
```

Mở hai terminal để chạy ứng dụng và worker xử lý email xác minh, đặt lại mật khẩu:

```powershell
# Terminal 1
cd D:\lap-trinh-ma-nguon-mo\src
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2
cd D:\lap-trinh-ma-nguon-mo\src
php artisan queue:work --tries=3
```

MySQL của Laragon phải đang chạy trước hai lệnh trên. Nếu cổng 8000 đã có web server của dự án, mở trang trực tiếp thay vì chạy thêm một tiến trình trùng cổng. Chỉ chạy `npm run build` khi vừa sửa mã giao diện; không cần `migrate:fresh --seed` để khởi động lại database đang có dữ liệu.

Truy cập [http://127.0.0.1:8000](http://127.0.0.1:8000). Người dùng đăng nhập tại `/login`; quản trị viên đăng nhập tại `/login/admin`. Các ô mật khẩu có nút hình con mắt để hiện/ẩn ký tự. Khi dùng `MAIL_MAILER=log`, nội dung email được ghi vào `storage/logs/laravel.log` sau khi worker xử lý. Để gửi liên kết đặt lại mật khẩu đến hộp thư thật, xem [cấu hình Gmail SMTP và App Password](docs/HUONG_DAN_CHAY.md#7-gửi-email-khôi-phục-mật-khẩu-qua-gmail). Dòng `DONE` của `queue:work` xác nhận job gửi đã xử lý thành công, không xác nhận thư đã vào Inbox; hãy kiểm tra đúng địa chỉ nhận, mục Spam và thư trả về. Địa chỉ nhận phải thuộc một tài khoản đã đăng ký trong ứng dụng; `MAIL_FROM_ADDRESS` chỉ là địa chỉ gửi.

Seeder tạo hai tài khoản **chỉ dành cho môi trường demo**:

| Vai trò | Email | Mật khẩu ban đầu |
| --- | --- | --- |
| Người dùng | `user@dinhduong.test` | `NhatKyDemo@2026!` |
| Quản trị viên | `admin@dinhduong.test` | `NhatKyDemo@2026!` |

Đổi mật khẩu hoặc xóa tài khoản mẫu trước khi cho người khác truy cập.

### Dữ liệu trình diễn

Khi cài mới, `DatabaseSeeder` nạp thêm **16 tài khoản mô phỏng** với tên Việt và địa chỉ email theo cấu trúc tên người. Tên và email chỉ là danh tính giả lập; miền `example.test` không nhận thư thật. Mỗi tài khoản có nhật ký tối đa 28 ngày với bốn bữa/ngày, nước uống, cân nặng định kỳ và các mục yêu thích. Tài khoản `user@dinhduong.test` cũng có dữ liệu những ngày trước để xem biểu đồ và xuất báo cáo ngay sau khi đăng nhập.

| Tên tài khoản demo | Email | Trạng thái |
| --- | --- | --- |
| Nguyễn Thị Lan | `lan.nguyen@example.test` | Hoạt động |
| Trần Văn Minh | `minh.tran@example.test` | Hoạt động |
| Lê Hoàng Anh | `anh.le@example.test` | Hoạt động |
| Phạm Ngọc Mai | `mai.pham@example.test` | Hoạt động |
| Võ Quốc Bảo | `bao.vo@example.test` | Hoạt động |
| Đặng Thu Hà | `ha.dang@example.test` | Hoạt động |
| Bùi Thanh Tùng | `tung.bui@example.test` | Đã khóa |
| Đỗ Mỹ Linh | `linh.do@example.test` | Hoạt động |
| Hồ Đức Long | `long.ho@example.test` | Hoạt động |
| Nguyễn Khánh Vy | `vy.nguyen@example.test` | Hoạt động |
| Trương Gia Huy | `huy.truong@example.test` | Hoạt động |
| Phan Ngọc Hân | `han.phan@example.test` | Hoạt động |
| Mai Tuấn Kiệt | `kiet.mai@example.test` | Hoạt động |
| Dương Bảo Trâm | `tram.duong@example.test` | Đã khóa |
| Lý Minh Khang | `khang.ly@example.test` | Hoạt động |
| Cao Thị Hương | `huong.cao@example.test` | Hoạt động |

**Cả 18 tài khoản mẫu** (16 tài khoản trên, người dùng và Admin) được tạo ban đầu với mật khẩu chung `NhatKyDemo@2026!`. Sau khi đổi mật khẩu, hãy dùng mật khẩu mới của tài khoản đó. Hai tài khoản ở trạng thái **Đã khóa** cần Admin mở khóa trước khi đăng nhập. Đây là mật khẩu công khai cho môi trường demo; không triển khai các tài khoản này ra môi trường thật.

Lượt tra cứu mô phỏng có tiền tố `[DEMO]`; sự kiện trong nhật ký thao tác có loại `demo` và nhãn **mô phỏng**. Món trong nhật ký dùng `source=demo`; trang nhật ký, báo cáo và dashboard Admin hiển thị thông báo khi số liệu có dữ liệu này. Đây là dữ liệu tạo bằng mã để thử giao diện và báo cáo, **không phải hoạt động người dùng hoặc số liệu sức khỏe có thật**.

Với database cục bộ đã có danh mục thực phẩm, món và quán, có thể bổ sung riêng dữ liệu trình diễn mà không xóa bản ghi cũ:

```powershell
php artisan db:seed --class=DemoEngagementSeeder
```

Seeder không chạy trong `APP_ENV=production`. Chạy lại trong cùng ngày không nhân đôi các bản ghi demo; những ngày sau, seeder bổ sung ngày mới để duy trì khoảng dữ liệu gần đây. Không dùng lệnh này trên môi trường chứa dữ liệu thật.

Nếu database cục bộ đã có các email cũ dạng `demo-XX@example.test`, seeder đổi **chính những tài khoản đó** sang tên/email ở bảng trên, giữ nguyên ID và lịch sử. Chạy lại `DemoEngagementSeeder` **không ghi đè mật khẩu đã được đổi**; chỉ `migrate:fresh --seed` tạo lại tài khoản và mật khẩu ban đầu.

### Kịch bản demo 12–15 phút

Xem [lời thuyết trình đầy đủ và câu hỏi phản biện theo từng phần](docs/KICH_BAN_THUYET_TRINH.md) để chuẩn bị nội dung nói, thao tác trên màn hình và phương án khi dịch vụ ngoài không sẵn sàng.

Chuẩn bị: mở hai terminal web/queue như trên, mở `http://127.0.0.1:8000`, kiểm tra tài khoản mẫu còn đăng nhập bằng mật khẩu ban đầu hoặc dùng mật khẩu đã đổi. Bản dữ liệu cục bộ hiện có 51 thực phẩm, 31 món, 16 quán, 18 tài khoản và nhật ký mẫu; số lượng có thể thay đổi khi nạp thêm dữ liệu. Chỉ các tài khoản demo được nạp sẵn mới có dữ liệu lịch sử. Trình bày rõ số liệu tương tác và nhật ký có gắn nhãn mô phỏng.

| Thứ tự | Vai trò / màn hình | Thao tác trình diễn và điều cần nói |
| --- | --- | --- |
| 1 | Khách, `/` | Giới thiệu mục tiêu ứng dụng, slide món Việt, điều hướng và chế độ sáng/tối. |
| 2 | Khách, `/foods` | Tìm **Gạo tẻ**; lọc, xem số kết quả và giá trị dinh dưỡng trên 100 g, chỉ rõ nguồn dữ liệu hoặc nhãn ước tính. |
| 3 | Khách, `/dishes` | Tìm **Phở bò** hoặc **Bún bò Huế**; xem khẩu phần, quy đổi gram, thành phần và nơi có món. |
| 4 | Khách, `/calculator` | Nhập số đo mẫu để giải thích BMI, BMR, TDEE và tỷ lệ macro. |
| 5 | Người dùng, `/login` | Đăng nhập `user@dinhduong.test`; mở hồ sơ thể trạng, nêu mục tiêu calo và giới hạn dinh dưỡng cá nhân. |
| 6 | Người dùng, `/suggestions` | Xem gợi ý theo calo còn lại và mục tiêu; giải thích kết quả thay đổi theo nhật ký trong ngày. |
| 7 | Người dùng, `/journal` | Ghi nhanh một món vào một trong bốn bữa, thêm nước, xem thanh tiến độ cập nhật; xem các ngày đã có dữ liệu mẫu. |
| 8 | Người dùng, `/favorites` và `/reports` | Lưu món yêu thích, xem biểu đồ 7–28 ngày và tải PDF trong giới hạn tối đa 90 ngày mỗi lần. Chỉ rõ bản ghi demo không phải dữ liệu sức khỏe thật. |
| 9 | Người dùng, `/restaurants/google` | Cấp quyền vị trí, chọn bán kính rồi tìm quán gần đây. Nếu API ngoài lỗi hoặc chưa có key, giới thiệu danh sách quán tham khảo và thông báo fallback. |
| 10 | Admin, `/login/admin` | Đăng xuất user, đăng nhập `admin@dinhduong.test`; mở menu ba gạch, xem dashboard và số liệu mẫu có nhãn. |
| 11 | Admin, `/admin/users` | Lọc theo trạng thái; chỉ ra nhãn xanh **Đang hoạt động** và đỏ **Đã khóa**. Mở một tài khoản, xem nhật ký; có thể mở khóa tài khoản mẫu nếu cần thử đăng nhập. |
| 12 | Admin, `/admin/foods`, `/admin/dishes`, `/admin/restaurants` | Thử bộ lọc theo nhóm/nguồn gốc/kcal, đặc tính món và khu vực/giá; mở màn hình sửa để cho thấy quyền quản lý danh mục. |
| 13 | Admin, `/admin/activity` và `/admin/system` | Lọc nhật ký thao tác, giới thiệu chức năng sao lưu và bảo trì. Chỉ bật bảo trì nếu cần minh họa, rồi tắt ngay trước khi kết thúc. |

Luồng email đặt lại mật khẩu là phần demo tùy chọn: chỉ thử với tài khoản đã đăng ký bằng email thật có thể nhận thư, `MAIL_MAILER=smtp` hợp lệ và queue worker đang chạy. Email demo đuôi `.test` không dùng để kiểm tra giao thư thật.

## Cấu hình tùy chọn

| Biến môi trường | Mục đích |
| --- | --- |
| `GEOAPIFY_API_KEY` | Bật tìm quán trực tiếp bằng Geoapify Places. |
| `GOOGLE_PLACES_API_KEY` | Nguồn dự phòng khi Geoapify không khả dụng. |
| `MAIL_MAILER` và các biến `MAIL_*` | Đổi từ ghi email vào log sang SMTP khi cần gửi email thật. |
| `APP_URL` | Địa chỉ ứng dụng dùng để tạo liên kết trong email. Với `php artisan serve --host=127.0.0.1 --port=8000`, đặt `APP_URL=http://127.0.0.1:8000`. Chỉ dùng tên miền Laragon `.test` nếu máy mở được tên miền đó. |

API key được đọc ở phía PHP; không đưa vào JavaScript hay commit `.env`. Nếu chưa có key địa điểm, người dùng vẫn xem được danh mục quán lưu trong database. Sau khi đổi cấu hình, chạy `php artisan config:clear` và khởi động lại queue worker nếu đã sửa cấu hình email.

## Cập nhật bản đang sử dụng

Sao lưu dữ liệu và kiểm tra thay đổi cục bộ trước khi kéo mã. **Giữ nguyên `.env` và `APP_KEY`**; chạy migration tăng dần để bảo toàn database:

```powershell
git pull --ff-only origin main
composer install
npm ci
php artisan config:clear
php artisan migrate
npm run build
```

Khởi động lại web server và queue worker sau khi cập nhật. Không dùng `nutrition:install --fresh` hoặc `migrate:fresh` trên database có dữ liệu cần giữ.

## Kiểm thử và phát triển

```powershell
php artisan test
vendor\bin\pint --test
vendor\bin\phpstan analyse --no-progress --memory-limit=1G
npm run build
composer audit
npm audit
```

Bộ test dùng SQLite in-memory, độc lập với MySQL cục bộ. Khi chỉnh giao diện, dùng `npm run dev` để tự đóng gói lại CSS/JavaScript.

## Cấu trúc dự án

| Thư mục | Nội dung |
| --- | --- |
| `app/Http/Controllers` | Xử lý HTTP cho người dùng và quản trị viên. |
| `app/Services` | Công thức dinh dưỡng, gợi ý món, tìm quán và sao lưu. |
| `database/migrations`, `database/seeders` | Schema và dữ liệu khởi tạo. |
| `resources/views`, `resources/js`, `resources/css` | Giao diện Blade và tài nguyên frontend. |
| `routes` | Route web, xác thực và lệnh Artisan. |
| `tests` | Kiểm thử Feature và Unit. |
| `docs` | Hướng dẫn vận hành và tài liệu thiết kế chi tiết. |

## Dữ liệu và vận hành

Một phần dữ liệu thực phẩm được đối chiếu với **Bảng thành phần thực phẩm Việt Nam 2017**; các giá trị món ăn và bản ghi chưa được đối chiếu đầy đủ là số liệu ước tính. Giao diện hiển thị mức độ xác minh để người dùng phân biệt. Dữ liệu quán trong database là danh mục tham khảo; kết quả tìm quanh vị trí phụ thuộc độ phủ và hạn mức của nhà cung cấp API. Thông tin dinh dưỡng và món đang bán cần được kiểm tra trước khi đưa ra quyết định thực tế.

Ứng dụng lưu snapshot năng lượng và macro khi ghi bữa ăn để lịch sử không đổi theo bản ghi món gốc. Admin có thể bật chế độ bảo trì và tải hoặc phục hồi bản sao dữ liệu trong mục **Hệ thống**. Khi bảo trì, người dùng thông thường nhận trang HTTP 503; quản trị viên vẫn đăng nhập tại `/login/admin` để mở lại ứng dụng. Bảo quản bản sao lưu và `.env` ngoài repository.
