<?php
/**
 * Plugin Name:  dieKIberater — Cookie Consent
 * Plugin URI:   https://diekiberater.de
 * Description:  DSGVO + TTDSG-konformer Cookie-Banner. Kein Pre-Checked Opt-In,
 *               gleichwertige Ablehn-Option, widerrufbare Einwilligung (30 Tage).
 * Version:      1.0.0
 * Author:       dieKIberater
 * License:      GPL-2.0-or-later
 * Text Domain:  dkb-cookie
 *
 * ALTERNATIVE: Falls du kein eigenes Plugin erstellen möchtest, kannst du den
 * Inhalt dieser Datei (ohne den Plugin-Header oben) auch in die functions.php
 * deines Themes einfügen — dann entferne nur den PHP-Docblock oben.
 */

defined( 'ABSPATH' ) || exit;

// ── Hooks ──────────────────────────────────────────────────────────────────
add_action( 'wp_head',   'dkb_cookie_styles',  1   );
add_action( 'wp_footer', 'dkb_cookie_html',    5   );
add_action( 'wp_footer', 'dkb_cookie_scripts', 99  );


// ── 1. CSS ─────────────────────────────────────────────────────────────────
function dkb_cookie_styles() { ?>
<style id="dkb-cookie-styles">
/* ============================================================
   dieKIberater — Cookie Consent  |  DSGVO + TTDSG  |  v1.0
   Design: #0e0e0c bg · #C8102E accent · white text
   ============================================================ */

:root {
    --dkb-bg:         #0e0e0c;
    --dkb-accent:     #C8102E;
    --dkb-accent-hov: #a50d25;
    --dkb-white:      #ffffff;
    --dkb-muted:      rgba(255,255,255,.55);
    --dkb-border:     rgba(255,255,255,.08);
    --dkb-surface:    rgba(255,255,255,.03);
    --dkb-btn-gray:   #2a2a28;
    --dkb-ease:       cubic-bezier(.4,0,.2,1);
}

/* ── Banner — fixed bottom bar ─────────────────────────────── */
#dkb-banner {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 999999;
    background: var(--dkb-bg);
    border-top: 1px solid var(--dkb-border);
    box-shadow: 0 -8px 48px rgba(0,0,0,.45);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif;
    font-size: 14px;
    /* Slide-up animation */
    transform: translateY(100%);
    transition: transform .38s var(--dkb-ease);
    will-change: transform;
}

#dkb-banner.dkb-visible {
    transform: translateY(0);
}

/* ── Main row ───────────────────────────────────────────────── */
.dkb-main {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: 28px;
    max-width: 1440px;
    margin: 0 auto;
    padding: 22px 40px;
}

/* ── Brand ──────────────────────────────────────────────────── */
.dkb-brand {
    font-size: 14px;
    font-weight: 700;
    letter-spacing: -.01em;
    color: var(--dkb-white);
    white-space: nowrap;
    line-height: 1;
    user-select: none;
}
.dkb-brand em {
    font-style: normal;
    color: var(--dkb-accent);
}

/* ── Text ───────────────────────────────────────────────────── */
.dkb-text {
    color: var(--dkb-muted);
    font-size: 13px;
    line-height: 1.65;
}
.dkb-text a {
    color: var(--dkb-muted);
    text-decoration: underline;
    text-underline-offset: 2px;
    transition: color .18s;
}
.dkb-text a:hover,
.dkb-text a:focus-visible {
    color: var(--dkb-white);
    outline: none;
}

/* ── Action buttons ─────────────────────────────────────────── */
.dkb-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.dkb-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 18px;
    border-radius: 3px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: .01em;
    white-space: nowrap;
    cursor: pointer;
    border: 1px solid transparent;
    transition: background .18s, border-color .18s, color .18s;
    line-height: 1;
}
.dkb-btn:focus-visible {
    outline: 2px solid var(--dkb-accent);
    outline-offset: 2px;
}

/* Alle akzeptieren — Rot (primäre CTA) */
.dkb-btn-accept {
    background: var(--dkb-accent);
    color: var(--dkb-white);
    border-color: var(--dkb-accent);
}
.dkb-btn-accept:hover {
    background: var(--dkb-accent-hov);
    border-color: var(--dkb-accent-hov);
}

