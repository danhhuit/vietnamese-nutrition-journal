# Kịch bản thuyết trình và phản biện

**Đề tài:** Nhật ký dinh dưỡng & Gợi ý quán ăn món Việt  
**Thời lượng gợi ý:** 12–15 phút trình bày, 5–10 phút hỏi đáp  
**Nguyên tắc:** Thao tác trên ứng dụng đang chạy; số liệu được nạp để demo phải được giới thiệu là dữ liệu mô phỏng. Nói rõ dữ liệu dinh dưỡng đã đối chiếu và dữ liệu ước tính. Không mô tả hệ thống gợi ý là trí tuệ nhân tạo.

## Chuẩn bị trước khi lên trình bày

1. Bật MySQL của Laragon. Trong `D:\lap-trinh-ma-nguon-mo\src`, chạy `php artisan serve --host=127.0.0.1 --port=8000` và ở terminal khác chạy `php artisan queue:work --tries=3` nếu sẽ trình diễn email. Mở `http://127.0.0.1:8000`.
2. Kiểm tra đăng nhập user tại `/login` và admin tại `/login/admin`. Tài khoản mẫu là `user@dinhduong.test` và `admin@dinhduong.test`. Mật khẩu lúc mới seed là `NhatKyDemo@2026!`; nếu đã đổi thì dùng mật khẩu hiện tại. Không chạy `migrate:fresh` trước buổi demo vì lệnh đó xóa dữ liệu cục bộ.
3. Mở sẵn các tab: trang chủ, thực phẩm, món Việt, công cụ, nhật ký, gợi ý, quán quanh tôi, báo cáo và quản trị. Chuẩn bị thêm [Use Case, Sequence và ERD](diagrams/README.md) để mở khi được hỏi.
4. Nếu sẽ dùng tìm quán trực tiếp, kiểm tra quyền vị trí và API key ở server. Luồng này phụ thuộc mạng và hạn mức nhà cung cấp; màn hình quán tham khảo trong cơ sở dữ liệu là phương án trình diễn khi dịch vụ ngoài không sẵn sàng.
5. Dùng số đo **giả định** khi trình diễn tính toán, tránh lấy thông tin sức khỏe thật của người trong phòng. Không công bố mật khẩu hoặc API key của môi trường thật trên màn hình.

## 1. Mở đầu: vấn đề và mục tiêu (0:00–1:00)

**Màn hình:** Trang chủ `/`, chuyển một slide và chỉ vào điều hướng.

**Lời nói:** “Kính chào thầy cô. Đồ án của em là *Nhật ký dinh dưỡng & Gợi ý quán ăn món Việt*. Khi muốn kiểm soát bữa ăn, người dùng thường phải tra thành phần dinh dưỡng ở một nơi, ghi món đã ăn ở nơi khác, rồi tự tính hôm nay còn bao nhiêu năng lượng. Đồ án kết nối các bước đó trong một ứng dụng: tra cứu thực phẩm và món Việt, tính nhu cầu theo hồ sơ thể trạng, ghi nhật ký bốn bữa, xem tiến độ và tìm quán ăn phù hợp. Ứng dụng tập trung vào hỗ trợ tham khảo và tự theo dõi; đây không phải công cụ chẩn đoán hay tư vấn y khoa.”

**Có thể bị hỏi:**

- **Điểm khác biệt của đề tài?** Cùng một luồng nối dữ liệu món Việt, khẩu phần, nhật ký, năng lượng còn lại và gợi ý quán; người dùng không phải tự chuyển số giữa các công cụ.
- **Có đặt món hoặc thanh toán không?** Không. Phạm vi hiện tại là tra cứu, ghi chép và gợi ý địa điểm.
- **Ai là người sử dụng?** Khách có thể tra cứu; người dùng đã đăng nhập có nhật ký và hồ sơ riêng; admin quản lý dữ liệu và hệ thống.

## 2. Phân tích nghiệp vụ và kiến trúc (1:00–2:15)

**Màn hình:** Mở [Use Case Diagram](diagrams/use-cases.svg), nếu cần mở thêm [Use Case Admin](diagrams/use-cases-admin.svg).

