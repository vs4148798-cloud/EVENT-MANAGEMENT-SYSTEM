Event Management System (PHP + MySQL) - XAMPP Ready

Steps to run locally (Windows with XAMPP):
1. Install XAMPP and start Apache + MySQL.
2. Copy the folder 'Event_Management_System' into XAMPP's htdocs directory (usually C:\\xampp\\htdocs\\).
3. Open phpMyAdmin (http://localhost/phpmyadmin) and import the SQL file 'eventms.sql' provided in the project to create the database and sample data.
4. Open your browser: http://localhost/Event_Management_System/index.php
5. Default DB connection uses: host=localhost, user=root, password=(empty). If you changed these, edit db_connect.php.

Files included:
- db_connect.php  : DB connection and auto-create DB if missing
- index.php       : List events
- add_event.php   : Add / Edit events
- view_event.php  : View event + register form
- register_event.php : Register handler
- registrations.php  : View registrations for event
- delete_event.php   : Delete event
- style.css
- eventms.sql        : SQL to create tables + sample events

Enjoy! If you want an export of registrations as CSV or authentication added, tell me and I will update the package.