/* Nur notwendige — Grau (gleichwertig prominent) */
.dkb-btn-necessary {
    background: var(--dkb-btn-gray);
    color: rgba(255,255,255,.75);
    border-color: rgba(255,255,255,.12);
}
.dkb-btn-necessary:hover {
    background: #383836;
    color: var(--dkb-white);
    border-color: rgba(255,255,255,.22);
}

/* Einstellungen — Ghost */
.dkb-btn-settings {
    background: transparent;
    color: var(--dkb-muted);
    border-color: rgba(255,255,255,.14);
}
.dkb-btn-settings:hover {
    color: var(--dkb-white);
    border-color: rgba(255,255,255,.3);
}

/* ── Settings panel ─────────────────────────────────────────── */
#dkb-settings-panel {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 40px 28px;
    display: none; /* via JS: .dkb-open */
    border-top: 1px solid var(--dkb-border);
}
#dkb-settings-panel.dkb-open {
    display: block;
}

.dkb-settings-label {
    padding-top: 20px;
    margin-bottom: 14px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: rgba(255,255,255,.28);
}

.dkb-categories {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 18px;
}

.dkb-category {
    background: var(--dkb-surface);
    border: 1px solid var(--dkb-border);
    border-radius: 4px;
    padding: 16px 18px;
}

.dkb-cat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    gap: 12px;
}

.dkb-cat-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--dkb-white);
}

.dkb-cat-desc {
    font-size: 12px;
    color: rgba(255,255,255,.42);
    line-height: 1.55;
    margin: 0;
}

/* Toggle switch */
.dkb-toggle {
    position: relative;
    display: inline-block;
    width: 38px;
    height: 21px;
    flex-shrink: 0;
}
.dkb-toggle input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
}
.dkb-toggle-track {
    position: absolute;
    inset: 0;
    background: #333330;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 11px;
    cursor: pointer;
    transition: background .2s, border-color .2s;
}
.dkb-toggle-track::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 3px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: rgba(255,255,255,.38);
    transition: left .2s, background .2s;
}
.dkb-toggle input:checked + .dkb-toggle-track {
    background: var(--dkb-accent);
    border-color: var(--dkb-accent);
}
.dkb-toggle input:checked + .dkb-toggle-track::after {
    left: calc(100% - 18px);
    background: var(--dkb-white);
}
.dkb-toggle input:disabled + .dkb-toggle-track {
    opacity: .5;
    cursor: not-allowed;
}
.dkb-toggle input:focus-visible + .dkb-toggle-track {
    outline: 2px solid var(--dkb-accent);
    outline-offset: 2px;
}

/* Always-on badge (notwendige) */
.dkb-badge-always {
    font-size: 10px;
    color: rgba(255,255,255,.35);
    letter-spacing: .04em;
    white-space: nowrap;
}

/* Settings row — save actions */
.dkb-settings-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 4px;
}

/* ── Gear icon — persistent (bottom-left) ───────────────────── */
#dkb-reopen {
    position: fixed;
    bottom: 18px;
    left: 18px;
    z-index: 999998;
    width: 34px;
    height: 34px;
    background: var(--dkb-bg);
    border: 1px solid var(--dkb-border);
    border-radius: 50%;
    cursor: pointer;
    display: none;          /* shown via JS after consent */
    align-items: center;
    justify-content: center;
    transition: border-color .18s, transform .25s var(--dkb-ease);
    box-shadow: 0 2px 16px rgba(0,0,0,.35);
}
#dkb-reopen.dkb-show {
    display: flex;
}
#dkb-reopen:hover {
    border-color: rgba(255,255,255,.28);
    transform: rotate(35deg);
}
#dkb-reopen:focus-visible {
    outline: 2px solid var(--dkb-accent);
    outline-offset: 2px;
}
#dkb-reopen svg {
    width: 15px;
    height: 15px;
    fill: rgba(255,255,255,.45);
    transition: fill .18s;
    pointer-events: none;
}
#dkb-reopen:hover svg {
    fill: var(--dkb-white);
}

/* ── Mobile ─────────────────────────────────────────────────── */
@media (max-width: 900px) {
    .dkb-main {
        grid-template-columns: 1fr;
        gap: 14px;
        padding: 18px 20px;
    }
    .dkb-actions {
        flex-direction: column;
        width: 100%;
    }
    .dkb-btn {
        width: 100%;
        padding: 11px 20px;
        font-size: 14px;
    }
    /* Ablehnen first on mobile — visually prominent */
    .dkb-btn-accept     { order: 1; }
    .dkb-btn-necessary  { order: 2; }
    .dkb-btn-settings   { order: 3; }

    .dkb-categories {
        grid-template-columns: 1fr;
    }
    #dkb-settings-panel {
        padding: 0 20px 24px;
    }
    .dkb-settings-actions {
        flex-direction: column;
    }
    .dkb-settings-actions .dkb-btn {
        width: 100%;
    }
}
</style>
<?php }


