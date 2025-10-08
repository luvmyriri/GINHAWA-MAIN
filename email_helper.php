<?php
<<<<<<< HEAD
=======
// Include PHPMailer classes manually
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendEmail($recipient, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
<<<<<<< HEAD
        // Enable debugging
        $mail->SMTPDebug = 2; // Set to 0 in production
        $mail->Debugoutput = function($str, $level) { error_log("PHPMailer: $str"); };

=======
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
<<<<<<< HEAD
        $mail->Username   = 'ginhawamentalhealth@gmail.com'; // Your Gmail address
        $mail->Password   = 'oetk pjfs bcvi uswm'; // Your Gmail App Password
=======
        $mail->Username   = 'ginhawamentalhealth@gmail.com'; // Replace with your Gmail address
        $mail->Password   = 'oetk pjfs bcvi uswm'; // Replace with your Gmail app password
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
<<<<<<< HEAD
        $mail->setFrom('ginhawamentalhealth@gmail.com', 'Ginhawa Notification');
=======
        $mail->setFrom('ginhawamentalhealth@gmail.com', 'Ginhawa. Notification');
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
        $mail->addAddress($recipient);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
<<<<<<< HEAD
        error_log("Email sent successfully to $recipient");
        return true;
    } catch (Exception $e) {
        error_log("Email failed to send to $recipient: " . $e->getMessage());
        return false;
    }
}
?>
=======
        return true;
    } catch (Exception $e) {
        // Optionally log errors for debugging
        error_log("Email failed: " . $e->getMessage());
        return false;
    }
}

?>
>>>>>>> 72b1f7d1 (Updated commit of Ginhawa project)