**Lời nói:** “Em chia hệ thống thành ba phạm vi thao tác. Khách xem thông tin công khai; người dùng quản lý hồ sơ, nhật ký, yêu thích và báo cáo; admin quản lý người dùng, danh mục và vận hành. Phần ứng dụng được xây bằng PHP và Laravel, giao diện Blade kết hợp Tailwind CSS và Alpine.js, dữ liệu lưu trong MySQL. Controller xử lý yêu cầu, service chứa công thức và thuật toán, model và migration định nghĩa dữ liệu. Email chạy qua queue database để thao tác trên trang không phải chờ gửi thư.”

**Có thể bị hỏi:**

- **Vì sao chọn Laravel?** Framework PHP mã nguồn mở phù hợp học phần; có sẵn routing, validation, xác thực, migration, queue và kiểm thử, giúp tập trung vào nghiệp vụ.
- **MVC phân chia thế nào?** Model biểu diễn dữ liệu và quan hệ, View là Blade, Controller điều phối HTTP; công thức và truy vấn gợi ý đặt ở service để dễ kiểm thử.
- **Có vai trò Content Manager riêng không?** Bản hiện tại vận hành với `user` và `admin`. Bảng nhóm quyền còn để tương thích dữ liệu cũ, không nên giới thiệu nó như một vai trò đang hoạt động.
- **Các sơ đồ đọc ra sao?** Use Case cho biết ai làm gì; Sequence cho thấy thứ tự gọi và nhánh lỗi; ERD cho thấy bảng, khóa và quan hệ.

## 3. Nguồn dữ liệu, thực phẩm và món Việt (2:15–4:00)

**Màn hình:** `/foods`, tìm “Gạo tẻ”, mở chi tiết, sau đó `/dishes`, tìm “Phở bò”, thử đổi khẩu phần.

**Lời nói:** “Ở trang thực phẩm, em tìm theo tên, lọc và xem số kết quả. Bảng thể hiện năng lượng và các chất theo **100 gam phần ăn được**, cùng nguồn dữ liệu để có thể truy xuất. Một phần thực phẩm được đối chiếu từ Bảng thành phần thực phẩm Việt Nam 2017; các mục còn lại và nhiều món chế biến là số liệu ước tính để minh họa. Giao diện gắn nhãn phân biệt hai mức độ tin cậy. Ở trang món Việt, một khẩu phần có khối lượng riêng; khi đổi gram, ứng dụng quy đổi năng lượng và macro theo tỷ lệ. Nguyên liệu hiển thị để người xem biết cơ sở của món.”

**Có thể bị hỏi:**

- **Calo của một tô phở có chính xác tuyệt đối không?** Không. Công thức, lượng thịt, nước dùng và khẩu phần giữa các quán khác nhau. Dữ liệu món là ước tính theo khẩu phần tham khảo và được gắn nhãn.
- **Vì sao so sánh thực phẩm theo 100 g?** Đây là chuẩn đơn vị chung để đối chiếu; giá trị của khẩu phần được tính lại từ khối lượng thực tế.
- **Nguồn 2007/2017 hoặc dataset ảnh có phải đều là nguồn calo?** Bảng thành phần thực phẩm dùng làm nguồn dinh dưỡng khi đã đối chiếu từng dòng. Dataset ảnh phục vụ nhận diện/minh họa hình ảnh; không tự tạo ra số calo đáng tin cậy.
- **Vì sao không nhập toàn bộ tài liệu PDF?** Chỉ công bố là đã xác minh những dòng có thể đối chiếu mã, tên và đơn vị. Các dòng chưa kiểm chứng giữ nhãn ước tính, tránh tạo cảm giác chính xác giả.

## 4. Công thức và hồ sơ thể trạng (4:00–5:15)

**Màn hình:** `/calculator`, nhập một bộ số đo giả định; tiếp theo đăng nhập user và mở hồ sơ thể trạng.