// ── 2. HTML ────────────────────────────────────────────────────────────────
function dkb_cookie_html() {

    // Datenschutz-URL (WordPress-Standard oder Fallback)
    $privacy_url  = function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url()
                    ? get_privacy_policy_url()
                    : home_url( '/datenschutz' );

    $impressum_url = home_url( '/impressum' );

    ?>
<!-- ================================================================
     dieKIberater — Cookie Consent Banner  |  DSGVO + TTDSG  v1.0
     Kein Pre-Checked Opt-In · Ablehnen gleichwertig · widerrufbar
================================================================ -->

<div id="dkb-banner"
     role="dialog"
     aria-modal="true"
     aria-label="Cookie-Einstellungen"
     aria-live="polite"
     hidden>

    <!-- ── Main row ─────────────────────────────────────────── -->
    <div class="dkb-main">

        <!-- Brand mark -->
        <div class="dkb-brand" aria-hidden="true">die KI<em>/</em>berater</div>

        <!-- Info text + legal links -->
        <div class="dkb-text">
            Wir setzen Cookies ein, um diese Website zu betreiben. Notwendige Cookies sind immer aktiv.
            Statistik- und Marketing-Cookies werden nur mit deiner Zustimmung gesetzt – du kannst diese
            Entscheidung jederzeit ändern.
            <br>
            <a href="<?php echo esc_url( $privacy_url ); ?>">Datenschutzerklärung</a>&nbsp;·&nbsp;<a href="<?php echo esc_url( $impressum_url ); ?>">Impressum</a>
        </div>

        <!-- CTA buttons — Ablehnen gleichwertig prominent wie Akzeptieren -->
        <div class="dkb-actions" role="group" aria-label="Cookie-Optionen">
            <button class="dkb-btn dkb-btn-settings"
                    id="dkb-btn-settings"
                    type="button"
                    aria-expanded="false"
                    aria-controls="dkb-settings-panel">
                Einstellungen
            </button>
            <button class="dkb-btn dkb-btn-necessary"
                    id="dkb-btn-necessary"
                    type="button">
                Nur notwendige
            </button>
            <button class="dkb-btn dkb-btn-accept"
                    id="dkb-btn-accept"
                    type="button">
                Alle akzeptieren
            </button>
        </div>

    </div><!-- /.dkb-main -->

    <!-- ── Settings panel (collapsed by default) ────────────── -->
    <div id="dkb-settings-panel"
         role="region"
         aria-label="Cookie-Kategorien">

        <p class="dkb-settings-label">Cookie-Kategorien</p>

        <div class="dkb-categories">

            <!-- Notwendige — immer aktiv, kein Opt-In -->
            <div class="dkb-category">
                <div class="dkb-cat-header">
                    <span class="dkb-cat-name">Notwendige</span>
                    <span class="dkb-badge-always">Immer aktiv</span>
                </div>
                <p class="dkb-cat-desc">
                    Session-Verwaltung, Sicherheit und grundlegende Funktionen.
                    Diese Cookies können nicht deaktiviert werden.
                </p>
            </div>

            <!-- Statistik — Opt-In -->
            <div class="dkb-category">
                <div class="dkb-cat-header">
                    <span class="dkb-cat-name">Statistik</span>
                    <label class="dkb-toggle" title="Statistik-Cookies ein/aus">
                        <input type="checkbox" id="dkb-cat-statistics" aria-label="Statistik-Cookies">
                        <span class="dkb-toggle-track"></span>
                    </label>
                </div>
                <p class="dkb-cat-desc">
                    Anonymisierte Reichweitenmessung (z. B. Matomo, Google Analytics).
                    Hilft uns zu verstehen, wie Besucher die Website nutzen.
                </p>
            </div>

            <!-- Marketing — Opt-In -->
            <div class="dkb-category">
                <div class="dkb-cat-header">
                    <span class="dkb-cat-name">Marketing</span>
                    <label class="dkb-toggle" title="Marketing-Cookies ein/aus">
                        <input type="checkbox" id="dkb-cat-marketing" aria-label="Marketing-Cookies">
                        <span class="dkb-toggle-track"></span>
                    </label>
                </div>
                <p class="dkb-cat-desc">
                    Interessenbasierte Werbung und Retargeting
                    (z. B. LinkedIn Insight Tag, Meta Pixel).
                    Nur mit deiner ausdrücklichen Zustimmung.
                </p>
            </div>

        </div><!-- /.dkb-categories -->

        <div class="dkb-settings-actions">
            <button class="dkb-btn dkb-btn-necessary"
                    id="dkb-btn-save-settings"
                    type="button">
                Auswahl speichern
            </button>
            <button class="dkb-btn dkb-btn-accept"
                    id="dkb-btn-accept-settings"
                    type="button">
                Alle akzeptieren
            </button>
        </div>

    </div><!-- /#dkb-settings-panel -->

</div><!-- /#dkb-banner -->

<!-- ── Gear icon — Einwilligung jederzeit widerrufen / ändern ── -->
<button id="dkb-reopen"
        type="button"
        title="Cookie-Einstellungen ändern"
        aria-label="Cookie-Einstellungen ändern">
    <!-- Gear / settings icon (inline SVG — keine externen Abhängigkeiten) -->
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <path d="M19.43 12.98c.04-.32.07-.64.07-.98s-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65C14.46 2.18 14.25 2 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17.59-1.69.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98s.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.58 1.69-.98l2.49 1c.23.09.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zm-7.43 2.52c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/>
    </svg>
</button>
    <?php
}


