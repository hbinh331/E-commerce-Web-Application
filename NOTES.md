+ chuc nang upload anh trong profile. 
+ tìm cách lưu password hash đi (md5, sha1)
+ sửa sqli trong add to cart, login

```
GET /addToCart.php?pid=2'+AND+SLEEP(5)--+- HTTP/1.1
Host: 192.168.3.65
Accept-Language: en-US,en;q=0.9
Upgrade-Insecure-Requests: 1
User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36
Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7
Referer: http://192.168.3.65/index.php
Accept-Encoding: gzip, deflate, br
Cookie: PHPSESSID=ibq5k281tdlstabhhav13bi7ft
Connection: keep-alive

```

$username = ' or 1=1 -- -

SELECT role, userID, name, orderCount FROM USERS WHERE username='$username' AND password='$password'


+ sửa xss trong User management (Admin)
