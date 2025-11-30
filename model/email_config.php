<?php
// Email / SMTP configuration for PHPMailer

// Gmail SMTP server
define('CMS_SMTP_HOST', 'smtp.gmail.com');
define('CMS_SMTP_PORT', 587);
define('CMS_SMTP_SECURE', 'tls');

// Your Gmail address
define('CMS_SMTP_USERNAME', 'cateringsystem1@gmail.com');

// ⚠️ IMPORTANT:
// Replace APP_PASSWORD_HERE with your real 16-character Google App Password
// (NOT your normal Gmail login password)
define('CMS_SMTP_PASSWORD', 'zxuq goks hotw gryq');

// From details
define('CMS_EMAIL_FROM', 'cateringsystem1@gmail.com');
define('CMS_EMAIL_FROM_NAME', 'Catering Management System');

// Admin notifications receiver (can be same as above or your admin email)
define('CMS_EMAIL_ADMIN', 'cateringsystem1@gmail.com');
