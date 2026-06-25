<?php
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://fdgroup.co.in/sitemap.xml");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, "Googlebot");

curl_exec($ch);

$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo "HTTP Status Code: " . $httpcode;

curl_close($ch);
?>