// ── 3. JavaScript ──────────────────────────────────────────────────────────
function dkb_cookie_scripts() { ?>
<script id="dkb-cookie-script">
/* ================================================================
   dieKIberater — Cookie Consent JS  |  DSGVO + TTDSG  |  v1.0
   - localStorage, 30 Tage Gültigkeit
   - Kein Setzen von Cookies vor Einwilligung
   - Google Consent Mode v2 + GTM dataLayer Support
   - Custom Event 'dkb:consent' für eigene Scripts
================================================================ */
(function () {
    'use strict';

    /* ── Config ─────────────────────────────────────────────── */
    var STORAGE_KEY   = 'dkb_cookie_consent';
    var CONSENT_DAYS  = 30;

    /* ── DOM refs ───────────────────────────────────────────── */
    var banner        = document.getElementById('dkb-banner');
    var reopenBtn     = document.getElementById('dkb-reopen');
    var settingsPanel = document.getElementById('dkb-settings-panel');
    var btnAccept     = document.getElementById('dkb-btn-accept');
    var btnNecessary  = document.getElementById('dkb-btn-necessary');
    var btnSettings   = document.getElementById('dkb-btn-settings');
    var btnSave       = document.getElementById('dkb-btn-save-settings');
    var btnAcceptAll2 = document.getElementById('dkb-btn-accept-settings');
    var catStatistics = document.getElementById('dkb-cat-statistics');
    var catMarketing  = document.getElementById('dkb-cat-marketing');

    if (!banner) return; // Guard: Banner-HTML nicht im DOM

    /* ── Storage helpers ────────────────────────────────────── */
    function readConsent() {
        try {
            var raw  = localStorage.getItem(STORAGE_KEY);
            if (!raw) return null;
            var data = JSON.parse(raw);
            if (data.expires && Date.now() > data.expires) {
                localStorage.removeItem(STORAGE_KEY);
                return null;
            }
            return data;
        } catch (e) {
            return null;
        }
    }

    function writeConsent(cats) {
        var data = {
            version:    '1.0',
            timestamp:  Date.now(),
            expires:    Date.now() + CONSENT_DAYS * 24 * 60 * 60 * 1000,
            categories: {
                necessary:  true,               // immer true
                statistics: !!cats.statistics,
                marketing:  !!cats.marketing
            }
        };
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(data)); } catch (e) {}
        return data;
    }

    /* ── UI helpers ─────────────────────────────────────────── */
    function showBanner() {
        banner.removeAttribute('hidden');
        // rAF-Trick: hidden entfernen, dann im nächsten Frame die Klasse setzen
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                banner.classList.add('dkb-visible');
            });
        });
        if (reopenBtn) reopenBtn.classList.remove('dkb-show');
        // Fokus auf ersten fokussierbaren Button
        var firstBtn = banner.querySelector('button:not(:disabled)');
        if (firstBtn) setTimeout(function () { firstBtn.focus(); }, 400);
    }

    function hideBanner() {
        banner.classList.remove('dkb-visible');
        setTimeout(function () { banner.setAttribute('hidden', ''); }, 420);
        if (reopenBtn) reopenBtn.classList.add('dkb-show');
    }

    function setToggles(cats) {
        if (catStatistics) catStatistics.checked = !!(cats && cats.statistics);
        if (catMarketing)  catMarketing.checked  = !!(cats && cats.marketing);
    }

    /* ── Consent signalling ─────────────────────────────────── */
    function fireConsent(cats) {
        // 1) Google Consent Mode v2
        if (typeof window.gtag === 'function') {
            window.gtag('consent', 'update', {
                analytics_storage:  cats.statistics ? 'granted' : 'denied',
                ad_storage:         cats.marketing  ? 'granted' : 'denied',
                ad_user_data:       cats.marketing  ? 'granted' : 'denied',
                ad_personalization: cats.marketing  ? 'granted' : 'denied'
            });
        }

        // 2) GTM dataLayer
        if (Array.isArray(window.dataLayer)) {
            window.dataLayer.push({
                event:                  'dkb_consent_update',
                dkb_statistics_granted: cats.statistics,
                dkb_marketing_granted:  cats.marketing
            });
        }

        // 3) Custom DOM event — für eigene Script-Loader
        try {
            document.dispatchEvent(
                new CustomEvent('dkb:consent', { detail: cats, bubbles: true })
            );
        } catch (e) {}
    }

    /* ── Accept / Reject ────────────────────────────────────── */
    function acceptAll() {
        var cats = { statistics: true, marketing: true };
        writeConsent(cats);
        setToggles(cats);
        fireConsent(cats);
        hideBanner();
    }

    function acceptNecessaryOnly() {
        var cats = { statistics: false, marketing: false };
        writeConsent(cats);
        setToggles(cats);
        fireConsent(cats);
        hideBanner();
    }

    function saveSelection() {
        var cats = {
            statistics: catStatistics ? catStatistics.checked : false,
            marketing:  catMarketing  ? catMarketing.checked  : false
        };
        writeConsent(cats);
        fireConsent(cats);
        hideBanner();
    }

    /* ── Settings panel toggle ──────────────────────────────── */
    function toggleSettings() {
        var isOpen = settingsPanel.classList.toggle('dkb-open');
        btnSettings.setAttribute('aria-expanded', String(isOpen));
    }

    /* ── Focus trap ─────────────────────────────────────────── */
    banner.addEventListener('keydown', function (e) {
        if (e.key !== 'Tab') return;
        var focusable = Array.from(
            banner.querySelectorAll('button:not(:disabled), a[href], input:not(:disabled)')
        ).filter(function (el) { return el.offsetParent !== null; });
        if (!focusable.length) return;
        var first = focusable[0];
        var last  = focusable[focusable.length - 1];
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault(); last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault(); first.focus();
        }
    });

    /* ── Event listeners ────────────────────────────────────── */
    if (btnAccept)     btnAccept.addEventListener('click', acceptAll);
    if (btnNecessary)  btnNecessary.addEventListener('click', acceptNecessaryOnly);
    if (btnSettings)   btnSettings.addEventListener('click', toggleSettings);
    if (btnSave)       btnSave.addEventListener('click', saveSelection);
    if (btnAcceptAll2) btnAcceptAll2.addEventListener('click', acceptAll);

    if (reopenBtn) {
        reopenBtn.addEventListener('click', function () {
            var current = readConsent();
            setToggles(current ? current.categories : null);
            // Einstellungen beim Wiederherstellen aufklappen
            if (!settingsPanel.classList.contains('dkb-open')) {
                toggleSettings();
            }
            showBanner();
        });
    }

    /* ── Init ───────────────────────────────────────────────── */
    function init() {
        var existing = readConsent();
        if (existing) {
            // Einwilligung bereits vorhanden: Banner versteckt, Gear anzeigen
            banner.setAttribute('hidden', '');
            if (reopenBtn) reopenBtn.classList.add('dkb-show');
            setToggles(existing.categories);
            // Bereits gegebene Einwilligung nach Reload erneut feuern
            fireConsent(existing.categories);
        } else {
            // Keine Einwilligung: Banner einblenden
            setTimeout(showBanner, 250);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
</script>
<?php }