**Lời nói:** “Ứng dụng tính BMI bằng cân nặng chia bình phương chiều cao tính theo mét. BMR dùng công thức Mifflin–St Jeor: cân nặng, chiều cao, tuổi và hệ số theo giới; TDEE bằng BMR nhân hệ số vận động. Mục tiêu giảm hoặc tăng cân điều chỉnh từ TDEE; tỷ lệ protein, chất béo và carbohydrate được đổi sang gram theo 4–9–4 kcal mỗi gram. Các con số là điểm khởi đầu để tự theo dõi, không thay cho đánh giá của chuyên gia. Nếu người dùng chưa khai hồ sơ, trang cá nhân hóa hướng dẫn cập nhật thay vì đưa ra một con số thiếu cơ sở.”

**Có thể bị hỏi:**

- **Ví dụ BMI với 70 kg và 1,70 m?** `70 / 1,70² ≈ 24,22`. Đây là ví dụ toán học, không kết luận sức khỏe của người cụ thể.
- **TDEE khác BMR thế nào?** BMR ước tính năng lượng cơ thể tiêu hao khi nghỉ; TDEE nhân thêm mức hoạt động trong ngày.
- **Sao dùng 4–9–4?** Protein và carbohydrate khoảng 4 kcal/g; chất béo khoảng 9 kcal/g để quy đổi mục tiêu năng lượng sang gram.
- **Nếu thiếu chiều cao/cân nặng?** Yêu cầu hoàn tất hồ sơ trước khi tính hạn mức cá nhân và gợi ý.

## 5. Nhật ký, gợi ý và báo cáo (5:15–8:30)

**Màn hình:** `/journal`, thêm nhanh một món vào bữa sáng hoặc trưa, thêm nước, xem thanh tiến độ; `/suggestions`; `/favorites`; `/reports`.

**Lời nói:** “Sau khi đăng nhập, em ghi món vừa ăn vào một trong bốn bữa. Nhật ký cộng năng lượng và macro trong ngày, so với mục tiêu để hiển thị mức đã dùng và còn lại. Dữ liệu nhật ký lưu bản chụp tên món và giá trị dinh dưỡng tại thời điểm ghi, nên nếu danh mục thay đổi về sau thì lịch sử cũ vẫn đọc được. Em chuyển sang gợi ý: hệ thống lọc món còn phù hợp với mức calo còn lại, mục tiêu sức khỏe và dị ứng đã khai báo, rồi sắp xếp kết quả theo quy tắc rõ ràng. Đây là gợi ý dựa trên luật, không phải mô hình học máy. Người dùng có thể lưu yêu thích, xem biểu đồ và xuất PDF; một lần xuất giới hạn tối đa 90 ngày.”

**Có thể bị hỏi:**

- **Thuật toán gợi ý cụ thể là gì?** Lọc món không vượt năng lượng còn lại, xét cờ phù hợp mục tiêu và loại món chứa dị ứng; kết quả được sắp xếp theo protein và năng lượng. Có thể mở `RecommendationService` để giải thích.
- **Nếu đã ăn vượt mục tiêu?** Ứng dụng hiển thị tiến độ/cảnh báo và danh sách gợi ý có thể rỗng; không tự đề xuất một món bất chấp giới hạn.
- **Nếu sửa hoặc xóa món gốc thì nhật ký cũ sao?** Nhật ký có snapshot tên, kcal và macro tại lúc ghi, nên báo cáo lịch sử không phụ thuộc hoàn toàn vào bản ghi danh mục hiện tại.
- **Dữ liệu biểu đồ demo lấy từ đâu?** Seeder tạo dữ liệu tổng hợp có gắn nhãn mô phỏng; không phải tương tác hay sức khỏe của người dùng thật.
- **Người A có xem nhật ký người B không?** Các route dữ liệu cá nhân kiểm tra quyền sở hữu trước khi xem/sửa/xóa hoặc xuất; có kiểm thử cho các luồng chính.

## 6. Quán ăn và dịch vụ vị trí (8:30–9:45)

**Màn hình:** `/restaurants/google`, cho phép vị trí, chọn bán kính, tìm; mở một quán nếu có kết quả.

