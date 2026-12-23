<?php
require_once dirname(__DIR__).'/config.php'; require_once dirname(__DIR__).'/includes/functions.php';
$id = youtube_id((string)($_GET['url'] ?? ''));
if (!$id) json_response(['error'=>'Enter a valid YouTube video URL.'],400);

// YouTube oEmbed returns public metadata only; it does not provide media stream URLs.
$endpoint='https://www.youtube.com/oembed?format=json&url='.rawurlencode('https://www.youtube.com/watch?v='.$id);
$context=stream_context_create(['http'=>['timeout'=>5,'user_agent'=>'RedGoPreview/1.0','ignore_errors'=>true]]);
$raw=@file_get_contents($endpoint,false,$context);
$data=$raw ? json_decode($raw,true) : null;
json_response([
 'id'=>$id,
 'title'=>is_array($data)?(string)($data['title'] ?? 'YouTube video preview'):'YouTube video preview',
 'author'=>is_array($data)?(string)($data['author_name'] ?? 'YouTube'):'Open on YouTube for details',
 'thumbnail'=>'https://img.youtube.com/vi/'.$id.'/hqdefault.jpg',
 'watch_url'=>'https://www.youtube.com/watch?v='.$id
]);
