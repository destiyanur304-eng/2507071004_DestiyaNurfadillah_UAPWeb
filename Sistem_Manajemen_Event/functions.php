<?php

// Fungsi untuk mengamankan output HTML
function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}


// Fungsi untuk menampilkan ikon SVG
function icon($name) {

    $paths = [

        'home' =>
            '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>',

        'users' =>
            '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.6 0 4.5 1.8 4.5 4.5"/>',

        'calendar' =>
            '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',

        'clipboard-list' =>
            '<rect x="4" y="4" width="16" height="18" rx="2"/><path d="M9 4.5V3h6v1.5M8 10h8M8 14h8M8 18h5"/>',

        'logout' =>
            '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',

        'ticket' =>
            '<path d="M2 9a3 3 0 0 0 0 6v3a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-3a3 3 0 0 0 0-6V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/><path d="M13 5v2M13 11v2M13 17v2"/>'

    ];

    return '<svg class="icon" width="20" height="20"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true">'
        . ($paths[$name] ?? '') .
        '</svg>';
}

?>