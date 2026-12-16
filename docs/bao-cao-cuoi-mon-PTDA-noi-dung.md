# BÁO CÁO DỰ ÁN 1

## WEBSITE BÁN SÁCH TRỰC TUYẾN BOOKFLOWER

**Giảng viên hướng dẫn:** ngocnv34  
**Sinh viên thực hiện:**

- Nguyễn Đại Khang – PH66304 – Trưởng nhóm
- Nguyễn Đình Chiến – PH66270 – Thành viên
- Nguyễn Như Đạt – **[ĐIỀN MÃ SINH VIÊN THẬT]** – Thành viên

**Địa điểm, thời gian:** TP. Hà Nội, tháng 12 năm 2026

---

# LỜI MỞ ĐẦU

Trong những năm gần đây, thương mại điện tử đã trở thành một phần quan trọng trong hoạt động kinh doanh và mua sắm. Đối với lĩnh vực kinh doanh sách, website bán hàng trực tuyến giúp khách hàng dễ dàng tìm kiếm, xem thông tin, lựa chọn và đặt mua sách mà không cần đến trực tiếp cửa hàng.

Xuất phát từ nhu cầu đó, nhóm thực hiện đề tài “Website bán sách trực tuyến BookFlower”. Đây là hệ thống được xây dựng nhằm mô phỏng quy trình hoạt động của một nhà sách trực tuyến, bao gồm catalogue sách, tìm kiếm, tài khoản khách hàng, giỏ hàng, đặt hàng, thanh toán, quản lý đơn hàng và khu vực quản trị.

Trong quá trình thực hiện, nhóm áp dụng PHP 8.x, lập trình hướng đối tượng, kiến trúc MVC, MySQL, PDO Prepared Statements, Apache/Laragon, Tailwind CSS và JavaScript. Hệ thống được thiết kế theo hướng dễ mở rộng, có phân quyền giữa khách vãng lai, khách hàng và quản trị viên.

Báo cáo trình bày quá trình phân tích, thiết kế, triển khai và kiểm thử website. Những chức năng đã có mã nguồn nhưng chưa được kiểm thử runtime với credential hoặc môi trường production sẽ được ghi rõ là chưa xác nhận, nhằm bảo đảm tính trung thực của báo cáo.

---

# PHẦN 1 – GIỚI THIỆU ĐỀ TÀI

## 1.1. Tên đề tài

**Website bán sách trực tuyến BookFlower.**

BookFlower là website thương mại điện tử chuyên bán sách. Hệ thống cho phép người dùng xem catalogue, tìm kiếm sách, quản lý giỏ hàng, đặt hàng và theo dõi đơn hàng. Quản trị viên có thể quản lý nội dung sách, danh mục, khách hàng, voucher, đơn hàng, thanh toán và cấu hình hệ thống.

## 1.2. Lý do chọn đề tài

Hình thức mua sách trực tuyến giúp khách hàng tiết kiệm thời gian, có thể xem thông tin sản phẩm trước khi mua và theo dõi trạng thái giao hàng. Đối với nhà sách, hệ thống trực tuyến giúp tập trung dữ liệu sản phẩm, khách hàng và đơn hàng, đồng thời hỗ trợ quản lý hoạt động kinh doanh hiệu quả hơn.

Đề tài phù hợp với nội dung môn học vì có đầy đủ các thành phần của một hệ thống web thực tế:

- Giao diện người dùng và giao diện quản trị.
- Phân tích yêu cầu theo actor và use case.
- Thiết kế cơ sở dữ liệu quan hệ.
- Lập trình PHP OOP theo mô hình MVC.
- Xác thực, phân quyền và bảo mật form.
- Quản lý giỏ hàng, đơn hàng và tồn kho.
- Kiểm thử và triển khai trên môi trường Apache/Laragon.

## 1.3. Mục tiêu của đề tài

Mục tiêu chính của đề tài là xây dựng một website bán sách có giao diện rõ ràng, quy trình mua hàng dễ sử dụng và khu vực quản trị có thể vận hành các nghiệp vụ cơ bản.

Các mục tiêu cụ thể:

1. Xây dựng catalogue sách với danh mục, tác giả, giá bán, tồn kho và trạng thái xuất bản.
2. Cho phép người dùng tìm kiếm, lọc và xem chi tiết sách.
3. Xây dựng chức năng đăng ký, đăng nhập, xác thực email và khôi phục mật khẩu.
4. Xây dựng giỏ hàng lưu bằng Session.
5. Xây dựng quy trình checkout và tạo đơn hàng.
6. Hỗ trợ thanh toán COD và tích hợp PayOS ở tầng ứng dụng.
7. Quản lý lịch sử đơn hàng, yêu cầu hủy và yêu cầu trả hàng.
8. Xây dựng wishlist, đánh giá sách và nhiều địa chỉ giao hàng.
9. Xây dựng trang quản trị cho sách, danh mục, khách hàng, đơn hàng, voucher, thanh toán và cài đặt.
10. Bảo vệ hệ thống bằng session, CSRF, password hashing, prepared statements và kiểm tra quyền phía server.

## 1.4. Phạm vi đề tài

### Phạm vi đã thực hiện

