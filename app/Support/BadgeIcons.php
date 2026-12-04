<?php

namespace App\Support;

/**
 * The 5 badge emblems, one per badge level (D-39, D-40, D-44). `badges.icon` stores the key:
 * "benih", "tunas", "pohon", "bintang" or "pahlawan". A badge with no icon, or an
 * unknown key (also the number keys of the earlier icon sets), shows Bintang (DEFAULT).
 *
 * Look (D-96, "tonal game emblem"): a round emblem in a muted "rarity" colour with a dark
 * outer ring, a light inner ring and a thin dotted circle. The icon (seed, sprout from the
 * ground, big tree with roots, star, shield with a heart) is drawn in light and dark shades
 * of the badge's own colour. The top 2 levels get a soft halo and a sparkle. All drawings
 * were made for BaliHabit (no icon library).
 *
 * Drawn by the <x-badge-icon> component and the Lencana form's picker (medal()); the admin
 * list script gets the same emblems as JSON (forScript()).
 */
class BadgeIcons
{
    public const DEFAULT = 'bintang';

    /**
     * Key => badge name and colours: base (emblem), dark (outer ring and icon outlines),
     * light (icon fill and dotted circle), mid (icon shade), rim (light ring), halo (top 2),
     * plus the icon drawing in a 64x64 box, where {L}, {M} and {D} become light, mid and dark.
     */
    public const ALL = [
        'benih' => [
            'label' => 'Benih Kebaikan', 'base' => '#A8A29E', 'dark' => '#57534E', 'light' => '#F5F5F4', 'mid' => '#D6D3D1', 'rim' => '#D6D3D1', 'halo' => null,
            // a seed with a seam
            'svg' => '<path d="M32 8C44 18 50 28 50 38A18 18 0 0 1 14 38C14 28 20 18 32 8Z" fill="{L}"/><path d="M32 8C44 18 50 28 50 38A18 18 0 0 1 32 56C38 48 40 30 32 8Z" fill="{M}"/><path d="M32 20C28 30 28 42 32 50" fill="none" stroke="{D}" stroke-width="2.4" stroke-linecap="round" opacity=".55"/><path d="M32 8C44 18 50 28 50 38A18 18 0 0 1 14 38C14 28 20 18 32 8Z" fill="none" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/>',
        ],
        'tunas' => [
            'label' => 'Tunas Kebaikan', 'base' => '#7FA88A', 'dark' => '#3F6B4F', 'light' => '#EEF6F0', 'mid' => '#C5DDCB', 'rim' => '#C5DDCB', 'halo' => null,
            // two leaves sprouting from a mound of earth
            'svg' => '<path d="M8 55C14 45 22 41 32 41S50 45 56 55Z" fill="{M}" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/><path d="M32 42V26" stroke="{D}" stroke-width="3.4" stroke-linecap="round"/><path d="M31 31C29 21 21 15 9 15C9 27 19 33 31 31Z" fill="{L}" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/><path d="M29 29.5C24 25 18 21 13 18" fill="none" stroke="{D}" stroke-width="2" stroke-linecap="round" opacity=".45"/><path d="M33 27C35 17 43 11 55 11C55 23 45 29 33 27Z" fill="{L}" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/><path d="M35 25.5C40 21 46 17 51 14" fill="none" stroke="{D}" stroke-width="2" stroke-linecap="round" opacity=".45"/>',
        ],
        'pohon' => [
            'label' => 'Pohon Kebaikan', 'base' => '#7896B8', 'dark' => '#3B5A7F', 'light' => '#EEF3F9', 'mid' => '#C6D4E6', 'rim' => '#C6D4E6', 'halo' => null,
            // a big tree with a round crown and roots
            'svg' => '<path d="M28 37L27 49L21 56H43L37 49L36 37Z" fill="{M}" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/><path d="M18 38A10 10 0 0 1 16 19A16 16 0 0 1 48 19A10 10 0 0 1 46 38Z" fill="{L}"/><path d="M13.5 31C23 37 41 37 50.5 31A10 10 0 0 1 46 38H18A10 10 0 0 1 13.5 31Z" fill="{M}"/><path d="M18 38A10 10 0 0 1 16 19A16 16 0 0 1 48 19A10 10 0 0 1 46 38Z" fill="none" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/>',
        ],
        'bintang' => [
            'label' => 'Bintang Bersinar', 'base' => '#9C8BC4', 'dark' => '#574A86', 'light' => '#F3F0FA', 'mid' => '#D5CCEA', 'rim' => '#D5CCEA', 'halo' => '#E9E4F5',
            // one chunky star (one, D-45)
            'svg' => '<path d="M32 10L38.47 25.1L54.83 26.58L42.46 37.4L46.11 53.42L32 45L17.89 53.42L21.54 37.4L9.17 26.58L25.53 25.1Z" fill="{L}"/><path d="M32 34L54.83 26.58L42.46 37.4L46.11 53.42L32 45Z" fill="{M}"/><path d="M32 10L38.47 25.1L54.83 26.58L42.46 37.4L46.11 53.42L32 45L17.89 53.42L21.54 37.4L9.17 26.58L25.53 25.1Z" fill="none" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/>',
        ],
        'pahlawan' => [
            'label' => 'Pahlawan Kebaikan', 'base' => '#C9A646', 'dark' => '#7D6417', 'light' => '#FBF5E3', 'mid' => '#EAD9A4', 'rim' => '#EAD9A4', 'halo' => '#F6EDCF',
            // a hero shield with a heart
            'svg' => '<path d="M32 6L54 14V30C54 44 45 54 32 58C19 54 10 44 10 30V14Z" fill="{L}"/><path d="M32 6L54 14V30C54 44 45 54 32 58Z" fill="{M}"/><path d="M32 42C23 36 19 31.5 19 26.5A6.5 6.5 0 0 1 32 26.5A6.5 6.5 0 0 1 45 26.5C45 31.5 41 36 32 42Z" fill="{D}" opacity=".85"/><path d="M32 6L54 14V30C54 44 45 54 32 58C19 54 10 44 10 30V14Z" fill="none" stroke="{D}" stroke-width="3.4" stroke-linejoin="round"/>',
        ],
    ];

