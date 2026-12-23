<?php
declare(strict_types=1);
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function ensure_storage(): void {
    foreach ([UPLOAD_DIR, OUTPUT_DIR] as $d) if (!is_dir($d)) mkdir($d, 0750, true);
}
function youtube_id(string $url): ?string {
    $p = parse_url(trim($url));
    if (!$p || empty($p['host'])) return null;
    $host = strtolower($p['host']); $id = null;
    if (in_array($host, ['youtu.be','www.youtu.be'], true)) $id = trim($p['path'] ?? '', '/');
    elseif (in_array($host, ['youtube.com','www.youtube.com','m.youtube.com','music.youtube.com'], true)) {
        parse_str($p['query'] ?? '', $q);
        if (($p['path'] ?? '') === '/watch') $id = $q['v'] ?? null;
        elseif (preg_match('~^/(embed|shorts)/([A-Za-z0-9_-]{11})~', $p['path'] ?? '', $m)) $id = $m[2];
    }
    return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id) ? $id : null;
}
function json_response(array $data, int $status=200): never {
    http_response_code($status); header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); exit;
}