- Trang chủ và catalogue sách.
- Danh mục, tìm kiếm, lọc và sắp xếp sách.
- Trang chi tiết sách.
- Đăng ký, đăng nhập, đăng xuất.
- Xác thực email và đặt lại mật khẩu.
- Đăng nhập Google OAuth ở tầng ứng dụng.
- Giỏ hàng Session.
- Checkout, COD và PayOS/VietQR ở tầng ứng dụng.
- Nhiều địa chỉ giao hàng.
- Lịch sử đơn hàng và chi tiết đơn hàng.
- Hủy đơn, xác nhận nhận hàng và yêu cầu trả hàng.
- Wishlist.
- Đánh giá sách sau khi mua.
- Voucher.
- Điểm thành viên và phân hạng khách hàng.
- Khu vực quản trị.
- Báo cáo và cấu hình hệ thống.

### Phạm vi chưa thực hiện hoặc chưa xác nhận runtime

- Biến thể sách như bìa mềm, bìa cứng hoặc các phiên bản khác.
- Adapter thanh toán riêng cho MoMo, VNPay và ZaloPay.
- Kiểm thử production với credential Google OAuth, SMTP và PayOS.
- Kiểm thử đầy đủ trên trình duyệt ở tất cả viewport.
- Live URL production chưa được xác nhận trong workspace hiện tại.

## 1.5. Đối tượng sử dụng

| Đối tượng | Mô tả |
|---|---|
| Khách vãng lai | Chưa đăng nhập, có thể xem và tìm kiếm sách. |
| Khách hàng | Đã có tài khoản, có thể mua sách, quản lý đơn hàng, địa chỉ, wishlist và đánh giá. |
| Quản trị viên | Quản lý toàn bộ dữ liệu nghiệp vụ trong khu vực admin. |

---

# PHẦN 2 – PHÂN TÍCH YÊU CẦU

## 2.1. Phân tích bài toán

Nếu chỉ quản lý bằng phương pháp thủ công, nhà sách sẽ gặp khó khăn trong việc cập nhật thông tin sách, theo dõi tồn kho, lưu lịch sử mua hàng và xử lý đơn hàng. Khách hàng cũng phải mất nhiều thời gian để tìm sách và không thể theo dõi đơn hàng một cách thuận tiện.

Website BookFlower giải quyết bài toán bằng cách tập trung các nghiệp vụ vào một hệ thống:

- Dữ liệu sách được lưu trong database.
- Sách được phân loại theo danh mục.
- Người dùng có thể tìm kiếm và lọc sách.
- Giỏ hàng được lưu theo phiên đăng nhập.
- Đơn hàng lưu thông tin giao hàng và snapshot giá tại thời điểm mua.
- Tồn kho được kiểm tra khi tạo đơn.
- Admin có thể theo dõi và cập nhật trạng thái đơn.

## 2.2. Yêu cầu chức năng

### Nhóm 1: Catalogue và tìm kiếm

- Xem trang chủ.
- Xem danh sách sách.
- Xem sách theo danh mục.
- Tìm kiếm sách theo tên hoặc tác giả.
- Lọc theo danh mục, tác giả và khoảng giá.
- Sắp xếp danh sách sách.
- Xem chi tiết sách.
- Xem giá bán, giá gốc, tác giả, nhà xuất bản và tồn kho.
- Xem những đánh giá đã được công khai.

### Nhóm 2: Tài khoản và bảo mật

- Đăng ký tài khoản bằng email.
- Kiểm tra email không trùng.
- Đăng nhập bằng email và mật khẩu.
- Đăng xuất.
- Xác thực email.
- Gửi lại email xác thực.
- Quên mật khẩu.
- Đặt lại mật khẩu bằng token.
- Đăng nhập bằng Google OAuth.
- Cập nhật tên, số điện thoại và địa chỉ.

### Nhóm 3: Giỏ hàng và mua hàng

- Thêm sách vào giỏ.
- Xem giỏ hàng.
- Cập nhật số lượng.
- Xóa sách khỏi giỏ.
- Kiểm tra sách có đang được bán hay không.
- Kiểm tra tồn kho.
- Chọn địa chỉ giao hàng.
- Nhập thông tin người nhận.
- Áp dụng voucher.
- Tính subtotal, phí vận chuyển, giảm giá và tổng tiền.
- Tạo đơn hàng.

### Nhóm 4: Thanh toán

- Thanh toán COD.
- Tạo payment nội bộ.
- Tạo liên kết PayOS.
- Xử lý return URL và cancel URL của PayOS.
- Nhận và xác thực webhook PayOS.
- Cập nhật trạng thái thanh toán.

### Nhóm 5: Đơn hàng và chăm sóc khách hàng

- Xem lịch sử đơn hàng.
- Xem chi tiết đơn hàng.
- Xem sản phẩm trong đơn.
- Yêu cầu hủy đơn.
- Xác nhận đã nhận hàng.
- Yêu cầu trả hàng.
- Upload ảnh trả hàng.
- Xem wishlist.
- Thêm sách vào wishlist.
- Xóa sách khỏi wishlist.
- Gửi đánh giá sau khi mua.

### Nhóm 6: Quản trị

- Xem dashboard.
- Quản lý sách.
- Thêm, sửa và xóa sách.
- Quản lý danh mục.
- Thêm, sửa và xóa danh mục.
- Xem toàn bộ đơn hàng.
- Cập nhật trạng thái đơn hàng.
- Duyệt hoặc từ chối yêu cầu hủy đơn.
- Duyệt hoặc từ chối yêu cầu trả hàng.
- Xác nhận đã nhận hàng hoàn.
- Quản lý khách hàng.
- Khóa hoặc mở quyền mua hàng.
- Điều chỉnh ví khách hàng.
- Quản lý voucher.
- Xem thanh toán và đối soát.
- Quản lý cấu hình PayOS, Google OAuth và SMTP.
- Xem báo cáo doanh thu và khách hàng.

