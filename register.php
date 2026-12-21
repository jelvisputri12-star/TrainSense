
<?php

require_once __DIR__ . "/includes/database.php";

$message = "";
$messageType = "";

$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // VALIDASI NAMA
    if ($name === "") {

        $message = "Nama lengkap wajib diisi.";
        $messageType = "error";

    // VALIDASI EMAIL
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Format email tidak valid.";
        $messageType = "error";

    // VALIDASI PASSWORD
    } elseif (strlen($password) < 8) {

        $message = "Password minimal 8 karakter.";
        $messageType = "error";

    // VALIDASI KONFIRMASI
    } elseif ($password !== $confirmPassword) {

        $message = "Konfirmasi password tidak cocok.";
        $messageType = "error";

    } else {

        try {

            // CEK EMAIL DUPLIKAT
            $checkEmail = $pdo->prepare(
                "SELECT id FROM users WHERE email = :email LIMIT 1"
            );

            $checkEmail->execute([
                "email" => $email
            ]);

            if ($checkEmail->fetch()) {

                $message = "Email sudah terdaftar. Gunakan email lain.";
                $messageType = "error";

            } else {

                // HASH PASSWORD
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // SIMPAN USER
                $insertUser = $pdo->prepare(
                    "INSERT INTO users (name, email, password)
                     VALUES (:name, :email, :password)"
                );

                $insertUser->execute([
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ]);

                $message = "Registrasi berhasil! Silakan login.";
                $messageType = "success";

                // KOSONGKAN FORM
                $name = "";
                $email = "";

            }

        } catch (PDOException $e) {

            $message = "Terjadi kesalahan saat menyimpan akun.";
            $messageType = "error";

        }

    }

}

function escape($value) {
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

    <title>Create Account | TrainSense</title>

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
                Analytics & Monitoring
            </span>

            <h1>
                Your journey<br>
                starts here.
            </h1>

            <p>
                Create your account and start exploring
                station activity, passenger flow patterns,
                and transit analytics through TrainSense.
            </p>


            <!-- STATION VISUAL -->
            <div class="panel-visual">

                <div class="visual-heading">

                    <h3>Station Network</h3>

                    <span class="visual-label">
                        DEMO DATA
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
                        <span>Station A</span>
                        <strong>Normal</strong>
                    </div>

                    <div class="station-box">
                        <span>Station B</span>
                        <strong>Moderate</strong>
                    </div>

                    <div class="station-box">
                        <span>Station C</span>
                        <strong>Normal</strong>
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


    <!-- REGISTER FORM -->
    <section class="auth-form-section">

        <div class="auth-card register-card">

            <div class="form-heading">

                <div class="form-icon">
                    +
                </div>

                <div class="form-kicker">
                    JOIN TrainSense
                </div>

                <h2>Create account</h2>

                <p>
                    Set up your account to get started
                    with passenger flow analytics.
                </p>

            </div>


            <!-- MESSAGE -->
            <?php if ($message !== ""): ?>

                <div class="form-message <?php echo $messageType; ?>">

                    <?php echo escape($message); ?>

                    <?php if ($messageType === "success"): ?>

                        <br>

                        <a href="login.php">
                            Login sekarang →
                        </a>

                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <!-- FORM -->
            <form action="register.php" method="POST">


                <!-- NAME -->
                <div class="form-group">

                    <label for="name">
                        Full Name
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">
                            ♙
                        </span>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            value="<?php echo escape($name); ?>"
                            required
                        >

                    </div>

                </div>


                <!-- EMAIL -->
                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">
                            ✉
                        </span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="name@example.com"
                            autocomplete="email"
                            value="<?php echo escape($email); ?>"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">
                            ◈
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password"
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


                <!-- CONFIRM PASSWORD -->
                <div class="form-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>

                    <div class="input-wrap">

                        <span class="input-icon">
                            ◈
                        </span>

                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Confirm your password"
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


                <!-- SUBMIT -->
                <button type="submit" class="form-button">
                    Create Account →
                </button>

            </form>


            <!-- FOOTER -->
            <div class="form-bottom">

                Already have an account?

                <a href="login.php">
                    Login
                </a>

            </div>


            <!-- NOTE -->
            <div class="form-note">

                <span>✦</span>

                <div>
                    <strong>Start exploring.</strong>
                    <br>
                    Discover passenger flow and station
                    analytics through a demo platform.
                </div>

            </div>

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
