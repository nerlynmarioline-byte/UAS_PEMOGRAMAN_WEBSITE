<?php
// Ikon SVG untuk tampilan
function ikon($nama) {
    $p = [
        'pesan'  => '<path d="M21 12a8 8 0 0 1-8 8H4l2-3a8 8 0 1 1 15-5z"/><path d="M9 11h8M9 14h5"/>',
        'home'   => '<path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/>',
        'tag'    => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1"/>',
        'users'  => '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-6 7-6s7 2 7 6M17 5a4 4 0 0 1 0 7M18 15c3 1 4 3 4 6"/>',
        'gear'   => '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>',
        'keluar' => '<path d="M9 4H4v16h5M16 8l4 4-4 4M20 12H9"/>',
        'plus'   => '<path d="M12 5v14M5 12h14"/>',
        'jam'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'putar'  => '<path d="M20 12a8 8 0 1 1-3-6.2M20 4v5h-5"/>',
        'cek'    => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
        'berkas' => '<path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7"/>',
    ];
    return '<svg class="ic" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">' . $p[$nama] . '</svg>';
}