## 2.3. Yêu cầu phi chức năng

### Bảo mật

- Mật khẩu được lưu bằng `password_hash`.
- Đăng nhập sử dụng `password_verify`.
- Các form POST có CSRF token.
- Kiểm tra quyền admin ở server.
- Customer chỉ được xem dữ liệu của chính mình.
- SQL sử dụng PDO Prepared Statements.
- Dữ liệu xuất ra HTML được escape.
- Không lưu credential thật trong Git.

### Hiệu năng và khả năng sử dụng

- Sử dụng CSS đã build từ Tailwind.
- Ảnh dưới vùng hiển thị có thể lazy load.
- Tồn kho được xử lý trong transaction khi tạo đơn.
- Giao diện có layout cho desktop và mobile.
- Các danh sách dài có cơ chế hiển thị gọn và mở rộng khi cần.

### Khả năng bảo trì

- Route được khai báo tập trung trong `config/routes.php`.
- Controller điều phối request.
- Model xử lý database và nghiệp vụ.
- View chỉ chịu trách nhiệm hiển thị.
- Layout và partial được tái sử dụng.

## 2.4. Use case chính

| Mã | Use case | Actor |
|---|---|---|
| UC-01 | Duyệt catalogue | Guest, Customer, Admin |
| UC-02 | Xem chi tiết sách | Guest, Customer, Admin |
| UC-03 | Tìm kiếm sách | Guest, Customer, Admin |
| UC-04 | Đăng ký, đăng nhập và xác thực | Guest |
| UC-05 | Quản lý giỏ hàng | Customer |
| UC-06 | Checkout COD/PayOS | Customer |
| UC-07 | Xem lịch sử đơn hàng | Customer |
| UC-08 | Quản lý địa chỉ và wishlist | Customer |
| UC-09 | Đánh giá sách | Customer |
| UC-10 | Quản lý sách và danh mục | Admin |
| UC-11 | Quản lý đơn hàng | Admin |
| UC-12 | Quản lý khách hàng | Admin |
| UC-13 | Quản lý voucher | Admin |
| UC-14 | Thanh toán và đối soát | Customer, PayOS, Admin |
| UC-15 | Báo cáo và phân hạng khách hàng | System, Admin |

## 2.5. Mô tả nội dung và chức năng của các use case

Phần này mô tả điều kiện thực hiện, luồng xử lý chính và kết quả của các use case trong hệ thống BookFlower.

### 2.5.1. UC-01 – Duyệt catalogue

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Guest, Customer, Admin |
| Tiền điều kiện | Người dùng truy cập website. |
| Mục đích | Xem danh sách sách đang được kinh doanh. |
| Luồng chính | Mở trang chủ hoặc `/books` → hệ thống tải sách đang xuất bản → người dùng xem, lọc, sắp xếp hoặc chuyển trang. |
| Hậu điều kiện | Danh sách sách phù hợp được hiển thị. |

### 2.5.2. UC-02 – Xem chi tiết sách

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Guest, Customer, Admin |
| Tiền điều kiện | Sách tồn tại và có đường dẫn hợp lệ. |
| Mục đích | Xem thông tin chi tiết trước khi mua. |
| Luồng chính | Chọn một sách → hệ thống lấy thông tin sách, giá, tồn kho và đánh giá → hiển thị trang chi tiết. |
| Hậu điều kiện | Người dùng có thể thêm sách vào giỏ hoặc xem đánh giá. |

### 2.5.3. UC-03 – Tìm kiếm sách

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Guest, Customer, Admin |
| Tiền điều kiện | Người dùng nhập từ khóa hoặc điều kiện lọc. |
| Mục đích | Tìm nhanh sách theo nhu cầu. |
| Luồng chính | Nhập tên sách hoặc tác giả → gửi yêu cầu tìm kiếm → hệ thống truy vấn dữ liệu → hiển thị kết quả và bộ lọc. |
| Hậu điều kiện | Danh sách kết quả phù hợp được hiển thị hoặc hiển thị trạng thái không có kết quả. |

### 2.5.4. UC-04 – Đăng ký, đăng nhập và xác thực

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Guest |
| Tiền điều kiện | Người dùng chưa đăng nhập; đăng ký cần email chưa tồn tại. |
| Mục đích | Tạo và xác thực tài khoản để sử dụng chức năng mua hàng. |
| Luồng chính | Đăng ký hoặc nhập thông tin đăng nhập → hệ thống kiểm tra dữ liệu → tạo session khi hợp lệ → gửi email xác thực hoặc điều hướng vào tài khoản. |
| Hậu điều kiện | Người dùng đăng nhập thành công hoặc nhận được thông báo lỗi hợp lệ. |

### 2.5.5. UC-05 – Quản lý giỏ hàng

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Customer |
| Tiền điều kiện | Sách còn được bán và người dùng có thể truy cập giỏ hàng. |
| Mục đích | Thêm, cập nhật hoặc xóa sản phẩm trước khi đặt hàng. |
| Luồng chính | Thêm sách → mở giỏ hàng → thay đổi số lượng hoặc xóa sản phẩm → hệ thống tính lại tổng tiền. |
| Hậu điều kiện | Giỏ hàng lưu đúng sản phẩm và số lượng mới nhất. |

