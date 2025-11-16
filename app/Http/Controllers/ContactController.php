<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MailService;
use App\Helpers\TwigHelper;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function showContactPage()
    {
        $data = [];
        
        if (session('success')) {
            $data['success'] = session('success');
        }
        
        if (session('error')) {
            $data['error'] = session('error');
        }
        
        return response(TwigHelper::render('contact/index', $data));
    }

    public function handleForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000'
        ]);

        $name = $request->input('name');
        $email = $request->input('email');
        $message = $request->input('message');

        $name = htmlspecialchars(strip_tags(trim($name)));
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $message = htmlspecialchars(strip_tags(trim($message)));

        $mailHost = env('MAIL_HOST');
        $mailUsername = env('MAIL_USERNAME');
        $mailPassword = env('MAIL_PASSWORD');
        
        if (empty($mailHost) || empty($mailUsername) || empty($mailPassword)) {
            Log::info('Contact form submission (SMTP not configured)', [
                'name' => $name,
                'email' => $email,
                'message' => $message
            ]);
            
            return redirect()->route('contact.twig')->with('error', 
                'SMTP nie jest skonfigurowany. Skonfiguruj ustawienia poczty w pliku .env. Wiadomość została zapisana w logach.'
            );
        }

        $mail = new PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $mailHost;
            $mail->SMTPAuth = true;
            $mail->Username = $mailUsername;
            $mail->Password = $mailPassword;
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');
            $mail->Port = env('MAIL_PORT', 587);
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            $mail->Timeout = 10;

            $mail->setFrom($email, $name);
            $mail->addAddress(env('MAIL_TO_ADDRESS', 'kontakt@example.com'));
            $mail->addReplyTo($email, $name);

            $mail->Subject = 'Kontakt ze strony - ' . $name;
            $mail->Body = "Wiadomość od: {$name} ({$email})\n\n{$message}";
            $mail->isHTML(false);

            $mail->send();
            
            return redirect()->route('contact.twig')->with('success', 'Wiadomość została wysłana pomyślnie!');
            
        } catch (Exception $e) {
            Log::error('PHPMailer error', [
                'error' => $mail->ErrorInfo,
                'exception' => $e->getMessage(),
                'name' => $name,
                'email' => $email
            ]);
            
            $errorMessage = 'Wystąpił błąd podczas wysyłania wiadomości. ';
            
            if (strpos($mail->ErrorInfo, 'Could not connect') !== false || 
                strpos($mail->ErrorInfo, 'Failed to connect') !== false) {
                $errorMessage .= 'Nie można połączyć się z serwerem SMTP. Sprawdź ustawienia MAIL_HOST, MAIL_PORT w pliku .env.';
            } elseif (strpos($mail->ErrorInfo, 'Authentication failed') !== false) {
                $errorMessage .= 'Błąd uwierzytelniania. Sprawdź MAIL_USERNAME i MAIL_PASSWORD w pliku .env.';
            } else {
                $errorMessage .= 'Szczegóły: ' . substr($mail->ErrorInfo, 0, 200);
            }
            
            return redirect()->route('contact.twig')->with('error', $errorMessage);
        }
    }

    public function index()
    {
        return view('contact');
    }

    public function send(Request $request, MailService $mailService)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000'
        ]);

        $name = $request->input('name');
        $email = $request->input('email');
        $message = $request->input('message');

        $name = htmlspecialchars(strip_tags(trim($name)));
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $message = htmlspecialchars(strip_tags(trim($message)));

        $mailHost = env('MAIL_HOST');
        $mailUsername = env('MAIL_USERNAME');
        $mailPassword = env('MAIL_PASSWORD');
        
        if (empty($mailHost) || empty($mailUsername) || empty($mailPassword)) {
            Log::info('Contact form submission (SMTP not configured)', [
                'name' => $name,
                'email' => $email,
                'message' => $message
            ]);
            
            return redirect()->route('contact')->with('error', 
                'SMTP nie jest skonfigurowany. Skonfiguruj ustawienia poczty w pliku .env. Wiadomość została zapisana w logach.'
            );
        }

        $mail = new PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $mailHost;
            $mail->SMTPAuth = true;
            $mail->Username = $mailUsername;
            $mail->Password = $mailPassword;
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');
            $mail->Port = env('MAIL_PORT', 587);
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ];
            $mail->Timeout = 10;

            $mail->setFrom($email, $name);
            $mail->addAddress(env('MAIL_TO_ADDRESS', 'kontakt@example.com'));
            $mail->addReplyTo($email, $name);

            $mail->Subject = 'Kontakt ze strony - ' . $name;
            $mail->Body = "Wiadomość od: {$name} ({$email})\n\n{$message}";
            $mail->isHTML(false);

            $mail->send();
            
            return redirect()->route('contact')->with('success', 'Wiadomość została wysłana pomyślnie!');
            
        } catch (Exception $e) {
            Log::error('PHPMailer error', [
                'error' => $mail->ErrorInfo,
                'exception' => $e->getMessage(),
                'name' => $name,
                'email' => $email
            ]);
            
            $errorMessage = 'Wystąpił błąd podczas wysyłania wiadomości. ';
            
            if (strpos($mail->ErrorInfo, 'Could not connect') !== false || 
                strpos($mail->ErrorInfo, 'Failed to connect') !== false) {
                $errorMessage .= 'Nie można połączyć się z serwerem SMTP. Sprawdź ustawienia MAIL_HOST, MAIL_PORT w pliku .env.';
            } elseif (strpos($mail->ErrorInfo, 'Authentication failed') !== false) {
                $errorMessage .= 'Błąd uwierzytelniania. Sprawdź MAIL_USERNAME i MAIL_PASSWORD w pliku .env.';
            } else {
                $errorMessage .= 'Szczegóły: ' . substr($mail->ErrorInfo, 0, 200);
            }
            
            return redirect()->route('contact')->with('error', $errorMessage);
        }
    }
}