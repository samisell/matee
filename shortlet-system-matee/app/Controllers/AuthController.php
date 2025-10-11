<?php

namespace App\Controllers;

use Illuminate\Database\Capsule\Manager as DB;

class AuthController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showLoginForm()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /dashboard');
            exit();
        }
        // Pass $error variable to the view
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);

        require __DIR__ . '/../../public/pages/auth/login.php';
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = DB::table('users')->where('email', $email)->first();

        if ($user && password_verify($password, $user->password)) {
            if (!$user->is_active) {
                $_SESSION['flash_error'] = 'Your account is not activated. Please verify your OTP.';
                $_SESSION['user_id_for_otp_verification'] = $user->id;
                header('Location: /verify-otp');
                exit();
            }
            $_SESSION['user'] = (array) $user;

            if ($user->role === 'admin') {
                header('Location: /admin');
            } else {
                header('Location: /dashboard');
            }
            exit();
        }

        $_SESSION['flash_error'] = 'Invalid email or password.';
        header('Location: /login');
        exit();
    }

    public function showRegistrationForm()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /dashboard');
            exit();
        }
        // Pass $errors variable to the view
        $errors = $_SESSION['flash_errors'] ?? [];
        unset($_SESSION['flash_errors']);

        require __DIR__ . '/../../public/pages/auth/register.php';exit();
    }

    public function showOtpForm()
    {
        require __DIR__ . '/../../views/auth/verify-otp.view.php';
    }

    public function verifyOtp()
    {
        $otp = $_POST['otp'] ?? '';
        $user_id = $_SESSION['user_id_for_otp_verification'] ?? null;

        if (!$user_id) {
            $_SESSION['flash_error'] = 'Something went wrong. Please try registering again.';
            header('Location: /register');
            exit();
        }

        $user = DB::table('users')->where('id', $user_id)->first();

        if ($user && $user->otp_code === $otp) {
            // Check if OTP has expired
            if (new \DateTime() > new \DateTime($user->otp_expires_at)) {
                $_SESSION['flash_error'] = 'OTP has expired. Please request a new one.';
                header('Location: /verify-otp');
                exit();
            }

            // OTP is correct, activate the user account
            DB::table('users')->where('id', $user_id)->update([
                'is_active' => 1, 
                'otp_code' => null,
                'otp_expires_at' => null
            ]);

            unset($_SESSION['user_id_for_otp_verification']);
            $_SESSION['flash_success'] = 'Your account has been activated. Please login.';
            header('Location: /login');
            exit();
        } else {
            $_SESSION['flash_error'] = 'Invalid OTP.';
            header('Location: /verify-otp');
            exit();
        }
    }

    public function resendOtp()
    {
        $user_id = $_SESSION['user_id_for_otp_verification'] ?? null;

        if (!$user_id) {
            $_SESSION['flash_error'] = 'Something went wrong. Please try registering again.';
            header('Location: /register');
            exit();
        }

        $user = DB::table('users')->where('id', $user_id)->first();

        if ($user) {
            $otp = random_int(100000, 999999);
            $otp_expires_at = (new \DateTime('+10 minutes'))->format('Y-m-d H:i:s');

            DB::table('users')->where('id', $user_id)->update([
                'otp_code' => $otp,
                'otp_expires_at' => $otp_expires_at,
            ]);

            // Resend OTP email
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = $_ENV['MAIL_HOST'];
                $mail->SMTPAuth = true;
                $mail->Username = $_ENV['MAIL_USERNAME'];
                $mail->Password = $_ENV['MAIL_PASSWORD'];
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = $_ENV['MAIL_PORT'];

                $mail->setFrom($_ENV['MAIL_FROM_ADDRESS'], $_ENV['MAIL_FROM_NAME']);
                $mail->addAddress($user->email, $user->name);

                $mail->isHTML(true);
                $mail->Subject = 'Your New OTP Code';
                $mail->Body    = "Your new OTP code is: <b>{$otp}</b>";

                $mail->send();
                $_SESSION['flash_success'] = 'A new OTP has been sent to your email.';
            } catch (\Exception $e) {
                error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
                $_SESSION['flash_error'] = 'Could not send OTP. Please try again later.';
            }
        }

        header('Location: /verify-otp');
        exit();
    }

    public function register()
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];
        // Validation logic from old action file...
        if (empty($name) || empty($email) || empty($password)) $errors[] = 'All fields are required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters long.';
        if ($password !== $password_confirmation) $errors[] = 'Passwords do not match.';
        if (DB::table('users')->where('email', $email)->exists()) $errors[] = 'An account with this email already exists.';

        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            header('Location: /register');
            exit();
        }

        $otp = random_int(100000, 999999);
        $otp_expires_at = (new \DateTime('+10 minutes'))->format('Y-m-d H:i:s');

        $userId = DB::table('users')->insertGetId([
            'name' => $name, 
            'email' => $email, 
            'password' => password_hash($password, PASSWORD_DEFAULT), 
            'otp_code' => $otp,
            'otp_expires_at' => $otp_expires_at,
            'created_at' => new \DateTime(), 
            'updated_at' => new \DateTime()
        ]);

        // Send OTP email
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $_ENV['MAIL_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $_ENV['MAIL_USERNAME'];
            $mail->Password = $_ENV['MAIL_PASSWORD'];
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $_ENV['MAIL_PORT'];

            $mail->setFrom($_ENV['MAIL_FROM_ADDRESS'], $_ENV['MAIL_FROM_NAME']);
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code';
            $mail->Body    = "Your OTP code is: <b>{$otp}</b>";

            $mail->send();
        } catch (\Exception $e) {
            // Handle mail sending failure
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

        // Store user ID in session for OTP verification
        $_SESSION['user_id_for_otp_verification'] = $userId;

        // Redirect to OTP verification page
        header('Location: /verify-otp');
        exit();
    }

    public function logout()
    {
        session_destroy();
        header('Location: /');
        exit();
    }
}