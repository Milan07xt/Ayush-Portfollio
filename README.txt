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

VERCEL DEPLOYMENT
The Vercel build runs `node build.mjs` and publishes only the static portfolio page,
its CSS/JavaScript, and the resume from `dist`. PHP source files and the PHP/MySQL
project folders are not included in the deployment. The hosted portfolio uses direct
email and phone links; the PHP projects need a separate PHP/MySQL host.

PROJECTS
The AD-Cart and Hotel-ayush projects require a separate PHP/MySQL host. Their cards
link to the portfolio contact section instead of broken local deployment paths.
RESUME
Put your PDF file in this project folder and name it resume.pdf, or change the link in index.php.
