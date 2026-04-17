/**
 * Cookie Consent Banner – die ki/berater
 * DSGVO/TDDDG-konform, kein Dark Pattern
 * Kategorien: notwendig, statistik, marketing, externe
 */
(function() {
  var STORAGE_KEY = 'dkb_consent';
  var consent = loadConsent();

  // If consent already given, apply it and don't show banner
  if (consent) {
    applyConsent(consent);
    return;
  }

  // Build and show banner
  injectStyles();
  showBanner();

  function loadConsent() {
    try {
      var raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return null;
      return JSON.parse(raw);
    } catch(e) { return null; }
  }

  function saveConsent(c) {
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(c)); } catch(e) {}
  }

  function applyConsent(c) {
    document.documentElement.setAttribute('data-consent', JSON.stringify(c));
    // Fire custom event so other scripts can listen
    window.dispatchEvent(new CustomEvent('consentChanged', { detail: c }));
  }

  function acceptAll() {
    var c = { notwendig: true, statistik: true, marketing: true, externe: true, ts: Date.now() };
    saveConsent(c);
    applyConsent(c);
    closeBanner();
  }

  function rejectAll() {
    var c = { notwendig: true, statistik: false, marketing: false, externe: false, ts: Date.now() };
    saveConsent(c);
    applyConsent(c);
    closeBanner();
  }

  function saveSelection() {
    var c = {
      notwendig: true,
      statistik: !!document.getElementById('dkb-toggle-statistik').checked,
      marketing: !!document.getElementById('dkb-toggle-marketing').checked,
      externe: !!document.getElementById('dkb-toggle-externe').checked,
      ts: Date.now()
    };
    saveConsent(c);
    applyConsent(c);
    closeModal();
    closeBanner();
  }

  function closeBanner() {
    var el = document.getElementById('dkb-consent-banner');
    if (el) el.style.display = 'none';
  }

  function closeModal() {
    var el = document.getElementById('dkb-consent-modal');
    if (el) el.style.display = 'none';
    var ov = document.getElementById('dkb-consent-overlay');
    if (ov) ov.style.display = 'none';
  }

  function openModal() {
    var el = document.getElementById('dkb-consent-modal');
    var ov = document.getElementById('dkb-consent-overlay');
    if (el) el.style.display = 'block';
    if (ov) ov.style.display = 'block';
  }

  // Public: reopen settings (called from footer link)
  window.dkbOpenCookieSettings = function() {
    var existing = loadConsent();
    if (existing) {
      var s = document.getElementById('dkb-toggle-statistik');
      var m = document.getElementById('dkb-toggle-marketing');
      var e = document.getElementById('dkb-toggle-externe');
      if (s) s.checked = existing.statistik;
      if (m) m.checked = existing.marketing;
      if (e) e.checked = existing.externe;
    }
    // Ensure elements exist
    if (!document.getElementById('dkb-consent-modal')) {
      injectStyles();
      showBanner();
    }
    openModal();
  };

  function showBanner() {
    // Overlay
    var overlay = document.createElement('div');
    overlay.id = 'dkb-consent-overlay';
    overlay.style.cssText = 'display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:99998;';

    // Banner
    var banner = document.createElement('div');
    banner.id = 'dkb-consent-banner';
    banner.innerHTML =
      '<div class="dkb-cb-inner">' +
        '<div class="dkb-cb-text">' +
          '<strong>Datenschutz & Cookies</strong>' +
          '<p>Wir verwenden notwendige Cookies sowie — mit Ihrer Einwilligung — optionale Dienste für Statistik, Marketing und externe Inhalte. Sie können selbst entscheiden, was Sie zulassen möchten.</p>' +
        '</div>' +
        '<div class="dkb-cb-actions">' +
          '<button id="dkb-btn-accept" class="dkb-cb-btn dkb-cb-btn-primary">Alle akzeptieren</button>' +
          '<button id="dkb-btn-reject" class="dkb-cb-btn dkb-cb-btn-secondary">Alle ablehnen</button>' +
          '<button id="dkb-btn-settings" class="dkb-cb-btn dkb-cb-btn-link">Einstellungen</button>' +
        '</div>' +
      '</div>';

    // Modal
    var modal = document.createElement('div');
    modal.id = 'dkb-consent-modal';
    modal.innerHTML =
      '<div class="dkb-cm-inner">' +
        '<h3>Cookie-Einstellungen</h3>' +
        '<p>Wählen Sie, welche Kategorien Sie zulassen möchten.</p>' +
        '<div class="dkb-cm-cat">' +
          '<div class="dkb-cm-cat-header"><span>Notwendig</span><span class="dkb-cm-always">Immer aktiv</span></div>' +
          '<p class="dkb-cm-cat-desc">Grundlegende Funktionen der Website. Können nicht deaktiviert werden.</p>' +
        '</div>' +
        '<div class="dkb-cm-cat">' +
          '<div class="dkb-cm-cat-header"><label for="dkb-toggle-statistik">Statistik</label><label class="dkb-toggle"><input type="checkbox" id="dkb-toggle-statistik"><span class="dkb-toggle-slider"></span></label></div>' +
          '<p class="dkb-cm-cat-desc">Anonyme Nutzungsdaten, um die Website zu verbessern.</p>' +
        '</div>' +
        '<div class="dkb-cm-cat">' +
          '<div class="dkb-cm-cat-header"><label for="dkb-toggle-marketing">Marketing</label><label class="dkb-toggle"><input type="checkbox" id="dkb-toggle-marketing"><span class="dkb-toggle-slider"></span></label></div>' +
          '<p class="dkb-cm-cat-desc">Personalisierte Werbung und Conversion-Tracking.</p>' +
        '</div>' +
        '<div class="dkb-cm-cat">' +
          '<div class="dkb-cm-cat-header"><label for="dkb-toggle-externe">Externe Medien</label><label class="dkb-toggle"><input type="checkbox" id="dkb-toggle-externe"><span class="dkb-toggle-slider"></span></label></div>' +
          '<p class="dkb-cm-cat-desc">Chat-Widget, eingebettete Videos und andere externe Inhalte.</p>' +
        '</div>' +
        '<div class="dkb-cm-actions">' +
          '<button id="dkb-modal-save" class="dkb-cb-btn dkb-cb-btn-primary">Auswahl speichern</button>' +
          '<button id="dkb-modal-accept" class="dkb-cb-btn dkb-cb-btn-secondary">Alle akzeptieren</button>' +
          '<button id="dkb-modal-reject" class="dkb-cb-btn dkb-cb-btn-link">Alle ablehnen</button>' +
        '</div>' +
      '</div>';

    document.body.appendChild(overlay);
    document.body.appendChild(banner);
    document.body.appendChild(modal);

    // Events
    document.getElementById('dkb-btn-accept').addEventListener('click', acceptAll);
    document.getElementById('dkb-btn-reject').addEventListener('click', rejectAll);
    document.getElementById('dkb-btn-settings').addEventListener('click', function() { closeBanner(); openModal(); });
    document.getElementById('dkb-modal-save').addEventListener('click', saveSelection);
    document.getElementById('dkb-modal-accept').addEventListener('click', function() { acceptAll(); closeModal(); });
    document.getElementById('dkb-modal-reject').addEventListener('click', function() { rejectAll(); closeModal(); });
    overlay.addEventListener('click', function() { closeModal(); });
  }

  function injectStyles() {
    if (document.getElementById('dkb-consent-css')) return;
    var style = document.createElement('style');
    style.id = 'dkb-consent-css';
    style.textContent =
      '#dkb-consent-banner{position:fixed;bottom:0;left:0;right:0;z-index:99999;background:#111;border-top:1px solid #222;padding:24px 32px;font-family:"Outfit",sans-serif;}' +
      '.dkb-cb-inner{max-width:1100px;margin:0 auto;display:flex;align-items:center;gap:24px;flex-wrap:wrap;}' +
      '.dkb-cb-text{flex:1;min-width:280px;}' +
      '.dkb-cb-text strong{color:#fff;font-size:0.95rem;display:block;margin-bottom:6px;}' +
      '.dkb-cb-text p{color:#999;font-size:0.82rem;line-height:1.6;margin:0;}' +
      '.dkb-cb-actions{display:flex;gap:10px;flex-wrap:wrap;flex-shrink:0;}' +
      '.dkb-cb-btn{font-family:"Outfit",sans-serif;font-size:0.82rem;font-weight:600;padding:10px 20px;border-radius:8px;border:none;cursor:pointer;transition:all .2s;white-space:nowrap;}' +
      '.dkb-cb-btn-primary{background:#E0002B;color:#fff;}' +
      '.dkb-cb-btn-primary:hover{background:#c00025;}' +
      '.dkb-cb-btn-secondary{background:transparent;color:#fff;border:1.5px solid #444;}' +
      '.dkb-cb-btn-secondary:hover{border-color:#888;background:rgba(255,255,255,0.05);}' +
      '.dkb-cb-btn-link{background:none;color:#888;border:none;padding:10px 12px;text-decoration:underline;}' +
      '.dkb-cb-btn-link:hover{color:#fff;}' +
      '#dkb-consent-modal{display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:99999;background:#111;border:1px solid #222;border-radius:16px;padding:32px;max-width:480px;width:calc(100% - 32px);max-height:90vh;overflow-y:auto;font-family:"Outfit",sans-serif;}' +
      '.dkb-cm-inner h3{color:#fff;font-size:1.1rem;font-weight:700;margin-bottom:8px;}' +
      '.dkb-cm-inner>p{color:#888;font-size:0.82rem;line-height:1.6;margin-bottom:24px;}' +
      '.dkb-cm-cat{padding:14px 0;border-top:1px solid #222;}' +
      '.dkb-cm-cat-header{display:flex;justify-content:space-between;align-items:center;}' +
      '.dkb-cm-cat-header label,.dkb-cm-cat-header span{color:#fff;font-size:0.9rem;font-weight:600;}' +
      '.dkb-cm-always{font-size:0.72rem;color:#666;font-weight:500;}' +
      '.dkb-cm-cat-desc{color:#666;font-size:0.78rem;line-height:1.5;margin-top:4px;}' +
      '.dkb-toggle{position:relative;width:40px;height:22px;display:inline-block;}' +
      '.dkb-toggle input{opacity:0;width:0;height:0;}' +
      '.dkb-toggle-slider{position:absolute;inset:0;background:#333;border-radius:22px;cursor:pointer;transition:background .2s;}' +
      '.dkb-toggle-slider::before{content:"";position:absolute;width:16px;height:16px;left:3px;top:3px;background:#888;border-radius:50%;transition:transform .2s,background .2s;}' +
      '.dkb-toggle input:checked+.dkb-toggle-slider{background:rgba(224,0,43,0.3);}' +
      '.dkb-toggle input:checked+.dkb-toggle-slider::before{transform:translateX(18px);background:#E0002B;}' +
      '.dkb-cm-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:24px;padding-top:16px;border-top:1px solid #222;}' +
      '@media(max-width:640px){' +
        '.dkb-cb-inner{flex-direction:column;align-items:stretch;}' +
        '.dkb-cb-actions{justify-content:stretch;}' +
        '.dkb-cb-btn{flex:1;text-align:center;}' +
        '#dkb-consent-modal{padding:24px 20px;}' +
        '.dkb-cm-actions{flex-direction:column;}' +
        '.dkb-cm-actions .dkb-cb-btn{width:100%;text-align:center;}' +
      '}';
    document.head.appendChild(style);
  }
})();
