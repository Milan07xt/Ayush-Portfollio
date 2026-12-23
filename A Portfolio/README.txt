AYUSH PORTFOLIO (PHP + CSS + JavaScript + MySQL)

SETUP
1. Extract this folder to: C:\xampp\htdocs\ayush_portfolio
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin).
4. Import portfolio.sql (creates database and messages table).
5. In db.php, confirm database credentials (default XAMPP root, blank password).
6. In project folder, run: composer install
   (Composer must be installed; this installs PHPMailer.)
7. Optional email setup: edit config.php and fill:
   smtp_username = your Gmail
   smtp_app_password = Google App Password (not your normal password)
   recipient_email = where contact form submissions should be delivered
   Create App Password in Google Account security settings; 2-Step Verification must be enabled.
8. Open http://localhost/ayush_portfolio/index.php

CONTACT FORM
- Every valid message is saved to the messages table.
- Email delivery is attempted only after SMTP config is filled and PHPMailer is installed.
- SMTP failures are logged in PHP error log; don't put real credentials in public repos.

PROJECT LINKS
The project cards currently link to AD-Cart and Hotel-ayush folders if you place those projects beside this portfolio. Edit index.php to change these URLs.
RESUME
Put your PDF file in this project folder and name it resume.pdf, or change the link in index.php.
