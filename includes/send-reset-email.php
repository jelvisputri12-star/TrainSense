
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendPasswordResetEmail(
    string $recipientEmail,
    string $recipientName,
    string $resetUrl
): void {

    $autoload = __DIR__ . "/../vendor/autoload.php";
    $configPath = __DIR__ . "/../config/local.php";

    if (!file_exists($autoload)) {
        throw new RuntimeException("PHPMailer belum terpasang.");
    }

    if (!file_exists($configPath)) {
        throw new RuntimeException("Konfigurasi email belum tersedia.");
    }

    require_once $autoload;

    $localConfig = require $configPath;
    $mailConfig = $localConfig["mail"] ?? [];

    $mail = new PHPMailer(true);

    $safeName = htmlspecialchars(
        $recipientName,
        ENT_QUOTES,
        "UTF-8"
    );

    $safeUrl = htmlspecialchars(
        $resetUrl,
        ENT_QUOTES,
        "UTF-8"
    );

    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = $mailConfig["username"];
    $mail->Password = $mailConfig["app_password"];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = "UTF-8";

    $mail->setFrom(
        $mailConfig["from_email"],
        "TrainSense"
    );

    $mail->addAddress($recipientEmail, $recipientName);

    $mail->isHTML(true);
    $mail->Subject = "Reset Password - TrainSense";

    $mail->Body = "
        <div style='
            font-family: Arial, sans-serif;
            background: #F1F5F9;
            padding: 30px;
        '>
            <div style='
                max-width: 520px;
                margin: auto;
                background: #FFFFFF;
                padding: 35px;
                border-radius: 16px;
            '>

                <h2 style='color:#008C65;'>
                    TrainSense
                </h2>

                <h2 style='color:#0B2545;'>
                    Reset Your Password
                </h2>

                <p style='color:#64748B;line-height:1.7;'>
                    Halo {$safeName}, kami menerima permintaan
                    untuk mengatur ulang password akun TrainSense kamu.
                </p>

                <p style='color:#64748B;line-height:1.7;'>
                    Klik tombol di bawah ini untuk membuat
                    password baru.
                </p>

                <a href='{$safeUrl}' style='
                    display:inline-block;
                    background:#008C65;
                    color:#FFFFFF;
                    text-decoration:none;
                    padding:14px 24px;
                    border-radius:10px;
                    font-weight:bold;
                    margin:15px 0;
                '>
                    Reset My Password
                </a>

                <p style='color:#64748B;font-size:13px;line-height:1.7;'>
                    Tautan ini hanya berlaku selama 1 jam
                    dan hanya dapat digunakan sekali.
                </p>

                <p style='color:#64748B;font-size:13px;'>
                    Jika kamu tidak meminta reset password,
                    abaikan email ini.
                </p>

                <hr style='border:0;border-top:1px solid #E2E8F0;'>

                <p style='color:#94A3B8;font-size:11px;'>
                    TrainSense - Independent Portfolio Prototype
                </p>

            </div>
        </div>
    ";

    $mail->AltBody =
        "Halo {$recipientName}. Gunakan tautan berikut untuk reset password: "
        . $resetUrl
        . ". Tautan berlaku selama 1 jam.";

    $mail->send();
}