### 2.5.6. UC-06 – Checkout COD/PayOS

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Customer |
| Tiền điều kiện | Người dùng đã đăng nhập, giỏ hàng có sản phẩm và sản phẩm còn đủ tồn kho. |
| Mục đích | Tạo đơn hàng và chọn phương thức thanh toán. |
| Luồng chính | Mở checkout → chọn hoặc nhập địa chỉ → áp dụng voucher → chọn COD hoặc PayOS → xác nhận đặt hàng → hệ thống tạo đơn trong transaction. |
| Hậu điều kiện | Đơn hàng được tạo; với PayOS, người dùng được chuyển tới liên kết thanh toán. |

### 2.5.7. UC-07 – Xem lịch sử đơn hàng

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Customer |
| Tiền điều kiện | Người dùng đã đăng nhập. |
| Mục đích | Theo dõi các đơn hàng đã tạo. |
| Luồng chính | Mở `/orders` → hệ thống lấy đơn theo `user_id` → người dùng chọn một đơn để xem chi tiết. |
| Hậu điều kiện | Chỉ các đơn thuộc tài khoản hiện tại được hiển thị. |

### 2.5.8. UC-08 – Quản lý địa chỉ và wishlist

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Customer |
| Tiền điều kiện | Người dùng đã đăng nhập. |
| Mục đích | Lưu địa chỉ nhận hàng và sách yêu thích. |
| Luồng chính | Thêm, sửa, xóa hoặc chọn địa chỉ mặc định; thêm hoặc xóa sách khỏi wishlist. |
| Hậu điều kiện | Dữ liệu địa chỉ và wishlist được lưu theo đúng tài khoản. |

### 2.5.9. UC-09 – Đánh giá sách

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Customer |
| Tiền điều kiện | Người dùng đã mua sách và đơn hàng đủ điều kiện đánh giá. |
| Mục đích | Gửi nhận xét và điểm đánh giá cho sách. |
| Luồng chính | Mở chi tiết sách hoặc lịch sử đơn → nhập điểm và nội dung → hệ thống kiểm tra quyền đánh giá và dữ liệu → lưu đánh giá. |
| Hậu điều kiện | Đánh giá hợp lệ được lưu và có thể hiển thị công khai. |

### 2.5.10. UC-10 – Quản lý sách và danh mục

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Admin |
| Tiền điều kiện | Admin đã đăng nhập và vượt qua kiểm tra quyền. |
| Mục đích | Quản lý dữ liệu catalogue. |
| Luồng chính | Mở trang quản trị → thêm, sửa, xóa sách hoặc danh mục → hệ thống kiểm tra dữ liệu → lưu thay đổi. |
| Hậu điều kiện | Catalogue được cập nhật và phản ánh ở khu vực phù hợp. |

### 2.5.11. UC-11 – Quản lý đơn hàng

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Admin |
| Tiền điều kiện | Admin đã đăng nhập. |
| Mục đích | Theo dõi và xử lý vòng đời đơn hàng. |
| Luồng chính | Xem danh sách → mở chi tiết → cập nhật trạng thái → duyệt hoặc từ chối yêu cầu hủy/trả hàng → hệ thống ghi lịch sử. |
| Hậu điều kiện | Trạng thái đơn và lịch sử xử lý được cập nhật. |

### 2.5.12. UC-12 – Quản lý khách hàng

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Admin |
| Tiền điều kiện | Admin đã đăng nhập. |
| Mục đích | Theo dõi hồ sơ, quyền mua hàng và giao dịch của khách hàng. |
| Luồng chính | Tìm khách hàng → xem chi tiết → cập nhật hồ sơ, trạng thái mua hàng hoặc ví theo quyền được cấp. |
| Hậu điều kiện | Thông tin khách hàng và lịch sử điều chỉnh được lưu lại. |

### 2.5.13. UC-13 – Quản lý voucher

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Admin |
| Tiền điều kiện | Admin đã đăng nhập. |
| Mục đích | Tạo và quản lý mã giảm giá. |
| Luồng chính | Nhập mã, loại giảm, giá trị, thời hạn và giới hạn sử dụng → hệ thống kiểm tra → lưu hoặc xóa voucher. |
| Hậu điều kiện | Voucher có thể được kiểm tra và áp dụng tại checkout theo điều kiện. |

### 2.5.14. UC-14 – Thanh toán và đối soát

| Nội dung | Mô tả |
|---|---|
| Tác nhân | Customer, PayOS, Admin |
| Tiền điều kiện | Đơn hàng đã được tạo; PayOS cần cấu hình credential hợp lệ. |
| Mục đích | Tạo, cập nhật và kiểm tra trạng thái thanh toán. |
| Luồng chính | Customer chọn PayOS → hệ thống tạo payment link → PayOS gọi return/webhook → hệ thống xác thực dữ liệu → Admin xem danh sách thanh toán và đối soát. |
| Hậu điều kiện | Trạng thái payment và đơn hàng được cập nhật theo kết quả xác thực. |

### 2.5.15. UC-15 – Báo cáo và phân hạng khách hàng

| Nội dung | Mô tả |
|---|---|
| Tác nhân | System, Admin |
| Tiền điều kiện | Database có dữ liệu đơn hàng, khách hàng và giao dịch. |
| Mục đích | Tổng hợp doanh thu, khách hàng và phân hạng thành viên. |
| Luồng chính | Hệ thống tổng hợp dữ liệu → tính chỉ số báo cáo và điều kiện phân hạng → Admin xem kết quả trong dashboard/report. |
| Hậu điều kiện | Báo cáo và hạng khách hàng được hiển thị theo dữ liệu hiện tại. |

