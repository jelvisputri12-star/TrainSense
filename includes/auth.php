
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {

    if (!isset($_SESSION["user_id"])) {
        header("Location: ../login.php");
        exit;
    }

}

function currentUser() {

    return [
        "id" => $_SESSION["user_id"] ?? null,
        "name" => $_SESSION["user_name"] ?? null,
        "email" => $_SESSION["user_email"] ?? null,
        "role" => $_SESSION["user_role"] ?? null
    ];

}