**Lời nói:** “Người dùng chủ động cấp vị trí. Máy chủ gọi Geoapify Places để tìm quán gần đó; nếu cấu hình nguồn dự phòng thì có thể thử Google Places khi Geoapify lỗi. Kết quả được cache khoảng 20 phút theo tọa độ làm tròn, bán kính và lựa chọn tìm kiếm để tiết kiệm quota. Khi nhà cung cấp trả lỗi, ứng dụng hiển thị thông báo và quán tham khảo trong cơ sở dữ liệu, không để trang rơi vào lỗi 500. Dữ liệu địa điểm từ API không đồng nghĩa đã xác minh thực đơn và dinh dưỡng của từng quán; người dùng nên kiểm tra thực tế trước khi đi.”

**Có thể bị hỏi:**

- **Nếu GPS bị từ chối hoặc mất mạng?** Người dùng được hướng dẫn cấp quyền/thử lại; có danh sách quán tham khảo và thông báo lỗi thân thiện khi dịch vụ ngoài không hoạt động.
- **Vì sao cần cache?** Giảm thời gian phản hồi và số lần gọi API có hạn mức. Khóa cache làm tròn tọa độ đến ba chữ số thập phân, nên các vị trí rất gần có thể dùng chung kết quả trong thời hạn ngắn.
- **Có lưu vị trí hiện tại của người dùng không?** Tọa độ phục vụ lần tìm kiếm; không dùng để xây cơ sở dữ liệu vị trí cá nhân lâu dài.
- **Có chứng minh quán chắc chắn bán món đang xem không?** Chỉ thực đơn quán được quản lý trong dữ liệu ứng dụng mới là liên kết món–quán tham khảo; kết quả Places là thông tin địa điểm, không phải bằng chứng về món hay calo hiện bán.

## 7. Quản trị, bảo mật và vận hành (9:45–12:00)

**Màn hình:** Đăng xuất user; đăng nhập tại `/login/admin`; mở menu ba gạch, `/admin/users`, danh mục, `/admin/activity`, `/admin/system`.

**Lời nói:** “Admin có đường đăng nhập và giao diện riêng cho vận hành, không dùng các chức năng hồ sơ sức khỏe hay gợi ý món cá nhân. Em lọc người dùng theo trạng thái, mở chi tiết, xem thao tác và giới thiệu khóa/mở tài khoản. Các danh mục thực phẩm, món và quán có bộ lọc để quản lý dữ liệu. Nhật ký thao tác giúp theo dõi các thay đổi; trang hệ thống có bảo trì và sao lưu/phục hồi. Nếu thử bảo trì, em sẽ bật rồi tắt ngay. Việc bảo vệ dữ liệu dựa trên xác thực, kiểm tra quyền ở server, validation, CSRF và giới hạn tần suất các request nhạy cảm.”

**Có thể bị hỏi:**

- **Đổi URL sang `/admin` thì user vào được không?** Không; route kiểm tra quyền ở server, menu ẩn chỉ là phần giao diện.
- **Admin có thể tự khóa chính mình không?** Không. Controller từ chối khóa bất kỳ tài khoản `admin`, bao gồm tài khoản đang đăng nhập. Giao diện quản lý hiện không có thao tác hạ quyền admin.
- **Bảo trì có chặn cả admin?** Người dùng thường thấy trang bảo trì; admin vẫn có lối đăng nhập/quản lý để tắt bảo trì.
- **Backup/restore có rủi ro gì?** Chỉ tài khoản có quyền hệ thống mới được thao tác; cần cất bản sao lưu an toàn, kiểm tra tệp trước phục hồi và thử trên môi trường không chứa dữ liệu quan trọng.
- **Mật khẩu được lưu thế nào?** Lưu dưới dạng hash qua cơ chế Laravel, không lưu mật khẩu dạng rõ; chức năng con mắt chỉ hiển thị nội dung đang gõ ở trình duyệt.

## 8. Chất lượng, giới hạn và kết luận (12:00–14:00)

**Màn hình:** Mở [Sequence ghi nhật ký](diagrams/sequence-journal.svg), [Sequence tìm quán](diagrams/sequence-nearby.svg) và [ERD nghiệp vụ](diagrams/erd-domain.svg); nếu cần mở terminal chạy `php artisan test` trước buổi trình bày và chuẩn bị ảnh/kết quả mới nhất.

