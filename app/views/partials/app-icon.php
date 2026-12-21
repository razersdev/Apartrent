<?php

if (!function_exists('appIcon')) {
    function appIcon(string $name): string
    {
        $paths = [
            'home' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9.5 21v-6h5v6"/>',
            'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M3 20c1.5-3.5 4-5 6-5s4.5 1.5 6 5"/><path d="M16 5.5a3.5 3.5 0 0 1 0 6.5"/><path d="M17.5 15.3c1.7.6 3 2 3.8 4.2"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
            'building' => '<path d="M5 21V4a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v17"/><path d="M14 10h4a1 1 0 0 1 1 1v10"/><path d="M3 21h18"/><path d="M7.5 7.5h2M10.5 7.5h2M7.5 11h2M10.5 11h2M7.5 14.5h2M15.5 14h2"/><path d="M9.5 21v-3h2v3"/>',
            'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
            'file' => '<path d="M6 2h9l5 5v15H6z"/><path d="M14 2v6h6"/><path d="M9 13h6M9 17h6"/>',
            'receipt' => '<path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
            'wallet' => '<rect x="3" y="6" width="18" height="14" rx="2"/><path d="M3 10h18"/><path d="M16.5 15h.01"/>',
            'wrench' => '<path d="M14.7 6.3a4.5 4.5 0 0 0-6 6L3 18l3 3 5.7-5.7a4.5 4.5 0 0 0 6-6L14 13l-3-3 3.7-3.7z"/>',
            'chart' => '<path d="M3 3v18h18"/><path d="M8 17v-6M13 17V7M18 17v-9"/>',
            'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
            'pin' => '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'shield' => '<path d="M12 3l7 3v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6z"/><path d="M9 12l2 2 4-4"/>',
            'wifi' => '<path d="M5 10a10 10 0 0 1 14 0"/><path d="M8.5 13.5a5.5 5.5 0 0 1 7 0"/><path d="M12 17.2h.01"/>',
            'headphones' => '<path d="M4 15v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/>',
        ];

        $path = $paths[$name] ?? $paths['building'];

        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }
}
