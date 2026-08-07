### Chống XSS: 
Sử dụng hàm htmlspecialchars(), chuyển một số các kí tự đặc biệt thành kí tự HTML.  
#### VD: 
"<" chuyển thành &lt  
">" chuyển thành &gt  
Với chuỗi `<script>alert("abc")</script>`   
-> HTML output `&lt;script&gt;alert("abc")&lt;/script&gt;`  
-> Browser output: `<script>alert("abc")</script>`
-> Đoạn script không được thực thi

### Chống SQL Injection:
Sử dụng prepared statement  
#### VD:  
- `$stmt = $conn->prepare("SELECT * FROM USERS WHERE userID = ?")`  
Ở bước này server biên dịch khung câu lệnh nhưng chưa thực hiện  

- `$stmt->bind_param("i", $uid)`  
`$stmt->execute()`  
Bước bind_param gửi dữ liệu đến server và gán dữ liệu vào theo thứ tự tham số. Dữ liệu gửi lên được đẩy trực tiếp vào các ô nhớ tương ứng với tham số ?, không thực hiện phân tích cú pháp và biên dịch lại câu lệnh SQL nên các kí tự đặc biệt như `'`, `--`, `"` được xử lý như một mảng byte thô -> không làm thay đổi câu truy vấn

### Lưu password hash:  
Sử dụng hàm `password_hash(<i>Chuỗi cần hash</i>, <i>Phương thức hash</i>)` và verify bằng `password_verify(<i>Chuỗi người dùng nhập</i>, <i>Chuỗi sau khi hash</i>)`

#### VD: 
`password_hash($pwd, PASSWORD_DEFAULT)`  
PASSWORD_DEFAULT: Sử dụng bcrypt algorithm (cập nhật liên tục)  
`password_verify($input_pwd, $hashed_pwd)`




