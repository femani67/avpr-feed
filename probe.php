<?php
// temporary connectivity probe (Claude) — delete after use
header('Content-Type: text/plain; charset=utf-8');
$ok = ['air.tehran.ir','aqms.doe.ir','api.waqi.info','api2.waqi.info','aqicn.org','api.airvisual.com','airnow.tehran.ir'];
$u = $_GET['u'] ?? ''; $h = parse_url($u, PHP_URL_HOST);
if (!in_array($h, $ok, true)) { echo 'host not allowed'; exit; }
$ch = curl_init($u);
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_FOLLOWLOCATION => true, CURLOPT_SSL_VERIFYPEER => false, CURLOPT_USERAGENT => 'Mozilla/5.0 (Linux; Android 13) AppleWebKit/537.36 Chrome/120 Mobile Safari/537.36']);
$b = curl_exec($ch); echo 'code=' . curl_getinfo($ch, CURLINFO_HTTP_CODE) . ' err=' . curl_error($ch) . ' time=' . curl_getinfo($ch, CURLINFO_TOTAL_TIME) . ' len=' . strlen((string)$b) . "\n\n";
echo substr((string)$b, 0, (int)($_GET['n'] ?? 3000));
