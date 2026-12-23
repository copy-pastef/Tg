<?php
require_once __DIR__.'/config.php'; require_once __DIR__.'/includes/functions.php';
$pageTitle='RedGo — Video & Audio Tools'; require __DIR__.'/includes/header.php';
?>
<main class="wrap">
<section class="hero">
 <div class="pill"><i></i> YOUR SIMPLE MEDIA TOOLKIT</div>
 <h1>Save your media.<br><em>Keep it simple.</em></h1>
 <p class="hero-copy">Preview public video details, or convert media files you own into the format you need.</p>
 <div class="tabs"><button class="tab active" data-tab="preview">Video preview</button><button class="tab" data-tab="convert">File converter</button></div>
 <section class="panel" id="previewPanel">
  <form id="previewForm" class="urlbox"><span class="link-symbol">↗</span><input id="videoUrl" type="url" placeholder="Paste a YouTube link here..." required><button class="primary" type="submit">Preview <b>→</b></button></form>
  <p class="hint">Preview only. This does not download or extract YouTube streams.</p><div id="previewMessage" class="message" aria-live="polite"></div>
  <article id="previewCard" class="preview hidden"><img id="thumb" alt="Video thumbnail"><div><span class="label">VIDEO PREVIEW</span><h3 id="videoTitle">Video title</h3><p id="videoAuthor"></p><a id="watchLink" target="_blank" rel="noopener">Watch on YouTube ↗</a></div></article>
 </section>
 <section class="panel hidden" id="convertPanel">
  <form action="convert.php" method="post" enctype="multipart/form-data" id="convertForm">
   <label class="dropzone" for="mediaFile"><span class="upload">↑</span><strong>Choose a media file</strong><small id="fileName">MP4 · MOV · WEBM · MP3 · WAV — up to 100 MB</small><input id="mediaFile" name="media" type="file" accept="video/mp4,video/quicktime,video/webm,audio/mpeg,audio/wav,audio/x-wav" required></label>
   <div class="fields"><label>Output format<select name="format"><option value="mp4">MP4 Video</option><option value="mp3">MP3 Audio</option></select></label><label>Video quality<select name="quality"><option value="original">Original / best available</option><option value="1080">1080p</option><option value="720">720p</option><option value="480">480p</option></select></label></div>
   <label class="agree"><input type="checkbox" name="rights" value="1" required> I own this file or have permission to convert it.</label>
   <button class="primary wide" type="submit">Convert my file <b>→</b></button>
  </form><p class="hint">Server requires FFmpeg. Uploaded files are temporary and deleted after conversion.</p>
 </section>
</section>
<section class="features" id="how"><div><span>01</span><h3>Preview first</h3><p>Check a public video's thumbnail and title before opening it.</p></div><div><span>02</span><h3>Convert your files</h3><p>Turn your own media into MP4 or MP3 with available quality options.</p></div><div><span>03</span><h3>Works on mobile</h3><p>Responsive interface designed for phones, tablets and desktops.</p></div></section>
<section class="notice"><b>Responsible use</b><p>This starter does not bypass platform restrictions or download YouTube streams. Use the converter only for files you own or are licensed to process.</p></section>
</main>
<?php require __DIR__.'/includes/footer.php'; ?>