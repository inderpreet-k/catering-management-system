<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load email config
require_once __DIR__ . '/email_config.php';

// Load PHPMailer classes
require_once __DIR__ . '/../libraries/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../libraries/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../libraries/PHPMailer-master/src/SMTP.php';

/**
 * Send an email using PHPMailer
 *
 * @param string $toEmail
 * @param string $toName
 * @param string $subject
 * @param string $htmlBody
 * @param string $altBody (optional)
 * @return bool
 */
function cms_send_email($toEmail, $toName, $subject, $htmlBody, $altBody = '')
{
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = CMS_SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = CMS_SMTP_USERNAME;
        $mail->Password   = 'zxuq goks hotw gryq';  // App Password here
        $mail->SMTPSecure = CMS_SMTP_SECURE;
        $mail->Port       = CMS_SMTP_PORT;

        // From / To
        $mail->setFrom(CMS_EMAIL_FROM, CMS_EMAIL_FROM_NAME);
        $mail->addAddress($toEmail, $toName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;

        if ($altBody === '') {
            // Simple plain-text version of the HTML
            $altBody = strip_tags(str_replace(
                ['<br>', '<br/>', '<br />'],
                "\n",
                $htmlBody
            ));
        }
        $mail->AltBody = $altBody;

        $mail->send();
        return true;

    } catch (Exception $e) {
        // You could log this to a file if you want:
        // error_log("Email error: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Helper: send email to system admin
 */
function cms_send_admin_email($subject, $htmlBody)
{
    if (!defined('CMS_EMAIL_ADMIN') || !CMS_EMAIL_ADMIN) {
        return false;
    }
    return cms_send_email(CMS_EMAIL_ADMIN, 'System Admin', $subject, $htmlBody);
}
