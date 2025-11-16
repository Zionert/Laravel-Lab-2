<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;


class MailService
{
    public function sendMail(array $data)
    {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = env('MAIL_HOST', 'smtp.gmail.com');
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME'); 
            $mail->Password = env('MAIL_PASSWORD');
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');
            $mail->Port = env('MAIL_PORT', 587);

            $mail->setFrom($data['email'], $data['name']);
            $mail->addAddress(env('MAIL_TO_ADDRESS', 'kontakt@twojadomena.pl'));

            $mail->Subject = $data['subject'] ?? 'Kontakt - formularz';
            $mail->Body = $data['message'];
            $mail->isHTML(false);
            $mail->send();
        } catch (Exception $e) {
            Log::error('Mail error: ' . $mail->ErrorInfo);
            throw $e;
        }
    }
}
