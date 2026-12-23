AYUSH PORTFOLIO (PHP + CSS + JavaScript + MySQL)

SETUP
1. Extract this folder to: C:\xampp\htdocs\ayush_portfolio
2. Start Apache and MySQL in XAMPP Control Panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin).
4. Import portfolio.sql (creates database and messages table).
5. In db.php, confirm database credentials (default XAMPP root, blank password).
6. Open http://localhost/ayush_portfolio/index.php

VERCEL DEPLOYMENT
The Vercel build runs `node build.mjs` and publishes only the static portfolio page,
its CSS/JavaScript, and the resume from `dist`. PHP source files and the PHP/MySQL
project folders are not included in the deployment. The hosted portfolio uses a
FormSubmit contact dialog to send messages to aysssss12@gmail.com; the PHP projects
need a separate PHP/MySQL host. Confirm FormSubmit's activation email before relying
on message delivery.

PROJECTS
The AD-Cart and Hotel-ayush project cards link to AD-Cart/index.php and
Hotel-ayush/index.php for local PHP development. These folders are not included in
the Vercel static deployment, so the project links are not live on the hosted site.
RESUME
Put your PDF file in this project folder and name it resume.pdf, or change the link in index.php.