**Lời nói:** “Em dùng migration để quản lý cấu trúc bảng, seeder để tạo dữ liệu trình diễn và test cho công thức, quyền truy cập, các luồng nghiệp vụ quan trọng. Sơ đồ Sequence minh họa thao tác ghi món và trường hợp API địa điểm lỗi; ERD cho thấy hồ sơ, thực phẩm, món, quán và nhật ký liên kết thế nào. Điểm em chủ động minh bạch là độ tin cậy của dữ liệu: thực phẩm đã đối chiếu nguồn 2017 được tách khỏi các giá trị ước tính, còn dữ liệu tương tác demo được đánh dấu mô phỏng. Giới hạn tiếp theo là mở rộng bộ dữ liệu đã kiểm chứng và đánh giá thực tế chất lượng kết quả quán. Em xin kết thúc phần trình bày và sẵn sàng trả lời câu hỏi.”

**Có thể bị hỏi:**

- **Đã kiểm thử những gì?** Unit/Feature test kiểm tra công thức, gợi ý, quyền truy cập và các luồng chính. Chỉ báo số test/pass bằng kết quả `php artisan test` chạy ngay trước buổi bảo vệ; không đọc số liệu cũ như kết quả mới.
- **Nếu API bị 401/403/429?** Service xử lý lỗi và thử nguồn dự phòng nếu cấu hình; giao diện thông báo cùng danh sách quán tham khảo khi không thể lấy dữ liệu trực tiếp.
- **Nếu queue worker tắt?** Job email nằm trong queue database và chờ worker chạy; request người dùng không cần đợi SMTP nhưng thư chưa được gửi cho đến khi worker xử lý.
- **Nếu muốn dùng trong thực tế cần làm gì thêm?** Xác minh sâu hơn dữ liệu thành phần và khẩu phần, cập nhật địa điểm/thực đơn có kiểm chứng, triển khai mail/queue/bảo mật khóa API, giám sát hệ thống và có quy trình bảo vệ dữ liệu cá nhân.
- **Tại sao dùng mã nguồn mở?** Nền tảng Laravel/PHP và công cụ frontend cho phép học, kiểm tra, mở rộng và tái triển khai theo mục tiêu học phần; giấy phép của dữ liệu, ảnh và dịch vụ bản đồ vẫn cần tuân thủ riêng.

## Xử lý câu hỏi khó và sự cố trình diễn

| Tình huống | Cách trả lời hoặc thao tác |
| --- | --- |
| Người phản biện hỏi “Dữ liệu này có phải người dùng thật?” | “Không. Seeder tạo dữ liệu mô phỏng và ứng dụng gắn nhãn; em dùng để kiểm tra giao diện và thống kê.” |
| Hỏi “Đây có phải AI gợi ý món?” | “Không. Đây là thuật toán dựa trên luật, lọc theo năng lượng còn lại, mục tiêu và dị ứng; ưu điểm là giải thích được.” |
| Geoapify/Google không phản hồi | Cho thấy thông báo lỗi và danh sách quán tham khảo; mở Sequence tìm quán để giải thích nhánh fallback. Không khẳng định API đang chạy nếu nó không chạy. |
| Email demo không tới | Kiểm tra queue worker, SMTP, email nhận và log job. Tài khoản `.test` dùng cho demo đăng nhập, không nhận thư thật. |
| Không đăng nhập được tài khoản mẫu | Kiểm tra tài khoản có bị khóa hoặc mật khẩu đã đổi; không reset toàn bộ database để chữa sự cố trong buổi demo. |
| Trang bảo trì đang bật | Đăng nhập admin qua `/login/admin`, tắt bảo trì trong quản lý hệ thống. |
| Hỏi đóng góp của từng thành viên | Trình bày đúng phần việc thực tế của từng người, kèm commit/tài liệu/test tương ứng; không nhận phần việc chưa làm. |

## Gợi ý chia thời gian khi bị giới hạn còn 8 phút

Rút phần mở đầu và sơ đồ xuống 1 phút; dành 2 phút cho thực phẩm và công thức, 2 phút cho nhật ký và gợi ý, 1 phút cho quán, 1 phút cho admin, 1 phút cho nguồn dữ liệu và kết luận. Có thể bỏ demo email và PDF trực tiếp; giữ câu trả lời về các tính năng này cho phần hỏi đáp.
