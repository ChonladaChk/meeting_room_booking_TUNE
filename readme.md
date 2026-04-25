
AUTHER BY CHONLADA KHAMWICHIT 



## ภาพรวม

ระบบนี้คือเว็บสำหรับจองห้องประชุม (Calendar + Booking form) ผู้ใช้งานทั่วไปสามารถเลือกห้อง เลือกวันที่และช่วงเวลา แล้วกดยืนยันการจอง ส่วนเจ้าหน้าที่มีหน้าจอแอดมินเพื่อแก้ไขหรือลบการจอง

- ใช้ปฏิทิน (FullCalendar) สำหรับแสดงวันที่
- ฟอร์มจองมีการเช็กเวลาแบบเรียลไทม์ (AJAX/fetch)
- ฝั่งเซิร์ฟเวอร์เป็น PHP + MySQL (mysqli + prepared statements)
- การล็อกอินแอดมินเป็นแบบฝัง username และเก็บรหัสผ่านเป็น hash (Bcrypt)

---



## โครงสร้างไฟล์สำคัญ

- **index.html**: หน้าปฏิทินหลัก (อยู่หน้าสุดของโปรเจกต์)
- **page/**: โฟลเดอร์เก็บหน้าเว็บอื่นๆ เช่น `bookingForm.html` (ฟอร์มสำหรับสร้างการจอง)
- **server/**: โฟลเดอร์ระบบหลังบ้าน (Backend API)
  - `connectDB.php`: การเชื่อมต่อฐานข้อมูล
  - `saveBooking.php`: API รับการจอง และตรวจเวลาไม่ชนกันก่อนบันทึก
  - `getBookedDates.php` / `getBookings.php`: API ดึงวันที่/ช่วงเวลาที่ถูกจอง
- **admin/**: โฟลเดอร์หน้าจอเจ้าหน้าที่ (Admin Dashboard)
  - ล็อกอินเข้าสู่ระบบผ่าน `admin_login.php`
- **database.sql**: สคริปต์สร้างฐานข้อมูล `meeting_booking` (สำหรับนำไปติดตั้งเอง)

---

## Technicals

- Frontend: HTML, CSS (Tailwind), JavaScript (DOM, Fetch API)
- UI: FullCalendar (แสดงปฏิทิน)
- AJAX: ใช้ `fetch()` ส่ง POST แบบ `application/x-www-form-urlencoded` ไปยัง PHP endpoints
- Backend: PHP (mysqli) — ใช้ prepared statements เพื่อป้องกัน SQL injection
- Database: MySQL / MariaDB
- Authentication (admin): PHP `session` + `password_verify()` กับ hash ที่ฝังไว้ใน `admin_login.php`

---

## work flow

1. หน้า `index.html` / `bookingForm.html` โหลดปฏิทินและขอวันที่ที่มีการจองจาก `getBookedDates.php` (POST)
2. เมือ่ผู้ใช้เลือกห้องและวันที่ หน้าฟอร์มจะเรียก `getBookings.php` เพื่อดึงช่วงเวลาที่ถูกจองแล้ว และแสดง time slots (DOM manipulation)
3. ผู้ใช้เลือกเวลา กรอกชื่อ เบอร์ และยืนยัน ระบบส่งข้อมูลด้วย `fetch('saveBooking.php', { method: 'POST', body: ... })`
4. ฝั่งเซิร์ฟเวอร์ (saveBooking.php) จะเช็กความถูกต้อง, ตรวจสอบเวลาซ้ำด้วย query ที่มีเงื่อนไขเวลาซ้อนกัน (prepared statement) แล้วบันทึกถ้าไม่มีปัญหา ส่งผลลัพธ์กลับเป็น JSON
5. ฝั่งแอดมิน: `admin_login.php` เช็ครหัสผ่านโดยใช้ `password_verify()` กับค่าฮาชที่ฝังไว้ หากถูกต้องจะตั้ง `$_SESSION['admin_logged_in']` และให้เข้าถึง `admin_dashboard.php` และ `admin_action.php` (ซึ่งมีการตรวจ session ก่อนกระทำการใด ๆ)

---

## Log in system

ระบบล็อกอินของแอดมินใช้ฐานข้อมูลในการจัดเก็บ (ตาราง `user`) โดยตรวจสอบจากฟิลด์ `username` และตรวจสอบรหัสผ่านด้วย `password_verify()` กับรหัสผ่านที่เข้ารหัสแบบ Bcrypt ไว้

หากต้องการเพิ่มผู้ใช้ใหม่หรือแก้ไขรหัสผ่าน ต้องทำการ Gen Hash รหัสผ่านก่อน ตัวอย่างเช่น:
```bash
php -r "echo password_hash('รหัสผ่านใหม่', PASSWORD_DEFAULT) . PHP_EOL;"
```
แล้วนำ Hash ที่ได้ไปใส่ลงในฐานข้อมูลตาราง `user` ตรงช่อง `password_hash`

---

## วิธีเอาไป Host 

1. เตรียมเซิร์ฟเวอร์ (LAMP / Apache+PHP หรือ Nginx+PHP-FPM) และ MySQL/MariaDB
2. คัดลอกโค้ดไปไว้ใน DocumentRoot ของเว็บโฮสต์ หรือวางในโฟลเดอร์ที่ตั้งค่าไว้
3. นำไฟล์ `database.sql` ไป import เข้า MySQL (ไฟล์มีคำสั่ง CREATE DATABASE ด้วย)

	- แบบ CLI:

	```bash
	mysql -u root -p < database.sql
	```

	- หรือใช้ phpMyAdmin แล้ว import ไฟล์

4. ในโฟลเดอร์ `server/` ให้คัดลอกไฟล์ `connectDB.example.php` แล้วเปลี่ยนชื่อเป็น `connectDB.php` จากนั้นแก้ค่าการเชื่อมต่อฐานข้อมูลให้ตรงกับโฮสต์จริง:

```php
$db_host = 'localhost';   // หรือ IP/hostname ของ DB server
$db_name = 'meeting_booking';
$db_user = 'your_db_user';
$db_pass = 'your_db_password';
```

5. ผู้ใช้ผู้ดูแลระบบ (Admin) สามารถตั้งค่าได้ผ่านตาราง `user` ในฐานข้อมูล


6. ตรวจสอบ permission ของโฟลเดอร์/ไฟล์ ให้เว็บเซิร์ฟเวอร์อ่าน/เขียนเฉพาะที่จำเป็นเท่านั้น

---

## ตัวอย่างการทดสอบ endpoint ด้วย curl

เช็กว่าเซิร์ฟเวอร์ตอบ JSON จาก `getBookedDates.php`:

```bash
curl -X POST -d "room_id=1&month=4&year=2026" https://your-domain/server/getBookedDates.php
```

ส่งการจอง (ทดสอบ):

```bash
curl -X POST -d "room_id=1&date=2026-04-26&start_time=09:00:00&end_time=10:00:00&booked_by=Test&tel=0123456789&people=10&purpose=ทดสอบ" https://your-domain/server/saveBooking.php
```

---

## ปัญหาที่อาจเจอและการแก้ไขเบื้องต้น

- ถ้าเชื่อม DB ไม่ได้: ตรวจ `connectDB.php` / ชื่อฐาน/username/password / ตรวจว่า MySQL รันอยู่
- ถ้าการจองบอกซ้ำทั้ง ๆ ที่ว่าง: ตรวจ logicใน `saveBooking.php` และ timezone ของเซิร์ฟเวอร์/ฐานข้อมูล
- ถ้าแอดมินล็อกอินไม่ได้: ตรวจ `admin/admin_login.php` ว่า `$admin_username` ถูกต้อง และฮาชใหม่ถูกสร้างอย่างถูกวิธี

