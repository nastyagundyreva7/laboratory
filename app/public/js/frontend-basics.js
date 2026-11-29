'use strict';
const list=document.querySelector('#event-list');
if(list){fetch('/api/events',{headers:{Accept:'application/json'},credentials:'same-origin'}).then(async response=>{if(!response.ok)throw new Error(`HTTP ${response.status}`);return response.json();}).then(payload=>{list.replaceChildren();for(const event of payload.data){const li=document.createElement('li');li.textContent=`${event.title} — ${event.reward} RDC`;list.append(li);}}).catch(error=>{list.textContent=error.message;});}
