<?php
// video.php: Enables HTTP 206 Partial Content so HTML5 <video> seeking works in php -S
$file = __DIR__ . '/assets/videos/noteflow-ai.mp4';

if (!file_exists($file)) {
    http_response_code(404);
    exit('Video not found.');
}

$size = filesize($file);
$start = 0;
$end = $size - 1;

header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');

if (isset($_SERVER['HTTP_RANGE'])) {
    preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches);
    $start = intval($matches[1]);
    if (!empty($matches[2])) {
        $end = intval($matches[2]);
    }
    $length = $end - $start + 1;

    http_response_code(206);
    header("Content-Range: bytes $start-$end/$size");
    header("Content-Length: $length");
} else {
    header("Content-Length: $size");
}

$fp = fopen($file, 'rb');
fseek($fp, $start);
$buffer = 8192;
while (!feof($fp) && ($pos = ftell($fp)) <= $end) {
    if ($pos + $buffer > $end) {
        $buffer = $end - $pos + 1;
    }
    echo fread($fp, $buffer);
    flush();
}
fclose($fp);
exit();