## 2.6. Ma trận phân quyền chức năng

| Chức năng | Guest | Customer | Admin | PayOS/System |
|---|:---:|:---:|:---:|:---:|
| Duyệt catalogue, xem chi tiết, tìm kiếm | ✓ | ✓ | ✓ |  |
| Đăng ký, đăng nhập, xác thực tài khoản | ✓ |  |  |  |
| Quản lý giỏ hàng và checkout |  | ✓ |  |  |
| Xem lịch sử và chi tiết đơn hàng |  | ✓ | ✓ |  |
| Quản lý địa chỉ và wishlist |  | ✓ |  |  |
| Gửi đánh giá sách |  | ✓ |  |  |
| Quản lý sách và danh mục |  |  | ✓ |  |
| Quản lý đơn hàng, hủy và trả hàng |  |  | ✓ |  |
| Quản lý khách hàng và voucher |  |  | ✓ |  |
| Tạo/cập nhật thanh toán PayOS |  | ✓ | ✓ | ✓ |
| Báo cáo doanh thu và phân hạng |  |  | ✓ | ✓ |

## 2.7. Biểu đồ Use Case tổng quát

**[CHÈN HÌNH 2.1: Biểu đồ Use Case tổng quát từ file `docs/use-case-diagram.mmd`]**

Biểu đồ tổng quát thể hiện ba nhóm người dùng chính là Guest, Customer và Admin; PayOS và System là tác nhân hỗ trợ cho thanh toán, báo cáo và phân hạng khách hàng.

## 2.8. Biểu đồ Use Case phân rã

Có thể tách biểu đồ tổng quát thành các biểu đồ nhỏ để trình bày rõ hơn:

1. **[CHÈN HÌNH 2.2: Phân rã catalogue và tìm kiếm]**
2. **[CHÈN HÌNH 2.3: Phân rã tài khoản và xác thực]**
3. **[CHÈN HÌNH 2.4: Phân rã giỏ hàng và checkout]**
4. **[CHÈN HÌNH 2.5: Phân rã đơn hàng, wishlist và đánh giá]**
5. **[CHÈN HÌNH 2.6: Phân rã quản lý sách và danh mục]**
6. **[CHÈN HÌNH 2.7: Phân rã quản lý đơn hàng và thanh toán]**
7. **[CHÈN HÌNH 2.8: Phân rã quản lý khách hàng, voucher và báo cáo]**

Các biểu đồ phân rã cần thống nhất tên use case với bảng tại mục 2.4 và route thực tế trong `config/routes.php`.

---

# PHẦN 3 – THIẾT KẾ ỨNG DỤNG

## 3.1. Thiết kế kiến trúc hệ thống

Website sử dụng kiến trúc MVC tự xây dựng. Luồng xử lý cơ bản:

```text
Browser
    ↓
public/index.php
    ↓
Router
    ↓
Controller
    ↓
Model ─── Database MySQL
    ↓
View
    ↓
HTML Response
```

### Front controller

File `public/index.php` là điểm tiếp nhận request. File này thực hiện các công việc:

- Đăng ký autoloader.
- Khởi tạo View.
- Khởi tạo Router.
- Nạp route từ `config/routes.php`.
- Lấy HTTP method và request path.
- Gọi Router để dispatch request.
- Xử lý exception chung.

### Router

Router được khai báo tại `app/Controllers/Router.php` nhưng sử dụng namespace `App\Core`. Router hỗ trợ route GET, POST và route có tham số như `/books/{slug}` hoặc `/orders/{id}`.

### Controller

Controller tiếp nhận request, kiểm tra session/quyền, lấy dữ liệu từ Model và truyền dữ liệu sang View.

Một số Controller chính:

- `HomeController`
- `BookController`
- `AuthPageController`
- `CartPageController`
- `AccountPageController`
- `WishlistController`
- `AdminCatalogController`
- `AdminOrderController`
- `AdminCustomerController`
- `AdminVoucherController`
- `AdminSettingsController`

### Model

Model chịu trách nhiệm truy vấn database, transaction và nghiệp vụ. Một số Model chính:

- `Book`
- `Category`
- `User`
- `Auth`
- `Cart`
- `Checkout`
- `Order`
- `Payment` logic trong `Order`/`Checkout`
- `Wishlist`
- `Review`
- `Voucher`
- `UserAddress`
- `MemberPoint`
- `SystemSetting`

### View

View được chia thành:

- `app/Views/layouts/shop.php`
- `app/Views/layouts/admin.php`
- `app/Views/layouts/auth.php`
- `app/Views/shop/`
- `app/Views/admin/`
- `app/Views/partials/`

## 3.2. Thiết kế cơ sở dữ liệu

Database sử dụng MySQL/MariaDB với charset `utf8mb4`. Các bảng chính gồm:

- `users`
- `customer_tiers`
- `user_addresses`
- `system_settings`
- `categories`
- `books`
- `wishlists`
- `orders`
- `order_items`
- `payments`
- `order_status_history`
- `vouchers`
- `reviews`
- `password_reset_tokens`
- `member_point_transactions`
- `wallet_transactions`

Các quan hệ chính:

- Một danh mục có nhiều sách.
- Một người dùng có nhiều đơn hàng.
- Một đơn hàng có nhiều order item.
- Một đơn hàng có tối đa một payment.
- Một đơn hàng có nhiều bản ghi lịch sử trạng thái.
- Người dùng và sách có quan hệ nhiều-nhiều thông qua wishlist.
- Người dùng và sách có quan hệ nhiều-nhiều thông qua review.
- Một người dùng có nhiều địa chỉ.
- Một người dùng có nhiều giao dịch điểm và giao dịch ví.

