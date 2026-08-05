# MiniShop CSE485 - Buoi 4

Ung dung PHP thuần minh hoa CRUD bang PDO cho bang `categories`.

## Chay ung dung

1. Bat Apache va MySQL trong XAMPP.
2. Mo phpMyAdmin, chon tab **Import**, va import file `database.sql`.
3. Dat thu muc nay trong `xampp/htdocs`, sau do mo `http://localhost/B%C3%A0i%204/`.

Thong tin ket noi mac dinh nam trong `config.php` (`root`, mat khau rong). Cap nhat file nay neu MySQL cua ban dung thong tin khac.

## Tinh nang

- Them, xem, sua, xoa danh muc.
- PDO prepared statements cho moi truy van co du lieu nguoi dung.
- Rang buoc `UNIQUE` cho ten danh muc va thong bao khi trung ten.
- Chong XSS khi hien thi va CSRF cho cac thay doi du lieu.
