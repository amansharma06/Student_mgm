STUDENT MANAGEMENT SYSTEM - XAMPP

1. Extract this ZIP.
2. Copy the folder student_management_system into your XAMPP htdocs folder:
   C:\xampp2\htdocs\
   (If your XAMPP is installed at C:\xampp, use C:\xampp\htdocs\)
3. Start Apache and MySQL in XAMPP Control Panel.
4. In phpMyAdmin, confirm database student_mgm contains both tables:
   admin and students_data. Do NOT import again if already imported.
5. Open: http://localhost/student_management_system/

Admin demo login:
Email: admin1@gmail.com
Password: 12345

Database setting:
db.php uses database name student_mgm, MySQL user root and blank password.
If your database has another name, change $dbname in db.php.

This project matches the supplied SQL schema:
admin(adminid,email,password)
students_data(id,name,course,gender,email,password,mysqlTime)

The supplied SQL admin passwords are stored as plain text, so this local demo
supports that format. Do not use the demo credentials on a public website.
