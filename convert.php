<?php
require_once __DIR__.'/config.php'; require_once __DIR__.'/includes/functions.php'; ensure_storage();
function fail_page(string $message,int $status=400): never {
 http_response_code($status); $m=e($message);
 echo "<!doctype html><meta charset='utf-8'><link rel='stylesheet' href='assets/style.css'><main class='wrap result'><h1>Could not convert</h1><p>{$m}</p><a class='primary' href='index.php'>Back to RedGo</a></main>"; exit;
}
if ($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['rights'])) fail_page('Confirm that you own this file or have permission to convert it.');
if (!isset($_FILES['media']) || $_FILES['media']['error']!==UPLOAD_ERR_OK) fail_page('Upload failed. Please choose a valid file.');
$f=$_FILES['media']; if ($f['size']>MAX_UPLOAD_BYTES) fail_page('Maximum upload size is 100 MB.');
$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION)); $allowed=['mp4','mov','webm','mp3','wav'];
if (!in_array($ext,$allowed,true)) fail_page('Unsupported file type.');
$format=$_POST['format']??''; if (!in_array($format,['mp4','mp3'],true)) fail_page('Invalid output format.');
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
$valid=['video/mp4','video/quicktime','video/webm','audio/mpeg','audio/wav','audio/x-wav','audio/vnd.wave'];
if (!in_array($mime,$valid,true)) fail_page('The uploaded file is not a supported media type.');
$token=bin2hex(random_bytes(12)); $input=UPLOAD_DIR.$token.'.'.$ext; $output=OUTPUT_DIR.$token.'.'.$format;
if (!move_uploaded_file($f['tmp_name'],$input)) fail_page('Could not store upload.',500);
$ffmpeg='ffmpeg'; $q=$_POST['quality']??'original'; $height=['1080'=>1080,'720'=>720,'480'=>480][$q]??null;
if ($format==='mp3') $cmd=escapeshellcmd($ffmpeg).' -y -i '.escapeshellarg($input).' -vn -codec:a libmp3lame -q:a 2 '.escapeshellarg($output).' 2>&1';
else {
 $scale=$height?' -vf '.escapeshellarg('scale=-2:min('.$height.',ih)'):'';
 $cmd=escapeshellcmd($ffmpeg).' -y -i '.escapeshellarg($input).$scale.' -c:v libx264 -c:a aac -movflags +faststart '.escapeshellarg($output).' 2>&1';
}
exec($cmd,$log,$code); @unlink($input);
if ($code!==0 || !is_file($output)) { @unlink($output); fail_page('FFmpeg conversion failed. Check server FFmpeg installation and supported codecs.',500); }
header('Location: panel.php?converted=1'); exit;