`order_items` lưu `book_title`, `unit_price`, `quantity` và `line_total` tại thời điểm đặt hàng. Cách này giúp lịch sử đơn hàng không bị thay đổi khi thông tin sách hoặc giá bán trong catalogue được cập nhật.

`orders.voucher_code` không dùng khóa ngoại tới `vouchers.code`. Đây là quan hệ logic để giữ lại mã voucher và thông tin giảm giá của đơn hàng trong quá khứ.

**[CHÈN HÌNH 3.1: ERD từ file `docs/bookstore-erd.dbml`]**

## 3.3. Thiết kế giao diện

Giao diện sử dụng phong cách tối giản, phù hợp website bán sách. Màu xanh navy được dùng làm màu nền chính ở header/sidebar admin, màu cam dùng làm màu nhấn cho hành động chính và giá sách.

Các thành phần được tái sử dụng:

- Header.
- Footer.
- Breadcrumb.
- Book card.
- Flash message.
- Admin sidebar.
- Admin header.
- Form field.
- Button.
- Table.
- Empty state.

Giao diện khách hàng gồm trang chủ, danh sách sách, chi tiết sách, giỏ hàng, checkout, tài khoản và đơn hàng. Giao diện admin gồm dashboard, catalogue, đơn hàng, khách hàng, voucher, thanh toán, báo cáo và cài đặt.

**[CHÈN HÌNH 3.2: Wireframe shop overview]**  
**[CHÈN HÌNH 3.3: Wireframe admin overview]**

## 3.4. Thiết kế bảo mật

Hệ thống áp dụng các biện pháp:

1. Password hashing bằng PHP.
2. CSRF token cho các request thay đổi dữ liệu.
3. Kiểm tra role admin ở server.
4. Kiểm tra ownership đối với order, address và wishlist.
5. PDO Prepared Statements chống SQL Injection.
6. Escape dữ liệu khi render HTML.
7. Tách thư mục `public` khỏi các thư mục nội bộ.
8. Không đưa `.env`, log, storage key và credential lên public.

---

# PHẦN 4 – THỰC HIỆN DỰ ÁN

## 4.1. Cấu trúc source code

```text
app/
  Controllers/
  Models/
  Views/
config/
database/
docs/
public/
resources/css/
storage/
tools/
```

### `config/routes.php`

Đây là nơi khai báo các route của hệ thống. Route được chia thành các nhóm catalogue, giỏ hàng, tài khoản, wishlist, PayOS, thông tin và admin.

### Catalogue

Catalogue được xử lý qua `BookController` và `Book` Model. Hệ thống chỉ hiển thị những sách có trạng thái `published` cho người dùng. Admin vẫn có thể xem và quản lý sách ở các trạng thái `draft`, `published` và `hidden`.

### Xác thực tài khoản

`AuthPageController` tiếp nhận form login, register, forgot password, reset password, verify email và Google OAuth. Model `Auth`/`User` xử lý kiểm tra dữ liệu, hash mật khẩu, token và session.

### Giỏ hàng và checkout

`CartPageController` điều phối giỏ hàng và checkout. Giỏ hàng được lưu trong Session. Khi đặt hàng, hệ thống kiểm tra sản phẩm, tồn kho, voucher và thông tin giao hàng trước khi tạo order.

### Đơn hàng

Model `Order` xử lý tạo đơn, lấy lịch sử, chi tiết đơn, thay đổi trạng thái, hủy đơn, xác nhận nhận hàng và trả hàng. `order_status_history` lưu lại quá trình thay đổi trạng thái.

### Wishlist

`WishlistController` xử lý xem, thêm và xóa sách yêu thích. Model `Wishlist` giới hạn dữ liệu theo `user_id` và sử dụng unique key `(user_id, book_id)` để tránh trùng dữ liệu.

### Khu vực quản trị

Khu vực admin yêu cầu người dùng đăng nhập bằng role `admin`. Các Controller được tách theo trách nhiệm:

- `AdminDashboardController`: dashboard và báo cáo.
- `AdminCatalogController`: sách và danh mục.
- `AdminOrderController`: đơn hàng và thanh toán.
- `AdminCustomerController`: khách hàng.
- `AdminVoucherController`: voucher.
- `AdminSettingsController`: cài đặt hệ thống.

## 4.2. Một số luồng nghiệp vụ chính

### Luồng đặt hàng

1. Khách hàng đăng nhập.
2. Xem catalogue và chọn sách.
3. Thêm sách vào giỏ hàng.
4. Kiểm tra lại số lượng.
5. Chuyển đến checkout.
6. Chọn hoặc nhập địa chỉ nhận hàng.
7. Nhập mã voucher nếu có.
8. Chọn COD hoặc PayOS.
9. Hệ thống kiểm tra tồn kho.
10. Hệ thống tạo order và order items.
11. Hệ thống giảm tồn kho trong transaction.
12. Hệ thống tạo payment.
13. Nếu PayOS, hệ thống chuyển người dùng tới liên kết thanh toán và nhận kết quả qua webhook.

### Luồng quản lý đơn hàng

