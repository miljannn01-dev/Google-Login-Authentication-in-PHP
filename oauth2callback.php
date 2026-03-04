<?php
session_start();
require 'vendor/autoload.php';

$client = new Google_Client();
$client->setClientId('411283276454-o0giqocvupa046mt48k3eq6u7g2763jm.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri('http://localhost/login_auth/oauth2callback.php');
$client->addScope("email");
$client->addScope("profile");

if (!isset($_GET['code'])) {
    header("Location: index.php");
    exit();
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    echo "Google authentication failed.";
    exit();
}

$client->setAccessToken($token['access_token']);

$google_oauth = new Google_Service_Oauth2($client);
$user_info = $google_oauth->userinfo->get();

$_SESSION['email'] = $user_info->email;
$_SESSION['name']  = $user_info->name;

header("Location: welcome.php");
exit();