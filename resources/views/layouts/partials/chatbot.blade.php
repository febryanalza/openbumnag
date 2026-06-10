{{-- ============================================================
     AI Chatbot - Botpress Integration
     BUMNag Lubas Mandiri - Asisten Virtual
     ============================================================ --}}

{{-- Custom Chatbot Launcher Styles --}}
<style>
    /* ── Chatbot Launcher Button ── */
    #bumnag-chat-launcher {
        position: fixed;
        bottom: 28px;
        right: 88px; /* offset agar tidak tumpang tindih dengan back-to-top */
        z-index: 9990;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    #bumnag-chat-launcher:hover {
        transform: translateY(-3px) scale(1.04);
    }

    #bumnag-chat-launcher:active {
        transform: translateY(0) scale(0.97);
    }

    /* Launcher bubble */
    .chat-launcher-bubble {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #BB3E00 0%, #E85D04 60%, #F7AD45 100%);
        box-shadow: 0 4px 20px rgba(187, 62, 0, 0.45), 0 0 0 0 rgba(187, 62, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        animation: chatPulse 3s ease-in-out infinite;
        transition: box-shadow 0.3s ease;
    }

    .chat-launcher-bubble:hover {
        box-shadow: 0 6px 28px rgba(187, 62, 0, 0.55), 0 0 0 8px rgba(187, 62, 0, 0.12);
    }

    .chat-launcher-bubble svg {
        width: 26px;
        height: 26px;
        color: #fff;
        transition: transform 0.3s ease;
    }

    #bumnag-chat-launcher:hover .chat-launcher-bubble svg {
        transform: rotate(-10deg) scale(1.1);
    }

    /* Online indicator dot */
    .chat-online-dot {
        position: absolute;
        top: 3px;
        right: 3px;
        width: 12px;
        height: 12px;
        background: #22c55e;
        border: 2px solid #fff;
        border-radius: 50%;
        animation: chatDotBlink 2s infinite;
    }

    /* Tooltip label */
    .chat-launcher-label {
        background: #1f2937;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 20px;
        white-space: nowrap;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
        pointer-events: none;
        opacity: 0;
        transform: translateX(8px);
        transition: opacity 0.2s ease, transform 0.2s ease;
        font-family: 'Inter', system-ui, sans-serif;
    }

    #bumnag-chat-launcher:hover .chat-launcher-label {
        opacity: 1;
        transform: translateX(0);
    }

    /* ── Notification Badge ── */
    .chat-notification-badge {
        position: absolute;
        top: -4px;
        left: -4px;
        width: 20px;
        height: 20px;
        background: #ef4444;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        border-radius: 50%;
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: badgeBounce 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        z-index: 1;
    }

    /* ── Chat Intro Tooltip (first visit) ── */
    #chat-intro-tooltip {
        position: fixed;
        bottom: 100px;
        right: 88px;
        z-index: 9989;
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.16), 0 0 0 1px rgba(0,0,0,0.05);
        max-width: 240px;
        animation: tooltipSlideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        transform-origin: bottom right;
    }

    #chat-intro-tooltip::after {
        content: '';
        position: absolute;
        bottom: -8px;
        right: 24px;
        width: 16px;
        height: 16px;
        background: #fff;
        transform: rotate(45deg);
        box-shadow: 2px 2px 4px rgba(0,0,0,0.08);
        border-radius: 2px;
    }

    .chat-intro-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #BB3E00, #F7AD45);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        flex-shrink: 0;
    }

    .chat-intro-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .chat-intro-name {
        font-weight: 700;
        font-size: 14px;
        color: #111827;
        font-family: 'Inter', system-ui, sans-serif;
    }

    .chat-intro-status {
        font-size: 11px;
        color: #22c55e;
        font-weight: 600;
        font-family: 'Inter', system-ui, sans-serif;
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .chat-intro-status::before {
        content: '';
        width: 6px;
        height: 6px;
        background: #22c55e;
        border-radius: 50%;
        display: inline-block;
    }

    .chat-intro-message {
        font-size: 13px;
        color: #374151;
        line-height: 1.5;
        font-family: 'Inter', system-ui, sans-serif;
        margin-bottom: 10px;
    }

    .chat-intro-cta {
        font-size: 12px;
        color: #BB3E00;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Inter', system-ui, sans-serif;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .chat-intro-close {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f3f4f6;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-size: 14px;
        line-height: 1;
        padding: 0;
        transition: background 0.2s ease;
    }

    .chat-intro-close:hover {
        background: #e5e7eb;
        color: #374151;
    }

    /* ── Animations ── */
    @keyframes chatPulse {
        0%, 100% { box-shadow: 0 4px 20px rgba(187, 62, 0, 0.45), 0 0 0 0 rgba(187, 62, 0, 0.3); }
        50%       { box-shadow: 0 4px 20px rgba(187, 62, 0, 0.55), 0 0 0 10px rgba(187, 62, 0, 0); }
    }

    @keyframes chatDotBlink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.6; transform: scale(0.85); }
    }

    @keyframes badgeBounce {
        0%   { transform: scale(0); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes tooltipSlideUp {
        0%   { opacity: 0; transform: scale(0.85) translateY(12px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* ── Botpress iframe override styling ── */
    /* Sembunyikan launcher default Botpress, kita pakai launcher custom */
    #bp-web-widget-container {
        z-index: 9995 !important;
    }

    /* Mobile responsiveness */
    @media (max-width: 640px) {
        #bumnag-chat-launcher {
            bottom: 88px; /* di atas back-to-top button */
            right: 24px;
        }

        #chat-intro-tooltip {
            right: 16px;
            bottom: 156px;
            max-width: calc(100vw - 32px);
        }

        .chat-launcher-label {
            display: none;
        }
    }
</style>

{{-- ── Intro Tooltip (First Visit) ── --}}
<div id="chat-intro-tooltip" style="display: none;" role="complementary" aria-label="Asisten virtual tersedia">
    <button class="chat-intro-close" id="chat-intro-close-btn" aria-label="Tutup notifikasi">×</button>
    <div class="chat-intro-header">
        <div class="chat-intro-avatar">
            <svg width="20" height="20" fill="none" stroke="#fff" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
            </svg>
        </div>
        <div>
            <div class="chat-intro-name">Asisten Lubas Mandiri</div>
            <div class="chat-intro-status">Online sekarang</div>
        </div>
    </div>
    <p class="chat-intro-message">
        Halo! 👋 Saya siap membantu Anda mengetahui lebih lanjut tentang produk &amp; layanan BUMNag Lubas Mandiri.
    </p>
    <div class="chat-intro-cta" id="chat-intro-start-btn">
        Mulai percakapan
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </div>
</div>

{{-- ── Custom Launcher Button ── --}}
<div id="bumnag-chat-launcher" role="button" tabindex="0" aria-label="Buka asisten virtual AI"
     title="Chat dengan Asisten Virtual Lubas Mandiri">
    <span class="chat-launcher-label">Tanya AI Asisten</span>
    <div class="chat-launcher-bubble" id="chat-launcher-bubble">
        {{-- Chat Icon (default) --}}
        <svg id="chat-icon-chat" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"
             style="position:absolute; transition: opacity 0.25s ease, transform 0.25s ease;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        {{-- Close Icon (when open) --}}
        <svg id="chat-icon-close" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"
             style="position:absolute; opacity:0; transform:rotate(-90deg); transition: opacity 0.25s ease, transform 0.25s ease;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <span class="chat-online-dot" aria-hidden="true"></span>
    </div>
</div>

{{-- ── Botpress Webchat Inject Script ── --}}
<script src="https://cdn.botpress.cloud/webchat/v3.6/inject.js"></script>
<script>
(function() {
    'use strict';

    // ── Configuration ──
    var BOT_ID    = '1bc51e5d-80cb-4316-9317-b685f81041d0';
    var CLIENT_ID = '76200e48-c385-496d-88bf-c0c95a5008b4';
    var TOOLTIP_DELAY_MS = 3500;   // delay before showing intro tooltip
    var TOOLTIP_HIDE_KEY = 'bumnag_chat_tooltip_hidden';

    var isOpen      = false;
    var initialized = false;

    // ── DOM References ──
    var launcher       = document.getElementById('bumnag-chat-launcher');
    var bubble         = document.getElementById('chat-launcher-bubble');
    var iconChat       = document.getElementById('chat-icon-chat');
    var iconClose      = document.getElementById('chat-icon-close');
    var introTooltip   = document.getElementById('chat-intro-tooltip');
    var introCloseBtn  = document.getElementById('chat-intro-close-btn');
    var introStartBtn  = document.getElementById('chat-intro-start-btn');

    // ── Botpress Init ──
    function initBotpress() {
        if (typeof window.botpress === 'undefined') {
            console.warn('[BUMNag Chat] Botpress script not yet loaded.');
            return;
        }
        window.botpress.init({
            botId: BOT_ID,
            clientId: CLIENT_ID,
            configuration: {
                botName: 'Asisten Lubas Mandiri',
                botDescription: 'Asisten virtual BUMNag Lubas Mandiri',
                variant: 'soft',
                themeMode: 'light',
                fontFamily: 'inter',
                showPoweredBy: false,
                color: '#BB3E00',
                headerBackground: '#BB3E00',
                headerForeground: '#ffffff',
            }
        });
        initialized = true;
    }

    // ── Toggle Icon ──
    function setIconState(open) {
        if (open) {
            iconChat.style.opacity  = '0';
            iconChat.style.transform = 'rotate(90deg)';
            iconClose.style.opacity  = '1';
            iconClose.style.transform = 'rotate(0deg)';
        } else {
            iconChat.style.opacity  = '1';
            iconChat.style.transform = 'rotate(0deg)';
            iconClose.style.opacity  = '0';
            iconClose.style.transform = 'rotate(-90deg)';
        }
    }

    // ── Open / Close Chat ──
    function openChat() {
        if (!initialized) initBotpress();
        if (typeof window.botpress !== 'undefined') {
            window.botpress.open();
        }
        isOpen = true;
        setIconState(true);
        hideTooltip();
        sessionStorage.setItem('bumnag_chat_opened', '1');
    }

    function closeChat() {
        if (typeof window.botpress !== 'undefined') {
            window.botpress.close();
        }
        isOpen = false;
        setIconState(false);
    }

    function toggleChat() {
        isOpen ? closeChat() : openChat();
    }

    // ── Tooltip logic ──
    function showTooltip() {
        if (localStorage.getItem(TOOLTIP_HIDE_KEY)) return;
        if (sessionStorage.getItem('bumnag_chat_opened')) return;
        if (introTooltip) {
            introTooltip.style.display = 'block';
        }
    }

    function hideTooltip() {
        if (introTooltip) {
            introTooltip.style.display = 'none';
        }
    }

    function dismissTooltip() {
        hideTooltip();
        localStorage.setItem(TOOLTIP_HIDE_KEY, '1');
    }

    // ── Event Listeners ──
    if (launcher) {
        launcher.addEventListener('click', toggleChat);
        launcher.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleChat();
            }
        });
    }

    if (introCloseBtn) {
        introCloseBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            dismissTooltip();
        });
    }

    if (introStartBtn) {
        introStartBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            hideTooltip();
            openChat();
        });
    }

    // Listen to botpress events to sync icon state
    document.addEventListener('botpress:webchat:opened', function() {
        isOpen = true;
        setIconState(true);
    });
    document.addEventListener('botpress:webchat:closed', function() {
        isOpen = false;
        setIconState(false);
    });

    // ── Show Tooltip after delay (first visit) ──
    window.addEventListener('load', function() {
        setTimeout(showTooltip, TOOLTIP_DELAY_MS);
    });

    // ── Pre-load Botpress on user interaction proximity ──
    // Inisialisasi saat user hover launcher untuk mempercepat loading
    if (launcher) {
        var preloadDone = false;
        launcher.addEventListener('mouseenter', function() {
            if (!preloadDone && !initialized) {
                preloadDone = true;
                initBotpress();
            }
        }, { once: true });
    }

})();
</script>