1. Admin mở danh sách đơn hàng.
2. Admin xem chi tiết đơn.
3. Admin cập nhật trạng thái.
4. Hệ thống ghi lịch sử trạng thái.
5. Nếu có yêu cầu hủy hoặc trả hàng, admin duyệt hoặc từ chối.
6. Hệ thống gửi thông báo email nếu cấu hình SMTP hợp lệ.

### Luồng đánh giá sách

1. Khách hàng đăng nhập.
2. Mở chi tiết sách hoặc lịch sử đơn hàng.
3. Hệ thống kiểm tra khách hàng đã mua sách.
4. Khách hàng nhập rating và nội dung.
5. Hệ thống kiểm tra rating từ 1 đến 5.
6. Hệ thống đảm bảo một user chỉ đánh giá một book một lần.

---

# PHẦN 5 – KIỂM LỖI

## 5.1. Mục tiêu kiểm thử

Mục tiêu kiểm thử là phát hiện lỗi cú pháp, lỗi route, lỗi phân quyền, lỗi xử lý dữ liệu, lỗi bảo mật và lỗi giao diện. Việc kiểm thử được chia thành kiểm thử tĩnh và kiểm thử runtime.

## 5.2. Kiểm thử tĩnh

Các kiểm tra đã có kết quả:

| Kiểm tra | Lệnh/phạm vi | Kết quả |
|---|---|---|
| PHP syntax | `php -l` trên 95 file PHP | PASS 95/95 |
| JavaScript syntax | `node --check` trên 5 file JS | PASS 5/5 |
| Git whitespace | `git diff --check` | PASS |
| Kiểm tra kiến trúc | Đối chiếu Controllers, Models, Views, Router | PASS qua source audit |
| Kiểm tra schema | Đối chiếu schema và migrations | PASS qua file audit |

## 5.3. Kiểm thử chức năng dự kiến

| Mã | Nội dung kiểm thử | Kết quả hiện tại |
|---|---|---|
| TC-01 | Truy cập trang chủ | NOT RUN runtime |
| TC-02 | Xem danh sách sách | NOT RUN runtime |
| TC-03 | Tìm kiếm sách | NOT RUN runtime |
| TC-04 | Đăng ký tài khoản | NOT RUN database E2E |
| TC-05 | Đăng nhập và đăng xuất | NOT RUN database E2E |
| TC-06 | Thêm và cập nhật giỏ hàng | NOT RUN database E2E |
| TC-07 | Tạo đơn COD | NOT RUN database E2E |
| TC-08 | Tạo thanh toán PayOS | NOT RUN credential runtime |
| TC-09 | Xem lịch sử đơn hàng | NOT RUN database E2E |
| TC-10 | Admin cập nhật trạng thái đơn | NOT RUN database E2E |
| TC-11 | Thêm/sửa/xóa sách | NOT RUN database E2E |
| TC-12 | Kiểm tra CSRF | NOT RUN HTTP security test |
| TC-13 | Kiểm tra responsive | NOT RUN browser test |
| TC-14 | Gửi email SMTP | NOT RUN credential runtime |
| TC-15 | Google OAuth callback | NOT RUN credential runtime |

## 5.4. Giới hạn kiểm thử

Trong workspace hiện tại, chưa có kết quả xác nhận runtime đầy đủ với Apache, MySQL, OAuth, SMTP và PayOS. Vì vậy báo cáo chỉ ghi PASS cho các kiểm tra tĩnh đã chạy; các kiểm tra còn lại ghi NOT RUN cho đến khi nhóm thực hiện trong môi trường có server, database và credential hợp lệ.

---

# PHẦN 6 – ĐÓNG GÓI VÀ TRIỂN KHAI

## 6.1. Yêu cầu môi trường

- PHP 8.x.
- MySQL hoặc MariaDB.
- Apache có `mod_rewrite`.
- PDO MySQL.
- cURL và OpenSSL.
- Node.js/npm chỉ cần khi build lại Tailwind CSS.
- Laragon được sử dụng cho môi trường phát triển local.

## 6.2. Các bước cài đặt local

1. Đặt project vào `C:\laragon\www`.
2. Bật Apache và MySQL trong Laragon.
3. Tạo database tên `bookstore_web212`.
4. Chạy `database/schema.sql`.
5. Nếu nâng cấp database cũ, chạy migrations từ `002` đến `017` theo thứ tự.
6. Chạy `database/seed.sql` nếu cần dữ liệu mẫu.
7. Sao chép `.env.example` thành `.env`.
8. Cấu hình database và tạo `APP_KEY`.
9. Trỏ DocumentRoot vào thư mục `public`.
10. Tạo tài khoản admin bằng:

```text
php tools/create_admin.php
```

11. Mở website bằng domain Laragon hoặc:

```text
http://localhost/
```

Có thể chạy tạm bằng PHP built-in server:

```text
php -S localhost:8000 -t public
```

## 6.3. Cấu hình tích hợp

Google OAuth cần các giá trị client ID, client secret và redirect URI. Redirect URI phải trùng với cấu hình trên Google Cloud Console.

SMTP cần host, port, username, password, encryption, email gửi và tên người gửi.

PayOS cần client ID, API key, checksum key, API URL và APP URL. Webhook production cần HTTPS và phải truy cập được từ Internet.

Các credential không được ghi trực tiếp vào source code hoặc commit lên Git.

## 6.4. An toàn khi triển khai

- DocumentRoot chỉ trỏ vào `public`.
- Không đưa `app`, `config`, `database` và `storage` ra public.
- Không upload `.env`, app key, log hoặc credential.
- Không ghi thông tin đăng nhập admin thật vào báo cáo.
- Không dùng lại seed trên database production.
- Backup database trước khi chạy migration.

