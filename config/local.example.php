<?php
// Salin file ini menjadi config/local.php, lalu isi nilai khusus komputer Anda.
// Jangan isi kredensial asli pada file contoh ini.
return [
    "app" => [
        "base_url" => "http://localhost:8080/MRTSense",
    ],
    "database" => [
        "host" => "localhost",
        "name" => "mrtsense_db",
        "username" => "root",
        "password" => "",
    ],
    "mail" => [
        "username" => "your-gmail-address@example.com",
        "app_password" => "YOUR_GMAIL_APP_PASSWORD",
        "from_email" => "your-gmail-address@example.com",
    ],
];
