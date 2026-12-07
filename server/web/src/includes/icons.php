<?php
// Returns a small inline SVG glyph keyed off the product name, so the
// whole storefront needs zero binary image assets to look finished.
function product_icon($name, $color = '#35d6c0') {
    $n = strtolower($name);
    $s = 'stroke="' . $color . '" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
    if (strpos($n, 'book') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="8" y="10" width="32" height="20" rx="2"/><path d="M4 34h40l-3 4H7z"/></svg>';
    }
    if (strpos($n, 'tower') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="14" y="6" width="20" height="36" rx="2"/><circle cx="24" cy="14" r="2"/><path d="M18 24h12M18 30h12"/></svg>';
    }
    if (strpos($n, 'gpu') !== false || strpos($n, 'vector') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="6" y="16" width="36" height="16" rx="2"/><circle cx="16" cy="24" r="4"/><circle cx="30" cy="24" r="4"/><path d="M6 36h8"/></svg>';
    }
    if (strpos($n, 'nvme') !== false || strpos($n, 'ssd') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="10" y="16" width="28" height="16" rx="2"/><path d="M16 22h6M16 26h10"/></svg>';
    }
    if (strpos($n, 'psu') !== false || strpos($n, 'power') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="10" y="12" width="28" height="24" rx="2"/><path d="M24 18v6m0 0-4 8h8l-4-8z"/></svg>';
    }
    if (strpos($n, 'router') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="8" y="24" width="32" height="10" rx="2"/><path d="M16 24V14M24 24V10M32 24V14" /></svg>';
    }
    if (strpos($n, 'switch') !== false || strpos($n, 'fabric') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="6" y="18" width="36" height="12" rx="1"/><path d="M10 30v4M16 30v4M22 30v4M28 30v4M34 30v4"/></svg>';
    }
    if (strpos($n, 'keystroke') !== false || strpos($n, 'keyboard') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="6" y="16" width="36" height="18" rx="2"/><path d="M12 22h2M18 22h2M24 22h2M30 22h2M12 27h18"/></svg>';
    }
    if (strpos($n, 'monitor') !== false || strpos($n, 'aperture') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><rect x="6" y="8" width="36" height="24" rx="2"/><path d="M18 38h12M24 32v6"/></svg>';
    }
    if (strpos($n, 'cloud') !== false || strpos($n, 'hosting') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><path d="M14 32a8 8 0 0 1 1-16 10 10 0 0 1 19-3 7 7 0 0 1 0 19z"/></svg>';
    }
    if (strpos($n, 'support') !== false || strpos($n, 'retainer') !== false) {
        return '<svg viewBox="0 0 48 48" '.$s.'><path d="M10 26v-4a14 14 0 0 1 28 0v4"/><rect x="6" y="26" width="8" height="10" rx="2"/><rect x="34" y="26" width="8" height="10" rx="2"/></svg>';
    }
    return '<svg viewBox="0 0 48 48" '.$s.'><rect x="8" y="8" width="32" height="32" rx="3"/><path d="M8 18h32"/></svg>';
}
