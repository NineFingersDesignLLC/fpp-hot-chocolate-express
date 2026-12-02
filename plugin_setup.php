<div id="hcx-setup" style="max-width:750px;padding:16px;line-height:1.5;">
  <h2>☕ Hot Chocolate Express</h2>
  <p>Free hot chocolate ordering for your Christmas light show. Visitors order from their phones; your crew manages orders from a separate delivery dashboard.</p>
  <h3>1. Register your show</h3>
  <p>Create a hosted show with five free orders per day. No personal Cloudflare or Twilio account required. Follow the hosted signup instructions. New shows use email/password with SMS verification of their recovery phone; earlier shows can migrate from their original owner access code.</p>
  <p><a href="https://hot-chocolate-express.jasonrapp7.workers.dev/start" target="_blank" rel="noopener noreferrer">Register / get started free ↗</a></p>
  <h3>2. Link your show</h3>
  <label for="hcx-url">Paste the public show URL shown after registration:</label><br>
  <input id="hcx-url" type="url" style="width:95%;max-width:650px;" placeholder="https://hot-chocolate-express.jasonrapp7.workers.dev/s/your-show-id/" autocomplete="off" />
  <p><button id="hcx-save" type="button">Save show link</button> <button id="hcx-clear" type="button">Clear link</button></p>
  <p id="hcx-message" role="status"></p>
  <div id="hcx-links" hidden>
    <h3>3. Manage your show</h3>
    <ul>
      <li><a id="hcx-admin" target="_blank" rel="noopener noreferrer">Show Administration — sign in with email and password</a></li>
      <li><a id="hcx-delivery" target="_blank" rel="noopener noreferrer">Delivery Dashboard — uses your show owner sign-in</a></li>
      <li><a id="hcx-visitor" target="_blank" rel="noopener noreferrer">Visitor ordering page</a></li>
    </ul>
    <h3>Remote Falcon button</h3><p>Copy this HTML into the custom viewer page when you are ready to accept orders.</p>
    <textarea id="hcx-rf" readonly rows="4" style="width:95%;max-width:650px;"></textarea><br><button id="hcx-copy" type="button">Copy button code</button>
  </div>
  <p><small>This beta plugin only saves the public URL in this browser. It makes no changes to FPP playback or lighting outputs. All administrative authentication happens on the hosted HTTPS service. Repeat the link step from another browser if needed.</small></p>
</div>
<script>
(function(){'use strict';
 const origin='https://hot-chocolate-express.jasonrapp7.workers.dev';
 const storage='hcx-fpp-public-show-url';
 const $=id=>document.getElementById('hcx-'+id);
 function valid(value){try{const u=new URL(value);if(u.origin!==origin||u.username||u.password||u.search||u.hash||!/^\/s\/[a-z0-9-]{3,80}\/?$/.test(u.pathname))return null;return origin+u.pathname.replace(/\/$/,'')+'/';}catch{return null;}}
 function show(url){$('url').value=url;$('admin').href=url+'admin';$('delivery').href=url+'delivery';$('visitor').href=url;$('rf').value='<a href="'+url+'" target="_blank" rel="noopener noreferrer" style="display:block;background:#a51d2d;color:white;padding:16px;text-align:center;border-radius:12px;font-weight:bold;text-decoration:none">☕ Request free hot chocolate</a>';$('links').hidden=false;}
 $('save').onclick=function(){const url=valid($('url').value.trim());if(!url){$('message').textContent='Paste the public show URL from registration.';return;}try{localStorage.setItem(storage,url);show(url);$('message').textContent='Saved on this browser.';}catch{$('message').textContent='Unable to save browser settings.';}};
 $('clear').onclick=function(){if(!confirm('Clear the saved link in this browser? Your hosted show will not be deleted.'))return;try{localStorage.removeItem(storage);}catch{}$('url').value='';$('links').hidden=true;$('message').textContent='Link cleared.';};
 $('copy').onclick=function(){$('rf').focus();$('rf').select();try{if(document.execCommand('copy'))$('message').textContent='RF button copied.';else $('message').textContent='Press Ctrl+C to copy the selected code.';}catch{$('message').textContent='Press Ctrl+C to copy the selected code.';}};
 try{const url=valid(localStorage.getItem(storage)||'');if(url)show(url);}catch{}
})();
</script>
