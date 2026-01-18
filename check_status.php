<?php
include "config/db.php";

function checkCameraOnline($url, $timeout = 2) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_exec($ch);

    if (curl_errno($ch)) {
        curl_close($ch);
        return false;
    }

    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ($code >= 200 && $code < 400);
}

$cams = $conn->query("SELECT id, stream_url FROM cameras");

while($c = $cams->fetch_assoc()){
    $online = checkCameraOnline($c['stream_url']);
    $status = $online ? 'online' : 'offline';

    $stmt = $conn->prepare("UPDATE cameras SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $c['id']);
    $stmt->execute();
}

echo "OK";
?>
