# BÁO CÁO BÀI TẬP: BAGISTO HEADLESS COMMERCE

**Sinh viên:** Nguyễn Đức Dương  
**MSSV:** 23810310091  
**Lớp:** D18CNPM2

---

## 📸 MINH CHỨNG THỰC HIỆN

### PHẦN 1: Cài đặt Hệ thống
> [!IMPORTANT]  
> Ảnh chụp màn hình danh sách sản phẩm trong Admin Panel sau khi thêm 03 sản phẩm có định danh cá nhân.

![Danh sách sản phẩm Admin](bagisto2.png)

---

### PHẦN 2: Khai thác GraphQL API
> [!IMPORTANT]  
> Kết quả truy vấn dữ liệu tùy biến thông qua GraphQL Playground.

#### Query 1: Lấy danh sách Categories
![Query 1](query1.png)

#### Query 2: Lấy 05 sản phẩm mới nhất
![Query 2](query2.png)

#### Query 3: Lọc sản phẩm theo tên sinh viên (Kèm Console định danh)
![Query 3](query3.png)

---

## 📝 TRẢ LỜI CÂU HỎI BẮT BUỘC (PHẦN IV)

### 1. So sánh sự khác biệt về lưu lượng dữ liệu (Payload) giữa REST API và GraphQL?
**Trả lời:** - **REST API (Over-fetching):** Thường trả về toàn bộ dữ liệu của một tài nguyên (ví dụ sản phẩm bao gồm hàng chục trường như tên, giá, mô tả, ảnh, thuộc tính, SEO...). Chẳng hạn, nếu chỉ cần lấy tên sản phẩm, REST vẫn gửi về Payload rất lớn (~10-20KB), gây lãng phí băng thông.
- **GraphQL:** Cho phép client chỉ định chính xác các trường cần lấy (ví dụ: `name`, `id`). Payload trả về cực kỳ tinh gọn (chỉ vài trăm Byte), giúp tốc độ tải trang nhanh hơn và giảm tải cho hệ thống, đặc biệt quan trọng trong kiến trúc Headless.

### 2. Nếu muốn thay đổi giá của một sản phẩm qua Headless API, em sẽ sử dụng loại hành động nào trong GraphQL (Query hay Mutation)? Giải thích tại sao?
**Trả lời:** - **Hành động:** Sử dụng **Mutation**.
- **Giải thích:** Trong GraphQL, **Query** được sử dụng thuần túy cho mục đích đọc và lấy dữ liệu (tương đương phương thức GET trong REST). Ngược lại, **Mutation** được thiết kế riêng để thực hiện các hành động làm thay đổi trạng thái dữ liệu trên Server (tương tự POST, PUT, DELETE), bao gồm việc cập nhật thông tin như thay đổi giá sản phẩm. Việc sử dụng Mutation giúp đảm bảo tính rõ ràng về mục đích của API và bảo mật dữ liệu.

---

## 🌐 FRONTEND ĐƠN GIẢN
> [!NOTE]  
> Mã nguồn Frontend sử dụng Fetch API để gọi GraphQL dữ liệu động từ hệ thống.

![Giao diện Frontend đơn giản](frontendNDD.png)
