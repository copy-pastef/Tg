const $=id=>document.getElementById(id);
document.querySelectorAll('.tab').forEach(btn=>btn.addEventListener('click',()=>{
 document.querySelectorAll('.tab').forEach(x=>x.classList.toggle('active',x===btn));
 $('previewPanel').classList.toggle('hidden',btn.dataset.tab!=='preview');
 $('convertPanel').classList.toggle('hidden',btn.dataset.tab!=='convert');
}));
$('themeToggle')?.addEventListener('click',()=>document.body.classList.toggle('dark'));
$('previewForm')?.addEventListener('submit',async e=>{
 e.preventDefault(); const msg=$('previewMessage'), card=$('previewCard'), button=e.currentTarget.querySelector('button');
 msg.textContent='Loading preview…'; card.classList.add('hidden'); button.disabled=true;
 try{
  const r=await fetch('api/preview.php?url='+encodeURIComponent($('videoUrl').value)); const d=await r.json();
  if(!r.ok) throw new Error(d.error||'Could not preview this link.');
  $('thumb').src=d.thumbnail; $('videoTitle').textContent=d.title; $('videoAuthor').textContent=d.author;
  $('watchLink').href=d.watch_url; card.classList.remove('hidden'); msg.textContent='Preview ready.';
 }catch(err){msg.textContent=err.message;}finally{button.disabled=false;}
});
$('mediaFile')?.addEventListener('change',e=>{$('fileName').textContent=e.target.files[0]?.name||'MP4 · MOV · WEBM · MP3 · WAV — up to 100 MB';});
$('convertForm')?.addEventListener('submit',e=>{if($('mediaFile').files[0]?.size>100*1024*1024){e.preventDefault();alert('Maximum file size is 100 MB.');}});
