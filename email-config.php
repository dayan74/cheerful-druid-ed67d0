<?php
/**
 * ================================================
 *  Recruitment Agency — Email Configuration
 * ================================================
 *
 * SETUP INSTRUCTIONS:
 * -------------------
 * To send REAL emails via Gmail SMTP:
 *
 *  1. Set EMAIL_USE_SMTP = true
 *  2. Enter your Gmail address in SMTP_USERNAME
 *  3. Generate a Gmail App Password:
 *     - Go to https://myaccount.google.com/apppasswords
 *     - Select "Mail" and your device, then Generate
 *     - Copy the 16-character password into SMTP_PASSWORD
 *  4. Set ADMIN_EMAIL to where admin notifications should go
 *  5. Set COMPANY_FROM_EMAIL to your agency's sender address
 *
 * All submissions are ALWAYS logged to email_dispatch_log.json
 * regardless of SMTP success/failure.
 */

// ——————————————————————————
//  SMTP / Mail Delivery Mode
// ——————————————————————————
define('EMAIL_USE_SMTP', true);   // true = Gmail SMTP | false = PHP mail()

// ——————————————————————————
//  Gmail SMTP Settings
// ——————————————————————————
define('SMTP_HOST',       'smtp.gmail.com');
define('SMTP_PORT',       587);
define('SMTP_ENCRYPTION', 'tls');         // 'tls' for port 587 | 'ssl' for port 465
define('SMTP_USERNAME',   'mamidayanmami@gmail.com');   // ← Change this
define('SMTP_PASSWORD',   'hhmv oqbt yypc kvib');    // ← Gmail App Password

// ——————————————————————————
//  Sender & Admin Details
// ——————————————————————————
define('COMPANY_NAME',        'Recruitment Agency');
define('COMPANY_FROM_EMAIL',  'mamidayanmami@gmail.com');    // ← Sender email
define('COMPANY_FROM_NAME',   'Recruitment Agency Team');
define('ADMIN_EMAIL',         'iamdayan@gmail.com');         // ← Admin notification email
define('ADMIN_NAME',          'Recruitment Admin');

// ——————————————————————————
//  Email Logging
// ——————————————————————————
define('EMAIL_LOG_FILE', __DIR__ . '/email_dispatch_log.json');
define('EMAIL_LOG_ENABLED', true);
