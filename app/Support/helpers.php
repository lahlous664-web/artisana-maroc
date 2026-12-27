<?php

use Illuminate\Support\Facades\Storage;

if (!function_exists('money')) {
    function money(int|float|string $n): string
    {
        return number_format((float) $n, 0, ',', ' ') . ' MAD';
    }
}

if (!function_exists('initials')) {
    function initials(?string $name): string
    {
        $parts = array_values(array_filter(preg_split('/\s+/', trim((string) $name)) ?: []));
        if (!$parts) {
            return '?';
        }
        $a = mb_substr($parts[0], 0, 1);
        $b = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';
        return mb_strtoupper($a . $b);
    }
}

if (!function_exists('member_since')) {
    function member_since(?string $ts): string
    {
        if (!$ts) {
            return '';
        }
        $d = new DateTimeImmutable($ts);
        $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        return $mois[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
    }
}

if (!function_exists('placeholder_svg')) {
    function placeholder_svg(string $label): string
    {
        $palette = ['#5C232E', '#1E4363', '#B4802A', '#2F7D5B', '#8A5A44', '#642632'];
        $bg = $palette[crc32($label) % count($palette)];
        $safe = e(mb_substr($label, 0, 42));
        return "<svg xmlns='http://www.w3.org/2000/svg' width='900' height='900'>"
            . "<defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'>"
            . "<stop offset='0' stop-color='{$bg}'/><stop offset='1' stop-color='#241B1C'/></linearGradient></defs>"
            . "<rect width='900' height='900' fill='url(#g)'/>"
            . "<g opacity='0.14' stroke='#FAF8F5' stroke-width='3' fill='none'>"
            . "<path d='M450 120 L780 450 L450 780 L120 450 Z'/>"
            . "<path d='M450 220 L680 450 L450 680 L220 450 Z'/>"
            . "<circle cx='450' cy='450' r='120'/></g>"
            . "<text x='450' y='470' font-family='Georgia,serif' font-size='46' fill='#FAF8F5' "
            . "text-anchor='middle' opacity='0.92'>{$safe}</text></svg>";
    }
}

if (!function_exists('product_image')) {
    function product_image(?string $url, string $label = 'Artisanat marocain'): string
    {
        if ($url && preg_match('#^(https?:|data:)#', $url)) {
            return $url;
        }
        // Stocké sur le disque "public" (products/, avatars/, banners/…).
        // On renvoie une URL relative au domaine courant (/storage/…) pour ne pas
        // dépendre de APP_URL (qui peut différer du host réel, ex. 127.0.0.1:8000).
        if ($url && preg_match('#^(products|avatars|banners)/#', $url)) {
            return '/storage/' . ltrim($url, '/');
        }
        if ($url && $url !== '' && !preg_match('#^/#', $url)) {
            return '/storage/' . ltrim($url, '/');
        }
        return 'data:image/svg+xml,' . rawurlencode(placeholder_svg($label));
    }
}

if (!function_exists('translate_option')) {
    /**
     * Traduit une valeur de liste (ville, catégorie, statut…) via un fichier
     * de langue PHP (lang/{locale}/{group}.php). Retourne la valeur d'origine
     * (français) si aucune traduction n'existe pour la locale courante.
     */
    function translate_option(string $group, ?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $key = $group . '.' . $value;

        return app('translator')->has($key) ? __($key) : $value;
    }
}

if (!function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return app()->getLocale() === 'ar';
    }
}

if (!function_exists('svg_icon')) {
    function svg_icon(string $name, int $size = 20): string
    {
        $icons = [
            'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
            'pin' => '<path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>',
            'store' => '<path d="M3 9l1.5-5h15L21 9"/><path d="M4 9v11h16V9"/><path d="M9 20v-6h6v6"/>',
            'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
            'box' => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7M12 17h.01"/>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
            'users' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3 2.7-5 6-5s6 2 6 5"/>',
            'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
            'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
            'whatsapp' => '<path d="M21 12a9 9 0 1 1-4.2-7.6"/><path d="M21 3v6h-6"/>',
            'check' => '<path d="m5 13 4 4L19 7"/>',
            'verified' => '<path d="m12 3 2.2 1.6 2.7-.2 1 2.5 2.3 1.4-.7 2.6.7 2.6-2.3 1.4-1 2.5-2.7-.2L12 21l-2.2-1.6-2.7.2-1-2.5L3.8 15l.7-2.6-.7-2.6 2.3-1.4 1-2.5 2.7.2z"/><path d="m9 12 2 2 4-4"/>',
            'edit' => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M14 6l4 4"/>',
            'trash' => '<path d="M4 7h16M9 7V5h6v2M6 7l1 13h10l1-13"/>',
            'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/>',
            'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'filter' => '<path d="M4 6h16M7 12h10M10 18h4"/>',
            'upload' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
            'logout' => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h9"/>',
            'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>',
        ];
        $body = $icons[$name] ?? $icons['sparkle'];
        return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" '
            . 'stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
    }
}