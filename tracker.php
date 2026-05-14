<?php
date_default_timezone_set('Asia/Kolkata');
// ==========================================
// 🕵️‍♂️ AVANSA SUPER TRACKER (City & Source)
// ==========================================
$log_file = __DIR__ . '/uploads/traffic_log.csv';

if (!file_exists($log_file)) {
    if (!file_exists(__DIR__ . '/uploads')) { mkdir(__DIR__ . '/uploads', 0777, true); }
    // Naye columns add kiye: Source aur Location
    file_put_contents($log_file, "Date,Time,IP_Address,Device_OS,Browser,Page_URL,Source,Location\n");
}

$ip = $_SERVER['REMOTE_ADDR'];
$date = date("Y-m-d");
$time = date("h:i:s A");
$page = $_SERVER['REQUEST_URI'];
$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : "Unknown";

// 🌐 1. SOURCE TRACKING (Kahan se aaya?)
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'Direct/Typed';
if ($referer != 'Direct/Typed') {
    $parsed_url = parse_url($referer);
    $referer = isset($parsed_url['host']) ? $parsed_url['host'] : 'Unknown Site';
    // Agar apni hi site ke page se aaya hai, toh usko clean kar do
    if (strpos($referer, 'avansa-digital') !== false) { $referer = 'Internal Page'; }
}

// 🌍 2. CITY / LOCATION TRACKING (Free API)
$location = "Unknown";
// Localhost IP ko ignore karo
if ($ip != '127.0.0.1' && $ip != '::1') {
    // API se Location nikalne ka jugaad (1 second timeout taaki site slow na ho)
    $api_url = "http://ip-api.com/json/{$ip}?fields=city,country";
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 1); 
    $geo_response = curl_exec($ch);
    curl_close($ch);
    
    if ($geo_response) {
        $geo_data = json_decode($geo_response, true);
        if (isset($geo_data['city'])) {
            $location = $geo_data['city'] . " (" . $geo_data['country'] . ")";
        }
    }
}

// Device & Browser Detection (Shortened for speed)
$os = "Desktop";
if (preg_match('/android/i', $user_agent)) $os = "Android";
elseif (preg_match('/iphone|ipad/i', $user_agent)) $os = "iOS";
elseif (preg_match('/mac/i', $user_agent)) $os = "Mac";
elseif (preg_match('/windows/i', $user_agent)) $os = "Windows";

$browser = "Browser";
if (preg_match('/chrome|crios/i', $user_agent)) $browser = "Chrome";
elseif (preg_match('/safari/i', $user_agent) && !preg_match('/chrome/i', $user_agent)) $browser = "Safari";

// Clean commas to avoid CSV break
$clean_page = str_replace(',', ' ', $page);
$clean_referer = str_replace(',', ' ', $referer);
$clean_location = str_replace(',', ' ', $location);

// Naya Data Save Karo
$log_data = "$date,$time,$ip,$os,$browser,$clean_page,$clean_referer,$clean_location\n";
file_put_contents($log_file, $log_data, FILE_APPEND | LOCK_EX);
?>