<?php
require_once('config.php');

$db = new PDO("mysql:host=$hostname;dbname=$dbname", $username, $password);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$state = isset($_POST['state']) ? trim($_POST['state']) : '';
$time = isset($_POST['time']) ? trim($_POST['time']) : '';
$ip = $_SERVER['REMOTE_ADDR'];
$longtitude = isset($_POST['longtitude']) ? filter_var($_POST['longtitude'], FILTER_VALIDATE_FLOAT) : false;
$latitude = isset($_POST['latitude']) ? filter_var($_POST['latitude'], FILTER_VALIDATE_FLOAT) : false;
$countryCode = isset($_POST['countryCode']) ? trim($_POST['countryCode']) : '';

if ($state === '' || $time === '' || $longtitude === false || $latitude === false || $countryCode === '') {
    http_response_code(400);
    echo "Invalid input";
    exit;
}

$sql = "INSERT INTO users (state, time, ip, longtitude, latitude, countryCode) VALUES (:state, :time, :ip, :longtitude, :latitude, :countryCode)";
$stmt = $db->prepare($sql);

$stmt->bindParam(":state", $state, PDO::PARAM_STR);
$stmt->bindParam(":time", $time, PDO::PARAM_STR);
$stmt->bindParam(":ip", $ip, PDO::PARAM_STR);
$stmt->bindParam(":longtitude", $longtitude);
$stmt->bindParam(":latitude", $latitude);
$stmt->bindParam(":countryCode", $countryCode, PDO::PARAM_STR);

if (!$stmt->execute()) {
    http_response_code(500);
    echo "Ups. Nieco sa pokazilo";
}
unset($stmt);



/*
document.cookie="state=" + state;
document.cookie="time=" + new Date();  ;
document.cookie="longtitude=" + place.geometry.location.lng();
document.cookie="latitude=" + place.geometry.location.lat();
document.cookie="countryCode=sk";


$state = $_COOKIE['state'];

$time = $_COOKIE['time'];
$longtitude = $_COOKIE['longtitude'];
$latitude = $_COOKIE['latitude'];
$countryCode = $_COOKIE['countryCode'];



echo $state;

echo $time;
echo $longtitude;
echo $latitude;
echo $countryCode;
*/
?>