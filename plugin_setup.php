<div id="hcx-personal" style="max-width:850px;margin:18px auto;padding:18px;line-height:1.5;">
  <div style="background:#143b30;color:#fff;border-radius:14px;padding:22px;">
    <h2 style="margin:0 0 8px;">☕ Hot Chocolate Express</h2>
    <strong>Rapp Family Christmas — DEVELOPMENT SANDBOX</strong>
    <p style="margin-bottom:0;">Your show control panel. Sandbox data and simulated SMS only. No production changes.</p>
  </div>
  <nav aria-label="Hot Chocolate Express menu" style="display:flex;flex-wrap:wrap;gap:8px;margin:14px 0;">
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/admin" target="_blank" rel="noopener noreferrer" style="background:#266852;color:white;border-radius:8px;padding:10px 13px;text-decoration:none;font-weight:bold;">Show Administration</a>
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/delivery" target="_blank" rel="noopener noreferrer" style="background:#266852;color:white;border-radius:8px;padding:10px 13px;text-decoration:none;font-weight:bold;">Delivery Dashboard</a>
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/" target="_blank" rel="noopener noreferrer" style="background:#266852;color:white;border-radius:8px;padding:10px 13px;text-decoration:none;font-weight:bold;">Visitor Ordering</a>
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/sms-consent" target="_blank" rel="noopener noreferrer" style="background:#266852;color:white;border-radius:8px;padding:10px 13px;text-decoration:none;font-weight:bold;">SMS Preferences</a>
    <a href="#hcx-rf-heading" style="background:#266852;color:white;border-radius:8px;padding:10px 13px;text-decoration:none;font-weight:bold;">Remote Falcon</a>
  </nav>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;margin:18px 0;">
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/admin" target="_blank" rel="noopener noreferrer" style="display:block;background:#a51d2d;color:#fff;padding:20px;border-radius:12px;text-decoration:none;"><strong>⚙ Show Administration</strong><br><small>Show settings, open/close orders, hours and SMS.</small><br><small>Administrator password required.</small></a>
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/delivery" target="_blank" rel="noopener noreferrer" style="display:block;background:#236650;color:#fff;padding:20px;border-radius:12px;text-decoration:none;"><strong>☕ Delivery Dashboard</strong><br><small>Incoming drinks, preparation and delivery.</small><br><small>Uses your existing admin sign-in.</small></a>
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/" target="_blank" rel="noopener noreferrer" style="display:block;background:#725126;color:#fff;padding:20px;border-radius:12px;text-decoration:none;"><strong>🎄 Visitor Ordering</strong><br><small>Preview the mobile hot chocolate request page.</small></a>
    <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/sms-consent" target="_blank" rel="noopener noreferrer" style="display:block;background:#345a80;color:#fff;padding:20px;border-radius:12px;text-decoration:none;"><strong>📱 SMS Preferences</strong><br><small>Manage test consent and simulated SMS.</small></a>
  </div>
  <h3 id="hcx-rf-heading">Remote Falcon button</h3>
  <p><a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/rf-preview" target="_blank" rel="noopener noreferrer">Open Sandbox Remote Falcon Preview ↗</a></p>
  <p>Preview the sandbox viewer page first. This code is for sandbox testing only — do not paste it into the live Remote Falcon viewer. The animated button, serving status and countdown match the live layout.</p>
  <label for="hcx-url">Visitor URL</label><br>
  <input id="hcx-url" readonly value="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/" style="width:95%;max-width:720px;"><br>
  <button id="hcx-copy-url" type="button" style="margin:8px 0;">Copy visitor URL</button>
  <label for="hcx-rf">Sandbox Remote Falcon widget HTML</label><br>
  <textarea id="hcx-rf" readonly rows="6" style="width:95%;max-width:720px;">&lt;iframe src="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/rf-widget"
      title="Hot Chocolate Express availability" width="320" height="155"
      style="display:block;width:100%;max-width:320px;height:155px;margin:10px auto;border:0;background:transparent"&gt;&lt;/iframe&gt;
&lt;iframe src="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/rf-stats-widget" title="Cups delivered: this year and all time" width="240" height="78" style="display:block;width:100%;max-width:240px;height:78px;margin:0 auto;border:0;background:transparent"&gt;&lt;/iframe&gt;</textarea><br>
  <button id="hcx-copy-rf" type="button" style="margin:8px 0;">Copy button HTML</button>
  <p id="hcx-message" role="status" style="font-weight:bold;"></p>
  <p><a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/privacy-policy" target="_blank" rel="noopener noreferrer">Privacy Policy</a> · <a href="https://hot-chocolate-express-dev.jasonrapp7.workers.dev/sms-terms" target="_blank" rel="noopener noreferrer">SMS Terms</a></p>
  <p><small>FPP only provides these shortcuts. Cloudflare handles orders and authentication, and Twilio handles optional SMS. No passwords or Twilio credentials are stored here. This plugin does not alter playback, lighting outputs, or network settings.</small></p>
</div>
<script>
(function() {
  'use strict';
  function copy(id, label) {
    const field = document.getElementById(id);
    const message = document.getElementById('hcx-message');
    field.focus(); field.select();
    try {
      message.textContent = document.execCommand('copy') ? label + ' copied.' : 'Press Ctrl+C to copy the selected text.';
    } catch (e) {
      message.textContent = 'Press Ctrl+C to copy the selected text.';
    }
  }
  document.getElementById('hcx-copy-url').onclick = function() { copy('hcx-url', 'Visitor URL'); };
  document.getElementById('hcx-copy-rf').onclick = function() { copy('hcx-rf', 'Remote Falcon button'); };
})();
</script>
