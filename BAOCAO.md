# BÁO CÁO BÀI TẬP: BAGISTO HEADLESS COMMERCE

**Sinh viên:** Nguyễn Đức Dương  
**MSSV:** [Vui lòng điền MSSV của bạn tại đây]

---

## 📸 MINH CHỨNG THỰC HIỆN

### PHẦN 1: Cài đặt Hệ thống
> [!IMPORTANT]  
> *Ảnh chụp màn hình danh sách sản phẩm trong Admin Panel sau khi thêm 03 sản phẩm.*  
> **bagisto2.png**

### PHẦN 2: Khai thác GraphQL API (Query 3)
> [!IMPORTANT]  
> *Ảnh chụp màn hình kết quả Query 3 trong GraphQL Playground kèm tab Console có dòng chữ định danh.*  
> **query1.png**
> **query2.png**
> **query3.png**

---

## 📝 TRẢ LỜI CÂU HỎI BẮT BUỘC (PHẦN IV)

### 1. So sánh sự khác biệt về lưu lượng dữ liệu (Payload) giữa REST API và GraphQL?
**Trả lời:**  
- **REST API (Over-fetching):** Thường trả về toàn bộ dữ liệu của một tài nguyên (ví dụ sản phẩm bao gồm hàng chục trường như tên, giá, mô tả, ảnh, thuộc tính, SEO...). Chẳng hạn, nếu chỉ cần lấy tên sản phẩm, REST vẫn gửi về Payload rất lớn (~10-20KB), gây lãng phí băng thông.
- **GraphQL:** Cho phép client chỉ định chính xác các trường cần lấy (ví dụ: `name`, `id`). Payload trả về cực kỳ tinh gọn (chỉ vài trăm Byte), giúp tốc độ tải trang nhanh hơn và giảm tải cho hệ thống, đặc biệt quan trọng trong kiến trúc Headless.

### 2. Nếu muốn thay đổi giá của một sản phẩm qua Headless API, em sẽ sử dụng loại hành động nào trong GraphQL (Query hay Mutation)? Giải thích tại sao?
**Trả lời:**  
- **Hành động:** Sử dụng **Mutation**.
- **Giải thích:** Trong GraphQL, **Query** được sử dụng thuần túy cho mục đích đọc và lấy dữ liệu (tương đương phương thức GET trong REST). Ngược lại, **Mutation** được thiết kế riêng để thực hiện các hành động làm thay đổi trạng thái dữ liệu trên Server (tương tự POST, PUT, DELETE), bao gồm việc cập nhật thông tin như thay đổi giá sản phẩm. Việc sử dụng Mutation giúp đảm bảo tính rõ ràng về mục đích của API và bảo mật dữ liệu.

---

## 🌐 FRONTEND ĐƠN GIẢN
Link truy cập nội bộ (sau khi đã bật Server): `http://localhost/bagisto/public/frontend.html`

> [!NOTE]  
> Mã nguồn Frontend sử dụng Fetch API để gọi GraphQL dữ liệu động từ hệ thống.
> **frontend.png**
