<?php
/**
 * Inline SVG icon set (24px grid, 1.75 stroke). icon('phone', 'w-5 h-5')
 */
function icon(string $name, string $class = 'w-5 h-5'): string
{
    static $p = [
        'phone'   => '<path d="M5 4h3l1.6 4-2 1.3a11 11 0 0 0 5.1 5.1l1.3-2 4 1.6v3a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'tv'      => '<rect x="2.5" y="4" width="19" height="13" rx="1.5"/><path d="M8 21h8M12 17v4"/>',
        'monitor' => '<rect x="3" y="3.5" width="18" height="12.5" rx="1"/><path d="M7 20h10M9.5 16l-.5 4M14.5 16l.5 4"/><path d="M6.5 7h5"/>',
        'wifi'    => '<path d="M2.5 9a14 14 0 0 1 19 0M5.5 12.5a9.5 9.5 0 0 1 13 0M8.6 15.8a5 5 0 0 1 6.8 0"/><circle cx="12" cy="19" r="1.1" fill="currentColor"/>',
        'bulb'    => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.6 10.8c.7.5 1.1 1.3 1.1 2.2h5c0-.9.4-1.7 1.1-2.2A6 6 0 0 0 12 3Z"/>',
        'chip'    => '<rect x="6" y="6" width="12" height="12" rx="1.5"/><rect x="9.5" y="9.5" width="5" height="5"/><path d="M9 2.5V6M15 2.5V6M9 18v3.5M15 18v3.5M2.5 9H6M2.5 15H6M18 9h3.5M18 15h3.5"/>',
        'screen'  => '<rect x="2.5" y="4" width="19" height="13" rx="1.5"/><path d="m11 4-2.5 5 4 2-2 6M8 21h8"/>',
        'tool'    => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.2L3.5 17.3a1.8 1.8 0 0 0 2.5 2.5l5.8-5.8a4 4 0 0 0 5.2-5.4l-2.5 2.5-2.3-.4-.4-2.3 2.9-2.1Z"/>',
        'mount'   => '<path d="M3 3v18"/><rect x="8" y="5" width="13" height="10" rx="1"/><path d="M3 8h5M3 12h5"/>',
        'whatsapp'=> '<path d="M3.5 20.5 5 16.3A8.5 8.5 0 1 1 8 19.2Z"/><path d="M9 8.6c0 3.3 2.9 6.2 6.2 6.4l1.3-1.6-2.1-1-.9.8a4.4 4.4 0 0 1-2.4-2.4l.8-.9-1-2.1Z" fill="currentColor" stroke="none"/>',
        'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'check'   => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'pin'     => '<path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'mail'    => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="m3.5 6 8.5 7 8.5-7"/>',
        'shield'  => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.3 7.5 9.5 4.3-1.2 7.5-4.9 7.5-9.5V6Z"/><path d="m8.8 12 2.2 2.2 4.2-4.4"/>',
        'search'  => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.3-4.3"/>',
        'home'    => '<path d="M3.5 11 12 4l8.5 7"/><path d="M5.5 9.5V20h13V9.5M10 20v-5.5h4V20"/>',
        'chat'    => '<path d="M4 5h16v11H9l-5 4Z"/><path d="M8 9.5h8M8 12.5h5"/>',
        'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2Z"/><path d="M9 8h6M9 12h6"/>',
        'plus'    => '<path d="M12 5v14M5 12h14"/>',
        'close'   => '<path d="M6 6l12 12M18 6 6 18"/>',
        'menu'    => '<path d="M4 7h16M4 12h16M4 17h10"/>',
        'chevron-left'  => '<path d="m15 5-7 7 7 7"/>',
        'chevron-right' => '<path d="m9 5 7 7-7 7"/>',
        'chevron-down'  => '<path d="m5 9 7 7 7-7"/>',
        'expand'  => '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
        'user'    => '<circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/>',
        'book'    => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5Z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20"/><path d="M8 7.5h8M8 11h6"/>',
        'calendar'=> '<rect x="3.5" y="5" width="17" height="15" rx="1.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'layers'  => '<path d="m12 3 9 5-9 5-9-5Z"/><path d="m3 13 9 5 9-5"/>',
        'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7.5v4H10v7h4v-7h3l.5-4H14V8.6c0-.3.3-.6.6-.6Z"/>',
        'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".9" fill="currentColor"/>',
        'youtube'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="3.5"/><path d="m10 9 5 3-5 3Z" fill="currentColor"/>',
        'twitter'   => '<path d="M4 4l16 16M20 4 4 20" transform="scale(.82) translate(2.6 2.6)"/>',
    ];
    $path = $p[$name] ?? '';
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
}
