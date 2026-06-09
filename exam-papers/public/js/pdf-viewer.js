/**
 * Exam Papers – PDF Viewer
 * Handles: PDF.js rendering, ad overlays, right-click block, zoom, share link.
 */
(function ($) {
    'use strict';

    if (typeof epPdfData === 'undefined') return;

    var cfg          = epPdfData;
    var pdfDoc       = null;
    var currentPage  = 1;
    var totalPages   = 0;
    var scale        = 1.2;
    var adWatched    = false;      // first ad completed
    var adTimer      = null;       // recurring 60-sec timer
    var adCountdown  = null;
    var adSkipDelay  = 5;          // seconds user must wait before "Continue" activates

    // ── DOM refs ───────────────────────────────────────────────────────────────
    var $overlay     = $('#ep-ad-overlay');
    var $authOverlay = $('#ep-auth-overlay');
    var $skipBtn     = $('#ep-ad-skip-btn');
    var $skipCounter = $('#ep-ad-skip-counter');
    var $adCountEl   = $('#ep-ad-countdown');
    var $canvas      = $('#ep-pdf-canvas');
    var $loading     = $('#ep-pdf-loading');
    var $pageInfo    = $('#ep-page-info');
    var ctx          = $canvas.length ? $canvas[0].getContext('2d') : null;

    // ── Entry point ────────────────────────────────────────────────────────────
    function boot() {
        if (!cfg.pdfUrl) return;

        // Case 1: Shared link visitor (not logged in, not demo)
        if (cfg.isShared && !cfg.isLoggedIn && !cfg.isDemo) {
            showAdOverlay(function () {
                showAuthOverlay();
            });
            return;
        }

        // Case 2: Protected paper, not logged in
        if (!cfg.isDemo && !cfg.isLoggedIn) {
            showAuthOverlay();
            return;
        }

        // Case 3: Normal visitor (demo OR logged in) – show ad first, then PDF
        if (cfg.adsEnabled) {
            showAdOverlay(function () {
                loadPdf();
            });
        } else {
            loadPdf();
        }
    }

    // ── Ad Overlay ─────────────────────────────────────────────────────────────
    function showAdOverlay(callback) {
        $overlay.show();
        $skipBtn.prop('disabled', true);

        var remaining = adSkipDelay;
        $skipCounter.text('(' + remaining + ')');
        $adCountEl.text(cfg.i18n.adSkipIn + ' ' + remaining + ' ' + cfg.i18n.seconds);

        adCountdown = setInterval(function () {
            remaining--;
            $skipCounter.text('(' + remaining + ')');
            $adCountEl.text(cfg.i18n.adSkipIn + ' ' + remaining + ' ' + cfg.i18n.seconds);

            if (remaining <= 0) {
                clearInterval(adCountdown);
                $skipBtn.prop('disabled', false);
                $skipCounter.text('');
                $adCountEl.text('');
            }
        }, 1000);

        $skipBtn.off('click').on('click', function () {
            if ($skipBtn.prop('disabled')) return;
            $overlay.hide();
            adWatched = true;
            if (typeof callback === 'function') callback();
        });
    }

    // ── Auth Overlay ───────────────────────────────────────────────────────────
    function showAuthOverlay() {
        $authOverlay.show();
    }

    // ── Recurring ad timer ─────────────────────────────────────────────────────
    function startAdTimer() {
        if (!cfg.adsEnabled || !cfg.adInterval) return;
        clearTimeout(adTimer);
        adTimer = setTimeout(function () {
            showAdOverlay(function () {
                startAdTimer(); // re-arm after watching
            });
        }, cfg.adInterval * 1000);
    }

    // ── PDF.js ─────────────────────────────────────────────────────────────────
    function loadPdf() {
        if (!ctx) return;
        $loading.show();
        $canvas.hide();

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        pdfjsLib.getDocument({ url: cfg.pdfUrl, withCredentials: false })
            .promise.then(function (pdf) {
                pdfDoc    = pdf;
                totalPages = pdf.numPages;
                renderPage(currentPage);
                startAdTimer();
            }).catch(function (err) {
                $loading.text('Error loading PDF: ' + err.message);
                $loading.show();
            });
    }

    function renderPage(num) {
        $loading.show();
        $canvas.hide();

        pdfDoc.getPage(num).then(function (page) {
            var viewport = page.getViewport({ scale: scale });
            var canvas   = $canvas[0];
            canvas.height = viewport.height;
            canvas.width  = viewport.width;

            page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function () {
                $loading.hide();
                $canvas.show();
                $pageInfo.text(num + ' / ' + totalPages);
            });
        });
    }

    // ── Navigation ─────────────────────────────────────────────────────────────
    $('#ep-prev-page').on('click', function () {
        if (currentPage > 1) { currentPage--; renderPage(currentPage); }
    });

    $('#ep-next-page').on('click', function () {
        if (currentPage < totalPages) { currentPage++; renderPage(currentPage); }
    });

    // ── Zoom ───────────────────────────────────────────────────────────────────
    $('#ep-zoom-in').on('click', function () {
        scale = Math.min(scale + 0.2, 4.0);
        if (pdfDoc) renderPage(currentPage);
    });

    $('#ep-zoom-out').on('click', function () {
        scale = Math.max(scale - 0.2, 0.4);
        if (pdfDoc) renderPage(currentPage);
    });

    // ── Share link ─────────────────────────────────────────────────────────────
    $('#ep-share-btn').on('click', function () {
        var shareUrl = cfg.shareUrl;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(shareUrl).then(function () {
                showShareMsg();
            });
        } else {
            // Fallback
            var el = document.createElement('textarea');
            el.value = shareUrl;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            showShareMsg();
        }
    });

    function showShareMsg() {
        var $msg = $('#ep-share-msg');
        $msg.text(cfg.i18n.copyLink).show();
        setTimeout(function () { $msg.fadeOut(); }, 2500);
    }

    // ── Right-click & selection disable on canvas ──────────────────────────────
    $canvas.on('contextmenu', function (e) { e.preventDefault(); });
    $canvas.css({ 'user-select': 'none', '-webkit-user-select': 'none' });

    // ── Start ──────────────────────────────────────────────────────────────────
    boot();

})(jQuery);
