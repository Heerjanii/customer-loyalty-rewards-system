function copyCodes(){const el=document.getElementById('codes-copy');if(el){navigator.clipboard.writeText(el.value).then(()=>alert('Codes copied. Store them securely.'));}}
document.addEventListener('click',e=>{const b=e.target.closest('[data-confirm]');if(b&&!confirm(b.dataset.confirm))e.preventDefault();});
