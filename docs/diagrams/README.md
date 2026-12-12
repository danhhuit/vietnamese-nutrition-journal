# Sơ đồ nghiệp vụ và dữ liệu

Các sơ đồ này mô tả **mã hiện tại**, đối chiếu với `routes/web.php`, `routes/auth.php`, các controller/service và migrations. Bản nguồn `.puml` có thể sửa; `.svg` là bản vector để chèn vào báo cáo, `.png` dùng khi phần mềm soạn thảo không hỗ trợ SVG.

Tiêu đề trong mỗi hình theo mẫu **[Tên tiếng Anh của loại sơ đồ] - [Chức năng]**: `Use Case Diagram`, `Sequence Diagram` hoặc `Entity Relationship Diagram`, tiếp theo là tên chức năng bằng tiếng Việt.

## Use Case Diagram

| Phạm vi | Xem vector | Ảnh PNG | Nguồn PlantUML |
| --- | --- | --- | --- |
| Khách và người dùng | [SVG](use-cases.svg) | [PNG](use-cases.png) | [PUML](use-cases.puml) |
| Quản trị hệ thống | [SVG](use-cases-admin.svg) | [PNG](use-cases-admin.png) | [PUML](use-cases-admin.puml) |

Hình người là **actor**, hình elip là **ca sử dụng**, khung chữ nhật là **ranh giới hệ thống**. Mũi tên tam giác rỗng biểu thị khái quát hóa actor; `<<include>>` biểu thị hành vi luôn được gọi trong ca sử dụng gốc. Dịch vụ Geoapify/Google là actor ngoài hệ thống. Bản hiện tại dùng hai vai trò ứng dụng `user` và `admin`; bảng nhóm quyền còn trong CSDL để giữ tương thích bản sao lưu cũ, không phải một vai trò hoạt động.

## Sequence Diagram

| Luồng | Xem vector | Ảnh PNG | Nguồn PlantUML |
| --- | --- | --- | --- |
| Đăng ký và email xác minh qua queue | [SVG](sequence-register.svg) | [PNG](sequence-register.png) | [PUML](sequence-register.puml) |
| Ghi bữa ăn và tính lại tiến độ | [SVG](sequence-journal.svg) | [PNG](sequence-journal.png) | [PUML](sequence-journal.puml) |
| Tìm quán quanh vị trí, cache và dự phòng | [SVG](sequence-nearby.svg) | [PNG](sequence-nearby.png) | [PUML](sequence-nearby.puml) |
| Gợi ý món theo calo còn lại | [SVG](sequence-recommendation.svg) | [PNG](sequence-recommendation.png) | [PUML](sequence-recommendation.puml) |
| Admin bảo trì, sao lưu và phục hồi | [SVG](sequence-admin-system.svg) | [PNG](sequence-admin-system.png) | [PUML](sequence-admin-system.puml) |

Thứ tự thông điệp đọc từ trên xuống. Mũi tên liền là lời gọi, mũi tên đứt là phản hồi. Khối `alt/else` mô tả các nhánh loại trừ nhau; dấu ba chấm ở luồng đăng ký đánh dấu phần xử lý email bất đồng bộ.

## ERD

| Phần | Xem vector | Ảnh PNG | Nguồn PlantUML |
| --- | --- | --- | --- |
| Danh mục, hồ sơ, nhật ký | [SVG](erd-domain.svg) | [PNG](erd-domain.png) | [PUML](erd-domain.puml) |
| Quản trị, thông báo, hạ tầng Laravel | [SVG](erd-system.svg) | [PNG](erd-system.png) | [PUML](erd-system.puml) |

ERD dùng **Information Engineering / Crow's Foot**: `||` = đúng một, `|o` = không hoặc một, `o{` = không hoặc nhiều. `PK` là khóa chính, `FK` là khóa ngoại SQL, `UQ` là ràng buộc duy nhất. Đường đứt ở ERD hệ thống đánh dấu liên hệ logic **không có FK** (đa hình, email hoặc session index). Những cột được liệt kê là khóa và thuộc tính nghiệp vụ chính; xem migrations để biết toàn bộ cột, giá trị mặc định và chỉ mục.

`food_log_entries` giữ snapshot tên, năng lượng và macro tại thời điểm ăn. Ba FK `food_id`, `dish_id`, `restaurant_id` đều cho phép NULL; một bản ghi có thể tham chiếu món hoặc thực phẩm và có thể tham chiếu thêm quán. `serving_units` là bảng danh mục độc lập, chưa có FK trong nhật ký. `favorites` và `notifications` dùng quan hệ đa hình nên CSDL không ràng buộc đến bảng đích.

## Kiểu dáng và tái tạo ảnh

Tất cả sơ đồ dùng bảng màu **trắng, đen, xám**, font **Segoe UI**, nền trắng, không bóng. Nguồn kiểu dáng chung: [style.puml](style.puml). PlantUML 1.2026.10 đã được dùng để xuất các ảnh hiện có. Trên Windows với Java 17+:

```powershell
cd D:\lap-trinh-ma-nguon-mo\src
# Tải plantuml-1.2026.10.jar từ https://plantuml.com/download
New-Item -ItemType Directory -Force storage\app\diagram-tools | Out-Null
# Đặt file đã tải tại storage\app\diagram-tools\plantuml.jar
.\scripts\render-diagrams.ps1
```

Nếu đặt JAR ở vị trí khác: `.\scripts\render-diagrams.ps1 -JarPath 'C:\duong-dan\plantuml.jar'`. JAR chỉ dùng để tái tạo sơ đồ, không nằm trong Git. SVG/PNG đã xuất được commit sẵn.

## Quy ước tham khảo

- [Use case diagram: actor, use case và ranh giới hệ thống](https://en.wikipedia.org/wiki/Use_case_diagram); [bài giải thích tiếng Việt](https://viblo.asia/p/bai-3-tim-hieu-ve-use-case-diagram-18J2e3bE4YK).
- [Sequence diagram: lifeline, message và thứ tự tương tác](https://en.wikipedia.org/wiki/Sequence_diagram); [cú pháp PlantUML](https://plantuml.com/sequence-diagram).
- [Entity–relationship model](https://en.wikipedia.org/wiki/Entity%E2%80%93relationship_model); [quy ước Crow's Foot của PlantUML](https://plantuml.com/ie-diagram).
