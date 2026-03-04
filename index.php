<?php
session_start();
require 'vendor/autoload.php';

if (isset($_SESSION['email'])) {
    header("Location: welcome.php");
    exit();
}

$client = new Google_Client();
$client->setClientId('411283276454-o0giqocvupa046mt48k3eq6u7g2763jm.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/login_auth/oauth2callback.php');
$client->addScope("email");
$client->addScope("profile");

$login_url = $client->createAuthUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login with Google</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <a class="google-btn" href="<?php echo $login_url; ?>">
        <img
            src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png"
            alt="Sign in with Google">
    </a>
</div>

</body>
</html>