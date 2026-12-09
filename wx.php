<?php
// Faakhte weather / METAR relay with a short cache (used when the app cannot reach the sources directly).
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=300');
$t = isset($_GET['t']) ? $_GET['t'] : 'wx';
if ($t === 'metar') {
  $ids = strtoupper(preg_replace('/[^A-Za-z0-9,]/', '', isset($_GET['ids']) ? $_GET['ids'] : ''));
  if ($ids === '' || strlen($ids) > 60) { http_response_code(400); echo '[]'; exit; }
  $url = 'https://aviationweather.gov/api/data/metar?format=json&ids=' . $ids; $ttl = 600; $key = 'm_' . $ids;
} elseif ($t === 'aq') {
  $lat = round(floatval(isset($_GET['lat']) ? $_GET['lat'] : 0), 2); $lon = round(floatval(isset($_GET['lon']) ? $_GET['lon'] : 0), 2);
  if (abs($lat) > 90 || abs($lon) > 180) { http_response_code(400); echo '{}'; exit; }
  $url = 'https://air-quality-api.open-meteo.com/v1/air-quality?latitude=' . $lat . '&longitude=' . $lon . '&current=us_aqi,pm2_5,pm10,nitrogen_dioxide,ozone,sulphur_dioxide,carbon_monoxide,dust&hourly=us_aqi&timezone=auto&forecast_days=3';
  $ttl = 1800; $key = 'aq_' . $lat . '_' . $lon;
} elseif ($t === 'aqs') {
  // station-based AQI from IQAir (key kept outside public_html by the Faakhte plugin)
  $lat = round(floatval(isset($_GET['lat']) ? $_GET['lat'] : 0), 1); $lon = round(floatval(isset($_GET['lon']) ? $_GET['lon'] : 0), 1);
  if (abs($lat) > 90 || abs($lon) > 180) { http_response_code(400); echo '{}'; exit; }
  $kf = dirname(rtrim($_SERVER['DOCUMENT_ROOT'], '/')) . '/faakhte-iqair.key';
  $k = is_readable($kf) ? trim((string)file_get_contents($kf)) : '';
  if ($k === '') { http_response_code(404); echo '{}'; exit; }
  $cn = preg_replace('/[^A-Za-z \-]/', '', isset($_GET['c']) ? $_GET['c'] : ''); $st = preg_replace('/[^A-Za-z \-]/', '', isset($_GET['s']) ? $_GET['s'] : '');
  if (isset($_GET['list'])) { $url = 'https://api.airvisual.com/v2/' . ($st !== '' ? 'cities?state=' . rawurlencode($st) . '&' : 'states?') . 'country=Iran&key=' . rawurlencode($k); $ttl = 7 * 86400; $key = 'aqsl_' . $st; }
  elseif ($cn !== '' && $st !== '') { $url = 'https://api.airvisual.com/v2/city?city=' . rawurlencode($cn) . '&state=' . rawurlencode($st) . '&country=Iran&key=' . rawurlencode($k); $ttl = 3600; $key = 'aqsc_' . $cn . '_' . $st; }
  else { $url = 'https://api.airvisual.com/v2/nearest_city?lat=' . $lat . '&lon=' . $lon . '&key=' . rawurlencode($k); $ttl = 3600; $key = 'aqs_' . $lat . '_' . $lon; }
} elseif ($t === 'aqw') {
  // nearest official station (Tehran AQCC / DoE) as republished by the World Air Quality Index project
  $lat = round(floatval(isset($_GET['lat']) ? $_GET['lat'] : 0), 2); $lon = round(floatval(isset($_GET['lon']) ? $_GET['lon'] : 0), 2);
  if (abs($lat) > 90 || abs($lon) > 180) { http_response_code(400); echo '{}'; exit; }
  $kf = dirname(rtrim($_SERVER['DOCUMENT_ROOT'], '/')) . '/faakhte-waqi.key';
  $k = is_readable($kf) ? trim((string)file_get_contents($kf)) : '';
  if ($k === '') { http_response_code(404); echo '{}'; exit; }
  $url = 'https://api.waqi.info/feed/geo:' . $lat . ';' . $lon . '/?token=' . rawurlencode($k);
  $ttl = 1800; $key = 'aqw_' . $lat . '_' . $lon;
} elseif ($t === 'aqt') {
  // Tehran Air Quality Control Co. (municipality): city-wide AQI now and over the past 24 hours
  $now = 'https://air.tehran.ir/DesktopModules/TehranWeather/Api/Weather/AQINow'; $past = 'https://air.tehran.ir/DesktopModules/TehranWeather/Api/Weather/AQIPast';
  $dir = sys_get_temp_dir() . '/faakhte_wx'; if (!is_dir($dir)) @mkdir($dir, 0700, true); $f = $dir . '/aqt.json';
  if (is_file($f) && time() - filemtime($f) < 900) { readfile($f); exit; }
  $get = function ($u) { $ch = curl_init($u); curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_USERAGENT => 'FaakhteCalendar/2 (avpr.ir)']); $b = curl_exec($ch); $c = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch); return ($b !== false && $c == 200) ? json_decode($b, true) : null; };
  $n = $get($now); $p = $get($past);
  if (is_numeric($n)) { $body = json_encode(['status' => 'ok', 'now' => (int)$n, 'past24' => is_numeric($p) ? (int)$p : null, 'ts' => gmdate('c')]); @file_put_contents($f, $body); echo $body; exit; }
  if (is_file($f) && time() - filemtime($f) < 3 * 3600) { readfile($f); exit; }
  http_response_code(502); echo '{}'; exit;
} elseif ($t === 'wx2') {
  $lat = round(floatval(isset($_GET['lat']) ? $_GET['lat'] : 0), 2); $lon = round(floatval(isset($_GET['lon']) ? $_GET['lon'] : 0), 2);
  if (abs($lat) > 90 || abs($lon) > 180) { http_response_code(400); echo '{}'; exit; }
  $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . $lat . '&longitude=' . $lon . '&models=ecmwf_ifs025&current=temperature_2m,apparent_temperature,relative_humidity_2m,wind_speed_10m,weather_code,is_day&hourly=temperature_2m,weather_code,is_day,precipitation_probability&daily=weather_code,temperature_2m_max,temperature_2m_min,sunrise,sunset,precipitation_probability_max&timezone=auto&forecast_days=7';
  $ttl = 1800; $key = 'w2_' . $lat . '_' . $lon;
} else {
  $lat = round(floatval(isset($_GET['lat']) ? $_GET['lat'] : 0), 2); $lon = round(floatval(isset($_GET['lon']) ? $_GET['lon'] : 0), 2);
  if (abs($lat) > 90 || abs($lon) > 180) { http_response_code(400); echo '{}'; exit; }
  $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . $lat . '&longitude=' . $lon . '&models=ecmwf_ifs025&current=temperature_2m,relative_humidity_2m,wind_speed_10m,wind_direction_10m,weather_code&daily=weather_code,temperature_2m_max,temperature_2m_min&timezone=auto&forecast_days=4';
  $ttl = 1800; $key = 'w_' . $lat . '_' . $lon;
}
$dir = sys_get_temp_dir() . '/faakhte_wx'; if (!is_dir($dir)) @mkdir($dir, 0700, true);
$f = $dir . '/' . md5($key) . '.json';
if (is_file($f) && time() - filemtime($f) < $ttl) { readfile($f); exit; }
if ($t === 'aqs' && is_file($f . '.fail') && time() - filemtime($f . '.fail') < 120) { http_response_code(502); echo '{}'; exit; }   // IQAir allows a few calls a minute
$ch = curl_init($url);
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 12, CURLOPT_CONNECTTIMEOUT => 6, CURLOPT_FOLLOWLOCATION => true, CURLOPT_USERAGENT => 'FaakhteCalendar/1.8 (avpr.ir)']);
$body = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
if ($body !== false && $code == 200) { if ($t === 'aqs') { $j = json_decode($body, true); if (($j['status'] ?? '') !== 'success') { http_response_code(502); echo '{}'; exit; } if (!isset($_GET['list'])) { $c = $j['data']['current'] ?? []; $body = json_encode(['status' => 'success', 'data' => ['city' => $j['data']['city'] ?? '', 'location' => $j['data']['location'] ?? null, 'current' => ['pollution' => $c['pollution'] ?? null]]]); } } if ($t === 'aqw') { $j = json_decode($body, true); if (($j['status'] ?? '') !== 'ok') { http_response_code(502); echo '{}'; exit; } $d = $j['data']; $body = json_encode(['status' => 'ok', 'data' => ['aqi' => $d['aqi'] ?? null, 'dominentpol' => $d['dominentpol'] ?? '', 'time' => ['iso' => $d['time']['iso'] ?? ''], 'city' => ['name' => $d['city']['name'] ?? ''], 'attributions' => $d['attributions'] ?? [], 'iaqi' => $d['iaqi'] ?? new stdClass()]], JSON_UNESCAPED_UNICODE); } @file_put_contents($f, $body); echo $body; exit; }
// a stale copy is only better than nothing for a short while
if (is_file($f) && time() - filemtime($f) < ($t === 'aq' || $t === 'aqs' || $t === 'aqw' ? 3 * 3600 : 6 * 3600)) { header('X-Faakhte-Stale: ' . (time() - filemtime($f))); readfile($f); exit; }
if ($t === 'aqs') @touch($f . '.fail');
http_response_code(502); echo $t === 'metar' ? '[]' : '{}';
