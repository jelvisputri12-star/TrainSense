
<?php

require_once __DIR__ . "/includes/database.php";
require_once __DIR__ . "/includes/auth.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard/index.php");
    exit;
}

$message = "";
$messageType = "";

$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Masukkan alamat email yang valid.";
        $messageType = "error";

    } elseif ($password === "") {

        $message = "Password wajib diisi.";
        $messageType = "error";

    } else {

        try {

            $stmt = $pdo->prepare(
                "SELECT id, name, email, password, role
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );

            $stmt->execute([
                "email" => $email
            ]);

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user["password"])) {

                // MENCEGAH SESSION FIXATION
                session_regenerate_id(true);

                // SIMPAN DATA SESSION
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_role"] = $user["role"];

                // REDIRECT
                header("Location: dashboard/index.php");
                exit;

            } else {

                $message = "Email atau password salah.";
                $messageType = "error";

            }

        } catch (PDOException $e) {

            $message = "Terjadi kesalahan saat login.";
            $messageType = "error";

        }

    }

}

function escapeLogin($value) {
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

    <title>Login | TrainSense</title>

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
                Passenger Monitoring System
            </span>

            <h1>
                Understand the flow.<br>
                Improve the journey.
            </h1>

            <p>
                Explore passenger patterns, monitor station activity,
                and discover insights through a visual analytics
                platform designed for urban rail transit.
            </p>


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


    <!-- LOGIN FORM -->
    <section class="auth-form-section">

        <div class="auth-card">

            <div class="form-heading">

                <div class="form-icon">
                    ↗
                </div>

                <div class="form-kicker">
                    YOUR TRANSIT ANALYTICS SPACE
                </div>

                <h2>Let's explore!</h2>

                <p>
                    Welcome back. Sign in to continue
                    exploring passenger analytics.
                </p>

            </div>


            <!-- ERROR MESSAGE -->
            <?php if ($message !== ""): ?>

                <div class="form-message <?php echo $messageType; ?>">
                    <?php echo escapeLogin($message); ?>
                </div>

            <?php endif; ?>


            <!-- FORM -->

            <form action="login.php" method="POST">

                <!-- EMAIL -->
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
                            value="<?php echo escapeLogin($email); ?>"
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

                        <span class="input-icon">◈</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
                            id="toggleButton"
                        >
                            Show
                        </button>

                    </div>

                </div>


                <!-- FORGOT PASSWORD -->
                <div class="forgot-link-row">
                    <a href="forgot-password.php">
                        Forgot Password?
                    </a>
                </div>


                <!-- LOGIN BUTTON -->
                <button type="submit" class="form-button">
                    Login to TrainSense →
                </button>

            </form>

            <div class="form-bottom">

                Don't have an account?

                <a href="register.php">
                    Create account
                </a>

            </div>


            <div class="form-note">

                <span>✦</span>

                <div>
                    <strong>Explore transit patterns.</strong>
                    <br>
                    A prototype for passenger flow analytics
                    and station monitoring.
                </div>

            </div>

        </div>

    </section>

</div>

<div class="forgot-link-row">
    <a href="forgot-password.php">
        Forgot Password?
    </a>
</div>

<script>

function togglePassword() {

    const password = document.getElementById("password");
    const button = document.getElementById("toggleButton");

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "Hide";

    } else {

        password.type = "password";
        button.textContent = "Show";

    }

}

</script>

</body>
</html>
