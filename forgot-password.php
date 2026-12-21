
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/database.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $csrf = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrf)) {

        $message = "Sesi tidak valid. Silakan muat ulang halaman.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Masukkan alamat email yang valid.";
        $messageType = "error";

    } else {

        /*
         * Pesan dibuat sama untuk email terdaftar
         * maupun tidak terdaftar agar keberadaan akun
         * tidak mudah diketahui orang lain.
         */

        $message = "Jika email tersebut terdaftar, tautan reset password akan dikirim. Periksa inbox atau folder spam.";
        $messageType = "success";

        try {

            $stmt = $pdo->prepare(
                "SELECT id, name, email
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );

            $stmt->execute([
                "email" => $email
            ]);

            $user = $stmt->fetch();

            if ($user) {

                $token = bin2hex(random_bytes(32));
                $tokenHash = hash("sha256", $token);

                // Hapus token lama milik pengguna
                $deleteOld = $pdo->prepare(
                    "DELETE FROM password_resets
                     WHERE user_id = :user_id"
                );

                $deleteOld->execute([
                    "user_id" => $user["id"]
                ]);

                // Buat token baru dengan masa berlaku 1 jam
                $insert = $pdo->prepare(
                    "INSERT INTO password_resets
                     (user_id, token_hash, expires_at)
                     VALUES (
                        :user_id,
                        :token_hash,
                        DATE_ADD(NOW(), INTERVAL 1 HOUR)
                     )"
                );

                $insert->execute([
                    "user_id" => $user["id"],
                    "token_hash" => $tokenHash
                ]);

                $appConfig = require __DIR__ . "/config/app.php";

                $resetUrl = rtrim(
                    $appConfig["base_url"],
                    "/"
                ) . "/reset-password.php?token=" . urlencode($token);

                try {

                    require_once __DIR__ . "/includes/send-reset-email.php";

                    sendPasswordResetEmail(
                        $user["email"],
                        $user["name"],
                        $resetUrl
                    );

                } catch (Throwable $e) {

                    // Hapus token apabila email gagal dikirim
                    $deleteToken = $pdo->prepare(
                        "DELETE FROM password_resets
                         WHERE token_hash = :token_hash"
                    );

                    $deleteToken->execute([
                        "token_hash" => $tokenHash
                    ]);

                    error_log(
                        "TrainSense reset email error: " . $e->getMessage()
                    );

                }

            }

        } catch (Throwable $e) {

            error_log(
                "TrainSense forgot password error: " . $e->getMessage()
            );

        }

    }

}

function escapeForgot($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | TrainSense</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-page">

    <!-- LEFT PANEL -->
    <section class="auth-panel">

        <div class="brand">
            <div class="brand-icon">T</div>

            <div>
                <div class="brand-name">TrainSense</div>
                <div class="brand-subtitle">
                    Passenger Flow Analytics
                </div>
            </div>
        </div>


        <div class="panel-content">

            <span class="panel-tag">
                <span>●</span>
                Account Recovery
            </span>

            <h1>
                A fresh start<br>
                is just one step away.
            </h1>

            <p>
                Don't worry. We'll help you get back
                to your TrainSense account securely.
            </p>


            <div class="panel-visual">

                <div class="visual-heading">
                    <h3>Secure Account Access</h3>

                    <span class="visual-label">
                        TrainSense
                    </span>
                </div>

                <div class="station-line">
                    <div class="station-node"></div>
                    <div class="station-track"></div>
                    <div class="station-node"></div>
                    <div class="station-track"></div>
                    <div class="station-node"></div>
                </div>

                <div class="station-info">

                    <div class="station-box">
                        <span>Step 01</span>
                        <strong>Email</strong>
                    </div>

                    <div class="station-box">
                        <span>Step 02</span>
                        <strong>Verify</strong>
                    </div>

                    <div class="station-box">
                        <span>Step 03</span>
                        <strong>Reset</strong>
                    </div>

                </div>

            </div>

        </div>


        <div class="panel-footer">
            TrainSense &copy; 2026
            <br>
            Independent portfolio prototype
        </div>

    </section>


    <!-- FORM -->
    <section class="auth-form-section">

        <div class="auth-card">

            <div class="form-heading">

                <div class="form-icon">
                    ↺
                </div>

                <div class="form-kicker">
                    ACCOUNT RECOVERY
                </div>

                <h2>Forgot password?</h2>

                <p>
                    Enter the email address associated
                    with your account. We'll send you
                    a password reset link.
                </p>

            </div>


            <?php if ($message !== ""): ?>

                <div class="form-message <?php echo $messageType; ?>">
                    <?php echo escapeForgot($message); ?>
                </div>

            <?php endif; ?>


            <form action="forgot-password.php" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo escapeForgot($_SESSION["csrf_token"]); ?>"
                >

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="name@example.com"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>


                <button type="submit" class="form-button">
                    Send Reset Link →
                </button>

            </form>


            <div class="form-bottom">

                Remember your password?

                <a href="login.php">
                    Back to Login
                </a>

            </div>


            <div class="form-note">

                <span>✦</span>

                <div>
                    Your reset link will expire after
                    one hour and can only be used once.
                </div>

            </div>

        </div>

    </section>

</div>

</body>
</html>
