เว็บไซต์ร้านจิรวัสสังฆภัณฑ์ โคราช (ฉบับร่าง: เติมส่วนที่อยู่ใน [ ] ก่อนส่ง)
====================================================================
URL เว็บไซต์ที่อัปโหลดแล้ว : [URL บนเซิร์ฟเวอร์ของมหาวิทยาลัย]
กลุ่มที่                    : [ลำดับกลุ่ม]

ไฟล์ในชุดส่งงาน
  jirawat/               โฟลเดอร์เว็บไซต์ (WordPress)
  SQL_jirawat.sql        ฐานข้อมูล
  Readme_jirawat.txt     ไฟล์นี้
  Manual_jirawat.docx    คู่มือผู้ใช้
  Report_jirawat.docx    รายงาน และร้อยละการทำงานของสมาชิก
  Screens_jirawat.docx   ภาพหน้าจอทุกหน้า

โปรแกรมที่ใช้ทดสอบ : PHP 8.1, MySQL 8.0, WordPress 7.2

ก. ติดตั้งในเครื่อง (XAMPP หรือ Laragon)
--------------------------------------------------------------------
1. เปิด Apache/Nginx และ MySQL
2. คัดลอกโฟลเดอร์ jirawat ไปไว้ใน htdocs (XAMPP) หรือ www (Laragon)
3. เปิด phpMyAdmin สร้างฐานข้อมูลชื่อ jirawat_db เลือก utf8mb4_unicode_520_ci
4. เลือก jirawat_db แล้วกด Import ไฟล์ SQL_jirawat.sql
5. เปิด jirawat/wp-config.php ตรวจ DB_NAME, DB_USER, DB_PASSWORD, DB_HOST
   ค่าเริ่มต้นคือผู้ใช้ root ไม่มีรหัสผ่าน
6. เปิด http://localhost/jirawat/

ข. ติดตั้งบนเซิร์ฟเวอร์ของมหาวิทยาลัย
--------------------------------------------------------------------
1. สำรองไฟล์และฐานข้อมูลเดิมก่อน
2. อัปโหลดทุกไฟล์ในโฟลเดอร์ jirawat และ Import SQL_jirawat.sql
3. แก้ DB_NAME, DB_USER, DB_PASSWORD, DB_HOST ใน wp-config.php
   ตามข้อมูลที่ผู้ช่วยสอนให้มา
4. เพิ่ม 2 บรรทัดนี้ใน wp-config.php ก่อนบรรทัด require_once
     define( 'WP_HOME',    'https://ที่อยู่เว็บจริง' );
     define( 'WP_SITEURL', 'https://ที่อยู่เว็บจริง' );
5. เข้า /wp-admin ติดตั้งปลั๊กอิน Better Search Replace
   เปลี่ยน http://localhost/jirawat เป็นที่อยู่เว็บจริงในทุกตาราง
   ถ้าไม่ทำข้อนี้ ภาพและลิงก์บางส่วนจะยังชี้มาที่ localhost
6. ไปที่ ตั้งค่า > ลิงก์ถาวร แล้วกดบันทึก 1 ครั้ง
7. ลบปลั๊กอิน Better Search Replace แล้วตรวจทุกหน้าทั้งไทยและอังกฤษ

หลังบ้าน : [URL]/wp-admin
บัญชีผู้ดูแล : [แจ้งผู้สอนตามช่องทางที่กำหนด และเปลี่ยนรหัสผ่านก่อนขึ้นเซิร์ฟเวอร์จริง]
