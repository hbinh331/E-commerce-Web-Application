## Tài khoản admin:
- username: adm
- password: adm

## Sửa XSS:
### Phương pháp:
Sử dụng hàm `htmlspecialchars()`
### Giải thích:
Hàm `htmlspecialchars()` chuyển một số kí tự đặc biệt về kí tự html.  
<b>Ví dụ:</b>  
Giả sử người dùng nhập input username là `<script>alert(abc)</script>`  
Dữ liệu được lấy qua biến `$_POST`, bọc bởi hàm `htmlspecialchars()`, khi đó:  
HTML output là: `$lt;script$gt;alert(abc)$lt;/script$gt;`  
Browser output là: `<script>alert(abc)</script>`.
=> Browser sẽ nhìn thấy các kí tự html `$lt`, `$gt` thay vì kí tự `<`, `>` và sẽ dịch ra text thuần thay vì đọc thành một đoạn code javascript.

## Sửa SQL Injection:
### Phương pháp:  
Sử dụng prepared statement
### Giải thích:
Prepared statement quá trình thực hiện truy vấn thành 2 giai đoạn:  
- Giai đoạn 1: Gửi lên server một template của câu truy vấn với các tham số chưa được đặt cụ thể.    
VD: `$stmt = $conn->prepare("SELECT * FROM USERS WHERE userID = ?");` 
- Giai đoạn 2: Gán dữ liệu vào câu truy vấn theo thứ tự tham số và thực thi câu truy vấn.  
VD:  
`$stmt->bind_param("i", $uid);`  
`$stmt->execute();` 

-> Ở giai đoạn 1 server sẽ biên dịch câu truy vấn trước. Sau đó ở giai đoạn 2 dữ liệu được gửi lên được coi là các byte dữ liệu thô đi thẳng vào vùng nhớ tương ứng tham số ?. Các kí tự như `'` hay `--` do đó cũng được coi là dữ liệu thuần nên không ảnh hưởng đến câu truy vấn.

## Lưu mật khẩu hash:
### Phương pháp:
Sử dụng hàm password_hash(dữ liệu cần hash, thuật toán hash) để lưu và password_verify(dữ liệu cần check, dữ liệu đối chiếu) để check  
### Giải thích:
Dữ liệu cần hash: `$input_pwd`  
Gọi hàm `password_hash($input_pwd, PASSWORD_DEFAULT)`. `PASSWORD_DEFAULT` là thuật toán hash (mặc định là bcrypt).  
Khi verify, sử dụng hàm `password_verify($input_pwd, $hashed_pwd)`, trả về True nếu 2 chuỗi match.