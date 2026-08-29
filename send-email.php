<?php
/**
 * ================================================
 *  TalentForge — Email Dispatch Service
 * ================================================
 * Handles:
 *   POST /send-email.php (formType: 'candidate' | 'contact')
 *   GET  /send-email.php?action=get_logs
 *   GET  /send-email.php?action=clear_logs
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/email-config.php';
require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

// ——————————————————————————
//  GET: return / clear logs
// ——————————————————————————
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    if ($action === 'get_logs') {
        if (file_exists(EMAIL_LOG_FILE)) {
            echo file_get_contents(EMAIL_LOG_FILE);
        } else {
            echo json_encode([]);
        }
        exit;
    }

    if ($action === 'clear_logs') {
        file_put_contents(EMAIL_LOG_FILE, json_encode([]));
        echo json_encode(['status' => 'success', 'message' => 'Logs cleared.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => 'Unknown GET action.']);
    exit;
}

// ——————————————————————————
//  POST: send emails
// ——————————————————————————
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

// Parse input
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
if (!$data) $data = $_POST;

if (empty($data)) {
    echo json_encode(['status' => 'error', 'message' => 'No submission data received.']);
    exit;
}

// Determine submission type: 'contact' vs 'candidate'
$formType = $data['formType'] ?? $data['type'] ?? (isset($data['message']) && !isset($data['jobTitle']) ? 'contact' : 'candidate');

// Helper mailer generator
function createMailer(): PHPMailer {
    $mail = new PHPMailer(true);
    if (EMAIL_USE_SMTP) {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port       = SMTP_PORT;
    }
    $mail->setFrom(COMPANY_FROM_EMAIL, COMPANY_FROM_NAME);
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    return $mail;
}

$results = [
    'sender'    => ['sent' => false, 'error' => null],
    'candidate' => ['sent' => false, 'error' => null],
    'admin'     => ['sent' => false, 'error' => null]
];

// =========================================================================
//  HANDLER 1: CONTACT US INQUIRY
// =========================================================================
if ($formType === 'contact') {
    $refId       = htmlspecialchars($data['refId'] ?? $data['id'] ?? ('TF-CNT-' . date('Y') . '-' . rand(10000, 99999)));
    $senderName  = htmlspecialchars($data['name'] ?? 'Visitor');
    $senderEmail = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $senderPhone = htmlspecialchars($data['phone'] ?? 'N/A');
    $company     = htmlspecialchars($data['company'] ?? 'N/A');
    $inquiryType = htmlspecialchars($data['inquiryType'] ?? $data['category'] ?? 'General Inquiry');
    $subject     = htmlspecialchars($data['subject'] ?? 'Website Contact Message');
    $messageRaw  = $data['message'] ?? 'No message content provided.';
    $messageText = nl2br(htmlspecialchars($messageRaw));
    $submittedAt = date('d M Y, H:i T');

    // 1. Sender Confirmation Email HTML
    $senderHtml = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>We Received Your Message — TalentForge</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#1e293b;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:35px 15px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 8px 30px rgba(6,40,77,0.08);max-width:600px;width:100%;">
      <tr><td style="background:linear-gradient(135deg,#06284d 0%,#0b3764 100%);padding:36px 32px 30px;text-align:center;">
        <div style="font-size:12px;color:#ff8a18;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:8px;">TalentForge Recruitment Agency</div>
        <h1 style="color:#ffffff;font-size:24px;margin:0 0 6px;font-weight:800;">Message Received!</h1>
        <p style="color:#cbd5e1;font-size:14px;margin:0;">Thank you for getting in touch with our team.</p>
      </td></tr>
      <tr><td style="padding:32px 36px 20px;">
        <p style="font-size:16px;margin:0 0 14px;color:#0f172a;">Dear <strong>{$senderName}</strong>,</p>
        <p style="font-size:14px;line-height:1.7;color:#475569;margin:0 0 20px;">
          Thank you for contacting <strong>TalentForge</strong>. We have received your inquiry regarding <strong>{$subject}</strong>. A dedicated recruitment specialist or account manager will review your message and reach out within <strong>24 business hours</strong>.
        </p>
        <div style="background:#f8fafc;border:1.5px solid #e2e8f0;border-left:4px solid #ff6508;border-radius:10px;padding:16px 20px;margin-bottom:24px;">
          <div style="font-size:11px;color:#64748b;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:4px;">Inquiry Reference Number</div>
          <div style="font-size:22px;font-weight:800;color:#06284d;letter-spacing:1px;">{$refId}</div>
          <div style="font-size:12px;color:#94a3b8;margin-top:2px;">Category: {$inquiryType}</div>
        </div>
      </td></tr>
      <tr><td style="padding:0 36px 24px;">
        <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 12px;padding-bottom:6px;border-bottom:1px solid #e2e8f0;">📝 Summary of Your Inquiry</h3>
        <table width="100%" cellpadding="6" cellspacing="0" style="font-size:13.5px;color:#334155;">
          <tr style="background:#f8fafc;"><td width="35%" style="color:#64748b;font-weight:600;">Subject:</td><td><strong>{$subject}</strong></td></tr>
          <tr><td style="color:#64748b;font-weight:600;">Inquiry Type:</td><td>{$inquiryType}</td></tr>
          <tr style="background:#f8fafc;"><td style="color:#64748b;font-weight:600;">Phone:</td><td>{$senderPhone}</td></tr>
          <tr><td style="color:#64748b;font-weight:600;">Company:</td><td>{$company}</td></tr>
          <tr style="background:#f8fafc;"><td style="color:#64748b;font-weight:600;">Submitted:</td><td>{$submittedAt}</td></tr>
        </table>
        <div style="margin-top:16px;background:#fff8f4;border:1px solid #ffe3d1;border-radius:8px;padding:14px 16px;">
          <div style="font-size:12px;font-weight:700;color:#c2410c;margin-bottom:6px;text-transform:uppercase;">Your Message:</div>
          <div style="font-size:13px;line-height:1.6;color:#431407;">{$messageText}</div>
        </div>
      </td></tr>
      <tr><td style="background:#f8fafc;padding:24px 36px;border-top:1px solid #e2e8f0;text-align:center;font-size:12px;color:#64748b;">
        <p style="margin:0 0 6px;"><strong>TalentForge Recruitment Agency</strong> &bull; Connecting Talent with Opportunity</p>
        <p style="margin:0;">Need immediate assistance? Email us directly at <a href="mailto:admin@agency.com" style="color:#ff6508;text-decoration:none;font-weight:600;">admin@agency.com</a></p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
HTML;

    // 2. Admin Notification Email HTML
    $adminHtml = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Contact Inquiry</title>
</head>
<body style="margin:0;padding:0;background:#0f172a;font-family:'Segoe UI',Arial,sans-serif;color:#e2e8f0;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#0f172a;padding:35px 15px;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="background:#1e293b;border-radius:16px;overflow:hidden;border:1px solid #334155;max-width:600px;width:100%;">
      <tr><td style="background:linear-gradient(135deg,#c2410c,#ff6508);padding:30px;text-align:center;">
        <div style="font-size:12px;color:#fff;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:6px;">📬 New Website Message</div>
        <h1 style="color:#ffffff;font-size:22px;margin:0 0 4px;font-weight:800;">{$subject}</h1>
        <p style="color:rgba(255,255,255,0.9);font-size:13.5px;margin:0;">Ref: {$refId} &bull; {$inquiryType}</p>
      </td></tr>
      <tr><td style="padding:28px 32px 20px;">
        <table width="100%" cellpadding="8" cellspacing="0" style="font-size:13.5px;color:#e2e8f0;background:#0f172a;border-radius:10px;border:1px solid #334155;">
          <tr><td width="30%" style="color:#94a3b8;font-weight:600;">Sender Name:</td><td><strong style="color:#fff;font-size:14.5px;">{$senderName}</strong></td></tr>
          <tr style="background:#182234;"><td style="color:#94a3b8;font-weight:600;">Email:</td><td><a href="mailto:{$senderEmail}" style="color:#38bdf8;text-decoration:none;font-weight:600;">{$senderEmail}</a></td></tr>
          <tr><td style="color:#94a3b8;font-weight:600;">Phone:</td><td><a href="tel:{$senderPhone}" style="color:#fb923c;text-decoration:none;">{$senderPhone}</a></td></tr>
          <tr style="background:#182234;"><td style="color:#94a3b8;font-weight:600;">Company / Org:</td><td>{$company}</td></tr>
          <tr><td style="color:#94a3b8;font-weight:600;">Category:</td><td><span style="background:#3b82f6;color:#fff;padding:2px 8px;border-radius:4px;font-size:12px;font-weight:700;">{$inquiryType}</span></td></tr>
          <tr style="background:#182234;"><td style="color:#94a3b8;font-weight:600;">Received:</td><td>{$submittedAt}</td></tr>
        </table>
        
        <div style="margin-top:20px;">
          <div style="font-size:13px;font-weight:700;color:#fb923c;text-transform:uppercase;margin-bottom:8px;">Message Content:</div>
          <div style="background:#0f172a;border:1px solid #334155;border-radius:10px;padding:18px;font-size:14px;line-height:1.7;color:#f8fafc;">
            {$messageText}
          </div>
        </div>

        <div style="margin-top:24px;text-align:center;">
          <a href="mailto:{$senderEmail}?subject=Re:%20{$subject}%20[Ref:%20{$refId}]" style="display:inline-block;background:linear-gradient(135deg,#ff6508,#ff8a18);color:#fff;text-decoration:none;padding:12px 24px;border-radius:8px;font-weight:700;font-size:14px;box-shadow:0 4px 14px rgba(255,101,8,0.35);">
            ✉️ Reply to {$senderName}
          </a>
        </div>
      </td></tr>
      <tr><td style="background:#0f172a;padding:18px 32px;border-top:1px solid #334155;text-align:center;font-size:12px;color:#64748b;">
        TalentForge Admin Dispatch Service &bull; Logged to system records.
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
HTML;

    // Send to Sender
    if (!empty($senderEmail)) {
        try {
            $mail = createMailer();
            $mail->addAddress($senderEmail, $senderName);
            $mail->Subject = "✅ Message Received: {$subject} — Ref: {$refId} | TalentForge";
            $mail->Body    = $senderHtml;
            $mail->AltBody = "Dear {$senderName}, thank you for contacting TalentForge regarding '{$subject}'. We have received your message (Ref: {$refId}) and our team will get back to you shortly.";
            $mail->send();
            $results['sender']['sent'] = true;
            $results['candidate']['sent'] = true;
        } catch (PHPMailerException $e) {
            $results['sender']['error'] = $mail->ErrorInfo;
        } catch (Exception $e) {
            $results['sender']['error'] = $e->getMessage();
        }
    }

    // Send to Admin
    try {
        $mail = createMailer();
        $mail->addAddress(ADMIN_EMAIL, ADMIN_NAME);
        $mail->Subject = "📬 Contact Inquiry: {$subject} — {$senderName} [Ref: {$refId}]";
        $mail->Body    = $adminHtml;
        $mail->AltBody = "New Contact Inquiry from {$senderName} ({$senderEmail}, Phone: {$senderPhone}). Category: {$inquiryType}. Subject: {$subject}. Message: " . strip_tags($messageRaw);
        $mail->send();
        $results['admin']['sent'] = true;
    } catch (PHPMailerException $e) {
        $results['admin']['error'] = $mail->ErrorInfo;
    } catch (Exception $e) {
        $results['admin']['error'] = $e->getMessage();
    }

    // Log contact entry
    if (EMAIL_LOG_ENABLED) {
        $logs = [];
        if (file_exists(EMAIL_LOG_FILE)) {
            $existing = json_decode(file_get_contents(EMAIL_LOG_FILE), true);
            if (is_array($existing)) $logs = $existing;
        }

        $logEntry = [
            'id'            => uniqid('contact_', true),
            'type'          => 'contact_inquiry',
            'timestamp'     => date('c'),
            'refId'         => $refId,
            'senderName'    => $senderName,
            'senderEmail'   => $senderEmail,
            'senderPhone'   => $senderPhone,
            'company'       => $company,
            'inquiryType'   => $inquiryType,
            'subject'       => $subject,
            'candidate' => [
                'to'        => $senderEmail,
                'subject'   => "✅ Message Received: {$subject} — Ref: {$refId}",
                'sent'      => $results['sender']['sent'],
                'error'     => $results['sender']['error'],
                'html'      => $senderHtml
            ],
            'admin' => [
                'to'        => ADMIN_EMAIL,
                'subject'   => "📬 Contact Inquiry: {$subject} — {$senderName} [Ref: {$refId}]",
                'sent'      => $results['admin']['sent'],
                'error'     => $results['admin']['error'],
                'html'      => $adminHtml
            ]
        ];

        array_unshift($logs, $logEntry);
        if (count($logs) > 200) $logs = array_slice($logs, 0, 200);
        file_put_contents(EMAIL_LOG_FILE, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $contactLogFile = __DIR__ . '/contact_messages.json';
        $contactLogs = [];
        if (file_exists($contactLogFile)) {
            $existingContact = json_decode(file_get_contents($contactLogFile), true);
            if (is_array($existingContact)) $contactLogs = $existingContact;
        }
        array_unshift($contactLogs, [
            'refId'       => $refId,
            'timestamp'   => date('c'),
            'name'        => $senderName,
            'email'       => $senderEmail,
            'phone'       => $senderPhone,
            'company'     => $company,
            'inquiryType' => $inquiryType,
            'subject'     => $subject,
            'message'     => $messageRaw,
            'status'      => 'New'
        ]);
        if (count($contactLogs) > 200) $contactLogs = array_slice($contactLogs, 0, 200);
        file_put_contents($contactLogFile, json_encode($contactLogs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    echo json_encode([
        'status'    => 'success',
        'type'      => 'contact',
        'refId'     => $refId,
        'timestamp' => date('c'),
        'emails'    => $results,
        'smtpMode'  => EMAIL_USE_SMTP ? 'SMTP' : 'PHP mail()',
        'logged'    => EMAIL_LOG_ENABLED
    ]);
    exit;
}

// =========================================================================
//  HANDLER 2: CANDIDATE CV SUBMISSION
// =========================================================================
$refId          = htmlspecialchars($data['id']          ?? ('MM-' . date('Y') . '-' . rand(10000, 99999)));
$candidateName  = htmlspecialchars($data['name']        ?? 'Candidate');
$candidateEmail = filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL);
$candidatePhone = htmlspecialchars($data['phone']       ?? 'N/A');
$candidateCity  = htmlspecialchars($data['city']        ?? '');
$candidateState = htmlspecialchars($data['state']       ?? '');
$candidateCountry = htmlspecialchars($data['country']   ?? '');
$locationStr    = trim(implode(', ', array_filter([$candidateCity, $candidateState, $candidateCountry])));
$jobTitle       = htmlspecialchars($data['jobTitle']    ?? 'Not specified');
$experience     = htmlspecialchars($data['experience']  ?? 'N/A');
$qualification  = htmlspecialchars($data['qualification'] ?? 'N/A');
$degree         = htmlspecialchars($data['degree']      ?? 'N/A');
$coverLetter    = htmlspecialchars($data['coverLetter'] ?? '');
$skills         = $data['skills'] ?? [];
if (is_string($skills)) $skills = explode(',', $skills);
$skillBadges    = implode(', ', array_map('htmlspecialchars', $skills));
$submittedAt    = date('d M Y, H:i');

// Candidate Confirmation Email HTML
$candidateHtml = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application Received</title>
</head>
<body style="margin:0;padding:0;background:#f0f4f8;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f4f8;padding:30px 0;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.10);">
      <tr><td style="background:linear-gradient(135deg,#06284d 0%,#0b3764 100%);padding:40px 40px 30px;text-align:center;">
        <div style="font-size:13px;color:#ff8a18;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:12px;">✦ TalentForge Recruitment Agency ✦</div>
        <h1 style="color:#fff;font-size:26px;margin:0 0 8px;font-weight:700;">Application Received!</h1>
        <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;">We have received your CV and will review it shortly.</p>
      </td></tr>
      <tr><td style="padding:36px 40px 20px;">
        <p style="color:#1a1a2e;font-size:16px;margin:0 0 16px;">Dear <strong>{$candidateName}</strong>,</p>
        <p style="color:#555;font-size:14px;line-height:1.7;margin:0 0 24px;">
          Thank you for applying through <strong>TalentForge</strong>. Your application has been successfully received and is now under review by our recruitment team. We will be in touch if your profile matches a suitable opportunity.
        </p>
        <div style="background:linear-gradient(135deg,#fff9e6,#fffdf5);border:2px solid #ff6508;border-radius:12px;padding:20px 24px;text-align:center;margin-bottom:28px;">
          <div style="font-size:11px;color:#888;letter-spacing:2px;text-transform:uppercase;margin-bottom:6px;">Your Reference ID</div>
          <div style="font-size:28px;font-weight:800;color:#06284d;letter-spacing:3px;">{$refId}</div>
          <div style="font-size:12px;color:#888;margin-top:4px;">Please quote this in all correspondence</div>
        </div>
      </td></tr>
      <tr><td style="padding:0 40px 28px;">
        <h3 style="color:#1a1a2e;font-size:15px;font-weight:700;margin:0 0 14px;padding-bottom:8px;border-bottom:2px solid #f0f4f8;">📋 Your Submission Summary</h3>
        <table width="100%" cellpadding="0" cellspacing="0">
          <tr>
            <td style="padding:8px 0;color:#888;font-size:13px;width:40%;">Applied Role</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:13px;font-weight:600;">{$jobTitle}</td>
          </tr>
          <tr style="background:#f8fafc;">
            <td style="padding:8px 6px;color:#888;font-size:13px;">Experience</td>
            <td style="padding:8px 6px;color:#1a1a2e;font-size:13px;">{$experience}</td>
          </tr>
          <tr>
            <td style="padding:8px 0;color:#888;font-size:13px;">Qualification</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:13px;">{$qualification} ({$degree})</td>
          </tr>
          <tr style="background:#f8fafc;">
            <td style="padding:8px 6px;color:#888;font-size:13px;">Location</td>
            <td style="padding:8px 6px;color:#1a1a2e;font-size:13px;">{$locationStr}</td>
          </tr>
          <tr>
            <td style="padding:8px 0;color:#888;font-size:13px;">Key Skills</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:13px;">{$skillBadges}</td>
          </tr>
          <tr style="background:#f8fafc;">
            <td style="padding:8px 6px;color:#888;font-size:13px;">Submitted On</td>
            <td style="padding:8px 6px;color:#1a1a2e;font-size:13px;">{$submittedAt}</td>
          </tr>
        </table>
      </td></tr>
      <tr><td style="padding:0 40px 36px;">
        <div style="background:#f0f9ff;border-left:4px solid #0284c7;border-radius:8px;padding:16px 20px;">
          <h4 style="color:#0369a1;font-size:14px;margin:0 0 6px;font-weight:700;">What happens next?</h4>
          <p style="color:#555;font-size:13px;line-height:1.6;margin:0;">
            1. Our recruiters evaluate your experience against open positions.<br>
            2. If shortlisted, we will invite you for an initial interview.<br>
            3. You can check your status anytime using your Reference ID.
          </p>
        </div>
      </td></tr>
      <tr><td style="background:#f8fafc;padding:24px 40px;border-top:1px solid #e2e8f0;text-align:center;">
        <p style="color:#888;font-size:12px;margin:0 0 6px;"><strong>TalentForge Recruitment Agency</strong></p>
        <p style="color:#aaa;font-size:11px;margin:0;">This is an automated message — please do not reply directly to this email.</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
HTML;

// Admin Notification Email HTML
$adminHtml = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>New Candidate Application</title>
</head>
<body style="margin:0;padding:0;background:#1a1a2e;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#1a1a2e;padding:30px 0;">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.30);">
      <tr><td style="background:linear-gradient(135deg,#06284d 0%,#ff6508 100%);padding:36px 40px 28px;text-align:center;">
        <div style="font-size:12px;color:#fff;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:8px;">✦ NEW APPLICATION ALERT ✦</div>
        <h1 style="color:#fff;font-size:24px;margin:0 0 6px;font-weight:700;">{$candidateName}</h1>
        <p style="color:rgba(255,255,255,0.85);font-size:14px;margin:0;">Applied for: <strong>{$jobTitle}</strong> &bull; Ref: {$refId}</p>
      </td></tr>
      <tr><td style="padding:32px 40px 20px;">
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
          <tr>
            <td style="padding:8px 0;color:#666;font-size:13px;width:35%;">Full Name</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:14px;font-weight:700;">{$candidateName}</td>
          </tr>
          <tr style="background:#f8fafc;">
            <td style="padding:8px 6px;color:#666;font-size:13px;">Email</td>
            <td style="padding:8px 6px;font-size:13px;"><a href="mailto:{$candidateEmail}" style="color:#0284c7;text-decoration:none;font-weight:600;">{$candidateEmail}</a></td>
          </tr>
          <tr>
            <td style="padding:8px 0;color:#666;font-size:13px;">Phone</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:13px;"><a href="tel:{$candidatePhone}" style="color:#1a1a2e;text-decoration:none;">{$candidatePhone}</a></td>
          </tr>
          <tr style="background:#f8fafc;">
            <td style="padding:8px 6px;color:#666;font-size:13px;">Location</td>
            <td style="padding:8px 6px;color:#1a1a2e;font-size:13px;">{$locationStr}</td>
          </tr>
          <tr>
            <td style="padding:8px 0;color:#666;font-size:13px;">Experience</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:13px;font-weight:600;">{$experience}</td>
          </tr>
          <tr style="background:#f8fafc;">
            <td style="padding:8px 6px;color:#666;font-size:13px;">Qualification</td>
            <td style="padding:8px 6px;color:#1a1a2e;font-size:13px;">{$qualification} — {$degree}</td>
          </tr>
          <tr>
            <td style="padding:8px 0;color:#666;font-size:13px;">Skills</td>
            <td style="padding:8px 0;color:#1a1a2e;font-size:13px;">{$skillBadges}</td>
          </tr>
        </table>
        <div style="background:#f8fafc;border-radius:8px;padding:16px 20px;border-left:4px solid #ff6508;margin-bottom:24px;">
          <div style="font-size:12px;font-weight:700;color:#06284d;margin-bottom:6px;text-transform:uppercase;">Cover Note / Summary:</div>
          <p style="font-size:13px;color:#555;line-height:1.6;margin:0;">{$coverLetter}</p>
        </div>
      </td></tr>
      <tr><td style="padding:0 40px 32px;text-align:center;">
        <p style="color:#888;font-size:12px;margin:0 0 16px;">Access the Admin Portal to review full candidate details and notes.</p>
        <a href="mailto:{$candidateEmail}?subject=Application%20Update%20%E2%80%94%20Ref:%20{$refId}" style="display:inline-block;background:linear-gradient(135deg,#ff6508,#ff8a18);color:#fff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:700;font-size:14px;box-shadow:0 4px 14px rgba(255,101,8,0.35);">
          ✉️ Reply to Candidate
        </a>
      </td></tr>
      <tr><td style="background:#f8fafc;padding:20px 40px;border-top:1px solid #e2e8f0;text-align:center;">
        <p style="color:#888;font-size:12px;margin:0;">TalentForge Admin Dispatch Service &bull; Timestamp: {$submittedAt}</p>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
HTML;

// 1. Candidate Confirmation
if (!empty($candidateEmail)) {
    try {
        $mail = createMailer();
        $mail->addAddress($candidateEmail, $candidateName);
        $mail->Subject = "✅ Application Received — Ref: {$refId} | TalentForge";
        $mail->Body    = $candidateHtml;
        $mail->AltBody = "Dear {$candidateName}, your application (Ref: {$refId}) has been received. We will review your CV and contact you shortly. Thank you for applying with TalentForge.";
        $mail->send();
        $results['candidate']['sent'] = true;
    } catch (PHPMailerException $e) {
        $results['candidate']['error'] = $mail->ErrorInfo;
    } catch (Exception $e) {
        $results['candidate']['error'] = $e->getMessage();
    }
}

// 2. Admin Notification
try {
    $mail = createMailer();
    $mail->addAddress(ADMIN_EMAIL, ADMIN_NAME);
    $mail->Subject = "🎯 New Candidate: {$candidateName} — {$jobTitle} [Ref: {$refId}]";
    $mail->Body    = $adminHtml;
    $mail->AltBody = "New candidate application received. Name: {$candidateName}, Role: {$jobTitle}, Email: {$candidateEmail}, Phone: {$candidatePhone}. Login to the portal to view details.";
    $mail->send();
    $results['admin']['sent'] = true;
} catch (PHPMailerException $e) {
    $results['admin']['error'] = $mail->ErrorInfo;
} catch (Exception $e) {
    $results['admin']['error'] = $e->getMessage();
}

// Log to JSON file
if (EMAIL_LOG_ENABLED) {
    $logs = [];
    if (file_exists(EMAIL_LOG_FILE)) {
        $existing = json_decode(file_get_contents(EMAIL_LOG_FILE), true);
        if (is_array($existing)) $logs = $existing;
    }

    $logEntry = [
        'id'            => uniqid('email_', true),
        'type'          => 'candidate_application',
        'timestamp'     => date('c'),
        'refId'         => $refId,
        'candidateName' => $candidateName,
        'candidateEmail'=> $candidateEmail,
        'jobTitle'      => $jobTitle,
        'candidate' => [
            'to'        => $candidateEmail,
            'subject'   => "✅ Application Received — Ref: {$refId}",
            'sent'      => $results['candidate']['sent'],
            'error'     => $results['candidate']['error'],
            'html'      => $candidateHtml
        ],
        'admin' => [
            'to'        => ADMIN_EMAIL,
            'subject'   => "🎯 New Candidate: {$candidateName} — {$jobTitle} [Ref: {$refId}]",
            'sent'      => $results['admin']['sent'],
            'error'     => $results['admin']['error'],
            'html'      => $adminHtml
        ]
    ];

    array_unshift($logs, $logEntry);
    if (count($logs) > 200) $logs = array_slice($logs, 0, 200);
    file_put_contents(EMAIL_LOG_FILE, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Response
echo json_encode([
    'status'    => 'success',
    'type'      => 'candidate',
    'refId'     => $refId,
    'timestamp' => date('c'),
    'emails'    => $results,
    'smtpMode'  => EMAIL_USE_SMTP ? 'SMTP' : 'PHP mail()',
    'logged'    => EMAIL_LOG_ENABLED
]);
