<?php
require_once __DIR__.'/config.php';
session_start();
if (empty($_SESSION['redgo_panel'])) { http_response_code(403); exit('Panel login required.'); }
$token = $_GET['token'] ?? ''; $mode = $_GET['mode'] ?? 'view';
if (!preg_match('/^[a-f0-9]{24}$/', $token) || !in_array($mode, ['view','download'], true)) { http_response_code(400); exit('Invalid request.'); }
$file = null; foreach (['mp4','mp3'] as $ext) { $candidate = OUTPUT_DIR.$token.'.'.$ext; if (is_file($candidate)) { $file=$candidate; break; } }
if (!$file) { http_response_code(404); exit('File not found.'); }
$ext = pathinfo($file, PATHINFO_EXTENSION); $mime = $ext === 'mp4' ? 'video/mp4' : 'audio/mpeg';
header('Content-Type: '.$mime); header('Content-Length: '.filesize($file));
header('Content-Disposition: '.($mode==='download'?'attachment':'inline').'; filename="redgo-'.$token.'.'.$ext.'"');
readfile($file); exit;
