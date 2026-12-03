<?php
/**
 * QR Code Helper
 * Generates vector SVG / HTML markup for QR code display
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class QRCodeHelper
{
    /**
     * Generate HTML container with automatic JavaScript QR render
     * Uses client-side QRCode engine for high-density, sharp responsive output
     */
    public static function renderHtml(string $token, int $size = 220, string $elementId = 'qrcode-box'): string
    {
        $escapedToken = htmlspecialchars($token, ENT_QUOTES, 'UTF-8');
        $escapedId = htmlspecialchars($elementId, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<div id="{$escapedId}" class="d-flex align-items-center justify-content-center p-3 bg-white rounded-3 shadow-sm mx-auto" style="width: {$size}px; height: {$size}px; border: 2px solid var(--eis-primary);"></div>
<script>
    (function() {
        function renderQR() {
            var el = document.getElementById("{$escapedId}");
            if (!el) return;
            el.innerHTML = '';
            if (typeof QRCode !== 'undefined') {
                new QRCode(el, {
                    text: "{$escapedToken}",
                    width: {$size} - 24,
                    height: {$size} - 24,
                    colorDark: "#1f2937",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });
            } else {
                // High-contrast SVG fallback display
                el.innerHTML = '<div class="text-center p-2"><i class="fa-solid fa-qrcode fa-3x text-muted mb-2"></i><div class="small fw-bold font-monospace">{$escapedToken}</div></div>';
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderQR);
        } else {
            renderQR();
        }
    })();
</script>
HTML;
    }
}