    /** A badge not earned yet: the same emblem in light grey, with a lock. */
    private const LOCKED = [
        'base' => '#CBD5E1', 'dark' => '#94A3B8', 'light' => '#F1F5F9', 'mid' => '#E2E8F0', 'rim' => '#E2E8F0', 'halo' => null,
        'svg' => '<path d="M20 30V22a12 12 0 0 1 24 0v8" fill="none" stroke="{D}" stroke-width="4" stroke-linecap="round"/><rect x="14" y="30" width="36" height="26" rx="5" fill="{L}" stroke="{D}" stroke-width="3.4"/><circle cx="32" cy="42" r="3.2" fill="{D}"/>',
    ];

    /** A small four-point sparkle; `bh-sparkle` twinkles where the badge component's style is on the page. */
    private const SPARKLE = '<svg viewBox="0 0 24 24" fill="#fff" aria-hidden="true" class="bh-sparkle" style="position:absolute;width:15%;top:11%;right:12%;opacity:.8"><path d="M12 0c.6 6.2 5.8 11.4 12 12c-6.2.6-11.4 5.8-12 12c-.6-6.2-5.8-11.4-12-12c6.2-.6 11.4-5.8 12-12z"/></svg>';

    /** The icon for a stored key, falling back to the default (Bintang). */
    public static function get(?string $key): array
    {
        return self::ALL[self::key($key)];
    }

    /** The stored key if it is one of the 5, otherwise the default's key. */
    public static function key(?string $key): string
    {
        return isset(self::ALL[(string) $key]) ? (string) $key : self::DEFAULT;
    }

    /** Every key an admin can pick. */
    public static function keys(): array
    {
        return array_map('strval', array_keys(self::ALL));
    }

    /**
     * The badge's emblem (D-96), $px wide: an SVG emblem (rings, dotted circle, soft highlight,
     * tonal icon) in a round box with a flat drop edge, plus a halo and a sparkle for the top 2.
     * - $locked: the light grey emblem with a lock, for a badge not earned yet.
     * - $animated: adds the shine stripe (`bh-sweep`); it only moves where the
     *   <x-badge-icon> component put its style (parent pages).
     * `data-badge` says which emblem it is (the key, or "locked").
     */
    public static function medal(?string $key, int $px, bool $locked = false, bool $animated = true, string $class = ''): string
    {
        $key = self::key($key);
        $c = $locked ? self::LOCKED : self::ALL[$key];
        $icon = str_replace(['{L}', '{M}', '{D}'], [$c['light'], $c['mid'], $c['dark']], $c['svg']);

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%">'
            ."<circle cx=\"50\" cy=\"50\" r=\"50\" fill=\"{$c['dark']}\"/>"
            ."<circle cx=\"50\" cy=\"50\" r=\"45\" fill=\"{$c['rim']}\"/>"
            ."<circle cx=\"50\" cy=\"50\" r=\"40.5\" fill=\"{$c['base']}\"/>"
            ."<circle cx=\"50\" cy=\"50\" r=\"35.5\" fill=\"none\" stroke=\"{$c['light']}\" stroke-width=\"1.1\" stroke-dasharray=\"1.5 3\" opacity=\".7\"/>"
            .'<ellipse cx="36" cy="22" rx="14" ry="6" transform="rotate(-25 36 22)" fill="#fff" opacity=".18"/>'
            .'<g transform="translate(25 25) scale(.78125)">'.$icon.'</g></svg>';   // icon: 50 of 100

        $shadow = '0 '.max(2, (int) round($px * .045))."px 0 {$c['dark']}";
        if ($c['halo']) {
            $shadow .= ', 0 0 0 '.max(3, (int) round($px * .07))."px {$c['halo']}";
        }
        $style = "width:{$px}px;height:{$px}px;border-radius:9999px;position:relative;overflow:hidden;display:inline-block;flex-shrink:0;box-shadow:{$shadow};";

        $html = $svg;
        if (! $locked && $animated) {
            $html .= '<span aria-hidden="true" class="bh-sweep" style="position:absolute;top:-30%;left:-70%;width:20%;height:160%;background:rgba(255,255,255,.22);transform:rotate(25deg);pointer-events:none"></span>';
        }
        if ($c['halo']) {
            $html .= self::SPARKLE;
        }
        $title = $locked ? 'Belum diperoleh: '.self::ALL[$key]['label'] : self::ALL[$key]['label'];

        return '<div class="'.e($class).'" data-badge="'.($locked ? 'locked' : $key).'" title="'.e($title).'" style="'.$style.'">'.$html.'</div>';
    }

    /**
     * The emblems for page scripts (admin Lencana Management): key => label and the emblem
     * HTML at each size the page uses, without moving parts. The script fills in its own
     * class (the empty class="").
     *
     * @param  list<int>  $sizes
     * @return array<string, array{label: string, html: array<int, string>}>
     */
    public static function forScript(array $sizes = [40, 60]): array
    {
        $icons = [];
        foreach (self::ALL as $key => $icon) {
            $html = [];
            foreach ($sizes as $px) {
                $html[$px] = self::medal((string) $key, $px, false, false);
            }
            $icons[(string) $key] = ['label' => $icon['label'], 'html' => $html];
        }

        return $icons;
    }
}
