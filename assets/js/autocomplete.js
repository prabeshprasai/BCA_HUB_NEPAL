(() => {
 const input=document.querySelector('[data-resource-search]'); if(!input)return;
 const box=document.createElement('div'); box.className='autocomplete-box'; input.parentNode.style.position='relative'; input.parentNode.appendChild(box);
 let timer;
 input.addEventListener('input',()=>{clearTimeout(timer);const q=input.value.trim();if(q.length<2){box.innerHTML='';return;}timer=setTimeout(async()=>{const r=await fetch((window.BCA_BASE||'')+'api/search-suggestions.php?q='+encodeURIComponent(q));const items=await r.json();box.innerHTML=items.map(x=>`<button type="button" data-title="${escapeAttr(x.title)}"><strong>${escapeHtml(x.title)}</strong><small>${escapeHtml(x.subject_code||'')} ${escapeHtml(x.subject_name||'')}</small></button>`).join('');box.querySelectorAll('button').forEach(b=>b.onclick=()=>{input.value=b.dataset.title;box.innerHTML='';input.form.submit();});},250);});
 function escapeHtml(v){const d=document.createElement('div');d.textContent=v||'';return d.innerHTML;} function escapeAttr(v){return escapeHtml(v).replace(/"/g,'&quot;');}
})();
