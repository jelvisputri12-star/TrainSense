
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/database.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$token = trim(
    $_POST["token"] ?? $_GET["token"] ?? ""
);

$tokenHash = "";

$tokenValid = false;
$resetDone = false;

$message = "";
$messageType = "";

function escapeReset($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Token harus berupa 64 karakter hexadecimal
if (preg_match('/\A[a-f0-9]{64}\z/', $token)) {

    $tokenHash = hash("sha256", $token);

    $check = $pdo->prepare(
        "SELECT id
         FROM password_resets
         WHERE token_hash = :token_hash
           AND used_at IS NULL
           AND expires_at > NOW()
         LIMIT 1"
    );

    $check->execute([
        "token_hash" => $tokenHash
    ]);

    $tokenValid = (bool) $check->fetch();

}


// PROSES PASSWORD BARU
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $csrf = $_POST["csrf_token"] ?? "";

    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrf)) {

        $message = "Sesi tidak valid. Silakan muat ulang halaman.";
        $messageType = "error";

    } elseif (!$tokenValid) {

        $message = "Tautan reset password tidak valid, sudah digunakan, atau sudah kedaluwarsa.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password baru minimal 8 karakter.";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {

        $message = "Konfirmasi password tidak cocok.";
        $messageType = "error";

    } else {

        try {

            $pdo->beginTransaction();

            // Periksa token kembali di dalam transaksi
            $stmt = $pdo->prepare(
                "SELECT id, user_id
                 FROM password_resets
                 WHERE token_hash = :token_hash
                   AND used_at IS NULL
                   AND expires_at > NOW()
                 LIMIT 1
                 FOR UPDATE"
            );

            $stmt->execute([
                "token_hash" => $tokenHash
            ]);

            $resetRecord = $stmt->fetch();

            if (!$resetRecord) {

                $pdo->rollBack();

                $tokenValid = false;

                $message = "Tautan reset tidak valid atau sudah kedaluwarsa.";
                $messageType = "error";

            } else {

                // HASH PASSWORD BARU
                $newPasswordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // SIMPAN PASSWORD BARU
                $updateUser = $pdo->prepare(
                    "UPDATE users
                     SET password = :password
                     WHERE id = :user_id"
                );

                $updateUser->execute([
                    "password" => $newPasswordHash,
                    "user_id" => $resetRecord["user_id"]
                ]);

                // TANDAI TOKEN SUDAH DIGUNAKAN
                $markUsed = $pdo->prepare(
                    "UPDATE password_resets
                     SET used_at = NOW()
                     WHERE id = :id"
                );

                $markUsed->execute([
                    "id" => $resetRecord["id"]
                ]);

                // Hapus token reset lain milik akun tersebut
                $deleteOtherTokens = $pdo->prepare(
                    "DELETE FROM password_resets
                     WHERE user_id = :user_id
                       AND id != :id"
                );

                $deleteOtherTokens->execute([
                    "user_id" => $resetRecord["user_id"],
                    "id" => $resetRecord["id"]
                ]);

                $pdo->commit();

                $resetDone = true;
                $tokenValid = false;

            }

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                "TrainSense reset password error: " . $e->getMessage()
            );

            $message = "Terjadi kesalahan. Silakan coba kembali.";
            $messageType = "error";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password | TrainSense</title>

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
                Secure Password Recovery
            </span>

            <h1>
                Your account.<br>
                Your new beginning.
            </h1>

            <p>
                Create a new password and continue
                exploring passenger flow analytics
                with TrainSense.
            </p>


            <div class="panel-visual">

                <div class="visual-heading">

                    <h3>Account Security</h3>

                    <span class="visual-label">
                        SECURE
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
                        <strong>Verify</strong>
                    </div>

                    <div class="station-box">
                        <span>Step 02</span>
                        <strong>Update</strong>
                    </div>

                    <div class="station-box">
                        <span>Step 03</span>
                        <strong>Done</strong>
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


    <!-- RESET FORM -->
    <section class="auth-form-section">

        <div class="auth-card">

            <?php if ($resetDone): ?>

                <div class="form-heading">

                    <div class="form-icon">
                        ✓
                    </div>

                    <div class="form-kicker">
                        PASSWORD UPDATED
                    </div>

                    <h2>All set!</h2>

                    <p>
                        Your password has been changed successfully.
                        You can now log in using your new password.
                    </p>

                </div>

                <a
                    href="login.php"
                    class="form-button"
                    style="display:block;text-align:center;"
                >
                    Back to Login →
                </a>


            <?php elseif ($tokenValid): ?>


                <div class="form-heading">

                    <div class="form-icon">
                        ↻
                    </div>

                    <div class="form-kicker">
                        CREATE NEW PASSWORD
                    </div>

                    <h2>Reset password</h2>

                    <p>
                        Create a strong new password for
                        your TrainSense account.
                    </p>

                </div>


                <?php if ($message !== ""): ?>

                    <div class="form-message <?php echo $messageType; ?>">
                        <?php echo escapeReset($message); ?>
                    </div>

                <?php endif; ?>


                <form action="reset-password.php" method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo escapeReset($_SESSION["csrf_token"]); ?>"
                    >

                    <input
                        type="hidden"
                        name="token"
                        value="<?php echo escapeReset($token); ?>"
                    >


                    <div class="form-group">

                        <label for="password">
                            New Password
                        </label>

                        <div class="input-wrap">

                            <span class="input-icon">◈</span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Create a new password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('password', 'togglePasswordButton')"
                                id="togglePasswordButton"
                            >
                                Show
                            </button>

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="confirm_password">
                            Confirm New Password
                        </label>

                        <div class="input-wrap">

                            <span class="input-icon">◈</span>

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm your new password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword('confirm_password', 'toggleConfirmButton')"
                                id="toggleConfirmButton"
                            >
                                Show
                            </button>

                        </div>

                    </div>


                    <div class="form-note">
                        <span>✦</span>

                        <div>
                            Use at least 8 characters.
                            This reset link can only be used once.
                        </div>
                    </div>


                    <button type="submit" class="form-button">
                        Update Password →
                    </button>

                </form>


            <?php else: ?>


                <div class="form-heading">

                    <div class="form-icon">
                        !
                    </div>

                    <div class="form-kicker">
                        RESET LINK UNAVAILABLE
                    </div>

                    <h2>Link expired</h2>

                    <p>
                        This reset link is invalid, has already
                        been used, or has expired.
                        Please request a new reset link.
                    </p>

                </div>


                <a
                    href="forgot-password.php"
                    class="form-button"
                    style="display:block;text-align:center;"
                >
                    Request New Link →
                </a>


            <?php endif; ?>

        </div>

    </section>

</div>


<script>

function togglePassword(inputId, buttonId) {

    const input = document.getElementById(inputId);
    const button = document.getElementById(buttonId);

    if (input.type === "password") {

        input.type = "text";
        button.textContent = "Hide";

    } else {

        input.type = "password";
        button.textContent = "Show";

    }

}

</script>

</body>
</html>
