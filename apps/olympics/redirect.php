<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/config.php';
use Google\Client;
use Google\Service\Oauth2;

$client = new Client();

$client->setAuthConfig('client_secret.json');

$redirect_uri = appEnv('GOOGLE_REDIRECT_URI_ALT', (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/apps/olympics/redirect.php');
$client->setRedirectUri($redirect_uri);

$client->addScope("email");
$client->addScope("profile");

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    $oauth = new Oauth2($client);
    $account_info = $oauth->userinfo->get();

    $g_fullname = $account_info->name;
    $g_id = $account_info->id;
    $g_email = $account_info->email;
    $g_name = $account_info->givenName;
    $g_surname = $account_info->familyName;


    $_SESSION['access_token'] = $token['access_token'];
    $_SESSION['email'] = $g_email;
    $_SESSION['id'] = $g_id;
    $_SESSION['fullname'] = $g_fullname;
    $_SESSION['name'] = $g_name;
    $_SESSION['surname'] = $g_surname;

}
header('Location: index.php');
?>