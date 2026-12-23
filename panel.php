<?php
require_once __DIR__.'/config.php';
session_start();
if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); header('Location: panel.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if (hash_equals(PANEL_PASSWORD, (string)$_POST['password'])) { session_regenerate_id(true); $_SESSION['redgo_panel'] = true; }
    else $error = 'Password সঠিক নয়।';
}
$loggedIn = !empty($_SESSION['redgo_panel']);
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?><!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>RedGo Panel</title><link rel="stylesheet" href="assets/style.css"><style>.admin{max-width:900px;margin:50px auto;padding:24px}.admin table{width:100%;border-collapse:collapse}.admin th,.admin td{text-align:left;padding:13px;border-bottom:1px solid #ddd}.actions a{display:inline-block;margin:3px;padding:8px 12px;border-radius:8px;background:#e92835;color:white;text-decoration:none}.top{display:flex;justify-content:space-between;align-items:center;gap:12px}.login{max-width:420px;margin:12vh auto;padding:28px;background:white;border-radius:18px}.login input{width:100%;padding:13px;margin:12px 0}.muted{color:#777}</style></head><body><main class="admin">
<?php if (!$loggedIn): ?><form class="login" method="post"><h1>RedGo Panel</h1><p>প্যানেলে প্রবেশের পাসওয়ার্ড দিন।</p><?php if($error): ?><p style="color:#c00"><?=h($error)?></p><?php endif; ?><input type="password" name="password" placeholder="Panel password" required><button class="primary" type="submit">Login</button></form>
<?php else: ?><div class="top"><div><h1>RedGo Panel</h1><p class="muted">এখানে শুধু ফাইল দেখা ও ডাউনলোড করা যাবে।</p></div><a href="?logout=1">Logout</a></div>
<table><thead><tr><th>ফাইল</th><th>সাইজ</th><th>তারিখ</th><th>Action</th></tr></thead><tbody>
<?php $files = glob(OUTPUT_DIR.'*'); $files = $files ?: []; usort($files, fn($a,$b)=>filemtime($b)<=>filemtime($a)); $shown=0; foreach($files as $file): $base=basename($file); if(!preg_match('/^[a-f0-9]{24}\.(mp4|mp3)$/',$base)) continue; $token=pathinfo($base,PATHINFO_FILENAME); $shown++; ?>
<tr><td><?=h($base)?></td><td><?=number_format(filesize($file)/1024/1024,2)?> MB</td><td><?=date('d-m-Y H:i',filemtime($file))?></td><td class="actions"><a href="media.php?token=<?=h($token)?>&mode=view" target="_blank">View</a><a href="media.php?token=<?=h($token)?>&mode=download">Download</a></td></tr>
<?php endforeach; if(!$shown): ?><tr><td colspan="4">এখনো কোনো converted file নেই।</td></tr><?php endif; ?></tbody></table><?php endif; ?></main></body></html>
