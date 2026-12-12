# Nhật ký dinh dưỡng & Gợi ý quán ăn món Việt

![Laravel](https://img.shields.io/badge/Laravel-13-red) ![PHP](https://img.shields.io/badge/PHP-8.3%2B-blue) ![Tests](https://img.shields.io/badge/tests-PHPUnit-green)

Tài liệu: [Laravel](https://laravel.com/docs) · [Geoapify Places API](https://apidocs.geoapify.com/docs/places/) · [Tailwind CSS](https://tailwindcss.com/docs) · [Alpine.js](https://alpinejs.dev/start-here)

Ngôn ngữ giao diện: 🇻🇳 Tiếng Việt · 🇬🇧 English. Điều hướng, thông báo nghiệp vụ, cảnh báo dinh dưỡng và nhãn báo cáo PDF có bản dịch tương ứng; tên riêng và tên món trong dữ liệu được giữ nguyên.

## Sơ đồ phục vụ báo cáo và phản biện

[Bộ sơ đồ UML/ERD](docs/diagrams/README.md) có **2 Use Case Diagram**, **5 Sequence Diagram** và **2 phần ERD** dựa trên routes, controller/service và migrations của mã hiện tại. Mỗi sơ đồ có nguồn PlantUML chỉnh sửa được, SVG vector và PNG; toàn bộ dùng màu đơn sắc và font Segoe UI. Xem [hướng dẫn chạy và nâng cấp đầy đủ](docs/HUONG_DAN_CHAY.md) trước khi chạy lệnh có tác động đến database.

Tiêu đề trên cả 9 hình theo mẫu **[Tên tiếng Anh sơ đồ] - [Chức năng]**, ví dụ `Sequence Diagram - Đăng ký và gửi thư xác minh`.

**Mã mới nhất đã đối chiếu ngày 12/12/2026:** cập nhật từ `origin/main` tại `eb8e85f` trước khi tạo bộ sơ đồ. Phân quyền hiện hành chỉ gồm `user` và `admin` qua `users.role`; `permission_groups` là bảng tương thích dữ liệu cũ, không còn menu nhóm quyền hoạt động.

## Cập nhật vận hành tháng 12/2026

- Đã hợp nhất mã mới nhất của `origin/main` với các thay đổi cục bộ. Email xác minh và đặt lại mật khẩu được gửi qua database queue; chạy `php artisan queue:work` trong terminal riêng sau khi cấu hình SMTP. `MAIL_MAILER=log` chỉ ghi email vào log khi trình diễn cục bộ.
- Kết quả tìm quán quanh vị trí được cache trong 20 phút theo tọa độ làm tròn 3 chữ số, bán kính, nhu cầu, tên món và ngôn ngữ. Khi Geoapify lỗi, ứng dụng thử Google Places nếu có key; khi cả hai không khả dụng, trang hiển thị quán tham khảo từ database kèm thông báo.
- Xuất PDF chỉ chấp nhận khoảng tối đa 90 ngày mỗi lần. Nhật ký đã lưu tên, kcal và macro tại thời điểm ghi; khóa ngoại món/thực phẩm cho phép xóa nhưng vẫn giữ snapshot. Tài khoản mới chưa có hồ sơ thể trạng được hướng dẫn thiết lập trước khi cá nhân hóa.
- Seeder tạo một tài khoản quản trị và một tài khoản người dùng mẫu. Route tìm quán có giới hạn tốc độ; bảng nhật ký đã có unique index `(user_id, logged_on)` và các cột tên không dấu đã có index.
- Huy hiệu nguồn ở trang chi tiết thực phẩm phân biệt dữ liệu đã đối chiếu đầy đủ với dữ liệu ước tính hoặc đối chiếu một phần.
- Ghi nhanh món, đổi trạng thái yêu thích và thêm/bớt nước dùng `fetch()` với CSRF, cập nhật ngay calo, tỷ lệ macro, nước và cảnh báo; form HTML vẫn hoạt động khi JavaScript tắt. Nút gửi được khóa trong lúc xử lý; danh sách món/thực phẩm và tìm quán hiển thị loading skeleton.
- Dashboard Admin cache số liệu tổng quan 30 phút và xóa cache ngay khi bản ghi người dùng, thực phẩm, món, quán hoặc nhật ký thay đổi. Thông báo nghiệp vụ, lỗi API và backup/restore cùng nhãn PDF được dịch qua `lang/vi.json` và `lang/en.json`.
- Ba slider trang chủ dùng khung cố định theo breakpoint, chuyển mờ 700 ms, tự chạy và dừng khi rê chuột. Hero đầu trang cao hơn trên điện thoại để tiêu đề, ảnh và nút điều hướng không chồng nhau; ảnh dùng `object-cover` nên chuyển slide không đổi chiều cao.
- Đăng nhập người dùng ở `/login`, đăng nhập quản trị ở `/login/admin`. Chỉ tài khoản có vai trò `admin` được vào cổng quản trị. Tài khoản từng được cấp quyền qua nhóm cũ đăng nhập theo vai trò hiện có. Quản trị viên có thể tìm, khóa/mở khóa và đổi mật khẩu người dùng. Dashboard Admin hiển thị số hồ sơ sức khỏe đã/chưa thiết lập, và menu quản trị mở bằng ngăn kéo bên trái.
- Chuông thông báo của hai vai trò lưu vào bảng `notifications`, làm mới mỗi 5 giây và tải lại ngay sau thao tác AJAX. Thông báo được tạo khi thao tác thành công; Admin nhận thêm thông báo khi có đăng ký mới. Mục **Xem tất cả thông báo** mở lịch sử có phân trang và hỗ trợ đánh dấu đã đọc. Lịch sử và API chỉ trả thông báo thuộc tài khoản đang đăng nhập. Đây là cơ chế polling gần thời gian thực, không cần WebSocket riêng.

Giới hạn hiện tại: tên thực phẩm, món ăn và quán trong dữ liệu mẫu là tên tiếng Việt; báo cáo PDF tiếng Anh giữ nguyên các tên riêng này. Tìm quán trực tiếp cần API key hợp lệ và quota từ nhà cung cấp.

Ứng dụng web responsive phục vụ đồ án học phần Lập trình mã nguồn mở. Người dùng có thể tra cứu dinh dưỡng thực phẩm/món Việt, tính nhu cầu cá nhân, tìm quán bán món, ghi nhật ký 4 bữa và theo dõi báo cáo. Giao diện lấy cảm hứng từ [Foodwagon của ThemeWagon](https://preview.themewagon.com/foodwagon/v1.0.0/): nền kem, hero vàng ấm, nút cam, ảnh món ăn lớn, ô tìm kiếm nổi và thẻ danh mục rõ ràng. Xanh lá được dùng cho tín hiệu dinh dưỡng và trạng thái thành công. Khu vực quản trị gồm hệ thống, người dùng, danh mục và nhật ký thao tác.

Giao diện và báo cáo PDF dùng **Source Sans Pro**. Phông chữ được đóng gói cùng dự án và dùng được khi ngoại tuyến. Giấy phép SIL Open Font License nằm trong `public/fonts/source-sans-pro`.

Trang chủ dùng 19 ảnh món Việt và mặt tiền quán do người dùng cung cấp, được lưu cục bộ trong `public/images/slides`. Slider đầu trang dùng 5 ảnh, carousel món dùng 12 ảnh và carousel quán dùng 7 ảnh nên không phụ thuộc dịch vụ ảnh bên ngoài. Mục **Yêu thích** nằm trên navbar của người dùng; trang hồ sơ người dùng chỉ giữ lối tắt **Hồ sơ thể trạng**, còn Admin không hiển thị các tiện ích dinh dưỡng dành cho người dùng.

> Một số thực phẩm đã được đối chiếu với bảng thành phần 2017 theo mã và trang PDF. Các dòng khác và dinh dưỡng món vẫn là ước tính minh họa. Quán có địa chỉ được kiểm tra qua Michelin Guide; giá chưa xác minh không được hiển thị thành giá thật.

Nguyễn Quốc An kiểm tra bản cập nhật trên Windows với Laragon, xác nhận ảnh món Việt và quán ăn hiển thị, rồi đưa bản cập nhật vào dự án qua [PR #2](https://github.com/danhhuit/vietnamese-nutrition-journal/pull/2).

## Công nghệ

- PHP 8.3+, Laravel 13, MySQL 8/MariaDB tương thích.
- Blade, Tailwind CSS 4, Alpine.js, Chart.js.
- DomPDF để xuất báo cáo.
- PHPUnit, Laravel Pint và Larastan/PHPStan.
- PostCSS + esbuild để đóng gói frontend, không cần Vite dev server.

## Phạm vi chức năng

Các module chính và nhiều chức năng mở rộng trong đặc tả đã được triển khai. Những tiện ích cần dữ liệu tọa độ/giờ mở cửa đã được ẩn trên bộ dữ liệu quán đã xác minh địa chỉ để tránh trả kết quả sai.

### 25 chức năng bắt buộc

| Module | Chức năng |
| --- | --- |
| Tra cứu | 1.1 lọc thực phẩm; 1.2 bảng dinh dưỡng; 1.3 món Việt và nguyên liệu; 1.4 quy đổi khẩu phần; 1.5 tìm kiếm không dấu; 1.6 BMI/BMR/TDEE/Macro. |
| Quán ăn | 2.1 danh sách quán; 2.2 quán bán món; 2.3 thực đơn; 2.4 lọc theo mục tiêu; 2.5 gợi ý theo calo còn lại; 2.6 ghi nhanh món từ quán. |
| Nhật ký | 3.1 hồ sơ thể trạng; 3.2 hạn mức cá nhân; 3.3 CRUD bốn bữa; 3.4 tổng hợp Kcal/Macro; 3.5 cảnh báo calo, natri, đường và chất béo. |
| Báo cáo | 4.1 biểu đồ calo và macro; 4.2 báo cáo tuần, món/quán thường dùng. |
| Tài khoản | 5.1 đăng ký/đăng nhập; 5.2 hồ sơ; 5.3 giới thiệu và nguồn dữ liệu. |
| Admin | 6.1 CRUD thực phẩm, món, nhóm, khẩu phần, dị ứng; 6.2 CRUD quán và thực đơn; 6.3 khóa/mở tài khoản. |

### 15 chức năng tùy chọn

- 1.7 so sánh hai món/thực phẩm; 1.8 yêu thích; 1.9 cảnh báo dị ứng.
- 2.7 lọc khu vực, mức giá; 2.8 bản đồ, chỉ đường; 2.9 quán yêu thích. Dữ liệu giờ mở cửa và tọa độ chưa xác minh độc lập nên bộ lọc giờ và xếp hạng khoảng cách không bật trên dữ liệu mẫu.
- 3.6 mục tiêu cân nặng; 3.7 nhật ký nước; 3.8 nhắc bữa ăn/uống nước bằng Web Notification.
- 4.3 biểu đồ cân nặng; 4.4 xuất PDF theo khoảng ngày.
- 5.4 khôi phục mật khẩu; 5.5 tiếng Việt/tiếng Anh cho điều hướng chính và chế độ tối.
- 6.4 cấu hình hệ số vận động, sàn/điều chỉnh calo, macro và ngưỡng cảnh báo; 6.5 dashboard thống kê tổng quan.

## Ảnh cho danh mục món và quán

Trong Admin, mở **Món Việt** hoặc **Quán ăn**, chọn **Sửa**, dán URL HTTPS trỏ trực tiếp đến tệp ảnh vào ô **URL ảnh** rồi lưu. Ảnh đã lưu được ưu tiên trên cả trang danh sách và trang chi tiết. Ảnh thiếu hoặc tải lỗi sẽ hiển thị ảnh có sẵn với nhãn **Ảnh minh họa**.

Khi muốn đưa ảnh đã được phép sử dụng vào Git, lưu ảnh ở `public/images/catalog` và thêm mục theo đúng tên trong `config/catalog_media.php`. Ví dụ, trong mảng `dishes`, thêm `'Bún chả' => 'images/catalog/bun-cha.jpg'`. Đường dẫn này dùng cho cả dữ liệu hiện có và dữ liệu mẫu mới, không cần chạy seed lại. Nếu đã nhập URL trong Admin, xóa giá trị trong ô URL để dùng ảnh đóng gói.

## Dữ liệu mẫu

Seeder tạo sẵn:

- 15 nhóm thực phẩm, 51 nguyên liệu/thực phẩm, 31 món Việt và 8 đơn vị khẩu phần.
- 16 quán ăn có địa chỉ TP. Hồ Chí Minh và liên kết nguồn Michelin Guide; mỗi quán gắn món đã đối chiếu, giá chưa xác minh để trống.
- 6 nhãn dị ứng, cấu hình công thức, nhật ký/nước/cân nặng minh họa.
- Tổng dữ liệu thực phẩm + món: 82 mục.

### Nguồn dữ liệu và giới hạn xác minh

- **46/51 giá trị năng lượng** đã đối chiếu với **Bảng thành phần thực phẩm Việt Nam 2017** (PDF do người dùng cung cấp, 304 trang), tính trên 100 g phần ăn được. Trong đó, 38 dòng có thêm các thành phần chính được đối chiếu; 8 dòng chỉ có năng lượng được đối chiếu, các thành phần còn lại ghi là ước tính. Trường `source` ghi mã thực phẩm và trang PDF. Ví dụ khoai lang mã `02008` là **124 Kcal/100 g**, khác bảng 2007 (119 Kcal); giao diện dùng con số của bảng 2017 cho bản ghi này.
- [Bảng thành phần 2007 của FAO](https://www.fao.org/fileadmin/templates/food_composition/documents/pdf/VTN_FCT_2007.pdf) và [công cụ Viện Dinh dưỡng](https://viendinhduong.vn/vi/cong-cu-va-tien-ich/gia-tri-dinh-duong-thuc-pham) dùng để đối chiếu. [Vietnamese Foods](https://www.kaggle.com/datasets/quandang/vietnamese-foods) và [VinaFood21](https://www.kaggle.com/datasets/sonbui25/vinafood21) chỉ tham khảo nhận diện món, không phải bảng thành phần dinh dưỡng.
- Địa chỉ 16 quán mẫu được kiểm tra trên Michelin Guide, liên kết ở từng trang quán. Trang **Tìm quán phù hợp quanh bạn** chỉ gửi tọa độ sau khi người dùng cấp quyền, ưu tiên Geoapify Places (Google Places là dự phòng) để lấy tối đa 20 quán trong bán kính 0,5–10 km và xếp gần đến xa. Từ trang chi tiết món, nút **Tìm quán quanh tôi** chuyển tên món sang tìm kiếm địa điểm; cần kiểm tra thực đơn thực tế vì tên quán không xác nhận món đang bán. Tọa độ và kết quả chỉ dùng cho phản hồi hiện tại, không được lưu vào database.
- Với bản cài đặt cần nâng cấp schema, chạy `php artisan migrate` để áp dụng các migration còn thiếu. Việc bỏ chức năng nhóm quyền giữ lại dữ liệu cũ để các bản sao lưu vẫn tương thích.

Tài khoản demo:

| Vai trò | Email | Mật khẩu |
| --- | --- | --- |
| Admin | `admin@dinhduong.test` | `Admin@123` |
| Người dùng | `user@dinhduong.test` | `User@123` |

Hãy đổi mật khẩu nếu dùng ngoài môi trường trình diễn cục bộ.

## Cài đặt trên Laragon

### 1. Yêu cầu

- Laragon đang chạy MySQL trên `127.0.0.1:3306`.
- Tài khoản MySQL mặc định: `root`, mật khẩu rỗng. Nếu máy đã đổi mật khẩu root, cập nhật `DB_PASSWORD` trong `.env` hoặc dùng `Menu > MySQL > Reset root password` của Laragon.
- PHP 8.3+, Composer 2, Node.js 20.17+ (khuyến nghị 22 LTS) và npm.

### 2. Cài dependency và môi trường

Mở Laragon Terminal hoặc PowerShell:

```powershell
cd D:\lap-trinh-ma-nguon-mo\src
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
# Chỉ chạy lần đầu, khi APP_KEY trong .env đang rỗng:
php artisan key:generate
npm ci
npm run build
```

File `.env.example` đã cấu hình sẵn:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nhat_ky_dinh_duong
DB_USERNAME=root
DB_PASSWORD=
GEOAPIFY_API_KEY=
GOOGLE_PLACES_API_KEY=
```

Nếu dùng `php artisan serve`, đặt `APP_URL=http://127.0.0.1:8000` trong `.env`. Nếu dùng virtual host Laragon, giữ tên miền `.test` trỏ vào `src/public`. Không tạo lại `APP_KEY` hoặc ghi đè `.env` khi cập nhật dự án đã có dữ liệu.

Để bật tìm quán quanh vị trí hiện tại, tạo project miễn phí tại [Geoapify My Projects](https://myprojects.geoapify.com/), sao chép key vào `GEOAPIFY_API_KEY`, rồi chạy `php artisan config:clear`. Ứng dụng ưu tiên Geoapify; `GOOGLE_PLACES_API_KEY` chỉ là phương án dự phòng nếu chưa cấu hình Geoapify. Cả hai key chỉ được dùng phía server, không đưa vào JavaScript hay commit `.env`.

Geoapify Free hiện có hạn mức theo ngày và yêu cầu hiển thị ghi công Geoapify/nguồn dữ liệu; giao diện kết quả đã có dòng ghi công này. Nếu Geoapify trả `401/403`, kiểm tra key đã sao chép đầy đủ và restriction của key. Nếu trả `429`, kiểm tra Usage & statistics hoặc chờ hạn mức ngày mới.

Nếu dùng Google và nhận `403 PERMISSION_DENIED`, kiểm tra trong đúng project chứa API key: Billing đã liên kết; **Places API (New)** đang ở trạng thái Enabled; API restriction của key có **Places API (New)**; application restriction dùng IP công khai của server cho lời gọi phía PHP (không dùng `127.0.0.1` hoặc HTTP referrer).

### 3. Tạo database, migration và seed tự động

```powershell
php artisan config:clear
php artisan nutrition:install
```

Lệnh trên tự tạo database UTF-8 nếu chưa tồn tại, chạy toàn bộ migration và nạp dữ liệu mẫu. **Chỉ dùng khi database mới và rỗng** vì Seeder tạo bản ghi mẫu mới, không thiết kế để chạy lặp trên dữ liệu đang có. Tùy chọn `--fresh` xóa mọi bảng hiện có; chỉ dùng khi cố ý đặt lại database demo.

Có thể dùng lệnh Laravel chuẩn tương đương sau khi database đã tồn tại:

```powershell
php artisan migrate:fresh --seed
```

### 4. Chạy ứng dụng

```powershell
php artisan serve
```

Mở `http://127.0.0.1:8000`. Nếu đã tạo virtual host Laragon trỏ document root đến thư mục `public`, dùng địa chỉ trong `APP_URL`.

Sau khi kéo mã mới về máy đã có database, chạy `git pull --ff-only origin main`, `composer install`, `npm ci`, `npm run build`, `php artisan config:clear` và **`php artisan migrate`**. Không chạy `nutrition:install`, `migrate:fresh` hoặc Seeder trên database đang dùng. Sau đó dùng `/login` cho người dùng và `/login/admin` cho quản trị. Cần bật JavaScript để mở menu Admin, slider và chuông thông báo.

Vì email xác minh và đặt lại mật khẩu đã đưa vào database queue, mở thêm **một terminal chạy song song** khi cần nhận email, kể cả lúc `MAIL_MAILER=log`:

```powershell
php artisan queue:work
```

Giữ terminal này chạy khi thử các chức năng gửi email. Với `MAIL_MAILER=log`, worker xử lý job rồi ghi nội dung email vào `storage/logs/laravel.log`; SMTP thật chỉ cần khi muốn gửi ra hộp thư.

Khi phát triển giao diện:

```powershell
npm run dev
```

Lệnh này theo dõi CSS, JavaScript và Blade; nhấn `Ctrl+C` để dừng.

## Kiểm thử và kiểm định

Test dùng SQLite in-memory độc lập với MySQL của Laragon:

```powershell
php artisan config:clear
php artisan test
vendor\bin\pint --test
vendor\bin\phpstan analyse --no-progress --memory-limit=1G
composer audit
npm audit
npm run build
```

Kết quả xác minh ngày 12/12/2026: 91 test đạt với 666 assertion; Larastan và Laravel Pint đạt; `composer audit` không còn advisory, `npm audit` không có vulnerability; build frontend đạt. `composer.lock` đã cập nhật Laravel Framework từ 13.45.0 lên 13.46.0 cùng các phụ thuộc tương thích để khắc phục cảnh báo bảo mật. Composer khóa nền tảng PHP 8.3 để các gói Symfony được chọn tương thích với yêu cầu PHP 8.3 của dự án.

## Cấu trúc dữ liệu

Các bảng nghiệp vụ chính gồm `users`, `health_profiles`, `food_groups`, `foods`, `serving_units`, `dishes`, `restaurants`, `daily_logs`, `food_log_entries`, `water_logs`, `weight_entries`, `favorites` và `notifications`. Các bảng liên kết/danh mục bổ sung quản lý nguyên liệu món, thực đơn quán, dị ứng, cấu hình và lịch sử tìm kiếm.

## Bảo mật đã áp dụng

- CSRF cho mọi thao tác thay đổi dữ liệu, validation theo whitelist và Eloquent binding.
- Middleware phân quyền Admin, chặn tài khoản bị khóa và kiểm tra quyền sở hữu bản ghi nhật ký.
- Hash mật khẩu, xác minh email/khôi phục mật khẩu theo Laravel, giới hạn đăng nhập của Breeze.
- Header `nosniff`, chống iframe, referrer/permissions policy; escape Blade mặc định.
- Không lưu bí mật trong repository; `.env` nằm trong `.gitignore`.
- API key Geoapify/Google chỉ được gọi phía server; tọa độ người dùng và dữ liệu Places chỉ xử lý trong request hiện tại, không được lưu hàng loạt.
- Admin có thể bật trang bảo trì HTTP 503, tạo/tải bản sao JSON và phục hồi sau khi nhập xác nhận `RESTORE`. Nên tải bản sao ra khỏi máy chủ định kỳ và chỉ giao quyền `manage_system` cho người tin cậy.

## Lưu ý trình duyệt

- “Gần tôi nhất” cần quyền vị trí và hoạt động tốt nhất trên HTTPS hoặc localhost.
- Nhắc nhở cần người dùng bấm “Cho phép thông báo”; trình duyệt có thể giới hạn thông báo nền.
- Bản đồ dùng OpenStreetMap. Tìm kiếm quán trực tiếp hoạt động với `GEOAPIFY_API_KEY` (ưu tiên) hoặc `GOOGLE_PLACES_API_KEY` (dự phòng).

## Giấy phép

Mã nguồn dùng cho mục đích học tập theo giấy phép MIT của Laravel và các thư viện đi kèm.
