BURIE CAMPUS CUP - PHASE 1
==========================

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.1+ recommended
- MySQL 5.7+ / MariaDB supported
- VS Code or another code editor

INSTALLATION
1. Extract the ZIP file.
2. Copy the folder "burie-campus-cup" into:
   C:\xampp\htdocs\
3. Open XAMPP Control Panel.
4. Start Apache and MySQL.
5. Open phpMyAdmin:
   http://localhost/phpmyadmin
6. Choose Import, select:
   burie-campus-cup/database/burie_campus_cup.sql
   then click Import/Go.
7. If your MySQL root password is not blank, edit:
   burie-campus-cup/config/database.php
   and set $dbPass to your actual local MySQL password.
8. Open:
   http://localhost/burie-campus-cup/
9. Create the two admin accounts once:
   http://localhost/burie-campus-cup/admin/create_admins.php
   Enter a valid email and a unique password of at least 12 characters
   for Eyob A and Fekadu F.
10. After successful creation, DELETE:
    C:\xampp\htdocs\burie-campus-cup\admin\create_admins.php
11. Admin login:
    http://localhost/burie-campus-cup/admin/login.php
    Usernames: eyob and fekadu
12. Public website:
    http://localhost/burie-campus-cup/

IMPORTANT
- Do not upload this local config with root/no password to public hosting.
- Use separate hosting database credentials when deploying.
- Keep backups of the database.
- This is Phase 1 foundation. Full CRUD, match lineup editor, live score
  updates, language switcher and complete admin tools are later phases.
- Current seeded season label is 2026. You can change it in phpMyAdmin
  or through the season management module in a later phase.
