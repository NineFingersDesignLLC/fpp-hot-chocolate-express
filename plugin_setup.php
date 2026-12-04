<style>
#hcx-personal{--pine:#123e33;--night:#092e27;--cream:#fffaf0;--ink:#18382e;--red:#b92237;--gold:#f5ce79;--line:#e7dfce;max-width:820px;margin:24px auto;padding:0;color:var(--ink);font:15px/1.5 system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif}
#hcx-personal *{box-sizing:border-box}
#hcx-personal .hcx-shell{border:1px solid #d7dfd0;border-radius:18px;overflow:hidden;background:var(--cream);box-shadow:0 10px 26px #092e2720}
#hcx-personal .hcx-hero{position:relative;background:radial-gradient(circle at 16% 15%,#fff5 0 2px,transparent 3px) 0 0/65px 65px,radial-gradient(circle at 82% 70%,#f5ce7966 0 2px,transparent 3px) 0 0/97px 97px,linear-gradient(140deg,#092e27,#16513e);color:white;padding:32px 28px;text-align:center}
#hcx-personal .hcx-hero:before{content:"";position:absolute;top:0;left:0;right:0;height:8px;background:repeating-linear-gradient(135deg,#b92237 0 12px,#fffaf0 12px 24px,#226852 24px 36px,#fffaf0 36px 48px)}
#hcx-personal .hcx-eyebrow{font-size:11px;letter-spacing:.18em;text-transform:uppercase;font-weight:800;color:var(--gold)}
#hcx-personal .hcx-hero h2{font-size:clamp(25px,5vw,36px);line-height:1.15;margin:10px 0 6px;color:#fff}
#hcx-personal .hcx-hero p{margin:8px 0;color:#e7f4eb}
#hcx-personal .hcx-env{display:inline-block;border:1px solid #f5ce7977;background:#f5ce7926;color:#fff5d8;padding:4px 9px;border-radius:99px;font-size:11px;font-weight:800;letter-spacing:.04em}
#hcx-personal .hcx-cta{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:50px;margin:16px 0 4px;padding:12px 24px;border:1px solid #ffffff33;border-radius:12px;background:var(--red);color:white!important;font-weight:800;font-size:17px;text-decoration:none;box-shadow:0 5px 14px #0003}
#hcx-personal .hcx-cta:hover{background:#982034}
#hcx-personal .hcx-content{padding:22px 26px}
#hcx-personal .hcx-panel{border:1px solid var(--line);background:#fffefa;border-radius:14px;padding:18px}
#hcx-personal .hcx-panel h3{color:var(--pine);font-size:19px;margin:0 0 6px}
#hcx-personal .hcx-panel p{margin:0 0 12px;color:#536962}
#hcx-personal .hcx-warning{background:#f9ebc2;border-radius:8px;padding:9px 11px;color:#593e16!important;font-size:13px}
#hcx-personal label{display:block;font-size:13px;font-weight:750;margin:14px 0 5px;color:var(--ink)}
#hcx-personal input,#hcx-personal textarea{display:block;width:100%;border:1px solid #b7c6b9;border-radius:8px;background:#fff;color:var(--ink);font:13px/1.4 ui-monospace,SFMono-Regular,Consolas,monospace;padding:10px}
#hcx-personal textarea{min-height:100px;resize:vertical;white-space:pre-wrap}
#hcx-personal .hcx-copy-row{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:8px 0 0}
#hcx-personal .hcx-copy{background:#266852;color:white;border:0;border-radius:8px;padding:9px 13px;font:700 13px system-ui;cursor:pointer}
#hcx-personal .hcx-copy:hover{background:#164b37}
#hcx-personal .hcx-link{color:#26704c;font-size:13px;font-weight:750;text-decoration:underline}
#hcx-personal #hcx-message{min-height:20px;color:#167853;font-weight:700;margin:10px 0 0}
#hcx-personal .hcx-footer{font-size:12px;color:#536962;text-align:center;margin:16px 0 0}
#hcx-personal :focus-visible{outline:3px solid #d99d22;outline-offset:3px}
@media(max-width:520px){#hcx-personal{margin:10px auto}#hcx-personal .hcx-hero{padding:24px 14px}#hcx-personal .hcx-content{padding:14px}#hcx-personal .hcx-panel{padding:13px}#hcx-personal .hcx-cta{width:100%}}
</style>
<div id="hcx-personal">
  <div class="hcx-shell">
    <header class="hcx-hero">
      <div class="hcx-eyebrow">Rapp Family Christmas</div>
      <h2>☕ Hot Chocolate Express</h2>
      <span class="hcx-env">DEVELOPMENT SANDBOX</span>
      <p>Warm cups. Christmas cheer.</p>
      <a class="hcx-cta" href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/admin" target="_blank" rel="noopener noreferrer">Open Show Setup <span aria-hidden="true">↗</span></a>
      <p style="font-size:12px">Manage serving, inventory, deliveries and notifications from one place.</p>
    </header>
    <div class="hcx-content">
      <section class="hcx-panel" aria-labelledby="hcx-rf-heading">
        <h3 id="hcx-rf-heading">Remote Falcon integration</h3>
        <p>Copy the visitor URL or the two widgets for your viewer page.</p>
        <p class="hcx-warning"><strong>Sandbox only:</strong> Never paste these test links into your live Remote Falcon page.</p>
        <a class="hcx-link" href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/rf-preview" target="_blank" rel="noopener noreferrer">Open sandbox viewer preview ↗</a>
        <label for="hcx-url">Visitor URL</label>
        <input id="hcx-url" readonly value="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/">
        <div class="hcx-copy-row"><button id="hcx-copy-url" class="hcx-copy" type="button">Copy visitor URL</button></div>
        <label for="hcx-rf">Hot chocolate &amp; statistics widget HTML</label>
        <textarea id="hcx-rf" readonly rows="6">&lt;iframe src="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/rf-widget" title="Hot Chocolate Express availability" width="320" height="155" style="display:block;width:100%;max-width:320px;height:155px;margin:10px auto;border:0;background:transparent"&gt;&lt;/iframe&gt;
&lt;iframe src="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/rf-stats-widget" title="Cups delivered: this year and all time" width="240" height="78" style="display:block;width:100%;max-width:240px;height:78px;margin:0 auto;border:0;background:transparent"&gt;&lt;/iframe&gt;</textarea>
        <div class="hcx-copy-row"><button id="hcx-copy-rf" class="hcx-copy" type="button">Copy widget HTML</button></div>
        <p id="hcx-message" role="status" aria-live="polite"></p>
      </section>
      <p class="hcx-footer">FPP is a local launcher. No passwords, SMS credentials, images or remote stylesheets are loaded by this page. Show data stays in the hosted sandbox.</p>
    </div>
  </div>
</div>
<script>
(function(){
  'use strict';
  function copy(id,label){
    const field=document.getElementById(id),message=document.getElementById('hcx-message');
    field.focus();field.select();
    try{message.textContent=document.execCommand('copy')?label+' copied.':'Press Ctrl+C to copy the selected text.'}
    catch(e){message.textContent='Press Ctrl+C to copy the selected text.'}
  }
  document.getElementById('hcx-copy-url').onclick=()=>copy('hcx-url','Visitor URL');
  document.getElementById('hcx-copy-rf').onclick=()=>copy('hcx-rf','Remote Falcon widget HTML');
})();
</script>
