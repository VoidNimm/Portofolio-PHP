<?php
// config/mail.php

// --- PHPMailer/SMTP Configuration ---
// It's strongly recommended to use environment variables for these sensitive details.

define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.example.com');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 587);
define('SMTP_USERNAME', getenv('SMTP_USERNAME') ?: 'your_email@example.com');
define('SMTP_PASSWORD', getenv('SMTP_PASSWORD') ?: 'your_password');
define('SMTP_SECURE', getenv('SMTP_SECURE') ?: 'tls'); // 'tls' or 'ssl'

// Email addresses
define('MAIL_FROM_ADDRESS', getenv('MAIL_FROM_ADDRESS') ?: 'noreply@example.com');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'My Portfolio Contact Form');
define('MAIL_TO_ADDRESS', getenv('MAIL_TO_ADDRESS') ?: 'your_personal_email@example.com');