---

# PHẦN 7 – KẾT LUẬN

## 7.1. Kết quả đạt được

Sau quá trình thực hiện, nhóm đã xây dựng được website bán sách trực tuyến BookFlower bằng PHP 8.x theo kiến trúc MVC. Hệ thống có các nhóm chức năng chính gồm catalogue, tìm kiếm, tài khoản, giỏ hàng, checkout, đơn hàng, wishlist, đánh giá và khu vực quản trị.

Về phía khách hàng, website hỗ trợ xem sách, tìm kiếm, đăng ký, đăng nhập, quản lý địa chỉ, thêm sách vào giỏ, đặt hàng, theo dõi đơn hàng và đánh giá sách đã mua. Hệ thống cũng có mô hình voucher, điểm thành viên, phân hạng khách hàng và wishlist.

Về phía quản trị viên, hệ thống hỗ trợ quản lý sách, danh mục, đơn hàng, trạng thái đơn, khách hàng, voucher, thanh toán, báo cáo và cài đặt tích hợp.

Về mặt kỹ thuật, nhóm đã áp dụng PHP OOP, MVC, PDO Prepared Statements, session, CSRF, password hashing, role authorization và transaction tồn kho. Database được thiết kế với khóa ngoại và các bảng lịch sử cần thiết cho đơn hàng, thanh toán, điểm thành viên và ví.

## 7.2. Hạn chế

- Một số tích hợp cần credential thật để kiểm thử runtime.
- Chưa có bằng chứng kiểm thử production hoặc live URL trong lần cập nhật hiện tại.
- Chưa kiểm thử đầy đủ responsive trên tất cả viewport.
- Chưa có mô hình biến thể sách.
- Các gateway MoMo, VNPay và ZaloPay mới chỉ có giá trị trong schema, chưa có adapter riêng.

## 7.3. Hướng phát triển

Trong tương lai, hệ thống có thể được mở rộng theo các hướng:

1. Hoàn thiện kiểm thử và triển khai production.
2. Tích hợp đầy đủ các cổng thanh toán cần thiết.
3. Bổ sung quản lý biến thể phiên bản sách.
4. Bổ sung phân quyền chi tiết hơn cho nhân viên quản trị.
5. Bổ sung thông báo realtime hoặc email theo trạng thái đơn.
6. Xây dựng API cho mobile application.
7. Bổ sung phân tích doanh thu nâng cao.
8. Tối ưu hiệu năng hình ảnh, cache và truy vấn database.

---

# PHỤ LỤC

## Phụ lục A – Route chính

### Catalogue

- `/`
- `/books`
- `/books/{slug}`
- `/categories/{slug}`
- `/search`

### Tài khoản

- `/login`
- `/register`
- `/forgot-password`
- `/reset-password`
- `/verify-email`
- `/auth/google`
- `/account`
- `/wishlist`

### Mua hàng

- `/cart`
- `/checkout`
- `/orders`
- `/orders/{id}`
- `/payment/payos/return`
- `/payment/payos/cancel`
- `/payment/payos/webhook`

### Admin

- `/admin`
- `/admin/reports`
- `/admin/books`
- `/admin/categories`
- `/admin/orders`
- `/admin/payments`
- `/admin/customers`
- `/admin/vouchers`
- `/admin/settings`

## Phụ lục B – Phân công nhóm

| Thành viên | Vai trò | Công việc |
|---|---|---|
| Nguyễn Đại Khang – PH66304 | Trưởng nhóm/Backend | PHP OOP, MVC, Router, bảo mật, nghiệp vụ backend |
| Nguyễn Đình Chiến – PH66270 | **[XÁC NHẬN VAI TRÒ]** | **[ĐIỀN PHẦN CÔNG VIỆC]** |
| Nguyễn Như Đạt – **[ĐIỀN MSSV]** | **[XÁC NHẬN VAI TRÒ]** | **[ĐIỀN PHẦN CÔNG VIỆC]** |

Không tự điền chữ ký hoặc phần việc nếu chưa được các thành viên xác nhận.

## Phụ lục C – Danh sách hình cần chèn

1. Use Case Diagram.
2. ERD database.
3. Sơ đồ kiến trúc MVC.
4. Giao diện trang chủ.
5. Giao diện danh sách sách.
6. Giao diện chi tiết sách.
7. Giao diện đăng nhập/đăng ký.
8. Giao diện giỏ hàng.
9. Giao diện checkout.
10. Giao diện lịch sử đơn hàng.
11. Admin dashboard.
12. Admin quản lý sách.
13. Admin quản lý đơn hàng.
14. Admin quản lý khách hàng.
15. Admin cài đặt hệ thống.
16. Kết quả kiểm thử PHP/JavaScript.

---

# TÀI LIỆU THAM KHẢO

1. Tài liệu hướng dẫn môn học trong `Guide.pdf`.
2. `README.md` của project BookFlower.
3. `docs/srs.md` – Software Requirements Specification.
4. `docs/use-cases.md` – Use Cases.
5. `docs/erd.md` – Entity Relationship Diagram.
6. `docs/mvc-architecture.md` – Kiến trúc MVC.
7. `docs/deployment.md` – Hướng dẫn triển khai.
8. `database/schema.sql` – Database schema.
9. PHP Documentation – https://www.php.net/docs.php
10. MySQL Documentation – https://dev.mysql.com/doc/
11. Tailwind CSS Documentation – https://tailwindcss.com/docs
